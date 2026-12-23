<?php
/**
 * include/MediaPicker/MediaPickerConfig.php
 *
 * The server side of the media picker: which file manager opens, and the
 * settings the script needs. This is the ONLY place in the core that knows the
 * address of the file manager. Editors and modules never build it themselves —
 * they call WbceMediaPicker.open() (see MediaPicker.js and README.md).
 *
 * Three ways to get the script into a page:
 *   I::loadPlugin('include/MediaPicker')   normal pages (plugin.php)
 *   MediaPickerConfig::scriptTags()        pages that may not print the asset
 *                                          queue (an editor in a bare popup)
 *   defaults.php + MediaPicker.js          a script that loads it on demand
 *
 * License: GPL v2, like the rest of WBCE.
 *
 * @since 1.7.0
 */

defined('WB_PATH') or die('No direct access allowed');

final class MediaPickerConfig
{
    /** Path of the page that opens as the picker, below WB_PATH / WB_URL. */
    private const BRIDGE = '/modules/elfinder/ef/elfinder_postmessage.php';

    /** Address of the picker page, '' where no file manager is installed. */
    public static function bridgeUrl(): string
    {
        // The bridge lives in an optional module: the file's presence IS the test.
        return is_file(WB_PATH . self::BRIDGE) ? WB_URL . self::BRIDGE : '';
    }

    /** Whether a file can be picked at all. */
    public static function available(): bool
    {
        return self::bridgeUrl() !== '';
    }

    /** What MediaPicker.js reads from window.WbceMediaPickerConfig. */
    public static function defaults(): array
    {
        Lang::loadLanguage(__DIR__);
        $keys = [
            'choose' => 'CHOOSE', 'change' => 'CHANGE', 'clear'  => 'CLEAR',
            'enlarge' => 'ENLARGE', 'close' => 'CLOSE', 'missing' => 'MISSING',
            'noPick' => 'NO_PICK',
        ];
        $i18n = [];
        foreach ($keys as $js => $key) {
            $i18n[$js] = L_('MEDIA_PICKER:' . $key);
        }
        return ['bridge' => self::bridgeUrl(), 'base' => WB_URL, 'i18n' => $i18n];
    }

    /** The settings as a statement for a <script> block. */
    public static function inlineJs(): string
    {
        return 'window.WbceMediaPickerConfig = ' . json_encode(
            self::defaults(),
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG
        ) . ';';
    }

    /**
     * Settings and script as plain tags, for output that cannot rely on the
     * asset queue being printed. The script ignores a second copy of itself, so
     * this and I::loadPlugin() may meet on one page. Without the stylesheet:
     * that is only needed for fields with data-media-picker.
     */
    public static function scriptTags(): string
    {
        $version = (int) @filemtime(__DIR__ . '/MediaPicker.js');
        return '<script>' . self::inlineJs() . "</script>\n"
            . '<script src="' . WB_URL . '/include/MediaPicker/MediaPicker.js?v=' . $version . "\"></script>\n";
    }
}
