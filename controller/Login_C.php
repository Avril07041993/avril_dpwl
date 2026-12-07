<?php
class Login_C extends Controller
{
    public function index()
    {
        $isipsn['psn'] = $this->session->set_flashdata('pesan');
        $this->load->view('login', $isipsn);
    }

    // ===== TAMBAHAN: fungsi penyewa (sesuai slide) =====
    public function penyewa()
    {
        $this->session->set_userdata('userplg', 'penyewa');
        $this->load->view('login');
    }

    public function CekLogin()
    {
        // ===== TAMBAHAN: login pelanggan (sesuai slide) =====
        if (!empty($this->session->userdata('userplg'))) {
            $email = $this->load->post('email');
            $password = $this->load->post('pass');
            $cekdata = $this->load->model('LoginPlg_M');
            $datauser = $cekdata->DataPlg($email);

            if ($datauser && password_verify($password, $datauser['sandi'])) {
                $this->session->set_userdata('EmailPlg', $email);
                $this->session->set_userdata('NmPlg', $datauser['nm_lngkp']);
                $this->session->set_flashdata('pesan', 'Login berhasil...');
                redirect('Shopping/index');
            } else {
                $this->session->set_flashdata('pesan', 'Gagal: Silahkan cek user, password Anda...');
                redirect('Login_C/penyewa');
            }
            exit();
        }

        // ===== KODE LAMA KAMU (tidak diubah) =====
        $email = $this->load->post('email');
        $password = $this->load->post('pass');
        $cekdata = $this->load->model('Login_M');
        $datauser = $cekdata->ambildata($email);
        if ($datauser && password_verify($password, $datauser['password'])) {
            $this->session->set_userdata('emailuser', $email);
            $this->session->set_flashdata('pesan', 'Login berhasil sebagai ' . $this->session->userdata('emailuser'));
            redirect('Admin_C/index');
        } else {
            $this->session->set_flashdata('pesan', 'Gagal: Silahkan cek email, password, atau status akun Anda...');
            redirect('login_C/index');
        }
    }

    public function keluar()
    {
        // ===== TAMBAHAN: cek apakah yang logout pelanggan =====
        $isPelanggan = !empty($this->session->userdata('userplg'));

        // ===== KODE LAMA KAMU (tidak diubah) =====
        $this->session->unset_userdata('emailuser');

        // ===== TAMBAHAN: hapus session pelanggan =====
        $this->session->unset_userdata('userplg');
        $this->session->unset_userdata('EmailPlg');
        $this->session->unset_userdata('NmPlg');

        // ===== KODE LAMA KAMU (tidak diubah) =====
        $this->session->set_flashdata('pesan', 'Berhasil Logout');

        // ===== TAMBAHAN: pelanggan kembali ke Shopping, Admin tetap ke login =====
        if ($isPelanggan) {
            redirect('Shopping/index');
        } else {
            redirect('login_C/index');
        }
        exit;
    }
}