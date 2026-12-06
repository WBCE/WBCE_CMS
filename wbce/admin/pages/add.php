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
 * Add a page — plain form post, for themes whose pages.htt still has its
 * own form. The "add page" card (pages_add.twig) saves by fetch through
 * add_save.php; both use PageAddForm.
 *
 * @since 1.7.0  logic in PageAddForm
 */

require '../../config.php';
require_once __DIR__ . '/PageAddForm.php';

$admin = new Admin('Pages', 'pages_add', false);

if (!$admin->checkFTAN()) {
    $admin->print_header();
    $admin->print_error($MESSAGE['GENERIC_SECURITY_ACCESS']);
}
$admin->print_header();

$form = new PageAddForm($admin);
if (!$form->mayAdd()) {
    $admin->print_error($MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS']);
}

$result = $form->validate($_POST);
if ($result['errors'] !== []) {
    $admin->print_error(implode('<br>', array_map('h', array_unique($result['errors']))));
}

$saved = $form->save($result['values']);
if ($saved['error'] !== null) {
    $admin->print_error(h($saved['error']));
}

// the module's own add.php, in global scope as it always ran
$page_id    = $saved['page_id'];
$section_id = $saved['section_id'];
if (is_file($moduleAddFile = WB_PATH . '/modules/' . $result['values']['type'] . '/add.php')) {
    require $moduleAddFile;
}

$admin->print_success($MESSAGE['PAGES_ADDED'], ADMIN_URL . '/pages/modify.php?page_id=' . $page_id);
$admin->print_footer();
