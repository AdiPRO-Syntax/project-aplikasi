<!DOCTYPE html>
<html>
<head>
    <title>Halaman Data Pelamar</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        /* Responsive Table */
        @media only screen and (max-width: 768px) {
            table.responsive-table thead {
                display: none;
            }
            table.responsive-table tbody, 
            table.responsive-table tr, 
            table.responsive-table td {
                display: block;
                width: 100%;
            }
            table.responsive-table tr {
                margin-bottom: 1rem;
                border-bottom: 1px solid #ccc;
                padding-bottom: 1rem;
            }
            table.responsive-table td {
                text-align: left;
                padding-left: 50%;
                position: relative;
            }
            table.responsive-table td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                width: 45%;
                white-space: nowrap;
                font-weight: bold;
            }
        }
    </style>
    <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
</head>
<body class="hold-transition sidebar-mini">
<div class="container mt-4">
    <h2>Data Pelamar</h2>
    <a href="<?= site_url('pelamar/tambah') ?>" class="btn btn-success mb-3">Tambah Pelamar</a>
    <a href="<?= site_url('dashboard') ?>" class="btn btn-secondary mb-3">← Kembali ke Dashboard</a>
    <table class="table table-bordered responsive-table">
        <thead class="thead-dark">
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>Posisi</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Alamat</th>
                <th>Waktu Daftar</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($pelamar as $p): ?>
            <tr>
                <td data-label="No"><?= $no++ ?></td>
                <td data-label="Nama Lengkap"><?= $p->nama_depan . ' ' . $p->nama_belakang ?></td>
                <td data-label="Posisi"><?= $p->posisi ?></td>
                <td data-label="Email"><?= $p->email ?></td>
                <td data-label="Telepon"><?= $p->telepon ?></td>
                <td data-label="Alamat"><?= $p->alamat ?></td>
                <td data-label="Waktu Daftar"><?= date('d-m-Y H:i', strtotime($p->created_at)) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
