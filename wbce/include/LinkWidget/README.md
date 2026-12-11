# LinkWidget

A link dialog for WBCE CMS — one JavaScript class that opens a MicroModal where an editor
builds a link: to a page of the site (picked from a searchable page tree), to an item of a
module (a news post, …), to an email address, a phone number, a file from the media
library, or to any URL.

This dialog has been derrived from the TinyMCE link plugin (`modules/tinymce_wbce`) that also has been build by WBCE devs: 
same tabs, same fields, same page tree, same stored link tokens. 

Any module can use it wherever a link has to be entered — a button, a teaser, a menu entry, 
a custom field, a plain `contenteditable` — without writing its own page picker.

Author: Christian M. Stefan (<https://www.wbeasy.de>) · License: GNU GPL2

## What it does

- **Page tree** — all pages as an indented, searchable tree (wbeSelect) with language flags.
  Picking a page stores the link token `[pagelink:NN]`, which WBCE's link resolver turns into
  the real URL when the page is output. Links therefore keep working when pages are moved or
  renamed.
- **Page items** — after choosing a page, a second list offers the items of its modules
  (news posts, …) and stores `[<module>:NN]`.
- **URL** — a free URL field; it also shows the raw token and accepts a `#anchor`
  (`[pagelink:5]#chapter-2`).
- **Email** — `mailto:` with optional subject and message.
- **Phone** — `tel:`.
- **Media** — a link to a file of the media library, with a built-in file browser (elFinder).
- **Fields** — link text, title, class, rel, inline style, target (`_self`, `_blank`, `_top`).
  Class and rel are multi-selects whose option lists can be extended by the editor; new
  values are remembered for all editors.
- **Editing** — an existing link (an `<a>` element or a plain object) is analysed, the right
  tab opens and every field is pre-filled.
- **Language** — texts follow the active backend language.

The deprecated `[wblinkNN]` token is still understood when editing, and written back as
`[pagelink:NN]`.

## What it is for

Anywhere a module needs an editor to choose a link target:

- call-to-action buttons, teasers and cards in page-builder or listing style modules
- navigation, footer and "related" link lists kept in a module's own table
- link fields in forms of admin tools and module settings
- a lightweight rich-text field built on `contenteditable`
- anything else that stores `href`, `target`, `rel`, `class`, `title`

The widget does not depend on an editor. It collects the values and hands them to a
callback; the module decides what to do with them.

## Requirements

- WBCE CMS 1.7 with the asset queue (`I::loadPlugin()`)
- `include/micromodal` and `include/wbeSelect` (loaded automatically)
- `modules/tinymce_wbce` for the page tree, the page items and the class/rel lists — without it
  the widget still works as a URL / email / phone / media dialog, or with endpoints you
  pass yourself (see *Options*)
- the user has to be logged in to the backend: the page tree and item endpoints check it

## Installation

The folder `include/LinkWidget/` is the plugin. Nothing else has to be installed.

```
include/LinkWidget/
├── plugin.php            entry point for I::loadPlugin()
├── link-widget.js        the widget (class LinkWidget, no dependencies of its own)
├── LinkWidgetConfig.php  server-side defaults: endpoints, class/rel lists, texts
├── defaults.php          the same defaults as JSON (for scripts that load the widget on demand)
├── languages.php         texts (EN, DE)
├── demo.html             standalone demo
├── link-widget-vars.css  default colours for the demo (WBCE's own themes define them otherwise)
└── README.md
```

## Using it in a module

### 1. Load the plugin

In the PHP of the page that shows the dialog:

```php
I::loadPlugin('include/LinkWidget');
```

This queues MicroModal, wbeSelect and `link-widget.js` — a file that is already queued
elsewhere is not added a second time — and writes the server-side defaults into the page
(`window.LinkWidgetDefaults`).

### 2. Open the dialog

```js
const widget = new LinkWidget({
    onInsert(link) {
        // link.href      "[pagelink:5]#intro", "mailto:…", "tel:…", "https://…"
        // link.text      the text to display
        // link.title, link.target, link.cssClass, link.rel, link.style
        // link.html      a ready-made <a …>…</a> string
        // link.anchor    the <a> element that was edited, or null
        document.querySelector('#my_href').value = link.href;
    }
});

document.querySelector('#choose-link').addEventListener('click', () => {
    widget.open();                       // empty dialog
});
```

Pre-filled, to edit a stored link:

```js
widget.open({
    href: '[pagelink:5]#intro',
    text: 'Read more',
    target: '_blank',
    rel: 'nofollow',
    cssClass: 'btn btn-primary',
    title: 'More about us'
});
```

To edit an `<a>` element of the page, pass the element: `widget.edit(anchorElement)`.
Without an `onInsert` callback the element is updated in place.

### 3. Resolve the tokens in the output

`[pagelink:NN]` and `[<module>:NN]` are WBCE link tokens. Store them as they are. They are
resolved to the real address when the page is output (the `pagelink` output filter, or
`LinkResolver` in PHP). Do not turn them into URLs before saving — that is what keeps links
alive when pages move.

### Shortcuts for simple cases

```js
// a button that opens the dialog and inserts the link at the caret of a contenteditable
new LinkWidget({ insertTarget: '#editor' }).attach('#insertLinkBtn');

// show the generated HTML instead of inserting it
new LinkWidget({ output: '#htmlOutput' }).attach('#insertLinkBtn');
```

See `demo.html` for both.

## Options

Everything has a default; a typical call only passes `onInsert`.

| Option | Default | Meaning |
|---|---|---|
| `onInsert(link)` | – | Called with the result when the editor confirms. |
| `features` | all on | Switch parts of the dialog on or off — see below. |
| `labels` | server language | Override single texts. |
| `allowedTargets` | `['_self','_blank','_top']` | Target options offered. |
| `defaultTarget` | `''` (same window) | Preselected target of a new link. |
| `mediaPicker(onPick, currentUrl)` | built-in elFinder | Your own file browser. |
| `modalId` | `link-widget-modal` | Id of the dialog element (use different ids for two widgets on a page). |
| `doc` | `document` | Document the dialog is shown in (e.g. the parent document when the widget runs inside an iframe). |
| `theme` | – | `'dark'` forces the dark palette. |
| `onNewTokens({classes, rels})` | – | Called with class/rel values that were not in the lists. |
| `insertTarget` / `output` | – | The shortcuts shown above. |

Normally set by the server defaults, but they can be overridden per call:

| Option | Meaning |
|---|---|
| `pagesUrl` | JSON endpoint of the page tree (`modules/tinymce_wbce/ajax_pages.php`) |
| `itemsUrl` | JSON endpoint of page items (`modules/tinymce_wbce/ajax_link_items.php`) |
| `flagBase` | URL of the language flag images |
| `classOptions`, `relOptions` | Preset values of the class and rel lists |
| `saveOptionsUrl`, `ftan`, `preset` | Where new class/rel values are saved, the form token it needs, and the tinymce_wbce preset whose lists receive them |
| `elfinderUrl` | The elFinder bridge used by the Media tab |
| `includeUrl` | `WB_URL/include` — only used to load wbeSelect and MicroModal when the page has not queued them |

### Features

All of these are on by default. Switch off what the module has no use for:

```js
new LinkWidget({
    features: { email: false, phone: false, media: false, style: false },
    onInsert(link) { … }
});
```

| Feature | Controls |
|---|---|
| `pages` | the page tree |
| `items` | the item list of the chosen page (needs `pages`) |
| `url` | the free URL field |
| `email`, `phone`, `media` | the Email, Phone and Media tabs |
| `text`, `title`, `class`, `rel`, `style`, `target` | the corresponding field |
| `newTokens` | whether editors may add class/rel values that are not in the lists |

A switched-off field keeps its old value when an existing link is edited. If only one tab is
left, the tab bar is hidden. A link of a kind that is switched off (a `mailto:` while the
Email tab is off) is shown in the URL field.

Defaults for all widgets of a page can be set once, before the first one is created:

```js
LinkWidget.defaults = { features: { style: false }, defaultTarget: '_blank' };
```

Order of precedence: built-in → server (`window.LinkWidgetDefaults`) → `LinkWidget.defaults`
→ the options of the call.

## Server-side defaults

`LinkWidgetConfig::defaults()` collects what the widget needs from the installation:
the endpoints of tinymce_wbce, the class/rel lists of its default preset, the form token for
saving new values, the elFinder bridge and the dialog texts in the active language.
`plugin.php` writes the result into the page as `window.LinkWidgetDefaults`.

A script that does not use `I::loadPlugin()` can load `link-widget.js` itself and fetch the
same data from `defaults.php` (backend editors only):

```js
const defaults = await fetch('…/include/LinkWidget/defaults.php', { credentials: 'same-origin' })
    .then(r => r.json());
window.LinkWidgetDefaults = defaults;
```

## Texts and languages

English is built in. `languages.php` holds the texts of the dialog in the namespace
`LINK_WIDGET` — one block per language, the active language listing only what differs from
EN. A new language is a new block; the JavaScript does not change. A module can override a
single text with the `labels` option.

## Styling

The dialog uses the MicroModal classes of `include/micromodal/modal.css`, themed through the
`--ws-*` custom properties of the WBCE admin themes. On a page outside the backend, load
`link-widget-vars.css` for default values, or define the properties yourself.

## Security notes

- The endpoints (page tree, items, saving class/rel values) check the backend login; the
  saving endpoint also requires the form token.
- Class and rel values are reduced to letters, digits, `-`, `_` and `:` before they are sent.
- The widget returns what the editor entered. A module that outputs the link must escape the
  values for the context it prints them in (attribute, HTML).
