<?php
require_once '../../app/controllers/admin/DichvuController.php';
$dichvu = new DichvuController();
$kqDV = $dichvu->DSDVUSER();
if ($kqDV) {
    while ($dv = mysqli_fetch_assoc($kqDV)) {
        $rowDV[] = $dv;
    }
}
require_once '../../app/controllers/admin/ChuyenkhoaController.php';
$chuyenkhoa = new ChuyenkhoaController();
$kqCK = $chuyenkhoa->DSCKUSER();
if ($kqCK) {
    while ($ck = mysqli_fetch_assoc($kqCK)) {
        $rowCK[] = $ck;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang dịch vụ </title>
    <link rel="icon" href="../../assets/img/logo-title-viena.png" type="image/png">
    <link rel="stylesheet" href="../../assets/main.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../assets/icon/themify-icons-font/themify-icons/themify-icons.css">
    <link rel="stylesheet" href="../../assets/dichvu.css?v=<?php echo time(); ?>">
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
                <a href="#booking">
                    <b id="text"> Đặt lịch khám </b>
                </a>
            </div>
        </div>
        <div class="header-mid">
            <div class="logo"><a href="../../index.php"><img src="../../assets/img/logo.png" alt="Logo"></a></div>
            <button class="menu-toggle" onclick="this.nextElementSibling.classList.toggle('active')"><i class="ti-menu"></i></button>
            <div class="nav">
                <li>
                    <i class="ti-home"></i>
                    <a href="#" onclick="location.replace('../../index.php')">Trang chủ</a>
                </li>
                <li>
                    <i class="ti-user"></i>
                    <a href="#" onclick="location.replace('bacsi.php')">Bác sĩ</a>
                </li>
                <li>
                    <i class="ti-bookmark-alt"></i>
                    <a href="#" onclick="location.replace('chuyenkhoa.php')">Chuyên khoa</a>
                </li>
                <li>
                    <i class="ti-archive"></i>
                    <a href="#">Dịch vụ</a>
                </li>
                <li>
                    <i class="ti-list"></i>
                    <a href="" target="_parent">
                        Khác
                    </a>
                    <ul class="subnav">
                        <li id="login">
                            <i class="ti-user"></i>
                            <a href="#" onclick="location.replace('../../login.php')">Đăng nhập</a>
                        </li>
                        <li id="register">
                            <i class="ti-user"></i>
                            <a href="#" onclick="location.replace('../../register.php')">Đăng kí</a>
                        </li>
                    </ul>
                </li>

            </div>
        </div>
    </div>
    <div class="container">
        <div class="title" style="margin-bottom: 40px;">
            <h1 style="color: #2196F3; font-weight: bold;">Bảng Giá Dịch Vụ Khám Chữa Bệnh</h1>
            <h3 style="color: #666;">Minh bạch, rõ ràng, chi phí hợp lý cho mọi khách hàng</h3>
        </div>
        
        <div class="services-wrapper" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
            <?php 
            // Nhóm các dịch vụ theo chuyên khoa trước để dễ bề hiển thị
            $dvByCK = [];
            foreach ($rowDV as $dv) {
                $dvByCK[$dv['machuyenkhoa']][] = $dv;
            }

            foreach ($rowCK as $ck) { 
                $maCK = $ck['machuyenkhoa'];
                // Nếu chuyên khoa này không có dịch vụ nào thì bỏ qua
                if (!isset($dvByCK[$maCK])) continue; 
                
                $services = $dvByCK[$maCK];
            ?>
            <div class="ck-section" style="margin-bottom: 40px; background: #fff; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow: hidden;">
                
                <!-- Tiêu đề chuyên khoa -->
                <div class="ck-header" style="background: #e3f2fd; padding: 15px 25px; border-left: 5px solid #2196F3; display: flex; align-items: center;">
                    <i class="ti-heart-broken" style="font-size: 24px; color: #1565c0; margin-right: 15px;"></i>
                    <h2 style="margin: 0; color: #1565c0; font-size: 22px;">Khoa <?php echo htmlspecialchars($ck['tenchuyenkhoa']); ?></h2>
                </div>
                
                <!-- Danh sách dịch vụ thuộc chuyên khoa -->
                <div class="grid_container_dv" style="padding: 25px; margin-top: 0; gap: 25px;">
                    <?php foreach ($services as $dv) { ?>
                        <div class="box-dv" style="border: 1px solid #e0e0e0; background: #fafafa; position: relative;">
                            <div class="ten-dv" style="color: #333; font-size: 18px; text-transform: uppercase;">
                                <?php echo htmlspecialchars($dv['tendichvu']); ?>
                            </div>

                            <div class="mota" style="font-size: 14px; min-height: 40px; line-height: 1.5;">
                                <?php echo htmlspecialchars($dv['mota']); ?>
                            </div>

                            <div class="chiphi" style="color: #e53935; font-size: 20px; font-weight: bold; margin-top: 15px;">
                                <?php echo is_numeric($dv['chiphi']) ? number_format($dv['chiphi'], 0, ',', '.') . ' VNĐ' : htmlspecialchars($dv['chiphi']); ?>
                            </div>
                            
                            <div class="booking-now" style="border-top: 1px dashed #ccc; align-items: center;">
                                <h4 style="margin: 0;">
                                    <a href="../../index.php?booking_ck=<?php echo urlencode($dv['machuyenkhoa']); ?>&booking_dv=<?php echo urlencode($dv['tendichvu']); ?>#booking" style="font-size: 15px; font-weight: bold; text-transform: uppercase; color: #2196F3; display: flex; align-items: center; gap: 8px;">
                                        Đặt lịch ngay <i class="ti-arrow-right"></i>
                                    </a>
                                </h4>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
    <div id="foot" class="footer">
        <div class="row-footer text-while">
            <div class="col-30 ">
                <div class="infor">
                    <img src="../../assets/img/logo-bottom.png" alt="">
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
                        <img src="../../assets/img/map.jpg" alt="">
                    </a>
                </div>
            </div>
        </div>
        <div class="footer-botton">
            <p>Copyright ©2024 - Bệnh viện A Thái Nguyên - Chịu trách nhiệm nội dung:
                GĐBV BSCKII Hà Hải Bằng</p>
        </div>
    </div>
</body>

</html>