<?php
require_once __DIR__ . '/../../../app/controllers/admin/BacsiController.php';
$bacsiCtrl = new BacsiController();
$mabacsi = $_GET['mabacsi'] ?? '';
if (!empty($mabacsi)) {
    $bacsiCtrl->xoaBS($mabacsi);
}
header('Location: ../../../admin/index.php?bacsi');
exit();
?>
