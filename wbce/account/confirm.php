<?php
/**
 * WBCE CMS
 * Way Better Content Editing.
 * Visit https://wbce.org to learn more and to join the community.
 *
 * @copyright Ryan Djurovich (2004-2009)
 * @copyright WebsiteBaker Org. e.V. (2009-2015)
 * @copyright WBCE Project (2015-)
 * @license GNU GPL2 (or any later version)
 */

defined('FRONTEND_CONTEXT') or define('FRONTEND_CONTEXT', true);
require_once dirname(__DIR__) . '/config.php';

$oAccounts = new Accounts();

$sAutoLanguage = (isset($_GET['lc']) && preg_match('/^[A-Za-z]{2}$/', $_GET['lc'])) ? strtoupper($_GET['lc']) : 'EN';
defined('LANGUAGE') or define('LANGUAGE', $sAutoLanguage);

if (isset($_GET['mng']) && $_GET['mng'] > intval(1)) {
    header("Location: " . ACCOUNT_URL . "/signup_continue_page.php?lc=" . $sAutoLanguage . "&switch=wrong_inputs&excessive_manager_use");
    exit;
}

$sConfirmationID = (isset($_GET['id']) ? $_GET['id'] : '');
if ($iUserID = $oAccounts->userIdFromConfirmcode($sConfirmationID)) {

    // Get User Data
    $aUser = $oAccounts->getUserData($iUserID);

    // Get LanguageCode
    $sLC = $aUser['language'];
    $sLC = ($sLC == '') ? $sAutoLanguage : $sLC;

    // Login link in the mails: back to where the signup started (stored by
    // form_signup.php; checked again, it comes from the database)
    $sLoginUrl = Accounts::loginUrl(Accounts::storedReturnPath((string) ($aUser['signup_redirect'] ?? '')));

    // Generate password
    $sNewPasswordRaw = $oAccounts->GenerateRandomPassword();
    $sNewPasswordEnc = $oAccounts->doPasswordEncode($sNewPasswordRaw);

    // the site's time zone (the visitor is not logged in yet)
    $sReadableDateTime = (new DateTimeImmutable('now', new DateTimeZone(DEFAULT_TIMEZONE_NAME)))->format('Y-m-d H:i:s');

    if (isset($_GET['mng']) && $_GET['mng'] == intval(1)) {
        if ($oAccounts->checkConfirmSum((string) ($_GET['sum'] ?? ''), $iUserID) == false) {
            header("Location: " . ACCOUNT_URL . "/signup_continue_page.php?lc=" . $sLC . "&switch=wrong_inputs&check_sum");
            exit;
        }

        // //////////////////////////////////////////////
        //  AccountManager clicked on approval link;
        //  Send mail to user with his login details

        $aUpdateUser = array(
            'user_id' => $iUserID,
            'signup_confirmcode' => 'signup gid: ' . FRONTEND_SIGNUP,
            'signup_timeout' => 0,
            'signup_checksum' => $sReadableDateTime,
            'password' => $sNewPasswordEnc,
            'active' => 1,
        );
        $database->updateRow('{TP}users', 'user_id', $aUpdateUser);

        // Create Token Replacement Array
        $aTokenReplace = array(
            'USER_ID' => $iUserID,
            'LOGIN_NAME' => $aUser['username'],
            'LOGIN_DISPLAY_NAME' => $aUser['display_name'],
            'LOGIN_PASSWORD' => $sNewPasswordRaw,
            'LOGIN_WEBSITE_TITLE' => WEBSITE_TITLE,
            'SUPPORT_EMAIL' => $oAccounts->cfg['support_email'],
            'LOGIN_URL' => $sLoginUrl,
        );

        // Try sending the 'welcome_login_info' Mail to User
        $checkSend = $oAccounts->sendEmail($aUser['email'], $aTokenReplace, 'welcome_login_info');
        if ($checkSend === true) {
            header("Location: " . ACCOUNT_URL . "/signup_continue_page.php?lc=" . $sLC . "&switch=manager_approval_feedback");
        } else {
            header("Location: " . ACCOUNT_URL . "/signup_continue_page.php?lc=" . $sLC . "&switch=wrong_inputs&mail_err=" . rawurlencode((string) $checkSend));
        }
    } else {
        $sMailFrom = SERVER_EMAIL;
        $sMailTo = $aUser['email'];
        $sEmailSubject = '';

        $sConfirmTimeout = (string)(time() + 86400); // now + 24hours
        // new random code and an independent checksum, as in form_signup.php
        $sConfirmCode = bin2hex(random_bytes(16));
        $sConfirmationUrl = ACCOUNT_URL . '/confirm.php?id=' . $sConfirmCode . '&lc=' . $sLC;
        $sCheckSum = bin2hex(random_bytes(5));

        $aTokenReplace = array(
            'USER_ID' => $iUserID,
            'LOGIN_NAME' => $aUser['username'],
            'LOGIN_DISPLAY_NAME' => $aUser['display_name'],
            'LOGIN_PASSWORD' => $sNewPasswordRaw,
            'LOGIN_WEBSITE_TITLE' => WEBSITE_TITLE,
            'SIGNUP_DATE' => $sReadableDateTime,
            'LOGIN_EMAIL' => $aUser['email'],
            // same zone as SIGNUP_DATE (was UTC, an offset away from it)
            'CONFIRMATION_TIMEOUT' => (new DateTimeImmutable('@' . $sConfirmTimeout))
                ->setTimezone(new DateTimeZone(DEFAULT_TIMEZONE_NAME))->format('Y-m-d H:i:s'),
            'LOGIN_URL' => $sLoginUrl,
            'SUPPORT_EMAIL' => $oAccounts->cfg['support_email'],
            'APPROVAL_LINK' => $oAccounts->genEmailLinkFromUrl($sConfirmationUrl . '&mng=1&sum=' . $sCheckSum),
            'CONFIRMATION_LINK' => $oAccounts->genEmailLinkFromUrl($sConfirmationUrl . '&mng=0'),
        );

        if ($oAccounts->cfg['user_activated_on_signup'] == 1) {
            $iGroupID = $database->fetchValue("SELECT `group_id` FROM `{TP}users` WHERE `user_id` = ?", [$iUserID]);
            $aUpdateUser = array(
                'user_id' => $iUserID,
                'signup_confirmcode' => 'signup gid: ' . $iGroupID,
                'signup_timeout' => 0,
                'signup_checksum' => $sReadableDateTime,
                'password' => $sNewPasswordEnc,
                'active' => 1,
            );
            $database->updateRow('{TP}users', 'user_id', $aUpdateUser);

            // Send email to AccountsManager so he is informed about the new registration
            $oAccounts->sendEmail($oAccounts->cfg['accounts_manager_email'], $aTokenReplace, 'new_user_manager_info');

            // Send email to user and provide him with his login details
            // Prepare vars for E-Mail to user
            $sEmailTemplateName = 'welcome_login_info';

            $checkSend = $oAccounts->sendEmail($sMailTo, $aTokenReplace, $sEmailTemplateName, $sEmailSubject);
            if ($checkSend === true) {
                header("Location: " . ACCOUNT_URL . "/signup_continue_page.php?lc=" . $sLC . "&switch=login_details_just_sent");
            } else {
                header("Location: " . ACCOUNT_URL . "/signup_continue_page.php?lc=" . $sLC . "&switch=wrong_inputs&mail_err=" . rawurlencode((string) $checkSend));
            }
        } else {
            // Send email to AccountsManager so he can confirm new user
            $aUpdateUser = array(
                'user_id' => $iUserID,
                'signup_confirmcode' => $sConfirmCode,
                'signup_timeout' => $sConfirmTimeout,
                'signup_checksum' => $sCheckSum,
            );
            $database->updateRow('{TP}users', 'user_id', $aUpdateUser);

            $checkSend = $oAccounts->sendEmail($oAccounts->cfg['accounts_manager_email'], $aTokenReplace, 'manager_approve_new_user');
            if ($checkSend === true) {
                header("Location: " . ACCOUNT_URL . "/signup_continue_page.php?lc=" . $sLC . "&switch=manager_confirm_new_signup");
            } else {
                header("Location: " . ACCOUNT_URL . "/signup_continue_page.php?lc=" . $sLC . "&switch=wrong_inputs&mail_err=" . rawurlencode((string) $checkSend));
            }
        }
    }
} else {
    // unknown or expired code: no user, so the language from the link
    header("Location: " . ACCOUNT_URL . "/signup_continue_page.php?lc=" . $sAutoLanguage . "&switch=wrong_inputs");
}
