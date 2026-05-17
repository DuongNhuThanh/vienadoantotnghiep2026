<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/phieukham.php';
require_once __DIR__ . '/../../services/NotificationService.php';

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
        // Xử lý Task B: Kiểm tra chống Double Booking
        if ($this->phieukham->kiemTraTrungLich($ngaykham, $bacsi, $thoigian)) {
            echo "<script>
            alert('Rất tiếc, khung giờ này vừa có người đặt cách đây ít giây. Vui lòng chọn khung giờ khác!');
            window.history.back();
            </script>";
            return false;
        }

        $kq = $this->phieukham->themPK($thoigian, $ngaykham, $hoten, $email, $sdt, $chuyenkhoa, $bacsi, $dichvu, $mota, $user_id);
        
        // --- TRIGGER THÔNG BÁO TASK A ---
        // Nếu thêm phiếu khám vào CSDL thành công ($kq == true)
        if ($kq) {
            // Lấy ID tự động tăng (maphieu) vừa được chèn vào database bằng kết nối hiện tại
            $new_maphieu = mysqli_insert_id($this->db);
            
            // Gọi Service thông báo tự động kích hoạt gửi tin giả lập Zalo ZNS và Email HTML
            // Trạng thái 'cho_xac_nhan' để thông báo "Đăng ký thành công - Đang chờ duyệt"
            NotificationService::guiThongBao($new_maphieu, 'cho_xac_nhan');
        }
        // --------------------------------
        echo "<script>
        alert('Cảm ơn bạn đã gửi thông tin đặt lịch! Phiếu khám đang chờ xác nhận.');
        window.location.href = '/Vien_A/index.php'; 
        </script>";
        return $kq;
    }

    public function layCacGioDaDat($ngaykham, $bacsi){
        return $this->phieukham->layCacGioDaDat($ngaykham, $bacsi);
    }

    public function xoaPK($maphieu){
        $kq = $this->phieukham->xoaPK($maphieu);
        return $kq;
    }

    public function capNhatTrangThai($maphieu, $trangthai){
        $kq = $this->phieukham->capNhatTrangThai($maphieu, $trangthai);
        
        // --- TRIGGER THÔNG BÁO TASK A ---
        // Nếu cập nhật trạng thái phiếu khám thành công ($kq == true)
        if ($kq) {
            // Tự động kích hoạt gửi thông báo tương thích với trạng thái mới (da_xac_nhan / da_kham / huy)
            // Sinh song song 2 tin nhắn: 1 Zalo ZNS (vào SĐT) và 1 Thư xác nhận HTML (vào Email)
            NotificationService::guiThongBao($maphieu, $trangthai);
        }
        // --------------------------------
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