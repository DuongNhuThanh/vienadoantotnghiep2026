<?php
    require_once __DIR__ . '/../../../app/controllers/admin/ChuyenkhoaController.php';
    $chuyenkhoa = new ChuyenkhoaController();

    if(isset($_GET['machuyenkhoa'])){
        $machuyenkhoa = $_GET['machuyenkhoa'];

        $kq = $chuyenkhoa->DSCKTheoMa($machuyenkhoa);
        $row = mysqli_fetch_assoc($kq);
    }
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $machuyenkhoa = $_POST['machuyenkhoa'];
        $tenchuyenkhoa = $_POST['tenchuyenkhoa'];

        if (isset($_FILES['anh']) && $_FILES['anh']['error'] === 0) {
            $anh = file_get_contents($_FILES['anh']['tmp_name']);
            $kq = $chuyenkhoa->suaCKCoAnh($machuyenkhoa, $tenchuyenkhoa, $anh);
        } else {
            $kq = $chuyenkhoa->suaCK($machuyenkhoa, $tenchuyenkhoa);
        }

        if ($kq) {
            echo "<script>alert('Sửa chuyên khoa thành công!'); window.location.href='../../../admin/index.php?chuyenkhoa';</script>";
        } else {
            echo "<script>alert('Sửa chuyên khoa thất bại!');</script>";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sửa chuyên khoa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>Sửa Chuyên khoa</h3>
    <a href="../../../admin/index.php?chuyenkhoa" class="btn btn-secondary mb-3">← Quay lại</a>
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Mã chuyên khoa</label>
            <input type="text" class="form-control" name="machuyenkhoa" value="<?php echo htmlspecialchars($row['machuyenkhoa']); ?>" readonly>
        </div>
        <div class="mb-3">
            <label class="form-label">Tên chuyên khoa</label>
            <input type="text" class="form-control" name="tenchuyenkhoa" value="<?php echo htmlspecialchars($row['tenchuyenkhoa']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Ảnh hiện tại</label><br>
            <?php if (!empty($row['anh'])) {
                echo '<img src="data:image/jpeg;base64,' . base64_encode($row['anh']) . '" width="100" height="100" style="border-radius:12px;margin-bottom:10px;object-fit:cover;">';
            } ?>
            <input type="file" class="form-control mt-2" name="anh" accept="image/*">
            <small class="text-muted">Để trống nếu không thay đổi ảnh</small>
        </div>
        <button type="submit" class="btn btn-warning">Cập nhật</button>
    </form>
</div>
</body>
</html>