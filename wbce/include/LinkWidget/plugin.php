<?php
/**
 * include/LinkWidget/plugin.php — I::loadPlugin('include/LinkWidget') entry point.
 *
 * Queues MicroModal, wbeSelect and MediaPicker (the queue never emits a file twice, so a page that
 * has them already does not get them again), the server-side defaults
 * (LinkWidgetConfig::defaults() -> window.LinkWidgetDefaults) and link-widget.js.
 * The class is window.LinkWidget; see link-widget.js for its options.
 *
 * @author  Christian M. Stefan (https://www.wbeasy.de)
 * @license GNU GPL2
 */

I::loadPlugin('include/micromodal');
I::loadPlugin('include/wbeSelect');
I::loadPlugin('include/MediaPicker');   // the Media tab's file browser

require_once __DIR__ . '/LinkWidgetConfig.php';
// Only addresses and option lists (the endpoints check the login themselves).
I::insertJsCode(
    'window.LinkWidgetDefaults = ' . json_encode(LinkWidgetConfig::defaults(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ';',
    'body_late',
    'link-widget-defaults'
);
I::insertJsFile(INCLUDE_URL . '/LinkWidget/link-widget.js', 'body_late');
