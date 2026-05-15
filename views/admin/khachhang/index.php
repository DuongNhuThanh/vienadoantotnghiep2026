<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0 text-primary fw-bold"><i class="ti-users"></i> Quản lý Khách hàng</h3>
        <!-- Khách hàng thường đăng ký qua web, admin ít khi thêm tay, nhưng có thể để nút thêm -->
        <a href="../views/admin/khachhang/them.php" class="btn btn-primary shadow-sm"><i class="ti-plus"></i> Thêm Khách hàng</a>
    </div>
    
    <div class="table-wrapper">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Tên đăng nhập</th>
                    <th>Họ Tên</th>
                    <th>Email</th>
                    <th>SĐT</th>
                    <th>Vai trò</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if(isset($kqUsers) && $kqUsers) { while ($row = mysqli_fetch_assoc($kqUsers)) { ?>
                    <tr>
                        <td class="fw-bold text-primary">#<?php echo htmlspecialchars($row['id']); ?></td>
                        <td class="fw-semibold"><?php echo htmlspecialchars($row['username']); ?></td>
                        <td><?php echo htmlspecialchars($row['hoten'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($row['email'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($row['sdt'] ?? 'N/A'); ?></td>
                        <td>
                            <?php if ($row['role'] == 2) { ?>
                                <span class="badge bg-danger">Admin</span>
                            <?php } else { ?>
                                <span class="badge bg-success">Khách hàng</span>
                            <?php } ?>
                        </td>
                        <td class="text-center">
                            <a href="../views/admin/khachhang/sua.php?id=<?php echo urlencode($row['id']); ?>" class="btn btn-sm btn-outline-warning shadow-sm me-2">
                                <i class="ti-pencil"></i> Sửa
                            </a>
                            <a href="../views/admin/khachhang/xoa.php?id=<?php echo urlencode($row['id']); ?>" 
                               class="btn btn-sm btn-outline-danger shadow-sm"
                               onclick="return confirm('Bạn có chắc chắn muốn xóa tài khoản này?')">
                                <i class="ti-trash"></i> Xóa
                            </a>
                        </td>
                    </tr>
                <?php } } else { ?>
                    <tr><td colspan="7" class="text-center">Chưa có khách hàng nào.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>
