<div class="modal" id="modal-edit-absensi" hidden>
    <div class="modal-box">
        <form id="form-edit-absensi">
            <div class="modal-head">
                <h3>Ubah Absensi</h3>
                <button class="icon-btn" type="button" data-modal-close>×</button>
            </div>
            <div class="modal-body grid-form">
                <label class="full">Karyawan
                    <select class="input" name="karyawan_id" data-karyawan-select required><option value="">Pilih karyawan…</option></select>
                </label>
                <label>Jenis
                    <select class="input" name="jenis" data-absensi-jenis required>
                        <option value="HADIR">Hadir</option>
                        <option value="CUTI">Cuti</option>
                        <option value="IZIN">Izin</option>
                    </select>
                </label>
                <label>Tanggal Mulai <input class="input" type="date" name="tanggal_mulai" required></label>
                <label>Tanggal Selesai <input class="input" type="date" name="tanggal_selesai" required></label>
                <div class="full" data-dokumen-wrap>
                    <label>Alasan <textarea class="input" name="alasan" rows="3"></textarea></label>
                    <label class="spaced">Ganti Lampiran PDF (opsional saat mengubah)
                        <input class="input" type="file" name="lampiran" accept=".pdf,application/pdf">
                    </label>
                </div>
            </div>
            <div class="modal-foot">
                <button class="btn btn-ghost" type="button" data-modal-close>Batal</button>
                <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
