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

// Single source of truth for every menu flag/option constant. Defines both
// the SM2_* and the shorter SM_* name for each entry - both prefixes are
// fully interchangeable, e.g. SM_TRIM|SM_USE_ARIA == SM2_TRIM|SM2_USE_ARIA.
// A future new flag only needs to be added here once to get both names.
$menuConstants = [
    'ROOT'               => -1000,
    'CURR'               => -2000,
    'ALLMENU'            => -1,
    'START'              => 1000,
    'MAX'                => 2000,
    'ALL'                => 0x0001, // bit 0 (group 1) (Note: also used for max level!)
    'TRIM'               => 0x0002, // bit 1 (group 1)
    'CRUMB'              => 0x0004, // bit 2 (group 1)
    'SIBLING'            => 0x0008, // bit 3 (group 1)
    'NUMCLASS'           => 0x0010, // bit 4
    'ALLINFO'            => 0x0020, // bit 5
    'NOCACHE'            => 0x0040, // bit 6
    'PRETTY'             => 0x0080, // bit 7
    'ESCAPE'             => 0x0100, // bit 8
    'BUFFER'             => 0x0200, // bit 9
    'CURRTREE'           => 0x0400, // bit 10
    'SHOWHIDDEN'         => 0x0800, // bit 11
    'XHTML_STRICT'       => 0x1000, // bit 12
    'NO_TITLE'           => 0x2000, // bit 13
    'EXTERNAL_MENULINKS' => 0x4000, // bit 14 - DEPRECATED no-op since 4.16.3: external menu_link targets are resolved directly by default
    'USE_ARIA'           => 0x8000, // bit 15 - populate the [aria] placeholder with aria-current/aria-haspopup/aria-expanded
    'STUB_MENULINKS'     => 0x10000, // bit 16 - keep the menu_link page's own URL for EXTERNAL targets (redirect hop through the stub page)
];
foreach ($menuConstants as $menuConstSuffix => $menuConstValue) {
    define('SM2_' . $menuConstSuffix, $menuConstValue);
    define('SM_' . $menuConstSuffix, $menuConstValue);
}
unset($menuConstants, $menuConstSuffix, $menuConstValue);

// internal-only mask, not a public flag - leading underscore marks it as
// such, and it intentionally has no SM_* twin
define('_SM2_GROUP_1', 0x000F); // exactly one flag from group 1 is required

// Include default formatter
include_once("classes/sm2_formatter.php");

/**
 * Should EXTERNAL menu_link targets keep the stub page's URL (redirect hop)?
 *
 * Default: no - the menu links straight to the external address. Opt out per
 * call with SM2_STUB_MENULINKS, or site-wide with the legacy switch
 * define('SM2_CORRECT_MENU_LINKS', false) from before 4.15.0, so a site that
 * set it explicitly keeps working as configured.
 */
function sm2_keep_external_stub($aFlags)
{
    if ($aFlags & SM2_STUB_MENULINKS) {
        return true;
    }
    return defined('SM2_CORRECT_MENU_LINKS') && !SM2_CORRECT_MENU_LINKS;
}

function sm2_error_logs($error_str)
{
    $log_error = (defined('SM2_DEBUG') && SM2_DEBUG == true) ? true : false;
    if (!function_exists('error_log')) {
        $log_error = false;
    }

    $log_file = @ini_get('error_log');
    if (!empty($log_file) && ('syslog' != $log_file) && !@is_writable($log_file)) {
        $log_error = false;
    }

    if ($log_error) {
        @error_log($error_str, 0);
    }
}

function show_menu2(
    $aMenu        = 0,
    $aStart       = SM2_ROOT,
    $aMaxLevel    = -1999, // SM2_CURR+1
    $aOptions     = SM2_TRIM,
    $aItemOpen    = false,
    $aItemClose   = false,
    $aMenuOpen    = false,
    $aMenuClose   = false,
    $aTopItemOpen = false,
    $aTopMenuOpen = false
) {
    global $wb;

    // extract the flags and set $aOptions to an array
    $flags = 0;
    if (is_int($aOptions)) {
        $flags = $aOptions;
        $aOptions = array();
    } elseif (isset($aOptions['flags'])) {
        $flags = $aOptions['flags'];
    } else {
        $flags = SM2_TRIM;
        $aOptions = array();
        @sm2_error_logs('show_menu2 error: $aOptions is invalid. No flags supplied!');
    }

    // from classic
    if ($flags & 0xF == 0) {
        $flags |= SM2_TRIM;
    }

    // ensure we have our group 1 flag, we don't check for the "exactly 1" part, but
    // we do ensure that they provide at least one.
    if (0 == ($flags & _SM2_GROUP_1)) {
        @sm2_error_logs('show_menu2 error: $aOptions is invalid. No flags from group 1 supplied!');
        $flags |= SM2_TRIM; // default to TRIM
    }

    // search page results don't have any of the page data loaded by WB, so we load it
    // ourselves using the referrer ID as the current page
    // this is for the pageless pages search, preferences, login ....pageless pages suck
    $CURR_PAGE_ID = defined('REFERRER_ID') ? REFERRER_ID : PAGE_ID;
    if (is_countable($wb->page)) {
        if (count($wb->page) == 0 && defined('REFERRER_ID') && REFERRER_ID > 0) {
            global $database;
            $sSql = 'SELECT * FROM `{TP}pages` WHERE `page_id` = '.REFERRER_ID.'';
            $result = $database->query($sSql);
            if ($result->numRows() == 1) {
                $wb->page = $result->fetchRow();
            }
            unset($result);
        }
    }
    // fix up the menu number to default to the menu number
    // of the current page if no menu has been supplied
    if ($aMenu == 0) {
        $aMenu = (isset($wb->page['menu']) && is_int($wb->page['menu'])) ? $wb->page['menu'] : 1;
    }

    // Set some of the $wb->page[] settings to defaults if not set
    $pageLevel  = isset($wb->page['level']) ? $wb->page['level'] : 0;
    $pageParent = isset($wb->page['parent']) ? $wb->page['parent'] : 0 ;
    
    // adjust the start level and start page ID as necessary to
    // handle the special values that can be passed in as $aStart
    $aStartLevel = 0;
    if ($aStart < SM2_ROOT) { // SM2_CURR+N
        if ($aStart == SM2_CURR) {
            $aStartLevel = $pageLevel;
            $aStart = $pageParent;
        } else {
            $aStartLevel = $pageLevel + $aStart - SM2_CURR;
            $aStart = $CURR_PAGE_ID;
        }
    } elseif ($aStart < 0) { // SM2_ROOT+N
        $aStartLevel = $aStart - SM2_ROOT;
        // echo "<h3>StartLEvel:$aStartLevel</h3>";
        $aStart = 0;
    }

    // adjust $aMaxLevel to the level number of the final level that
    // will be displayed. That is, we display all levels <= aMaxLevel.
    if ($aMaxLevel == SM2_ALL) {
        $aMaxLevel = 1000;
    } elseif ($aMaxLevel < 0) { // SM2_CURR+N
        $aMaxLevel += $pageLevel - SM2_CURR;
    } elseif ($aMaxLevel >= SM2_MAX) { // SM2_MAX+N
        $aMaxLevel += $aStartLevel - SM2_MAX;
        if ($aMaxLevel > $pageLevel) {
            $aMaxLevel = $pageLevel;
        }
    } else {  // SM2_START+N
        $aMaxLevel += $aStartLevel - SM2_START;
    }

    // we get the menu data once and store it in a global variable. This allows
    // multiple calls to show_menu2 in a single page with only a single call to
    // the database. If this variable exists, then we have already retrieved all
    // of the information and processed it, so we don't need to do it again.
    if (($flags & SM2_NOCACHE) != 0
        || !array_key_exists('show_menu2_data', $GLOBALS)
        || !array_key_exists($aMenu, $GLOBALS['show_menu2_data'])
        ) {
        global $database;
        // create an array of all parents of the current page. As the page_trail
        // doesn't include the theoretical root element 0, we add it ourselves.
        if (isset($wb->page['page_trail'])) {
            $rgCurrParents = explode(",", '0,'.$wb->page['page_trail']);
            array_pop($rgCurrParents); // remove the current page
        } else {
            $rgCurrParents = array('0');
        }
        
        $rgParent = array();


        // if the caller wants all menus gathered together (e.g. for a sitemap)
        // then we don't limit our SQL query
        $menuLimitSql = ' AND `menu`='.intval($aMenu);
        if ($aMenu == SM2_ALLMENU) {
            $menuLimitSql = '';
        }

        // we only load the description and keywords if we have been told to,
        // this cuts the memory load for pages that don't use them. Note that if
        // we haven't been told to load these fields the *FIRST TIME* show_menu2
        // is called (i.e. where the database is loaded) then the info won't
        // exist anyhow.
        $fields  = '`parent`,`page_id`,`menu_title`,`page_title`,`link`,`target`,';
        $fields .= '`level`,`visibility`,`viewing_groups`,';
        $fields .= '`viewing_users`';

        if ($flags & SM2_ALLINFO) {
            $fields = '*';
        }

        // resolve menu_link target URLs once per request (see sm2_formatter.php);
        // memoized, so repeated show_menu2()/sitemap() calls cost nothing extra
        $menuLinkData = sm2_get_menulink_data();

        // we request all matching rows from the database for the menu that we
        // are about to create it is cheaper for us to get everything we need
        // from the database once and create the menu from memory then make
        // multiple calls to the database.
        $sSql  = 'SELECT '.$fields.' FROM `{TP}pages` '
                . 'WHERE '.$wb->extra_where_sql.' '.$menuLimitSql.' '
                . 'ORDER BY `level` ASC, `position` ASC';
        $sSql = str_replace('hidden', 'IGNOREME', $sSql); // we want the hidden pages
        $oRowset = $database->query($sSql);
        if (is_object($oRowset) && $oRowset->numRows() > 0) {
            // create an in memory array of the database data based on the item's parent.
            // The array stores all elements in the correct display order.
            while ($page = $oRowset->fetchRow()) {
                // ignore all pages that the current user is not permitted to view

                // 1. hidden pages aren't shown unless they are on the current page
                if ($page['visibility'] == 'hidden') {
                    $page['sm2_hide'] = true;
                }

                // 2. all pages with no active sections (unless it is the top page) are ignored
                elseif (!$wb->page_is_active($page) && $page['link'] != $wb->default_link && !INTRO_PAGE) {
                    continue;
                }

                // 3. all pages not visible to this user (unless always visible to registered users) are ignored
                elseif (!$wb->page_is_visible($page) && $page['visibility'] != 'registered') {
                    continue;
                }

                if (array_key_exists($page['page_id'], $menuLinkData['ids'])) {
                    $page['sm2_is_menulink'] = true;
                } else {
                    $page['sm2_is_menulink'] = false;
                }

                if (!isset($page['tooltip'])) {
                    $page['tooltip'] = $page['page_title'];
                }
                // ensure that we have an array entry in the table to add this to

                $idx = $page['parent'];
                if (!array_key_exists($idx, $rgParent)) {
                    $rgParent[$idx] = array();
                }

                // mark our current page as being on the current path
                if ($page['page_id'] == $CURR_PAGE_ID) {
                    $page['sm2_is_curr'] = true;
                    $page['sm2_on_curr_path'] = true;
                    if ($flags & SM2_SHOWHIDDEN) {
                        // show hidden pages if active and SHOWHIDDEN flag supplied
                        unset($page['sm2_hide']);
                    }
                }
                // mark our current page as being on the maximum level to show
                if ($page['level'] == $aMaxLevel) {
                    $page['sm2_is_max_level'] = true;
                }

                // mark parents of the current page as such
                if (in_array($page['page_id'], $rgCurrParents)) {
                    $page['sm2_is_parent'] = true;
                    $page['sm2_on_curr_path'] = true;
                    if ($flags & SM2_SHOWHIDDEN) {
                        // show hidden pages if active and SHOWHIDDEN flag supplied
                        unset($page['sm2_hide']); // don't hide a parent page
                    }
                }

                // add the entry to the array
                $rgParent[$idx][] = $page;
            }
        }
        unset($oRowset);

        // mark all elements that are siblings of any element on the current path
        foreach ($rgCurrParents as $x) {
            if (array_key_exists($x, $rgParent)) {
                foreach (array_keys($rgParent[$x]) as $y) {
                    $mark =& $rgParent[$x][$y];
                    $mark['sm2_path_sibling'] = true;
                    unset($mark);
                }
            }
        }

        // mark all elements that have children and are siblings of the current page
        $parentId = $pageParent;
        foreach (array_keys($rgParent) as $x) {
            $childSet =& $rgParent[$x];

            foreach (array_keys($childSet) as $y) {
                $mark =& $childSet[$y];
                if (array_key_exists($mark['page_id'], $rgParent)) {
                    $mark['sm2_has_child'] = true;
                    foreach ($rgParent[$mark['page_id']] as $z) {
                        // echo "<pre>"; print_r($z); echo "</pre>";
                        if (!isset($z['sm2_hide'])) {
                            // echo "nosmhide<br>";
                            $mark['sm2_has_unhidden_child'] = true;
                        }
                    }
                }
                if ($mark['parent'] == $parentId && $mark['page_id'] != $CURR_PAGE_ID) {
                    $mark['sm2_is_sibling'] = true;
                }

                unset($mark);
            }

            unset($childSet);
        }

        // mark all children of the current page. We don't do this when
        // $CURR_PAGE_ID is 0, as 0 is the parent of everything.
        // $CURR_PAGE_ID == 0 occurs on special pages like search results
        // when no referrer is available.s
        if ($CURR_PAGE_ID != 0) {
            sm2_mark_children($rgParent, $CURR_PAGE_ID, 1);
        }

        // store the complete processed menu data as a global. We don't
        // need to read this from the database anymore regardless of how
        // many menus are displayed on the same page.
        if (!array_key_exists('show_menu2_data', $GLOBALS)) {
            $GLOBALS['show_menu2_data'] = array();
        }
        $GLOBALS['show_menu2_data'][$aMenu] =& $rgParent;
        // echo "<pre>"; print_r($rgParent); echo "</pre>";
        unset($rgParent);
    }

    // generate the menu
    $retval = false;

    // This was needed for Language based navigation
    if ($aStart == 0) {
        reset($GLOBALS['show_menu2_data'][$aMenu]);
        $aStart = key($GLOBALS['show_menu2_data'][$aMenu]);
        // key() returns null when the menu holds no (visible) pages - e.g. a
        // menu that is defined in the template but never assigned any pages.
        // Passing that null on to array_key_exists() below is deprecated in
        // PHP 8.1+, so fall back to 0 (which simply yields an empty menu).
        if ($aStart === null) {
            $aStart = 0;
        }
    }

    // echo "<pre>"; print_r($GLOBALS['show_menu2_data']); echo"</pre>";
    // echo "<pre>START:"; print_r($aStart); echo"</pre>";
    if (array_key_exists($aStart, $GLOBALS['show_menu2_data'][$aMenu])) {
        // echo "<h3>go!!</h3>";
        $formatter = $aItemOpen;
        if (!is_object($aItemOpen)) {
            static $sm2formatter;
            if (!isset($sm2formatter)) {
                $sm2formatter = new SM2_Formatter();
            }
            $formatter = $sm2formatter;
            $formatter->set(
                $flags,
                $aItemOpen,
                $aItemClose,
                $aMenuOpen,
                $aMenuClose,
                $aTopItemOpen,
                $aTopMenuOpen
            );
        }

        // adjust the level until we show everything and ignore the SM2_TRIM flag.
        // Usually this will be less than the start level to disable it.
        $showAllLevel = $aStartLevel - 1;
        if (isset($aOptions['notrim'])) {
            $showAllLevel = $aStartLevel + $aOptions['notrim'];
        }

        // display the menu
        $formatter->initialize();

        sm2_recurse(
            $GLOBALS['show_menu2_data'][$aMenu],
            $aStart, // parent id to start displaying sub-menus
            $aStartLevel,
            $showAllLevel,
            $aMaxLevel,
            $flags,
            $formatter
        );

        $formatter->finalize();

        // if we are returning something, get the data
        if (($flags & SM2_BUFFER) != 0) {
            $retval = $formatter->getOutput();
        }
    }

    // clear the data if we aren't caching it
    if (($flags & SM2_NOCACHE) != 0) {
        unset($GLOBALS['show_menu2_data'][$aMenu]);
    }
    return $retval;
}

function show_breadcrumbs(
    $aMenu = 0,
    $aStart = SM2_ROOT,
    $aMaxLevel = SM2_CURR,
    $aOptions = SM2_CRUMB,
    $aItemOpen = '<span class="[class]"> > [a][menu_title]</a>',
    $aItemClose = '</span>',
    $aMenuOpen = '',
    $aMenuClose = '',
    $aTopItemOpen = false,
    $aTopMenuOpen = false
) {
    return show_menu2($aMenu, $aStart, $aMaxLevel, $aOptions, $aItemOpen, $aItemClose, $aMenuOpen, $aMenuClose, $aTopItemOpen, $aTopMenuOpen);
}

// plain alias - identical to show_menu2(), just a shorter name
function show_menu(
    $aMenu        = 0,
    $aStart       = SM2_ROOT,
    $aMaxLevel    = -1999, // SM2_CURR+1
    $aOptions     = SM2_TRIM,
    $aItemOpen    = false,
    $aItemClose   = false,
    $aMenuOpen    = false,
    $aMenuClose   = false,
    $aTopItemOpen = false,
    $aTopMenuOpen = false
) {
    return show_menu2($aMenu, $aStart, $aMaxLevel, $aOptions, $aItemOpen, $aItemClose, $aMenuOpen, $aMenuClose, $aTopItemOpen, $aTopMenuOpen);
}

function sm2_mark_children(&$rgParent, $aStart, $aChildLevel)
{
    if (array_key_exists($aStart, $rgParent)) {
        foreach (array_keys($rgParent[$aStart]) as $y) {
            $mark =& $rgParent[$aStart][$y];
            $mark['sm2_child_level'] = $aChildLevel;
            $mark['sm2_on_curr_path'] = true;
            sm2_mark_children($rgParent, $mark['page_id'], $aChildLevel+1);
        }
    }
}

function sm2_recurse(
    &$rgParent,
    $aStart,
    $aStartLevel,
    $aShowAllLevel,
    $aMaxLevel,
    $aFlags,
    &$aFormatter
) {
    global $wb;

    // on entry to this function we know that there are entries for this
    // parent and all entries for that parent are being displayed. We also
    // need to check if any of the children need to be displayed too.
    $isListOpen = false;
    $currentLevel =  isset($wb->page['level']) ? $wb->page['level'] : 0;

    // get the number of siblings skipping the hidden pages so we can pass
    // this in and check if the item is first or last
    $sibCount = 0;
    foreach ($rgParent[$aStart] as $page) {
        if (!array_key_exists('sm2_hide', $page)) {
            $sibCount++;
        }
    }

    $currSib = 0;
    foreach ($rgParent[$aStart] as $mKey => $page) {
        // skip all hidden pages
        if (array_key_exists('sm2_hide', $page)) { // not set if false, so existence = true
            continue;
        }

        $currSib++;

        // skip any elements that are lower than the maximum level
        $pageLevel = $page['level'];

        if ($pageLevel > $aMaxLevel) {
            continue;
        }

        // this affects ONLY the top level
        if ($aStart == 0 && ($aFlags & SM2_CURRTREE)) {
            if (!array_key_exists('sm2_on_curr_path', $page)) { // not set if false, so existence = true
                continue;
            }
            $sibCount = 1;
        }

        // trim the tree as appropriate
        if ($aFlags & SM2_SIBLING) {
            // parents, and siblings and children of current only
            if (!array_key_exists('sm2_on_curr_path', $page) // not set if false, so existence = true
                && !array_key_exists('sm2_is_sibling', $page) // not set if false, so existence = true
                && !array_key_exists('sm2_child_level', $page)) { // not set if false, so existence = true
                continue;
            }
        } elseif ($aFlags & SM2_TRIM) {
            // parents and siblings of parents
            if ($pageLevel > $aShowAllLevel // permit all levels to be shown
                && !array_key_exists('sm2_on_curr_path', $page) // not set if false, so existence = true
                && !array_key_exists('sm2_path_sibling', $page)) { // not set if false, so existence = true
                continue;
            }
        } elseif ($aFlags & SM2_CRUMB) {
            // parents only
            if (!array_key_exists('sm2_on_curr_path', $page) // not set if false, so existence = true
                || array_key_exists('sm2_child_level', $page)) { // not set if false, so existence = true
                continue;
            }
        }

        // depth first traverse
        $nextParent = $page['page_id'];

        // display the current element if we have reached the start level
        if ($pageLevel >= $aStartLevel) {
            // massage the link into the correct form
            if (!INTRO_PAGE && $page['link'] == $wb->default_link) {
                // with the slash: in a subfolder install "…/wbce" is a
                // directory, and the server answers it with a 301 to "…/wbce/"
                $url = rtrim(WB_URL, '/') . '/';
            } else {
                $url = $wb->page_link($page['link']);

                // menu_link pages: point straight at the resolved target instead
                // of the accessfile stub, so no redirect hop is needed
                if (!empty($page['sm2_is_menulink'])) {
                    $menuLinkData = sm2_get_menulink_data();
                    if (isset($menuLinkData['none'][$page['page_id']])) {
                        // structure-only node: not a real link, just groups its children
                        $url = '#';
                    } elseif (isset($menuLinkData['internal'][$page['page_id']])) {
                        $url = $menuLinkData['internal'][$page['page_id']];
                    } elseif (!sm2_keep_external_stub($aFlags)
                        && isset($menuLinkData['external'][$page['page_id']])
                    ) {
                        $url = $menuLinkData['external'][$page['page_id']];
                    }
                }
            }

            // we open the list only when we absolutely need to
            if (!$isListOpen) {
                $aFormatter->startList($page, $url);
                $isListOpen = true;
            }

            $aFormatter->startItem($page, $url, $currSib, $sibCount);
        }

        // display children as appropriate
        if ($pageLevel + 1 <= $aMaxLevel
            && array_key_exists('sm2_has_child', $page)) { // not set if false, so existence = true
            sm2_recurse(
                $rgParent,
                $nextParent, // parent id to start displaying sub-menus
                $aStartLevel,
                $aShowAllLevel,
                $aMaxLevel,
                $aFlags,
                $aFormatter
            );
        }

        // close the current element if appropriate
        if ($pageLevel >= $aStartLevel) {
            $aFormatter->finishItem($pageLevel, $page);
        }
    }

    // close the list if we opened one
    if ($isListOpen) {
        $aFormatter->finishList();
    }
}
