<?php
class Bacsi
{
    public $mabacsi;
    public $tenbacsi;
    public $chucvi;
    public $chuyenkhoa;
    public $imgbacsi;
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }
    public function layDSBS(){
        $query = "SELECT * FROM bacsi";
        $kq = mysqli_query($this->conn, $query);
        return $kq;
    }
    public function layBSTheoMaCK($machuyenkhoa){
        $query = "SELECT tenbacsi FROM bacsi WHERE machuyenkhoa = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $machuyenkhoa);
        mysqli_stmt_execute($stmt);
        $kq = mysqli_stmt_get_result($stmt);
        return $kq;
    }
    public function layBSCK($machuyenkhoa){
        $query = "SELECT * FROM bacsi WHERE machuyenkhoa = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $machuyenkhoa);
        mysqli_stmt_execute($stmt);
        $kq = mysqli_stmt_get_result($stmt);
        return $kq;
    }
    public function layBSTheoMa($mabacsi){
        $query = "SELECT * FROM bacsi WHERE mabacsi = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $mabacsi);
        mysqli_stmt_execute($stmt);
        $kq = mysqli_stmt_get_result($stmt);
        return $kq;
    }
    public function themBS($mabacsi, $tenbacsi, $chucvi, $machuyenkhoa, $avartar){
        $query = "INSERT INTO bacsi (mabacsi, tenbacsi, chucvi, machuyenkhoa, avartar) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "sssss", $mabacsi, $tenbacsi, $chucvi, $machuyenkhoa, $avartar);
        $kq = mysqli_stmt_execute($stmt);
        return $kq;
    }
    public function suaBS($mabacsi, $tenbacsi, $chucvi, $machuyenkhoa){
        $query = "UPDATE bacsi SET tenbacsi = ?, chucvi = ?, machuyenkhoa = ? WHERE mabacsi = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "ssss", $tenbacsi, $chucvi, $machuyenkhoa, $mabacsi);
        $kq = mysqli_stmt_execute($stmt);
        return $kq;
    }
    public function suaBSCoAnh($mabacsi, $tenbacsi, $chucvi, $machuyenkhoa, $avartar){
        $query = "UPDATE bacsi SET tenbacsi = ?, chucvi = ?, machuyenkhoa = ?, avartar = ? WHERE mabacsi = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "sssss", $tenbacsi, $chucvi, $machuyenkhoa, $avartar, $mabacsi);
        $kq = mysqli_stmt_execute($stmt);
        return $kq;
    }
    public function xoaBS($mabacsi){
        $query = "DELETE FROM bacsi WHERE mabacsi = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $mabacsi);
        $kq = mysqli_stmt_execute($stmt);
        return $kq;
    }
    public function demBS(){
        $query = "SELECT COUNT(*) as total FROM bacsi";
        $kq = mysqli_query($this->conn, $query);
        return $kq;
    }
}

?>