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

/**
 * Switches drag & drop ordering of the page tree on or off
 * (jsadmin setting mod_jsadmin_ajax_order_pages).
 *
 * Called from the switch below the page tree. The new state arrives as an
 * IDKEY ('on' / 'off', purpose 'pages_dragdrop') issued by page_tree.php —
 * a forged, reused or expired link changes nothing.
 */

require '../../../config.php';
$admin = new admin('Pages', 'pages');

$sState = (string) $admin->checkIDKEY('dd', '', 'GET', false, 'pages_dragdrop');
if ($sState !== 'on' && $sState !== 'off') {
    $admin->print_error($MESSAGE['GENERIC_SECURITY_ACCESS'], ADMIN_URL . '/pages/index.php');
}

$database->query(
    "UPDATE `{TP}mod_jsadmin` SET `value` = ? WHERE `name` = ?",
    [$sState === 'on' ? 1 : 0, 'mod_jsadmin_ajax_order_pages']
);
if ($database->hasError()) {
    $admin->print_error($database->getError(), ADMIN_URL . '/pages/index.php');
}
$admin->print_success($TEXT['SUCCESS'], ADMIN_URL . '/pages/index.php');
