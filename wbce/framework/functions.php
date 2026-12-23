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

// Prevent  this  file  from  being  accessed  directly
defined('WB_PATH') or die('No direct access allowed');

// load_* functions are now in a separate file to work with the new, 
// stand alone `wbce_installer`
require_once __DIR__ . '/functions.load_addons.php';

// advisories about installed addons (end of install/update.php, start page)
require_once ADMIN_PATH . '/interface/update_functions.php';

// Define that this file has been loaded
define('FUNCTIONS_FILE_LOADED', true);

if (!function_exists('str_contains')) {
    /**
     * str_contains Checks if a string contains a given substring.
     *
     * This function is a fallback for PHP versions lower than 8.0.0, 
     * which do not have the built-in `str_contains()` function.
     *
     * @param string $haystack The string to search within.
     * @param string $needle The substring to search for.
     * @return bool true if the substring is found, false otherwise.
     */
    function str_contains($haystack, $needle) {
        return !empty($needle) && false !== strpos($haystack, $needle);
    }
}

/**
 * @brief
 * @return  array
 */
function get_home_folders()
{
    global $database, $admin;
    $home_folders = array();
    // Only return home folders is this feature is enabled
    // and user is not admin
    //    if(HOME_FOLDERS AND ($_SESSION['GROUP_ID']!='1')) {
    if (HOME_FOLDERS and (!in_array('1', explode(',', $_SESSION['GROUPS_ID'])))) {
        $query_home_folders = $database->query(
            'SELECT `home_folder` FROM `{TP}users` WHERE `home_folder` != ?',
            [$admin->get_home_folder()]
        );
        if ($query_home_folders->numRows() > 0) {
            while ($folder = $query_home_folders->fetchRow()) {
                $home_folders[$folder['home_folder']] = $folder['home_folder'];
            }
        }
        function remove_home_subs($sDirPath = '/', $home_folders = '')
        {
            if (($handle = opendir(WB_PATH . MEDIA_DIRECTORY . $sDirPath))) {
                // Loop through the dirs to check the home folders sub-dirs are not shown
                while (false !== ($file = readdir($handle))) {
                    if ($file[0] != '.' && $file != 'index.php') {
                        if (is_dir(WB_PATH . MEDIA_DIRECTORY . $sDirPath . '/' . $file)) {
                            if ($sDirPath != '/') {
                                $file = $sDirPath . '/' . $file;
                            } else {
                                $file = '/' . $file;
                            }
                            foreach ($home_folders as $hf) {
                                $hf_length = strlen($hf);
                                if ($hf_length > 0) {
                                    if (substr($file, 0, $hf_length + 1) == $hf) {
                                        $home_folders[$file] = $file;
                                    }
                                }
                            }
                            $home_folders = remove_home_subs($file, $home_folders);
                        }
                    }
                }
            }
            return $home_folders;
        }

        $home_folders = remove_home_subs('/', $home_folders);
    }
    return $home_folders;
}


/**
 * @brief  returns a list of directories beyound /wb/media
 *         which are ReadOnly for current user
 *
 * @param object &$wb : $wb from frontend or $admin from backend
 * @return array: list of ro-dirs
 */
function media_dirs_ro(&$wb)
{
    global $database;
    // if user is admin or home-folders not activated then there are no restrictions
    $allow_list = array();
    if ($wb->get_group_id() == 1 || !HOME_FOLDERS) {
        return array();
    }
    // at first read any dir and subdir from /media
    $full_list = directory_list(WB_PATH . MEDIA_DIRECTORY);
    // add own home_folder to allow-list
    if ($wb->get_home_folder()) {
        $allow_list[] = $wb->get_home_folder();
    }
    $curr_groups = $wb->get_groups_id(); // get groups of current user

    // if current user is in admin-group
    if (($admin_key = array_search('1', $curr_groups)) !== false) {
        unset($curr_groups[$admin_key]); // remove admin-group from list

        // search for all users where the current user is admin from
        foreach ($curr_groups as $group) {
            // FIND_IN_SET is registered as UDF for SQLite - no driver branch needed
            $sSql = "SELECT `home_folder`
                     FROM `{TP}users`
                     WHERE `home_folder` <> ''
                       AND `user_id` <> ?
                       AND FIND_IN_SET(?, `groups_id`) > 0";
            if ($res_hf = $database->query($sSql, [$wb->get_user_id(), $group])) {
                while ($rec_hf = $res_hf->fetchrow()) {
                    $allow_list[] = $rec_hf['home_folder'];
                }
            }
        }
    }
    $tmp_array = $full_list;
    $array = array(); // create a list for readonly dir
    while (sizeof($tmp_array) > 0) {
        $tmp = array_shift($tmp_array);
        $x = 0;
        while ($x < sizeof($allow_list)) {
            if (strpos($tmp, $allow_list[$x])) {
                $array[] = $tmp;
            }
            $x++;
        }
    }
    $full_list = array_diff($full_list, $array);
    $tmp = array();
    $full_list = array_merge($tmp, $full_list);
    return $full_list;
}

/**
 * @brief  returns a list of directories beyound /wb/media
 *         which are ReadWrite for current user
 *
 * @param object &$wb $wb from frontend or $admin from backend
 * @return array  list of rw-dirs
 */
function media_dirs_rw(&$wb)
{
    global $database;
    // if user is admin or home-folders not activated then there are no restrictions
    // at first read any dir and subdir from /media
    $full_list = directory_list(WB_PATH . MEDIA_DIRECTORY);
    $array = array();
    $allow_list = array();
    if (($wb->isInGroup('1')) && !HOME_FOLDERS) {
        return $full_list;
    }
    // add own home_folder to allow-list
    if ($wb->get_home_folder()) {
        $allow_list[] = $wb->get_home_folder();
    } else {
        $array = $full_list;
    }
    // get groups of current user
    $curr_groups = $wb->get_groups_id();
    // if current user is in admin-group
    if (($admin_key = array_search('1', $curr_groups)) == true) {
        // remove admin-group from list
        // unset($curr_groups[$admin_key]);
        // search for all users where the current user is admin from
        foreach ($curr_groups as $group) {
            // FIND_IN_SET is registered as UDF for SQLite - no driver branch needed
            $sSql = "SELECT `home_folder`
                     FROM `{TP}users`
                     WHERE `home_folder` <> ''
                       AND `user_id` <> ?
                       AND FIND_IN_SET(?, `groups_id`) > 0";
            if ($res_hf = $database->query($sSql, [$wb->get_user_id(), $group])) {
                while ($rec_hf = $res_hf->fetchrow()) {
                    $allow_list[] = $rec_hf['home_folder'];
                }
            }
        }
    }

    $tmp_array = $full_list;
    // create a list for readwrite dir
    while (sizeof($tmp_array) > 0) {
        $tmp = array_shift($tmp_array);
        $x = 0;
        while ($x < sizeof($allow_list)) {
            if (strpos($tmp, $allow_list[$x])) {
                $array[] = $tmp;
            }
            $x++;
        }
    }
    $tmp = array();
    $array = array_unique($array);
    $full_list = array_merge($tmp, $array);
    unset($array);
    unset($allow_list);
    return $full_list;
}


/**
 * @brief   Function to chmod files and directories
 *
 * @param string $name
 * @return  bool
 */
function change_mode(string $name): bool
{
    // Early return for Windows - chmod has very limited effect
    if (PHP_OS_FAMILY === 'Windows') {
        return true;
    }

    // Not Windows → proceed with chmod
    
	if (!file_exists($name)) {
        return false;
    }

    $mode = is_dir($name) ? OCTAL_DIR_MODE : OCTAL_FILE_MODE;

    $umask = umask(0);
    $result = chmod($name, $mode);
    umask($umask);

    return $result;
}

/**
 * @brief   Checks if a page has a parent and returns the parent ID if it exists.
 *
 * @param   int $page_id  The ID of the page to check
 * @return  int|false     Returns the parent ID if the page has a parent (parent != 0),
 *                         otherwise returns false.
 */
function is_parent(int $page_id): int|false
{
    $parent = $GLOBALS['database']->fetchValue(
        'SELECT `parent` FROM `{TP}pages` WHERE `page_id` = ?',
        [(int) $page_id]
    );

    // If no row was found or parent is 0, return false
    return ($parent === '' || $parent == 0) ? false : (int) $parent;
}

/**
 * @brief   Function to work out the level of a specific page
 *
 * @param   int  $page_id
 * @return  int  The level of the page
 */
function level_count(int $page_id): int
{
    global $database;
    // Get page parent
    $iParentID = $database->fetchValue(
        'SELECT `parent` FROM `{TP}pages` WHERE `page_id` = ?',
        [(int)$page_id]
    );
    if ($iParentID > 0) {
        // Get the level of the parent
        $iLevel = $database->fetchValue(
            'SELECT `level` FROM `{TP}pages` WHERE `page_id` = ?',
            [(int)$iParentID]
        );
        return $iLevel + 1;
    } else {
        return 0;
    }
}

/**
 * @brief   Returns the root parent page ID for a given page.
 *
 * @param   int $page_id The page ID to find the root parent for
 * @return  int The root parent page ID
 */
function root_parent(int $page_id): int
{
    global $database;

    $pageRow = $database->fetchRow(
        'SELECT `parent`, `level` FROM `{TP}pages` WHERE `page_id` = ?',
        [(int) $page_id]
    );

    if (!$pageRow) return 0; // guard: page has no parent

    if ($pageRow['level'] == 1) {
        return (int) $pageRow['parent'];
    } elseif ($pageRow['parent'] == 0) {
        return $page_id;
    } else {
        $parentsArray = array_reverse(get_parent_ids($page_id));
        return (int) $parentsArray[0];
    }
}

/**
 * @brief   Function to get page title
 *
 * @param   int $page_id
 * @return  string  The page title
 */
function get_page_title(int $page_id): string
{
    return $GLOBALS['database']->fetchValue(
        'SELECT `page_title` FROM `{TP}pages` WHERE `page_id` = ?',
        [(int)$page_id]
    );
}

/**
 * @brief   Function to get a pages menu title
 *
 * @param int $page_id
 * @return  string  The menu title
 */
function get_menu_title(int $page_id): string
{
    return $GLOBALS['database']->fetchValue(
        'SELECT `menu_title` FROM `{TP}pages` WHERE `page_id` = ?',
        [(int)$page_id]
    );
}

/**
 * @brief   Function to get the page a section sits on
 *
 * @param   int $section_id
 * @return  int  The page ID, 0 if there is no such section
 */
function get_sections_page_id(int $section_id): int
{
    return (int) $GLOBALS['database']->fetchValue(
        'SELECT `page_id` FROM `{TP}sections` WHERE `section_id` = ?',
        [$section_id]
    );
}
/**
 * @brief   Function to get all parent page titles
 *
 * @param   int $iParentID
 * @return  array
 */
function get_parent_titles(int $iParentID): array
{
    $aTitles[] = get_menu_title($iParentID);
    if (is_parent($iParentID) != false) {
        $aParentTitles = get_parent_titles(is_parent($iParentID));
        $aTitles = array_merge($aTitles, $aParentTitles);
    }
    return $aTitles;
}

/**
 * @brief   Function to get all parent page id's
 *
 * @param   int $iParentID
 * @return  array
 */
function get_parent_ids(int $iParentID): array
{
    $aIDs[] = $iParentID;
    if (is_parent($iParentID) != false) {
        $aParentIDs = get_parent_ids(is_parent($iParentID));
        $aIDs = array_merge($aIDs, $aParentIDs);
    }
    return $aIDs;
}

/**
 * @brief   Function to genereate page trail
 *
 * @param   int $page_id
 * @return  string
 */
function get_page_trail(int $page_id): string
{
    return implode(',', array_reverse(get_parent_ids($page_id)));
}

/**
 * @brief   Function to get all sub pages id's
 *
 * @param  int   $iParentID
 * @param  array $aSubs
 * @return array
 */
function get_subs(int $iParentID, array $aSubs = []): array
{
    global $database;

    $children = $database->fetchAll(
        'SELECT `page_id` FROM `{TP}pages` WHERE `parent` = ?',
        [$iParentID]
    );

    foreach ($children as $child) {
        $aSubs[] = (int)$child['page_id'];
        $aSubs   = get_subs((int)$child['page_id'], $aSubs);
    }

    return $aSubs;
}

/**
 * All sections of a page, keyed by section_id, in page order.
 *
 * A global function in WBCE 1.6 (class.wb.php), kept because modules and
 * templates call it without an object. Wbce::get_page_sections() builds on
 * it and adds the translated 'module_name'.
 *
 * @param  int|null $iPageID               null = the current page (PAGE_ID / $page_id)
 * @param  bool     $bExcludeNonPublicised skip sections outside their publication window
 * @return array<int, array<string, mixed>> rows of {TP}sections; [] for no/unknown page
 */
function get_page_sections(?int $iPageID = null, bool $bExcludeNonPublicised = false): array
{
    global $database;

    if ($iPageID === null) {
        $iPageID = (int) (defined('PAGE_ID') ? PAGE_ID : ($GLOBALS['page_id'] ?? 0));
    }
    if ($iPageID <= 0) {
        return [];
    }

    $aRows = $database->fetchAll(
        'SELECT * FROM `{TP}sections` WHERE `page_id` = ? ORDER BY `position`',
        [$iPageID]
    );

    $iNow      = time();
    $aSections = [];
    foreach ($aRows as $rec) {
        if ($bExcludeNonPublicised) {
            $iStart = (int) $rec['publ_start'];
            $iEnd   = (int) $rec['publ_end'];
            if (($iStart !== 0 && $iNow < $iStart) || ($iEnd !== 0 && $iNow > $iEnd)) {
                continue;
            }
        }
        $aSections[(int) $rec['section_id']] = $rec;
    }
    return $aSections;
}

/**
 * Does a page have at least one section of the given module?
 *
 * A global function in WBCE 1.6 (class.wb.php), kept for modules and
 * templates that load assets only where their module is used.
 *
 * @param  string   $sModuleDir module directory name, e.g. 'news_img'
 * @param  int|null $iPageID    null = the current page
 * @return bool
 */
function is_module_on_page(string $sModuleDir = '', ?int $iPageID = null): bool
{
    $sModuleDir = strtolower($sModuleDir);
    if ($sModuleDir === '') {
        return false;
    }
    foreach (get_page_sections($iPageID) as $aSection) {
        if ($aSection['module'] === $sModuleDir) {
            return true;
        }
    }
    return false;
}



/**
 * @brief   Function as replacement for php's htmlspecialchars()
 *          Will not mangle HTML-entities
 *
 * @param string $sStr
 * @return  string
 */
function my_htmlspecialchars($sStr)
{
    $sStr = preg_replace('/&(?=[#a-z0-9]+;)/i', '__amp;_', $sStr);
    $sStr = strtr($sStr, array('<' => '&lt;', '>' => '&gt;', '&' => '&amp;', '"' => '&quot;', '\'' => '&#39;'));
    $sStr = preg_replace('/__amp;_(?=[#a-z0-9]+;)/i', '&', $sStr);
    return ($sStr);
}

/**
 * @brief   Convert a string from mixed html-entities/umlauts to pure $charset_out-umlauts
 *          Will replace all numeric and named entities except &gt; &lt; &apos; &quot; &#039; &nbsp;
 *          In case of error the returned string is unchanged, and a message is emitted.
 *
 * @param string $sStr
 * @param string $charset_out
 * @return  string
 */
function entities_to_umlauts($sStr, $charset_out = DEFAULT_CHARSET)
{
    require_once WB_PATH . '/framework/functions-utf8.php';
    return entities_to_umlauts2($sStr, $charset_out);
}

/**
 * @brief   Will convert a string in $charset_in encoding to a pure ASCII string with HTML-entities.
 *          In case of error the returned string is unchanged, and a message is emitted.
 *
 * @param string $sStr
 * @param string $charset_in
 * @return  string
 */
function umlauts_to_entities($sStr, $charset_in = DEFAULT_CHARSET)
{
    require_once WB_PATH . '/framework/functions-utf8.php';
    return umlauts_to_entities2($sStr, $charset_in);
}

/**
 * @brief   Function to convert a page title to a page filename
 *
 * @param string $sStr
 * @return  string
 */
function page_filename($sStr)
{
    require_once WB_PATH . '/framework/functions-utf8.php';
    $sStr = entities_to_7bit($sStr);
    // Now remove all bad characters
    $aBadChars = array(
        '\'',
        '"',
        '`',
        '!',
        '@',
        '#',
        '$',
        '%',
        '^',
        '&',
        '*',
        '=',
        '+',
        '|',
        '/',
        '\\',
        ';',
        ':',
        ',',
        '?',
        '[',
        ']',
        '<',
        '>',
        '{', // in page_filename only
        '}', // in page_filename only
        '(', // in page_filename only
        ')', // in page_filename only

        //   '~', // in media only
        //   '<', // in media only
        //   '>'  // in media only
    );
    $sStr = str_replace($aBadChars, '', $sStr);
    // replace multiple dots in filename to single dot and (multiple) dots at the end of the filename to nothing
    $sStr = preg_replace(array('/\.+/', '/\.+$/'), array('.', ''), $sStr);
    // Now replace spaces with page spcacer
    $sStr = trim($sStr);
    $sStr = preg_replace('/(\s)+/', PAGE_SPACER, $sStr);
    // Now convert to lower-case
    $sStr = strtolower($sStr);
    // If there are any weird language characters, this will protect us against possible problems they could cause
    $sStr = str_replace(array('%2F', '%'), array('/', ''), urlencode($sStr));
    // Finally, return the cleaned string
    return $sStr;
}


/**
 * @brief  Get the path of pages access file
 *
 * @param int $iPageID
 * @return string
 */
function getAccessFilePath($iPageID)
{
    global $database;
    $sDbLink = $database->fetchValue(
        'SELECT `link` FROM `{TP}pages` WHERE `page_id` = ?',
        [(int)$iPageID]
    );
    $sFilePath = WB_PATH . PAGES_DIRECTORY . $sDbLink . PAGE_EXTENSION;
    return $sFilePath;
}

/**
 * @brief   Function to convert a desired media filename to a clean mediafilename
 *
 * @param string $sStr
 * @return  string
 */
function media_filename($sStr)
{
    require_once WB_PATH . '/framework/functions-utf8.php';
    $sStr = entities_to_7bit($sStr);
    // Now remove all bad characters
    $aBadChars = array(
        '\'',
        '"',
        '`',
        '!',
        '@',
        '#',
        '$',
        '%',
        '^',
        '&',
        '*',
        '=',
        '+',
        '|',
        '/',
        '\\',
        ';',
        ':',
        ',',
        '?',
        '[',
        ']',
        '<',
        '>',
        //  '{', // in page_filename only
        //  '}', // in page_filename only
        //  '(', // in page_filename only
        //  ')', // in page_filename only

        '~', // in media only
        '<', // in media only
        '>'  // in media only
    );
    $sStr = str_replace($aBadChars, '', $sStr);
    // replace multiple dots in filename to single dot and (multiple) dots at the end of the filename to nothing
    $sStr = preg_replace(array('/\.+/', '/\.+$/', '/\s/'), array('.', '', '_'), $sStr);
    // Clean any page spacers at the end of string
    $sStr = trim($sStr);
    // Finally, return the cleaned string
    return $sStr;
}

/**
 * @brief   Global page_link() — works in any context (backend, frontend,
 *          FEE) by trying whichever context object is actually set, instead
 *          of assuming $admin (backend-only — broke on the frontend/FEE,
 *          where only $wb or $fee exist). All three ($wb, $admin, $fee)
 *          inherit Wbce::pageLink(), so whichever is present just works.
 *          This is now the ONLY page_link() definition in core — the old
 *          duplicate in frontend.functions.php (which also had a real bug:
 *          it referenced an undefined $link instead of its own parameter)
 *          has been removed.
 *
 * @param  int|string|null $linkId  Page ID or link string
 * @return string                   Full URL to the page, or '' if no
 *                                  context object is available at all.
 */
if (!function_exists('page_link')) {
    function page_link($linkId = null): string
    {
        foreach (['wb', 'admin', 'fee'] as $g) {
            if (isset($GLOBALS[$g]) && method_exists($GLOBALS[$g], 'pageLink')) {
                return $GLOBALS[$g]->pageLink($linkId);
            }
        }
        return '';
    }
}

/**
 * Make sure var/ carries the files that close it for direct web access.
 *
 * var/ holds the SQLite database (var/database/), logs, backups and caches.
 * Shipped with the core, recreated here when missing (FTP clients often skip
 * dotfiles); installer and updater call this. An existing file is replaced
 * only when it is word for word an earlier shipped version (see
 * varOutdatedFileHashes()); anything else may carry local adjustments and
 * is left alone.
 *   - .htaccess          Apache (and LiteSpeed)
 *   - web.config         IIS
 *   - access_check.txt   probe for varDirectoryExposure(): if it can be
 *                        fetched over HTTP, var/ is not protected
 * nginx reads neither file — there the server config must deny var/; the
 * start page tells administrators when that is needed (varExposureHint()).
 *
 * @param  string|null $sDir  the directory to protect; default WB_PATH/var
 * @return bool true if var/.htaccess is in place afterwards
 */
function protectVarDirectory(?string $sDir = null): bool
{
    $sDir ??= WB_PATH . '/var';
    if (!is_dir($sDir)) {
        return false;
    }
    $aFiles = [
        '.htaccess'        => varHtaccessContent(),
        'web.config'       => varWebConfigContent(),
        'access_check.txt' => varAccessCheckContent(),
    ];
    $aOutdated = varOutdatedFileHashes();
    foreach ($aFiles as $sName => $sContent) {
        $sFile = $sDir . '/' . $sName;
        if (is_file($sFile)) {
            $sHash = sha1(str_replace("\r\n", "\n", (string) @file_get_contents($sFile)));
            if (!in_array($sHash, $aOutdated[$sName] ?? [], true)) {
                continue;
            }
        }
        @file_put_contents($sFile, $sContent);
    }
    return is_file($sDir . '/.htaccess');
}

/**
 * Content of the block protectMediaDirectory() keeps in media/.htaccess.
 *
 * Uploaded SVG/HTML/XML files execute script in the site's origin when they
 * are opened directly, i.e. with the rights of the logged-in administrator.
 * The CSP "sandbox" gives such a document a unique origin and blocks its
 * script; SVGs embedded as <img> are unaffected.
 */
function mediaHtaccessBlock(): string
{
    return "# BEGIN WBCE media protection\n"
        . "# Active content in uploads must not run script when opened directly.\n"
        . "# Do not remove; protectMediaDirectory() in framework/functions.php\n"
        . "# maintains this block. nginx ignores .htaccess: add the same headers\n"
        . "# to the location serving /media/ (see docs).\n"
        . "<IfModule mod_headers.c>\n"
        . "    Header always set X-Content-Type-Options \"nosniff\"\n"
        . "    <FilesMatch \"(?i)\\.(svg|svgz|xml|xsl|xslt|html?|xhtml|xht|shtml)$\">\n"
        . "        Header always set Content-Security-Policy \"default-src 'none'; img-src 'self' data:; style-src 'unsafe-inline'; font-src 'self' data:; sandbox\"\n"
        . "    </FilesMatch>\n"
        . "</IfModule>\n"
        . "# END WBCE media protection\n";
}

/**
 * Make sure media/.htaccess carries the protection block from
 * mediaHtaccessBlock(). A missing file is created; an existing one (local
 * rules, other tools) keeps its content and gets the block appended once.
 *
 * @param  string|null $sDir  the directory to protect; default WB_PATH/media
 * @return bool true if the block is in place afterwards
 */
function protectMediaDirectory(?string $sDir = null): bool
{
    $sDir ??= WB_PATH . (defined('MEDIA_DIRECTORY') ? MEDIA_DIRECTORY : '/media');
    if (!is_dir($sDir)) {
        return false;
    }
    $sFile    = $sDir . '/.htaccess';
    $sCurrent = is_file($sFile) ? (string) @file_get_contents($sFile) : '';
    if (strpos($sCurrent, '# BEGIN WBCE media protection') !== false) {
        return true;
    }
    $sNew = $sCurrent === '' ? '' : rtrim($sCurrent) . "\n\n";
    $sNew .= mediaHtaccessBlock();
    return @file_put_contents($sFile, $sNew) !== false;
}

/**
 * Body of the probe file media/wbce_access_check.xml. An .xml file: the
 * protection block of media/.htaccess covers it, and the upload blocklist
 * (xml is on it) keeps it out of the media manager's file list.
 */
function mediaAccessCheckContent(): string
{
    return "<?xml version=\"1.0\"?>\n<!-- WBCE media protection check -->\n<check/>\n";
}

/**
 * Reads the answer to a request for the probe file.
 * true = the response carries the protection headers, false = it does not
 * (the web server ignores media/.htaccess), null = unknown (not served).
 *
 * @param  int                  $iStatus   HTTP status (0 = request failed)
 * @param  array<string,string> $aHeaders  lower-case header name => value
 * @return bool|null
 */
function mediaProtectionFromResponse(int $iStatus, array $aHeaders): ?bool
{
    if ($iStatus !== 200) {
        return null;
    }
    return str_contains(strtolower($aHeaders['content-security-policy'] ?? ''), 'sandbox')
        && str_contains(strtolower($aHeaders['x-content-type-options'] ?? ''), 'nosniff');
}

/**
 * Do uploaded SVG/HTML/XML files get the protection headers when they are
 * fetched? Requests media/wbce_access_check.xml from WB_URL and looks for
 * the Content-Security-Policy "sandbox" and "nosniff" of media/.htaccess.
 * "Protected" and "unknown" are cached for a day (setting
 * media_protection_check); "not protected" is re-checked on every call, so
 * the warning goes away as soon as the server is fixed.
 *
 * @param  bool $bForce  ignore the cached answer
 * @return bool|null     true = protected, false = NOT protected, null = unknown
 *                       (the server cannot reach itself, the probe is not served)
 */
function mediaProtectionStatus(bool $bForce = false): ?bool
{
    $sMedia = defined('MEDIA_DIRECTORY') ? MEDIA_DIRECTORY : '/media';
    $sDir   = WB_PATH . $sMedia;
    if (!is_dir($sDir)) {
        return null;
    }

    $sCached = (string) Settings::get('media_protection_check', '');
    if (!$bForce && preg_match('/^(\d+)\|([1u])$/', $sCached, $m) && time() - (int) $m[1] < 86400) {
        return $m[2] === 'u' ? null : true;
    }

    $sProbe = $sDir . '/wbce_access_check.xml';
    if (!is_file($sProbe)) {
        @file_put_contents($sProbe, mediaAccessCheckContent());
    }
    if (!is_file($sProbe)) {
        return null;
    }

    $sUrl     = rtrim(WB_URL, '/') . $sMedia . '/wbce_access_check.xml';
    $iStatus  = 0;
    $aHeaders = [];
    $aLines   = [];
    if (function_exists('curl_init')) {
        $ch = curl_init($sUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER         => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_TIMEOUT        => 3,
            CURLOPT_CONNECTTIMEOUT => 2,
            // the site fetches its own file; a self-signed certificate must
            // not turn the check into "unknown"
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
        ]);
        $sResponse = (string) curl_exec($ch);
        $iStatus   = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $aLines    = explode("\n", substr($sResponse, 0, (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE)));
    } else {
        $ctx = stream_context_create([
            'http' => ['timeout' => 3, 'ignore_errors' => true, 'follow_location' => 0],
            'ssl'  => ['verify_peer' => false, 'verify_peer_name' => false],
        ]);
        $rStream = @fopen($sUrl, 'r', false, $ctx);
        if ($rStream !== false) {
            $aLines = stream_get_meta_data($rStream)['wrapper_data'] ?? [];
            fclose($rStream);
        }
        if (isset($aLines[0]) && preg_match('#\s(\d{3})\s#', $aLines[0] . ' ', $m)) {
            $iStatus = (int) $m[1];
        }
    }
    foreach ($aLines as $sLine) {
        if (strpos((string) $sLine, ':') !== false) {
            [$sName, $sValue] = explode(':', (string) $sLine, 2);
            $aHeaders[strtolower(trim($sName))] = trim($sValue);
        }
    }

    $bResult = mediaProtectionFromResponse($iStatus, $aHeaders);
    // false is not stored: it is looked up again every time
    Settings::set('media_protection_check', $bResult === false ? '' : time() . '|' . ($bResult === null ? 'u' : '1'));
    return $bResult;
}

/**
 * Start-page warning for a media/ whose protection headers do not arrive
 * (see mediaProtectionStatus()): what is wrong and the lines to add to the
 * web server. HTML.
 */
function mediaProtectionHint(): string
{
    global $MESSAGE;
    $e = fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');

    $sMedia   = defined('MEDIA_DIRECTORY') ? MEDIA_DIRECTORY : '/media';
    $sUrlPath = rtrim((string) parse_url(WB_URL, PHP_URL_PATH), '/') . $sMedia . '/';
    $sCsp     = "default-src 'none'; img-src 'self' data:; style-src 'unsafe-inline'; font-src 'self' data:; sandbox";
    $aSnippets = [
        'nginx'  => "location ^~ {$sUrlPath} {\n"
                  . "    add_header X-Content-Type-Options \"nosniff\" always;\n"
                  . "    location ~* \\.(svg|svgz|xml|xsl|xslt|html?|xhtml|xht|shtml)\$ {\n"
                  . "        add_header X-Content-Type-Options \"nosniff\" always;\n"
                  . "        add_header Content-Security-Policy \"{$sCsp}\" always;\n"
                  . "    }\n}",
        'apache' => "# {$sUrlPath} needs mod_headers and AllowOverride FileInfo\n"
                  . "# (or the lines of media/.htaccess in the vHost config)",
    ];
    $sSoftware = strtolower((string) ($_SERVER['SERVER_SOFTWARE'] ?? ''));
    $aOrder    = str_contains($sSoftware, 'apache') ? ['apache', 'nginx'] : ['nginx', 'apache'];
    $aLabels   = ['nginx' => 'nginx', 'apache' => 'Apache'];

    $sHtml  = '<strong>' . $e($MESSAGE['START_MEDIA_UNPROTECTED'] ?? 'Uploaded SVG and HTML files are not protected.') . '</strong><br>';
    $sHtml .= $e($MESSAGE['START_MEDIA_UNPROTECTED_INFO'] ?? 'A file opened directly in the browser can run script with your rights. media/.htaccess is not applied by the web server, the headers Content-Security-Policy (sandbox) and X-Content-Type-Options (nosniff) do not arrive.');
    foreach ($aOrder as $i => $sKind) {
        $sBlock = '<pre style="text-align:left;white-space:pre-wrap;margin:.4em 0">' . $e($aSnippets[$sKind]) . '</pre>';
        $sHtml .= $i === 0
            ? '<div style="margin-top:.5em;text-align:left"><b>' . $aLabels[$sKind] . '</b>' . $sBlock . '</div>'
            : '<details style="margin-top:.3em;text-align:left"><summary>' . $aLabels[$sKind] . '</summary>' . $sBlock . '</details>';
    }
    return $sHtml;
}

/**
 * sha1 (of the content with LF line endings) of every earlier shipped version
 * of the files protectVarDirectory() maintains. A file matching one of them
 * was never edited locally and is brought up to date.
 *
 * @return array<string, string[]> file name => hashes
 */
function varOutdatedFileHashes(): array
{
    return [
        // 1.7.0 builds until 2026-11: allowed elFinder's thumbnails in var/modules/elfinder/.tmb/
        '.htaccess'  => ['3f0ec09ce55c48274265cf21fcc509d6c30683c2'],
        'web.config' => ['21fc9008bdf3c68177c7fac2e1cfdcb844919030'],
    ];
}

/**
 * Content of var/.htaccess — see protectVarDirectory(). The shipped file must
 * stay identical (tests/Framework/CoreSecurityTest.php checks that).
 *
 * @return string
 */
function varHtaccessContent(): string
{
    return <<<'HTACCESS'
    # WBCE CMS — var/ holds runtime data: the SQLite database, logs, backups,
    # caches and addon staging. None of it is meant to be fetched over HTTP.
    # No exceptions: files the browser loads belong in media/, temp/ or the
    # module folder. Kept in sync with varHtaccessContent() in
    # framework/functions.php.
    <IfModule mod_authz_core.c>
        Require all denied
    </IfModule>
    <IfModule !mod_authz_core.c>
        Order deny,allow
        Deny from all
    </IfModule>

    HTACCESS;
}

/**
 * Content of var/web.config (IIS) — see protectVarDirectory(). Denies every
 * request below var/, without exceptions. Needs IIS URL
 * Authorization; without it IIS answers var/ requests with an error, which
 * still keeps the files closed. The shipped file must stay identical
 * (tests/Framework/CoreSecurityTest.php checks that).
 *
 * @return string
 */
function varWebConfigContent(): string
{
    return <<<'WEBCONFIG'
    <?xml version="1.0" encoding="UTF-8"?>
    <!-- WBCE CMS: var/ holds runtime data (logs, backups, caches) that is not
         meant to be fetched over HTTP. Kept in sync with
         varWebConfigContent() in framework/functions.php. -->
    <configuration>
      <system.webServer>
        <security>
          <authorization>
            <remove users="*" roles="" verbs="" />
            <add accessType="Deny" users="*" />
          </authorization>
        </security>
      </system.webServer>
    </configuration>

    WEBCONFIG;
}

/**
 * Content of var/access_check.txt — the probe varDirectoryExposure() fetches.
 *
 * @return string
 */
function varAccessCheckContent(): string
{
    return "WBCE var/ access check. If this text can be read in a browser, "
         . "the var/ directory is not protected.\n";
}

/**
 * Reads the answer to a request for var/access_check.txt:
 * true = var/ is reachable over HTTP, false = closed, null = unknown.
 *
 * @param  int    $iStatus  HTTP status (0 = request failed)
 * @param  string $sBody
 * @return bool|null
 */
function varExposureFromResponse(int $iStatus, string $sBody): ?bool
{
    if ($iStatus === 200) {
        // a 200 with another body is e.g. a CMS error page: not our file
        return trim($sBody) === trim(varAccessCheckContent()) ? true : null;
    }
    if (in_array($iStatus, [401, 403, 404], true)) {
        return false;
    }
    return null;
}

/**
 * Is var/ reachable over HTTP? Fetches var/access_check.txt from WB_URL.
 * "Protected" and "unknown" are cached for a day (setting var_exposure_check);
 * "exposed" is re-checked on every call, so the warning disappears as soon as
 * the server is fixed.
 *
 * Any other directory closed with protectVarDirectory() can be checked the
 * same way, e.g. varDirectoryExposure(false, 'backups') — own cached answer
 * (setting var_exposure_check_<dir>).
 *
 * @param  bool   $bForce  ignore the cached answer
 * @param  string $sDir    directory below WB_PATH, default 'var'
 * @return bool|null       true = exposed, false = protected, null = unknown
 *                         (e.g. the server cannot reach itself — no warning
 *                         then; also for an invalid $sDir)
 */
function varDirectoryExposure(bool $bForce = false, string $sDir = 'var'): ?bool
{
    $sDir = trim(str_replace('\\', '/', $sDir), '/');
    if ($sDir === '' || !preg_match('#^[A-Za-z0-9_-]+(/[A-Za-z0-9_-]+)*$#', $sDir) || !is_dir(WB_PATH . '/' . $sDir)) {
        return null;
    }
    $sSetting = $sDir === 'var' ? 'var_exposure_check' : 'var_exposure_check_' . str_replace('/', '_', $sDir);

    $sCached = (string) Settings::get($sSetting, '');
    if (!$bForce && preg_match('/^(\d+)\|([0u])$/', $sCached, $m) && time() - (int) $m[1] < 86400) {
        return $m[2] === 'u' ? null : false;
    }
    $sProbe = WB_PATH . '/' . $sDir . '/access_check.txt';
    if (!is_file($sProbe)) {
        @file_put_contents($sProbe, varAccessCheckContent());
    }

    $sUrl    = rtrim(WB_URL, '/') . '/' . $sDir . '/access_check.txt';
    $iStatus = 0;
    $sBody   = '';
    if (function_exists('curl_init')) {
        $ch = curl_init($sUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_TIMEOUT        => 3,
            CURLOPT_CONNECTTIMEOUT => 2,
            // the site fetches its own file; a self-signed certificate must
            // not turn the check into "unknown"
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
        ]);
        $sBody   = (string) curl_exec($ch);
        $iStatus = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    } else {
        $ctx = stream_context_create([
            'http' => ['timeout' => 3, 'ignore_errors' => true, 'follow_location' => 0],
            'ssl'  => ['verify_peer' => false, 'verify_peer_name' => false],
        ]);
        // headers from the stream itself: the magic $http_response_header
        // variable is deprecated in PHP 8.5
        $aHeaders = [];
        $rStream  = @fopen($sUrl, 'r', false, $ctx);
        if ($rStream !== false) {
            $sBody    = (string) stream_get_contents($rStream);
            $aHeaders = stream_get_meta_data($rStream)['wrapper_data'] ?? [];
            fclose($rStream);
        }
        if (isset($aHeaders[0]) && preg_match('#\s(\d{3})\s#', $aHeaders[0] . ' ', $m)) {
            $iStatus = (int) $m[1];
        }
    }

    $bResult = varExposureFromResponse($iStatus, $sBody);
    Settings::set($sSetting, time() . '|' . ($bResult === null ? 'u' : ($bResult ? '1' : '0')));
    return $bResult;
}

/**
 * Start-page warning for an exposed var/ (see varDirectoryExposure()): what
 * is wrong, and how to close it on the web server at hand. The server type
 * only decides which instructions come first; all of them are listed.
 *
 * @return string HTML
 */
function varExposureHint(): string
{
    global $MESSAGE;
    $e = fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');

    $sUrlPath = rtrim((string) parse_url(WB_URL, PHP_URL_PATH), '/') . '/var/';
    $sFsPath  = rtrim(str_replace('\\', '/', WB_PATH), '/') . '/var';

    $aSnippets = [
        'nginx'  => "location ^~ {$sUrlPath} {\n    deny all;\n}",
        'apache' => "# server/vHost config (or AllowOverride AuthConfig for the web root)\n"
                  . "<Directory \"{$sFsPath}\">\n    Require all denied\n</Directory>",
        'iis'    => "var/web.config ships with WBCE and needs the IIS feature\n"
                  . "\"URL Authorization\" (Server Manager > Web Server > Security).",
    ];
    $aLabels   = ['nginx' => 'nginx', 'apache' => 'Apache', 'iis' => 'IIS'];
    $sSoftware = strtolower((string) ($_SERVER['SERVER_SOFTWARE'] ?? ''));
    $sFirst    = str_contains($sSoftware, 'iis') ? 'iis'
               : (str_contains($sSoftware, 'apache') ? 'apache' : 'nginx');
    $aOrder    = array_merge([$sFirst], array_values(array_diff(array_keys($aSnippets), [$sFirst])));

    $sHtml  = '<strong>' . $e($MESSAGE['START_VAR_EXPOSED'] ?? 'The directory var/ can be read over the web.') . '</strong><br>';
    $sHtml .= is_file(WB_PATH . '/var/.htaccess')
        ? $e($MESSAGE['START_VAR_EXPOSED_IGNORED'] ?? 'var/.htaccess is present, but the web server ignores it.')
        : $e($MESSAGE['START_VAR_EXPOSED_MISSING'] ?? 'var/.htaccess is missing and could not be created.');
    $sHtml .= ' ' . $e($MESSAGE['START_VAR_EXPOSED_HOWTO'] ?? 'Close var/ in the web server configuration:');

    foreach ($aOrder as $i => $sKind) {
        $sBlock = '<pre style="text-align:left;white-space:pre-wrap;margin:.4em 0">' . $e($aSnippets[$sKind]) . '</pre>';
        $sHtml .= $i === 0
            ? '<div style="margin-top:.5em;text-align:left"><b>' . $aLabels[$sKind] . '</b>' . $sBlock . '</div>'
            : '<details style="margin-top:.3em;text-align:left"><summary>' . $aLabels[$sKind] . '</summary>' . $sBlock . '</details>';
    }
    $sHtml .= '<div style="margin-top:.4em">'
            . $e($MESSAGE['START_VAR_EXPOSED_HOSTER'] ?? 'No access to the server configuration? Send these lines to your hosting provider.')
            . '</div>';
    return $sHtml;
}

/**
 * @brief   Create a new directory and/or protected file in the given directory
 *
 * @param string $sAbsDir
 * @param bool $bMakeDir
 * @return
 */
function createFolderProtectFile($sAbsDir = '', $bMakeDir = true)
{
    global $admin, $MESSAGE;
    $retVal = array();
    $wb_path = rtrim(str_replace('\/\\', '/', WB_PATH), '/');
    if (($sAbsDir == '') || ($sAbsDir == $wb_path)) {
        return $retVal;
    }

    if ($bMakeDir == true) {
        // Check to see if the folder already exists
        if (file_exists($sAbsDir)) {
            // $admin->print_error($MESSAGE['MEDIA_DIR_EXISTS']);
            $retVal[] = basename($sAbsDir) . '::' . $MESSAGE['MEDIA_DIR_EXISTS'];
        }
        if (!is_dir($sAbsDir) && !make_dir($sAbsDir)) {
            // $admin->print_error($MESSAGE['MEDIA_DIR_NOT_MADE']);
            $retVal[] = basename($sAbsDir) . '::' . $MESSAGE['MEDIA_DIR_NOT_MADE'];
        } else {
            change_mode($sAbsDir);
        }
    }

    if (is_writable($sAbsDir)) {
        // if(file_exists($sAbsDir.'/index.php')) { unlink($sAbsDir.'/index.php'); }
        // Create default "index.php" file
        $rel_pages_dir = str_replace($wb_path, '', dirname($sAbsDir));
        $sIndexTrail = str_repeat('../', substr_count($rel_pages_dir, '/') + 1);

        $sResponse = $_SERVER['SERVER_PROTOCOL'] . ' 301 Moved Permanently';
        $sContent =
            '<?php' . "\n" .
            '// *** This file is generated by WBCE v' . WBCE_VERSION . "\n" .
            '// *** Creation date: ' . date('c') . "\n" .
            '// *** Do not modify this file manually' . "\n" .
            '// *** WBCE will rebuild this file from time to time!!' . "\n" .
            '// *************************************************' . "\n" .
            "\t" . 'header(\'' . $sResponse . '\');' . "\n" .
            "\t" . 'header(\'Location: ' . $sIndexTrail . 'index.php\');' . "\n" .
            '// *************************************************' . "\n";
        $sFilename = $sAbsDir . '/index.php';

        // write content into file
        if (is_writable($sFilename) || !file_exists($sFilename)) {
            if (file_put_contents($sFilename, $sContent)) {
                change_mode($sFilename, 'file');
            } else {
                $retVal[] = $MESSAGE['GENERIC_BAD_PERMISSIONS'] . ' :: ' . $sFilename;
            }
        }
    } else {
        $retVal[] = $MESSAGE['GENERIC_BAD_PERMISSIONS'];
    }
    return $retVal;
}

/**
 * @brief   automatically rebuild a protect index.php file
 *
 * @param string $sDir
 * @return
 */
function rebuildFolderProtectFile($sDir = '')
{
    global $MESSAGE;
    $retVal = array();
    $sDir = rtrim(str_replace('\/\\', '/', $sDir), '/');
    try {
        $files = array();
        $files[] = $sDir;
        foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($sDir)) as $fileInfo) {
            $files[] = $fileInfo->getPath();
        }
        $files = array_unique($files);
        foreach ($files as $file) {
            $protect_file = rtrim(str_replace('\/\\', '/', $file), '/');
            $retVal[] = createFolderProtectFile($protect_file, false);
        }
    } catch (Exception $e) {
        $retVal[] = $MESSAGE['MEDIA_DIR_ACCESS_DENIED'];
    }
    return $retVal;
}

/**
 * @brief   Create a new index.php file in the pages directory
 *
 * @param string $sFilename
 * @param int $page_id
 * @param int $iLevel
 * @return
 */
function create_access_file($sFilename, $page_id, $iLevel)
{
    global $admin, $MESSAGE;
    // First make sure parent folder exists
    $parent_folders = explode('/', str_replace(WB_PATH . PAGES_DIRECTORY, '', dirname($sFilename)));
    $parents = '';
    foreach ($parent_folders as $parent_folder) {
        if ($parent_folder != '/' and $parent_folder != '') {
            $parents .= '/' . $parent_folder;
            $acces_file = WB_PATH . PAGES_DIRECTORY . $parents;
            // can only be dirs
            if (!file_exists($acces_file)) {
                if (!make_dir($acces_file)) {
                    $admin->print_error($MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE_FOLDER']);
                }
            }
        }
    }
    // The depth of the page directory in the directory hierarchy
    // '/pages' is at depth 1
    $pages_dir_depth = count(explode('/', PAGES_DIRECTORY)) - 1;
    // Work-out how many ../'s we need to get to the index page
    $sIndexTrail = '';
    for ($i = 0; $i < $iLevel + $pages_dir_depth; $i++) {
        $sIndexTrail .= '../';
    }
    $sContent =
        '<?php' . "\n" .
        '// *** This file is generated by WBCE v' . WBCE_VERSION . "\n" .
        '// *** Creation date: ' . date('c') . "\n" .
        '// *** Do not modify this file manually' . "\n" .
        '// *** WBCE will rebuild this file from time to time!!' . "\n" .
        '// *************************************************' . "\n" .
        "\t" . '$page_id    = ' . (int)$page_id . ';' . "\n" .
        "\t" . 'require(\'' . $sIndexTrail . 'index.php\');' . "\n" .
        '// *************************************************' . "\n";

    if (($handle = fopen($sFilename, 'w'))) {
        fwrite($handle, $sContent);
        fclose($handle);
        // Chmod the file
        change_mode($sFilename);
    } else {
        $admin->print_error($MESSAGE['PAGES_CANNOT_CREATE_ACCESS_FILE']);
    }
    return;
}

/**
 * @brief   Work out a file mime-type (if the in-built PHP one is not enabled)
 *
 * @param string $sFilename
 * @return  string  The corresponding mime-type
 */
if (!function_exists('mime_content_type')) {
    function mime_content_type($sFilename)
    {
        $aMimeTypes = array(
            'txt'  => 'text/plain',
            'htm'  => 'text/html',
            'html' => 'text/html',
            'php'  => 'text/html',
            'css'  => 'text/css',
            'js'   => 'application/javascript',
            'json' => 'application/json',
            'xml'  => 'application/xml',
            'swf'  => 'application/x-shockwave-flash',
            'flv'  => 'video/x-flv',

            // images
            'png'  => 'image/png',
            'jpe'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'jpg'  => 'image/jpeg',
            'gif'  => 'image/gif',
            'bmp'  => 'image/bmp',
            'ico'  => 'image/vnd.microsoft.icon',
            'tiff' => 'image/tiff',
            'tif'  => 'image/tiff',
            'svg'  => 'image/svg+xml',
            'svgz' => 'image/svg+xml',

            // archives
            'zip' => 'application/zip',
            'rar' => 'application/x-rar-compressed',
            'exe' => 'application/x-msdownload',
            'msi' => 'application/x-msdownload',
            'cab' => 'application/vnd.ms-cab-compressed',

            // audio/video
            'mp3' => 'audio/mpeg',
            'mp4' => 'audio/mpeg',
            'qt'  => 'video/quicktime',
            'mov' => 'video/quicktime',

            // adobe
            'pdf' => 'application/pdf',
            'psd' => 'image/vnd.adobe.photoshop',
            'ai'  => 'application/postscript',
            'eps' => 'application/postscript',
            'ps'  => 'application/postscript',

            // ms office
            'doc' => 'application/msword',
            'rtf' => 'application/rtf',
            'xls' => 'application/vnd.ms-excel',
            'ppt' => 'application/vnd.ms-powerpoint',

            // open office
            'odt' => 'application/vnd.oasis.opendocument.text',
            'ods' => 'application/vnd.oasis.opendocument.spreadsheet',
        );

        $aTemp = explode('.', $sFilename);
        $ext = strtolower(array_pop($aTemp));
        if (array_key_exists($ext, $aMimeTypes)) {
            return $aMimeTypes[$ext];
        } elseif (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME);
            return finfo_file($finfo, $sFilename);
        } else {
            return 'application/octet-stream';
        }
    }
}

/**
 * @brief   Generate a thumbnail from an image
 *
 * @param string $source
 * @param string $destination
 * @param int $size
 * @return  bool
 */
function make_thumb($source, $destination, $size)
{
    // Check if GD is installed
    if (extension_loaded('gd') && function_exists('imageCreateFromJpeg')) {
        // First figure out the size of the thumbnail
        list($original_x, $original_y) = getimagesize($source);
        if ($original_x > $original_y) {
            $thumb_w = $size;
            $thumb_h = abs($original_y * ($size / $original_x));
        }
        if ($original_x < $original_y) {
            $thumb_w = abs($original_x * ($size / $original_y));
            $thumb_h = $size;
        }
        if ($original_x == $original_y) {
            $thumb_w = $size;
            $thumb_h = $size;
        }
        // Now make the thumbnail
        $source = imageCreateFromJpeg($source);
        $dst_img = ImageCreateTrueColor($thumb_w, $thumb_h);
        imagecopyresampled($dst_img, $source, 0, 0, 0, 0, $thumb_w, $thumb_h, $original_x, $original_y);
        imagejpeg($dst_img, $destination);
        // Return true
        return true;
    } else {
        return false;
    }
}

/**
 * @brief  Function to work-out a single part of an octal permission value
 *
 * @param mixed $octal_value an octal value as string (i.e. '0777')
 *                                or real octal integer (i.e. 0777 | 777)
 * @param string $who char or string for whom the permission
 *                                is asked( U[ser] / G[roup] / O[thers] )
 * @param string $action char or string with the requested
 *                                action( r[ead..] / w[rite..] / e|x[ecute..] )
 * @return boolean
 */
function extract_permission($octal_value, $who, $action): bool
{
    // Ungültige oder leere Eingaben abfangen
    if (empty($who) || empty($action) || preg_match('/[^0-7]/', (string)$octal_value)) {
        return false;
    }

    // Octal → Dezimal umwandeln
    $right_mask = octdec($octal_value);

    // Action-Bit bestimmen (r=4, w=2, x=1)
    $action_mask = match (strtolower($action[0] ?? '')) {
        'r'      => 4,
        'w'      => 2,
        'e', 'x' => 1,
        default  => false,
    };

    if ($action_mask === false) {
        return false;
    }

    // Wer (User/Group/Other) → Bit-Shift bestimmen
    $shift = match (strtolower($who[0] ?? '')) {
        'u' => 6,
        'g' => 3,
        'o' => 0,
        default => false,
    };

    if ($shift === false) {
        return false;
    }

    $action_mask <<= $shift;

    return ($right_mask & $action_mask) !== 0;
}

/**
 * @brief   Function to delete a page from pageTree, from DB
 *          and its physical php file from pages directory
 *
 * @param int $page_id
 * @return
 */
function delete_page($page_id)
{
    global $admin, $database, $MESSAGE;
    // Find out more about the page
    $sSql = 'SELECT `page_id`, `menu_title`, `page_title`, `level`,
             `link`, `parent`, `modified_by`, `modified_when`
             FROM `{TP}pages` WHERE `page_id` = ?';
    $results = $database->query($sSql, [(int)$page_id]);
    if ($database->hasError()) {
        $admin->print_error($database->getError());
    }
    if ($results->numRows() == 0) {
        $admin->print_error($MESSAGE['PAGES_NOT_FOUND']);
    }
    $aData = $results->fetchRow(MYSQLI_ASSOC);
    $parent = $aData['parent'];
    $level = $aData['level'];
    $link = $aData['link'];
    $page_title = $aData['page_title'];
    $menu_title = $aData['menu_title'];
    // Get the sections that belong to the page
    $query_sections = $database->query(
        "SELECT `section_id`, `module` FROM `{TP}sections` WHERE `page_id` = ?",
        [(int)$page_id]
    );
    if ($query_sections->numRows() > 0) {
        while ($section = $query_sections->fetchRow(MYSQLI_ASSOC)) {
            // Set section id
            $section_id = $section['section_id'];
            // Include the modules delete file if it exists
            if (file_exists(WB_PATH . '/modules/' . $section['module'] . '/delete.php')) {
                include WB_PATH . '/modules/' . $section['module'] . '/delete.php';
            }
        }
    }
    // Page row, its section rows and the renumbered sibling positions go
    // together or not at all. The modules' delete.php files above stay
    // outside: they may open a transaction of their own (miniform does),
    // and PDO cannot nest them.
    try {
        $database->transaction(function (Database $db) use ($page_id, $parent) {
            $db->deleteRow('{TP}pages', 'page_id', $page_id);
            $db->deleteRow('{TP}sections', 'page_id', $page_id);
            (new Order(TABLE_PREFIX . 'pages', 'position', 'page_id', 'parent'))->clean($parent);
        });
    } catch (Throwable $e) {
        $admin->print_error($e->getMessage());
    }
    // Unlink the page access file and directory
    $directory = WB_PATH . PAGES_DIRECTORY . $link;
    $filename = $directory . PAGE_EXTENSION;
    $directory .= '/';
    if (file_exists($filename)) {
        if (!is_writable(WB_PATH . PAGES_DIRECTORY . '/')) {
            $admin->print_error($MESSAGE['PAGES_CANNOT_DELETE_ACCESS_FILE']);
        } else {
            unlink($filename);
            if (file_exists($directory) &&
                (rtrim($directory, '/') != WB_PATH . PAGES_DIRECTORY) &&
                (substr($link, 0, 1) != '.')) {
                rm_full_dir($directory);
            }
        }
    }
}

/**
 * @brief   ...
 *
 * @param string $sFilePath name of the file to read
 * @param int $size number of maximum bytes to read (0 = complete file)
 * @return  unspec  The content as string, false on error
 */
function getFilePart($sFilePath, $size = 0)
{
    $sFileContent = '';
    if (file_exists($sFilePath) && is_file($sFilePath) && is_readable($sFilePath)) {
        if ($size == 0) {
            $size = filesize($sFilePath);
        }
        if (($fh = fopen($sFilePath, 'rb'))) {
            if (($sFileContent = fread($fh, $size)) !== false) {
                return $sFileContent;
            }
            fclose($fh);
        }
    }
    return false;
}


/**
 * HTML-escape a value for safe output in templates.
 * Converts special characters to HTML entities (ENT_QUOTES).
 *
 *   <?= h($user_input) ?>
 */
function h(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}


/**
 * Replaces placeholders in a string using the given key-value pairs.
 *
 * @param string               $template    The string containing placeholders
 * @param array<string, mixed> $replacements Key → value map
 * @param string               $wrapper     Placeholder format, e.g. '{{%s}}' or '{{ %s }}'
 * @return string
 */
function replace_vars(string $template, array $replacements, string $wrapper = '{{%s}}'): string
{
    if ($replacements === []) {
        return $template;
    }

    $map = [];
    foreach ($replacements as $key => $value) {
        // Convert value to string safely (handles int/float/bool/null/object->string)
        $map[sprintf($wrapper, $key)] = (string) $value;
    }

    return strtr($template, $map);
}


/**
 * @brief   Filter directory traversal more thoroughly, thanks to hal 9000
 *
 * @param string $dir directory relative to MEDIA_DIRECTORY
 * @param bool $with_media_dir true when to include MEDIA_DIRECTORY
 * @return  false if directory traversal detected or real path if not
 */
function check_media_path($directory, $with_media_dir = true)
{
    $md = ($with_media_dir) ? MEDIA_DIRECTORY : '';
    $dir = realpath(WB_PATH . $md . '/' . utf8_decode($directory));
    $required = realpath(WB_PATH . MEDIA_DIRECTORY);
    if (strstr($dir, $required)) {
        return $dir;
    } else {
        return false;
    }
}

/**
 * @brief   The urlencode function and rawurlencode are mostly based on RFC 1738.
 *          However, since 2005 the current RFC in use for URIs standard is RFC 3986.
 *          Here is a function to encode URLs according to RFC 3986.
 *
 * @param string $sStr
 * @return  string
 */
if (!function_exists('url_encode')) {
    function url_encode($sStr)
    {
        $sStr = html_entity_decode($sStr, ENT_QUOTES, 'UTF-8');
        $aReplacements = array(
            '%21' => "!",
            '%2A' => "*",
            '%27' => "'",
            '%28' => "(",
            '%29' => ")",
            '%3B' => ";",
            '%3A' => ":",
            '%40' => "@",
            '%26' => "&",
            '%3D' => "=",
            '%2B' => "+",
            '%24' => "$",
            '%2C' => ",",
            '%2F' => "/",
            '%3F' => "?",
            '%25' => "%",
            '%23' => "#",
            '%5B' => "[",
            '%5D' => "]",
        );
        return strtr(rawurlencode($sStr), $aReplacements);
    }
}

/**
 * do_regex_array
 * @brief     With this function you can preg_replace
 *            an array of RegEx commands on a string by reference
 * 
 *
 * Example usage:
 * ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
 * $array = array(
 *        0 => array(
 *            'find'    => "/\=\>\n/",
 *            'replace' => "=><br /><span class=\"tab\"></span>",
 *        ),
 *        1 => array(
 *            'find'    => '/\=\>/',
 *            'replace' => "<span class=\"arrow\">=></span>",
 *        )
 *    );
 * do_regex_array($array, $content);
 *
 * ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
 * @author    Christian M. Stefan  (https://www.wbEasy.de)
 * @license   http://www.gnu.org/licenses/gpl-2.0.html
 * 
 * @param  array   $aRegEx The array containing RegEx commands
 * @param  string  $str The string you want to process
 * @return string  The processed string
 *
 */
function do_regex_array(array $aRegEx, string &$str): string
{
    if (is_array($aRegEx)) {
        foreach ($aRegEx as $regex) {
            $str = preg_replace($regex['find'], $regex['replace'], $str);
        }
    }
    return $str;
}

/**
 * wbceSafePath
 * @brief Validates a custom path for WBCE and returns the safe realpath if valid.
 *
 * - Cleans the path (trim and remove control characters)
 * - Resolves realpath()
 * - Ensures the path is inside WB_PATH
 * - For files: must exist and be a regular file
 * ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
 * @author    Christian M. Stefan  (https://www.wbEasy.de)
 * @license   http://www.gnu.org/licenses/gpl-2.0.html
 *
 * @param string $path        The raw path (usually a constant value like MY_UPLOAD_PATH)
 * @param bool   $mustBeFile  true  = must be an existing file (default)
 *                            false = must be an existing directory
 * @param string $context     Context for error messages
 *
 * @return string|null        Validated realpath on success, null on failure
 */
function wbceSafePath(
    string $path,
    bool   $mustBeFile = true,
    string $context = ''
): ?string {

    if (trim($path) === '') {
        return null;
    }

    $ctx = $context !== '' ? $context . ': ' : '';

    // Clean the path
    $cleanPath = trim($path);
    $cleanPath = preg_replace('/[\x00-\x1F\x7F]/', '', $cleanPath);

    $realPath = realpath($cleanPath);
    if ($realPath === false) {
        trigger_error($ctx . 'Path does not exist or cannot be resolved.', E_USER_WARNING);
        return null;
    }

    // Type check
    if ($mustBeFile) {
        if (!is_file($realPath)) {
            trigger_error($ctx . 'Path exists but is not a regular file.', E_USER_WARNING);
            return null;
        }
    } else {
        if (!is_dir($realPath)) {
            trigger_error($ctx . 'Path exists but is not a directory.', E_USER_WARNING);
            return null;
        }
    }

    // Security: must be inside WB_PATH
    $baseReal = realpath(WB_PATH);
    if ($baseReal === false || strpos($realPath . DIRECTORY_SEPARATOR, $baseReal . DIRECTORY_SEPARATOR) !== 0) {
        trigger_error($ctx . 'Path is outside WB_PATH. Access denied for security reasons.', E_USER_WARNING);
        return null;
    }

    return $realPath;
}

/**
 * wbceSafeRelativePath
 * @brief Resolves a user-supplied relative path against a trusted base
 *        directory, rejecting directory traversal.
 *
 * Unlike naive `str_replace(['../', '..\\'], '', $x)` stripping — which is
 * bypassable via overlapping sequences such as "....//" collapsing back into
 * "../" after a single pass — every "/"-separated segment of $relative is
 * checked individually and the whole path is rejected outright if any
 * segment equals "..". The resolved path is additionally verified to still
 * be inside $baseDir using a separator-terminated prefix comparison, which
 * avoids the classic sibling-directory bug (e.g. "/media" matching
 * "/media-private").
 *
 * Use this whenever a relative path/filename comes from a request, a stored
 * DB value, or an archive entry name, and is about to be joined onto a
 * trusted base directory (uploads, template includes, ZIP extraction, ...).
 * ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
 * @author    Christian M. Stefan  (https://www.wbEasy.de)
 * @license   http://www.gnu.org/licenses/gpl-2.0.html
 *
 * @param string $baseDir    Trusted base directory; must already exist
 * @param string $relative   User-supplied relative path/filename
 * @param bool   $mustExist  true  = the resolved path must already exist (reads)
 *                           false = only the containing directory must exist (writes)
 *
 * @return string|null       Canonical absolute path, or null if unsafe/invalid
 */
function wbceSafeRelativePath(string $baseDir, string $relative, bool $mustExist = true): ?string
{
    $relative = str_replace("\0", '', $relative);

    $parts = [];
    foreach (explode('/', str_replace('\\', '/', $relative)) as $segment) {
        if ($segment === '' || $segment === '.') continue;
        if ($segment === '..') return null;
        $parts[] = $segment;
    }
    if (!$parts) return null;

    $base = realpath($baseDir);
    if ($base === false) return null;

    $candidate = $base . DIRECTORY_SEPARATOR . implode(DIRECTORY_SEPARATOR, $parts);

    if ($mustExist) {
        $full = realpath($candidate);
        if ($full === false) return null;
    } else {
        $dir = realpath(dirname($candidate));
        if ($dir === false) return null;
        $full = $dir . DIRECTORY_SEPARATOR . basename($candidate);
    }

    if (strncmp($full . DIRECTORY_SEPARATOR, $base . DIRECTORY_SEPARATOR, strlen($base) + 1) !== 0) {
        return null;
    }

    return $full;
}

/**
 * Recursively removes a file or a non-empty directory.
 *
 * Returns a machine-readable status signal only. The signals are translated
 * under the SIGNAL namespace (languages/EN.php and friends), and the caller
 * turns one into a sentence with L_(), passing the path as the %s argument:
 * <code>
 * $signal = removePath($somePath);
 * echo L_("SIGNAL['$signal']", $somePath);
 * </code>
 * Read them through L_() rather than the raw $SIGNAL array: install.php,
 * upgrade.php and uninstall.php are require'd from inside functions, where a
 * global array is only visible if that function happened to import it, while
 * L_() reads the Lang registry and works in any scope.
 * (Not $MESSAGE -- only the German file ever carried RM_* entries in it;
 * SIGNAL is the array that is complete in every language.)
 * ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
 * @author    Christian M. Stefan  (https://www.wbEasy.de)
 * @license   http://www.gnu.org/licenses/gpl-2.0.html
 *
 * @param string $path   Full path to the file or directory to remove
 * @param bool   $empty  If true and $path is a directory, only empty the directory
 *                       but do not delete the folder itself. Default: false (delete completely)
 *
 * @return string        One of the RM_* signals:
 *                       RM_FILE_OK, RM_DIR_OK, RM_PATH_NOT_FOUND,
 *                       RM_PATH_NOT_READABLE, RM_PATH_PERMISSION_DENIED,
 *                       RM_PATH_COULD_NOT_REMOVE
 */
function removePath(string $path, bool $empty = false): string
{
    $path = rtrim($path, DIRECTORY_SEPARATOR);

    if (!file_exists($path)) {
        return 'RM_PATH_NOT_FOUND';
    }

    if (is_file($path)) {
        // @: a failure is reported through the signal; a PHP warning on top
        // would only end up as noise in the upgrade/uninstall output
        return @unlink($path) ? 'RM_FILE_OK' : 'RM_PATH_COULD_NOT_REMOVE';
    }

    if (!is_dir($path)) {
        return 'RM_PATH_NOT_FOUND';
    }

    if (!is_readable($path)) {
        return 'RM_PATH_NOT_READABLE';
    }

    $handle = opendir($path);
    if ($handle === false) {
        return 'RM_PATH_PERMISSION_DENIED';
    }

    while (false !== ($item = readdir($handle))) {
        if ($item === '.' || $item === '..') {
            continue;
        }

        $fullItemPath = $path . DIRECTORY_SEPARATOR . $item;

        if (is_dir($fullItemPath)) {
            $result = removePath($fullItemPath, false);
            if ($result !== 'RM_DIR_OK' && $result !== 'RM_FILE_OK') {
                closedir($handle);
                return $result;
            }
        } else {
            if (!@unlink($fullItemPath)) {
                closedir($handle);
                return 'RM_DIR_COULD_NOT_REMOVE';
            }
        }
    }

    closedir($handle);

    if (!$empty) {
        if (!@rmdir($path)) {
            return 'RM_DIR_COULD_NOT_REMOVE';
        }
    }

    return 'RM_DIR_OK';
}

/**
 * Removes the files and folders an earlier version of a module (or template)
 * shipped and the current one does not — for upgrade.php.
 * <code>
 * removeObsoletePaths([
 *     '/css',            // -> assets/backend.css
 *     '/skel',           // renamed to twig/
 *     '/initialize.php', // changed to initialize_be.php 
 * ]);
 * </code>
 * Every entry is a path relative to the directory of the calling file (the
 * module directory, when called from its upgrade.php). It prints one line per
 * removal or problem, translated from the SIGNAL namespace, as
 * "<module>/<path>"; a path that is not there (the normal case on a fresh
 * install and on every upgrade after the first) is silent.
 *
 * Safe by construction: an entry with "..", an empty entry or "/" (the directory
 * itself) is skipped and never reaches removePath(); a symbolic link is removed
 * as a link, its target stays.
 *
 * @param string[]    $paths    Paths relative to $baseDir ('/css' or 'css')
 * @param string|null $baseDir  Default: the directory of the file that calls this
 * @param bool        $echo     false = print nothing, only return the signals
 *
 * @return array<string,string>  path => RM_* signal ('INVALID_PATH' for a skipped entry)
 */
function removeObsoletePaths(array $paths, ?string $baseDir = null, bool $echo = true): array
{
    if ($baseDir === null) {
        $caller  = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 1)[0]['file'] ?? '';
        $baseDir = dirname($caller);
    }

    $result = [];
    foreach ($paths as $rel) {
        $rel  = (string)$rel;
        $full = wbceSafeRelativePath($baseDir, $rel, false);
        if ($full === null) {
            $result[$rel] = 'INVALID_PATH';
            continue;
        }

        if (is_link($full)) {
            $signal = (@unlink($full) || @rmdir($full)) ? 'RM_FILE_OK' : 'RM_PATH_COULD_NOT_REMOVE';
        } else {
            $signal = removePath($full);
        }
        $result[$rel] = $signal;

        if ($echo && $signal !== 'RM_PATH_NOT_FOUND') {
            $label = basename(realpath($baseDir) ?: $baseDir) . '/' . ltrim(str_replace('\\', '/', $rel), '/');
            echo L_("SIGNAL['$signal']", $label) . '<br />';
        }
    }
    return $result;
}

/**
 * Converts a filesystem path to the corresponding URL.
 *
 * Example usage:
 * ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
 * echo get_url_from_path(WB_PATH . '/modules/mymodule');
 * // or, when working from inside the directory:
 * echo get_url_from_path(__DIR__);
 * // will return: https://www.example.com/modules/mymodule
 * ~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~~
 * 
 * @param  string $path  Absolute or relative filesystem path
 * @return string        The corresponding URL under WB_URL
 */
function get_url_from_path(string $path): string
{
    // Resolve relative paths to absolute
    if (!str_starts_with($path, '/') && !str_contains($path, ':')) {
        $path = realpath($path) ?: $path;
    }

    // Normalize to forward slashes (Windows compatibility)
    $path     = str_replace('\\', '/', $path);
    $basePath = str_replace('\\', '/', rtrim(WB_PATH, '/\\'));
    $baseUrl  = rtrim(WB_URL, '/');

    // Replace base path prefix with base URL, clean up any double slashes
    $relative = ltrim(str_replace($basePath, '', $path), '/');
    return preg_replace('#(?<!:)//+#', '/', $baseUrl . '/' . $relative);
}

/**
 * @brief   Get a string between a [tagname] your string [/tagname]
 *
 * @param string $sContent The String on wich the process has to be done
 * @param string $sTagname The tag name being used
 * @return  string
 */
function get_string_between_tags($sContent, $sTagname)
{
    if (strpos($sContent, $sTagname . ']') !== false) {
        $sRegEx = "#[\s*?$sTagname\b[^>]*](.*?)[/$sTagname\b[^>]*]#s";
        if (preg_match($sRegEx, $sContent, $aMatches)) {
            return $aMatches[1];
        }
    }
    return;
}

/**
 * @brief   A variant of strpos() with the distinction that it can take an
 *          array of values as needle to match against the haystack;
 *          the needle can be both, an array or a string
 *
 * @param string $sHaystack the string to be checked
 * @param unspec $uNeedle can be array or single string
 * @return  bool
 */
function strposm($sHaystack, $uNeedle)
{
    if (!is_array($uNeedle)) {
        $uNeedle = array($uNeedle);
    }
    foreach ($uNeedle as $lookup) {
        if (($pos = strpos($sHaystack, $lookup)) !== false) {
            return $pos;
        }
    }
    return false;
}


function remove_special_characters($str) {
 
  // Using str_replace() function
  // to replace the word
  $res = str_replace( array( '\'','"',',',';','<','>','%','&','$','\\','/' ), '', $str);

  // Returning the result
  return $res;
}

/**
 * Sanitize a CSS color value.
 *
 * Returns the sanitized color if the input matches a known-safe CSS color
 * pattern, or an empty string otherwise.
 * Hex values and keyword colors are normalized to lowercase.
 *
 * Accepted patterns:
 *   Hex        #rgb  #rgba  #rrggbb  #rrggbbaa
 *   Functions  rgb()  rgba()  hsl()  hsla()  hwb()
 *              lab()  lch()  oklab()  oklch()  color()
 *              Legacy comma syntax and modern space syntax (CSS Color L4).
 *              Alpha via "/ value" and angle units (deg, turn, rad, grad)
 *              are supported.
 *   Keywords   Any 3–32 pure-alpha string — covers all CSS named colors
 *              (red, transparent, rebeccapurple …) plus currentColor / inherit.
 *
 * @param  string|null $color  Raw input, e.g. from $_POST
 * @return string              Safe CSS color string, or ''
 */
function sanitizeCssColor(?string $color): string
{
    if ($color === null || ($color = trim($color)) === '') {
        return '';
    }

    // ── Hex ──────────────────────────────────────────────────────────────────
    // #rgb | #rgba | #rrggbb | #rrggbbaa
    if (preg_match('/^#([0-9a-fA-F]{3,4}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $color)) {
        return strtolower($color);
    }

    // ── CSS custom property reference ──────────────────────────────────────
    // var(--name) or var(--name, fallback) — WBCE VES's whole design-token
    // system is built on custom properties (e.g. var(--c-accent)); admin-
    // authored CSS (base.css, VES's per-preset Custom-CSS field) legitimately
    // references them directly, not just through a resolved hex/keyword.
    // Fallback content is restricted to a paren-free character set — blocks
    // a nested function call from smuggling something this allowlist
    // wouldn't otherwise pass.
    if (preg_match('/^var\(--[a-zA-Z][a-zA-Z0-9-]*(?:\s*,\s*[^()]*)?\)$/', $color)) {
        return $color;
    }

    // ── Functional color notation ─────────────────────────────────────────────
    // Function name is restricted to the known CSS color functions — this
    // explicitly blocks expression(), url() and any other non-color function.
    // Character allowlist inside the parentheses covers:
    //   digits, dot, +/-, %, comma, whitespace, slash (alpha separator),
    //   letters (angle units: deg/turn/rad/grad, keyword: none,
    //           color-space names: srgb, display-p3, a98-rgb …)
    if (preg_match(
        '/^(rgba?|hsla?|hwb|lab|lch|oklab|oklch|color)\([\d\s.,+\-\/%a-zA-Z]+\)$/',
        $color
    )) {
        return $color;
    }

    // ── CSS keyword colors ────────────────────────────────────────────────────
    // Pure alpha, 3–32 chars. No injection risk (no specials possible).
    if (preg_match('/^[a-zA-Z]{3,32}$/', $color)) {
        return strtolower($color);
    }

    return '';
}

/**
 * Return a sorted, flat list of all subdirectory paths beneath $dir,
 * relative to $dir (e.g. ['/ordner1', '/ordner4', '/ordner4/sub1']).
 *
 * Uses RecursiveDirectoryIterator; hidden directories (dot-prefixed) are
 * skipped by default.
 *
 * @param  string $dir            Absolute base path to scan.
 * @param  bool   $showHidden     Include dot-directories when TRUE.
 * @return array  <int, string>  Sorted relative paths, re-indexed from 0.
 *
 * @throws \InvalidArgumentException  If $dir is not a readable directory.
 */
function directoriesList(string $dir, bool $showHidden = false): array
{
    $dir = rtrim($dir, '/\\');

    if (!is_dir($dir) || !is_readable($dir)) {
        throw new \InvalidArgumentException(
            sprintf('directoriesList(): "%s" is not a readable directory.', $dir)
        );
    }

    $flags = RecursiveDirectoryIterator::SKIP_DOTS
           | RecursiveDirectoryIterator::UNIX_PATHS;

    $dirIterator = new RecursiveDirectoryIterator($dir, $flags);

    // The callback returning false skips the node AND prevents descent into it.
    $filter = new RecursiveCallbackFilterIterator(
        $dirIterator,
        static function (\SplFileInfo $entry) use ($showHidden): bool {
            return $entry->isDir()
                && ($showHidden || $entry->getBasename()[0] !== '.');
        }
    );

    $iterator = new RecursiveIteratorIterator(
        $filter,
        RecursiveIteratorIterator::SELF_FIRST
    );

    $result = [];

    foreach ($iterator as $entry) {
        $result[] = substr($entry->getPathname(), strlen($dir));
    }

    natcasesort($result);

    return array_values($result);
}

/**
 * Build a nested directory tree from a flat, sorted path list.
 *
 * Each node in the returned tree has the shape:
 *
 *   [
 *     'path'     => '/dir4/sub1',     // full relative path from root
 *     'name'     => 'sub1',           // directory name only
 *     'children' => [ ... ],          // nested child nodes (same shape)
 *   ]
 *
 * The flat list is typically produced by directoriesList().
 * Paths must use a leading forward slash and forward-slash separators.
 *
 * @param  array<int, string> $flatDirs  Flat list of relative paths (e.g. '/a/b/c').
 * @return array<int, array>             Top-level nodes, each with nested children.
 */
function directoriesTree(array $flatDirs): array
{
    $root = [];

    foreach ($flatDirs as $path) {
        // Split '/dir4/sub1' → ['dir4', 'sub1']
        $segments = array_filter(explode('/', $path));
        $cursor   = &$root;
        $built    = '';

        foreach ($segments as $segment) {
            $built .= '/' . $segment;

            // Find existing node or create it
            $found = false;
            foreach ($cursor as &$node) {
                if ($node['name'] === $segment) {
                    $cursor = &$node['children'];
                    $found  = true;
                    break;
                }
            }
            unset($node);

            if (!$found) {
                $cursor[] = [
                    'path'     => $built,
                    'name'     => $segment,
                    'children' => [],
                ];
                $cursor = &$cursor[array_key_last($cursor)]['children'];
            }
        }
        unset($cursor);
    }

    return $root;
}

/**
 * Flatten a nested tree structure into a linear array while preserving
 * visual hierarchy information (tree connectors and indentation).
 *
 * This function is generic and can be used for:
 * - page trees
 * - folder trees
 * - category trees
 * - menu trees
 * - permission trees
 *
 * The tree structure must use a `children` key containing nested nodes.
 *
 * Example node structure:
 *
 * [
 *     'name'     => 'Folder',
 *     'path'     => '/folder',
 *     'children' => [],
 * ]
 *
 * The callable mapper receives:
 *   1. The current node
 *   2. Tree metadata:
 *      - level
 *      - is_last
 *      - prefix
 *      - connector
 *
 * Example:
 *
 * flattenTree($tree, function ($node, $meta) {
 *     return [
 *         'label' => $meta['prefix'] . $node['name'],
 *         'path'  => $node['path'],
 *     ];
 * });
 * 
 * @author    Christian M. Stefan  (https://www.wbEasy.de)
 * @license   http://www.gnu.org/licenses/gpl-2.0.html
 * 
 * @param  array    $tree               Nested tree structure. 
 * @param  callable $mapper             Callback that transforms a node into the final output format.
 *                                      Signature:
 *                                      function (array $node, array $meta): mixed
 *
 * @param  int      $level              Current recursion depth. 
 * @param  array    $continuing         Internal stack tracking vertical connector continuation. 
 * @param  array    $result             Internal accumulator passed by reference. 
 * @param  bool     $connectorsFromRoot  
 * @return array                        Flattened tree array.
 */
function flattenTree(
    array    $tree,
    callable $mapper,
    int      $level              = 0,
    array    $continuing         = [],
    array    &$result            = [],
    bool     $connectorsFromRoot = false  // <-- neu
): array {

    $items = array_values($tree);
    $count = count($items);

    foreach ($items as $index => $node) {

        $isLast = ($index === $count - 1);
        $prefix = '';

        foreach ($continuing as $cont) {
            $prefix .= $cont ? '│'.str_repeat(mb_chr(160), 2) : str_repeat(mb_chr(160), 3);
        }

        if ($level > 0 || $connectorsFromRoot) {   
            $prefix .= $isLast ? '└─'.mb_chr(160) : '├─'.mb_chr(160);
        }

        $result[] = $mapper($node, [
            'level'     => $level,
            'is_last'   => $isLast,
            'prefix'    => $prefix,
            'connector' => $isLast ? '└─'.mb_chr(160) : '├─'.mb_chr(160),
        ]);

        if (!empty($node['children'])) {
            $nextContinuing   = $continuing;
            $nextContinuing[] = !$isLast;

            flattenTree(
                $node['children'],
                $mapper,
                $level + 1,
                $nextContinuing,
                $result,
                $connectorsFromRoot  
            );
        }
    }

    return $result;
}