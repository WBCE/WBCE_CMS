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
 * Link preview for the page settings — fetch endpoint, answers JSON only:
 *   {ok: bool, link: string, taken: bool, message: string}
 *
 * link: what saving would store for the typed filename below the chosen
 * parent (PageSettingsForm::linkFor(), the same code save() uses), so the
 * preview under the filename never differs from the saved link.
 * taken: another page already has that link. Nothing is written.
 *
 * The page comes from the key the form was issued with (purpose
 * 'page_settings'), never from a posted number.
 *
 * @since 1.7.0
 */

require '../../config.php';
require_once __DIR__ . '/PageSettingsForm.php';

$admin = new Admin('Pages', 'pages_settings', false);

function pageLinkResponse(bool $ok, string $link = '', bool $taken = false, string $message = ''): never
{
    http_response_code($ok ? 200 : 422);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => $ok, 'link' => $link, 'taken' => $taken, 'message' => $message]);
    exit;
}

$pageId = 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // peeked, not consumed: the form asks any number of times
    $pageId = (int) $admin->checkIDKEY('page_token', 0, 'POST', true, 'page_settings');
    if ($pageId === 0) BackendAjax::denyIfAjax(BackendAjax::TOKEN_EXPIRED);
}
if ($pageId === 0) {
    pageLinkResponse(false, message: L_('MESSAGE:GENERIC_SECURITY_ACCESS'));
}

$form = new PageSettingsForm($admin, $pageId);
if (!$form->exists() || !$form->mayEdit()) {
    pageLinkResponse(false, message: L_('MESSAGE:PAGES_INSUFFICIENT_PERMISSIONS'));
}

$filename = is_string($_POST['link'] ?? null) ? $_POST['link'] : '';
$parent   = is_numeric($_POST['parent'] ?? null) ? (int) $_POST['parent'] : 0;

['link' => $link, 'taken' => $taken] = $form->linkFor($filename, $parent);
pageLinkResponse(true, $link, $taken, $taken ? L_('MESSAGE:PAGES_PAGE_EXISTS') : '');
