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
 * Link preview of the "add page" card — fetch endpoint, answers JSON only:
 *   {ok: bool, link: string, taken: bool, message: string}
 *
 * link: what adding would store for the typed filename (else the menu
 * title) below the chosen parent (PageForm::linkFor(), the same code
 * PageAddForm::save() uses).
 * A top-level "index" or "intro" gets the new page's id, not known yet:
 * shown as "index_…". taken: another page already has that link.
 * Nothing is written.
 *
 * @since 1.7.0
 */

require '../../config.php';
require_once __DIR__ . '/PageAddForm.php';

$admin = new Admin('Pages', 'pages_add', false);

function pageAddLinkResponse(bool $ok, string $link = '', bool $taken = false, string $message = ''): never
{
    http_response_code($ok ? 200 : 422);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => $ok, 'link' => $link, 'taken' => $taken, 'message' => $message]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$admin->checkFTAN()) {
    BackendAjax::denyIfAjax(BackendAjax::TOKEN_EXPIRED);
    pageAddLinkResponse(false, message: L_('MESSAGE:GENERIC_SECURITY_ACCESS'));
}

$form = new PageAddForm($admin);
if (!$form->mayAdd()) {
    pageAddLinkResponse(false, message: L_('MESSAGE:PAGES_INSUFFICIENT_PERMISSIONS'));
}

// the filename where one is typed, else the menu title (as adding does)
$str    = static fn (string $k): string => is_string($_POST[$k] ?? null) ? $_POST[$k] : '';
$name   = trim($str('link')) !== '' ? $str('link') : $str('menu_title');
$parent = is_numeric($_POST['parent'] ?? null) ? (int) $_POST['parent'] : 0;

['link' => $link, 'taken' => $taken] = $form->linkFor($name, $parent);
if (in_array($link, ['/index_0', '/intro_0'], true)) {
    $link = substr($link, 0, -1) . '…';
}
pageAddLinkResponse(true, $link, $taken, $taken ? L_('MESSAGE:PAGES_PAGE_EXISTS') : '');
