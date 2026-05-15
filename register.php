<?php
require_once __DIR__ . "/app/controllers/admin/UserController.php";
$user = new UserController();
session_start();
ob_start();
$txt_erro = "";
$txt_success = "";

if (isset($_POST['dangky'])) {
  $username = trim($_POST['username']);
  $hoten = trim($_POST['hoten']);
  $email = trim($_POST['email']);
  $sdt = trim($_POST['sdt']);
  $password1 = $_POST['password1'];
  $password2 = $_POST['password2'];

  // Validate
  if ($password1 !== $password2) {
    $txt_erro = "Mật khẩu nhập lại không khớp!";
  } elseif (strlen($password1) < 6) {
    $txt_erro = "Mật khẩu phải có ít nhất 6 ký tự!";
  } else {
    // Kiểm tra username đã tồn tại chưa
    $check = $user->checkUser($username);
    $existing = $check->fetch_assoc();
    if ($existing) {
      $txt_erro = "Tên đăng nhập đã tồn tại! Vui lòng chọn tên khác.";
    } else {
      $kq = $user->themUser($username, $password2, $hoten, $email, $sdt);
      if ($kq) {
        $txt_success = "Đăng ký thành công! Vui lòng đăng nhập.";
        header('Location: login.php?success=1');
        exit();
      } else {
        $txt_erro = "Đăng ký thất bại. Vui lòng thử lại.";
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Đăng Ký - Bệnh viện A Thái Nguyên</title>
  <link rel="stylesheet" href="./asset/main.css">
  <link rel="stylesheet" href="./asset/icon/themify-icons-font/themify-icons/themify-icons.css">
  <style>
    .register-container {
      max-width: 500px;
      margin: 40px auto;
      padding: 35px;
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.1);
    }
    .register-container h2 {
      text-align: center;
      color: #2196F3;
      margin-bottom: 25px;
      font-size: 26px;
    }
    .register-container .form-group {
      margin-bottom: 16px;
    }
    .register-container label {
      font-weight: 600;
      display: block;
      margin-bottom: 6px;
      color: #333;
      font-size: 14px;
    }
    .register-container input {
      width: 100%;
      padding: 11px 14px;
      border: 1px solid #ddd;
      border-radius: 8px;
      font-size: 14px;
      transition: border-color 0.3s;
      box-sizing: border-box;
    }
    .register-container input:focus {
      border-color: #2196F3;
      outline: none;
    }
    .register-container .btn-register {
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
    .register-container .btn-register:hover {
      opacity: 0.9;
    }
    .register-container .error-msg {
      background: #fee;
      color: #e74c3c;
      padding: 10px 14px;
      border-radius: 8px;
      margin-bottom: 12px;
      font-size: 13px;
    }
    .register-container .success-msg {
      background: #efe;
      color: #27ae60;
      padding: 10px 14px;
      border-radius: 8px;
      margin-bottom: 12px;
      font-size: 13px;
    }
    .register-container .links {
      text-align: center;
      margin-top: 16px;
    }
    .register-container .links a {
      color: #2196F3;
      text-decoration: none;
    }
    .login-logo {
      text-align: center;
      margin-bottom: 15px;
    }
    .login-logo img {
      height: 55px;
    }
    .form-row {
      display: flex;
      gap: 12px;
    }
    .form-row .form-group {
      flex: 1;
    }
  </style>
</head>

<body style="background: #f5f7fb;">
  <div class="register-container">
    <div class="login-logo">
      <a href="index.php"><img src="./asset/img/logo.png" alt="Logo"></a>
    </div>
    <h2><i class="ti-user"></i> Đăng Ký Tài Khoản</h2>
    <?php
    if (!empty($txt_erro)) {
      echo '<div class="error-msg"><i class="ti-alert"></i> ' . $txt_erro . '</div>';
    }
    if (!empty($txt_success)) {
      echo '<div class="success-msg"><i class="ti-check"></i> ' . $txt_success . '</div>';
    }
    ?>
    <form name="registerForm" action="" method="POST">
      <div class="form-group">
        <label>Họ và tên <small style="color:red">*</small></label>
        <input type="text" name="hoten" placeholder="Nhập họ và tên đầy đủ" required value="<?php echo isset($hoten) ? htmlspecialchars($hoten) : ''; ?>">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Email <small style="color:red">*</small></label>
          <input type="email" name="email" placeholder="Email" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
        </div>
        <div class="form-group">
          <label>Số điện thoại <small style="color:red">*</small></label>
          <input type="tel" name="sdt" placeholder="Số điện thoại" required value="<?php echo isset($sdt) ? htmlspecialchars($sdt) : ''; ?>">
        </div>
      </div>
      <div class="form-group">
        <label>Tên đăng nhập <small style="color:red">*</small></label>
        <input type="text" name="username" placeholder="Nhập tên đăng nhập" required value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Mật khẩu <small style="color:red">*</small></label>
          <input type="password" name="password1" placeholder="Ít nhất 6 ký tự" required minlength="6">
        </div>
        <div class="form-group">
          <label>Nhập lại mật khẩu <small style="color:red">*</small></label>
          <input type="password" name="password2" placeholder="Nhập lại mật khẩu" required minlength="6">
        </div>
      </div>
      <button type="submit" name="dangky" class="btn-register">Đăng Ký</button>
    </form>
    <div class="links">
      <p>Đã có tài khoản? <a href="login.php">Đăng nhập</a></p>
      <p><a href="index.php"><i class="ti-arrow-left"></i> Về trang chủ</a></p>
    </div>
  </div>
</body>

</html>