<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/thongbao.php';

class ThongbaoController
{
    public $db;
    public $thongbao;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->ketnoi();
        $this->thongbao = new Thongbao($this->db);
    }

    public function DSTB()
    {
        $kq = $this->thongbao->layDSTB();
        $totalZalo = $this->thongbao->demThongBaoTheoKenh('Zalo ZNS');
        $totalSMS = $this->thongbao->demThongBaoTheoKenh('SMS');
        $totalAll = $this->thongbao->demTongThongBao();
        
        require __DIR__ . "/../../../views/admin/thongbao/index.php";
    }

    public function layDSTB()
    {
        return $this->thongbao->layDSTB();
    }
}
?>
