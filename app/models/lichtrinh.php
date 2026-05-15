<?php
class Lichtrinh
{
    public $id;
    public $mabacsi;
    public $tenbacsi;
    public $casang;
    public $diadiem;
    public $cachieu;
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }
    public function layDSLT(){
        $query = "SELECT * FROM lichtrinh";
        $kq = mysqli_query($this->conn, $query);
        return $kq;
    }
    public function layLTTheoId($id){
        $query = "SELECT * FROM lichtrinh WHERE id = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $kq = mysqli_stmt_get_result($stmt);
        return $kq;
    }
    public function themLT($mabacsi, $tenbacsi, $casang, $diadiem, $cachieu){
        $query = "INSERT INTO lichtrinh (mabacsi, tenbacsi, casang, diadiem, cachieu) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "sssss", $mabacsi, $tenbacsi, $casang, $diadiem, $cachieu);
        $kq = mysqli_stmt_execute($stmt);
        return $kq;
    }
    public function suaLT($id, $mabacsi, $tenbacsi, $casang, $diadiem, $cachieu){
        $query = "UPDATE lichtrinh SET mabacsi = ?, tenbacsi = ?, casang = ?, diadiem = ?, cachieu = ? WHERE id = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "sssssi", $mabacsi, $tenbacsi, $casang, $diadiem, $cachieu, $id);
        $kq = mysqli_stmt_execute($stmt);
        return $kq;
    }
    public function xoaLT($id){
        $query = "DELETE FROM lichtrinh WHERE id = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        $kq = mysqli_stmt_execute($stmt);
        return $kq;
    }
}

?>