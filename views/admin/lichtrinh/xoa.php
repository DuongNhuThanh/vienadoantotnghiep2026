<?php
require_once __DIR__ . '/../../../app/controllers/admin/LichtrinhController.php';
$ltCtrl = new LichtrinhController();
$id = $_GET['id'] ?? 0;
if ($id > 0) {
    $ltCtrl->xoaLT($id);
}
header('Location: ../../../admin/index.php?lichtrinh');
exit();
?>
