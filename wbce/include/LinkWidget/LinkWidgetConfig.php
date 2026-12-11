<?php
/**
 * include/LinkWidget/LinkWidgetConfig.php
 *
 * The server-side defaults of the LinkWidget: where its data comes from. A module
 * then only needs  I::loadPlugin('include/LinkWidget');  and
 * new LinkWidget({ onInsert: … }).
 *
 *   pagesUrl / itemsUrl  tinymce_wbce's ajax_pages.php / ajax_link_items.php (page tree, page items)
 *   flagBase             language flag images of the page tree
 *   classOptions /
 *   relOptions           the class/rel lists of tinymce_wbce's default preset
 *   saveOptionsUrl,
 *   ftan                 link_options_save.php + form token: new class/rel values are remembered
 *   elfinderUrl          elfinder_postmessage.php — the Media tab's file browser
 *   includeUrl           WB_URL/include (the widget loads wbeSelect/MicroModal itself when missing)
 *
 * Without tinymce_wbce the page/item/class/rel entries are simply left out: the widget
 * then works with a URL field only, unless the host passes its own endpoints.
 *
 * @author  Christian M. Stefan (https://www.wbeasy.de)
 * @license GNU GPL2
 */

defined('WB_PATH') or die('No direct access allowed');

final class LinkWidgetConfig
{
    /** The dialog's texts in the active language (languages/EN.php + the locale's file on top). */
    public static function labels(): array
    {
        Lang::loadLanguage(__DIR__);
        $keys = [
            'link' => 'LINK', 'internalLink' => 'INTERNAL_LINK', 'email' => 'EMAIL', 'phone' => 'PHONE', 'image' => 'IMAGE',
            'url' => 'URL', 'search' => 'SEARCH', 'pageItem' => 'PAGE_ITEM', 'text' => 'TEXT', 'title' => 'TITLE',
            'cssClass' => 'CSS_CLASS', 'rel' => 'REL', 'style' => 'STYLE', 'target' => 'TARGET', 'self' => 'SELF',
            'blank' => 'BLANK', 'top' => 'TOP', 'subject' => 'SUBJECT', 'message' => 'MESSAGE', 'imageUrl' => 'IMAGE_URL',
            'chooseImage' => 'CHOOSE_IMAGE', 'insert' => 'INSERT', 'cancel' => 'CANCEL', 'dialogTitle' => 'DIALOG_TITLE',
        ];
        $labels = [];
        foreach ($keys as $js => $key) {
            $labels[$js] = L_('LINK_WIDGET:' . $key);
        }
        // the Media tab borrows the core admin's own "Media" string
        global $MENU;
        if (!empty($MENU['MEDIA'])) {
            $labels['image'] = $MENU['MEDIA'];
        }
        return $labels;
    }

    /**
     * @param object|null $formOwner A SecureForm object (Admin / Frontend) to take the form token from.
     */
    public static function defaults(?object $formOwner = null): array
    {
        $cfg = [
            'labels'     => self::labels(),
            'includeUrl' => (defined('INCLUDE_URL') ? INCLUDE_URL : WB_URL . '/include'),
            'flagBase'   => WB_URL . '/languages/',
        ];

        if (is_file(WB_PATH . '/modules/elfinder/ef/elfinder_postmessage.php')) {
            $cfg['elfinderUrl'] = WB_URL . '/modules/elfinder/ef/elfinder_postmessage.php';
        }

        $tm = WB_PATH . '/modules/tinymce_wbce';
        if (is_file($tm . '/ajax_pages.php')) {
            $cfg['pagesUrl'] = WB_URL . '/modules/tinymce_wbce/ajax_pages.php';
            $cfg['itemsUrl'] = WB_URL . '/modules/tinymce_wbce/ajax_link_items.php';

            if (is_file($tm . '/presets.php')) {
                require_once $tm . '/presets.php';
                if (function_exists('tinymce_wbce_link_options')) {
                    $opts = tinymce_wbce_link_options(null);
                    $cfg['classOptions'] = array_values($opts['classes'] ?? []);
                    $cfg['relOptions']   = array_values($opts['rels'] ?? []);
                }
            }
            if (is_file($tm . '/link_options_save.php')) {
                $cfg['saveOptionsUrl'] = WB_URL . '/modules/tinymce_wbce/link_options_save.php';
                $owner = $formOwner ?? ($GLOBALS['admin'] ?? ($GLOBALS['wb'] ?? null));
                if ($owner instanceof SecureForm) {
                    $cfg['ftan'] = explode('=', $owner->getFTAN(false), 2);
                }
            }
        }
        return $cfg;
    }
}
