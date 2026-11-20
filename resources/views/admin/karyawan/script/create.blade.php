<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector('#form-create-karyawan');
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const res = await api('{{ route('admin.karyawan.store') }}', {method: 'POST', body: new FormData(form)});
            if (res.success) {
                form.reset();
                closeModal('modal-create-karyawan');
                notify(res.message, 'success');
                loadKaryawan();
            } else {
                notify(res.message || 'Gagal menyimpan data.', 'error');
            }
        });
    });
</script>
