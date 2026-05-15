<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0 text-primary fw-bold"><i class="ti-receipt"></i> Quản lý Lịch trình Bác sĩ</h3>
        <a href="../views/admin/lichtrinh/them.php" class="btn btn-primary shadow-sm"><i class="ti-plus"></i> Thêm lịch trình</a>
    </div>

    <div class="table-wrapper">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Mã BS</th>
                    <th>Tên bác sĩ</th>
                    <th>Ca sáng</th>
                    <th>Địa điểm</th>
                    <th>Ca chiều</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($kq)) { ?>
                    <tr>
                        <td class="fw-bold text-primary">#<?php echo $row['id']; ?></td>
                        <td class="fw-semibold"><?php echo htmlspecialchars($row['mabacsi']); ?></td>
                        <td class="fw-semibold text-secondary"><?php echo htmlspecialchars($row['tenbacsi']); ?></td>
                        <td><span class="badge bg-info text-dark"><?php echo htmlspecialchars($row['casang']); ?></span></td>
                        <td><?php echo htmlspecialchars($row['diadiem']); ?></td>
                        <td><span class="badge bg-warning text-dark"><?php echo htmlspecialchars($row['cachieu']); ?></span></td>
                        <td class="text-center">
                            <a href="../views/admin/lichtrinh/sua.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-warning shadow-sm me-2">
                                <i class="ti-pencil"></i> Sửa
                            </a>
                            <a href="../views/admin/lichtrinh/xoa.php?id=<?php echo $row['id']; ?>" 
                               class="btn btn-sm btn-outline-danger shadow-sm"
                               onclick="return confirm('Bạn có chắc chắn muốn xóa lịch trình này?')">
                                <i class="ti-trash"></i> Xóa
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
