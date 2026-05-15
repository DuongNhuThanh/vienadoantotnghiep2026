<?php
    require_once __DIR__ . '/../../../app/controllers/admin/DichvuController.php';
    $dichvu = new DichvuController();   
    if(isset($_GET['madichvu'])){
        $madichvu = $_GET['madichvu'];

        $dichvu->xoaDV($madichvu);
    }
    header('Location: ../../../admin/index.php?dichvu');
    exit();
?>