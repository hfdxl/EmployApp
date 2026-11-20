<script>
    async function openDetailAbsensi(id) {
        const res = await api('{{ url('absensi/show') }}/' + id);
        if (!res.success) { notify(res.message, 'error'); return; }
        const d = res.data;
        const rows = [
            ['Karyawan', d.nama_karyawan], ['NIK', d.nik], ['Jenis', d.jenis],
            ['Tanggal Mulai', d.tanggal_mulai], ['Tanggal Selesai', d.tanggal_selesai],
            ['Status', d.status], ['Alasan', d.alasan],
        ];
        document.querySelector('#detail-absensi').innerHTML = rows.map(function (r) {
            return '<div class="detail-row"><span>' + esc(r[0]) + '</span><strong>' + esc(r[1] || '-') + '</strong></div>';
        }).join('') + (d.lampiran_url ? '<p><a href="' + d.lampiran_url + '" target="_blank" rel="noopener">Lihat lampiran</a></p>' : '');
        openModal('modal-detail-absensi');
    }
</script>
