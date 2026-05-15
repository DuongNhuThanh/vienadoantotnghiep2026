<?php
session_start();
// Kết nối database
$host = "localhost";
$username = "root";
$password = "";
$dbname = "dataviena";
$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = '';
$status = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hoten = $conn->real_escape_string($_POST['hoten']);
    $email = $conn->real_escape_string($_POST['email']);
    $danh_gia = (int)$_POST['danh_gia'];
    $noi_dung = $conn->real_escape_string($_POST['noi_dung']);

    $sql = "INSERT INTO feedback (hoten, email, danh_gia, noi_dung) VALUES ('$hoten', '$email', $danh_gia, '$noi_dung')";
    
    if ($conn->query($sql) === TRUE) {
        $status = 'success';
        $message = "Cảm ơn bạn đã gửi đánh giá! Chúng tôi rất trân trọng ý kiến của bạn.";
    } else {
        $status = 'error';
        $message = "Có lỗi xảy ra: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gửi Đánh Giá - Bệnh viện A Thái Nguyên</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/icon/themify-icons-font/themify-icons/themify-icons.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { 
            background: linear-gradient(135deg, #f0f8ff 0%, #d9ecff 100%); 
            min-height: 100vh; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            padding: 20px;
        }
        .feedback-container {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(0, 86, 179, 0.1);
            width: 100%;
            max-width: 600px;
            border: 1px solid rgba(255,255,255,0.5);
            text-align: center;
        }
        .logo-back {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .btn-back {
            text-decoration: none;
            color: #0056b3;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: 0.3s;
        }
        .btn-back:hover { color: #2196F3; transform: translateX(-3px); }
        h2 { color: #0056b3; margin-bottom: 10px; font-size: 28px; }
        p.subtitle { color: #555; margin-bottom: 30px; font-size: 15px; }

        .form-group { text-align: left; margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 8px; color: #333; font-size: 14px; }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #cce0ff;
            border-radius: 12px;
            background: rgba(255,255,255,0.9);
            font-size: 15px;
            transition: 0.3s;
        }
        .form-group input:focus, .form-group textarea:focus {
            outline: none;
            border-color: #2196F3;
            box-shadow: 0 0 0 4px rgba(33, 150, 243, 0.15);
        }
        
        /* Star Rating CSS */
        .rating-box { display: flex; flex-direction: row-reverse; justify-content: center; gap: 10px; margin-bottom: 25px;}
        .rating-box input { display: none; }
        .rating-box label { font-size: 35px; color: #ccc; cursor: pointer; transition: 0.2s; }
        .rating-box label:hover, .rating-box label:hover ~ label, .rating-box input:checked ~ label {
            color: #ffc107;
        }

        .btn-submit {
            background: linear-gradient(90deg, #2196F3, #0056b3);
            color: white;
            border: none;
            padding: 15px 40px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 30px;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(33, 150, 243, 0.3);
            transition: 0.3s;
            width: 100%;
            margin-top: 10px;
        }
        .btn-submit:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(33, 150, 243, 0.4); }

        .alert { padding: 15px; border-radius: 12px; margin-bottom: 20px; font-weight: 500; animation: fadeIn 0.5s;}
        .alert.success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert.error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 768px) {
            .feedback-container { padding: 25px 20px; }
            h2 { font-size: 24px; }
        }
    </style>
</head>
<body>

<div class="feedback-container">
    <div class="logo-back">
        <a href="../../index.php" class="btn-back"><i class="ti-arrow-left"></i> Về trang chủ</a>
        <img src="../../assets/img/logo.png" alt="Logo" height="40">
    </div>

    <h2>Đánh giá chất lượng</h2>
    <p class="subtitle">Ý kiến của bạn giúp chúng tôi cải thiện dịch vụ tốt hơn mỗi ngày.</p>

    <?php if ($message != ''): ?>
        <div class="alert <?php echo $status; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="rating-box">
            <input type="radio" id="star5" name="danh_gia" value="5" required />
            <label for="star5" title="5 sao">★</label>
            <input type="radio" id="star4" name="danh_gia" value="4" />
            <label for="star4" title="4 sao">★</label>
            <input type="radio" id="star3" name="danh_gia" value="3" />
            <label for="star3" title="3 sao">★</label>
            <input type="radio" id="star2" name="danh_gia" value="2" />
            <label for="star2" title="2 sao">★</label>
            <input type="radio" id="star1" name="danh_gia" value="1" />
            <label for="star1" title="1 sao">★</label>
        </div>

        <div class="form-group">
            <label for="hoten">Họ và tên của bạn *</label>
            <input type="text" id="hoten" name="hoten" placeholder="Nhập họ và tên..." required>
        </div>

        <div class="form-group">
            <label for="email">Email (tùy chọn)</label>
            <input type="email" id="email" name="email" placeholder="Nhập email...">
        </div>

        <div class="form-group">
            <label for="noi_dung">Nội dung đánh giá *</label>
            <textarea id="noi_dung" name="noi_dung" rows="4" placeholder="Chia sẻ trải nghiệm của bạn tại Bệnh viện A..." required></textarea>
        </div>

        <button type="submit" class="btn-submit">Gửi Đánh Giá</button>
    </form>
</div>

</body>
</html>
