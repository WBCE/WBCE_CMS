<?php
/**
 * tinymce_wbce — ajax_link_items.php
 *
 * Returns the linkable items (news posts, calendar entries, …) for every
 * module-backed section on one page, for the "link" plugin's page picker —
 * fired once a page is selected, so a second, page-specific picker can be
 * offered underneath. See link_items.php for the contract and the built-in
 * module list.
 *
 * Output: [{"module":"news","section_id":12,
 *           "items":[{"label":"...","value":"https://…"}]}, ...]
 *
 * With ?token=[news_img:6] instead: where that item lives, so the dialog can
 * pre-select page and entry when an existing item link is edited —
 *   {"page_id":56,"section_id":85,"label":"…","module":"news_img"}
 * or null when the provider does not know (LinkResolver::itemLocation()).
 *
 * @license GNU GPL2
 */

if (!defined('WB_PATH')) {
    $configPath = realpath(dirname(__FILE__) . '/../../config.php');
    if (!$configPath || !file_exists($configPath)) {
        http_response_code(403); exit('Access denied');
    }
    require_once $configPath;
}

// Backend editor with page rights only (auth.php)
require_once __DIR__ . '/auth.php';
$admin = tinymce_wbce_editor_admin();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require_once __DIR__ . '/link_items.php';

// Reverse lookup for an existing item link
if (isset($_GET['token'])) {
    $location = null;
    if (is_string($_GET['token'])
        && preg_match('/^\[([a-z0-9_]+):([0-9]+)\]$/i', $_GET['token'], $m)
        && strtolower($m[1]) !== 'pagelink') {
        $module   = strtolower($m[1]);
        $provider = LinkResolver::providerFor($module);
        $location = $provider?->itemLocation((int) $m[2]);
        if ($location !== null) {
            $location['module'] = $module;
        }
    }
    echo json_encode($location, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$pageId = (int) ($_GET['page_id'] ?? 0);
$result = $pageId > 0 ? tinymce_wbce_link_items_for_page($pageId) : [];

echo json_encode($result, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
