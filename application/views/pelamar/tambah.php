<!DOCTYPE html>
<html>
<head>
  <title>Tambah Pelamar</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/plugins/fontawesome-free/css/all.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/plugins/select2/css/select2.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <h1>Tambah Data Pelamar</h1>
        <a href="<?= site_url('dashboard') ?>" class="btn btn-secondary btn-sm mt-2"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
      </div>
    </section>

    <section class="content">
      <div class="container-fluid">
        <div class="card card-primary">
          <div class="card-header"><h3 class="card-title">Form Pelamar</h3></div>
          <form action="<?= site_url('pelamar/tambah') ?>" method="post" enctype="multipart/form-data">
            <div class="card-body row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Nama Depan</label>
                  <input type="text" name="nama_depan" class="form-control" placeholder="Contoh: Adi" required>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Nama Belakang</label>
                        <input type="text" name="nama_belakang" class="form-control" placeholder="Contoh: Mariozz" required>
                    </div>
                <div class="form-group">
                  <label>Email</label>
                  <input type="email" name="email" class="form-control" placeholder="Contoh: adi@email.com" required>
                </div>
                <div class="form-group">
                  <label>No. Telepon</label>
                  <input type="text" name="telepon" class="form-control" placeholder="08123456789" required>
                </div>
                <div class="form-group">
                  <label>Posisi Dilamar</label>
                  <select name="posisi" class="form-control select2" required>
                    <option value="" disabled selected>Pilih Posisi</option>
                    <option>Waitress</option>
                    <option>Admin</option>
                    <option>Staff HRD</option>
                    <option>Manager Operasional</option>
                    <option>Security</option>
                    <option>IT Support</option>
                    <option>Customer Service</option>
                    <option>Digital Marketing</option>
                    <option>Barista</option>
                    <option>Cleaning Service</option>
                  </select>
                </div>
                    <div class="form-group">
                      <label>Alamat Lengkap</label>
                      <textarea name="alamat" class="form-control" rows="3" required></textarea>
                    </div>
                  </div>
                <div class="form-group">
                  <label>Foto</label>
                  <input type="file" name="foto" class="form-control-file">
                </div>
              </div>
            </div>
            <div class="card-footer text-right">
              <button type="submit" class="btn btn-success">Simpan Data</button>
            </div>
          </form>
        </div>
      </div>
    </section>
  </div>

</div>

<!-- JS AdminLTE + Select2 -->
<script src="<?= base_url('assets/adminlte/plugins/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/adminlte/plugins/select2/js/select2.full.min.js') ?>"></script>
<script src="<?= base_url('assets/adminlte/js/adminlte.min.js') ?>"></script>
<script>
  $(function () {
    $('.select2').select2({
      placeholder: "Pilih Posisi",
      allowClear: true
    });
  });
</script>
</body>
</html>
