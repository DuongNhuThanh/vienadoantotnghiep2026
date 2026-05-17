<?php
session_start();
ob_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 2) {
    header('location: ../login.php');
    exit();
}

require_once __DIR__ . '/../app/controllers/admin/BacsiController.php';
require_once __DIR__ . '/../app/controllers/admin/ChuyenkhoaController.php';
require_once __DIR__ . '/../app/controllers/admin/PhieukhamController.php';
require_once __DIR__ . '/../app/controllers/admin/LichtrinhController.php';
require_once __DIR__ . '/../app/controllers/admin/DichvuController.php';
require_once __DIR__ . '/../app/controllers/admin/UserController.php';
require_once __DIR__ . '/../app/controllers/admin/ThongbaoController.php';

$action = !empty($_GET) ? key($_GET) : 'dashboard';
// Xóa tham số phụ (ví dụ: ?phieukham&page=1 thì action chỉ là phieukham)
$action = explode('&', $action)[0];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Bệnh viện A Thái Nguyên</title>
     <link rel="icon" href="../assets/img/logo-title-viena.png" type="image/png">
    <!-- Google Fonts Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/icon/themify-icons-font/themify-icons/themify-icons.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar Bên trái -->
        <div class="admin-sidebar"> 
            <div class="sidebar-logo">
                <img src="../assets/img/logo.png"> 
            </div>
            <div class="sidebar-menu">
                <a href="?dashboard" class="<?php echo $action == 'dashboard' ? 'active' : ''; ?>"><i class="ti-dashboard"></i> Dashboard</a>
                <a href="?phieukham" class="<?php echo $action == 'phieukham' ? 'active' : ''; ?>"><i class="ti-calendar"></i> Phiếu khám</a>
                <a href="?bacsi" class="<?php echo $action == 'bacsi' ? 'active' : ''; ?>"><i class="ti-user"></i> Bác sĩ</a>
                <a href="?lichtrinh" class="<?php echo $action == 'lichtrinh' ? 'active' : ''; ?>"><i class="ti-receipt"></i> Lịch trình Bác sĩ</a>
                <a href="?chuyenkhoa" class="<?php echo $action == 'chuyenkhoa' ? 'active' : ''; ?>"><i class="ti-bookmark-alt"></i> Chuyên khoa</a>
                <a href="?dichvu" class="<?php echo $action == 'dichvu' ? 'active' : ''; ?>"><i class="ti-archive"></i> Dịch vụ</a>
                <a href="?khachhang" class="<?php echo $action == 'khachhang' ? 'active' : ''; ?>"><i class="ti-user"></i> Khách hàng</a>
                <a href="?thongbao" class="<?php echo $action == 'thongbao' ? 'active' : ''; ?>"><i class="ti-bell"></i> Nhật ký Gửi Tin</a>
                <a href="?chatbot" class="<?php echo $action == 'chatbot' ? 'active' : ''; ?>"><i class="ti-pulse"></i> Huấn luyện AI Chatbot</a>
            </div>
            <div class="sidebar-footer">
                <a href="?logout" class="logout-btn"><i class="ti-power-off"></i> Đăng xuất</a>
            </div>
        </div>

        <!-- Nội dung chính Bên phải -->
        <div class="admin-main-content">
            <div class="top-nav">
                <div class="admin-title">Hệ thống Quản trị Bệnh viện</div>
                <div class="admin-profile">
                    <span class="badge bg-primary">Admin: <?php echo $_SESSION['username'] ?? 'Admin'; ?></span>
                </div>
            </div>
            
            <div class="content-body">
                <?php
                switch ($action) {
                    case 'dashboard':
                        require __DIR__ . '/../views/admin/dashboard/index.php';
                        break;
                    case 'phieukham':
                        $phieukham = new PhieukhamController();
                        $phieukham->DSPK();
                        break;
                    case 'bacsi':
                        $bacsi = new BacsiController();
                        $bacsi->DSBS();
                        break;
                    case 'lichtrinh':
                        $lichtrinh = new LichtrinhController();
                        $lichtrinh->DSLT();
                        break;
                    case 'chuyenkhoa':
                        $chuyenkhoa = new ChuyenkhoaController();
                        $chuyenkhoa->DSCK();
                        break;
                    case 'dichvu':
                        $dichvu = new DichvuController();
                        $dichvu->DSDV();
                        break;
                    case 'khachhang':
                        $userCtrl = new UserController();
                        $kqUsers = $userCtrl->layDSUser();
                        require __DIR__ . '/../views/admin/khachhang/index.php';
                        break;
                    case 'thongbao':
                        $thongbaoCtrl = new ThongbaoController();
                        $thongbaoCtrl->DSTB();
                        break;
                    case 'chatbot':
                        require_once __DIR__ . '/../app/controllers/admin/ChatbotController.php';
                        $chatbotCtrl = new ChatbotController();
                        require __DIR__ . '/../views/admin/chatbot/index.php';
                        break;
                    case 'logout':
                        if (isset($_SESSION['role'])) {
                            unset($_SESSION['role']);
                            unset($_SESSION['username']);
                            header('Location: ../index.php');
                            exit();
                        }
                        break;
                    default:
                        require __DIR__ . '/../views/admin/dashboard/index.php';
                        break;
                }
                ?>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
