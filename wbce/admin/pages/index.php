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
 * Pages: the page tree, "add page" and the intro page link (pages.htt).
 *
 * @since 1.7.0  "add page" is pages_add.twig (PageAddForm, saved by fetch
 *               through add_save.php), set into pages.htt as {ADD_PAGE}
 */

require '../../config.php';
require_once __DIR__ . '/PageAddForm.php';

$admin = new Admin('Pages', 'pages');
$admin->clearIDKEY();

// Include page tree and define output
ob_start();
if (file_exists(THEME_PATH . '/patch/page_tree.php')) {
    require_once THEME_PATH . '/patch/page_tree.php';
} else {
    require_once __DIR__ . '/page_tree/page_tree.php';
}
$pageTreeOutput = ob_get_clean();

// "Add page": the form, rendered here and set into pages.htt
$addPageOutput = '';
$addForm       = new PageAddForm($admin);
if ($addForm->mayAdd()) {
    Alerts::ensureToastAssets();
    I::loadPlugin('include/wbeSelect');

    I::loadPlugin('include/CharCounter');
    I::insertJsFile(ADMIN_URL . '/pages/page_settings.js', 'BODY BTM-');

    // every select and how wbeSelect shows it
    $selects = [
        'type'       => ['customSelector' => 'title_only', 'useSearch' => true, 'disable_search_threshold' => 8],
        'parent'     => ['customSelector' => 'flag-right', 'treeView' => true, 'useSearch' => true,
                         'disable_search_threshold' => 0, 'searchFields' => ['text', 'right']],
        'visibility' => ['customSelector' => 'cfg-visibility', 'useSearch' => false],
        // advanced options, shown with multiple_menus / page_languages on
        'menu'       => ['customSelector' => 'flag-right', 'useSearch' => false],
        'language'   => ['customSelector' => 'cfg-lang'],
    ];
    $choices = [];
    foreach ($selects as $field => $widget) {
        $choices[$field] = ['choices' => $addForm->options($field), 'widget' => $widget];
    }

    ob_start();
    $admin->getThemeFile('pages_add.twig', [
        'VALUES'   => $addForm->values(),
        'SELECTS'  => $choices,
        'GROUPS'   => $addForm->groups(),
        'FTAN'     => $admin->getFTAN(),
        'SAVE_URL' => ADMIN_URL . '/pages/add_save.php',
        'LINK_URL' => ADMIN_URL . '/pages/add_link.php',
    ]);
    $addPageOutput = ob_get_clean();
}

// Setup template object
$template = new Template(dirname($admin->correct_theme_source('pages.htt')));

// Disable removing of unknown vars
$template->set_unknowns('keep');

$template->set_file('page', 'pages.htt');
$template->set_block('page', 'main_block', 'main');

$template->set_var([
    'PAGE_TREE' => $pageTreeOutput,
    'ADD_PAGE'  => $addPageOutput,
    'THEME_URL' => THEME_URL,
    'WB_URL'    => WB_URL,
    'ADMIN_URL' => ADMIN_URL,
    // language headings and texts
    'HEADING_ADD_PAGE'          => $HEADING['ADD_PAGE'],
    'HEADING_MODIFY_INTRO_PAGE' => $HEADING['MODIFY_INTRO_PAGE'],
    'TEXT_PAGES'                => $MENU['PAGES'],
    'INTRO_LINK'                => $MESSAGE['PAGES_INTRO_LINK'],
]);

// Insert permissions values
if (!$addForm->mayAdd()) {
    $template->set_var('DISPLAY_ADD', 'hide');
}
if ($admin->get_permission('pages_intro') != true or INTRO_PAGE != 'enabled') {
    $template->set_var('DISPLAY_INTRO', 'hide');
}

// Include JavaScript backend includes and define output
ob_start();
$jsadminFile = WB_PATH . '/modules/jsadmin/jsadmin_backend_include.php';
if (is_file($jsadminFile)) {
    include($jsadminFile);
}
$jsAdminOutput = ob_get_clean();

// Set JavaScript backend as var
$template->set_var('JS_ADMIN', $jsAdminOutput);

// Parse template object
$template->parse('main', 'main_block', false);
$template->pparse('output', 'page');

// Print admin
$admin->print_footer();
