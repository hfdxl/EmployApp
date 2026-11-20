<script>
    async function openDetailKaryawan(id) {
        const res = await api('{{ url('admin/karyawan/show') }}/' + id);
        if (!res.success) { notify(res.message, 'error'); return; }
        const d = res.data;
        const rows = [
            ['NIK', d.nik], ['Nama', d.nama],
            ['Jenis Kelamin', d.jk === 'L' ? 'Laki-laki' : 'Perempuan'],
            ['Tempat Lahir', d.tempat_lahir],
            ['Tanggal Lahir', d.tanggal_lahir],
            ['Alamat', d.alamat], ['No. HP', d.no_hp], ['Email', d.email],
        ];
        const foto = d.foto_url
            ? '<img src="' + d.foto_url + '" alt="Foto ' + esc(d.nama) + '">'
            : '<p class="muted">Belum ada foto.</p>';
        document.querySelector('#detail-karyawan').innerHTML =
            '<div class="detail-top"><div class="detail-photo">' + foto + '</div>' +
            '<div class="detail-rows">' +
            rows.map(function (r) {
                return '<div class="detail-row"><span>' + esc(r[0]) + '</span><strong>' + esc(r[1] || '-') + '</strong></div>';
            }).join('') +
            '</div></div>' +
            '<form id="form-foto-karyawan" class="photo-form">' +
            '<input class="input" type="file" name="foto" accept="image/*" required>' +
            '<button class="btn btn-primary" type="submit">Simpan Foto</button>' +
            '</form>';

        const form = document.querySelector('#form-foto-karyawan');
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const result = await api('{{ url('admin/karyawan/foto') }}/' + id, {
                method: 'POST', body: new FormData(form)
            });
            notify(result.message || 'Gagal menyimpan foto.', result.success ? 'success' : 'error');
            if (result.success) openDetailKaryawan(id);
        });
        openModal('modal-detail-karyawan');
    }
</script>
