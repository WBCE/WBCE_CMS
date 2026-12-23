<?php
/**
 * include/MediaPicker/plugin.php — I::loadPlugin('include/MediaPicker') entry point.
 *
 * Turns a plain text input holding an image URL into a picker: a button that
 * opens elFinder, a thumbnail of what is set, a hover preview and a lightbox.
 * Nothing about it is specific to one form — a consumer adds one attribute to
 * an input it already has:
 *
 *     <input type="text" name="og_image" value="…" data-media-picker>
 *
 * and loads this plugin. A script with a button of its own calls
 * WbceMediaPicker.open() instead (README.md). The markup around the input is built by the script,
 * so the same field works in the Meta Manager's settings, in the per-page and
 * per-item meta masks, and in any module that stores an image URL. An input
 * without the attribute is never touched.
 *
 * Optional attributes on the input:
 *   data-media-picker-clear="0"   leave out the clear button
 *   data-media-picker-base="…"    base URL for resolving a relative value
 *                                 (default WB_URL, handed over below)
 *
 * elFinder is OPTIONAL. Without it the script still renders the thumbnail,
 * the hover preview and the lightbox — everything that needs no file manager —
 * and omits the button, because a button that opens nothing is worse than a
 * field someone types into. That is why the bridge URL is handed to the script
 * instead of being hardcoded there: the script cannot test for a module.
 *
 * License: GPL v2, like the rest of WBCE.
 *
 * @since 1.7.0
 */

defined('WB_PATH') or die('No direct access allowed');

$dir = INCLUDE_URL . '/MediaPicker';

I::insertCssFile($dir . '/media-picker.css', 'head_late', [], 'wbce-media-picker-css');
I::insertJsFile($dir . '/MediaPicker.js', 'body_late', [], 'wbce-media-picker-js');

require_once __DIR__ . '/MediaPickerConfig.php';

// Read lazily by the script (first at DOM ready, then at click time), so the
// order of these queue entries does not matter.
I::insertJsCode(MediaPickerConfig::inlineJs(), 'body_late', 'wbce-media-picker-config');

// So a caller can tell whether picking is possible at all (e.g. to word its
// own hint differently) without repeating the file test.
return MediaPickerConfig::bridgeUrl();
