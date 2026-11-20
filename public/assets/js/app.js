const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

async function api(url, options = {}) {
    const headers = {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'X-Requested-With': 'XMLHttpRequest',
    };
    if (options.body && !(options.body instanceof FormData)) {
        headers['Content-Type'] = 'application/json';
        options.body = JSON.stringify(options.body);
    }
    try {
        const response = await fetch(url, {...options, headers});
        const text = await response.text();
        let data;
        try { data = JSON.parse(text); }
        catch (e) { data = {success: false, message: 'Balasan server tidak dikenali.'}; }
        if (response.status === 422 && data.errors) {
            data.message = Object.values(data.errors)[0][0];
        }
        return data;
    } catch (error) {
        return {success: false, message: 'Gagal terhubung ke server.'};
    }
}

function esc(value) {
    return String(value ?? '').replace(/[&<>"']/g, function (c) {
        return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c];
    });
}

function notify(message, type = 'success') {
    const el = document.querySelector('#toast');
    el.textContent = message;
    el.className = 'toast ' + (type === 'success' ? 'success' : 'error');
    el.hidden = false;
    clearTimeout(notify.timer);
    notify.timer = setTimeout(function () { el.hidden = true; }, 3500);
}

function openModal(id) {
    const el = document.getElementById(id);
    if (el) el.hidden = false;
}

function closeModal(id) {
    const el = document.getElementById(id);
    if (el) el.hidden = true;
}

document.addEventListener('click', function (e) {
    const open = e.target.closest('[data-modal-open]');
    if (open) { openModal(open.dataset.modalOpen); return; }
    const close = e.target.closest('[data-modal-close]');
    if (close) { closeModal(close.closest('.modal').id); return; }
    if (e.target.classList && e.target.classList.contains('modal')) {
        closeModal(e.target.id);
    }
});
