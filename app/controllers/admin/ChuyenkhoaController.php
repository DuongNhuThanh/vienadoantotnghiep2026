<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/chuyenkhoa.php';

class ChuyenkhoaController
{
    public $db;
    public $chuyenkhoa;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->ketnoi();
        $this->chuyenkhoa = new Chuyenkhoa($this->db);
    }
    public function DSCK(){
        $kq = $this->chuyenkhoa->layDSCK();
        require __DIR__ . '/../../../views/admin/chuyenkhoa/index.php';
    }

    public function DSCKUSER(){//ds chuyên khoa hiển thị trên form đặt lịch index.php
        $kq = $this->chuyenkhoa->layDSCK();
        return $kq;
    }
    public function DSCKHienThi(){//ds tên,ảnh chuyên khoa để hiển thị trên trang chuyenkhoa.php
        $kq = $this->chuyenkhoa->layDSCKHienThi();
        return $kq;
    }
    public function TenCK($machuyenkhoa){//lấy tên chuyên khoa theo mã để hiển thị form ckbs do lấy được machuyenkhoa của bs
        $kq = $this->chuyenkhoa->layTenCK($machuyenkhoa);
        return $kq;
    }
    
    public function DSCKTheoMa($machuyenkhoa){
        $kq = $this->chuyenkhoa->layDSCKTheoMa($machuyenkhoa);
        return $kq;
    }

    public function themCK($machuyenkhoa, $tenchuyenkhoa, $anh){
        $kq = $this->chuyenkhoa->themCK($machuyenkhoa, $tenchuyenkhoa, $anh);
        return $kq;
    }

    public function suaCK($machuyenkhoa, $tenchuyenkhoa){
        $kq = $this->chuyenkhoa->suaCK($machuyenkhoa, $tenchuyenkhoa);
        return $kq;
    }

    public function suaCKCoAnh($machuyenkhoa, $tenchuyenkhoa, $anh){
        $kq = $this->chuyenkhoa->suaCKCoAnh($machuyenkhoa, $tenchuyenkhoa, $anh);
        return $kq;
    }

    public function xoaCK($machuyenkhoa){
        $kq = $this->chuyenkhoa->xoaCK($machuyenkhoa);
        return $kq;
    }
}

?>