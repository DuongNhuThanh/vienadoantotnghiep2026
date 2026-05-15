<?php
    require_once __DIR__ . '/../../../app/controllers/admin/ChuyenkhoaController.php';
    $chuyenkhoa = new ChuyenkhoaController();
    
    if(isset($_GET['machuyenkhoa'])){
        $machuyenkhoa = $_GET['machuyenkhoa'];

        $chuyenkhoa->xoaCK($machuyenkhoa);
    }
    header('Location: ../../../admin/index.php?chuyenkhoa');
    exit();
?>