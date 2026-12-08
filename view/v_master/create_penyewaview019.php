<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Entri Data Penyewa</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('Penyewa_C019/index'); ?>">Master Penyewa</a></li>
            <li class="breadcrumb-item active">Entri Penyewa</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <div class="content">
    <div class="container-fluid">
      <div class="card card-primary">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-user-plus"></i> Form Entri Data Penyewa</h3>
        </div>
        <form action="<?= base_url('Penyewa_C019/simpan'); ?>" method="POST" enctype="multipart/form-data">
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Username (User Pelanggan)</label>
                  <input type="text" name="user_plg019" class="form-control" placeholder="Contoh: Budi123" required>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label>Kata Sandi (Password)</label>
                  <input type="password" name="Sandi019" class="form-control" placeholder="Masukkan kata sandi" required>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label>NIK</label>
                  <input type="text" name="Nik019" class="form-control" placeholder="Nomor Induk Kependudukan" required>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Nama Lengkap</label>
                  <input type="text" name="nm_lngkp019" class="form-control" placeholder="Contoh: Budi Santoso" required>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>No. Handphone</label>
                  <input type="text" name="no_hp019" class="form-control" placeholder="Contoh: 081234567890" required>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label>Alamat Lengkap</label>
              <textarea name="almt_lngkp019" class="form-control" rows="3" placeholder="Masukkan alamat lengkap penyewa" required></textarea>
            </div>

            <h6 class="mt-4 mb-3 font-weight-bold"><i class="fas fa-id-card"></i> Dokumen Identitas</h6>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Foto KTP (ft_ktp)</label>
                  <input type="file" name="ft_ktp" class="form-control" accept=".jpg,.jpeg,.png" required>
                  <small class="text-muted">Format JPG, JPEG atau PNG</small>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label>Foto SIM A (ft_sim_a)</label>
                  <input type="file" name="ft_sim_a" class="form-control" accept=".jpg,.jpeg,.png" required>
                  <small class="text-muted">Format JPG, JPEG atau PNG</small>
                </div>
              </div>
            </div>
          </div>

          <div class="card-footer">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
            <a href="<?= base_url('Penyewa_C019/index'); ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->