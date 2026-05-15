<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/dichvu.php';

class DichvuController
{
    public $db;
    public $dichvu;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->ketnoi();
        $this->dichvu = new Dichvu($this->db);
    }
    public function DSDV(){
        $kq = $this->dichvu->layDSDV();
        require __DIR__ . "/../../../views/admin/dichvu/index.php";
    }
    public function DSDVUSER(){
        $kq = $this->dichvu->layDSDV();
        return $kq;
    }

    public function DSDVTheoMa($madichvu){
        $kq = $this->dichvu->layDSDVTheoMa($madichvu);
        return $kq;
    }
    public function DSDVTheoChuyenKhoa($machuyenkhoa){
        $kq = $this->dichvu->layDVTheoMaCK($machuyenkhoa);
        return $kq;
    }

    public function themDV($madichvu,$tendichvu,$mota,$chiphi,$chuyenkhoa){
        $kq = $this->dichvu->themDV($madichvu,$tendichvu,$mota,$chiphi,$chuyenkhoa);
        return $kq;
    }

    public function suaDV($madichvu,$tendichvu,$mota,$chiphi){
        $kq = $this->dichvu->suaDV($madichvu,$tendichvu,$mota,$chiphi);
        return $kq;
    }

    public function xoaDV($madichvu){
        $kq = $this->dichvu->xoaDV($madichvu);
        return $kq;
    }
}

?>