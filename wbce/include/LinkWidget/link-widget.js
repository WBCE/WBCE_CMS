/**
 * link-widget.js
 *
 * Pure Vanilla ES6 link dialog — the MicroModal version of the tinymce_wbce
 * "link" plugin (modules/tinymce_wbce/plugins/link/plugin.min.js), without
 * TinyMCE: the same tabs (Link / Email / Phone / Media), the same fields
 * (text, title, class, rel, style, target) and the same internal pickers:
 *
 *   - a searchable, tree-shaped page picker (wbeSelect treeView) that stores
 *     the WBCE-native "[pagelink:NN]" token — LinkResolver turns it into the
 *     real URL at output time, so a link survives its page being moved;
 *   - a second picker for the module items of that page (news posts, …),
 *     stored as "[<module>:NN]";
 *   - the deprecated "[wblinkNN]" is still recognised and written back as
 *     [pagelink:NN];
 *   - class / rel as creatable multi-selects.
 *
 * It does not depend on an editor: it takes the values of one link, shows the
 * dialog and hands the result to onInsert(). The host (a TinyMCE-free
 * contenteditable, a module's own form, …) decides what to do with it.
 *
 * Markup/CSS: the classes of include/micromodal/modal.css (modal__*,
 * tox-form__group, tox-textfield, radio-tabs-wrapper) and wbeSelect.
 *
 * Load it with  I::loadPlugin('include/LinkWidget');  (plugin.json pulls in
 * include/micromodal and include/wbeSelect; the queue never emits a file twice).
 * The class is then window.LinkWidget.
 *
 * Texts: English is built in; the server adds the active language from
 * include/LinkWidget/languages/ (window.LinkWidgetDefaults.labels). To add a language,
 * add languages/XX.php — no JavaScript change. A host can override single labels with
 * the `labels` option.
 *
 * Dependencies: MicroModal + wbeSelect (window.MicroModal, window.WbeSelect) in
 * the window the dialog is shown in; without the plugin loader, `includeUrl`
 * loads them when missing. Without WbeSelect the pickers fall back to plain <select>s.
 *
 * The dialog can live in another document than the one this script runs in
 * (e.g. a widget living in an iframe that shows the dialog in its parent): pass
 * `doc` (and nothing else is needed — the window is doc.defaultView).
 *
 * @author  Christian M. Stefan (https://www.wbeasy.de)
 * @license GNU GPL2
 */

const DEFAULT_LABELS = {
    link: 'Link', internalLink: 'Internal link', email: 'Email', phone: 'Phone', image: 'Media',
    url: 'URL', search: 'Search (ID or title)…', pageItem: 'Or a specific item on this page',
    text: 'Text to display', title: 'Title',
    cssClass: 'Class', rel: 'Rel', style: 'Style (inline CSS)',
    target: 'Target', self: 'Same window', blank: 'New window', top: 'Break out of frameset',
    subject: 'Subject', message: 'Message', imageUrl: 'File URL', chooseImage: 'Choose file…',
    insert: 'Insert', cancel: 'Cancel', dialogTitle: 'Insert/edit link'
};

/**
 * What the dialog offers. Everything is on by default (a full link dialog, like
 * tinymce_wbce's); a host switches off what it has no use for:
 *
 *   new LinkWidget({ features: { email: false, phone: false, style: false } })
 *
 * Tabs / link targets
 *   pages    searchable page tree (wbeSelect), stores [pagelink:NN]
 *   items    second picker for the items of the chosen page (news posts, …) — needs `pages`
 *   url      free URL field (also shows/accepts the raw token and an #anchor)
 *   email    "Email" tab (mailto: with subject and message)
 *   phone    "Phone" tab (tel:)
 *   media    "Media" tab (link to a file/image; browse button when a mediaPicker is given)
 * Fields
 *   text, title, class, rel, style, target
 * Behaviour
 *   newTokens  class/rel accept values that are not in the option lists yet
 *
 * A host-wide default can be set once, before any widget is created:
 *   LinkWidget.defaults = { pagesUrl: '…', features: { style: false } };
 */
const DEFAULT_FEATURES = {
    pages: true, items: true, url: true, email: true, phone: true, media: true,
    text: true, title: true, class: true, rel: true, style: true, target: true,
    newTokens: true
};
const TAB_ORDER = ['link', 'email', 'phone', 'image'];

class LinkWidget {

    /**
     * @param {Object}   options
     * @param {string}   [options.modalId='link-widget-modal']
     * @param {Object}   [options.labels]        Overrides for DEFAULT_LABELS (i18n).
     * @param {Document} [options.doc]           Document the dialog is shown in (default: document).
     * @param {string}   [options.pagesUrl]      JSON endpoint of the page tree
     *        (modules/tinymce_wbce/ajax_pages.php): [{page_id,title,link,level,prefix,visibility,disabled,language}].
     * @param {string}   [options.itemsUrl]      JSON endpoint of page items / item locations
     *        (modules/tinymce_wbce/ajax_link_items.php).
     * @param {string}   [options.includeUrl]    WB_URL + '/include' — loads wbeSelect and MicroModal when missing.
     * @param {string}   [options.assetVer]      Cache-buster for those assets.
     * @param {string}   [options.flagBase]      WB_URL + '/languages/' (language flags in the picker).
     * @param {string[]} [options.classOptions]  Preset values of the Class field.
     * @param {string[]} [options.relOptions]    Preset values of the Rel field.
     * @param {Object}   [options.features]      Switch parts on/off (all on by default) — see DEFAULT_FEATURES:
     *        pages, items, url, email, phone, media, text, title, class, rel, style, target, newTokens.
     * @param {string[]} [options.hideFields]    Shortcut: feature names to switch off.
     * @param {string[]} [options.allowedTargets] Target options offered (default _self, _blank, _top).
     * @param {string}   [options.defaultTarget] Target preselected for a new link ('' = same window).
     * @param {string}   [options.theme]         'dark' to force the dark palette.
     * @param {Function} [options.mediaPicker]   function (onPick(url), currentUrl) — opens the host's file browser;
     *        without it the Media tab's browse button is hidden.
     * @param {Function} [options.onInsert]      onInsert({ href, text, title, target, cssClass, rel, style, html, anchor }).
     * @param {string}   [options.elfinderUrl]   elfinder_postmessage.php — gives the Media tab a built-in file browser.
     * @param {string}   [options.saveOptionsUrl] link_options_save.php — new class/rel values are posted there.
     * @param {string[]} [options.ftan]          [field, value] form token that endpoint needs.
     * @param {string}   [options.preset]        tinymce_wbce preset whose class/rel lists receive the new values.
     * @param {Function} [options.onNewTokens]   onNewTokens({ classes: [], rels: [] }) — tokens not in the option lists.
     * @param {Element|string} [options.insertTarget]  A contenteditable to insert into at the caret (demo mode).
     * @param {Element|string} [options.output]  An element receiving the generated <a> HTML (demo mode).
     */
    constructor(options = {}) {
        // Defaults, weakest first: what the server wrote (window.LinkWidgetDefaults, see
        // LinkWidgetConfig.php / plugin.php), LinkWidget.defaults set by the host's JS, the options.
        const g = { ...(window.LinkWidgetDefaults || {}), ...(window.LinkWidget && window.LinkWidget.defaults ? window.LinkWidget.defaults : {}) };
        options = { ...g, ...options };
        this.modalId      = options.modalId || 'link-widget-modal';
        // English built in, then the server's language (LinkWidgetConfig::labels()), then the host's own
        this.labels       = { ...DEFAULT_LABELS, ...(g.labels || {}), ...(options.labels || {}) };
        this.doc          = options.doc || document;
        this.win          = this.doc.defaultView || window;
        this.pagesUrl     = options.pagesUrl || '';
        this.itemsUrl     = options.itemsUrl || '';
        this.includeUrl   = (options.includeUrl || '').replace(/\/$/, '');
        this.assetVer     = options.assetVer || '';
        this.flagBase     = options.flagBase || '';
        this.classOptions = options.classOptions || [];
        this.relOptions   = options.relOptions || [];
        // features: see DEFAULT_FEATURES; `hideFields` (older option) switches fields off as well
        this.features     = { ...DEFAULT_FEATURES, ...(g.features || {}), ...(options.features || {}) };
        (options.hideFields || []).forEach((f) => { this.features[f] = false; });
        this.allowedTargets = options.allowedTargets || ['_self', '_blank', '_top'];
        this.defaultTarget  = options.defaultTarget || '';
        this.theme        = options.theme || '';
        this.elfinderUrl  = options.elfinderUrl || '';
        this.mediaPicker  = typeof options.mediaPicker === 'function' ? options.mediaPicker
                          : (this.elfinderUrl ? (onPick, cur) => this._pickWithElfinder(onPick, cur) : null);
        // new class/rel values are remembered on the server (tinymce_wbce's link_options_save.php)
        this.saveOptionsUrl = options.saveOptionsUrl || '';
        this.ftan           = Array.isArray(options.ftan) ? options.ftan : null;   // [field, value] form token
        this.preset         = options.preset || '';
        this.onInsert     = typeof options.onInsert === 'function' ? options.onInsert : null;
        this.onNewTokens  = typeof options.onNewTokens === 'function' ? options.onNewTokens : null;
        this.insertTarget = this._resolve(options.insertTarget);
        this.output       = this._resolve(options.output);

        this._pages       = null;   // cached page tree
        this._savedRange  = null;   // caret position inside insertTarget, captured at open()
        this._deps        = null;
    }

    // ── Public API ───────────────────────────────────────────────────────

    /** Wire up one or more trigger buttons, e.g. widget.attach('#insertLinkBtn'). */
    attach(triggerSelector) {
        this.doc.querySelectorAll(triggerSelector).forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                this.open();
            });
        });
        return this;
    }

    /** Open the dialog to edit an existing <a> element (prefills every field). */
    edit(anchorEl) {
        return this.open(anchorEl);
    }

    /**
     * Open the dialog.
     * @param {HTMLAnchorElement|Object|null} source
     *        An existing <a> to edit, a plain object {href,text,title,target,cssClass,rel,style}
     *        to prefill, or nothing for a blank dialog.
     * @returns {Promise<void>}
     */
    open(source = null) {
        this._savedRange = null;
        const isAnchor = source && typeof source.getAttribute === 'function';
        if (this.insertTarget && !isAnchor) {
            const sel = this.win.getSelection();
            if (sel && sel.rangeCount > 0) {
                const range = sel.getRangeAt(0);
                if (this.insertTarget.contains(range.commonAncestorContainer)) {
                    this._savedRange = range.cloneRange();
                }
            }
        }
        const current = this._extractCurrent(source);
        return Promise.all([this._loadPages(), this._ensureDeps()]).then(([pages]) => this._render(current, pages));
    }

    // ── Internal helpers ─────────────────────────────────────────────────

    _resolve(sel) {
        if (!sel) return null;
        return typeof sel === 'string' ? this.doc.querySelector(sel) : sel;
    }

    _esc(s) {
        return String(s == null ? '' : s)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    /** Is this feature / field switched on? */
    _shows(field) {
        return !!this.features[field];
    }

    /** Tabs that are on: link (pages or url), email, phone, image (media). */
    _tabs() {
        const f = this.features;
        return TAB_ORDER.filter((k) => k === 'link' ? (f.pages || f.url) : k === 'image' ? f.media : f[k]);
    }

    _extractCurrent(source) {
        if (source && typeof source.getAttribute === 'function') {
            return {
                el:       source,
                href:     source.getAttribute('href')  || '',
                text:     source.textContent || '',
                title:    source.getAttribute('title')  || '',
                target:   source.getAttribute('target') || '',
                cssClass: source.getAttribute('class')  || '',
                rel:      source.getAttribute('rel')    || '',
                style:    source.getAttribute('style')  || ''
            };
        }
        const d = source || {};
        const selectedText = this.insertTarget && this._savedRange && !this._savedRange.collapsed
            ? this._savedRange.toString()
            : '';
        return {
            el:       null,
            href:     d.href     || '',
            text:     d.text     || selectedText,
            title:    d.title    || '',
            target:   d.target   || '',
            cssClass: d.cssClass || '',
            rel:      d.rel      || '',
            style:    d.style    || ''
        };
    }

    // ── Data and dependencies ────────────────────────────────────────────

    _loadPages() {
        if (this._pages) return Promise.resolve(this._pages);
        if (!this.pagesUrl || !this._shows('pages')) return Promise.resolve([]);
        return fetch(this.pagesUrl, { credentials: 'same-origin' })
            .then((r) => (r.ok ? r.json() : []))
            .then((data) => {
                this._pages = Array.isArray(data) ? data : [];
                if (!this._pages.length) { const p = this._pages; this._pages = null; return p; }
                return this._pages;
            })
            .catch((err) => { console.error('[LinkWidget] failed to load pages:', err); return []; });
    }

    _ensureDeps() {
        const w = this.win;
        if (w.WbeSelect && w.MicroModal) return Promise.resolve(true);
        if (this._deps) return this._deps;
        if (!this.includeUrl) {
            console.warn('[LinkWidget] includeUrl not set — wbeSelect/MicroModal must be loaded by the host.');
            return Promise.resolve(false);
        }
        const q = this.assetVer ? '?v=' + this.assetVer : '';
        const doc = this.doc;
        const loadCss = (href) => {
            if (doc.querySelector('link[href="' + href + '"]')) return;
            const l = doc.createElement('link');
            l.rel = 'stylesheet'; l.href = href;
            doc.head.appendChild(l);
        };
        const loadScript = (src) => new Promise((resolve, reject) => {
            const s = doc.createElement('script');
            s.src = src;
            s.onload = () => resolve();
            s.onerror = () => reject(new Error('script failed to load: ' + src));
            doc.head.appendChild(s);
        });
        loadCss(this.includeUrl + '/wbeSelect/wbeSelect.css' + q);
        loadCss(this.includeUrl + '/micromodal/modal.css' + q);
        this._deps = (w.WbeSelect ? Promise.resolve() : loadScript(this.includeUrl + '/wbeSelect/wbeSelect.js' + q))
            .then(() => (w.MicroModal ? null : loadScript(this.includeUrl + '/micromodal/modal.min.js' + q)))
            .then(() => !!(w.WbeSelect && w.MicroModal))
            .catch((err) => { console.error('[LinkWidget]', err.message || err); return false; });
        return this._deps;
    }

    // ── Dialog rendering ─────────────────────────────────────────────────

    _render(current, list) {
        const T = this.labels;
        const w = this.win;
        const doc = this.doc;
        if (!w.MicroModal) {
            console.error('[LinkWidget] MicroModal is not available.');
            return;
        }
        const E = (s) => this._esc(s);

        // A page link: "[pagelink:NN]" or the deprecated "[wblinkNN]" (written back
        // as [pagelink:NN]); an item link: "[<module>:NN]" (LinkResolver).
        // A page link may carry a #anchor.
        const pageMatch = current.href.match(/^\[(?:pagelink:|wblink)(\d+)\](#[^\s]*)?$/i);
        const itemMatch = !pageMatch && current.href.match(/^\[([a-z0-9_]+):(\d+)\](#[^\s]*)?$/i);
        const mailMatch = current.href.match(/^mailto:([^?]*)(?:\?subject=([^&]*))?(?:&?body=(.*))?$/i);
        const telMatch  = current.href.match(/^tel:(.*)$/i);
        const imgMatch  = !pageMatch && !itemMatch && !mailMatch && !telMatch
            && /\.(jpe?g|png|gif|webp|svg|bmp|avif|ico)(\?|#|$)/i.test(current.href);
        // Tabs that are switched on; a link of a kind that is off lands in the first tab
        // that can show it (a raw value in the URL field) or else in the first tab.
        let tabs = this._tabs();
        if (!tabs.length) { tabs = ['link']; }
        const wanted = (pageMatch || itemMatch) ? 'link' : mailMatch ? 'email' : telMatch ? 'phone' : imgMatch ? 'image' : 'link';
        const initialTab = tabs.indexOf(wanted) !== -1 ? wanted : tabs[0];
        const urlVisible = this._shows('url');
        const curTarget = current.target || this.defaultTarget;
        // the page picker's values are [pagelink:NN] (ajax_pages.php)
        const initialUrl = pageMatch ? '[pagelink:' + pageMatch[1] + ']' + (pageMatch[2] || '') : current.href;
        let selectedToken = pageMatch ? '[pagelink:' + pageMatch[1] + ']' : '';

        const classList = this.classOptions.slice();
        const relList   = this.relOptions.slice();
        const sanitizeToken = (v) => String(v || '').replace(/[^a-zA-Z0-9_\-:]/g, '');
        const tokenOptionsHtml = (listArr, selectedStr) => {
            const selected = String(selectedStr || '').split(/\s+/).filter(Boolean);
            const all = listArr.slice();
            selected.forEach((t) => { if (all.indexOf(t) === -1) all.push(t); });
            return all.map((t) => '<option value="' + E(t) + '"' + (selected.indexOf(t) !== -1 ? ' selected' : '') + '>' + E(t) + '</option>').join('');
        };
        const selectedTokens = (sel) => (sel ? Array.prototype.map.call(sel.selectedOptions, (o) => o.value).filter(Boolean) : []);

        const pageOptionsHtml = () => {
            let html = '<option value=""></option>';
            list.forEach((p) => {
                html += '<option value="' + E(p.link) + '"'
                    + ' data-prefix="' + p.prefix + '"'
                    + ' data-level="' + p.level + '"'
                    + ' data-right="' + p.page_id + '"'
                    + ' data-class="type-' + E(p.visibility) + '"'
                    + (p.language ? ' data-lang="' + E(p.language) + '"' : '')
                    + (p.language && this.flagBase ? ' data-langflag="' + E(this.flagBase + p.language + '.svg') + '"' : '')
                    + ' title="' + E(p.title) + '"'
                    + (p.link === selectedToken ? ' selected' : '')
                    + (p.disabled ? ' disabled' : '')
                    + '>' + p.prefix + E(p.title) + '</option>';
            });
            return html;
        };

        // Remove any stale instance from a previous open.
        const existing = doc.getElementById(this.modalId);
        if (existing) existing.remove();

        const modal = doc.createElement('div');
        modal.id = this.modalId;
        modal.className = 'modal micromodal-slide';
        modal.setAttribute('aria-hidden', 'true');
        if (this.theme) modal.setAttribute('data-theme', this.theme);

        const row = (field, html) => (this._shows(field) ? html : '');
        const group = (id, label, control) => '<div class="tox-form__group"' + (id ? ' id="' + id + '"' : '') + '>'
            + '<label class="modal__label">' + E(label) + '</label>' + control + '</div>';

        modal.innerHTML = ''
            + '<div class="modal__overlay" tabindex="-1" data-micromodal-close>'
            +   '<div class="modal__container" role="dialog" aria-modal="true" aria-labelledby="lw-title">'
            +     '<header class="modal__header">'
            +       '<h1 class="dialog__title" id="lw-title">' + E(T.dialogTitle) + '</h1>'
            +       '<button type="button" class="modal__close" data-micromodal-close aria-label="' + E(T.cancel) + '">&times;</button>'
            +     '</header>'
            +     '<main class="modal__content">'
            +       '<div class="radio-tabs-wrapper">'
            +         (tabs.length > 1 ? tabs : []).map((k) =>
                          '<input id="lw-tt-' + k + '" type="radio" class="radio-tab" name="lw_linktype" value="' + k + '"' + (initialTab === k ? ' checked' : '') + '>'
                        + '<label for="lw-tt-' + k + '">' + E(T[k]) + '</label>').join('')
            +       '</div>'

            +       '<div id="lw_tab_link" class="lw-tab" style="display:' + (initialTab === 'link' ? 'block' : 'none') + '">'
            +         (this._shows('pages') ? '' : '<div style="display:none">') + group('', T.internalLink, '<select id="lw_page_select" data-search-label="' + E(T.search) + '" class="tox-textfield" style="width:100%">' + pageOptionsHtml() + '</select>') + (this._shows('pages') ? '' : '</div>')
            +         group('lw_page_items_wrap', T.pageItem, '<select id="lw_page_items_select" class="tox-textfield" style="width:100%"></select>')
            +         (urlVisible ? '' : '<div style="display:none">') + group('', T.url, '<input type="text" class="tox-textfield" id="lw_url" value="' + E(initialTab === 'link' ? initialUrl : '') + '" placeholder="https://…">') + (urlVisible ? '' : '</div>')
            +       '</div>'

            +       '<div id="lw_tab_email" class="lw-tab" style="display:' + (initialTab === 'email' ? 'block' : 'none') + '">'
            +         group('', T.email, '<input type="email" id="lw_email" class="tox-textfield" value="' + E(mailMatch ? decodeURIComponent(mailMatch[1] || '') : '') + '">')
            +         group('', T.subject, '<input type="text" id="lw_subject" class="tox-textfield" value="' + E(mailMatch && mailMatch[2] ? decodeURIComponent(mailMatch[2]) : '') + '">')
            +         group('', T.message, '<textarea id="lw_body" class="tox-textarea">' + E(mailMatch && mailMatch[3] ? decodeURIComponent(mailMatch[3]) : '') + '</textarea>')
            +       '</div>'

            +       '<div id="lw_tab_phone" class="lw-tab" style="display:' + (initialTab === 'phone' ? 'block' : 'none') + '">'
            +         group('', T.phone, '<input type="tel" id="lw_phone" class="tox-textfield" value="' + E(telMatch ? telMatch[1] : '') + '">')
            +       '</div>'

            +       '<div id="lw_tab_image" class="lw-tab" style="display:' + (initialTab === 'image' ? 'block' : 'none') + '">'
            +         group('', T.imageUrl,
                          '<div style="display:flex;gap:6px;align-items:center">'
                        +   '<input type="text" id="lw_img_url" class="tox-textfield" style="flex:1;min-width:0" value="' + E(initialTab === 'image' ? current.href : '') + '" placeholder="https://…">'
                        +   (this.mediaPicker ? '<button type="button" class="modal__btn" id="lw_img_browse" style="flex-shrink:0">' + E(T.chooseImage) + '</button>' : '')
                        + '</div>')
            +         '<div id="lw_img_preview_wrap" style="display:none;margin-top:8px;text-align:center">'
            +           '<img id="lw_img_preview" alt="" style="max-width:100%;max-height:180px;border:1px solid var(--ws-border);border-radius:6px">'
            +         '</div>'
            +       '</div>'

            +       row('text',  group('', T.text,  '<input type="text" id="lw_text" class="tox-textfield" value="' + E(current.text) + '">'))
            +       row('title', group('', T.title, '<input type="text" id="lw_title" class="tox-textfield" value="' + E(current.title) + '">'))
            +       ((this._shows('class') || this._shows('rel'))
                      ? '<div class="tox-form-row">'
                        + row('class', group('', T.cssClass, '<select id="lw_class" multiple data-placeholder="' + E(T.cssClass) + '" class="tox-textfield" style="width:100%">' + tokenOptionsHtml(classList, current.cssClass) + '</select>'))
                        + row('rel',   group('', T.rel,      '<select id="lw_rel" multiple data-placeholder="' + E(T.rel) + '" class="tox-textfield" style="width:100%">' + tokenOptionsHtml(relList, current.rel) + '</select>'))
                        + '</div>'
                      : '')
            +       row('style', group('', T.style, '<input type="text" id="lw_style" class="tox-textfield" value="' + E(current.style) + '" placeholder="color:#c00; font-weight:bold">'))
            +       row('target', group('', T.target,
                          '<select id="lw_target" class="tox-textfield" style="width:100%">'
                        +   (this.allowedTargets.indexOf('_self') !== -1 ? '<option value="" data-right="_self"' + (!curTarget || curTarget === '_self' ? ' selected' : '') + '>' + E(T.self) + '</option>' : '')
                        +   (this.allowedTargets.indexOf('_blank') !== -1 ? '<option value="_blank" data-right="_blank"' + (curTarget === '_blank' ? ' selected' : '') + '>' + E(T.blank) + '</option>' : '')
                        +   (this.allowedTargets.indexOf('_top') !== -1 ? '<option value="_top" data-right="_top"' + (curTarget === '_top' ? ' selected' : '') + '>' + E(T.top) + '</option>' : '')
                        + '</select>'))
            +     '</main>'
            +     '<footer class="modal__footer">'
            +       '<button type="button" class="modal__btn modal__btn-primary" id="lw_insert_btn">' + E(T.insert) + '</button>'
            +       '<button type="button" class="modal__btn" data-micromodal-close>' + E(T.cancel) + '</button>'
            +     '</footer>'
            +   '</div>'
            + '</div>';
        doc.body.appendChild(modal);
        const $ = (sel) => modal.querySelector(sel);

        // ── Tab switching ────────────────────────────────────────────────
        modal.querySelectorAll('input[name="lw_linktype"]').forEach((radio) => {
            radio.addEventListener('change', () => {
                ['link', 'email', 'phone', 'image'].forEach((k) => {
                    const tabEl = $('#lw_tab_' + k);
                    if (tabEl) tabEl.style.display = (radio.value === k) ? 'block' : 'none';
                });
            });
        });

        // ── Page select <-> URL field: the URL field is the single visible
        // source of truth. Picking a page writes its [pagelink:NN] token into it;
        // editing the URL by hand (once it no longer matches that token) clears
        // the picker, so the two never disagree about what will be inserted.
        const pageSelect = $('#lw_page_select');
        const urlEl      = $('#lw_url');
        let suppressUrlSync = false;

        const itemsWrap   = $('#lw_page_items_wrap');
        const itemsSelect = $('#lw_page_items_select');
        let itemsWs = null;
        let itemPreselect = '';
        const itemsCache = {};
        itemsWrap.style.display = 'none';

        const renderItems = () => { if (itemsWs) itemsWs.rebuildOptions(); };
        const hideItems = () => {
            itemsWrap.style.display = 'none';
            itemsSelect.innerHTML = '';
            renderItems();
        };
        const showItems = (groups) => {
            let html = '<option value=""></option>';
            groups.forEach((g) => {
                html += '<optgroup label="' + E(g.module) + '">';
                (g.items || []).forEach((it) => {
                    const id = String(it.value || '').match(/:(\d+)\]$/);
                    html += '<option value="' + E(it.value) + '"' + (id ? ' data-right="' + id[1] + '"' : '')
                        + ' title="' + E(it.label) + '">' + E(it.label) + '</option>';
                });
                html += '</optgroup>';
            });
            itemsSelect.innerHTML = html;
            itemsWrap.style.display = '';
            if (!itemsWs && w.WbeSelect) {
                itemsWs = w.WbeSelect.init(itemsSelect, {
                    useSearch: true, customSelector: 'flag-right', searchFields: 'text right',
                    openOnFocus: false, fixedDropdown: true
                });
            } else {
                renderItems();
            }
        };
        const loadPageItems = (token) => {
            if (!this.itemsUrl || !this._shows('items')) return;
            const m = String(token || '').match(/^\[(?:pagelink:|wblink)(\d+)\]$/i);
            if (!m) { hideItems(); return; }
            const pageId = m[1];
            const show = (groups) => {
                if (!groups.length) { hideItems(); return; }
                showItems(groups);
                if (itemPreselect) {
                    itemsSelect.value = itemPreselect;
                    itemPreselect = '';
                    renderItems();
                }
            };
            if (itemsCache[pageId]) { show(itemsCache[pageId]); return; }
            hideItems();
            fetch(this.itemsUrl + '?page_id=' + encodeURIComponent(pageId), { credentials: 'same-origin' })
                .then((r) => r.json())
                .then((groups) => {
                    groups = Array.isArray(groups) ? groups : [];
                    itemsCache[pageId] = groups;
                    show(groups);
                })
                .catch(() => { /* items are optional */ });
        };
        const applyPageSelection = (token) => {
            selectedToken = token;
            if (!suppressUrlSync) urlEl.value = token;
            loadPageItems(token);
        };

        itemsSelect.addEventListener('change', () => {
            // Plain assignment, no 'input' event — so the manual-edit listener below
            // does not take this for typing and reset the page picker. An emptied
            // pick ("×") links the whole page again.
            if (itemsSelect.value) urlEl.value = itemsSelect.value;
            else if (selectedToken) urlEl.value = selectedToken;
        });
        pageSelect.addEventListener('change', () => applyPageSelection(pageSelect.value));
        if (w.WbeSelect && this._shows('pages')) {
            w.WbeSelect.init(pageSelect, {
                useSearch: true, customSelector: 'flag-right', treeView: true, searchFields: 'text right',
                openOnFocus: false,
                // .modal__container scrolls: a fixed (viewport) dropdown does not grow it
                fixedDropdown: true
            });
        }

        // Editing an existing page link: preload its items so the second picker is there at once.
        if (selectedToken) loadPageItems(selectedToken);

        // Editing an existing item link ([news_img:6]): ask where it lives and pre-select
        // its page and the entry (LinkResolver::itemLocation()).
        if (itemMatch && this.itemsUrl && this._shows('items') && this._shows('pages')) {
            fetch(this.itemsUrl + '?token=' + encodeURIComponent(current.href.replace(/#.*$/, '')), { credentials: 'same-origin' })
                .then((r) => r.json())
                .then((loc) => {
                    if (!loc || !loc.page_id) return;
                    itemPreselect = current.href.replace(/#.*$/, '');
                    suppressUrlSync = true;
                    pageSelect.value = '[pagelink:' + loc.page_id + ']';
                    pageSelect.dispatchEvent(new w.Event('change', { bubbles: true }));
                    suppressUrlSync = false;
                })
                .catch(() => { /* the bare token stays usable */ });
        }

        urlEl.addEventListener('input', () => {
            // typing "[pagelink:5]#anchor" keeps the page selected; anything else clears it
            const base = urlEl.value.replace(/#.*$/, '');
            if (selectedToken && base !== selectedToken) {
                selectedToken = '';
                suppressUrlSync = true;
                pageSelect.value = '';
                pageSelect.dispatchEvent(new w.Event('change'));
                suppressUrlSync = false;
            }
        });

        // ── Target / class / rel ─────────────────────────────────────────
        const targetSelect = $('#lw_target');
        if (targetSelect && w.WbeSelect) {
            w.WbeSelect.init(targetSelect, { customSelector: 'flag-right', openOnFocus: false, fixedDropdown: true });
        }
        const classSelect = $('#lw_class');
        const relSelect   = $('#lw_rel');
        if (w.WbeSelect) {
            [classSelect, relSelect].forEach((sel) => {
                if (sel) w.WbeSelect.init(sel, { allowNew: this._shows('newTokens'), sanitizeNew: sanitizeToken, openOnFocus: false, fixedDropdown: true });
            });
        }

        // ── Media tab ────────────────────────────────────────────────────
        const imgUrlEl    = $('#lw_img_url');
        const imgPrevWrap = $('#lw_img_preview_wrap');
        const imgPrev     = $('#lw_img_preview');
        const updateImgPreview = () => {
            const u = imgUrlEl ? imgUrlEl.value.trim() : '';
            if (u) { imgPrev.src = u; imgPrevWrap.style.display = ''; }
            else   { imgPrev.removeAttribute('src'); imgPrevWrap.style.display = 'none'; }
        };
        if (imgUrlEl) {
            imgUrlEl.addEventListener('input', updateImgPreview);
            // the preview only makes sense for images — hide it again for any other file
            imgPrev.addEventListener('error', () => { if (imgPrev.getAttribute('src')) imgPrevWrap.style.display = 'none'; });
            updateImgPreview();
        }
        const imgBrowse = $('#lw_img_browse');
        if (imgBrowse && this.mediaPicker) {
            imgBrowse.addEventListener('click', () => {
                this.mediaPicker((url) => { imgUrlEl.value = url; updateImgPreview(); }, imgUrlEl.value.trim());
            });
        }

        // ── Insert / Cancel ──────────────────────────────────────────────
        $('#lw_insert_btn').addEventListener('click', () => {
            this._handleInsert(modal, current, { urlEl, imgUrlEl, classSelect, relSelect, classList, relList, selectedTokens });
        });

        w.MicroModal.show(this.modalId, {
            disableScroll: true,
            onClose: (m) => m.remove()
        });
    }

    // ── Insert handling ──────────────────────────────────────────────────

    _handleInsert(modal, current, ctx) {
        const w = this.win;
        const val = (sel) => { const el = modal.querySelector(sel); return el ? el.value : ''; };
        const activeTab = (modal.querySelector('input[name="lw_linktype"]:checked') || {}).value || 'link';
        let href = '';

        if (activeTab === 'link') {
            href = ctx.urlEl.value.trim();
        } else if (activeTab === 'email') {
            const mail = val('#lw_email').trim();
            if (mail) {
                href = 'mailto:' + mail;
                const q = [];
                const sub  = val('#lw_subject').trim();
                const body = val('#lw_body').trim();
                if (sub)  q.push('subject=' + encodeURIComponent(sub));
                if (body) q.push('body=' + encodeURIComponent(body));
                if (q.length) href += '?' + q.join('&');
            }
        } else if (activeTab === 'phone') {
            const tel = val('#lw_phone').trim();
            if (tel) href = 'tel:' + tel;
        } else if (activeTab === 'image') {
            href = ctx.imgUrlEl ? ctx.imgUrlEl.value.trim() : '';
        }

        // the deprecated token is written back in the current form
        href = href.replace(/^\[wblink(\d+)\]/i, '[pagelink:$1]');

        if (!href) {
            w.MicroModal.close(this.modalId);
            return;
        }

        // a class/rel typed but not confirmed with Enter/comma is not in the <select> yet
        [ctx.classSelect, ctx.relSelect].forEach((sel) => {
            const ws = sel && w.WbeSelect && w.WbeSelect.get(sel);
            if (ws && typeof ws.commitTyped === 'function') ws.commitTyped();
        });
        const classTokens = ctx.selectedTokens(ctx.classSelect);
        const relTokens   = ctx.selectedTokens(ctx.relSelect);

        // text/title/class/rel/style that the dialog does not show keep their old value
        const kept = (field, key, shown) => (this._shows(field) ? shown : (current[key] || ''));
        const text     = this._shows('text') ? (val('#lw_text') || href) : (current.text || href);
        const title    = kept('title', 'title', val('#lw_title'));
        let   target   = kept('target', 'target', val('#lw_target'));
        const cssClass = this._shows('class') ? classTokens.join(' ') : (current.cssClass || '');
        const rel      = this._shows('rel') ? relTokens.join(' ') : (current.rel || '');
        const style    = kept('style', 'style', val('#lw_style').trim());

        if (this.onNewTokens || this.saveOptionsUrl) {
            const classes = this._shows('newTokens') ? classTokens.filter((t) => ctx.classList.indexOf(t) === -1) : [];
            const rels    = this._shows('newTokens') ? relTokens.filter((t) => ctx.relList.indexOf(t) === -1) : [];
            if (classes.length || rels.length) {
                if (this.onNewTokens) this.onNewTokens({ classes, rels });
                this._saveTokens(classes, rels);
            }
        }

        // "_self" is the browser default — selectable in the UI, never written into markup
        if (target === '_self') target = '';

        const attrs = 'href="' + this._esc(href) + '"'
            + (title    ? ' title="'  + this._esc(title)    + '"' : '')
            + (target   ? ' target="' + this._esc(target)   + '"' : '')
            + (cssClass ? ' class="'  + this._esc(cssClass) + '"' : '')
            + (rel      ? ' rel="'    + this._esc(rel)      + '"' : '')
            + (style    ? ' style="'  + this._esc(style)    + '"' : '');
        const html = '<a ' + attrs + '>' + this._esc(text) + '</a>';

        const result = { href, text, title, target, cssClass, rel, style, html, anchor: current.el };

        if (this.onInsert) {
            this.onInsert(result);
        } else if (current.el) {
            this._applyToAnchor(current.el, result);
        } else if (this.insertTarget) {
            this._insertAtCaret(result);
        } else if (this.output) {
            this._writeOutput(result);
        } else {
            console.warn('[LinkWidget] No onInsert/insertTarget/output configured — result:', result);
        }

        w.MicroModal.close(this.modalId);
    }

    /** Fire-and-forget: remember new class/rel values for everyone (needs the form token). */
    _saveTokens(classes, rels) {
        if (!this.saveOptionsUrl) return;
        const b = new URLSearchParams();
        if (this.preset) b.set('preset', this.preset);
        if (classes.length) b.set('classes', classes.join(' '));
        if (rels.length) b.set('rels', rels.join(' '));
        if (this.ftan) b.set(this.ftan[0], this.ftan[1]);
        fetch(this.saveOptionsUrl, { method: 'POST', body: b, credentials: 'same-origin' }).catch(() => {});
    }

    /** Built-in file browser: the shared elFinder postMessage bridge (elfinder_postmessage.php). */
    _pickWithElfinder(onPick, currentUrl) {
        const win = this.win;
        const onMsg = (e) => {
            if (e.origin !== win.location.origin || !e.data || e.data.wbceMediaPick !== true) return;
            win.removeEventListener('message', onMsg);
            onPick(e.data.url);
        };
        win.addEventListener('message', onMsg);
        const url = this.elfinderUrl + (currentUrl ? '?select=' + encodeURIComponent(currentUrl) : '');
        const w = 900, h = 600;
        const left = Math.max(0, Math.round((win.screen.width - w) / 2));
        const top = Math.max(0, Math.round((win.screen.height - h) / 2));
        const popup = win.open(url, 'LinkWidgetMediaPicker', 'width=' + w + ',height=' + h + ',left=' + left + ',top=' + top + ',resizable=yes,scrollbars=yes');
        if (popup) popup.focus();
    }

    _applyToAnchor(anchor, r) {
        anchor.setAttribute('href', r.href);
        r.title    ? anchor.setAttribute('title', r.title)   : anchor.removeAttribute('title');
        r.target   ? anchor.setAttribute('target', r.target) : anchor.removeAttribute('target');
        r.cssClass ? anchor.setAttribute('class', r.cssClass): anchor.removeAttribute('class');
        r.rel      ? anchor.setAttribute('rel', r.rel)       : anchor.removeAttribute('rel');
        r.style    ? anchor.setAttribute('style', r.style)   : anchor.removeAttribute('style');
        anchor.textContent = r.text;
    }

    _insertAtCaret(r) {
        this.insertTarget.focus();
        const sel = this.win.getSelection();
        sel.removeAllRanges();
        const range = this._savedRange || this.doc.createRange();
        if (!this._savedRange) {
            range.selectNodeContents(this.insertTarget);
            range.collapse(false);
        }
        sel.addRange(range);

        range.deleteContents();
        const a = this.doc.createElement('a');
        a.setAttribute('href', r.href);
        if (r.title)    a.setAttribute('title', r.title);
        if (r.target)   a.setAttribute('target', r.target);
        if (r.cssClass) a.setAttribute('class', r.cssClass);
        if (r.rel)      a.setAttribute('rel', r.rel);
        if (r.style)    a.setAttribute('style', r.style);
        a.textContent = r.text;
        range.insertNode(a);

        range.setStartAfter(a);
        range.setEndAfter(a);
        sel.removeAllRanges();
        sel.addRange(range);

        if (this.output) this._writeOutput(r);
    }

    _writeOutput(r) {
        const el = this.output;
        if ('value' in el) el.value = r.html;
        else el.textContent = r.html;
    }
}

// Classic script (no ES module), so I::loadPlugin('include/LinkWidget') and a plain
// <script> tag can both load it: the class is published as window.LinkWidget.
window.LinkWidget = LinkWidget;
