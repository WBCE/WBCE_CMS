<?php
/**
 * WBCE CMS
 * Way Better Content Editing.
 * Visit https://wbce.org to learn more and to join the community.
 *
 * Start page: hide a recommended addon update for good, or show the hidden
 * ones again (admin/interface/update_functions.php, admin/start/advisories.js).
 *
 * POST action=dismiss&key=<directory@fixed>  |  action=restore, plus the FTAN.
 * Answers JSON: {ok: bool, message?: string}.
 *
 * @copyright WBCE Project (2015-)
 * @license GNU GPL2 (or any later version)
 */

require '../../config.php';
$admin = new Admin('Start', 'start', false);

// the advisories are shown to administrators only — the same group may hide them
if ((int) $admin->get_group_id() !== 1) {
    BackendAjax::denyIfAjax(BackendAjax::FORBIDDEN);
    $admin->print_error($MESSAGE['ADMIN_INSUFFICIENT_PRIVELLIGES']);
}
if (!$admin->checkFTAN()) {
    BackendAjax::denyIfAjax(BackendAjax::TOKEN_EXPIRED);
    $admin->print_error($MESSAGE['GENERIC_SECURITY_ACCESS']);
}

$error = match ($_POST['action'] ?? '') {
    'dismiss' => wbceAdvisoryDismiss((string) ($_POST['key'] ?? '')),
    'restore' => wbceAdvisoriesRestore(),
    default   => 'unknown action',
};

header('Content-Type: application/json');
echo json_encode($error === false ? ['ok' => true] : ['ok' => false, 'message' => (string) $error]);
