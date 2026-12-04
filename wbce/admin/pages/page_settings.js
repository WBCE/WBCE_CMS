/**
 * WBCE CMS — the settings of a page: of an existing one (settings.php,
 * pages_settings.twig, #page-settings-form) and of one to add
 * (index.php, pages_add.twig, #page-add-form).
 *
 * Both forms
 *  - Selects → wbeSelect (options from data-ws).
 *  - Save via fetch: errors at the fields and as toast (naming the fields).
 *  - Under the name field the whole link, as saving would store it: at once
 *    a rough guess, 250 ms after the last change the server's answer
 *    (settings_link.php / add_link.php, both PageForm::linkFor()) — a link
 *    another page has shows in red. A filename typed by hand takes only
 *    the characters it can keep.
 *  - A checkbox with data-remember="key" keeps its state in this browser
 *    (localStorage).
 *  - An expired session or token is reported by the backend-wide notice
 *    (include/SessionTimeout/SessionTimeout.js), not by a second message.
 *
 * Page settings (settings_save.php)
 *  - No reload: toast for the result; "Save & back" goes to the page tree.
 *  - The filename comes back as stored (page_filename() may change it) and
 *    replaces what was typed; the head follows the page title.
 *  - "Allowed viewers" only with visibility "private" or "registered".
 *  - Leaving the page with unsaved changes asks first.
 *  - Character counters (wbSeoTool's limits): include/CharCounter/CharCounter.js.
 *
 * Add page (add_save.php)
 *  - The filename follows the menu title until one is typed by hand; the
 *    link comes from the filename where one is typed, else from the menu
 *    title. The link preview sits under the filename (advanced options).
 *  - "Show advanced options": filename, the SEO settings (page title,
 *    description, keywords; counters: CharCounter.js), menu, language (all
 *    in or under data-advanced); an error in one of them opens them.
 *  - The language follows the parent's until it is chosen by hand.
 *  - Once added: the new page's modify.php, or with "go to the new page"
 *    off the page tree again; "page added" waits there (a session toast).
 *  - "Add child page" in the page tree: add_child_page(id) (page_tree.php,
 *    the themes' addChildPage()) → WbcePageAdd.setParent(id) selects that
 *    page as parent and puts the cursor into the menu title. An older
 *    pages.htt with its own plain form is still served the old way.
 *
 * Same conventions as admin/settings/settings.js.
 *
 * @since 1.7.0
 */
(() => {
    'use strict';

    // ═══════ Shared ═════════════════════════════════════════════════════

    const toast = (message, type) => {
        if (typeof window.showToast === 'function') {
            window.showToast(message, type, type === 'error' ? 0 : 4000);
        } else {
            alert(message);
        }
    };

    const rowOf = (form, name) => form.querySelector(`.cp-setting-row[data-field="${CSS.escape(name)}"]`);

    const whenReady = (fn) => {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', fn);
        } else {
            fn();
        }
    };

    // ── Selects → wbeSelect (options from data-ws) ──────────────────────
    const initSelects = (form) => whenReady(() => {
        if (typeof window.WbeSelect === 'undefined') return;
        form.querySelectorAll('select.ws-select').forEach((sel) => {
            let opts = {};
            try { opts = JSON.parse(sel.dataset.ws || '{}') || {}; } catch (e) { /* keep defaults */ }
            if (Array.isArray(opts)) opts = {};
            window.WbeSelect.init(sel, opts);
        });
    });

    /** Select a value from code: the widget follows, listeners hear it. */
    const selectValue = (select, value, detail = {}) => {
        select.value = value;
        window.WbeSelect?.get(select)?.rebuildOptions();
        select.dispatchEvent(new CustomEvent('change', { bubbles: true, detail }));
    };

    // ── Checkboxes with data-remember ───────────────────────────────────
    // Call after the checkboxes' own change listeners: a stored state is
    // set with a change event, so they follow it.
    const remember = (form) => {
        form.querySelectorAll('input[type=checkbox][data-remember]').forEach((box) => {
            const key = box.dataset.remember;
            box.addEventListener('change', () => {
                try { localStorage.setItem(key, box.checked ? '1' : '0'); } catch (e) { /* private mode */ }
            });
            let stored = null;
            try { stored = localStorage.getItem(key); } catch (e) { /* private mode */ }
            if (stored !== null && (stored === '1') !== box.checked) {
                box.checked = stored === '1';
                box.dispatchEvent(new Event('change', { bubbles: true }));
            }
        });
    };

    // ── Errors ──────────────────────────────────────────────────────────
    const clearErrors = (form) => {
        form.querySelectorAll('.cp-setting-row.has-error').forEach((row) => {
            row.classList.remove('has-error');
            const box = row.querySelector('.cp-setting-error');
            if (box) { box.textContent = ''; box.hidden = true; }
        });
    };

    const showErrors = (form, errors) => {
        let first = null;
        Object.entries(errors || {}).forEach(([name, message]) => {
            const row = rowOf(form, name);
            if (!row) return;
            row.hidden = false;
            row.classList.add('has-error');
            const box = row.querySelector('.cp-setting-error');
            if (box) { box.textContent = message; box.hidden = false; }
            first ??= row;
        });
        first?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        first?.querySelector('input:not([type=hidden]), select, textarea')?.focus({ preventScroll: true });
    };

    /** A failed save: toast naming the fields, errors at the fields. */
    const reportFailure = (form, result) => {
        if (result.denied) return;
        const labels = Object.keys(result.errors || {})
            .map((name) => rowOf(form, name)?.querySelector('.cp-setting-name')?.textContent.trim())
            .filter(Boolean);
        toast(labels.length ? `${result.message}: ${labels.join(', ')}` : result.message, 'error');
        showErrors(form, result.errors);
    };

    // ── Save ────────────────────────────────────────────────────────────
    // adjust(body): change what is sent (FormData) before it goes
    const post = async (form, adjust = () => {}) => {
        const body = new FormData(form);
        adjust(body);
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'fetch', 'Accept': 'application/json' },
            });
            // session/token expired: SessionTimeout.js shows its own notice
            if (window.WbceSession?.isDenied(response)) return { ok: false, denied: true, errors: {} };
            if (response.status >= 500) return { ok: false, message: form.dataset.msgError, errors: {} };
            const data = await response.json();
            return window.WbceSession?.isDenied(data) ? { ...data, denied: true, errors: {} } : data;
        } catch (e) {
            // a PHP error (or a module's add.php that printed a page) instead of JSON
            return { ok: false, message: form.dataset.msgError, errors: {} };
        }
    };

    // ── A filename typed by hand ────────────────────────────────────────
    // Only letters (any script: page_filename() romanizes them, ü → ue),
    // digits, spaces, "-", "_" and "." are taken; anything else would end up
    // as a spacer or an entity name in the link (a&b → a-amp-b). Others, and
    // a leading dot (a hidden file), are removed on input, typed or pasted,
    // and the field (its .cp-input-suffix) flashes. Call before linkPreview()
    // for the same field: the preview then sees the cleaned value.
    const REJECT = /[^\p{L}\p{M}\p{N}\s._-]/gu;
    const clean  = (v) => v.replace(REJECT, '').replace(/^\.+/, '');

    // roughly what page_filename() does: until the server answers
    const guessFilename = (v, spacer) => clean(v).trim().replace(/\s+/g, spacer)
        .replace(/\.+/g, '.').replace(/\.+$/, '').toLowerCase();

    const guardFilename = (input) => {
        const box = input.closest('.cp-input-suffix');
        input.addEventListener('input', () => {
            const value = input.value;
            const kept  = clean(value);
            if (kept === value) return;
            // keep the caret where it was, minus what was removed before it
            const caret = clean(value.slice(0, input.selectionStart ?? value.length)).length;
            input.value = kept;
            input.setSelectionRange(caret, caret);
            if (box) {
                box.classList.remove('is-rejected');
                void box.offsetWidth; // restart the animation
                box.classList.add('is-rejected');
            }
        });
    };

    // ── The whole link under the name field ─────────────────────────────
    // form: its hidden inputs (token) go along, data-link-url is asked
    // input/also: the fields the link depends on, followed and sent
    // name: () => the text the link comes from
    // preview: .cp-link-preview (data-dir, data-spacer; .cp-link-path,
    //          .cp-link-file, .cp-link-note inside)
    // parent: the parent select; its options carry data-link
    // adjust(body): change what is sent (FormData) before it goes
    // answer(data): the server's answer {link, taken, message}
    // Returns refresh(): call after changing a field from code.
    const linkPreview = ({
        form, input, preview, parent, also = [], name = () => input.value,
        adjust = () => {}, answer = () => {},
    }) => {
        const path   = preview.querySelector('.cp-link-path');
        const file   = preview.querySelector('.cp-link-file');
        const note   = preview.querySelector('.cp-link-note');
        const dir    = preview.dataset.dir || '';
        const spacer = preview.dataset.spacer || '-';
        let timer   = 0;
        let request = null;

        const parentLink = () => parent?.selectedOptions[0]?.dataset.link ?? '';

        const show = (link, taken = false, message = '') => {
            const cut = link.lastIndexOf('/');
            path.textContent = dir + link.slice(0, cut + 1);
            file.textContent = link.slice(cut + 1) || '…';
            preview.classList.toggle('is-taken', taken);
            note.textContent = message;
            note.hidden = message === '';
        };

        const ask = async () => {
            request?.abort();
            request = new AbortController();
            const body = new FormData();
            form.querySelectorAll('input[type=hidden]').forEach((h) => body.append(h.name, h.value));
            [input, ...also].forEach((field) => body.set(field.name, field.value));
            body.set('parent', parent?.value ?? '0');
            adjust(body);
            try {
                const response = await fetch(form.dataset.linkUrl, {
                    method: 'POST',
                    body,
                    credentials: 'same-origin',
                    signal: request.signal,
                    headers: { 'X-Requested-With': 'fetch', 'Accept': 'application/json' },
                });
                // session/token expired: SessionTimeout.js shows its own notice
                if (window.WbceSession?.isDenied(response)) return;
                const data = await response.json();
                if (!data.ok) return;
                show(data.link || `${parentLink()}/`, data.taken, data.message);
                answer(data);
            } catch (e) {
                // aborted by a newer request, or no JSON: the guess stays
            }
        };

        const refresh = () => {
            show(`${parentLink()}/${guessFilename(name(), spacer)}`);
            clearTimeout(timer);
            timer = setTimeout(ask, 250);
        };

        [input, ...also].forEach((field) => field.addEventListener('input', refresh));
        parent?.addEventListener('change', refresh);
        return refresh;
    };

    // ═══════ Page settings ══════════════════════════════════════════════

    const pageSettings = (form) => {
        let dirty = false;
        let busy  = false;
        initSelects(form);

        // allowed viewers: only for private and registered pages
        const visibility = form.querySelector('[name=visibility]');
        const viewers    = rowOf(form, 'viewing_groups');
        visibility?.addEventListener('change', () => {
            if (viewers) viewers.hidden = !['private', 'registered'].includes(visibility.value);
        });

        // the filename: only characters it takes; the whole link below it
        const link    = form.querySelector('[name=link]');
        const preview = document.getElementById('ps_link_preview');
        let refreshLink = () => {};
        if (link) {
            guardFilename(link);
            if (preview) {
                refreshLink = linkPreview({ form, input: link, preview, parent: form.querySelector('[name=parent]') });
            }
        }

        // mod_multilingual's "reset page code" link leaves the page
        form.querySelectorAll('a[data-confirm]').forEach((a) => {
            a.addEventListener('click', (e) => { if (!confirm(a.dataset.confirm)) e.preventDefault(); });
        });

        form.addEventListener('input', () => { dirty = true; });
        form.addEventListener('change', () => { dirty = true; });
        window.addEventListener('beforeunload', (event) => {
            if (!dirty) return;
            event.preventDefault();
            event.returnValue = '';
        });

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (busy) return;
            const back    = event.submitter?.hasAttribute('data-back');
            const buttons = form.querySelectorAll('button[type=submit]');
            busy = true;
            buttons.forEach((b) => { b.disabled = true; });
            clearErrors(form);

            const result = await post(form);
            let leaving = false;
            if (!result.ok) {
                reportFailure(form, result);
            } else {
                dirty = false;
                // errors are sticky toasts; once saved they no longer apply
                document.querySelectorAll('#toast-container .toast-error').forEach((t) => t.remove());
                if (link && typeof result.link === 'string') {
                    link.value = result.link;
                    refreshLink();
                }
                const head = document.getElementById('ps_head_title');
                if (head && typeof result.title === 'string') head.textContent = result.title;
                toast(result.message, 'success');
                if (back) {
                    leaving = true;
                    setTimeout(() => { window.location.href = form.dataset.backUrl; }, 800);
                }
            }
            if (!leaving) {
                busy = false;
                buttons.forEach((b) => { b.disabled = false; });
            }
        });
    };

    // ═══════ Add page ═══════════════════════════════════════════════════

    const addPage = (form) => {
        const title    = form.querySelector('[name=menu_title]');
        const link     = form.querySelector('[name=link]');
        const parent   = form.querySelector('[name=parent]');
        const language = form.querySelector('[name=language]');
        const advanced = document.getElementById('pa_advanced');
        let busy = false;
        initSelects(form);

        // advanced options: the rows with data-advanced
        advanced?.addEventListener('change', () => {
            form.querySelectorAll('[data-advanced]').forEach((row) => { row.hidden = !advanced.checked; });
        });
        remember(form);

        // the filename follows the menu title until one is typed by hand
        // (emptied again, it follows once more); while it follows, it is not
        // sent: the server makes it from the menu title itself
        const preview = document.getElementById('pa_link_preview');
        let linkFollows = link?.value.trim() === '';
        const notFollowing = (body) => { if (linkFollows) body.set('link', ''); };
        if (title && link && preview) {
            const spacer = preview.dataset.spacer || '-';
            guardFilename(link); // first: what is left of the typing counts
            link.addEventListener('input', () => { linkFollows = link.value.trim() === ''; });
            // before linkPreview(): the preview sees the filename already
            title.addEventListener('input', () => {
                if (linkFollows) link.value = guessFilename(title.value, spacer);
            });
            const refreshLink = linkPreview({
                form, input: link, also: [title], preview, parent,
                name: () => (linkFollows ? title.value : link.value),
                adjust: notFollowing,
                // the filename as the server makes it (ü → ue, a&b → a-amp-b);
                // a top-level index/intro gets its id only once added
                answer: (data) => {
                    const file = (data.link || '').split('/').pop();
                    if (linkFollows && file !== '' && !file.includes('…')) link.value = file;
                },
            });
            if (title.value || link.value) refreshLink();
        }

        // the language: the parent's, until chosen by hand
        let languageChosen = false;
        language?.addEventListener('change', (e) => { if (!e.detail?.fromParent) languageChosen = true; });
        parent?.addEventListener('change', () => {
            const lang = parent.selectedOptions[0]?.dataset.lang;
            if (!language || languageChosen || !lang || language.value === lang) return;
            if (Array.from(language.options).some((o) => o.value === lang)) {
                selectValue(language, lang, { fromParent: true });
            }
        });

        // "add child page" in the page tree
        window.WbcePageAdd = {
            setParent: (pageId) => {
                const option = parent && Array.from(parent.options).find((o) => o.value === String(pageId));
                if (option && !option.disabled) selectValue(parent, option.value);
                form.scrollIntoView({ behavior: 'smooth', block: 'center' });
                title?.focus({ preventScroll: true });
            },
        };

        form.addEventListener('submit', async (event) => {
            event.preventDefault();
            if (busy) return;
            const button = form.querySelector('button[type=submit]');
            busy = true;
            if (button) button.disabled = true;
            clearErrors(form);

            const result = await post(form, notFollowing);
            if (result.ok && typeof result.redirect === 'string') {
                // the new page or the page tree again; "page added" waits there
                window.location.href = result.redirect;
                return; // stays busy: the page is leaving
            }
            // an error in a hidden advanced field: show them
            const hidden = Object.keys(result.errors || {}).some((name) => rowOf(form, name)?.closest('[data-advanced]'));
            if (hidden && advanced && !advanced.checked) {
                advanced.checked = true;
                advanced.dispatchEvent(new Event('change', { bubbles: true }));
            }
            reportFailure(form, result);
            busy = false;
            if (button) button.disabled = false;
        });
    };

    // ═══════ Start ══════════════════════════════════════════════════════

    const settingsForm = document.getElementById('page-settings-form');
    if (settingsForm) pageSettings(settingsForm);
    const addForm = document.getElementById('page-add-form');
    if (addForm) addPage(addForm);

    // "add child page" in the page tree (formerly eggsurplus.js): a global,
    // the page tree calls it by name
    window.add_child_page = (pageId) => {
        if (window.WbcePageAdd) {
            window.WbcePageAdd.setParent(pageId);
            return;
        }
        // an older pages.htt with its own plain form
        const form = document.forms.add;
        if (!form?.parent) return;
        const option = Array.from(form.parent.options).find((o) => o.value === String(pageId));
        if (option) form.parent.value = option.value;
        form.title?.focus();
    };
})();
