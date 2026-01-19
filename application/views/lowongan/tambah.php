<div class="content-wrapper">
    <section class="content-header">
        
        <h1>Tambah Lowongan</h1>
    </section>
    <section class="content">
        <form method="post">
            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="judul" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" required></textarea>
            </div>
            <div class="form-group">
                <label>Tanggal Buka</label>
                <input type="date" name="tanggal_buka" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Tanggal Tutup</label>
                <input type="date" name="tanggal_tutup" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="Aktif">Aktif</option>
                    <option value="Tutup">Tutup</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="<?= base_url('Lowongan') ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </section>
</div>
