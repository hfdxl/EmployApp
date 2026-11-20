<script>
    async function openEditKaryawan(id) {
        const res = await api('{{ url('admin/karyawan/show') }}/' + id);
        if (!res.success) { notify(res.message, 'error'); return; }
        const d = res.data;
        const form = document.querySelector('#form-edit-karyawan');
        ['nama', 'nik', 'jk', 'tempat_lahir', 'tanggal_lahir', 'no_hp', 'email', 'alamat'].forEach(function (name) {
            form.elements[name].value = d[name] ?? '';
        });
        editingKaryawanId = id;
        openModal('modal-edit-karyawan');
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelector('#form-edit-karyawan').addEventListener('submit', async function (e) {
            e.preventDefault();
            const form = e.target;
            const res = await api('{{ url('admin/karyawan/update') }}/' + editingKaryawanId, {
                method: 'POST', body: new FormData(form)
            });
            if (res.success) {
                closeModal('modal-edit-karyawan');
                notify(res.message, 'success');
                loadKaryawan();
            } else {
                notify(res.message || 'Gagal menyimpan perubahan.', 'error');
            }
        });
    });
</script>
