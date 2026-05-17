<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/thongbao.php';
require_once __DIR__ . '/../models/phieukham.php';

class NotificationService
{
    public static function guiThongBao($maphieu, $trangthai)
    {
        // 1. Kết nối CSDL
        $database = new Database();
        $db = $database->ketnoi();
        
        // 2. Lấy thông tin phiếu khám thông qua Model (Tuân thủ nghiêm ngặt MVC)
        $phieukhamModel = new Phieukham($db);
        $res = $phieukhamModel->layPKTheoMa($maphieu);
        if (!$res || mysqli_num_rows($res) == 0) {
            return false;
        }
        $pk = mysqli_fetch_assoc($res);
        
        $patient_name = $pk['hoten'];
        $phone = $pk['sdt'];
        $doctor = $pk['bacsi'];
        $specialty = $pk['tenchuyenkhoa'] ?? $pk['chuyenkhoa'];
        $time_slot = $pk['thoigian'];
        $date = !empty($pk['ngaykham']) ? date('d/m/Y', strtotime($pk['ngaykham'])) : 'N/A';
        
        $thongbao = new Thongbao($db);
        
        $zaloMessage = "";
        $smsMessage = "";
        
        // 3. Sinh mẫu tin nhắn theo trạng thái (Bỏ hoàn toàn Email)
        switch ($trangthai) {
            case 'cho_xac_nhan':
                $zaloMessage = "Kính chào Anh/Chị $patient_name, Bệnh viện A Thái Nguyên đã nhận được yêu cầu đặt khám chuyên khoa $specialty với BS $doctor lúc $time_slot ngày $date. Trạng thái hiện tại: Chờ xác nhận. LH: 0208.3846112.";
                $smsMessage = "TB Vien A: Nhận y/c đặt khám khoa $specialty (BS $doctor) lúc $time_slot ngày $date. Trạng thái: Chờ xác nhận. LH: 0208.3846112.";
                break;
                
            case 'da_xac_nhan':
                $zaloMessage = "[XÁC NHẬN THÀNH CÔNG] Kính chào Anh/Chị $patient_name. Lịch khám chuyên khoa $specialty (BS $doctor) lúc $time_slot ngày $date đã ĐƯỢC PHÊ DUYỆT. Vui lòng đến sớm trước 10 phút. Hotline hỗ trợ: 0208.3846112.";
                $smsMessage = "TB Vien A: Lịch khám khoa $specialty (BS $doctor) lúc $time_slot ngày $date đã ĐƯỢC XÁC NHẬN. Vui lòng đến sớm trước 10 phút. LH: 0208.3846112.";
                break;
                
            case 'da_kham':
                $zaloMessage = "Cảm ơn Anh/Chị $patient_name đã lựa chọn khám tại Viện A Thái Nguyên ngày $date. Quý khách vui lòng đánh giá chất lượng dịch vụ hoặc gửi phản hồi tại https://vienathainguyen.vn/feedback. Trân trọng.";
                $smsMessage = "TB Vien A: Cảm ơn quý khách $patient_name đã khám ngày $date. Vui lòng gửi phản hồi về chất lượng dịch vụ tại: https://vienathainguyen.vn/feedback. Trân trọng.";
                break;
                
            case 'huy':
                $zaloMessage = "[THÔNG BÁO HỦY LỊCH] Kính gửi Anh/Chị $patient_name, lịch hẹn khám chuyên khoa $specialty ngày $date lúc $time_slot đã được HỦY thành công trên hệ thống. Trân trọng.";
                $smsMessage = "TB Vien A: Lịch khám ngày $date lúc $time_slot đã HỦY thành công trên hệ thống. Trân trọng.";
                break;
                
            default:
                return false;
        }
        
        // 4. Chỉ lưu vết các kênh tin nhắn Zalo và SMS (Đã loại bỏ Email 100%)
        if (!empty($zaloMessage)) {
            $thongbao->themThongBao($maphieu, $patient_name, $phone, 'Zalo ZNS', $zaloMessage, 'Thành công');
        }
        if (!empty($smsMessage)) {
            $thongbao->themThongBao($maphieu, $patient_name, $phone, 'SMS', $smsMessage, 'Thành công');
        }
        
        return true;
    }
}
?>
