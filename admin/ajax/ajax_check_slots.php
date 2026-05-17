<?php
require_once __DIR__ . '/../../app/controllers/admin/LichtrinhController.php';
require_once __DIR__ . '/../../app/controllers/admin/PhieukhamController.php';

$ltCtrl = new LichtrinhController();
$pkCtrl = new PhieukhamController();

$ngaykham = isset($_POST['ngaykham']) ? trim($_POST['ngaykham']) : '';
$bacsi = isset($_POST['bacsi']) ? trim($_POST['bacsi']) : '';

$response = [
    'casang' => [],
    'cachieu' => [],
    'booked' => [],
    'auto_date' => null
];

if ($bacsi != '') {
    // Nếu chưa chọn ngày, tự động lấy ngày làm việc gần nhất của bác sĩ
    if ($ngaykham == '') {
        $resultNgay = $ltCtrl->layNgayGanNhatCuaBacSi($bacsi);
        if ($resultNgay && $rowNgay = mysqli_fetch_assoc($resultNgay)) {
            $ngaykham = $rowNgay['ngay'];
            $response['auto_date'] = $ngaykham;
        }
    }

    if ($ngaykham != '') {
        // 1. Lấy ca làm việc từ lịch trình thông qua Controller
        $resultLT = $ltCtrl->layCaLamViec($ngaykham, $bacsi);
    
    if ($resultLT && $rowLT = mysqli_fetch_assoc($resultLT)) {
        // Tạo ca sáng (mỗi ca 10 phút, kết thúc lúc 11:30)
        $start_sang = strtotime($rowLT['start_sang']);
        $end_sang = strtotime('11:30:00');
        for ($t = $start_sang; $t < $end_sang; $t += 10*60) {
            $response['casang'][] = date('H:i', $t) . '-' . date('H:i', $t + 10*60);
        }

        // Tạo ca chiều (mỗi ca 10 phút, kết thúc lúc 17:00)
        $start_chieu = strtotime($rowLT['start_chieu']);
        $end_chieu = strtotime('17:00:00');
        for ($t = $start_chieu; $t < $end_chieu; $t += 10*60) {
            $response['cachieu'][] = date('H:i', $t) . '-' . date('H:i', $t + 10*60);
        }
    }

    // 2. Tìm các phiếu khám đã đặt thông qua Controller
    $resultPK = $pkCtrl->layCacGioDaDat($ngaykham, $bacsi);
    
    if ($resultPK) {
        while ($rowPK = mysqli_fetch_assoc($resultPK)) {
            $response['booked'][] = $rowPK['thoigian'];
        }
    }
    }
}

header('Content-Type: application/json');
echo json_encode($response);
?>
