<script>
    async function approveAbsensi(id) {
        const res = await api('{{ url('admin/absensi/approve') }}/' + id, {method: 'POST'});
        notify(res.message || 'Gagal menyetujui.', res.success ? 'success' : 'error');
        if (res.success) loadAbsensi();
    }

    async function rejectAbsensi(id) {
        const res = await api('{{ url('admin/absensi/reject') }}/' + id, {method: 'POST'});
        notify(res.message || 'Gagal menolak.', res.success ? 'success' : 'error');
        if (res.success) loadAbsensi();
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelector('#table-absensi').addEventListener('click', function (e) {
            const btn = e.target.closest('button');
            if (! btn) return;
            if (btn.dataset.approve) approveAbsensi(btn.dataset.approve);
            if (btn.dataset.reject) rejectAbsensi(btn.dataset.reject);
        });
    });
</script>
