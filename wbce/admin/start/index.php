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

require('../../config.php');
$admin = new Admin('Start', 'start');
// ---------------------------------------

if (defined('FINALIZE_SETUP')) {
    $dirs = array('modules' => WB_PATH . '/modules/',
        'templates' => WB_PATH . '/templates/',
        'languages' => WB_PATH . '/languages/'
    );
    foreach ($dirs as $type => $dir) {
        if (($handle = opendir($dir))) {
            while (false !== ($file = readdir($handle))) {
                if ($file != '' and substr($file, 0, 1) != '.' and $file != 'admin.php' and $file != 'index.php') {
                    // Get addon type
                    if ($type == 'modules') {
                        load_module($dir . '/' . $file, true);
                        // Pretty ugly hack to let modules run $admin->set_error
                        // See dummy class definition admin_dummy above
                        if (isset($admin->error) && $admin->error != '') {
                            $admin->print_error($admin->error);
                        }
                    } elseif ($type == 'templates') {
                        load_template($dir . '/' . $file);
                    } elseif ($type == 'languages') {
                        load_language($dir . '/' . $file);
                    }
                }
            }
            closedir($handle);
        }
    }
    $database->query('DELETE FROM `{TP}settings` WHERE `name`=\'FINALIZE_SETUP\'');
}
// ---------------------------------------
$msg = '<br />';

// Setup template object, parse vars to it, then parse it
// Create new template object
$template = new Template(dirname($admin->correct_theme_source('start.htt')));
$template->set_file('page', 'start.htt');
$template->set_block('page', 'main_block', 'main');

// Insert values into the template object
$template->set_var(
    array(
        'WELCOME_MESSAGE' => $MESSAGE['START_WELCOME_MESSAGE'],
        'CURRENT_USER' => $MESSAGE['START_CURRENT_USER'],
        'DISPLAY_NAME' => $admin->get_display_name(),
        'ADMIN_URL' => ADMIN_URL,
        'WB_URL' => WB_URL,
        'THEME_URL' => THEME_URL,
        'WB_VERSION' => WB_VERSION
    )
);

// Insert permission values into the template object
if (!$admin->mayEditOwnData()) {
    $template->set_var('DISPLAY_PREFERENCES', 'display:none;');
}
if ($admin->get_permission('pages') != true) {
    $template->set_var('DISPLAY_PAGES', 'display:none;');
}
if ($admin->get_permission('media') != true) {
    $template->set_var('DISPLAY_MEDIA', 'display:none;');
}
if ($admin->get_permission('addons') != true) {
    $template->set_var('DISPLAY_ADDONS', 'display:none;');
}
if ($admin->get_permission('access') != true) {
    $template->set_var('DISPLAY_ACCESS', 'display:none;');
}
if ($admin->get_permission('settings') != true) {
    $template->set_var('DISPLAY_SETTINGS', 'display:none;');
}
if ($admin->get_permission('admintools') != true) {
    $template->set_var('DISPLAY_ADMINTOOLS', 'display:none;');
}

// Check if installation directory still exists and delete it — unless KEEP_INSTALL_DIR is set.
if (!defined('KEEP_INSTALL_DIR') || !KEEP_INSTALL_DIR) {
    if (file_exists($unlikFile = WB_PATH . '/upgrade-script.php')) {
        unlink($unlikFile);
    }
    if (file_exists($unlikDir = WB_PATH . '/install/')) {
        rm_full_dir($unlikDir);
    }
}

if ($admin->get_group_id() == 1) {
    // one note from this chain (the first that applies) ...
    $sWarning = '';
    if (file_exists(WB_PATH . '/install/')) {
        $sWarning = $MESSAGE['START_INSTALL_DIR_EXISTS'];
        if (defined('KEEP_INSTALL_DIR') && KEEP_INSTALL_DIR) {
            $sWarning = 'Constant KEEP_INSTALL_DIR is set to guard /install directory.';
        }
    } elseif (file_exists(WB_PATH . '/modules/SimpleCommandDispatcher.inc.php')) {
        $sWarning = $MESSAGE['START_WBCE_NOT_CLEAN'];
    } elseif (substr(WB_URL, -1) == "/") {
        $sWarning = $MESSAGE['START_WB_URL_SLASH'];
    }
    // ... plus, independent of it, an exposed var/ (logs, backups, caches
    // readable over HTTP because the web server ignores var/.htaccess):
    // a security problem must not hide behind one of the notes above
    if (varDirectoryExposure() === true) {
        $sWarning .= ($sWarning !== '' ? '<hr>' : '') . varExposureHint();
    }
    // ... and uploads (SVG/HTML/XML) served without the headers that keep
    // their script from running (media/.htaccess ignored, nginx without the lines)
    if (mediaProtectionStatus() === false) {
        $sWarning .= ($sWarning !== '' ? '<hr>' : '') . mediaProtectionHint();
    }
    // ... and a newer WBCE release on GitHub
    if (($sUpdateHint = wbceUpdateHint()) !== '') {
        $sWarning .= ($sWarning !== '' ? '<hr>' : '') . $sUpdateHint;
    }
    // installed addons with a known problem or a recommended update
    // (admin/interface/update_functions.php): one box each, coloured by level,
    // below the warning box — inside it in a theme whose start.htt has no
    // {MODULE_ADVISORIES} yet
    // (recommendations can be hidden for good: advisory_dismiss.php)
    $aAdvisories = wbceAdvisories(false, true);
    $sAdvisories = wbceAdvisoryBoxesHtml($aAdvisories, '', [
        'url'    => ADMIN_URL . '/start/advisory_dismiss.php',
        'ftan'   => $admin->getFTAN(),
        'hidden' => count(array_filter(array_column($aAdvisories, 'dismissed'))),
    ]);
    if ($sAdvisories !== '') {
        I::insertJsFile(ADMIN_URL . '/start/advisories.js', 'BODY BTM-');
    }
    if (strpos((string) file_get_contents($admin->correct_theme_source('start.htt')), '{MODULE_ADVISORIES}') === false) {
        $sWarning   .= ($sWarning !== '' && $sAdvisories !== '' ? '<hr>' : '') . $sAdvisories;
        $sAdvisories = '';
    }
    $template->set_var('DISPLAY_WARNING', $sWarning !== '' ? 'display:block;' : 'display:none;');
    $template->set_var('WARNING', $sWarning);
    $template->set_var('DISPLAY_ADVISORIES', $sAdvisories !== '' ? 'display:block;' : 'display:none;');
    $template->set_var('MODULE_ADVISORIES', $sAdvisories);
} else {
    $template->set_var('DISPLAY_WARNING', 'display:none;');
    $template->set_var('DISPLAY_ADVISORIES', 'display:none;');
    $template->set_var('MODULE_ADVISORIES', '');
}

// Insert "Add-ons" section overview (pretty complex compared to normal)
$addons_overview = $TEXT['MANAGE'] . ' ';
$addons_count = 0;
if ($admin->get_permission('modules') == true) {
    $addons_overview .= '<a href="' . ADMIN_URL . '/modules/index.php">' . $MENU['MODULES'] . '</a>';
    $addons_count = 1;
}
if ($admin->get_permission('templates') == true) {
    if ($addons_count == 1) {
        $addons_overview .= ', ';
    }
    $addons_overview .= '<a href="' . ADMIN_URL . '/templates/index.php">' . $MENU['TEMPLATES'] . '</a>';
    $addons_count = 1;
}
if ($admin->get_permission('languages') == true) {
    if ($addons_count == 1) {
        $addons_overview .= ', ';
    }
    $addons_overview .= '<a href="' . ADMIN_URL . '/languages/index.php">' . $MENU['LANGUAGES'] . '</a>';
}

// Insert "Access" section overview (pretty complex compared to normal)
$access_overview = $TEXT['MANAGE'] . ' ';
$access_count = 0;
if ($admin->get_permission('users') == true) {
    $access_overview .= '<a href="' . ADMIN_URL . '/users/index.php">' . $MENU['USERS'] . '</a>';
    $access_count = 1;
}
if ($admin->get_permission('groups') == true) {
    if ($access_count == 1) {
        $access_overview .= ', ';
    }
    $access_overview .= '<a href="' . ADMIN_URL . '/groups/index.php">' . $MENU['GROUPS'] . '</a>';
    $access_count = 1;
}

// Insert section names and descriptions
$template->set_var(
    array(
        'PAGES' => $MENU['PAGES'],
        'MEDIA' => $MENU['MEDIA'],
        'ADDONS' => $MENU['ADDONS'],
        'ACCESS' => $MENU['ACCESS'],
        'PREFERENCES' => $MENU['PREFERENCES'],
        'SETTINGS' => $MENU['SETTINGS'],
        'ADMINTOOLS' => $MENU['ADMINTOOLS'],
        'HOME_OVERVIEW' => $OVERVIEW['START'],
        'PAGES_OVERVIEW' => $OVERVIEW['PAGES'],
        'MEDIA_OVERVIEW' => $OVERVIEW['MEDIA'],
        'ADDONS_OVERVIEW' => $addons_overview,
        'ACCESS_OVERVIEW' => $access_overview,
        'PREFERENCES_OVERVIEW' => $OVERVIEW['PREFERENCES'],
        'SETTINGS_OVERVIEW' => $OVERVIEW['SETTINGS'],
        'ADMINTOOLS_OVERVIEW' => $OVERVIEW['ADMINTOOLS']
    )
);

// Parse template object
$template->parse('main', 'main_block', false);
$template->pparse('output', 'page');

// Print admin footer
$admin->print_footer();

/**
 * Hint for the start page when the latest WBCE release on GitHub is newer
 * than this installation; '' when there is none, SHOW_UPDATE_INFO is false
 * or GitHub could not be asked. The start page must neither break nor wait
 * long because of it: short timeouts, any failure is swallowed and the next
 * attempt waits an hour. Answers are cached for six hours in var/github_api/
 * (the system temp dir is often outside open_basedir).
 */
function wbceUpdateHint(): string
{
    global $TEXT;

    if (!function_exists('curl_version') || (defined('SHOW_UPDATE_INFO') && SHOW_UPDATE_INFO == false)) {
        return '';
    }

    $sCacheDir = WB_PATH . '/var/github_api';
    if (!is_dir($sCacheDir)) {
        @mkdir($sCacheDir, 0755, true);
        @file_put_contents($sCacheDir . '/index.php', '<?php header("Location: ../../index.php", true, 301);' . PHP_EOL);
    }
    $sFailMark = $sCacheDir . '/failed';
    if (is_file($sFailMark) && filemtime($sFailMark) > time() - 3600) {
        return '';
    }

    try {
        require_once WB_PATH . '/include/GitHubApiClient/GitHubApiClient.php';
        $client = new \Neoflow\GitHubApiClient('WBCE-CMS', [
            'cache' => ['lifetime' => 6 * 3600, 'directory' => $sCacheDir],
            'curl'  => [
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
                CURLOPT_CONNECTTIMEOUT => 3,
                CURLOPT_TIMEOUT        => 5,
            ],
        ]);
        $aResponse = $client->get('/repos/WBCE/WBCE_CMS/releases/latest');
    } catch (Throwable $e) {
        @touch($sFailMark);
        return '';
    }

    $sTag = $aResponse['content']['tag_name'] ?? null;
    if (($aResponse['header']['http_code'] ?? 0) !== 200 || !is_string($sTag)) {
        return '';
    }
    // version_compare(), not ">": as strings "1.6.9" > "1.6.10"
    if (!version_compare(ltrim($sTag, 'vV'), NEW_WBCE_VERSION, '>')) {
        return '';
    }

    $sUrl = $aResponse['content']['html_url'] ?? '';
    if (!is_string($sUrl) || !str_starts_with($sUrl, 'https://github.com/WBCE/')) {
        $sUrl = 'https://github.com/WBCE/WBCE_CMS/releases/latest';
    }
    return $TEXT['OLDWBCE']
        . ' <a href="' . h($sUrl) . '" target="_blank" rel="noopener"><b>' . h($sTag) . '</b></a>';
}
