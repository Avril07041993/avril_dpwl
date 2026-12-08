<?php
class Penyewa_C019 extends Controller
{
    public function index()
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser'))[0];
        $cekdata = $this->load->model('m_master/Penyewa_M019');
        $dt['dtpenyewa'] = $cekdata->datapenyewa();
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/penyewaview019', $dt);
        $this->load->view('layout/footer');
    }

    private function uploadFoto($field, $prefix, $user_plg)
    {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        $ekstensi = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
        if (!in_array($ekstensi, ['jpg', 'png', 'jpeg'])) {
            return false;
        }
        $nama = $prefix . $user_plg . '.' . $ekstensi;
        move_uploaded_file($_FILES[$field]['tmp_name'], dirname(__DIR__, 2) . '/img/' . $nama);
        return $nama;
    }

    public function create_penyewa()
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser'))[0];
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/create_penyewaview019');
        $this->load->view('layout/footer');
    }

    public function simpan()
    {
        $penyewa = $this->load->model('m_master/Penyewa_M019');
        $user_plg = $this->load->post('user_plg019');

        if ($penyewa->cekuser($user_plg)) {
            echo "<script>
                alert('Username sudah terdaftar!');
                window.history.back();
            </script>";
            exit;
        }

        $ft_ktp = $this->uploadFoto('ft_ktp', 'KTP_', $user_plg);
        $ft_sim_a = $this->uploadFoto('ft_sim_a', 'SIM_', $user_plg);

        if ($ft_ktp === false || $ft_sim_a === false) {
            echo "<script>
                alert('Gagal simpan gambar, format harus jpg, png, atau jpeg..!');
                window.history.back();
            </script>";
            exit;
        }

        $data = [
            'user_plg019'   => $user_plg,
            'Sandi019'      => password_hash($this->load->post('Sandi019'), PASSWORD_DEFAULT),
            'Nik019'        => $this->load->post('Nik019'),
            'nm_lngkp019'   => $this->load->post('nm_lngkp019'),
            'no_hp019'      => $this->load->post('no_hp019'),
            'almt_lngkp019' => $this->load->post('almt_lngkp019'),
            'ft_ktp'        => $ft_ktp ?? '',
            'ft_sim_a'      => $ft_sim_a ?? ''
        ];

        $simpan = $penyewa->simpan($data);

        if ($simpan) {
            echo "<script>
                alert('Data penyewa berhasil disimpan!');
                window.location.href = '" . base_url('Penyewa_C019/index') . "';
            </script>";
        } else {
            echo "<script>
                alert('Data penyewa gagal disimpan!');
                window.history.back();
            </script>";
        }
    }

    public function edit($user_plg019)
    {
        $info['nm_user'] = explode('@', $this->session->userdata('emailuser'))[0];
        $penyewa = $this->load->model('m_master/Penyewa_M019');
        $dt['penyewa'] = $penyewa->detailpenyewa($user_plg019);
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar', $info);
        $this->load->view('v_master/update_penyewaview019', $dt);
        $this->load->view('layout/footer');
    }

    public function UpdatePenyewa()
    {
        $penyewa = $this->load->model('m_master/Penyewa_M019');
        $user_plg = $this->load->post('user_plg019');
        $lama = $penyewa->detailpenyewa($user_plg);

        $ft_ktp = $this->uploadFoto('ft_ktp', 'KTP_', $user_plg);
        $ft_sim_a = $this->uploadFoto('ft_sim_a', 'SIM_', $user_plg);

        if ($ft_ktp === false || $ft_sim_a === false) {
            echo "<script>
                alert('Format gambar harus jpg, png, atau jpeg..!');
                window.history.back();
            </script>";
            exit;
        }

        $sandi_baru = $this->load->post('Sandi019');
        $sandi_final = !empty($sandi_baru) ? password_hash($sandi_baru, PASSWORD_DEFAULT) : $lama['Sandi019'];

        $data = [
            'user_plg019'   => $user_plg,
            'Sandi019'      => $sandi_final,
            'Nik019'        => $this->load->post('Nik019'),
            'nm_lngkp019'   => $this->load->post('nm_lngkp019'),
            'no_hp019'      => $this->load->post('no_hp019'),
            'almt_lngkp019' => $this->load->post('almt_lngkp019'),
            'ft_ktp'        => $ft_ktp ?? $lama['ft_ktp'],
            'ft_sim_a'      => $ft_sim_a ?? $lama['ft_sim_a']
        ];

        $simpan = $penyewa->UbahDtPenyewa($data);

        if ($simpan) {
            echo "<script>
                alert('Data penyewa berhasil diubah!');
                window.location.href = '" . base_url('Penyewa_C019/index') . "';
            </script>";
        } else {
            echo "<script>
                alert('Data penyewa gagal diubah!');
                window.history.back();
            </script>";
        }
    }

    public function hapus($user_plg019)
    {
        $penyewa = $this->load->model('m_master/Penyewa_M019');
        $dt = $penyewa->detailpenyewa($user_plg019);
        $hapus = $penyewa->HapusDtPenyewa($user_plg019);

        if ($hapus) {
            $folder = dirname(__DIR__, 2) . '/img/';
            $gambar = [$dt['ft_ktp'], $dt['ft_sim_a']];
            foreach ($gambar as $file) {
                if (!empty($file) && file_exists($folder . $file)) {
                    unlink($folder . $file);
                }
            }
            echo "<script>
                alert('Data penyewa berhasil dihapus!');
                window.location.href = '" . base_url('Penyewa_C019/index') . "';
            </script>";
        } else {
            echo "<script>
                alert('Data penyewa gagal dihapus!');
                window.history.back();
            </script>";
        }
    }
}