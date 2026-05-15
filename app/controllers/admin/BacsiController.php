<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/bacsi.php';

class BacsiController
{
    public $db;
    public $bacsi;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->ketnoi();
        $this->bacsi = new Bacsi($this->db);
    }
    public function DSBS(){
        $kq = $this->bacsi->layDSBS();
        require __DIR__ . '/../../../views/admin/bacsi/index.php';
    }
    public function DSBSUSER(){
        $kq = $this->bacsi->layDSBS();
        return $kq;
    }
    public function DSBSTheoChuyenKhoa($machuyenkhoa){
        $kq = $this->bacsi->layBSTheoMaCK($machuyenkhoa);
        return $kq;
    }
    public function DSBSCK($machuyenkhoa){
        $kq = $this->bacsi->layBSCK($machuyenkhoa);
        return $kq;
    }
    public function layBSTheoMa($mabacsi){
        $kq = $this->bacsi->layBSTheoMa($mabacsi);
        return $kq;
    }
    public function themBS($mabacsi, $tenbacsi, $chucvi, $machuyenkhoa, $avartar){
        $kq = $this->bacsi->themBS($mabacsi, $tenbacsi, $chucvi, $machuyenkhoa, $avartar);
        return $kq;
    }
    public function suaBS($mabacsi, $tenbacsi, $chucvi, $machuyenkhoa){
        $kq = $this->bacsi->suaBS($mabacsi, $tenbacsi, $chucvi, $machuyenkhoa);
        return $kq;
    }
    public function suaBSCoAnh($mabacsi, $tenbacsi, $chucvi, $machuyenkhoa, $avartar){
        $kq = $this->bacsi->suaBSCoAnh($mabacsi, $tenbacsi, $chucvi, $machuyenkhoa, $avartar);
        return $kq;
    }
    public function xoaBS($mabacsi){
        $kq = $this->bacsi->xoaBS($mabacsi);
        return $kq;
    }
    public function demBS(){
        $kq = $this->bacsi->demBS();
        return $kq;
    }
}

?>