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
require_once(WB_PATH . '/framework/class.admin.php');
// Deleting pages for good needs the delete right, as restore.php and delete.php do
$admin = new admin('Pages', 'pages_delete');

// CSRF: the link must carry Wbce::pagesTrashKey() (GET or POST field
// "trashkey"); a request without it is refused
$sKeyRequest = $_SERVER['REQUEST_METHOD'] === 'POST' ? 'POST' : 'GET';
if ($admin->checkIDKEY('trashkey', false, $sKeyRequest, true, 'pages_trash') !== 'pages_trash') {
    $admin->print_error($MESSAGE['GENERIC_SECURITY_ACCESS'], ADMIN_URL . '/pages/index.php');
}

// Include the WB functions file
require_once(WB_PATH . '/framework/functions.php');

// Get page list from database
// $database = new database();
$get_pages = $database->query("SELECT * FROM `{TP}pages` WHERE `visibility` = 'deleted' ORDER BY `level` DESC");

// Insert values into main page list
if ($get_pages->numRows() > 0) {
    while ($page = $get_pages->fetchRow()) {
        // only pages this user administrates (same rule as restore.php)
        if (!$admin->isPageAdmin((string) $page['admin_groups'], (string) $page['admin_users'])) {
            continue;
        }
        // Delete page subs
        $sub_pages = get_subs($page['page_id'], array());
        foreach ($sub_pages as $sub_page_id) {
            delete_page($sub_page_id);
        }
        // Delete page
        delete_page($page['page_id']);
    }
}

// Check if there is a db error, otherwise say successful
if ($database->hasError()) {
    $admin->print_error($database->getError());
} else {
    $admin->print_success($TEXT['TRASH_EMPTIED']);
}

// Print admin
$admin->print_footer();
