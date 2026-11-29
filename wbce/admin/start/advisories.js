/**
 * Start page: "do not show again" on a recommended addon update, and
 * "show hidden recommendations again" (admin/start/advisory_dismiss.php).
 */
(function () {
    'use strict';

    const list = document.querySelector('.wbce-advisory-list');
    if (!list) {
        return;
    }

    async function post(fields) {
        const body  = new FormData();
        const token = list.querySelector('input[type="hidden"]');
        if (token) {
            body.append(token.name, token.value);
        }
        Object.entries(fields).forEach(([k, v]) => body.append(k, v));

        const res  = await fetch(list.dataset.url, {
            method: 'POST',
            body: body,
            headers: { 'X-Requested-With': 'fetch' },
        });
        const data = await res.json().catch(() => null);
        if (window.WbceSession && WbceSession.isDenied(data || res)) {
            return false;                       // the global notice is showing
        }
        if (!res.ok || !data || !data.ok) {
            window.alert((data && data.message) || ('HTTP ' + res.status));
            return false;
        }
        return true;
    }

    list.addEventListener('click', async (ev) => {
        const dismiss = ev.target.closest('.wbce-advisory-dismiss');
        if (dismiss) {
            dismiss.disabled = true;
            if (await post({ action: 'dismiss', key: dismiss.dataset.key })) {
                dismiss.closest('.wbce-advisory').remove();
            } else {
                dismiss.disabled = false;
            }
            return;
        }
        const restore = ev.target.closest('.wbce-advisory-restore-btn');
        if (restore) {
            restore.disabled = true;
            if (await post({ action: 'restore' })) {
                window.location.reload();
            } else {
                restore.disabled = false;
            }
        }
    });
})();
