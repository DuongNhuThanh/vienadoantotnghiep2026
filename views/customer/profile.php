<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] != 1) {
    header('Location: ../../login.php');
    exit();
}

require_once __DIR__ . '/../../app/controllers/admin/UserController.php';
require_once __DIR__ . '/../../app/controllers/admin/PhieukhamController.php';

$userCtrl = new UserController();
$pkCtrl = new PhieukhamController();

// Lấy thông tin user
$kqUser = $userCtrl->layUserTheoUsername($_SESSION['username']);
$userData = mysqli_fetch_assoc($kqUser);

// Cập nhật profile
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['capnhat'])) {
    $id = $userData['id'];
    $hoten = trim($_POST['hoten']);
    $email = trim($_POST['email']);
    $sdt = trim($_POST['sdt']);
    $diachi = trim($_POST['diachi']);
    $ngaysinh = $_POST['ngaysinh'];
    
    $kq = $userCtrl->capNhatUser($id, $hoten, $email, $sdt, $diachi, $ngaysinh);
    if ($kq) {
        $msg = '<div class="alert alert-success">Cập nhật thông tin thành công!</div>';
        // Refresh data
        $kqUser = $userCtrl->layUserTheoUsername($_SESSION['username']);
        $userData = mysqli_fetch_assoc($kqUser);
    } else {
        $msg = '<div class="alert alert-danger">Cập nhật thất bại!</div>';
    }
}

// Lấy lịch sử phiếu khám
$kqPK = null;
if ($userData) {
    $kqPK = $pkCtrl->layPKTheoUserId($userData['id']);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tài khoản - Bệnh viện A</title>
    <link rel="stylesheet" href="../../assets/main.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../assets/chatbot.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../assets/icon/themify-icons-font/themify-icons/themify-icons.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        .profile-container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }
        .profile-card { background: #fff; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); padding: 30px; margin-bottom: 30px; }
        .profile-card h3 { color: #2196F3; border-bottom: 2px solid #2196F3; padding-bottom: 10px; margin-bottom: 20px; }
        .status-badge { padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; }
        .status-cho { background: #fff3cd; color: #856404; }
        .status-da { background: #d4edda; color: #155724; }
        .status-qua { background: #f8d7da; color: #721c24; }
        .tab-btns { display: flex; gap: 10px; margin-bottom: 20px; }
        .tab-btns button { padding: 10px 20px; border: 2px solid #2196F3; background: white; color: #2196F3; border-radius: 8px; cursor: pointer; font-weight: 600; transition: all 0.3s; }
        .tab-btns button.active, .tab-btns button:hover { background: #2196F3; color: white; }
        .tab-content { display: none; }
        .tab-content.active { display: block; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-top">
            <div class="chirld">
                <i class="ti-headphone-alt"></i>
                <b> HOTLINE: </b>
                <b id="number">0208.3846112</b>
            </div>
            <div class="chirld">
                <i class="ti-clipboard"></i>
                <a href="../../index.php#booking"><b id="text"> Đặt lịch khám </b></a>
            </div>
        </div>
        <div class="header-mid">
            <div class="logo"><a href="../../index.php"><img src="../../assets/img/logo.png" alt="Logo"></a></div>
            <button class="menu-toggle" onclick="this.nextElementSibling.classList.toggle('active')"><i class="ti-menu"></i></button>
            <div class="nav">
                <li><i class="ti-home"></i><a href="../../index.php">Trang chủ</a></li>
                <li><i class="ti-user"></i><a href="bacsi.php">Bác sĩ</a></li>
                <li><i class="ti-bookmark-alt"></i><a href="chuyenkhoa.php">Chuyên khoa</a></li>
                <li><i class="ti-archive"></i><a href="dichvu.php">Dịch vụ</a></li>
                <li>
                    <i class="ti-list"></i><a href="">Khác</a>
                    <ul class="subnav">
                        <li><a href="profile.php"><i class="ti-user"></i> Tài khoản</a></li>
                        <li><a href="../../logout.php" onclick="return confirm('Bạn có chắc chắn muốn đăng xuất?')"><i class="ti-power-off"></i> Đăng xuất</a></li>
                    </ul>
                </li>
            </div>
        </div>
    </div>

    <div class="profile-container">
        <?php echo $msg; ?>
        
        <div class="tab-btns">
            <button class="active" onclick="showTab('info')"><i class="ti-user"></i> Thông tin cá nhân</button>
            <button onclick="showTab('history')"><i class="ti-calendar"></i> Lịch sử đặt khám</button>
        </div>

        <!-- Tab Thông tin cá nhân -->
        <div id="tab-info" class="tab-content active">
            <div class="profile-card">
                <h3><i class="ti-id-badge"></i> Thông tin cá nhân</h3>
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tên đăng nhập</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($userData['username'] ?? ''); ?>" disabled>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Họ và tên</label>
                            <input type="text" class="form-control" name="hoten" value="<?php echo htmlspecialchars($userData['hoten'] ?? ''); ?>" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($userData['email'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Số điện thoại</label>
                            <input type="tel" class="form-control" name="sdt" value="<?php echo htmlspecialchars($userData['sdt'] ?? ''); ?>">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Địa chỉ</label>
                            <input type="text" class="form-control" name="diachi" value="<?php echo htmlspecialchars($userData['diachi'] ?? ''); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Ngày sinh</label>
                            <input type="date" class="form-control" name="ngaysinh" value="<?php echo $userData['ngaysinh'] ?? ''; ?>">
                        </div>
                    </div>
                    <button type="submit" name="capnhat" class="btn btn-primary"><i class="ti-save"></i> Cập nhật thông tin</button>
                </form>
            </div>
        </div>

        <!-- Tab Lịch sử đặt khám -->
        <div id="tab-history" class="tab-content">
            <div class="profile-card">
                <h3><i class="ti-calendar"></i> Lịch sử đặt khám</h3>
                <?php if ($kqPK && mysqli_num_rows($kqPK) > 0) { ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th>Mã phiếu</th>
                                <th>Ngày khám</th>
                                <th>Khung giờ</th>
                                <th>Chuyên khoa</th>
                                <th>Bác sĩ</th>
                                <th>Dịch vụ</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($pk = mysqli_fetch_assoc($kqPK)) { 
                                $tt = $pk['trangthai'] ?? 'cho_xac_nhan';
                                $ttClass = 'status-cho';
                                $ttText = '⏳ Chờ xác nhận';
                                if ($tt == 'da_kham') { $ttClass = 'status-da'; $ttText = '✅ Đã khám'; }
                                if ($tt == 'qua_han') { $ttClass = 'status-qua'; $ttText = '❌ Quá hạn'; }
                            ?>
                                <tr>
                                    <td>#<?php echo $pk['maphieu']; ?></td>
                                    <td><?php echo $pk['ngaykham'] ?? 'N/A'; ?></td>
                                    <td><?php echo htmlspecialchars($pk['thoigian']); ?></td>
                                    <td><?php echo htmlspecialchars($pk['chuyenkhoa']); ?></td>
                                    <td><?php echo htmlspecialchars($pk['bacsi']); ?></td>
                                    <td><?php echo htmlspecialchars($pk['dichvu']); ?></td>
                                    <td><span class="status-badge <?php echo $ttClass; ?>"><?php echo $ttText; ?></span></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <?php } else { ?>
                    <div class="text-center py-4">
                        <i class="ti-calendar" style="font-size:48px;color:#ccc"></i>
                        <p class="text-muted mt-2">Bạn chưa có phiếu khám nào</p>
                        <a href="../../index.php#booking" class="btn btn-primary">Đặt lịch khám ngay</a>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <script>
    function showTab(tab) {
        document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.tab-btns button').forEach(b => b.classList.remove('active'));
        document.getElementById('tab-' + tab).classList.add('active');
        event.target.classList.add('active');
    }
    </script>
    <script src="../../assets/javascript/chatbot.js"></script>
</body>
</html>