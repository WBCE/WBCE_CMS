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
 * Page settings — the form (pages_settings.twig). Logic in
 * PageSettingsForm, saved by fetch (settings_save.php), no reload.
 *
 * @since 1.7.0  Twig + wbeSelect, replaces pages_settings.htt / settings2.php
 */

require '../../config.php';
require_once __DIR__ . '/PageSettingsForm.php';

$admin = new Admin('Pages', 'pages_settings');

$pageId = isset($_GET['page_id']) && is_numeric($_GET['page_id']) ? (int) $_GET['page_id'] : 0;
if ($pageId <= 0) {
    header('Location: index.php');
    exit(0);
}

$form = new PageSettingsForm($admin, $pageId);
if (!$form->exists()) {
    $admin->print_error($MESSAGE['PAGES_NOT_FOUND']);
}
if (!$form->mayEdit()) {
    $admin->print_error($MESSAGE['PAGES_INSUFFICIENT_PERMISSIONS']);
}

Alerts::ensureToastAssets();
I::loadPlugin('include/wbeSelect');
I::loadPlugin('include/CharCounter');
I::insertJsFile(ADMIN_URL . '/pages/page_settings.js', 'BODY BTM-');

$page   = $form->page();
$values = $form->values();

// "last modified by … at …"
$modified = null;
if ((int) $page['modified_when'] !== 0) {
    $user     = $admin->get_user_details((int) $page['modified_by']);
    $modified = [
        'name'     => (string) ($user['display_name'] ?? ''),
        'username' => (string) ($user['username'] ?? ''),
        'when'     => DateTimeFormat::time((int) $page['modified_when']) . ', ' . DateTimeFormat::date((int) $page['modified_when']),
    ];
}

// links in the card head: "modify page" and "manage sections" need
// pages_modify; a menu_link page has no sections to manage
$mayModify    = $admin->get_permission('pages_modify');
$isMenuLink   = (int) $database->fetchValue(
    "SELECT COUNT(*) FROM `{TP}sections` WHERE `page_id` = ? AND `module` = 'menu_link'", [$pageId]
) > 0 && !(defined('MENU_LINK_TRANSFORMER') && MENU_LINK_TRANSFORMER == true);
$showSections = $mayModify && !$isMenuLink && MANAGE_SECTIONS == 'enabled';

// every select and how wbeSelect shows it
$selects = [
    'parent'     => ['customSelector' => 'flag-right', 'treeView' => true, 'useSearch' => true,
                     'disable_search_threshold' => 0, 'searchFields' => ['text', 'right']],
    'visibility' => ['customSelector' => 'cfg-visibility', 'useSearch' => false],
    'target'     => ['customSelector' => 'flag-right', 'useSearch' => false],
    'template'   => ['customSelector' => 'title_only'],
    // shown only with page_languages / multiple_menus on: the template asks getSetting()
    'language'   => ['customSelector' => 'cfg-lang'],
    'menu'       => ['customSelector' => 'flag-right', 'useSearch' => false],
];
if ($form->usesPageCode()) {
    $selects['page_code'] = ['customSelector' => 'flag-right', 'searchFields' => ['text', 'right']];
}
$choices = [];
foreach ($selects as $field => $widget) {
    $choices[$field] = ['choices' => $form->options($field), 'widget' => $widget];
}

$admin->getThemeFile('pages_settings.twig', [
    'PAGE_ID'        => $pageId,
    'VALUES'         => $values,
    'SELECTS'        => $choices,
    'GROUPS'         => $form->groups(),
    'MODIFIED'       => $modified,
    'PAGE_CODE_LABEL'     => Lang::has('TEXT', 'PAGE_CODE') ? L_('TEXT:PAGE_CODE') : 'Pagecode',
    'PAGE_CODE_RESET_URL' => WB_URL . '/modules/mod_multilingual/update_keys.php?page_id=' . $pageId,
    'MODIFY_URL'     => $mayModify ? ADMIN_URL . '/pages/modify.php?page_id=' . $pageId : '',
    'SECTIONS_URL'   => $showSections ? ADMIN_URL . '/pages/sections.php?page_id=' . $pageId : '',
    'BACK_URL'       => ADMIN_URL . '/pages/index.php',
    // peeked, never consumed: the page saves any number of times
    'TOKEN'          => $admin->getIDKEY($pageId, 'page_settings'),
    'SAVE_URL'       => ADMIN_URL . '/pages/settings_save.php',
    // the link preview under the filename
    'PAGE_LINK'      => (string) $page['link'],
    'LINK_URL'       => ADMIN_URL . '/pages/settings_link.php',
]);

$admin->print_footer();
