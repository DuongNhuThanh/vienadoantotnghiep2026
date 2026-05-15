<?php
    require_once __DIR__ . '/../../../app/controllers/admin/DichvuController.php';
    $dichvu = new DichvuController();
    
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $madichvu = $_POST['madichvu'];
        $tendichvu = $_POST['tendichvu'];
        $chuyenkhoa = $_POST['chuyenkhoa'];
        $mota = $_POST['mota'];
        $chiphi = $_POST['chiphi'];


        $kq = $dichvu->themDV($madichvu, $tendichvu, $mota, $chiphi, $chuyenkhoa);
        if ($kq) {
            echo "<script>alert('Thêm dịch vụ thành công!'); window.location.href='../../../admin/index.php?dichvu';</script>";
        } else {
            echo "<script>alert('Thêm dịch vụ thất bại!');</script>";
        }
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm dịch vụ</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>Thêm Dịch vụ</h3>
    <a href="../../../admin/index.php?dichvu" class="btn btn-secondary mb-3">← Quay lại</a>
    <form action="" method="POST">
        <div class="mb-3">
            <label class="form-label">Mã dịch vụ</label>
            <input type="text" class="form-control" name="madichvu" placeholder="Nhập mã dịch vụ" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tên dịch vụ</label>
            <input type="text" class="form-control" name="tendichvu" placeholder="Nhập tên dịch vụ" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea class="form-control" name="mota" placeholder="Nhập mô tả" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Chi phí</label>
            <input type="number" class="form-control" name="chiphi" placeholder="Nhập chi phí" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Chuyên khoa</label>
            <input type="text" class="form-control" name="chuyenkhoa" placeholder="Nhập mã chuyên khoa" required>
        </div>
        <button type="submit" class="btn btn-primary">Thêm dịch vụ</button>
    </form>
</div>
</body>
</html>