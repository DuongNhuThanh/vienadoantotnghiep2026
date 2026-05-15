<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/phieukham.php';

class PhieukhamController
{
    public $db;
    public $phieukham;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->ketnoi();
        $this->phieukham = new Phieukham($this->db);
    }
    public function DSPK(){
        $kq = $this->phieukham->layDSPK();
        require __DIR__ . '/../../../views/admin/phieukham/index.php';
    }

    public function themPK($thoigian, $ngaykham, $hoten, $email, $sdt, $chuyenkhoa, $bacsi, $dichvu, $mota, $user_id = null){
        $kq = $this->phieukham->themPK($thoigian, $ngaykham, $hoten, $email, $sdt, $chuyenkhoa, $bacsi, $dichvu, $mota, $user_id);
        echo "<script>
        alert('Cảm ơn bạn đã gửi thông tin đặt lịch! Phiếu khám đang chờ xác nhận.');
        window.location.href = '/Vien_A/index.php'; 
        </script>";
    }

    public function xoaPK($maphieu){
        $kq = $this->phieukham->xoaPK($maphieu);
        return $kq;
    }

    public function capNhatTrangThai($maphieu, $trangthai){
        $kq = $this->phieukham->capNhatTrangThai($maphieu, $trangthai);
        return $kq;
    }

    public function layPKTheoUser($username){
        $kq = $this->phieukham->layPKTheoUser($username);
        return $kq;
    }

    public function layPKTheoUserId($user_id){
        $kq = $this->phieukham->layPKTheoUserId($user_id);
        return $kq;
    }

    public function demPK(){
        $kq = $this->phieukham->demPK();
        return $kq;
    }

    public function demPKTheoTrangThai($trangthai){
        $kq = $this->phieukham->demPKTheoTrangThai($trangthai);
        return $kq;
    }

    public function thongKeTheoThang(){
        $kq = $this->phieukham->thongKeTheoThang();
        return $kq;
    }

    public function topBacSi(){
        $kq = $this->phieukham->topBacSi();
        return $kq;
    }
}

?>