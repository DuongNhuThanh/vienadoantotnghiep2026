<?php
class Chuyenkhoa
{
    public $machuyenkhoa;
    public $tenchuyenkhoa;
    public $img;
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }
    public function layDSCK(){
        $query = "SELECT * FROM chuyenkhoa ";
        $kq = mysqli_query($this->conn, $query);
        return $kq;
    }
    public function layDSCKHienThi(){
        $query = "SELECT tenchuyenkhoa,anh FROM chuyenkhoa ";
        $kq = mysqli_query($this->conn, $query);
        return $kq;
    }
   
    public function layDSCKTheoMa($machuyenkhoa){
        $query = "SELECT * FROM chuyenkhoa WHERE machuyenkhoa = '$machuyenkhoa'";
        $kq = mysqli_query($this->conn,$query);
        return $kq;
    }
    public function layTenCK($machuyenkhoa){
        $query = "SELECT tenchuyenkhoa FROM chuyenkhoa WHERE machuyenkhoa = '$machuyenkhoa'";
        $kq = mysqli_query($this->conn,$query);
        return $kq;
    }

    public function themCK($machuyenkhoa,$tenchuyenkhoa,$anh){
        $query = "INSERT INTO chuyenkhoa (machuyenkhoa, tenchuyenkhoa, anh) VALUES (?, ?, ?)";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "sss", $machuyenkhoa, $tenchuyenkhoa, $anh);
        $kq = mysqli_stmt_execute($stmt);
        return $kq;
    }

    public function suaCK($machuyenkhoa,$tenchuyenkhoa){
        $query = "UPDATE chuyenkhoa SET tenchuyenkhoa = ? WHERE machuyenkhoa = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "ss", $tenchuyenkhoa, $machuyenkhoa);
        $kq = mysqli_stmt_execute($stmt);
        return $kq;
    }

    public function suaCKCoAnh($machuyenkhoa, $tenchuyenkhoa, $anh){
        $query = "UPDATE chuyenkhoa SET tenchuyenkhoa = ?, anh = ? WHERE machuyenkhoa = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "sss", $tenchuyenkhoa, $anh, $machuyenkhoa);
        $kq = mysqli_stmt_execute($stmt);
        return $kq;
    }

    public function xoaCK($machuyenkhoa){
        $query = "DELETE FROM chuyenkhoa WHERE machuyenkhoa = '$machuyenkhoa'";
        $kq = mysqli_query($this->conn, $query);
        return $kq;
    }
}

?>