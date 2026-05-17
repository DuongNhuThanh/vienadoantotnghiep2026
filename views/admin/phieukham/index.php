<?php
// Hiển thị phiếu khám với trạng thái
if (isset($_POST['capnhat_trangthai'])) {
    $maphieu = $_POST['maphieu'];
    $trangthai = $_POST['trangthai'];
    $phieukham = new PhieukhamController();
    $phieukham->capNhatTrangThai($maphieu, $trangthai);
    header('Location: index.php?phieukham');
    exit();
}
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0 text-primary fw-bold"><i class="ti-calendar"></i> Quản lý Phiếu khám</h3>
    </div>
    
    <!-- Bộ lọc trạng thái -->
    <div class="mb-3">
        <span class="badge bg-warning text-dark">Chờ xác nhận: <?php 
            $demCho = $this->phieukham->demPKTheoTrangThai('cho_xac_nhan');
            $rCho = mysqli_fetch_assoc($demCho);
            echo $rCho['total'] ?? 0;
        ?></span>
        <span class="badge bg-primary">Đã xác nhận: <?php 
            $demDXN = $this->phieukham->demPKTheoTrangThai('da_xac_nhan');
            $rDXN = mysqli_fetch_assoc($demDXN);
            echo $rDXN['total'] ?? 0;
        ?></span>
        <span class="badge bg-success">Đã khám: <?php 
            $demDK = $this->phieukham->demPKTheoTrangThai('da_kham');
            $rDK = mysqli_fetch_assoc($demDK);
            echo $rDK['total'] ?? 0;
        ?></span>
        <span class="badge bg-danger">Hủy/Quá hạn: <?php 
            $demQH = $this->phieukham->demPKTheoTrangThai('qua_han');
            $rQH = mysqli_fetch_assoc($demQH);
            $demHuy = $this->phieukham->demPKTheoTrangThai('huy');
            $rHuy = mysqli_fetch_assoc($demHuy);
            echo ($rQH['total'] ?? 0) + ($rHuy['total'] ?? 0);
        ?></span>
    </div>

    <div class="table-wrapper">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Mã phiếu</th>
                    <th>Ngày khám</th>
                    <th>Khung giờ</th>
                    <th>Họ tên</th>
                    <th>SĐT</th>
                    <th>Chuyên khoa</th>
                    <th>Bác sĩ</th>
                    <th>Dịch vụ</th>
                    <th>Triệu chứng</th>
                    <th>Trạng thái</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($kq)) { 
                    $trangthai = $row['trangthai'] ?? 'cho_xac_nhan';
                ?>
                    <tr>
                        <td class="fw-bold text-primary">#<?php echo $row['maphieu']; ?></td>
                        <td><?php echo $row['ngaykham'] ? date('d/m/Y', strtotime($row['ngaykham'])) : 'N/A'; ?></td>
                        <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['thoigian']); ?></span></td>
                        <td class="fw-semibold"><?php echo htmlspecialchars($row['hoten']); ?></td>
                        <td><?php echo htmlspecialchars($row['sdt']); ?></td>
                        <td><?php echo htmlspecialchars($row['chuyenkhoa']); ?></td>
                        <td><?php echo htmlspecialchars($row['bacsi']); ?></td>
                        <td><?php echo htmlspecialchars($row['dichvu']); ?></td>
                        <td><?php echo htmlspecialchars($row['mota']); ?></td>
                        <td>
                            <form method="POST" class="m-0">
                                <input type="hidden" name="maphieu" value="<?php echo $row['maphieu']; ?>">
                                <select name="trangthai" class="form-select form-select-sm fw-bold <?php 
                                    if($trangthai == 'da_kham') echo 'border-success text-success';
                                    else if($trangthai == 'da_xac_nhan') echo 'border-primary text-primary';
                                    else if($trangthai == 'qua_han' || $trangthai == 'huy') echo 'border-danger text-danger';
                                    else echo 'border-warning text-warning'; 
                                ?>" onchange="this.form.submit()" style="width:145px; cursor: pointer;">
                                    <option value="cho_xac_nhan" class="text-warning" <?php if($trangthai=='cho_xac_nhan') echo 'selected'; ?>>⏳ Chờ xác nhận</option>
                                    <option value="da_xac_nhan" class="text-primary" <?php if($trangthai=='da_xac_nhan') echo 'selected'; ?>>📅 Đã xác nhận</option>
                                    <option value="da_kham" class="text-success" <?php if($trangthai=='da_kham') echo 'selected'; ?>>✅ Đã khám</option>
                                    <option value="qua_han" class="text-danger" <?php if($trangthai=='qua_han') echo 'selected'; ?>>❌ Quá hạn</option>
                                    <option value="huy" class="text-danger" <?php if($trangthai=='huy') echo 'selected'; ?>>🚫 Đã hủy</option>
                                </select>
                                <input type="hidden" name="capnhat_trangthai" value="1">
                            </form>
                        </td>
                        <td>
                            <a href="../views/admin/phieukham/xoa.php?maphieu=<?php echo $row['maphieu']; ?>" 
                               class="btn btn-sm btn-outline-danger" 
                               onclick="return confirm('Bạn có chắc chắn muốn xóa?')">
                                <i class="ti-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
