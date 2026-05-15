<?php
require_once __DIR__ . '/../../../app/controllers/admin/PhieukhamController.php';
$phieukham = new PhieukhamController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $thoigian = $_POST['khunggio'] ?? '';
    $ngaykham = $_POST['ngaykham'] ?? '';
    $hoten = $_POST['hoten'] ?? '';
    $email = $_POST['email'] ?? '';
    $sdt = $_POST['sdt'] ?? '';
    $chuyenkhoa = $_POST['chuyenkhoa'] ?? '';
    $bacsi = $_POST['bacsi'] ?? '';
    $dichvu = $_POST['dichvu'] ?? '';
    $mota = $_POST['mota'] ?? '';
    $user_id = !empty($_POST['user_id']) ? (int)$_POST['user_id'] : null;

    $phieukham->themPK($thoigian, $ngaykham, $hoten, $email, $sdt, $chuyenkhoa, $bacsi, $dichvu, $mota, $user_id);
} else {
    header('Location: /antigravity/index.php');
    exit();
}
?>