<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0 text-primary fw-bold"><i class="ti-archive"></i> Quản lý Dịch vụ</h3>
        <a href="../views/admin/dichvu/them.php" class="btn btn-primary shadow-sm"><i class="ti-plus"></i> Thêm dịch vụ</a>
    </div>

    <div class="table-wrapper">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Mã dịch vụ</th>
                    <th>Tên dịch vụ</th>
                    <th style="width: 30%;">Mô tả</th>
                    <th>Chi phí (VNĐ)</th>
                    <th>Mã CK</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if($kq): while( $row = mysqli_fetch_assoc($kq) ): ?>
                    <tr>
                        <td class="fw-bold text-primary">#<?php echo htmlspecialchars($row['madichvu']); ?></td>
                        <td class="fw-semibold"><?php echo htmlspecialchars($row['tendichvu']); ?></td>
                        <td class="text-muted" style="font-size: 14px;"><?php echo htmlspecialchars($row['mota']); ?></td>
                        <td class="text-success fw-bold"><?php echo number_format($row['chiphi'], 0, ',', '.'); ?> đ</td>
                        <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['machuyenkhoa']); ?></span></td>
                        <td class="text-center">
                            <a href="../views/admin/dichvu/sua.php?madichvu=<?php echo urlencode($row['madichvu']); ?>" class="btn btn-sm btn-outline-warning shadow-sm me-2">
                                <i class="ti-pencil"></i> Sửa
                            </a>
                            <a href="../views/admin/dichvu/xoa.php?madichvu=<?php echo urlencode($row['madichvu']); ?>" 
                               class="btn btn-sm btn-outline-danger shadow-sm"
                               onclick="return confirm('Bạn có chắc chắn muốn xóa dịch vụ này?')">
                                <i class="ti-trash"></i> Xóa
                            </a>
                        </td>
                    </tr>
                <?php endwhile; endif; ?>    
            </tbody>
        </table>
    </div>
</div>
