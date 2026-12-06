/**
 * CodeEditorToolbar.jquery.js
 * jQuery plugin — CodeMirror-based code editor with toolbar.
 * Drop-in replacement for aceToolbarWrapper.jquery.js.
 *
 * Requires: jQuery, CodeMirror (loaded via registerCodeEditorToolbar() in PHP)
 * Globals set by PHP before this script runs:
 *   CmDir        — URL to the codemirror/ folder
 *   CmTheme      — initial theme name  ('wbce-day' | 'wbce-night')
 *   CmFontSize   — initial font size in px (integer)
 *   CEditorCfg   — localStorage snapshot (same key 'AceCfg' for backward compat)
 *
 * @author  Christian M. Stefan (original aceToolbarWrapper)
 * @version 2.0.0 (CodeMirror port)
 */

// CeToolbarDir: set by CodeEditor PHP class (CM_Config) or by AFE fallback.
// When loaded from CM_Config, PHP already inserted CSS+JS — self-load is skipped.
var CeToolbarDir = (typeof CeToolbarDir !== 'undefined')
    ? CeToolbarDir
    : WB_URL + '/modules/cwsoft-addon-file-editor/CodeEditorToolbar';

// Self-load only when NOT loaded by PHP (AFE standalone mode)
if (typeof CET_PHP_LOADED === 'undefined') {
    (function () {
        var head = document.head || document.getElementsByTagName('head')[0];
        var link = document.createElement('link');
        link.rel  = 'stylesheet';
        link.href = CeToolbarDir + '/CodeEditorToolbar.css';
        head.appendChild(link);
        ['/i18n.js', '/searchcursor.js', '/search.js'].forEach(function(f) {
            var s = document.createElement('script');
            s.src = CeToolbarDir + f;
            head.appendChild(s);
        });
    })();
}

// Translation helper (same as before)
var languageData = languageData || {};
function L_(key) {
    var lang = (typeof LANGUAGE !== 'undefined' ? LANGUAGE : 'en').toLowerCase();
    if (languageData[lang]) {
        return languageData[lang][key] || (languageData['en'] && languageData['en'][key]) || key;
    }
    return key;
}

// ── CodeMirror mode mapping ───────────────────────────────────────────────
// ── Toast: reads HX-Trigger header set by Alerts::toast() in PHP ─────────────
// window.showToast() is guaranteed by Alerts::ensureToastAssets() (called from CodeEditor::init)
function fireToast(xhr) {
    var raw = xhr && xhr.getResponseHeader('HX-Trigger');
    if (!raw) return;
    var ev;
    try { ev = JSON.parse(raw); } catch (e) { return; }
    var t = ev.showToast;
    if (!t || typeof window.showToast !== 'function') return;
    // Handle queue format {queue: [...]} or legacy single-object {message, type, ...}
    var toasts = Array.isArray(t.queue) ? t.queue : [t];
    toasts.forEach(function(item) {
        window.showToast(
            item.message  || '',
            item.type     || 'success',
            typeof item.duration !== 'undefined' ? item.duration : 4000,
            item.icon     || ''
        );
    });
}

// ── Jump to the line CodeVet flagged — 1-based, -1/0 means "no line info" ──
var _errorLineMarks = {};
function jumpToErrorLine(editor, line, instanceId) {
    if (!editor || !line || line < 1) return;
    var idx = line - 1;
    if (instanceId && _errorLineMarks[instanceId] !== undefined) {
        editor.removeLineClass(_errorLineMarks[instanceId], 'background', 'cet-error-line');
    }
    editor.addLineClass(idx, 'background', 'cet-error-line');
    if (instanceId) _errorLineMarks[instanceId] = idx;
    editor.setCursor({ line: idx, ch: 0 });
    editor.scrollIntoView({ line: idx, ch: 0 }, 100);
}

function getCMMode(ext) {
    var map = {
        php:        'application/x-httpd-php',
        phtml:      'application/x-httpd-php',
        tpl:        'application/x-httpd-php',
        html:       'text/html',
        htm:        'text/html',
        htt:        'text/html',
        twig:       {name: 'twig', base: 'text/html'},
        css:        'text/css',
        scss:       'text/x-scss',
        js:         'text/javascript',
        json:       'application/json',
        xml:        'text/xml',
        svg:        'text/xml',
        sql:        'text/x-sql',
        ini:        'text/x-properties',
        properties: 'text/x-properties',
        md:         'text/x-markdown',
        txt:        'text/plain'
    };
    return map[ext] || 'text/plain';
}

// ── jQuery plugin ─────────────────────────────────────────────────────────
(function ($) {

    // ── Toolbar HTML templates ────────────────────────────────────────────
    var wrapperToolbarTpl = `
        <div class="toolbar">
            <ul class="button-group">
                <li title="${L_('Fullscreen mode')}">
                    <a class="grp-btn" data-ace-action="fullscreen" id="fullscreen_[instanceId]">
                        <i class="ico-fullscreen">&nbsp;</i>
                    </a>
                </li>
            </ul>
            <ul class="button-group">
                <li title="${L_('Toggle LineWrapping')}"><a class="grp-btn" data-ace-action="line-wrapping"><i class="ico-line-wrapping">&nbsp;</i></a></li>
                <li title="${L_('Toggle day/night mode')}"><a class="grp-btn" data-ace-action="toggle-day-night"><i class="ico-blackwhite">&nbsp;</i></a></li>
            </ul>
            <ul class="button-group">
                <li title="${L_('Increase Font Size')}"><a class="grp-btn" data-ace-action="fontsize-plus"><i class="ico-plus">&nbsp;</i></a></li>
                <li><a class="grp-btn readonly"><span data-ace-action="show-fontsize"></span>px</a></li>
                <li title="${L_('Decrease Font Size')}"><a class="grp-btn" data-ace-action="fontsize-minus"><i class="ico-minus">&nbsp;</i></a></li>
            </ul>
            <ul class="button-group">
                <li title="${L_('Search')}"><a class="grp-btn" data-ace-action="search"><i class="ico-search">&nbsp;</i></a></li>
            </ul>
            <div style="clear:both;"></div>
        </div>
    `;

    var wrapperFootTpl = `
        <div class="ace-footer">
            <section class="AceBar bottomBar">
                <div class="pos-right bottomBarCheckbox">
                    [AjaxSaveBtn]
                    <label title="${L_('Show/Hide Toolbar')}"><input type="checkbox" data-ace="show-toolbar">Toolbar</label>
                </div>
                <br style="clear:both;">
            </section>
        </div>
    `;

    // ── Helpers ───────────────────────────────────────────────────────────

    function updateCEditorCfg(property, value) {
        var cfg = JSON.parse(localStorage.getItem('AceCfg')) || {};
        cfg[property] = value;
        localStorage.setItem('AceCfg', JSON.stringify(cfg));
    }

    function toggleTheme(day, night, $btn, editor) {
        var cfg     = JSON.parse(localStorage.getItem('AceCfg')) || {};
        var current = cfg.theme || day;
        var next    = (current === day) ? night : day;

        editor.setOption('theme', next);
        updateCEditorCfg('theme', next);

        if (next === night) {
            $('.AceBar').addClass('darkMode');
            $btn.addClass('active');
        } else {
            $('.AceBar').removeClass('darkMode');
            $btn.removeClass('active');
        }
    }

    function updateFontSize(editor, action) {
        var cfg      = JSON.parse(localStorage.getItem('AceCfg')) || {};
        var fontSize = cfg.fontSize || (typeof CmFontSize !== 'undefined' ? CmFontSize : 15);

        if (action === 'fontsize-plus'  && fontSize < 24) fontSize++;
        if (action === 'fontsize-minus' && fontSize > 10) fontSize--;

        editor.getWrapperElement().style.fontSize = fontSize + 'px';
        editor.refresh();
        updateCEditorCfg('fontSize', fontSize);
        $('[data-ace-action="show-fontsize"]').text(fontSize);
    }

    function toggleLineWrapping(editor, e) {
        e && e.preventDefault();
        var wrap = !editor.getOption('lineWrapping');
        editor.setOption('lineWrapping', wrap);
        updateCEditorCfg('lineWrapping', wrap);
        $('a[data-ace-action="line-wrapping"]').toggleClass('active', wrap);
    }

    function toggleSearch(editor) {
        if (typeof CETSearch !== 'undefined') {
            CETSearch.toggle(editor);
        } else {
            editor.focus();
        }
    }

    function showFullscreenHint(msg) {
        var hint = $('<div class="fullscreen-hint">' + (msg || L_('Press [F11] to exit fullscreen')) + '</div>');
        $('body').append(hint);
        hint.delay(2000).fadeOut('slow', function () { $(this).remove(); });
    }

    function toggleFullscreen(editor, settings, instanceId, applySize) {
        var container     = $('#' + instanceId);
        var placeholderId = instanceId + '--fs-ph';

        if (container.hasClass('fullscreen')) {
            // ── Exit fullscreen ───────────────────────────────────────────
            // Detach from body and restore to original DOM position via placeholder.
            container.removeClass('fullscreen');
            var $ph = $('#' + placeholderId);
            if ($ph.length) $ph.replaceWith(container.detach());
            if (typeof applySize === 'function') applySize();
            $('i.ico-fullscreen').removeClass('exit');
        } else {
            // ── Enter fullscreen ──────────────────────────────────────────
            // 1. Drop a lightweight placeholder at the original position.
            $('<div>').attr('id', placeholderId).insertAfter(container);
            // 2. Move container directly under <body> — escapes any CSS containment
            //    (transform, will-change, overflow:hidden) that the admin theme applies.
            $('body').append(container.detach());
            container.addClass('fullscreen');
            // 3. Fit CM to available viewport height after layout settles.
            setTimeout(function () {
                var totalH = window.innerHeight;
                var headH  = container.find('.aceWrapperHead').outerHeight(true) || 0;
                var footH  = container.find('.ace-footer').outerHeight(true) || 0;
                editor.setSize('100%', Math.max(200, totalH - headH - footH - 12));
                editor.refresh();
            }, 10);
            $('i.ico-fullscreen').addClass('exit');
            if (settings.showFullscreenHint) showFullscreenHint();
        }
        editor.refresh();
        editor.focus();
    }

    function updateToolbarVisibility(editor, settings, isVisible, instanceId, toolbarHtml) {
        var bar = $('#' + instanceId + ' .aceWrapperHead');
        if (isVisible) {
            if (!bar.find('.toolbar').length) {
                bar.append(toolbarHtml);
                updateFontSize(editor, 'initial');
            }
        } else {
            bar.find('.toolbar').remove();
        }
        bar.toggleClass('active', isVisible);
        $('#' + instanceId + ' [data-ace="show-toolbar"]').prop('checked', isVisible);
        localStorage.setItem('toolbarVisible', isVisible);
    }

    function bindEventHandlers(editor, settings, instanceId, toolbarHtml, applySize) {

        // F11 key
        $(document).off('keydown.cet').on('keydown.cet', function (e) {
            if (e.key === 'F11') {
                e.preventDefault();
                toggleFullscreen(editor, settings, instanceId, applySize);
            }
        });

        // Fullscreen button
        $(document).off('click.cet-fs', '.aceWrapperHead a[data-ace-action="fullscreen"]')
            .on('click.cet-fs', '.aceWrapperHead a[data-ace-action="fullscreen"]', function (e) {
                e.preventDefault();
                var id = $(this).closest('.ce-container').attr('id');
                toggleFullscreen(editor, settings, id, applySize);
            });

        // Search
        $('#' + instanceId + ' .aceWrapperHead').on('click', 'a[data-ace-action="search"]', function () {
            toggleSearch(editor);
        });

        // Day/night
        $('#' + instanceId + ' .aceWrapperHead').on('click', 'a[data-ace-action="toggle-day-night"]', function (e) {
            e.preventDefault();
            toggleTheme('wbce-day', 'wbce-night', $(this), editor);
        });

        // Font size
        $('#' + instanceId + ' .aceWrapperHead').on('click',
            'a[data-ace-action="fontsize-plus"], a[data-ace-action="fontsize-minus"]',
            function (e) {
                e.preventDefault();
                updateFontSize(editor, $(this).data('ace-action'));
            }
        );

        // Line wrap
        $('#' + instanceId + ' .aceWrapperHead').off('click.lw', 'a[data-ace-action="line-wrapping"]')
            .on('click.lw', 'a[data-ace-action="line-wrapping"]', function (e) {
                toggleLineWrapping(editor, e);
            });

        // Toolbar show/hide checkbox
        $(document).on('change', '#' + instanceId + ' input[data-ace="show-toolbar"]', function () {
            updateToolbarVisibility(editor, settings, this.checked, instanceId, toolbarHtml);
            bindEventHandlers(editor, settings, instanceId, toolbarHtml, _applySize);
        });

        // Initial button states
        var cfg = JSON.parse(localStorage.getItem('AceCfg')) || {};
        var theme = cfg.theme || (typeof CmTheme !== 'undefined' ? CmTheme : 'wbce-day');
        $('#' + instanceId + " a[data-ace-action='toggle-day-night']").toggleClass('active', theme === 'wbce-day');
        $('#' + instanceId + " a[data-ace-action='line-wrapping']").toggleClass('active', !!cfg.lineWrapping);
    }

    // ── Plugin definition ─────────────────────────────────────────────────
    $.fn.codeEditorToolbar = function (options) {

        var defaults = {
            initialTheme:           'wbce-day',
            initialFontSize:        15,
            initialHeight:          '500px',
            autoGrow:               false,
            showPrintMargin:        false,
            showFullscreenHint:     false,
            toolbarVisible:         true,
            ajaxSaveCheckbox:       false,
            ajaxUrl:                '',
            ajaxData:               {},
            onSave:                 null,
            single:                 true,
            instanceId:             'ce-instance-0',
            errorLine:              0
        };

        var settings = $.extend({}, defaults, options);

        return this.each(function () {
            var textarea   = $(this);
            // data-cm-mode: exact MIME string set by CodeEditor PHP class
            var cmModeRaw  = textarea.attr('data-cm-mode') || null;
            var mode       = textarea.data('editor') || 'txt';
            var instanceId = settings.instanceId || ('ce-' + mode + '-' + Date.now());
            settings.instanceId = instanceId;

            // Read persisted config (backward-compat key 'AceCfg')
            var cfg = JSON.parse(localStorage.getItem('AceCfg')) || {};

            var initialTheme    = cfg.theme        || (typeof CmTheme    !== 'undefined' ? CmTheme    : settings.initialTheme);
            var initialFontSize = cfg.fontSize      || (typeof CmFontSize !== 'undefined' ? CmFontSize : settings.initialFontSize);
            var initialWrap     = cfg.lineWrapping  || false;
            var initialHeight   = settings.initialHeight;

            // ── AJAX save state (declared here so extraKeys closures capture them) ──
            var doAjaxSave = null;
            var lsKey = 'ajaxSave_' + instanceId;
            var initialAjaxSave = cfg[lsKey] === true;
            var isAjaxSaveEnabled = function() {
                var $cb = $('#' + instanceId + ' [data-ace="ajax-save"]');
                return $cb.length && $cb.is(':checked');
            };

            // ── Measure available width BEFORE any DOM changes ──────────────
            // Must happen before wrap() and before CM init — both can expand
            // the container and corrupt any measurement taken afterwards.
            // The CONTENT width of the nearest visible ancestor counts: its
            // padding and border are not available to the editor (measuring the
            // outer width made the editor stick out of cards with padding, and
            // inside a hidden tab the first visible ancestor is a wider one).
            function _availWidth(el) {
                while (el && el !== document.body) {
                    var r = el.getBoundingClientRect();
                    if (r.width > 20) {
                        var cs = window.getComputedStyle(el);
                        var w = r.width
                            - (parseFloat(cs.paddingLeft) || 0) - (parseFloat(cs.paddingRight) || 0)
                            - (parseFloat(cs.borderLeftWidth) || 0) - (parseFloat(cs.borderRightWidth) || 0);
                        if (w > 20) return Math.floor(w);
                    }
                    el = el.parentElement;
                }
                return 0;
            }
            var _measuredWidth = _availWidth(textarea[0].parentElement) || Math.floor(window.innerWidth * 0.85);

            // ── DOM: wrap textarea in container ───────────────────────────
            textarea.wrap('<div class="ce-container" id="' + instanceId + '"></div>');
            var container = $('#' + instanceId);

            // Toolbar header placeholder
            container.prepend('<section class="AceBar aceWrapperHead"></section>');

            // Resolve toolbar template (replace instanceId placeholder)
            var toolbarHtml = wrapperToolbarTpl.replace(/\[instanceId\]/g, instanceId);

            // ── Init CodeMirror ───────────────────────────────────────────
            var editor = CodeMirror.fromTextArea(textarea[0], {
                mode:            cmModeRaw || getCMMode(mode),
                theme:           initialTheme,
                lineNumbers:     true,
                lineWrapping:    initialWrap,
                foldGutter:      true,
                gutters:         ['CodeMirror-linenumbers', 'CodeMirror-foldgutter'],
                matchBrackets:   true,
                styleActiveLine: true,
                extraKeys: {
                    'Ctrl-S': function (cm) {
                        if (isAjaxSaveEnabled() && doAjaxSave) {
                            doAjaxSave();
                        }
                        // When AjaxSave checkbox is unchecked: Ctrl-S does nothing.
                    },
                    'Cmd-S': function (cm) {
                        if (isAjaxSaveEnabled() && doAjaxSave) {
                            doAjaxSave();
                        }
                    },
                    'Ctrl-F': function (cm) {
                        if (typeof CETSearch !== 'undefined') CETSearch.open(cm);
                    },
                    'Cmd-F': function (cm) {
                        if (typeof CETSearch !== 'undefined') CETSearch.open(cm);
                    }
                }
            });

            // ── Width constraint ──────────────────────────────────────────────
            // CM with lineWrapping=false can expand the page because
            // percentage widths don't help if a parent container has width:auto.
            // Solution: measure the nearest fixed-width ancestor in pixels,
            // set CM to that value, and update on window resize.
            function _applySize(w) {
                w = w || _measuredWidth;
                if (settings.autoGrow) {
                    editor.setSize(w, 'auto');
                } else {
                    editor.setSize(w, initialHeight);
                }
                editor.refresh();
            }

            if (settings.autoGrow) {
                editor.getWrapperElement().style.minHeight = '80px';
                editor.on('change', function() { _applySize(); });
            }
            _applySize();
            // Re-apply on window resize (e.g. sidebar toggle, responsive)
            $(window).on('resize.cet-' + instanceId, function() {
                if (container.hasClass('fullscreen')) {
                    // Fullscreen: re-fit CM to new viewport size.
                    var totalH = window.innerHeight;
                    var headH  = container.find('.aceWrapperHead').outerHeight(true) || 0;
                    var footH  = container.find('.ace-footer').outerHeight(true) || 0;
                    editor.setSize('100%', Math.max(200, totalH - headH - footH - 12));
                    editor.refresh();
                } else {
                    // Normal mode: re-measure the nearest visible ancestor.
                    _applySize(_availWidth(container[0].parentElement) || _measuredWidth);
                }
            });

            // The window is not the only thing that changes the room: a hidden tab
            // that becomes visible, a sidebar that opens. Watch the parent itself.
            var _roObserver = null;
            if (window.ResizeObserver && container[0].parentElement) {
                var _roLast = 0;
                _roObserver = new ResizeObserver(function() {
                    if (container.hasClass('fullscreen')) return;
                    var w = _availWidth(container[0].parentElement);
                    if (w && w !== _roLast) {
                        _roLast = w;
                        _applySize(w);
                    }
                });
                _roObserver.observe(container[0].parentElement);
            }

            editor.getWrapperElement().style.fontSize = initialFontSize + 'px';
            editor.refresh();

            // Jump to the line CodeVet flagged on the page that just re-rendered
            // this editor after a blocked save (see error_line/errorLine option).
            if (settings.errorLine) {
                jumpToErrorLine(editor, settings.errorLine, instanceId);
            }

            // Apply dark mode class if needed
            if (initialTheme === 'wbce-night') {
                $('.AceBar').addClass('darkMode');
            }

            // ── Footer ────────────────────────────────────────────────────
            var footHtml = wrapperFootTpl;
            if (settings.ajaxSaveCheckbox && settings.single) {
                var checkedAttr = initialAjaxSave ? ' checked' : '';
                var ajaxBtn = '<label title="' + L_('Enable/Disable Ajax Save') +
                    '"><input type="checkbox" data-ace="ajax-save"' + checkedAttr + '>AjaxSave</label>';
                footHtml = footHtml.replace('[AjaxSaveBtn]', ajaxBtn);
            } else {
                footHtml = footHtml.replace('[AjaxSaveBtn]', '');
            }
            // Wire AJAX save when URL is provided.
            // doAjaxSave is assigned here; extraKeys closures above capture it by reference.
            if (settings.ajaxUrl) {
                doAjaxSave = function() {
                    editor.save();
                    // Send the WHOLE form, not just the editor's own content --
                    // AjaxSave used to post only { idKey, code_area_text }, so
                    // any other field the admin had changed on the same page
                    // (name, description, target pages/modules, active, ...)
                    // was silently discarded whenever AjaxSave intercepted the
                    // submit instead of a real full-page save. serializeArray()
                    // preserves repeated keys (checkbox/array fields like
                    // "pages_parent[]"), which a plain object merge would not.
                    var postData = textarea.closest('form').serializeArray();
                    $.each(settings.ajaxData || {}, function(k, v) {
                        postData.push({ name: k, value: v });
                    });
                    postData.push({ name: 'code_area_text', value: textarea.val() });
                    $.post(settings.ajaxUrl, postData)
                        .done(function(r, status, xhr) {
                            fireToast(xhr);
                            if (typeof settings.onSave === 'string' && window[settings.onSave]) window[settings.onSave](r);
                            else if (typeof settings.onSave === 'function') settings.onSave(r);
                        })
                        .fail(function(xhr) {
                            fireToast(xhr);
                            var line = xhr.responseJSON && xhr.responseJSON.line;
                            if (line) jumpToErrorLine(editor, line, instanceId);
                        });
                };
            }
            $(editor.getWrapperElement()).after(footHtml);

            // Persist AjaxSave checkbox state + toggle "Save & Back"-type buttons.
            // Any button in the same form marked data-hide-on-ajax-save is hidden
            // while AJAX save is active (it would trigger a form submit that is
            // intercepted anyway — showing it would confuse the user).
            if (settings.ajaxSaveCheckbox) {
                var $form = textarea.closest('form');

                var applyAjaxSaveUi = function(checked) {
                    $form.find('[data-hide-on-ajax-save]').toggle(!checked);
                };

                $(document).on('change', '#' + instanceId + ' [data-ace="ajax-save"]', function() {
                    updateCEditorCfg(lsKey, this.checked);
                    applyAjaxSaveUi(this.checked);
                });

                // Apply initial state (based on persisted localStorage value)
                applyAjaxSaveUi(initialAjaxSave);
            }

            // ── Form submit: sync CM → textarea, or intercept for AJAX save ───────
            // When AjaxSave checkbox is checked, prevent default and run AJAX save instead.
            textarea.closest('form').on('submit', function (e) {
                editor.save(); // always sync CM → textarea first
                if (settings.ajaxUrl && isAjaxSaveEnabled() && doAjaxSave) {
                    e.preventDefault();
                    doAjaxSave();
                }
            });

            // ── Toolbar visibility ────────────────────────────────────────
            var toolbarVisible = cfg.toolbarVisible !== undefined
                ? cfg.toolbarVisible
                : (localStorage.getItem('toolbarVisible') === 'true' || settings.toolbarVisible);

            updateToolbarVisibility(editor, settings, toolbarVisible, instanceId, toolbarHtml);
            bindEventHandlers(editor, settings, instanceId, toolbarHtml, _applySize);

            // Show fontsize counter
            updateFontSize(editor, 'initial');

            // Store editor on textarea element for external access
            textarea.data('cm', editor);

            // Cleanup resize listener when editor is removed from DOM
            textarea.on('remove', function() {
                $(window).off('resize.cet-' + instanceId);
                if (_roObserver) _roObserver.disconnect();
            });
        });
    };

    // Backward-compat alias
    $.fn.aceToolbarWrapper = $.fn.codeEditorToolbar;

})(jQuery);
