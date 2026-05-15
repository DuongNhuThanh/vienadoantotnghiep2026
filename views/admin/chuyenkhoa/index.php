<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0 text-primary fw-bold"><i class="ti-bookmark-alt"></i> Quản lý Chuyên khoa</h3>
        <a href="../views/admin/chuyenkhoa/them.php" class="btn btn-primary shadow-sm"><i class="ti-plus"></i> Thêm chuyên khoa</a>
    </div>

    <div class="table-wrapper">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Mã CK</th>
                    <th>Tên chuyên khoa</th>
                    <th>Ảnh minh họa</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($kq): while ($row = mysqli_fetch_assoc($kq)): ?>
                    <tr>
                        <td class="fw-bold text-primary">#<?php echo htmlspecialchars($row['machuyenkhoa']); ?></td>
                        <td class="fw-semibold"><?php echo htmlspecialchars($row['tenchuyenkhoa']); ?></td>
                        <td>
                            <?php 
                                if (!empty($row['anh'])) {
                                    $image_data = base64_encode($row['anh']);
                                    echo '<img src="data:image/jpeg;base64,' . htmlspecialchars($image_data) . '" alt="Ảnh CK" style="width: 80px; height: 80px; object-fit: cover; border-radius: 12px; border: 2px solid #e2e8f0;">';
                                } else {
                                    echo '<span class="badge bg-light text-dark">Chưa có ảnh</span>';
                                }
                            ?>
                        </td>
                        <td class="text-center">
                            <a href="../views/admin/chuyenkhoa/sua.php?machuyenkhoa=<?php echo urlencode($row['machuyenkhoa']); ?>" class="btn btn-sm btn-outline-warning shadow-sm me-2">
                                <i class="ti-pencil"></i> Sửa
                            </a>
                            <a href="../views/admin/chuyenkhoa/xoa.php?machuyenkhoa=<?php echo urlencode($row['machuyenkhoa']); ?>" 
                               class="btn btn-sm btn-outline-danger shadow-sm"
                               onclick="return confirm('Bạn có chắc chắn muốn xóa chuyên khoa này?')">
                                <i class="ti-trash"></i> Xóa
                            </a>
                        </td>
                    </tr>
                <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</div>
