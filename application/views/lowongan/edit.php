<div class="content-wrapper">
    <section class="content-header">
        <h1>Edit Lowongan</h1>
    </section>
    <section class="content">
        <form method="post">
            <div class="form-group">
                <label>Judul</label>
                <input type="text" name="judul" class="form-control" value="<?= $lowongan->judul ?>" required>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" required><?= $lowongan->deskripsi ?></textarea>
            </div>
            <div class="form-group">
                <label>Tanggal Buka</label>
                <input type="date" name="tanggal_buka" class="form-control" value="<?= $lowongan->tanggal_buka ?>" required>
            </div>
            <div class="form-group">
                <label>Tanggal Tutup</label>
                <input type="date" name="tanggal_tutup" class="form-control" value="<?= $lowongan->tanggal_tutup ?>" required>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="Aktif" <?= $lowongan->status == 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                    <option value="Tutup" <?= $lowongan->status == 'Tutup' ? 'selected' : '' ?>>Tutup</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Update</button>
            <a href="<?= base_url('Lowongan') ?>" class="btn btn-secondary">Kembali</a>
        </form>
    </section>
</div>
