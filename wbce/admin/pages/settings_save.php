<?php
/**
 * WBCE CMS
 * Way Better Content Editing.
 * Visit https://wbce.org to learn more and to join the community.
 *
 * @copyright WBCE Project (2015-)
 * @license GNU GPL2 (or any later version)
 */

/**
 * Save the page settings — fetch endpoint, answers JSON only:
 *   {ok: bool, message: string, errors: {field: message}, link: string}
 *
 * link: the filename as stored (page_filename() may have changed what was
 * typed), so page_settings.js can show it.
 *
 * The page comes from the key the form was issued with (purpose
 * 'page_settings'), never from a posted number.
 *
 * @since 1.7.0
 */

require '../../config.php';
require_once __DIR__ . '/PageSettingsForm.php';

$admin = new Admin('Pages', 'pages_settings', false);

/** @param array<string, string> $errors */
function pageSettingsResponse(bool $ok, string $message, array $errors = [], array $extra = []): never
{
    http_response_code($ok ? 200 : 422);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => $ok, 'message' => $message, 'errors' => (object) $errors] + $extra);
    exit;
}

$pageId = 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // peeked, not consumed: the page saves any number of times
    $pageId = (int) $admin->checkIDKEY('page_token', 0, 'POST', true, 'page_settings');
    // a POST with an unknown key: the page outlived its token
    if ($pageId === 0) BackendAjax::denyIfAjax(BackendAjax::TOKEN_EXPIRED);
}
if ($pageId === 0) {
    pageSettingsResponse(false, L_('MESSAGE:GENERIC_SECURITY_ACCESS'));
}

$form = new PageSettingsForm($admin, $pageId);
if (!$form->exists()) {
    pageSettingsResponse(false, L_('MESSAGE:PAGES_NOT_FOUND'));
}
if (!$form->mayEdit()) {
    pageSettingsResponse(false, L_('MESSAGE:PAGES_INSUFFICIENT_PERMISSIONS'));
}

$result = $form->validate($_POST);
if ($result['errors'] !== []) {
    pageSettingsResponse(false, L_('MESSAGE:SETTINGS_INVALID_VALUE'), $result['errors']);
}

$saved = $form->save($result['values']);
if ($saved['error'] !== null) {
    pageSettingsResponse(false, $saved['error']);
}

pageSettingsResponse(true, L_('MESSAGE:PAGES_SAVED_SETTINGS'), [], [
    'link'  => $saved['link'],
    'title' => $result['values']['page_title'],
]);
