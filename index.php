<?php
session_start();
require_once __DIR__ . '/app/controllers/admin/BacsiController.php';
$bacsi = new BacsiController();
$kqBS = $bacsi->DSBSUSER();
if ($kqBS) {
    while ($bs = mysqli_fetch_assoc($kqBS)) {
        $rowBS[] = $bs;
    }
}

require_once __DIR__ . '/app/controllers/admin/ChuyenkhoaController.php';
$chuyenkhoa = new ChuyenkhoaController();
$kqCK = $chuyenkhoa->DSCKUSER();
if ($kqCK) {
    while ($ck = mysqli_fetch_assoc($kqCK)) {
        $rowCK[] = $ck;
    }
}

require_once __DIR__ . '/app/controllers/admin/DichvuController.php';
$dichvu = new DichvuController();
$kqDV = $dichvu->DSDVUSER();
if ($kqDV) {
    while ($dv = mysqli_fetch_assoc($kqDV)) { //lấy toàn bộ dữ liệu kq truy vấn
        $rowDV[] = $dv; // Thêm từng dòng dữ liệu vào mảng $rowDV
    }
}

?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lịch khám bệnh viện A Thái Nguyên</title>
    <link rel="icon" href="./assets/img/logo-title-viena.png" type="image/png">
    <meta name="description" content="Hệ thống đặt lịch khám bệnh trực tuyến Bệnh viện A Thái Nguyên. Đặt khám nhanh chóng, tiện lợi.">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- AOS Library cho hiệu ứng scroll -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="./assets/main.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="./assets/chatbot.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="./assets/icon/themify-icons-font/themify-icons/themify-icons.css">
</head>

<body>
    <div class="main">
        <div class="header">
            <div class="header-top">
                <div class="chirld">
                    <i class="ti-headphone-alt"></i>
                    <b> HOTLINE: </b>
                    <b id="number">0208.3846112</b>
                </div>

                <div class="chirld">
                    <i class="ti-clipboard"></i>
                    <a href="#booking">
                        <b id="text"> Đặt lịch khám </b>
                    </a>
                </div>
            </div>
            <div class="header-mid">
                <div class="logo"><a href=""><img src="./assets/img/logo.png" alt="Logo Bệnh viện A"></a></div>
                <button class="menu-toggle" onclick="this.nextElementSibling.classList.toggle('active')"><i class="ti-menu"></i></button>
                <div class="nav">
                    <li>
                        <i class="ti-home"></i>
                        <a href="#">Trang chủ</a>
                    </li>
                    <li>
                        <i class="ti-user"></i>
                        <a href="#" onclick="location.replace('./views/customer/bacsi.php')">Bác sĩ</a>
                    </li>
                    <li>
                        <i class="ti-bookmark-alt"></i>
                        <a href="#" onclick="location.replace('./views/customer/chuyenkhoa.php')">Chuyên khoa </a>
                    </li>
                    <li>
                        <i class="ti-archive"></i>
                        <a href="#" onclick="location.replace('./views/customer/dichvu.php')">Dịch vụ</a>
                    </li>
                    <li>
                        <i class="ti-list"></i>
                        <a href="" target="_parent">
                            Khác
                        </a>
                        <ul class="subnav">
                            <?php
                            if (isset($_SESSION['username']) && $_SESSION['username'] != "" && isset($_SESSION['role']) && $_SESSION['role'] == 1) {
                                echo '<li><a href="./views/customer/profile.php"> Xem tài khoản</a></li>';
                                echo '<li><a href="./views/customer/profile.php"> Phiếu khám</a></li>';
                                echo '<li><a href="logout.php" onclick="return confirmLogout()"> Đăng xuất</a></li>';
                            } else {
                            ?>
                                <li id="login">
                                    <!-- <i class="ti-user"></i> -->
                                    <a href="#" onclick="location.replace('login.php')">Đăng nhập</a>
                                </li>
                                <li id="register">
                                    <!-- <i class="ti-user"></i> -->
                                    <a href="#" onclick="location.replace('register.php')">Đăng kí</a>
                                </li>
                            <?php } ?>


                        </ul>
                    </li>
                </div>
            </div>
        </div>
        <div class="slider-body" data-aos="fade-up">
            <div class="slider">
                <div class="image">
                    <div class="slider">
                        <img id="slide" src="./assets/img/img1.png" alt="Slide image" />
                    </div>
                </div>
            </div>
        </div>

        <div class="doctor-container" data-aos="fade-up" data-aos-delay="100">
            <div class="container-doc">
                <?php
                $i = 0;
                if (isset($rowBS)) {
                    foreach ($rowBS as $bs) {
                        if ($i >= 6) break; // Dừng vòng lặp sau khi đã hiển thị 6 bác sĩ

                        if ($bs['machuyenkhoa']) {
                            $maCKBS = $bs['machuyenkhoa'];
                            $kqCKBS = $chuyenkhoa->TenCK($maCKBS);
                            $TenCKBS = mysqli_fetch_assoc($kqCKBS);
                        }
                ?>
                        <div class="box-doctor"
                            data-bacsi="<?php echo htmlspecialchars($bs['tenbacsi']); ?>"
                            data-mack="<?php echo htmlspecialchars($bs['machuyenkhoa']); ?>">

                            <div class="img-doc">
                                <?php
                                if (!empty($bs['avartar'])) {
                                    $image_data = base64_encode($bs['avartar']);
                                    echo '<img src="data:image/jpeg;base64,' . htmlspecialchars($image_data) . '" alt="Ảnh bác sĩ">';
                                } else {
                                    echo '<p>Ảnh không tồn tại.</p>';
                                }
                                ?>
                            </div>

                            <div class="name-doc">
                                <?php echo htmlspecialchars($bs['tenbacsi']); ?>
                            </div>

                            <div class="chyenkhoa-doc">
                                <?php echo htmlspecialchars($TenCKBS['tenchuyenkhoa'] ?? ''); ?>
                            </div>

                            <div class="booking-now" style="border-top: 1px solid #eee; margin-top: 15px; padding-top: 15px;">
                                <a href="./views/customer/chitiet_bacsi.php?id=<?php echo urlencode($bs['mabacsi']) ?>" style="text-decoration: none; font-weight: bold; font-size: 20px; color: #2196F3; display: flex; justify-content: space-between; align-items: center; width: 100%;">
                                    <span>Đặt lịch ngay</span>
                                    <i class="ti-arrow-right" style="font-size: 18px;"></i>
                                </a>
                            </div>
                        </div>
                <?php
                        $i++; // Tăng biến đếm sau mỗi lần hiển thị
                    }
                }
                ?>
            </div>

            <div><a href="./views/customer/bacsi.php">Xem thêm</a></div>
        </div>

        <div class="container-form-infor" id="booking" data-aos="fade-up" data-aos-delay="200">
            <div class="row-body">
                <div class="col-75">
                    <div class="text-justify">
                        <h2 class="upper-case">Đặt lịch khám</h2>
                    </div>
                    <?php
                    $role = isset($_SESSION['role']) ? $_SESSION['role'] : null;
                    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
                    ?>
                    <script>
                        const userRole = <?php echo json_encode($role); ?>;
                    </script>
                    <form action="./views/admin/phieukham/them.php" id="form-dk" method="POST">
                        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                        <div class="row">
                            <div class="col-row-32">
                                <div class="form-group">
                                    <label for="">Ngày khám <small>*</small></label>
                                    <input type="date" name="ngaykham" id="ngaykham" min="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                            </div>
                            <div class="col-row-32">
                                <div class="form-group">
                                    <label for="">Khung giờ <small>*</small></label>
                                    <select name="khunggio" id="khunggio" required>
                                        <option value="">-- Vui lòng chọn ngày và bác sĩ --</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-row-32">
                                <div class="form-group">
                                    <label for="">Họ và tên <small>*</small></label>
                                    <input type="text" name="hoten" placeholder="Họ và tên" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-row-32">
                                <div class="form-group">
                                    <label for="">Email <small>*</small></label>
                                    <input type="email" name="email" placeholder="Email" required>
                                </div>
                            </div>
                            <div class="col-row-32">
                                <div class="form-group">
                                    <label for="">Số điện thoại <small>*</small></label>
                                    <input type="text" name="sdt" placeholder="Số điện thoại" required>
                                </div>
                            </div>
                            <div class="col-row-32">
                                <div class="form-group">
                                    <label for="">Chuyên khoa</label>
                                    <select name="chuyenkhoa" id="chuyenkhoa">
                                        <option value="">Chọn chuyên khoa</option>
                                        <?php if (isset($rowCK)) { foreach ($rowCK as $ck) { ?>
                                            <option value="<?php echo $ck['machuyenkhoa']; ?>">
                                                <?php echo $ck['tenchuyenkhoa']; ?>
                                            </option>
                                        <?php } } ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-row-32">
                                <div class="form-group">
                                    <label for="">Bác sĩ</label>
                                    <select name="bacsi" id="bacsi" required>
                                        <option value="">Chọn bác sĩ</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-row-32">
                                <div class="form-group">
                                    <label for="">Dịch Vụ</label>
                                    <select name="dichvu" id="dichvu" required>
                                        <option value="">Chọn dịch vụ</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-row-32">
                                <div class="form-group">
                                    <label for="">Triệu chứng</label>
                                    <input type="text" name="mota" placeholder="Mô tả triệu chứng" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group-center center">
                                <button id="btn_booking" type="button" onclick="showConfirm()">
                                    <i class="ti-check-box"></i>
                                    Gửi thông tin đặt lịch
                                </button>
                            </div>
                        </div>
                    </form>
                    <div id="infoDisplay" style="display: none;">
                        <h3>Thông Tin Đã Đặt</h3>
                        <div id="displayContent"></div>
                    </div>
                </div>
                <div id="confirmBox" class="overlay">
                    <div class="popup">
                        <h3>Xác nhận thông tin đặt lịch</h3>
                        <div id="infoPreview"></div>
                        <div class="btn-click">
                            <button class="submit" onclick="submitForm()">Xác nhận gửi</button>
                            <button class="close" onclick="closeConfirm()">Hủy</button>
                        </div>
                    </div>
                </div>
                <script>
                    function showConfirm() {
                        if (userRole === "1" || userRole === 1) {
                            const form = document.getElementById('form-dk');
                            const data = {
                                ngaykham: form.ngaykham.value.trim(),
                                hoten: form.hoten.value.trim(),
                                email: form.email.value.trim(),
                                sdt: form.sdt.value.trim(),
                                khunggio: form.khunggio.value.trim(),
                                chuyenkhoa: form.chuyenkhoa.selectedIndex > -1 ? form.chuyenkhoa.options[form.chuyenkhoa.selectedIndex].text : '',
                                bacsi: form.bacsi.selectedIndex > -1 ? form.bacsi.options[form.bacsi.selectedIndex].text : '',
                                dichvu: form.dichvu.selectedIndex > 0 ? form.dichvu.options[form.dichvu.selectedIndex].text : '',
                                mota: form.mota.value.trim()
                            };

                            // Kiểm tra tất cả các trường bắt buộc
                            if (!data.ngaykham || !data.hoten || !data.email || !data.sdt || !data.khunggio || !data.chuyenkhoa || !data.bacsi || !data.dichvu || !data.mota) {
                                alert("Vui lòng điền đầy đủ tất cả các trường trước khi xác nhận!");
                                return;
                            }

                            // Hiển thị popup xác nhận
                            const preview = `
                                    <p><strong>Ngày khám:</strong> ${data.ngaykham}</p>
                                    <p><strong>Khung giờ:</strong> ${data.khunggio}</p>
                                    <p><strong>Họ tên:</strong> ${data.hoten}</p>
                                    <p><strong>Email:</strong> ${data.email}</p>
                                    <p><strong>SĐT:</strong> ${data.sdt}</p>
                                    <p><strong>Chuyên khoa:</strong> ${data.chuyenkhoa}</p>
                                    <p><strong>Bác sĩ:</strong> ${data.bacsi}</p>
                                    <p><strong>Dịch vụ:</strong> ${data.dichvu}</p>
                                    <p><strong>Triệu chứng:</strong> ${data.mota}</p>
                                `;
                            document.getElementById('infoPreview').innerHTML = preview;
                            document.getElementById('confirmBox').style.display = 'flex';

                        } else {
                            alert("Bạn cần đăng ký và đăng nhập để đặt lịch khám.");
                            window.location.href = "register.php";
                        }
                    }

                    function closeConfirm() {
                        document.getElementById('confirmBox').style.display = 'none';
                    }

                    function submitForm() {
                        document.getElementById('confirmBox').style.display = 'none';
                        document.getElementById('form-dk').submit();
                    }
                </script>

                <div class="col-25">
                    <div class="confirm box">
                        <h3><i class="ti-check-box"></i>Lịch hẹn mới xác nhận</h3>
                    </div>

                    <div class=" new-feed  box">
                        <h3><i class="ti-receipt"></i>Tin bài mới</h3>

                        <div class="form-new">
                            <img src="./assets/img/new-1.jpeg" alt="">
                            <a class="font-weight" href="#">
                                Lãnh đạo tỉnh thăm, động viên và chúc Tết tại Bệnh viện
                                <br>
                                <div class="time-newfeed"><i class="ti-notepad"></i>06/02/2024</div>
                            </a>
                        </div>
                        <div class="form-new">
                            <img src="./assets/img/new-2.jpeg" alt="">
                            <a class="font-weight" href="#">
                                Bệnh viện A tổ chức Hội nghị Tổng kết công tác bệnh viện năm 2023
                                <br>
                                <div class="time-newfeed"><i class="ti-notepad"></i>31/01/2024</div>
                            </a>
                        </div>
                        <div class="form-new">
                            <img src="./assets/img/new-3.png" alt="">
                            <a class="font-weight" href="#">
                                Báo cáo tự kiểm tra, đánh giá chất lượng Bệnh viện năm 2023
                                <br>
                                <div class="time-newfeed"><i class="ti-notepad"></i>30/01/2024</div>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="feed-back center" data-aos="zoom-in" data-aos-delay="300" style="margin: 80px 0;">
            <div class="box-feedback-cta">
                <h1 style="color: #2196F3; margin-bottom: 20px;">Bạn đã trải nghiệm dịch vụ?</h1>
                <p style="margin-bottom: 30px; color: #555;">Hãy cho chúng tôi biết cảm nhận của bạn để Bệnh viện A phục vụ tốt hơn.</p>
                <a href="./views/customer/feedback.php" class="btn-feedback-link"><i class="ti-pencil-alt"></i> Gửi Đánh Giá Ngay</a>
            </div>
        </div>
        <div id="foot" class="footer" data-aos="fade-up">
            <div class="row-footer text-while">
                <div class="col-30 ">
                    <div class="infor">
                        <img src="./assets/img/logo-bottom.png" alt="">
                        <p>Đường Quang Trung, Phường Thịnh Đán, TP Thái Nguyên, Thái Nguyên.</p>
                        <ul class="contact-footer">
                            <li class="chird-botton">
                                <i class="ti-headphone"></i>
                                <a href="#">0208.3846112</a>
                            </li>
                            <li class="chird-botton">
                                <i class="ti-email"></i>
                                <a href="#">hotro@benhviena.vn</a>
                            </li>
                        </ul>
                    </div>

                </div>

                <div class="col-30 box-list">
                    <h3 class="title">Menu</h3>
                    <ul class="list">
                        <li><a href="#">Trang chủ</a></li>
                        <li><a href="#">Giới thiệu</a></li>
                        <li><a href="#">Tin tức</a></li>
                        <li><a href="#">Tuyển dụng</a></li>
                        <li><a href="#">Sitemap</a></li>
                    </ul>
                </div>
                <div class="col-30 box-list">
                    <h3 class="title">Liên Kết</h3>
                    <ul class="list">
                        <li><a href="#">Bộ Y tế</a></li>
                        <li><a href="#">TT truyền thông GDSK TW</a></li>
                        <li><a href="#">Tổ chức Y tế thế giới</a></li>
                        <li><a href="#">Cục quản lý KCB</a></li>
                        <li><a href="#">Sở Y tế thái nguyên</a></li>
                    </ul>
                </div>
                <div class="col-30 box-list">
                    <h3 class="title">Đối Tác</h3>
                    <ul class="list">
                        <li><a href="#">Đại học Y Hà Nội</a></li>
                        <li><a href="#">Đại học Y Dược Thái Nguyên</a></li>
                    </ul>
                    <div id="map">
                        <a href="https://maps.app.goo.gl/Qomwtw9s64jRYvAz7">
                            <img src="./assets/img/map.jpg" alt="">
                        </a>
                    </div>
                </div>
            </div>
            <div class="footer-botton">
                <p>Copyright ©2024 - Bệnh viện A Thái Nguyên - Chịu trách nhiệm nội dung:
                    GĐBV BSCKII Hà Hải Bằng</p>
            </div>
        </div>
    </div>
    <script src="./assets/javascript/main_js.js?v=<?php echo time(); ?>"></script>
    <script src="./assets/javascript/chatbot.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Khởi tạo AOS
        AOS.init({
            duration: 800, // Thời gian chạy animation
            once: true,    // Chỉ chạy animation 1 lần khi cuộn xuống
            offset: 100    // Khoảng cách cuộn trước khi kích hoạt
        });

        function confirmLogout() {
            if (confirm("Bạn có chắc chắn muốn đăng xuất không?")) {
                window.location.href = "logout.php";
            }
        }
    </script>
</body>

</html>