<?php
class Phieukham
{
    public $maphieu;
    public $thoigian;
    public $ngaykham;
    public $hoten;
    public $email;
    public $sdt;
    public $chuyenkhoa;
    public $tenbacsi;
    public $tendichvu;
    public $mota;
    public $trangthai;
    public $user_id;

    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }
    public function layDSPK(){
        $query = "SELECT * FROM phieukham ORDER BY ngaytao DESC";
        $kq = mysqli_query($this->conn, $query);
        return $kq;
    }
    public function layPKTheoUser($username){
        $query = "SELECT * FROM phieukham WHERE email = ? OR hoten = ? ORDER BY ngaytao DESC";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "ss", $username, $username);
        mysqli_stmt_execute($stmt);
        $kq = mysqli_stmt_get_result($stmt);
        return $kq;
    }
    public function layPKTheoUserId($user_id){
        $query = "SELECT * FROM phieukham WHERE user_id = ? ORDER BY ngaytao DESC";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $kq = mysqli_stmt_get_result($stmt);
        return $kq;
    }
    public function xoaPK($maphieu){
        $query = "DELETE FROM phieukham WHERE maphieu = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $maphieu);
        $kq = mysqli_stmt_execute($stmt);
        return $kq;
    }
    public function themPK($thoigian, $ngaykham, $hoten, $email, $sdt, $chuyenkhoa, $bacsi, $dichvu, $mota, $user_id = null){
        $trangthai = 'cho_xac_nhan';
        $query = "INSERT INTO phieukham(thoigian, ngaykham, hoten, email, sdt, chuyenkhoa, bacsi, dichvu, mota, trangthai, user_id)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "ssssssssssi", $thoigian, $ngaykham, $hoten, $email, $sdt, $chuyenkhoa, $bacsi, $dichvu, $mota, $trangthai, $user_id);
        $kq = mysqli_stmt_execute($stmt);
        return $kq;
    }
    public function kiemTraTrungLich($ngaykham, $bacsi, $thoigian){
        $query = "SELECT COUNT(*) as total FROM phieukham WHERE ngaykham = ? AND bacsi = ? AND thoigian = ? AND trangthai != 'huy'";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "sss", $ngaykham, $bacsi, $thoigian);
        mysqli_stmt_execute($stmt);
        $kq = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($kq);
        return $row['total'] > 0; // Trả về true nếu đã có người đặt
    }
    public function layCacGioDaDat($ngaykham, $bacsi){
        $query = "SELECT thoigian FROM phieukham WHERE ngaykham = ? AND bacsi = ? AND trangthai != 'huy'";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "ss", $ngaykham, $bacsi);
        mysqli_stmt_execute($stmt);
        $kq = mysqli_stmt_get_result($stmt);
        return $kq;
    }
    public function capNhatTrangThai($maphieu, $trangthai){
        $query = "UPDATE phieukham SET trangthai = ? WHERE maphieu = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "si", $trangthai, $maphieu);
        $kq = mysqli_stmt_execute($stmt);
        return $kq;
    }
    public function layPKTheoMa($maphieu){
        $query = "SELECT pk.*, ck.tenchuyenkhoa 
                  FROM phieukham pk 
                  LEFT JOIN chuyenkhoa ck ON pk.chuyenkhoa = ck.machuyenkhoa 
                  WHERE pk.maphieu = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $maphieu);
        mysqli_stmt_execute($stmt);
        $kq = mysqli_stmt_get_result($stmt);
        return $kq;
    }
    public function demPK(){
        $query = "SELECT COUNT(*) as total FROM phieukham";
        $kq = mysqli_query($this->conn, $query);
        return $kq;
    }
    public function demPKTheoTrangThai($trangthai){
        $query = "SELECT COUNT(*) as total FROM phieukham WHERE trangthai = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $trangthai);
        mysqli_stmt_execute($stmt);
        $kq = mysqli_stmt_get_result($stmt);
        return $kq;
    }
    public function thongKeTheoThang(){
        $query = "SELECT MONTH(ngaytao) as thang, COUNT(*) as soluong FROM phieukham WHERE YEAR(ngaytao) = YEAR(CURDATE()) GROUP BY MONTH(ngaytao) ORDER BY thang";
        $kq = mysqli_query($this->conn, $query);
        return $kq;
    }
    public function topBacSi(){
        $query = "SELECT bacsi, COUNT(*) as soluong FROM phieukham GROUP BY bacsi ORDER BY soluong DESC LIMIT 5";
        $kq = mysqli_query($this->conn, $query);
        return $kq;
    }
}

?>