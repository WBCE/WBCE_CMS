<?php
/**
 * include/LinkWidget/defaults.php — LinkWidgetConfig::defaults() as JSON, for pages that
 * load link-widget.js without I::loadPlugin() (e.g. a script that loads it on demand).
 * Backend editors with page rights only.
 *
 * @author  Christian M. Stefan (https://www.wbeasy.de)
 * @license GNU GPL2
 */
require_once dirname(__DIR__, 2) . '/config.php';

$auth = WB_PATH . '/modules/tinymce_wbce/auth.php';
if (!is_file($auth)) {
    http_response_code(404);
    exit;
}
require_once $auth;
$admin = tinymce_wbce_editor_admin(false);

require_once __DIR__ . '/LinkWidgetConfig.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
echo json_encode(LinkWidgetConfig::defaults($admin), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
