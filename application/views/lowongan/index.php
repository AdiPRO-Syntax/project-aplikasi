<div class="content-wrapper">
    <section class="content-header">
        <h1>Data Lowongan Kerja</h1>
        <a href="<?= base_url('Lowongan/tambah') ?>" class="btn btn-primary">Tambah Lowongan</a>
    </section>
    <section class="content">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Tanggal Buka</th>
                    <th>Tanggal Tutup</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lowongan as $i => $row): ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td><?= $row->judul ?></td>
                        <td><?= $row->tanggal_buka ?></td>
                        <td><?= $row->tanggal_tutup ?></td>
                        <td><?= $row->status ?></td>
                        <td>
                            <a href="<?= base_url('Lowongan/edit/'.$row->id_lowongan) ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="<?= base_url('Lowongan/hapus/'.$row->id_lowongan) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </section>
</div>
