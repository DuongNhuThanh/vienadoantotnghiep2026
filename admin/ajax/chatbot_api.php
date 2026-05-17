<?php
// API endpoint cho Chatbot
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../app/controllers/admin/ChatbotController.php';

$cauHoi = isset($_POST['message']) ? trim($_POST['message']) : '';

if (empty($cauHoi)) {
    echo json_encode([
        'success' => false,
        'message' => 'Vui lòng nhập câu hỏi.'
    ]);
    exit;
}

$chatbotCtrl = new ChatbotController();
$ketQua = $chatbotCtrl->xuLyCauHoi($cauHoi);

echo json_encode([
    'success' => true,
    'tra_loi' => $ketQua['tra_loi'],
    'loai' => $ketQua['loai']
]);
