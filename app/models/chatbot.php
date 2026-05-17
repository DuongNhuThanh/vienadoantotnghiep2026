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

    // ==========================================
    // CÁC PHƯƠNG THỨC GIAO TIẾP CSDL (MVC MODEL LAYER)
    // ==========================================

    // Đảm bảo bảng chatbot_faq luôn tồn tại tự động và đúng định dạng mã hóa UTF-8
    public function createTableIfNotExist()
    {
        mysqli_set_charset($this->conn, "utf8mb4");
        $sql = "CREATE TABLE IF NOT EXISTS chatbot_faq (
            id INT AUTO_INCREMENT PRIMARY KEY,
            tu_khoa TEXT NOT NULL,
            cau_hoi TEXT NULL,
            tra_loi TEXT NOT NULL,
            loai VARCHAR(50) DEFAULT 'default',
            ma_lien_ket VARCHAR(100) NULL,
            ngaytao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
        mysqli_query($this->conn, $sql);
        
        // Cưỡng bức chuyển đổi bảng sang utf8mb4 để sửa lỗi tiếng Việt bể font (Mojibake) do cấu hình CSDL phpMyAdmin cũ
        mysqli_query($this->conn, "ALTER TABLE chatbot_faq CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    }

    // Lấy danh sách câu hỏi huấn luyện
    public function layDanhSachFAQ()
    {
        $sql = "SELECT * FROM chatbot_faq ORDER BY id DESC";
        return mysqli_query($this->conn, $sql);
    }

    // Thêm câu hỏi huấn luyện mới
    public function themFAQ($tuKhoa, $cauHoi, $traLoi, $loai)
    {
        $tuKhoa = mysqli_real_escape_string($this->conn, $tuKhoa);
        $cauHoi = mysqli_real_escape_string($this->conn, $cauHoi);
        $traLoi = mysqli_real_escape_string($this->conn, $traLoi);
        $loai = mysqli_real_escape_string($this->conn, $loai);

        $sql = "INSERT INTO chatbot_faq (tu_khoa, cau_hoi, tra_loi, loai) VALUES ('$tuKhoa', '$cauHoi', '$traLoi', '$loai')";
        return mysqli_query($this->conn, $sql);
    }

    // Cập nhật câu hỏi huấn luyện
    public function suaFAQ($id, $tuKhoa, $cauHoi, $traLoi, $loai)
    {
        $id = (int)$id;
        $tuKhoa = mysqli_real_escape_string($this->conn, $tuKhoa);
        $cauHoi = mysqli_real_escape_string($this->conn, $cauHoi);
        $traLoi = mysqli_real_escape_string($this->conn, $traLoi);
        $loai = mysqli_real_escape_string($this->conn, $loai);

        $sql = "UPDATE chatbot_faq SET tu_khoa = '$tuKhoa', cau_hoi = '$cauHoi', tra_loi = '$traLoi', loai = '$loai' WHERE id = $id";
        return mysqli_query($this->conn, $sql);
    }

    // Xóa câu hỏi huấn luyện
    public function xoaFAQ($id)
    {
        $id = (int)$id;
        $sql = "DELETE FROM chatbot_faq WHERE id = $id";
        return mysqli_query($this->conn, $sql);
    }

    // Tự động gieo hạt dữ liệu huấn luyện mặc định (Medical & Hospital FAQs)
    public function seedDefaultDataset()
    {
        // Đảm bảo kết nối luôn đạt chuẩn UTF-8
        mysqli_set_charset($this->conn, "utf8mb4");

        // DROP và RECREATE bảng sạch sẽ để dọn dẹp triệt để các cấu trúc cột Latin1/swedish cũ lỗi thời gây bể font từ file import SQL cũ
        mysqli_query($this->conn, "DROP TABLE IF EXISTS chatbot_faq");
        
        $createSql = "CREATE TABLE chatbot_faq (
            id INT AUTO_INCREMENT PRIMARY KEY,
            tu_khoa TEXT NOT NULL,
            cau_hoi TEXT NULL,
            tra_loi TEXT NOT NULL,
            loai VARCHAR(50) DEFAULT 'default',
            ma_lien_ket VARCHAR(100) NULL,
            ngaytao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
        mysqli_query($this->conn, $createSql);

        $dataset = [
            [
                'tu_khoa' => 'địa chỉ, dia chi, ở đâu, o dau, vị trí, vi tri, bản đồ, ban do, đường đi, duong di, benh vien o dau',
                'tra_loi' => '🏥 **Bệnh viện Đa khoa Viện A Thái Nguyên** hân hạnh phục vụ quý khách tại:\n📍 *Địa chỉ:* Đường Quang Trung, Phường Thịnh Đán, Thành phố Thái Nguyên.\n📞 *Đường dây nóng hỗ trợ 24/7:* 0208.3846112\n🗺️ *Bản đồ định vị:* Quý khách có thể xem Bản đồ tương tác trực tuyến Google Map tại khu vực đối tác ở chân trang (Footer) của hệ thống.',
                'loai' => 'lienhe'
            ],
            [
                'tu_khoa' => 'đặt lịch, dat lich, hẹn khám, hen kham, cách đặt, cach dat, làm sao để đặt, dang ky kham, đăng ký khám, huong dan dat lich',
                'tra_loi' => '📅 **Hướng dẫn đặt lịch khám nhanh trực tuyến:\n1️⃣ Truy cập mục **\"Đặt lịch khám\"** tại trang chủ hoặc nhấn trực tiếp nút đặt lịch.\n2️⃣ Lựa chọn **Chuyên khoa**, **Bác sĩ**, và **Ngày giờ mong muốn** khám bệnh.\n3️⃣ Nhập chính xác thông tin cá nhân và số điện thoại liên hệ.\n4️⃣ Nhấn **Xác nhận đặt lịch**.\n✉️ Hệ thống sẽ ngay lập tức xử lý và gửi tin nhắn xác nhận lịch hẹn (SMS & Zalo ZNS) tới điện thoại của bạn!',
                'loai' => 'huongdan'
            ],
            [
                'tu_khoa' => 'giờ làm việc, gio lam viec, thời gian, thoi gian, mở cửa, mo cua, chủ nhật, chu nhat, thứ 7, thu 7, lich lam viec',
                'tra_loi' => '⏰ **Thời gian đón tiếp & khám bệnh của Bệnh viện A:\n- *Các ngày trong tuần (Thứ 2 - Thứ 6):* Sáng từ 07:00 đến 11:30 | Chiều từ 13:30 đến 17:00.\n- *Cuối tuần (Thứ 7 & Chủ Nhật):* Khám theo yêu cầu tự nguyện và trực cấp cứu 24/7.\n🚨 Khoa Cấp cứu tiếp nhận bệnh nhân 24/24 giờ kể cả các ngày Lễ, Tết.',
                'loai' => 'lichlamviec'
            ],
            [
                'tu_khoa' => 'bảo hiểm y tế, bao hiem y te, bhyt, đúng tuyến, dung tuyen, có nhận bhyt, thanh toan bhyt',
                'tra_loi' => '💳 **Chính sách Bảo hiểm Y tế (BHYT) tại Bệnh viện A:\n- Bệnh viện áp dụng thanh toán bảo hiểm y tế đúng tuyến và thông tuyến theo đúng quy định hiện hành của Bộ Y tế.\n- Quý khách vui lòng mang theo thẻ BHYT giấy hoặc xuất trình ứng dụng VSSID (BHXH số) kèm Căn cước công dân gắn chíp để làm thủ tục nhanh chóng tại quầy đón tiếp.',
                'loai' => 'baohiem'
            ],
            [
                'tu_khoa' => 'đau đầu, dau dau, chóng mặt, chong mat, nhức đầu, nhuc dau, dau nua dau',
                'tra_loi' => '🧠 Triệu chứng **đau đầu, chóng mặt, nhức nửa đầu** có thể xuất phát từ căng thẳng, thiếu máu não, rối loạn tiền đình hoặc bệnh lý huyết áp.\n👉 Bạn nên đăng ký đặt lịch khám tại **Khoa Nội thần kinh** hoặc **Khoa Nội tổng quát** của bệnh viện để được các chuyên gia đo lưu huyết não, kiểm tra huyết áp và đưa ra phác đồ điều trị an toàn.',
                'loai' => 'suckhoe'
            ],
            [
                'tu_khoa' => 'đau dạ dày, dau da day, đau bụng, dau bung, đầy hơi, day hoi, trào ngược, trao nguoc, dạ dày, da day, viem loet da day',
                'tra_loi' => '🤢 Các dấu hiệu **đau bụng, đau thượng vị, trào ngược dạ dày, đầy hơi** cảnh báo viêm loét dạ dày - tá tràng hoặc trào ngược thực quản.\n👉 Bạn nên đặt lịch khám tại **Khoa Nội tiêu hóa** để bác sĩ thực hiện nội soi dạ dày không đau (nội soi gây mê) và tư vấn chế độ dinh dưỡng phù hợp nhất.',
                'loai' => 'suckhoe'
            ],
            [
                'tu_khoa' => 'đau ngực, dau nguc, khó thở, kho tho, tim đập nhanh, tim dap nhanh, đau tim, dau tim, hoi hop',
                'tra_loi' => '🫀 **CẢNH BÁO NGUY HIỂM:** Triệu chứng **đau ngực, khó thở, tức ngực, tim đập nhanh** liên quan trực tiếp đến hệ tim mạch hoặc hô hấp cấp tính.\n👉 Bạn cần ưu tiên đặt lịch khám ngay tại **Khoa Tim mạch**.\n🚨 *Lưu ý đặc biệt:* Nếu xuất hiện cơn đau thắt ngực dữ dội kéo dài lan ra vai hoặc cánh tay, hãy di chuyển ngay đến khoa Cấp cứu gần nhất để được xử lý kịp thời!',
                'loai' => 'suckhoe'
            ],
            [
                'tu_khoa' => 'đau xương khớp, dau xuong khop, đau lưng, dau lung, mỏi gối, moi goi, khớp, khop, thoai hoa khop',
                'tra_loi' => '🦴 Triệu chứng **đau mỏi khớp, đau lưng, mỏi gối** thường gặp ở người cao tuổi hoặc dân văn phòng do thoái hóa khớp, thoát vị đĩa đệm, viêm khớp dạng thấp.\n👉 Bạn nên đặt lịch khám tại **Khoa Cơ xương khớp** để được thực hiện chụp phim X-Quang kỹ thuật số, siêu âm khớp chẩn đoán chính xác.',
                'loai' => 'suckhoe'
            ],
            [
                'tu_khoa' => 'ho, sốt, sot, viêm họng, viem hong, rát họng, rat hong, chảy nước mũi, chay nuoc mui, viem phe quan',
                'tra_loi' => '🌡️ Triệu chứng **ho kéo dài, sốt cao, viêm họng, rát họng, chảy nước mũi** là dấu hiệu điển hình của nhiễm trùng đường hô hấp hoặc cúm.\n👉 Bạn nên đăng ký khám tại **Khoa Tai Mũi Họng** hoặc **Khoa Nội hô hấp** để được nội soi tai mũi họng và kê đơn thuốc điều trị dứt điểm.',
                'loai' => 'suckhoe'
            ],
            [
                'tu_khoa' => 'trẻ em, tre em, bé, be, ho sốt trẻ em, nhi khoa, trẻ nhỏ, tre nho, be sot',
                'tra_loi' => '👶 Các bé có biểu hiện ho sốt, quấy khóc, lười ăn, tiêu chảy hoặc các bệnh lý nhi khoa phổ biến.\n👉 Bố mẹ hãy đặt lịch khám tại **Khoa Nhi** của Bệnh viện A để các bác sĩ chuyên khoa nhi giàu kinh nghiệm, yêu trẻ trực tiếp thăm khám và tư vấn liệu trình chăm sóc tốt nhất.',
                'loai' => 'suckhoe'
            ],
            [
                'tu_khoa' => 'thai sản, thai san, sinh con, đẻ, khám thai, kham thai, phụ sản, phu san, có bầu, co bau, thai nghén',
                'tra_loi' => '🤰 **Khoa Phụ sản Bệnh viện A** tự hào là điểm tựa hạnh phúc cho mẹ và bé:\n- Cung cấp dịch vụ quản lý thai sản toàn diện, siêu âm 4D thế hệ mới dựng hình bé sắc nét.\n- Dịch vụ sinh con trọn gói an toàn, phòng lưu trú gia đình tiện nghi chuẩn khách sạn.\n👉 Hãy đặt lịch khám tại **Khoa Phụ sản** để nhận tư vấn thai kỳ trọn vẹn.',
                'loai' => 'suckhoe'
            ]
        ];

        foreach ($dataset as $item) {
            $tuKhoa = mysqli_real_escape_string($this->conn, $item['tu_khoa']);
            $traLoi = mysqli_real_escape_string($this->conn, $item['tra_loi']);
            $loai = mysqli_real_escape_string($this->conn, $item['loai']);
            mysqli_query($this->conn, "INSERT INTO chatbot_faq (tu_khoa, tra_loi, loai) VALUES ('$tuKhoa', '$traLoi', '$loai')");
        }

        return true;
    }
}
?>
