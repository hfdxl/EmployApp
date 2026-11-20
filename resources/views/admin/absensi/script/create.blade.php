<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector('#form-create-absensi');
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const res = await api('{{ route('absensi.store') }}', {method: 'POST', body: new FormData(form)});
            if (res.success) {
                form.reset();
                closeModal('modal-create-absensi');
                notify(res.message, 'success');
                loadAbsensi();
            } else {
                notify(res.message || 'Gagal menyimpan absensi.', 'error');
            }
        });
    });
</script>
