<?php
/**
 * include/MediaPicker/defaults.php — MediaPickerConfig::defaults() as JSON, for
 * scripts that load MediaPicker.js on demand instead of I::loadPlugin().
 * Backend editors with page rights only, like the picker itself.
 *
 * License: GPL v2, like the rest of WBCE.
 *
 * @since 1.7.0
 */
require_once dirname(__DIR__, 2) . '/config.php';

$admin = new Admin('Pages', 'pages_modify', false, false);
if (!$admin->is_authenticated()) {
    BackendAjax::deny(BackendAjax::SESSION_EXPIRED);
}
if (!($admin->get_permission('pages_modify') || $admin->get_permission('pages_intro'))) {
    BackendAjax::deny(BackendAjax::FORBIDDEN);
}

require_once __DIR__ . '/MediaPickerConfig.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
echo json_encode(MediaPickerConfig::defaults(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
