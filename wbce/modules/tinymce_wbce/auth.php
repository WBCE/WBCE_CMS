<?php
/**
 * tinymce_wbce — auth.php
 *
 * The one gate of every directly called editor endpoint (ajax_*.php, the
 * popups, history_ajax.php, link_options_save.php, upload_image.php,
 * fee_config.php). Included after config.php; defines nothing else.
 *
 * The endpoints used to construct Admin with its own check switched off
 * (4th argument false) and to test is_authenticated() only — which a
 * frontend member passes too (USER_ID is in the session), so the page tree,
 * the droplet list and module items were open to every logged-in visitor.
 *
 * @license GNU GPL2
 */

defined('WB_PATH') or die('No direct access allowed');

if (!function_exists('tinymce_wbce_editor_admin')) {
    /**
     * Admin object for an editor endpoint — or the request ends here.
     *
     * The editor serves page editing and the intro page: logged in to the
     * backend with pages_modify or pages_intro. With $write the form token
     * (FTAN) is required too: every request that changes data sends it
     * (window.TINYMCE_WBCE_FTAN, set by include.php).
     *
     * Refusals go out through BackendAjax (status + JSON), which the editor's
     * scripts and the backend's session notice understand.
     */
    function tinymce_wbce_editor_admin(bool $write = false): Admin
    {
        $admin = new Admin('Pages', 'pages_modify', false, false);

        if (!$admin->is_authenticated()) {
            BackendAjax::deny(BackendAjax::SESSION_EXPIRED);
        }
        if (!($admin->get_permission('pages_modify') || $admin->get_permission('pages_intro'))) {
            BackendAjax::deny(BackendAjax::FORBIDDEN);
        }
        if ($write && !$admin->checkFTAN()) {
            BackendAjax::deny(BackendAjax::TOKEN_EXPIRED);
        }
        return $admin;
    }
}
