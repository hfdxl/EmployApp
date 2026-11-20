<script>
    let absensiRows = [];
    let editingAbsensiId = null;
    let karyawanOptions = [];

    async function loadKaryawanOptions() {
        const res = await api('{{ route('admin.karyawan.list') }}');
        if (!res.success) return;
        karyawanOptions = res.data;
        document.querySelectorAll('[data-karyawan-select]').forEach(function (select) {
            const current = select.value;
            select.innerHTML = '<option value="">Pilih karyawan…</option>' + karyawanOptions.map(function (k) {
                return '<option value="' + k.id + '">' + esc(k.nama) + ' (ID ' + k.id + ')</option>';
            }).join('');
            select.value = current;
        });
    }

    function renderAbsensi(rows) {
        const body = document.querySelector('#table-absensi tbody');
        document.querySelector('#count-absensi').textContent = rows.length + ' data';
        if (!rows.length) {
            body.innerHTML = '<tr><td colspan="8" class="empty">Belum ada absensi.</td></tr>';
            return;
        }
        body.innerHTML = rows.map(function (r) {
            const badge = '<span class="badge status-' + r.status.toLowerCase() + '">' + esc(r.status) + '</span>';
            const file = r.lampiran_url
                ? '<a href="' + r.lampiran_url + '" target="_blank" rel="noopener">Lihat</a>' : '-';
            return '<tr>' +
                '<td class="actions">' +
                    '<button class="icon-btn" title="Detail" data-detail="' + r.id + '">i</button>' +
                    '<button class="icon-btn" title="Ubah" data-edit="' + r.id + '">✎</button>' +
                    '<button class="icon-btn danger" title="Hapus" data-delete="' + r.id + '">×</button>' +
                    (r.status === 'PENDING'
                        ? '<button class="icon-btn approve" title="Setujui" data-approve="' + r.id + '">✓</button>' +
                          '<button class="icon-btn reject" title="Tolak" data-reject="' + r.id + '">×</button>'
                        : '') +
                '</td>' +
                '<td>' + esc(r.nama_karyawan) + '</td>' +
                '<td>' + esc(r.karyawan_id) + '</td>' +
                '<td>' + esc(r.jenis) + '</td>' +
                '<td>' + esc(r.tanggal_mulai) + ' – ' + esc(r.tanggal_selesai) + '</td>' +
                '<td>' + esc(r.alasan) + '</td>' +
                '<td>' + badge + '</td>' +
                '<td>' + file + '</td>' +
            '</tr>';
        }).join('');
    }

    async function loadAbsensi() {
        const res = await api('{{ route('absensi.list') }}');
        if (res.success) {
            absensiRows = res.data;
            renderAbsensi(absensiRows);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        loadAbsensi();
        loadKaryawanOptions();
        const search = document.querySelector('#search-absensi');
        search.addEventListener('input', function () {
            const q = search.value.toLowerCase();
            renderAbsensi(absensiRows.filter(function (r) {
                return [r.karyawan_id, r.nama_karyawan, r.alasan, r.jenis].join(' ').toLowerCase().includes(q);
            }));
        });
        document.querySelector('#table-absensi').addEventListener('click', function (e) {
            const btn = e.target.closest('button');
            if (!btn) return;
            if (btn.dataset.detail) openDetailAbsensi(btn.dataset.detail);
            if (btn.dataset.edit) openEditAbsensi(btn.dataset.edit);
            if (btn.dataset.delete) deleteAbsensi(btn.dataset.delete);
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-absensi-jenis]').forEach(function (select) {
            const wrap = select.closest('form').querySelector('[data-dokumen-wrap]');
            if (! wrap) return;
            const apply = function () {
                const hadir = select.value === 'HADIR';
                wrap.hidden = hadir;
                const form = select.closest('form');
                const start = form.querySelector('[name="tanggal_mulai"]');
                const end = form.querySelector('[name="tanggal_selesai"]');
                if (! start || ! end) return;
                if (hadir) {
                    const d = new Date();
                    const today = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
                    start.value = today;
                    end.value = today;
                    start.readOnly = true;
                    end.readOnly = true;
                } else {
                    start.readOnly = false;
                    end.readOnly = false;
                }
            };
            select.addEventListener('change', apply);
            apply();
        });
    });
</script>
