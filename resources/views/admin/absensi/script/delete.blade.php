<script>
    async function deleteAbsensi(id) {
        if (!confirm('Yakin hapus absensi ini?')) return;
        const res = await api('{{ url('absensi/destroy') }}/' + id, {method: 'POST'});
        notify(res.message || (res.success ? 'Data dihapus.' : 'Gagal menghapus.'), res.success ? 'success' : 'error');
        if (res.success) loadAbsensi();
    }
</script>
