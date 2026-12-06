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

// Include config file
require '../../config.php';

// Make sure people are allowed to access this page
if (MANAGE_SECTIONS != 'enabled') {
    header('Location: ' . ADMIN_URL . '/pages/index.php');
    exit(0);
}

$debug = false; // to show position and section_id
if (!defined('DEBUG')) {
    define('DEBUG', $debug);
}
// Include the WB functions file
require_once WB_PATH . '/framework/functions.php';
// Create new admin object
require_once WB_PATH . '/framework/class.admin.php';
$admin = new admin('Pages', 'pages_modify', false);

$action = 'show';
$admin_header = true;
// Get page id
$requestMethod = '_' . strtoupper($_SERVER['REQUEST_METHOD']);
$page_id = intval((isset(${$requestMethod}['page_id'])) ? ${$requestMethod}['page_id'] : 0);
$action = ($page_id ? 'show' : $action);
$backlink = ADMIN_URL . '/pages/sections.php?page_id=' . $page_id;

// Admin right on the page before anything else: 'add' and 'delete' below
// change this page, and used to run before the check further down.
$aPagePerms = $database->fetchRow(
    'SELECT `admin_groups`, `admin_users` FROM `{TP}pages` WHERE `page_id` = ?',
    [$page_id]
);
if ($aPagePerms === null) {
    $admin->print_header();
    $admin->print_error($MESSAGE['PAGES_NOT_FOUND'], ADMIN_URL . '/pages/index.php');
}
if (!$admin->isPageAdmin((string) $aPagePerms['admin_groups'], (string) $aPagePerms['admin_users'])) {
    $admin->print_header();
    $admin->print_error($MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS'], ADMIN_URL . '/pages/index.php');
}

// Get section id if there is one — the delete link carries a one-time key
// issued for this section ('section' purpose, see VAR_SECTION_IDKEY below);
// any other key of the session is refused, and the section must sit on
// this page.
$section_id = null;
if (isset(${$requestMethod}['section_id'])) {
    $section_id = (int) $admin->checkIDKEY('section_id', 0, $_SERVER['REQUEST_METHOD'], false, 'section');
    $iSectionPage = $section_id
        ? (int) $database->fetchValue('SELECT `page_id` FROM `{TP}sections` WHERE `section_id` = ?', [$section_id])
        : 0;
    if ($section_id === 0 || $iSectionPage !== $page_id) {
        $admin->print_header();
        $admin->print_error($MESSAGE['GENERIC_SECURITY_ACCESS'], $backlink);
    }
}
$action = ($section_id ? 'delete' : $action);
// Get module if there is one
$module = ((isset(${$requestMethod}['module'])) ? ${$requestMethod}['module'] : '');
$action = (!empty($module) ? 'add' : $action);

#debug_dump($section_id);
switch ($action) {
    case 'delete':
        $action = 'show';
        $sModDir = $database->fetchValue('SELECT `module` FROM `{TP}sections` WHERE `section_id` = ?', [$section_id]);
        if ($sModDir && ($section_id > 0)) {
            // Include the modules delete file if it exists
            $sDeleteFile = WB_PATH . '/modules/' . $sModDir . '/delete.php';
            if (file_exists($sDeleteFile)) {
                require $sDeleteFile;
            }
            // no "LIMIT 1": MySQL-only, and the primary key hits one row anyway
            $database->query('DELETE FROM `{TP}sections` WHERE `section_id` = ?', [$section_id]);
            if ($database->hasError()) {
                if ($admin_header) {
                    $admin->print_header();
                }
                $admin->print_error($database->getError(), $backlink);
            } else {
                require_once WB_PATH . '/framework/class.order.php';
                $order = new order('{TP}sections', 'position', 'section_id', 'page_id');
                $order->clean($page_id);
                $format = $TEXT['SECTION'] . ' %d  %s %s ' . strtolower($TEXT['DELETED']);
                $message = sprintf($format, $section_id, '', strtolower($TEXT['SUCCESS']));
                if ($admin_header) {
                    $admin->print_header();
                }
                $admin_header = false;
                unset($_POST);
                $admin->print_success($message, $backlink);
            }
        } else {
            if ($admin_header) {
                $admin->print_header();
            }
            $admin->print_error($module . ' ' . strtolower($TEXT['NOT_FOUND']), $backlink);
        }
        break;

    case 'add':
        if (!$admin->checkFTAN()) {
            $admin->print_header();
            $admin->print_error($MESSAGE['GENERIC_SECURITY_ACCESS'], $backlink);
        }
        $action = 'show';
        $module = preg_replace('/\W/', '', $module); // fix secunia 2010-91-4
        // Same rule as the module list of the add form below: an installed
        // page module the user is not denied
        $bModuleAllowed = $module !== ''
            && $database->fetchValue(
                "SELECT COUNT(*) FROM `{TP}addons` WHERE `type` = 'module' AND `directory` = ? AND `function` LIKE '%page%'",
                [$module]
            ) > 0
            && $admin->get_permission($module, 'module');
        if (!$bModuleAllowed) {
            $admin->print_header();
            $admin->print_error($MESSAGE['GENERIC_SECURITY_ACCESS'], $backlink);
        }
        require_once WB_PATH . '/framework/class.order.php';
        // Get new order
        $order = new order('{TP}sections', 'position', 'section_id', 'page_id');
        $position = $order->get_new($page_id);
        // Insert module into DB
        $aInsert = array(
            'page_id' => (int)$page_id,
            'module' => $module,
            'position' => (int)$position,
            'block' => 1,
        );
        if ($database->insertRow('{TP}sections', $aInsert)) {
            // Get the section id
            $section_id = $database->getLastInsertId();
            // Include the selected modules add file if it exists
            $sAddFile = WB_PATH . '/modules/' . $module . '/add.php';
            if (file_exists($sAddFile)) {
                require $sAddFile;
            }
            $alerts = new Alerts();
            $alerts->sessionToast($TEXT['SUCCESS'], 'success');
            header('Location: ' . ADMIN_URL . '/pages/sections.php?page_id=' . $page_id);
            exit;
        } elseif ($database->hasError()) {
            if ($admin_header) {
                $admin->print_header();
            }
            $admin->print_error($database->getError());
        }
        break;

    default:
        break;
}

switch ($action) {
    default:
        if ($admin_header) {
            $admin->print_header();
        }
        // page right: checked at the top, before any action

        // Get page details
        $rPageDetails = $database->query('SELECT * FROM `{TP}pages` WHERE `page_id` = ?', [$page_id]);

        if ($database->hasError()) {
            // $admin->print_header();
            $admin->print_error($database->getError());
        }
        if ($rPageDetails->numRows() == 0) {
            // $admin->print_header();
            $admin->print_error($MESSAGE['PAGES_NOT_FOUND']);
        }
        $aPage = $rPageDetails->fetchRow(MYSQLI_ASSOC);

        // Set module permissions
        $module_permissions = $_SESSION['MODULE_PERMISSIONS'];

        // Unset block var
        unset($block);
        // Include template info file (if it exists)
        if ($aPage['template'] != '') {
            $template_location = WB_PATH . '/templates/' . $aPage['template'] . '/info.php';
        } else {
            $template_location = WB_PATH . '/templates/' . DEFAULT_TEMPLATE . '/info.php';
        }
        if (file_exists($template_location)) {
            require $template_location;
        }
        // Check if $menu is set
        if (!isset($block[1]) || $block[1] == '') {
            // Make our own menu list
            $block[1] = $TEXT['MAIN'];
        }

        // Include Flatpickr setup
        $fp_use_time = true; // enable timepicker
        if (file_exists($f = INCLUDE_PATH . '/date_time_picker/wbce_setup.php')) {
            require_once $f;
        }

        // Get display name of person who last modified the page
        $user = $admin->get_user_details($aPage['modified_by']);

        // Convert the unix ts for modified_when to human a readable form
        if ($aPage['modified_when'] != 0) {
            $modified_ts = DateTimeFormat::time($aPage['modified_when']) . ', ' . DateTimeFormat::date($aPage['modified_when']);
        } else {
            $modified_ts = 'Unknown';
        }

        // Setup template object, parse vars to it, then parse it
        // Create new template object
        $oTemplate = new Template(dirname($admin->correct_theme_source('pages_sections.htt')));
        $oTemplate->set_file('page', 'pages_sections.htt');

        $oTemplate->set_block('page', 'main_block', 'main');
        $oTemplate->set_block('main_block', 'module_block', 'module_list');
        $oTemplate->set_block('main_block', 'section_block', 'section_list');
        $oTemplate->set_block('section_block', 'block_block', 'block_list');
        $oTemplate->set_block('main_block', 'calendar_block', 'calendar_list');

        // "change settings" only with pages_settings (settings.php refuses it otherwise)
        $oTemplate->set_var('DISPLAY_SETTINGS', $admin->get_permission('pages_settings') ? '' : 'display:none;');

        // set first defaults and messages
        $oTemplate->set_var(
            array(
                'ADMIN_URL' => ADMIN_URL,
                'WB_URL' => WB_URL,
                'THEME_URL' => THEME_URL,
                'FTAN' => $admin->getFTAN(),
                'PAGE_ID' => $aPage['page_id'],
                'PAGE_IDKEY' => $aPage['page_id'],
                'PAGE_TITLE' => $aPage['page_title'],
                'MENU_TITLE' => $aPage['menu_title'],
                'MODIFIED_BY' => $user['display_name'],
                'MODIFIED_BY_USERNAME' => $user['username'],
                'MODIFIED_WHEN' => $modified_ts,

                // Insert language text and messages
                'TEXT_ID' => 'ID',
                'TEXT_PAGE' => $TEXT['PAGE'],
                'TEXT_TYPE' => $TEXT['TYPE'],
                'TEXT_BLOCK' => $TEXT['BLOCK'],
                'TEXT_ACTIONS' => $TEXT['ACTIONS'],
                'TEXT_BACK' => $TEXT['BACK'],
                'TEXT_MANAGE_SECTIONS' => $HEADING['MANAGE_SECTIONS'],
                'TEXT_ARE_YOU_SURE' => $TEXT['ARE_YOU_SURE'],
                'TEXT_ADD' => $TEXT['ADD'],
                'TEXT_ADD_SECTION' => $TEXT['ADD_SECTION'],
                'TEXT_SAVE' => $TEXT['SAVE'],
                'TEXTLINK_MODIFY_PAGE' => $HEADING['MODIFY_PAGE'],
                'TEXT_CALENDAR' => $TEXT['CALENDAR'],
                'TEXT_DELETE_DATE' => $TEXT['DELETE_DATE'],
                'TEXT_MOVE_UP' => $TEXT['MOVE_UP'],
                'TEXT_MOVE_DOWN' => $TEXT['MOVE_DOWN'],
                'TEXT_CURRENT_PAGE' => $TEXT['CURRENT_PAGE'],
                'HEADING_MANAGE_SECTIONS' => $HEADING['MANAGE_SECTIONS'],
                'HEADING_MODIFY_PAGE' => $HEADING['MODIFY_PAGE'],
                'TEXT_CHANGE_SETTINGS' => $TEXT['CHANGE_SETTINGS'],
                'TEXT_NAMESECTION' => $TEXT['SECTION'] . ' ' . $TEXT['NAME'],
                'TEXT_PUBL_START_DATE' => $TEXT['PUBL_START_DATE'],
                'TEXT_PUBL_END_DATE' => $TEXT['PUBL_END_DATE'],
                'LAST_MODIFIED' => $MESSAGE['PAGES_LAST_MODIFIED'],
                'VAR_PAGE_TITLE' => $aPage['page_title'],
                'SETTINGS_LINK' => ADMIN_URL . '/pages/settings.php?page_id=' . $aPage['page_id'],
                'MODIFY_LINK' => ADMIN_URL . '/pages/modify.php?page_id=' . $aPage['page_id'],
            )
        );

        $rSections = $database->query(
            'SELECT * FROM `{TP}sections` WHERE `page_id` = ? ORDER BY `position` ASC',
            [$page_id]
        );

        $iSectionsCount = $rSections->numRows();

        // When jsadmin section D&D is active, keep move links in DOM (dragdrop.js needs them
        // for row detection) but hide them visually. When D&D is off, render links normally.
        $sectionMoveStyle = '';
        $_jsadminPhp = WB_PATH . '/modules/jsadmin/jsadmin.php';
        if (file_exists($_jsadminPhp)) {
            require_once $_jsadminPhp;
            if (get_setting('mod_jsadmin_ajax_order_sections', '1')) {
                $sectionMoveStyle = ' style="display:none"';
            }
        }

        if ($iSectionsCount > 0) {
            while ($section = $rSections->fetchRow(MYSQLI_ASSOC)) {
                if (!is_numeric(array_search($section['module'], $module_permissions))) {
                    // Get the modules real name
                    $sLinkEditSection = '';
                    if (!$database->fetchValue('SELECT `name` FROM `{TP}addons` WHERE `directory` = ?', [$section['module']]) || !file_exists(WB_PATH . '/modules/' . $section['module'])) {
                        $sLinkEditSection = '<span class="module_disabled">' . $section['module'] . '</span>';
                    }

                    // Get correct section anchor
                    // We definitely need a section anchor in the Backend (no matter if it's set to empty for the Frontend)
                    // Therefore, if SEC_ANCHOR is empty, in the backend we will use 'sec_anchor_' instead.
                    $sSecAnchor = '#' . (defined('SEC_ANCHOR') && SEC_ANCHOR ? SEC_ANCHOR : 'sec_anchor_');

                    // Prepare the Section Link
                    $sLinkTpl = '<a id="sid{SECTION_ID}" href="{LINK}{EOS}{SEC_ANCHOR}">{MODULE_NAME}</a>';
                    $aReplacements = array(
                        'SECTION_ID' => $section['section_id'],
                        'MODULE_NAME' => $admin->get_module_name($section['module']),
                        'LINK' => ADMIN_URL . '/pages/modify.php?page_id=' . $aPage['page_id'],
                        'EOS' => (defined('EDIT_ONE_SECTION') && EDIT_ONE_SECTION) ? '&amp;wysiwyg=' . $section['section_id'] : '',
                        'SEC_ANCHOR' => $sSecAnchor . $section['section_id'],
                    );

                    if (SECTION_BLOCKS) {
                        if ($sLinkEditSection == '') {
                            $sLinkEditSection = replace_vars($sLinkTpl, $aReplacements, '{%s}');
                        }

                        $input_attribute = 'input_normal';
                        $oTemplate->set_var(
                            array(
                                'STYLE_DISPLAY_SECTION_BLOCK' => ' style="visibility:visible;"',
                                'NAME_SIZE' => 300,
                                'INPUT_ATTRIBUTE' => $input_attribute,
                                'VAR_SECTION_ID' => $section['section_id'],
                                'VAR_SECTION_IDKEY' => $admin->getIDKEY($section['section_id'], 'section'),
                                'VAR_POSITION' => $section['position'],
                                'LINK_MODIFY_URL_VAR_MODUL_NAME' => $sLinkEditSection,
                                'SELECT' => '',
                                'SET_NONE_DISPLAY_OPTION' => '',
                            )
                        );
                        // Add block options to the section_list
                        $oTemplate->clear_var('block_list');
                        foreach ($block as $number => $name) {
                            $oTemplate->set_var('NAME', htmlentities(strip_tags($name)));
                            $oTemplate->set_var('VALUE', $number);
                            $oTemplate->set_var('SIZE', 1);
                            if ($section['block'] == $number) {
                                $oTemplate->set_var('SELECTED', ' selected="selected"');
                            } else {
                                $oTemplate->set_var('SELECTED', '');
                            }
                            $oTemplate->parse('block_list', 'block_block', true);
                        }
                    } else {
                        if ($sLinkEditSection == '') {
                            $sLinkEditSection = replace_vars($sLinkTpl, $aReplacements, '{%s}');
                        }

                        $input_attribute = 'input_normal';
                        $oTemplate->set_var(
                            array(
                                'STYLE_DISPLAY_SECTION_BLOCK' => ' style="visibility:hidden;"',
                                'NAME_SIZE' => 300,
                                'INPUT_ATTRIBUTE' => $input_attribute,
                                'VAR_SECTION_ID' => $section['section_id'],
                                'VAR_SECTION_IDKEY' => $admin->getIDKEY($section['section_id'], 'section'),
                                'VAR_POSITION' => $section['position'],
                                'LINK_MODIFY_URL_VAR_MODUL_NAME' => $sLinkEditSection,
                                'NAME' => htmlentities(strip_tags($block[1])),
                                'VALUE' => 1,
                                'SET_NONE_DISPLAY_OPTION' => '',
                            )
                        );
                    }
                    // named sections patch
                    $oTemplate->set_var('NAMESECTION', $section['namesection']);
                    // Insert icon and images
                    $oTemplate->set_var(
                        array(
                            'CLOCK_16_PNG' => 'clock_16.png',
                            'CLOCK_DEL_16_PNG' => 'clock_del_16.png',
                            'DELETE_16_PNG' => 'delete_16.png',
                        )
                    );
                    // Calendar values. {VALUE_PUBL_*} = the display format, as
                    // backend themes have always used them (the form posts that
                    // text back); {VALUE_PUBL_*_ISO} = wall time in the user's
                    // zone for themes that show it via flatpickr's altInput and
                    // post ISO (shipped themes; sections_save.php takes both).
                    foreach (['START' => 'publ_start', 'END' => 'publ_end'] as $key => $col) {
                        $ts   = (int) $section[$col];
                        $user = $ts === 0 ? null : DateTimeFormat::toUser($ts);
                        $oTemplate->set_var('VALUE_PUBL_' . $key, $user ? $user->format($fp_php_format) : '');
                        $oTemplate->set_var('VALUE_PUBL_' . $key . '_ISO', $user ? $user->format('Y-m-d H:i:s') : '');
                    }
                    // Insert icons up and down.
                    // When D&D is active: links stay in DOM (dragdrop.js detects rows via href)
                    // but are hidden via inline style. When D&D is off: links are fully visible.
                    if ($section['position'] != 1) {
                        $oTemplate->set_var(
                            'VAR_MOVE_UP_URL',
                            '<a href="' . ADMIN_URL . '/pages/move_up.php?page_id=' . $page_id . '&amp;section_id=' . $section['section_id'] . '&amp;movekey=' . $admin->pagesMoveKey() . '"' . $sectionMoveStyle . '>
                            <img src="' . THEME_URL . '/images/up_16.png" alt="{TEXT_MOVE_UP}" />
                            </a>'
                        );
                    } else {
                        $oTemplate->set_var('VAR_MOVE_UP_URL', '');
                    }
                    if ($section['position'] != $iSectionsCount) {
                        $oTemplate->set_var(
                            'VAR_MOVE_DOWN_URL',
                            '<a href="' . ADMIN_URL . '/pages/move_down.php?page_id=' . $page_id . '&amp;section_id=' . $section['section_id'] . '&amp;movekey=' . $admin->pagesMoveKey() . '"' . $sectionMoveStyle . '>
                            <img src="' . THEME_URL . '/images/down_16.png" alt="{TEXT_MOVE_DOWN}" />
                            </a>'
                        );
                    } else {
                        $oTemplate->set_var('VAR_MOVE_DOWN_URL', '');
                    }
                } else {
                    continue;
                }

                $oTemplate->set_var(
                    array(
                        'DISPLAY_DEBUG' => ' style="visibility="visible;"',
                        'TEXT_SID' => 'SID',
                        'DEBUG_COLSPAN_SIZE' => 9,
                    )
                );
                if ($debug) {
                    $oTemplate->set_var(
                        array(
                            'DISPLAY_DEBUG' => ' style="visibility="visible;"',
                            'TEXT_PID' => 'PID',
                            'TEXT_SID' => 'SID',
                            'POSITION' => $section['position'],
                        )
                    );
                } else {
                    $oTemplate->set_var(
                        array(
                            'DISPLAY_DEBUG' => ' style="display:none;"',
                            'TEXT_PID' => '',
                            'POSITION' => '',
                        )
                    );
                }
                $oTemplate->parse('section_list', 'section_block', true);
            }
        }

        // Now add the calendars -- remember to set the range to [1970, 2037] if the date is used as timestamp!
        // The loop is simply a copy from above.
        $rSections = $database->query(
            'SELECT `section_id`, `module` FROM `{TP}sections` WHERE `page_id` = ? ORDER BY `position` ASC',
            [$page_id]
        );

        $iSectionsCount = $rSections->numRows();
        if ($iSectionsCount > 0) {
            while ($section = $rSections->fetchRow(MYSQLI_ASSOC)) {
                // Get the modules real name
                $module_name = $database->fetchValue('SELECT `name` FROM `{TP}addons` WHERE `directory` = ?', [$section['module']]);

                if (!is_numeric(array_search($section['module'], $module_permissions))) {
                    $oTemplate->set_var(
                        array(
                            'fp_locale_key'   => $fp_locale_key,
                            'fp_dateFormat'   => $fp_dateFormat,
                            'fp_use_time'     => $fp_use_time ? 'true' : 'false',
                            // ISO + altInput (page_calendar.js uses it when the theme sets fpConfig).
                            // Pretty-printed on purpose: phplib's "remove unknowns" would strip a
                            // {…} without whitespace; HEX_TAG keeps "</script>" out of the block.
                            'fp_config'       => json_encode(DateTimeFormat::pickerConfig($fp_use_time, [
                                                     'allowInput'    => true,
                                                     'disableMobile' => true,
                                                 ]), JSON_PRETTY_PRINT | JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
                            'start_date'      => 'start_date' . $section['section_id'],
                            'end_date'        => 'end_date' . $section['section_id'],
                            'trigger_start'   => 'trigger_start' . $section['section_id'],
                            'trigger_end'     => 'trigger_stop' . $section['section_id'],
                        )
                    );
                }
                $oTemplate->parse('calendar_list', 'calendar_block', true);
            }
        }

        // Work-out if we should show the "Add Section" form

        $rSections = $database->query(
            "SELECT `section_id` FROM `{TP}sections` WHERE `page_id` = ? AND `module` = 'menu_link'",
            [$page_id]
        );
        if ($rSections->numRows() == 0) {
            // Query for all the Modules which should appear in the dropdown menu
            $sWhereAnd = " AND `directory` != 'menu_link' ";
            if (defined("MENU_LINK_TRANSFORMER") && MENU_LINK_TRANSFORMER == true) {
                $sWhereAnd = "";
            }
            $sSql = "SELECT `name`,`directory`,`type` FROM `{TP}addons` 
                        WHERE `type` = 'module' AND `function` LIKE '%page%'
                        " . $sWhereAnd . " 
                        ORDER BY `name`";
            $rResult = $database->query($sSql);

            if ($rResult->numRows() > 0) {
                while ($module = $rResult->fetchRow(MYSQLI_ASSOC)) {
                    // Check if user is allowed to use this module   echo  $module['directory'],'<br />';
                    if (!is_numeric(array_search($module['directory'], $module_permissions))) {
                        $oTemplate->set_var('VALUE', $module['directory']);
                        $oTemplate->set_var('NAME', $admin->get_module_name($module['directory']));
                        $defaultModule = !empty($_SESSION['DEFAULT_MODULE']) ? $_SESSION['DEFAULT_MODULE'] : 'wysiwyg';
                        if ($module['directory'] == $defaultModule) {
                            $oTemplate->set_var('SELECTED', ' selected="selected"');
                        } else {
                            $oTemplate->set_var('SELECTED', '');
                        }
                        $oTemplate->parse('module_list', 'module_block', true);
                    } else {
                        continue;
                    }
                }
            }
        }

        $oTemplate->parse('main', 'main_block', false);
        $oTemplate->pparse('output', 'page');
        // include the required file for Javascript admin
        $sFile = WB_PATH . '/modules/jsadmin/jsadmin_backend_include.php';
        if (file_exists($sFile)) {
            include $sFile;
        }
        break;
}

// Print admin footer
$admin->print_footer();
