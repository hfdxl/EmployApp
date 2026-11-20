<div class="modal" id="modal-create-absensi" hidden>
    <div class="modal-box">
        <form id="form-create-absensi">
            <div class="modal-head">
                <h3>Tambah Absensi</h3>
                <button class="icon-btn" type="button" data-modal-close>×</button>
            </div>
            <div class="modal-body grid-form">
                <label class="full">Karyawan
                    <select class="input" name="karyawan_id" data-karyawan-select required><option value="">Pilih karyawan…</option></select>
                </label>
                <label>Jenis
                    <select class="input" name="jenis" data-absensi-jenis required>
                        <option value="">Pilih…</option>
                        <option value="HADIR">Hadir</option>
                        <option value="CUTI">Cuti</option>
                        <option value="IZIN">Izin</option>
                    </select>
                </label>
                <label>Status Awal <input class="input" value="Otomatis" disabled></label>
                <label>Tanggal Mulai <input class="input" type="date" name="tanggal_mulai" required></label>
                <label>Tanggal Selesai <input class="input" type="date" name="tanggal_selesai" required></label>
                <div class="full" data-dokumen-wrap>
                    <label>Alasan <textarea class="input" name="alasan" rows="3"></textarea></label>
                    <label class="spaced">Lampiran PDF (wajib untuk cuti/izin)
                        <input class="input" type="file" name="lampiran" accept=".pdf,application/pdf">
                    </label>
                </div>
            </div>
            <div class="modal-foot">
                <button class="btn btn-ghost" type="button" data-modal-close>Batal</button>
                <button class="btn btn-primary" type="submit">Simpan</button>
            </div>
        </form>
    </div>
</div>
