<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0 text-primary fw-bold"><i class="ti-user"></i> Quản lý Bác sĩ</h3>
        <a href="../views/admin/bacsi/them.php" class="btn btn-primary shadow-sm"><i class="ti-plus"></i> Thêm bác sĩ</a>
    </div>
    
    <div class="table-wrapper">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Mã BS</th>
                    <th>Ảnh</th>
                    <th>Tên bác sĩ</th>
                    <th>Chức vị</th>
                    <th>Mã CK</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($kq)) { ?>
                    <tr>
                        <td class="fw-bold text-primary">#<?php echo htmlspecialchars($row['mabacsi']); ?></td>
                        <td>
                            <?php if (!empty($row['avartar'])) {
                                echo '<img src="data:image/jpeg;base64,' . base64_encode($row['avartar']) . '" width="50" height="50" style="border-radius:50%; object-fit:cover; border:2px solid #e2e8f0;">';
                            } else {
                                echo '<span class="badge bg-light text-dark">N/A</span>';
                            } ?>
                        </td>
                        <td class="fw-semibold"><?php echo htmlspecialchars($row['tenbacsi']); ?></td>
                        <td><span class="badge bg-secondary"><?php echo htmlspecialchars($row['chucvi']); ?></span></td>
                        <td><?php echo htmlspecialchars($row['machuyenkhoa']); ?></td>
                        <td class="text-center">
                            <a href="../views/admin/bacsi/sua.php?mabacsi=<?php echo urlencode($row['mabacsi']); ?>" class="btn btn-sm btn-outline-warning shadow-sm me-2">
                                <i class="ti-pencil"></i> Sửa
                            </a>
                            <a href="../views/admin/bacsi/xoa.php?mabacsi=<?php echo urlencode($row['mabacsi']); ?>" 
                               class="btn btn-sm btn-outline-danger shadow-sm"
                               onclick="return confirm('Bạn có chắc chắn muốn xóa bác sĩ này?')">
                                <i class="ti-trash"></i> Xóa
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
