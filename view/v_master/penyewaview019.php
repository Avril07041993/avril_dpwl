<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">DATA PENYEWA</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('Admin_C/index'); ?>">Home</a></li>
            <li class="breadcrumb-item active">Data Penyewa</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
  <!-- /.content-header -->

  <!-- Main content -->
  <div class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
              <a href="<?= base_url('Penyewa_C019/create_penyewa'); ?>" class="btn btn-primary mb-3">
                <i class="fas fa-user-plus"></i> Tambah Data Penyewa
              </a>
              <table class="table table-bordered table-striped">
                <thead>
                  <tr>
                    <th>Username</th>
                    <th>NIK</th>
                    <th>Nama Lengkap</th>
                    <th>No. HP</th>
                    <th>Alamat Lengkap</th>
                    <th>Foto Identitas<br>(KTP &amp; SIM A)</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($dtpenyewa as $row) : ?>
                    <tr>
                      <td><?= htmlspecialchars($row['user_plg019']); ?></td>
                      <td><?= htmlspecialchars($row['Nik019']); ?></td>
                      <td><?= htmlspecialchars($row['nm_lngkp019']); ?></td>
                      <td><?= htmlspecialchars($row['no_hp019']); ?></td>
                      <td><?= htmlspecialchars($row['almt_lngkp019']); ?></td>
                      <td>
                        <strong>KTP:</strong><br>
                        <?php if (!empty($row['ft_ktp'])) : ?>
                          <img src="<?= base_url('img/' . $row['ft_ktp']); ?>" style="width: 60px; height: auto;" alt="KTP"><br>
                        <?php else : ?>
                          -<br>
                        <?php endif; ?>
                        <strong>SIM A:</strong><br>
                        <?php if (!empty($row['ft_sim_a'])) : ?>
                          <img src="<?= base_url('img/' . $row['ft_sim_a']); ?>" style="width: 60px; height: auto;" alt="SIM A">
                        <?php else : ?>
                          -
                        <?php endif; ?>
                      </td>
                      <td>
                        <a href="<?= base_url('Penyewa_C019/edit/' . $row['user_plg019']); ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="<?= base_url('Penyewa_C019/hapus/' . $row['user_plg019']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data penyewa ini?');">Hapus</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->