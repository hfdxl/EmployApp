<div class="modal" id="modal-create-karyawan" hidden>
    <div class="modal-box">
        <form id="form-create-karyawan">
            <div class="modal-head">
                <h3>Tambah Karyawan</h3>
                <button class="icon-btn" type="button" data-modal-close>×</button>
            </div>
            <div class="modal-body grid-form">
                <label class="full">Foto (opsional, JPG/PNG, maks 5 MB)
                    <input class="input" type="file" name="foto" accept="image/*">
                </label>
                <label>Nama <input class="input" name="nama" required maxlength="100"></label>
                <label>NIK (16 angka) <input class="input" name="nik" required inputmode="numeric" maxlength="16"></label>
                <label>Jenis Kelamin
                    <select class="input" name="jk" required>
                        <option value="">Pilih…</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </label>
                <label>Tempat Lahir <input class="input" name="tempat_lahir"></label>
                <label>Tanggal Lahir <input class="input" type="date" name="tanggal_lahir"></label>
                <label>No. HP <input class="input" name="no_hp"></label>
                <label>Email <input class="input" type="email" name="email"></label>
                <label class="full">Alamat <textarea class="input" name="alamat" rows="2"></textarea></label>
            </div>
            <div class="modal-foot">
                <button class="btn btn-ghost" type="button" data-modal-close>Batal</button>
                <button class="btn btn-primary" type="submit">Simpan</button>
            </div>
        </form>
    </div>
</div>
