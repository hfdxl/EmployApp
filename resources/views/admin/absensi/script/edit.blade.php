<script>
    async function openEditAbsensi(id) {
        const res = await api('{{ url('absensi/show') }}/' + id);
        if (!res.success) { notify(res.message, 'error'); return; }
        const d = res.data;
        await loadKaryawanOptions();
        const form = document.querySelector('#form-edit-absensi');
        ['karyawan_id', 'jenis', 'tanggal_mulai', 'tanggal_selesai', 'alasan'].forEach(function (name) {
            form.elements[name].value = d[name] ?? '';
        });
        const jenisSelect = form.querySelector('[data-absensi-jenis]');
        jenisSelect.dispatchEvent(new Event('change'));
        editingAbsensiId = id;
        openModal('modal-edit-absensi');
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelector('#form-edit-absensi').addEventListener('submit', async function (e) {
            e.preventDefault();
            const form = e.target;
            const res = await api('{{ url('absensi/update') }}/' + editingAbsensiId, {
                method: 'POST', body: new FormData(form)
            });
            if (res.success) {
                closeModal('modal-edit-absensi');
                notify(res.message, 'success');
                loadAbsensi();
            } else {
                notify(res.message || 'Gagal menyimpan perubahan.', 'error');
            }
        });
    });
</script>
