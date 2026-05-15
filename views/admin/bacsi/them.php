<?php
require_once __DIR__ . '/../../../app/controllers/admin/BacsiController.php';
require_once __DIR__ . '/../../../app/controllers/admin/ChuyenkhoaController.php';

$bacsiCtrl = new BacsiController();
$ckCtrl = new ChuyenkhoaController();
$kqCK = $ckCtrl->DSCKUSER();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mabacsi = $_POST['mabacsi'];
    $tenbacsi = $_POST['tenbacsi'];
    $chucvi = $_POST['chucvi'];
    $machuyenkhoa = $_POST['machuyenkhoa'];
    
    $avartar = null;
    if (isset($_FILES['avartar']) && $_FILES['avartar']['error'] === 0) {
        $avartar = file_get_contents($_FILES['avartar']['tmp_name']);
    }
    
    $kq = $bacsiCtrl->themBS($mabacsi, $tenbacsi, $chucvi, $machuyenkhoa, $avartar);
    if ($kq) {
        echo "<script>alert('Thêm bác sĩ thành công!'); window.location.href='../../../admin/index.php?bacsi';</script>";
    } else {
        echo "<script>alert('Thêm bác sĩ thất bại!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm bác sĩ</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>Thêm Bác sĩ mới</h3>
    <a href="../../../admin/index.php?bacsi" class="btn btn-secondary mb-3">← Quay lại</a>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Mã bác sĩ</label>
            <input type="text" class="form-control" name="mabacsi" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Tên bác sĩ</label>
            <input type="text" class="form-control" name="tenbacsi" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Chức vị</label>
            <input type="text" class="form-control" name="chucvi" placeholder="VD: Tiến sĩ, Bác sĩ CKII..." required>
        </div>
        <div class="mb-3">
            <label class="form-label">Chuyên khoa</label>
            <select class="form-select" name="machuyenkhoa" required>
                <option value="">-- Chọn chuyên khoa --</option>
                <?php while ($ck = mysqli_fetch_assoc($kqCK)) { ?>
                    <option value="<?php echo $ck['machuyenkhoa']; ?>"><?php echo htmlspecialchars($ck['tenchuyenkhoa']); ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Ảnh đại diện</label>
            <input type="file" class="form-control" name="avartar" accept="image/*">
        </div>
        <button type="submit" class="btn btn-primary">Thêm bác sĩ</button>
    </form>
</div>
</body>
</html>
