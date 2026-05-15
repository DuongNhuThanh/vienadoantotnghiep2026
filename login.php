<?php
require_once __DIR__ . "/app/controllers/admin/UserController.php";
$user = new UserController();
session_start();
ob_start();
if (isset($_POST['dangnhap']) && ($_POST['dangnhap'])) {
  $username = $_POST['username'];
  $password = $_POST['password'];
  $kq = $user->layUser($username, $password);
  $row = $kq->fetch_assoc();

  if ($row && password_verify($password, $row['pass'])) {
    if ($row['role'] == 2) {
      $_SESSION['role'] = $row['role'];
      $_SESSION['username'] = $row['username'];
      $_SESSION['user_id'] = $row['id'];
      header('location: admin/index.php');
      exit();
    } else {
      $_SESSION['role'] = $row['role'];
      $_SESSION['username'] = $row['username'];
      $_SESSION['user_id'] = $row['id'];
      header('location: index.php');
      exit();
    }
  } else {
    // Fallback: hỗ trợ password cũ chưa hash (tương thích ngược)
    if ($row && $row['pass'] === $password) {
      $_SESSION['role'] = $row['role'];
      $_SESSION['username'] = $row['username'];
      $_SESSION['user_id'] = $row['id'];
      if ($row['role'] == 2) {
        header('location: admin/index.php');
      } else {
        header('location: index.php');
      }
      exit();
    }
    $txt_erro = "Tên đăng nhập hoặc mật khẩu không chính xác!";
  }
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng Nhập - Bệnh viện A Thái Nguyên</title>
  <link rel="stylesheet" href="./asset/main.css">
  <link rel="stylesheet" href="./asset/icon/themify-icons-font/themify-icons/themify-icons.css">
  <style>
    .login-container {
      max-width: 450px;
      margin: 60px auto;
      padding: 40px;
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.1);
    }
    .login-container h2 {
      text-align: center;
      color: #2196F3;
      margin-bottom: 30px;
      font-size: 28px;
    }
    .login-container .form-group {
      margin-bottom: 20px;
    }
    .login-container label {
      font-weight: 600;
      display: block;
      margin-bottom: 8px;
      color: #333;
    }
    .login-container input[type="text"],
    .login-container input[type="password"] {
      width: 100%;
      padding: 12px 16px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 15px;
      transition: border-color 0.3s;
      box-sizing: border-box;
    }
    .login-container input:focus {
      border-color: #2196F3;
      outline: none;
    }
    .login-container .btn-login {
      width: 100%;
      padding: 14px;
      background: linear-gradient(135deg, #2196F3, #1976D2);
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: opacity 0.3s;
    }
    .login-container .btn-login:hover {
      opacity: 0.9;
    }
    .login-container .error-msg {
      background: #fee;
      color: #e74c3c;
      padding: 10px 16px;
      border-radius: 8px;
      margin-bottom: 15px;
      font-size: 14px;
    }
    .login-container .links {
      text-align: center;
      margin-top: 20px;
    }
    .login-container .links a {
      color: #2196F3;
      text-decoration: none;
    }
    .login-container .links a:hover {
      text-decoration: underline;
    }
    .login-logo {
      text-align: center;
      margin-bottom: 20px;
    }
    .login-logo img {
      height: 60px;
    }
  </style>
</head>

<body style="background: #f5f7fb;">
  <div class="login-container">
    <div class="login-logo">
      <a href="index.php"><img src="./asset/img/logo.png" alt="Logo"></a>
    </div>
    <h2><i class="ti-lock"></i> Đăng Nhập</h2>
    <?php
    if (isset($txt_erro) && ($txt_erro != "")) {
      echo '<div class="error-msg"><i class="ti-alert"></i> ' . $txt_erro . '</div>';
    }
    ?>
    <form action="<?php echo $_SERVER['PHP_SELF'] ?>" method="POST">
      <div class="form-group">
        <label for="username"><i class="ti-user"></i> Tên đăng nhập</label>
        <input type="text" name="username" placeholder="Nhập tên đăng nhập" required>
      </div>
      <div class="form-group">
        <label for="password"><i class="ti-key"></i> Mật khẩu</label>
        <input type="password" name="password" placeholder="Nhập mật khẩu" required>
      </div>
      <input type="submit" name="dangnhap" class="btn-login" value="Đăng nhập">
    </form>
    <div class="links">
      <p>Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a></p>
      <p><a href="index.php"><i class="ti-arrow-left"></i> Về trang chủ</a></p>
    </div>
  </div>
</body>

</html>