/**
 * WBCE CMS — character counter inside a field (backend forms)
 *
 * Markup (settings.twig, pages_settings.twig):
 *
 *   <div class="cp-counted">
 *       <input id="X" aria-describedby="X_counter">        (or <textarea>)
 *       <div class="cp-counter" id="X_counter" data-for="X"
 *            data-min="30" data-optimum="60" data-remaining="1"></div>
 *   </div>
 *
 * Shows "length / optimum" in the field's corner and a thin bar along its
 * lower edge, filled up to the optimum. The bar is the field's own
 * background (two gradients, inline style), so it is always exactly as
 * wide as the field, inside its border — whatever the theme does to it. States, on number and bar:
 *   is-empty  nothing entered        (grey, the whole bar)
 *   is-short  below the minimum      (yellow)
 *   is-good   minimum … optimum      (green)
 *   is-over   above the optimum      (red)
 * Limits come from wbSeoTool (Twig seoField()), same rule as its page tree.
 *
 * data-remaining="1" (wbSeoTool: bUseRemainingChars) adds "42 left" /
 * "3 too many" as tooltip and for screen readers; the texts come from the
 * form's data-counter-left / data-counter-over ("%d" = the number).
 *
 * Loaded with I::loadPlugin('include/CharCounter') (plugin.json); the CSS
 * is the theme's (cp_chrome.css: .cp-counted, .cp-counter).
 *
 * Sets itself up on every .cp-counter[data-for] of the page;
 * WbceCharCounter.refresh() redraws all (after a script changed a value).
 *
 * @since 1.7.0
 */
(() => {
    'use strict';

    const STATES = ['is-empty', 'is-short', 'is-good', 'is-over'];

    const update = (box) => {
        const field = document.getElementById(box.dataset.for);
        if (!field) return;
        const len     = [...field.value].length;   // characters, not UTF-16 units
        const min     = Number(box.dataset.min) || 0;
        const optimum = Number(box.dataset.optimum) || 0;
        const state   = len === 0 ? 'is-empty'
                      : len > optimum ? 'is-over'
                      : len < min ? 'is-short' : 'is-good';

        box.textContent = `${len} / ${optimum}`;

        const form = box.closest('form');
        if (box.dataset.remaining === '1' && form) {
            const rest = optimum - len;
            const tpl  = rest >= 0 ? form.dataset.counterLeft : form.dataset.counterOver;
            if (tpl) {
                box.title = tpl.replace('%d', Math.abs(rest));
                box.setAttribute('aria-label', `${len} / ${optimum}, ${box.title}`);
            }
        }

        const wrap = box.closest('.cp-counted');
        // empty: the whole bar grey — nothing to measure yet
        const fill = len === 0 || optimum <= 0 ? 100 : Math.min(100, (len / optimum) * 100);
        const tone = `var(--cc-bar-${state.slice(3)})`;   // is-good → --cc-bar-good
        Object.assign(field.style, {
            backgroundImage:    `linear-gradient(${tone}, ${tone}), linear-gradient(var(--cc-bar-track), var(--cc-bar-track))`,
            backgroundSize:     `${fill}% var(--cc-bar-height), 100% var(--cc-bar-height)`,
            backgroundPosition: 'left bottom, left bottom',
            backgroundRepeat:   'no-repeat',
        });
        [box, wrap].forEach((el) => {
            if (!el) return;
            el.classList.remove(...STATES);
            el.classList.add(state);
        });
    };

    const boxes = () => document.querySelectorAll('.cp-counter[data-for]');

    const init = () => {
        boxes().forEach((box) => {
            if (box.dataset.ccReady) return;
            box.dataset.ccReady = '1';
            update(box);
            document.getElementById(box.dataset.for)?.addEventListener('input', () => update(box));
        });
    };

    window.WbceCharCounter = { refresh: () => boxes().forEach(update), init };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
