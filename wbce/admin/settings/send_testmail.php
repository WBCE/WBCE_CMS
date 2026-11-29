<?php
/**
 * WBCE CMS
 * Way Better Content Editing.
 * Visit https://wbce.org to learn more and to join the community.
 *
 * @copyright WBCE Project (2015-)
 * @license GNU GPL2 (or any later version)
 */

/**
 * Send a test mail to the stored server address — fetch endpoint, answers
 * JSON {ok, message}. Uses the STORED mail settings; settings.js saves
 * pending changes first.
 *
 * @since 1.7.0
 */

require '../../config.php';

$admin = new Admin('Settings', 'settings_basic', false);

$ok = false;
if ($_SERVER['REQUEST_METHOD'] !== 'POST'
    || $admin->checkIDKEY('settings_token', '', 'POST', true, 'settings') !== 'settings') {
    // a POST with an unknown key: the page outlived its token
    if ($_SERVER['REQUEST_METHOD'] === 'POST') BackendAjax::denyIfAjax(BackendAjax::TOKEN_EXPIRED);
    $message = L_('MESSAGE:GENERIC_SECURITY_ACCESS');
} else {
    // Release the session before talking to the mail server: a server that
    // does not answer would otherwise hold the session lock, and every
    // other request of this login (saving the settings …) waits for it.
    session_write_close();
    $started = microtime(true);
    $result = (new Accounts())->sendEmail(SERVER_EMAIL, [
        'LOGIN_WEBSITE_TITLE'         => WEBSITE_TITLE,
        'WBMAILER_DEFAULT_SENDERNAME' => WBMAILER_DEFAULT_SENDERNAME,
        'SERVER_EMAIL'                => SERVER_EMAIL,
        'WB_URL'                      => WB_URL,
        'DATE'                        => (new DateTimeImmutable('now', new DateTimeZone(DEFAULT_TIMEZONE_NAME)))->format('d-m-Y'),
        'TIME'                        => (new DateTimeImmutable('now', new DateTimeZone(DEFAULT_TIMEZONE_NAME)))->format('H:i:s'),
    ], 'testmail');
    // true, or the error text — "== true" counted every error as sent
    $ok = ($result === true);
    if ($ok) {
        $message = sprintf(L_('MESSAGE:TESTMAIL_SUCCESS'), SERVER_EMAIL);
    } elseif (microtime(true) - $started >= 14) {
        // ran into the Mailer's time limit (15 s): the server took the
        // connection but never answered — mostly encryption and port do not
        // match (STARTTLS on 465). Judged by time: PHPMailer's error text
        // is translated, a search for "connect()" fails in other languages.
        $message = L_('MESSAGE:TESTMAIL_TIMEOUT');
    } else {
        $message = sprintf(L_('MESSAGE:TESTMAIL_FAILURE'), SERVER_EMAIL);
    }
}

http_response_code($ok ? 200 : 422);
header('Content-Type: application/json; charset=utf-8');
echo json_encode(['ok' => $ok, 'message' => $message]);
