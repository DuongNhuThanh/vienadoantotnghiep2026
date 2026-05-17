<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/lichtrinh.php';

class LichtrinhController
{
    public $db;
    public $lichtrinh;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->ketnoi();
        $this->lichtrinh = new Lichtrinh($this->db);
    }
    public function DSLT(){
        $kq = $this->lichtrinh->layDSLT();
        require __DIR__ . '/../../../views/admin/lichtrinh/index.php';
    }
    public function layLTTheoId($id){
        $kq = $this->lichtrinh->layLTTheoId($id);
        return $kq;
    }
    public function NgayKhamCuaBacSi($mabacsi){
        $kq = $this->lichtrinh->layNgayKhamCuaBacSi($mabacsi);
        return $kq;
    }
    public function layCaLamViec($ngaykham, $bacsi){
        return $this->lichtrinh->layCaLamViec($ngaykham, $bacsi);
    }
    public function layNgayGanNhatCuaBacSi($bacsi){
        return $this->lichtrinh->layNgayGanNhatCuaBacSi($bacsi);
    }
    public function themLT($mabacsi, $tenbacsi, $casang, $diadiem, $cachieu){
        $kq = $this->lichtrinh->themLT($mabacsi, $tenbacsi, $casang, $diadiem, $cachieu);
        return $kq;
    }
    public function suaLT($id, $mabacsi, $tenbacsi, $casang, $diadiem, $cachieu){
        $kq = $this->lichtrinh->suaLT($id, $mabacsi, $tenbacsi, $casang, $diadiem, $cachieu);
        return $kq;
    }
    public function xoaLT($id){
        $kq = $this->lichtrinh->xoaLT($id);
        return $kq;
    }
}

?>