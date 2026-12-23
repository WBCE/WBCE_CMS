# MediaPicker

The one way to let someone pick a file of the media library. Editors, dialogs and
modules call it; only `MediaPickerConfig.php` knows which file manager opens (currently
elFinder, in a popup).

## Image field

```php
I::loadPlugin('include/MediaPicker');
```

```html
<input type="text" name="og_image" value="…" data-media-picker>
```

The script adds the button, a thumbnail, a hover preview and a lightbox. Fields added
after page load: `WbceMediaPicker.scan(container)`. After setting `.value` from code:
`WbceMediaPicker.refresh(input)`.

## Your own button

```js
if (window.WbceMediaPicker && WbceMediaPicker.available()) {
    WbceMediaPicker.open({
        current: img.src,               // optional: opens the folder of this file
        onSelect(url, title) { … }      // absolute URL and file name
    });
}
```

`open()` returns `false` when no file manager is installed. Only one pick is open at a time:
a new `open()` replaces an earlier one that was closed without a choice.

## Pages without the asset queue

- Printed by PHP: `echo MediaPickerConfig::scriptTags();`
- Loaded by a script: fetch `include/MediaPicker/defaults.php`, store the answer in
  `window.WbceMediaPickerConfig`, then load `MediaPicker.js`.

Do not open `modules/elfinder/ef/elfinder_postmessage.php` yourself. It stays for older
third-party modules.
