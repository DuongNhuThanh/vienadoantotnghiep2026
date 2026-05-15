<?php
require_once __DIR__ . '/../../../app/controllers/admin/BacsiController.php';
require_once __DIR__ . '/../../../app/controllers/admin/ChuyenkhoaController.php';

$bacsiCtrl = new BacsiController();
$ckCtrl = new ChuyenkhoaController();

$mabacsi = $_GET['mabacsi'] ?? '';
$kqBS = $bacsiCtrl->layBSTheoMa($mabacsi);
$bs = mysqli_fetch_assoc($kqBS);

if (!$bs) {
    echo "<script>alert('Không tìm thấy bác sĩ!'); window.location.href='../../../admin/index.php?bacsi';</script>";
    exit();
}

$kqCK = $ckCtrl->DSCKUSER();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mabacsi = $_POST['mabacsi'];
    $tenbacsi = $_POST['tenbacsi'];
    $chucvi = $_POST['chucvi'];
    $machuyenkhoa = $_POST['machuyenkhoa'];
    
    if (isset($_FILES['avartar']) && $_FILES['avartar']['error'] === 0) {
        $avartar = file_get_contents($_FILES['avartar']['tmp_name']);
        $kq = $bacsiCtrl->suaBSCoAnh($mabacsi, $tenbacsi, $chucvi, $machuyenkhoa, $avartar);
    } else {
        $kq = $bacsiCtrl->suaBS($mabacsi, $tenbacsi, $chucvi, $machuyenkhoa);
    }
    
    if ($kq) {
        echo "<script>alert('Cập nhật bác sĩ thành công!'); window.location.href='../../../admin/index.php?bacsi';</script>";
    } else {
        echo "<script>alert('Cập nhật thất bại!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa bác sĩ</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>Sửa thông tin Bác sĩ</h3>
    <a href="../../../admin/index.php?bacsi" class="btn btn-secondary mb-3">← Quay lại</a>
    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Mã bác sĩ</label>
            <input type="text" class="form-control" name="mabacsi" value="<?php echo htmlspecialchars($bs['mabacsi']); ?>" readonly>
        </div>
        <div class="mb-3">
            <label class="form-label">Tên bác sĩ</label>
            <input type="text" class="form-control" name="tenbacsi" value="<?php echo htmlspecialchars($bs['tenbacsi']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Chức vị</label>
            <input type="text" class="form-control" name="chucvi" value="<?php echo htmlspecialchars($bs['chucvi']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Chuyên khoa</label>
            <select class="form-select" name="machuyenkhoa" required>
                <?php while ($ck = mysqli_fetch_assoc($kqCK)) { ?>
                    <option value="<?php echo $ck['machuyenkhoa']; ?>" <?php if($ck['machuyenkhoa'] == $bs['machuyenkhoa']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($ck['tenchuyenkhoa']); ?>
                    </option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Ảnh hiện tại</label><br>
            <?php if (!empty($bs['avartar'])) {
                echo '<img src="data:image/jpeg;base64,' . base64_encode($bs['avartar']) . '" width="100" height="100" style="border-radius:50%;margin-bottom:10px">';
            } ?>
            <input type="file" class="form-control mt-2" name="avartar" accept="image/*">
            <small class="text-muted">Để trống nếu không thay đổi ảnh</small>
        </div>
        <button type="submit" class="btn btn-warning">Cập nhật</button>
    </form>
</div>
</body>
</html>
