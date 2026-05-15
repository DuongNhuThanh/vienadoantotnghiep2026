<?php
    require_once __DIR__ . '/../../../app/controllers/admin/PhieukhamController.php';
    $phieukham = new PhieukhamController();
    
    if(isset($_GET['maphieu'])){
        $maphieu = $_GET['maphieu'];

        $phieukham->xoaPK($maphieu);
    }
    header('Location: ../../../admin/index.php?phieukham');
    exit();
?>