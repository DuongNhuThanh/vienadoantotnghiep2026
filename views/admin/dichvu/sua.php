<?php
    require_once __DIR__ . '/../../../app/controllers/admin/DichvuController.php';
    $dichvu = new DichvuController();

    if(isset($_GET['madichvu'])){
        $madichvu = $_GET['madichvu'];

        $kq = $dichvu->DSDVTheoMa($madichvu);
        $row = mysqli_fetch_assoc($kq);
    }
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $madichvu = $_POST['madichvu'];
        $tendichvu = $_POST['tendichvu'];
        $mota = $_POST['mota'];
        $chiphi = $_POST['chiphi'];
        
        $kq = $dichvu->suaDV($madichvu, $tendichvu, $mota, $chiphi);
        if ($kq) {
            echo "<script>alert('Sửa dịch vụ thành công!'); window.location.href='../../../admin/index.php?dichvu';</script>";
        } else {
            echo "<script>alert('Sửa dịch vụ thất bại!');</script>";
        }
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa dịch vụ</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>Sửa Dịch vụ</h3>
    <a href="../../../admin/index.php?dichvu" class="btn btn-secondary mb-3">← Quay lại</a>
    <form action="" method="POST">
        <div class="mb-3">
            <label class="form-label">Mã dịch vụ</label>
            <input type="text" class="form-control" name="madichvu" value="<?php echo htmlspecialchars($row['madichvu']); ?>" readonly>
        </div>
        <div class="mb-3">
            <label class="form-label">Tên dịch vụ</label>
            <input type="text" class="form-control" name="tendichvu" value="<?php echo htmlspecialchars($row['tendichvu']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Mô tả</label>
            <textarea class="form-control" name="mota" rows="3" required><?php echo htmlspecialchars($row['mota']); ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Chi phí</label>
            <input type="number" class="form-control" name="chiphi" value="<?php echo htmlspecialchars($row['chiphi']); ?>" required>
        </div>
        <button type="submit" class="btn btn-warning">Cập nhật</button>
    </form>
</div>
</body>
</html>