<?php
require_once __DIR__ . '/../../../app/controllers/admin/LichtrinhController.php';
require_once __DIR__ . '/../../../app/controllers/admin/BacsiController.php';

$ltCtrl = new LichtrinhController();
$bsCtrl = new BacsiController();
$kqBS = $bsCtrl->DSBSUSER();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mabacsi = $_POST['mabacsi'];
    $tenbacsi = $_POST['tenbacsi'];
    $casang = $_POST['casang'];
    $diadiem = $_POST['diadiem'];
    $cachieu = $_POST['cachieu'];
    
    $kq = $ltCtrl->themLT($mabacsi, $tenbacsi, $casang, $diadiem, $cachieu);
    if ($kq) {
        echo "<script>alert('Thêm lịch trình thành công!'); window.location.href='../../../admin/index.php?lichtrinh';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm lịch trình</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>Thêm Lịch trình Bác sĩ</h3>
    <a href="../../../admin/index.php?lichtrinh" class="btn btn-secondary mb-3">← Quay lại</a>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Bác sĩ</label>
            <select class="form-select" name="mabacsi" id="selectBS" onchange="updateTenBS()" required>
                <option value="">-- Chọn bác sĩ --</option>
                <?php while ($bs = mysqli_fetch_assoc($kqBS)) { ?>
                    <option value="<?php echo $bs['mabacsi']; ?>" data-ten="<?php echo htmlspecialchars($bs['tenbacsi']); ?>">
                        <?php echo htmlspecialchars($bs['tenbacsi']); ?> (<?php echo $bs['mabacsi']; ?>)
                    </option>
                <?php } ?>
            </select>
        </div>
        <input type="hidden" name="tenbacsi" id="tenbacsi">
        <div class="mb-3">
            <label class="form-label">Ca sáng</label>
            <input type="text" class="form-control" name="casang" placeholder="VD: 7:00 - 11:30" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Địa điểm</label>
            <input type="text" class="form-control" name="diadiem" placeholder="VD: Phòng khám 301" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Ca chiều</label>
            <input type="text" class="form-control" name="cachieu" placeholder="VD: 13:00 - 16:30" required>
        </div>
        <button type="submit" class="btn btn-primary">Thêm lịch trình</button>
    </form>
</div>
<script>
function updateTenBS() {
    var sel = document.getElementById('selectBS');
    var opt = sel.options[sel.selectedIndex];
    document.getElementById('tenbacsi').value = opt.getAttribute('data-ten') || '';
}
</script>
</body>
</html>
