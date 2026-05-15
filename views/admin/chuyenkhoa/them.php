<?php
    require_once __DIR__ . '/../../../app/controllers/admin/ChuyenkhoaController.php';
    $chuyenkhoa = new ChuyenkhoaController();
    
    if($_SERVER['REQUEST_METHOD'] == "POST"){
        $machuyenkhoa = $_POST['machuyenkhoa'];
        $tenchuyenkhoa = $_POST['tenchuyenkhoa'];
        
        $anh = null;
        if (isset($_FILES['anh']) && $_FILES['anh']['error'] === 0) {
            $anh = file_get_contents($_FILES['anh']['tmp_name']);
        }

        $kq = $chuyenkhoa->themCK($machuyenkhoa, $tenchuyenkhoa, $anh);
        if ($kq) {
            echo "<script>alert('Thêm chuyên khoa thành công!'); window.location.href='../../../admin/index.php?chuyenkhoa';</script>";
        } else {
            echo "<script>alert('Thêm chuyên khoa thất bại!');</script>";
        }
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm chuyên khoa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h3>Thêm Chuyên khoa</h3>
    <a href="../../../admin/index.php?chuyenkhoa" class="btn btn-secondary mb-3">← Quay lại</a>
    <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="">Mã chuyên khoa</label>
                <input type="text" class="form-control" name="machuyenkhoa" id="" placeholder="Nhập mã chuyên khoa" required>
            </div>
            <div class="form-group">
                <label for="">Tên chuyên khoa</label>
                <input type="text" class="form-control" name="tenchuyenkhoa" id="" placeholder="Nhập tên chuyên khoa" required>
            </div>
            <div class="form-group">
                <label for="">Ảnh chuyên khoa</label>
                <input type="file" class="form-control" name="anh" id="" placeholder="Chọn chuyên khoa" required>
            </div>
            <button type="submit" class="btn btn-primary">Thêm</button>
        </form>
    </div>
</body>
</html>