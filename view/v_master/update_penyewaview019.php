<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Edit Data Penyewa</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('Penyewa_C019/index'); ?>">Master Penyewa</a></li>
            <li class="breadcrumb-item active">Edit Penyewa</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <div class="content">
    <div class="container-fluid">
      <div class="card card-warning">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-user-edit"></i> Form Edit Data Penyewa</h3>
        </div>
        <form action="<?= base_url('Penyewa_C019/UpdatePenyewa'); ?>" method="POST" enctype="multipart/form-data">
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Username (User Pelanggan)</label>
                  <input type="text" name="user_plg019" class="form-control" value="<?= htmlspecialchars($penyewa['user_plg019']); ?>" readonly>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label>Kata Sandi Baru (Kosongkan jika tidak diubah)</label>
                  <input type="password" name="Sandi019" class="form-control" placeholder="Masukkan kata sandi baru">
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-4">
                <div class="form-group">
                  <label>NIK</label>
                  <input type="text" name="Nik019" class="form-control" value="<?= htmlspecialchars($penyewa['Nik019']); ?>" required>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>Nama Lengkap</label>
                  <input type="text" name="nm_lngkp019" class="form-control" value="<?= htmlspecialchars($penyewa['nm_lngkp019']); ?>" required>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <label>No. Handphone</label>
                  <input type="text" name="no_hp019" class="form-control" value="<?= htmlspecialchars($penyewa['no_hp019']); ?>" required>
                </div>
              </div>
            </div>

            <div class="form-group">
              <label>Alamat Lengkap</label>
              <textarea name="almt_lngkp019" class="form-control" rows="3" required><?= htmlspecialchars($penyewa['almt_lngkp019']); ?></textarea>
            </div>

            <h6 class="mt-4 mb-3 font-weight-bold"><i class="fas fa-id-card"></i> Dokumen Identitas</h6>
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label>Foto KTP (ft_ktp)</label><br>
                  <?php if (!empty($penyewa['ft_ktp'])) : ?>
                    <img src="<?= base_url('img/' . $penyewa['ft_ktp']); ?>" style="width: 100px; height: auto;" class="mb-2"><br>
                  <?php endif; ?>
                  <input type="file" name="ft_ktp" class="form-control" accept=".jpg,.jpeg,.png">
                  <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto KTP</small>
                </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label>Foto SIM A (ft_sim_a)</label><br>
                  <?php if (!empty($penyewa['ft_sim_a'])) : ?>
                    <img src="<?= base_url('img/' . $penyewa['ft_sim_a']); ?>" style="width: 100px; height: auto;" class="mb-2"><br>
                  <?php endif; ?>
                  <input type="file" name="ft_sim_a" class="form-control" accept=".jpg,.jpeg,.png">
                  <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto SIM A</small>
                </div>
              </div>
            </div>
          </div>

          <div class="card-footer">
            <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Update</button>
            <a href="<?= base_url('Penyewa_C019/index'); ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->