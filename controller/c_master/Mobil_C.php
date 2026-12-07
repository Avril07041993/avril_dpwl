<?php
class Mobil_C extends Controller
{
    public function index()
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser'))[0];
        $cekdata = $this->load->model('m_master/Mobil_M');
        $dt['dtmobil'] = $cekdata->datamobil();
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/mobilview', $dt);
        $this->load->view('layout/footer');
    }

    // TAMBAHAN: upload foto, return nama file / null (tidak ada file) / false (format salah)
    private function uploadFoto($field, $prefix, $no_plat)
    {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        $ekstensi = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
        if (!in_array($ekstensi, ['jpg', 'png', 'jpeg'])) {
            return false;
        }
        $nama = $prefix . $no_plat . '.' . $ekstensi;
        move_uploaded_file($_FILES[$field]['tmp_name'], dirname(__DIR__, 2) . '/img/' . $nama);
        return $nama;
    }

    public function create_mobil()
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser'))[0];
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/create_mobilview');
        $this->load->view('layout/footer');
    }

    public function simpan()
    {
        $mobil = $this->load->model('m_master/Mobil_M');
        if ($mobil->cekplat($this->load->post('no_plat'))) {
            echo "<script>
                alert('Nomor plat sudah terdaftar!');
                window.history.back();
            </script>";
            exit;
        }

        $ft_depan    = 'Depan' . $this->load->post('no_plat');
        $nmgambar = $_FILES['ft_depan']['tmp_name'];
        $ekstensi = explode(".", $_FILES["ft_depan"]["name"]);
        $ekstensi = strtolower(end($ekstensi));
        $ft_depan = $ft_depan . '.' . $ekstensi;
        $target_dir = dirname(__DIR__, 2) . '/img/' . $ft_depan;

        if ($ekstensi != "jpg" && $ekstensi != "png" && $ekstensi != "jpeg") {
            echo "<script>
                alert('Gagal simpan gambar depan, format jpg, png, dan jpeg..!');
                window.history.back();
            </script>";
            exit;
        } else {
            move_uploaded_file($nmgambar, $target_dir);
        }

        // TAMBAHAN: upload foto belakang dan interior
        $ft_blkg = $this->uploadFoto('ft_blkg', 'Belakang', $this->load->post('no_plat'));
        $ft_interior = $this->uploadFoto('ft_interior', 'Interior', $this->load->post('no_plat'));
        if ($ft_blkg === false || $ft_interior === false) {
            echo "<script>
                alert('Gagal simpan gambar belakang/interior, format jpg, png, dan jpeg..!');
                window.history.back();
            </script>";
            exit;
        }
        $ft_blkg = $ft_blkg ?? '';
        $ft_interior = $ft_interior ?? '';

        $data = [
            'no_plat'     => $this->load->post('no_plat'),
            'nm_mobil'    => $this->load->post('nm_mobil'),
            'nkursi'      => $this->load->post('nkursi'),
            'nbagasi'     => $this->load->post('nbagasi'),
            'jns_mobil'   => $this->load->post('jns_mobil'),
            'transmisi'   => $this->load->post('transmisi'),
            'thn_buat'    => $this->load->post('thn_buat'),
            'ft_depan'    => $ft_depan,
            'ft_blkg'     => $ft_blkg,
            'ft_interior' => $ft_interior,
            'hrg_hari'    => $this->load->post('hrg_hari'),
            'cttn_unit'   => $this->load->post('cttn_unit'),
            'status_unit' => $this->load->post('status_unit')
        ];

        $simpan = $mobil->simpan($data);

        if ($simpan) {
            echo "<script>
                alert('Data mobil berhasil disimpan!');
                window.location.href = '" . base_url('Mobil_C/index') . "';
            </script>";
        } else {
            echo "<script>
                alert('Data mobil gagal disimpan!');
                window.history.back();
            </script>";
        }
    }

    public function edit($no_plat)
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser'))[0];
        $mobil = $this->load->model('m_master/Mobil_M');
        $dt['mobil'] = $mobil->detailmobil($no_plat);
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/update_mobilview', $dt);
        $this->load->view('layout/footer');
    }

    public function UpdateMobil()
    {
        $mobil = $this->load->model('m_master/Mobil_M');

        $ft_depan      = 'Depan' . $this->load->post('no_plat');
        $ft_depan_asli = $this->load->post('ft_depan_asli');

        //upload gambar baru------------------------------------------------
        if (isset($_FILES['ft_depan']) && $_FILES['ft_depan']['error'] !== UPLOAD_ERR_NO_FILE) {
            $nmgambar   = $_FILES['ft_depan']['tmp_name'];
            $ekstensi   = explode(".", $_FILES["ft_depan"]["name"]);
            $ekstensi   = strtolower(end($ekstensi));
            $ft_depan   = $ft_depan . '.' . $ekstensi;
            $target_dir = dirname(__DIR__, 2) . '/img/' . $ft_depan;

            if ($ekstensi != "jpg" && $ekstensi != "png" && $ekstensi != "jpeg") {
                echo "<script>
                    alert('Gagal simpan gambar depan, format jpg, png, dan jpeg..!');
                    window.history.back();
                </script>";
                exit;
            } else {
                move_uploaded_file($nmgambar, $target_dir);
            }
        } else {
            $ft_depan = $ft_depan_asli;
        }
        //end upload gambar baru--------------------------------------------

        // TAMBAHAN: foto belakang dan interior (pakai yang lama kalau tidak upload baru)
        $lama = $mobil->detailmobil($this->load->post('no_plat'));
        $ft_blkg = $this->uploadFoto('ft_blkg', 'Belakang', $this->load->post('no_plat'));
        $ft_interior = $this->uploadFoto('ft_interior', 'Interior', $this->load->post('no_plat'));
        if ($ft_blkg === false || $ft_interior === false) {
            echo "<script>
                alert('Format gambar harus jpg, png, atau jpeg..!');
                window.history.back();
            </script>";
            exit;
        }
        $ft_blkg = $ft_blkg ?? $lama['ft_blkg'];
        $ft_interior = $ft_interior ?? $lama['ft_interior'];

        $data = [
            'no_plat'     => $this->load->post('no_plat'),
            'nm_mobil'    => $this->load->post('nm_mobil'),
            'nkursi'      => $this->load->post('nkursi'),
            'nbagasi'     => $this->load->post('nbagasi'),
            'jns_mobil'   => $this->load->post('jns_mobil'),
            'transmisi'   => $this->load->post('transmisi'),
            'thn_buat'    => $this->load->post('thn_buat'),
            'ft_depan'    => $ft_depan,
            'ft_blkg'     => $ft_blkg,        // TAMBAHAN
            'ft_interior' => $ft_interior,    // TAMBAHAN
            'hrg_hari'    => $this->load->post('hrg_hari'),
            'cttn_unit'   => $this->load->post('cttn_unit'),
            'status_unit' => $this->load->post('status_unit')
        ];

        $simpan = $mobil->UbahDtMobil($data);

        if ($simpan) {
            echo "<script>
                alert('Data mobil berhasil diubah!');
                window.location.href = '" . base_url('Mobil_C/index') . "';
            </script>";
        } else {
            echo "<script>
                alert('Data mobil gagal diubah!');
                window.history.back();
            </script>";
        }
    }

    public function hapus($no_plat)
    {
        $mobil = $this->load->model('m_master/Mobil_M');
        $dt['Gambar_Mobil'] = $mobil->detailmobil($no_plat);
        $ft_depan    = $dt['Gambar_Mobil']['ft_depan'];
        $ft_blkg     = $dt['Gambar_Mobil']['ft_blkg'];
        $ft_interior = $dt['Gambar_Mobil']['ft_interior'];
        $hapus = $mobil->HapusDtMobil($no_plat);
        if ($hapus) {
            $folder = dirname(__DIR__, 2) . '/img/';
            $gambar = [$ft_depan, $ft_blkg, $ft_interior];
            foreach ($gambar as $file) {
                if (!empty($file) && file_exists($folder . $file)) {
                    unlink($folder . $file);
                }
            }
            echo "<script>alert('Data mobil berhasil dihapus!');
            window.location.href = '" . base_url('Mobil_C/index') . "';
            </script>";
        } else {
            echo "<script>alert('Data mobil gagal dihapus!');window.history.back();</script>";
        }
    }
}