<script>
    let karyawanRows = [];
    let editingKaryawanId = null;

    function renderKaryawan(rows) {
        const body = document.querySelector('#table-karyawan tbody');
        document.querySelector('#count-karyawan').textContent = rows.length + ' data';
        if (!rows.length) {
            body.innerHTML = '<tr><td colspan="7" class="empty">Belum ada data karyawan.</td></tr>';
            return;
        }
        body.innerHTML = rows.map(function (r) {
            return '<tr>' +
                '<td class="actions">' +
                    '<button class="icon-btn" title="Detail" data-detail="' + r.id + '">i</button>' +
                    '<button class="icon-btn" title="Ubah" data-edit="' + r.id + '">✎</button>' +
                    '<button class="icon-btn danger" title="Hapus" data-delete="' + r.id + '">×</button>' +
                '</td>' +
                '<td>' + esc(r.nama) + '</td>' +
                '<td>' + esc(r.id) + '</td>' +
                '<td>' + esc(r.jk) + '</td>' +
                '<td>' + esc([r.tempat_lahir, r.tanggal_lahir].filter(Boolean).join(', ')) + '</td>' +
                '<td>' + esc(r.no_hp || '-') + '</td>' +
                '<td>' + esc(r.email || '-') + '</td>' +
            '</tr>';
        }).join('');
    }

    async function loadKaryawan() {
        const res = await api('{{ route('admin.karyawan.list') }}');
        if (res.success) {
            karyawanRows = res.data;
            renderKaryawan(karyawanRows);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        loadKaryawan();
        const search = document.querySelector('#search-karyawan');
        search.addEventListener('input', function () {
            const q = search.value.toLowerCase();
            renderKaryawan(karyawanRows.filter(function (r) {
                return [r.id, r.nama, r.email].join(' ').toLowerCase().includes(q);
            }));
        });
        document.querySelector('#table-karyawan').addEventListener('click', function (e) {
            const btn = e.target.closest('button');
            if (!btn) return;
            if (btn.dataset.detail) openDetailKaryawan(btn.dataset.detail);
            if (btn.dataset.edit) openEditKaryawan(btn.dataset.edit);
            if (btn.dataset.delete) deleteKaryawan(btn.dataset.delete);
        });
    });
</script>
