<?php
class Chatbot
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Tìm câu trả lời từ bảng FAQ
    public function timTraLoi($cauHoi) {
        $cauHoi = mb_strtolower($cauHoi, 'UTF-8');
        
        // Lấy tất cả FAQ
        $query = "SELECT * FROM chatbot_faq";
        $kq = mysqli_query($this->conn, $query);
        
        $bestMatch = null;
        $bestScore = 0;
        
        while ($row = mysqli_fetch_assoc($kq)) {
            $tuKhoa = mb_strtolower($row['tu_khoa'], 'UTF-8');
            $keywords = explode(',', $tuKhoa);
            $score = 0;
            
            foreach ($keywords as $keyword) {
                $keyword = trim($keyword);
                if (!empty($keyword) && mb_strpos($cauHoi, $keyword) !== false) {
                    $score++;
                }
            }
            
            if ($score > $bestScore) {
                $bestScore = $score;
                $bestMatch = $row;
            }
        }
        
        return $bestMatch;
    }

    // Tra cứu chuyên khoa
    public function traCuuChuyenKhoa($cauHoi) {
        $cauHoi = mb_strtolower($cauHoi, 'UTF-8');
        $query = "SELECT machuyenkhoa, tenchuyenkhoa FROM chuyenkhoa";
        $kq = mysqli_query($this->conn, $query);
        
        $ketQua = [];
        while ($row = mysqli_fetch_assoc($kq)) {
            $tenCK = mb_strtolower($row['tenchuyenkhoa'], 'UTF-8');
            if (mb_strpos($cauHoi, $tenCK) !== false || mb_strpos($tenCK, $cauHoi) !== false) {
                $ketQua[] = $row;
            }
        }
        return $ketQua;
    }

    // Tra cứu dịch vụ
    public function traCuuDichVu($cauHoi) {
        $cauHoi = mb_strtolower($cauHoi, 'UTF-8');
        $query = "SELECT madichvu, tendichvu, mota, chiphi FROM dichvu";
        $kq = mysqli_query($this->conn, $query);
        
        $ketQua = [];
        while ($row = mysqli_fetch_assoc($kq)) {
            $tenDV = mb_strtolower($row['tendichvu'], 'UTF-8');
            if (mb_strpos($cauHoi, $tenDV) !== false || mb_strpos($tenDV, $cauHoi) !== false) {
                $ketQua[] = $row;
            }
        }
        return $ketQua;
    }

    // Lấy danh sách chuyên khoa
    public function layDSChuyenKhoa() {
        $query = "SELECT machuyenkhoa, tenchuyenkhoa FROM chuyenkhoa ORDER BY tenchuyenkhoa";
        $kq = mysqli_query($this->conn, $query);
        $ds = [];
        while ($row = mysqli_fetch_assoc($kq)) {
            $ds[] = $row;
        }
        return $ds;
    }

    // Lấy danh sách dịch vụ
    public function layDSDichVu() {
        $query = "SELECT tendichvu, chiphi, mota FROM dichvu ORDER BY tendichvu";
        $kq = mysqli_query($this->conn, $query);
        $ds = [];
        while ($row = mysqli_fetch_assoc($kq)) {
            $ds[] = $row;
        }
        return $ds;
    }

    // Lấy bác sĩ theo chuyên khoa
    public function layBSTheoChuyenKhoa($machuyenkhoa) {
        $query = "SELECT tenbacsi, chucvi FROM bacsi WHERE machuyenkhoa = ?";
        $stmt = mysqli_prepare($this->conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $machuyenkhoa);
        mysqli_stmt_execute($stmt);
        $kq = mysqli_stmt_get_result($stmt);
        $ds = [];
        while ($row = mysqli_fetch_assoc($kq)) {
            $ds[] = $row;
        }
        return $ds;
    }

    // Xử lý câu hỏi chính
    public function xuLyCauHoi($cauHoi) {
        $cauHoiLower = mb_strtolower(trim($cauHoi), 'UTF-8');
        
        // 1. Kiểm tra nếu hỏi về danh sách chuyên khoa
        if ($this->chuaChuKhoa($cauHoiLower, ['chuyên khoa', 'chuyen khoa', 'khoa nào', 'khoa nao', 'danh sách khoa', 'danh sach khoa', 'có những khoa'])) {
            $dsCK = $this->layDSChuyenKhoa();
            if (!empty($dsCK)) {
                $traLoi = "🏥 Bệnh viện A Thái Nguyên có các chuyên khoa sau:\n\n";
                foreach ($dsCK as $i => $ck) {
                    $traLoi .= ($i + 1) . ". " . $ck['tenchuyenkhoa'] . "\n";
                }
                $traLoi .= "\nBạn muốn tìm hiểu chuyên khoa nào? Hãy nhập tên chuyên khoa để biết thêm chi tiết.";
                return ['tra_loi' => $traLoi, 'loai' => 'chuyenkhoa'];
            }
        }

        // 2. Kiểm tra nếu hỏi về dịch vụ / giá
        if ($this->chuaChuKhoa($cauHoiLower, ['dịch vụ', 'dich vu', 'gói khám', 'goi kham', 'giá', 'gia', 'chi phí', 'chi phi', 'bao nhiêu tiền', 'bao nhieu tien'])) {
            $dsDV = $this->layDSDichVu();
            if (!empty($dsDV)) {
                $traLoi = "💰 Danh sách dịch vụ và chi phí tại Bệnh viện A:\n\n";
                foreach ($dsDV as $i => $dv) {
                    $traLoi .= ($i + 1) . ". **" . $dv['tendichvu'] . "**\n";
                    $traLoi .= "   Chi phí: " . number_format((float)$dv['chiphi'], 0, ',', '.') . " VNĐ\n";
                    if (!empty($dv['mota'])) {
                        $traLoi .= "   Mô tả: " . $dv['mota'] . "\n";
                    }
                    $traLoi .= "\n";
                }
                return ['tra_loi' => $traLoi, 'loai' => 'dichvu'];
            }
        }

        // 3. Kiểm tra nếu hỏi về bác sĩ
        if ($this->chuaChuKhoa($cauHoiLower, ['bác sĩ', 'bac si', 'doctor', 'bs'])) {
            // Tìm xem có hỏi về chuyên khoa cụ thể không
            $dsCK = $this->layDSChuyenKhoa();
            foreach ($dsCK as $ck) {
                $tenCK = mb_strtolower($ck['tenchuyenkhoa'], 'UTF-8');
                if (mb_strpos($cauHoiLower, $tenCK) !== false) {
                    $dsBS = $this->layBSTheoChuyenKhoa($ck['machuyenkhoa']);
                    if (!empty($dsBS)) {
                        $traLoi = "👨‍⚕️ Bác sĩ chuyên khoa " . $ck['tenchuyenkhoa'] . ":\n\n";
                        foreach ($dsBS as $i => $bs) {
                            $traLoi .= ($i + 1) . ". " . $bs['tenbacsi'] . " - " . $bs['chucvi'] . "\n";
                        }
                        return ['tra_loi' => $traLoi, 'loai' => 'bacsi'];
                    }
                }
            }
            $traLoi = "👨‍⚕️ Bệnh viện A có đội ngũ bác sĩ giỏi ở nhiều chuyên khoa. Bạn muốn tìm bác sĩ ở chuyên khoa nào?\n\nHãy nhập: \"bác sĩ + tên chuyên khoa\" (ví dụ: \"bác sĩ tim mạch\")";
            return ['tra_loi' => $traLoi, 'loai' => 'bacsi'];
        }

        // 4. Tìm trong FAQ
        $faq = $this->timTraLoi($cauHoi);
        if ($faq) {
            return ['tra_loi' => $faq['tra_loi'], 'loai' => $faq['loai']];
        }

        // 5. Tìm chuyên khoa cụ thể trong câu hỏi
        $ckTimThay = $this->traCuuChuyenKhoa($cauHoiLower);
        if (!empty($ckTimThay)) {
            $ck = $ckTimThay[0];
            $dsBS = $this->layBSTheoChuyenKhoa($ck['machuyenkhoa']);
            $traLoi = "🏥 Chuyên khoa **" . $ck['tenchuyenkhoa'] . "**\n\n";
            if (!empty($dsBS)) {
                $traLoi .= "Các bác sĩ:\n";
                foreach ($dsBS as $i => $bs) {
                    $traLoi .= "- " . $bs['tenbacsi'] . " (" . $bs['chucvi'] . ")\n";
                }
            }
            $traLoi .= "\nBạn có muốn đặt lịch khám không?";
            return ['tra_loi' => $traLoi, 'loai' => 'chuyenkhoa'];
        }

        // 6. Tìm dịch vụ cụ thể
        $dvTimThay = $this->traCuuDichVu($cauHoiLower);
        if (!empty($dvTimThay)) {
            $traLoi = "💉 Thông tin dịch vụ:\n\n";
            foreach ($dvTimThay as $dv) {
                $traLoi .= "**" . $dv['tendichvu'] . "**\n";
                $traLoi .= "Chi phí: " . number_format((float)$dv['chiphi'], 0, ',', '.') . " VNĐ\n";
                if (!empty($dv['mota'])) $traLoi .= "Mô tả: " . $dv['mota'] . "\n";
                $traLoi .= "\n";
            }
            return ['tra_loi' => $traLoi, 'loai' => 'dichvu'];
        }

        // 7. Không tìm thấy - trả lời mặc định
        return [
            'tra_loi' => "Xin lỗi, tôi chưa hiểu câu hỏi của bạn. Bạn có thể thử hỏi về:\n\n" .
                "📋 **Chuyên khoa**: \"Có những chuyên khoa nào?\"\n" .
                "💰 **Dịch vụ & Giá**: \"Dịch vụ khám bệnh\"\n" .
                "👨‍⚕️ **Bác sĩ**: \"Bác sĩ tim mạch\"\n" .
                "📅 **Đặt lịch**: \"Làm thế nào để đặt lịch?\"\n" .
                "🏥 **Thông tin BV**: \"Địa chỉ bệnh viện\"\n" .
                "⏰ **Giờ khám**: \"Giờ khám bệnh\"\n\n" .
                "Hoặc gọi Hotline: **0208.3846112** để được hỗ trợ.",
            'loai' => 'default'
        ];
    }

    // Hàm kiểm tra câu hỏi chứa từ khóa
    private function chuaChuKhoa($cauHoi, $dsTuKhoa) {
        foreach ($dsTuKhoa as $tuKhoa) {
            if (mb_strpos($cauHoi, $tuKhoa) !== false) {
                return true;
            }
        }
        return false;
    }
}
?>
