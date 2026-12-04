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
 * Add a page — fetch endpoint of the "add page" card (pages_add.twig),
 * answers JSON only:
 *   {ok: bool, message: string, errors: {field: message}, redirect: string}
 *
 * redirect: where page_settings.js goes next — the new page's modify.php, or
 * with open_page off the page tree again (index.php). The "page added"
 * toast waits in the session for that page.
 * The plain form post (themes without the card) still goes to add.php.
 *
 * @since 1.7.0
 */

require '../../config.php';
require_once __DIR__ . '/PageAddForm.php';

$admin = new Admin('Pages', 'pages_add', false);

/** @param array<string, string> $errors */
function pageAddResponse(bool $ok, string $message, array $errors = [], array $extra = []): never
{
    http_response_code($ok ? 200 : 422);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => $ok, 'message' => $message, 'errors' => (object) $errors] + $extra);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$admin->checkFTAN()) {
    // the page outlived its form token
    BackendAjax::denyIfAjax(BackendAjax::TOKEN_EXPIRED);
    pageAddResponse(false, L_('MESSAGE:GENERIC_SECURITY_ACCESS'));
}

$form = new PageAddForm($admin);
if (!$form->mayAdd()) {
    pageAddResponse(false, L_('MESSAGE:PAGES_INSUFFICIENT_PERMISSIONS'));
}

$result = $form->validate($_POST);
if ($result['errors'] !== []) {
    pageAddResponse(false, L_('MESSAGE:SETTINGS_INVALID_VALUE'), $result['errors']);
}

$saved = $form->save($result['values']);
if ($saved['error'] !== null) {
    pageAddResponse(false, $saved['error']);
}

// the module's own add.php, in global scope as it always ran; whatever it
// prints would break the JSON
$page_id    = $saved['page_id'];
$section_id = $saved['section_id'];
if (is_file($moduleAddFile = WB_PATH . '/modules/' . $result['values']['type'] . '/add.php')) {
    ob_start();
    require $moduleAddFile;
    ob_end_clean();
}

(new Alerts())->sessionToast(L_('MESSAGE:PAGES_ADDED'));
$openPage = ($_POST['open_page'] ?? '') === '1';
pageAddResponse(true, L_('MESSAGE:PAGES_ADDED'), [], [
    'redirect' => $openPage
        ? ADMIN_URL . '/pages/modify.php?page_id=' . $page_id
        : ADMIN_URL . '/pages/index.php',
]);
