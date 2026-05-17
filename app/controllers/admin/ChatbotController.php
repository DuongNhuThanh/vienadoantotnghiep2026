<?php
require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/../../models/chatbot.php';

class ChatbotController
{
    public $db;
    public $chatbot;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->ketnoi();
        $this->chatbot = new Chatbot($this->db);
        $this->chatbot->createTableIfNotExist();
    }

    // Xử lý câu hỏi chatbot
    public function xuLyCauHoi($cauHoi)
    {
        return $this->chatbot->xuLyCauHoi($cauHoi);
    }

    // Lấy toàn bộ danh sách dữ liệu huấn luyện
    public function layDanhSachFAQ()
    {
        return $this->chatbot->layDanhSachFAQ();
    }

    // Thêm câu hỏi huấn luyện mới
    public function themFAQ($tuKhoa, $cauHoi, $traLoi, $loai)
    {
        return $this->chatbot->themFAQ($tuKhoa, $cauHoi, $traLoi, $loai);
    }

    // Cập nhật câu hỏi huấn luyện
    public function suaFAQ($id, $tuKhoa, $cauHoi, $traLoi, $loai)
    {
        return $this->chatbot->suaFAQ($id, $tuKhoa, $cauHoi, $traLoi, $loai);
    }

    // Xóa câu hỏi huấn luyện
    public function xoaFAQ($id)
    {
        return $this->chatbot->xoaFAQ($id);
    }

    // Tự động gieo hạt dữ liệu huấn luyện mặc định (Medical & Hospital FAQs)
    public function seedDefaultDataset()
    {
        return $this->chatbot->seedDefaultDataset();
    }
}
?>
