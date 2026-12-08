<?php
class Penyewa_M019 extends Model
{
    public function datapenyewa()
    {
        $dtpenyewa = $this->db->prepare("SELECT user_plg019, Sandi019, Nik019, nm_lngkp019, 
            no_hp019, almt_lngkp019, ft_ktp, ft_sim_a FROM penyewa");
        $dtpenyewa->execute();
        return $dtpenyewa->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function cekuser($user_plg019)
    {
        $sql = $this->db->prepare("SELECT user_plg019 FROM penyewa WHERE user_plg019 = ?");
        $sql->bind_param("s", $user_plg019);
        $sql->execute();
        $hasil = $sql->get_result();
        return $hasil->num_rows > 0;
    }

    public function simpan($data)
    {
        $sql = $this->db->prepare("INSERT INTO penyewa (user_plg019, Sandi019, Nik019, nm_lngkp019, 
            no_hp019, almt_lngkp019, ft_ktp, ft_sim_a) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

        $sql->bind_param(
            "ssssssss",
            $data['user_plg019'],
            $data['Sandi019'],
            $data['Nik019'],
            $data['nm_lngkp019'],
            $data['no_hp019'],
            $data['almt_lngkp019'],
            $data['ft_ktp'],
            $data['ft_sim_a']
        );
        return $sql->execute();
    }

    public function detailpenyewa($user_plg019)
    {
        $sql = $this->db->prepare(
            "SELECT user_plg019, Sandi019, Nik019, nm_lngkp019, 
                no_hp019, almt_lngkp019, ft_ktp, ft_sim_a
            FROM penyewa
            WHERE user_plg019 = ?"
        );

        $sql->bind_param("s", $user_plg019);
        $sql->execute();

        return $sql->get_result()->fetch_assoc();
    }

    public function UbahDtPenyewa($data)
    {
        $stmt = $this->db->prepare("UPDATE penyewa SET Sandi019 = ?, Nik019 = ?, 
            nm_lngkp019 = ?, no_hp019 = ?, almt_lngkp019 = ?, ft_ktp = ?, 
            ft_sim_a = ? WHERE user_plg019 = ?");

        $stmt->bind_param(
            "ssssssss",
            $data['Sandi019'],
            $data['Nik019'],
            $data['nm_lngkp019'],
            $data['no_hp019'],
            $data['almt_lngkp019'],
            $data['ft_ktp'],
            $data['ft_sim_a'],
            $data['user_plg019']
        );

        $hasil = $stmt->execute();
        $stmt->close();

        return $hasil;
    }

    public function HapusDtPenyewa($user_plg019)
    {
        $dtpenyewa = $this->db->prepare("DELETE FROM penyewa WHERE user_plg019 = ?");
        $dtpenyewa->bind_param("s", $user_plg019);
        $hasil = $dtpenyewa->execute();
        $dtpenyewa->close();
        return $hasil;
    }
}