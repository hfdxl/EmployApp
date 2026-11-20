<script>
    async function deleteKaryawan(id) {
        if (!confirm('Yakin hapus data karyawan ini?')) return;
        const res = await api('{{ url('admin/karyawan/destroy') }}/' + id, {method: 'POST'});
        notify(res.message || (res.success ? 'Data dihapus.' : 'Gagal menghapus.'), res.success ? 'success' : 'error');
        if (res.success) loadKaryawan();
    }
</script>
