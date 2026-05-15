<?php
require_once __DIR__ . '/../../../app/controllers/admin/LichtrinhController.php';
$ltCtrl = new LichtrinhController();

$id = $_GET['id'] ?? 0;
$kqLT = $ltCtrl->layLTTheoId($id);
$lt = mysqli_fetch_assoc($kqLT);

if (!$lt) {
    echo "<script>alert('Không tìm thấy!'); window.location.href='../../../admin/index.php?lichtrinh';</script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kq = $ltCtrl->suaLT($_POST['id'], $_POST['mabacsi'], $_POST['tenbacsi'], $_POST['casang'], $_POST['diadiem'], $_POST['cachieu']);
    if ($kq) {
        echo "<script>alert('Cập nhật thành công!'); window.location.href='../../../admin/index.php?lichtrinh';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa lịch trình</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>Sửa Lịch trình</h3>
    <a href="../../../admin/index.php?lichtrinh" class="btn btn-secondary mb-3">← Quay lại</a>
    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $lt['id']; ?>">
        <div class="mb-3">
            <label class="form-label">Mã BS</label>
            <input type="text" class="form-control" name="mabacsi" value="<?php echo htmlspecialchars($lt['mabacsi']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tên bác sĩ</label>
            <input type="text" class="form-control" name="tenbacsi" value="<?php echo htmlspecialchars($lt['tenbacsi']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Ca sáng</label>
            <input type="text" class="form-control" name="casang" value="<?php echo htmlspecialchars($lt['casang']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Địa điểm</label>
            <input type="text" class="form-control" name="diadiem" value="<?php echo htmlspecialchars($lt['diadiem']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Ca chiều</label>
            <input type="text" class="form-control" name="cachieu" value="<?php echo htmlspecialchars($lt['cachieu']); ?>" required>
        </div>
        <button type="submit" class="btn btn-warning">Cập nhật</button>
    </form>
</div>
</body>
</html>
