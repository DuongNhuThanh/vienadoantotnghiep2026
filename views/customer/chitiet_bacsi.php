<?php
require_once '../../app/controllers/admin/BacsiController.php';
require_once '../../app/controllers/admin/ChuyenkhoaController.php';
require_once '../../app/controllers/admin/DichvuController.php';
require_once '../../app/controllers/admin/LichtrinhController.php';

$mabacsi = isset($_GET['id']) ? $_GET['id'] : 1; // Mặc định là 1 nếu không có truyền ID

$bacsiCtrl = new BacsiController();
$ckCtrl = new ChuyenkhoaController();
$dvCtrl = new DichvuController();
$ltCtrl = new LichtrinhController();

// Lấy thông tin bác sĩ
$kqBS = $bacsiCtrl->layBSTheoMa($mabacsi);
$bs = mysqli_fetch_assoc($kqBS);

if (!$bs) {
    echo "<h1>Không tìm thấy thông tin Bác sĩ!</h1>";
    exit();
}

// Lấy thông tin chuyên khoa
$maCK = $bs['machuyenkhoa'];
$kqCK = $ckCtrl->TenCK($maCK);
$ck = mysqli_fetch_assoc($kqCK);
$tenCK = $ck ? $ck['tenchuyenkhoa'] : 'Không rõ';

// Lấy danh sách dịch vụ theo chuyên khoa
$kqDV = $dvCtrl->DSDVTheoChuyenKhoa($maCK);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết Bác sĩ - <?php echo htmlspecialchars($bs['tenbacsi']); ?></title>
    <link rel="icon" href="../../assets/img/logo-title-viena.png" type="image/png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/main.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../../assets/icon/themify-icons-font/themify-icons/themify-icons.css">
    <style>
        body { background-color: #f5f5f5; }
        .container-doc-profile {
            max-width: 1200px;
            margin: 40px auto;
            display: flex;
            gap: 30px;
            font-family: 'Inter', sans-serif;
        }
        .col-left {
            flex: 6.5;
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .col-right {
            flex: 3.5;
        }
        .doc-header {
            display: flex;
            gap: 25px;
            border-bottom: 1px solid #eee;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .doc-avatar img {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #2196F3;
        }
        .doc-info h1 { margin: 0 0 10px 0; font-size: 24px; color: #333; }
        .doc-info p { margin: 5px 0; color: #555; font-size: 15px; }
        .doc-info .highlight { font-weight: 600; color: #2196F3; }
        
        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin: 25px 0 15px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .section-title i { color: #2196F3; }
        
        .note-box {
            background: #fff8e1;
            border-left: 4px solid #ffb300;
            padding: 15px;
            border-radius: 4px;
            color: #d84315;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .text-content {
            font-size: 15px;
            line-height: 1.8;
            color: #444;
        }
        .tag-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .tag {
            background: #e3f2fd;
            color: #1976d2;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        
        /* Bảng đặt khám bên phải */
        .booking-widget {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            position: sticky;
            top: 20px;
        }
        .widget-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
            text-align: center;
            color: #333;
        }
        .date-selector {
            margin-bottom: 20px;
        }
        .date-selector select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            cursor: pointer;
        }
        .slots-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 15px;
        }
        .slot-btn {
            background: #f0f7ff;
            border: 1px solid #bbdefb;
            color: #1976d2;
            padding: 10px 5px;
            text-align: center;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.3s;
        }
        .slot-btn:hover {
            background: #2196F3;
            color: #fff;
        }
        .slot-btn.disabled {
            background: #f5f5f5;
            color: #aaa;
            border-color: #ddd;
            cursor: not-allowed;
            text-decoration: line-through;
        }
        .slot-btn.disabled:hover {
            background: #f5f5f5;
            color: #aaa;
        }
        .btn-confirm {
            display: block;
            width: 100%;
            padding: 15px;
            background: #4CAF50;
            color: white;
            text-align: center;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            margin-top: 25px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-confirm:hover { background: #45a049; }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="header-top">
            <div class="chirld"><i class="ti-headphone-alt"></i> <b> HOTLINE: </b> <b id="number">0208.3846112</b></div>
            <div class="chirld"><i class="ti-clipboard"></i> <a href="../../index.php#booking"><b id="text"> Đặt lịch khám </b></a></div>
        </div>
        <div class="header-mid">
            <div class="logo"><a href="../../index.php"><img src="../../assets/img/logo.png" alt=""></a></div>
            <button class="menu-toggle" onclick="this.nextElementSibling.classList.toggle('active')"><i class="ti-menu"></i></button>
            <div class="nav">
                <li><i class="ti-home"></i><a href="../../index.php">Trang chủ</a></li>
                <li><i class="ti-user"></i><a href="bacsi.php">Bác sĩ</a></li>
                <li><i class="ti-bookmark-alt"></i><a href="chuyenkhoa.php">Chuyên khoa</a></li>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container-doc-profile">
        <!-- Cột Trái: Thông tin -->
        <div class="col-left">
            <div class="doc-header">
                <div class="doc-avatar">
                    <?php if (!empty($bs['avartar'])): ?>
                        <img src="data:image/jpeg;base64,<?php echo base64_encode($bs['avartar']); ?>" alt="Avatar">
                    <?php else: ?>
                        <img src="../../assets/img/default-avatar.png" alt="Avatar">
                    <?php endif; ?>
                </div>
                <div class="doc-info">
                    <h1><?php echo htmlspecialchars($bs['tenbacsi']); ?></h1>
                    <p><i class="ti-time"></i> <span class="highlight"><?php echo isset($bs['sonam_kinhnghiem']) ? htmlspecialchars($bs['sonam_kinhnghiem']) : 'Nhiều'; ?> năm kinh nghiệm</span></p>
                    <p><i class="ti-target"></i> Chuyên khoa: <b><?php echo htmlspecialchars($tenCK); ?></b></p>
                    <p><i class="ti-medall"></i> Chức vụ: <?php echo htmlspecialchars($bs['chucvi']); ?></p>
                    <p><i class="ti-location-pin"></i> Nơi công tác: <?php echo isset($bs['noicongtac']) ? htmlspecialchars($bs['noicongtac']) : 'Bệnh viện A'; ?></p>
                </div>
            </div>

            <?php if (!empty($bs['luuy'])): ?>
            <div class="note-box">
                <b><i class="ti-bell"></i> LƯU Ý:</b><br>
                <?php echo nl2br(htmlspecialchars($bs['luuy'])); ?>
            </div>
            <?php endif; ?>

            <div class="section-title"><i class="ti-info-alt"></i> Giới thiệu</div>
            <div class="text-content">
                <?php echo isset($bs['gioithieu']) ? $bs['gioithieu'] : 'Chưa có thông tin giới thiệu.'; ?>
            </div>

            <div class="section-title"><i class="ti-heart-broken"></i> Chuyên khám</div>
            <div class="tag-list">
                <?php 
                if (!empty($bs['chuyenkham'])) {
                    $tags = explode(',', $bs['chuyenkham']);
                    foreach($tags as $tag) {
                        echo '<span class="tag">'.trim($tag).'</span>';
                    }
                } else {
                    echo '<span>Đang cập nhật</span>';
                }
                ?>
            </div>

            <div class="section-title"><i class="ti-map-alt"></i> Địa chỉ khám</div>
            <div class="text-content">
                <?php echo isset($bs['diachi_kham']) ? htmlspecialchars($bs['diachi_kham']) : 'Đang cập nhật'; ?>
            </div>

            <div class="section-title"><i class="ti-book"></i> Quá trình đào tạo</div>
            <div class="text-content">
                <?php echo isset($bs['quatrinh_daotao']) ? $bs['quatrinh_daotao'] : 'Đang cập nhật'; ?>
            </div>

            <div class="section-title"><i class="ti-briefcase"></i> Kinh nghiệm làm việc</div>
            <div class="text-content">
                <?php echo isset($bs['kinhnghiem_lamviec']) ? $bs['kinhnghiem_lamviec'] : 'Đang cập nhật'; ?>
            </div>
        </div>

        <!-- Cột Phải: Form Đặt Khám -->
        <div class="col-right">
            <div class="booking-widget">
                <div class="widget-title"><i class="ti-calendar"></i> Đặt khám nhanh</div>
                
                <div class="date-selector">
                    <select id="select-date">
                        <?php 
                        // Lấy lịch trình thực tế thông qua Controller (Chuẩn MVC)
                        $kqLT = $ltCtrl->NgayKhamCuaBacSi($mabacsi);
                        
                        if ($kqLT && mysqli_num_rows($kqLT) > 0) {
                            while ($rowLT = mysqli_fetch_assoc($kqLT)) {
                                $date = $rowLT['ngay'];
                                $displayDate = date('d/m/Y', strtotime($date));
                                $dayOfWeek = date('N', strtotime($date));
                                $thu = ['Chủ nhật', 'Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7'][$dayOfWeek];
                                echo "<option value='$date'>$thu - $displayDate</option>";
                            }
                        } else {
                            // Nếu không có lịch trình nào thì thông báo
                            echo "<option value=''>-- Bác sĩ chưa có lịch --</option>";
                        }
                        ?>
                    </select>
                </div>
                
                <p style="font-size: 14px; font-weight: 500; margin-bottom: 10px;">Chọn giờ khám (Click để chọn)</p>
                
                <h5 style="margin-top:15px; color:#555;">Buổi sáng</h5>
                <div class="slots-grid" id="slots-sang">
                    <p style="grid-column: 1 / -1; font-size: 13px; color: #888;">Đang tải...</p>
                </div>

                <h5 style="margin-top:15px; color:#555;">Buổi chiều</h5>
                <div class="slots-grid" id="slots-chieu">
                    <p style="grid-column: 1 / -1; font-size: 13px; color: #888;">Đang tải...</p>
                </div>
                
                <form action="../../index.php" method="GET" id="fast-booking-form">
                    <div class="date-selector" style="margin-top: 20px;">
                        <p style="font-size: 14px; font-weight: 500; margin-bottom: 10px;">Dịch vụ khám</p>
                        <select name="booking_dv" required>
                            <option value="">-- Chọn dịch vụ --</option>
                            <?php 
                            if ($kqDV) {
                                while ($dv = mysqli_fetch_assoc($kqDV)) {
                                    echo "<option value='" . htmlspecialchars($dv['tendichvu']) . "'>" . htmlspecialchars($dv['tendichvu']) . "</option>";
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <input type="hidden" name="booking_bs" value="<?php echo htmlspecialchars($bs['tenbacsi']); ?>">
                    <input type="hidden" name="booking_ck" value="<?php echo htmlspecialchars($bs['machuyenkhoa']); ?>">
                    <input type="hidden" name="booking_date" id="input_date" value="">
                    <input type="hidden" name="booking_time" id="input_time" value="">
                    
                    <button type="submit" class="btn-confirm" id="btn-submit" disabled style="opacity: 0.5;">
                        Tiếp tục đặt khám
                    </button>
                </form>
                <p style="font-size: 13px; color: #888; text-align: center; margin-top: 15px;">
                    <i class="ti-shield"></i> Lịch của bạn sẽ được khóa tạm thời
                </p>
            </div>
        </div>
    </div>

    <!-- Footer rút gọn -->
    <div class="footer-botton" style="background: #2196F3; color: #fff; text-align: center; padding: 15px; margin-top: 50px;">
        <p>Copyright ©2024 - Bệnh viện A Thái Nguyên</p>
    </div>

    <script>
        const dateSelect = document.getElementById('select-date');
        const slotsSang = document.getElementById('slots-sang');
        const slotsChieu = document.getElementById('slots-chieu');
        const inputDate = document.getElementById('input_date');
        const inputTime = document.getElementById('input_time');
        const btnSubmit = document.getElementById('btn-submit');
        
        const bacsiName = "<?php echo htmlspecialchars($bs['tenbacsi']); ?>";

        function createSlotButton(slot, isBooked) {
            const btn = document.createElement('div');
            btn.className = `slot-btn ${isBooked ? 'disabled' : ''}`;
            btn.innerText = slot;
            
            if (!isBooked) {
                btn.onclick = function() {
                    // Reset active state
                    document.querySelectorAll('.slot-btn').forEach(b => {
                        if (!b.classList.contains('disabled')) {
                            b.style.background = '#f0f7ff';
                            b.style.color = '#1976d2';
                        }
                    });
                    // Set active
                    this.style.background = '#2196F3';
                    this.style.color = '#fff';
                    
                    // Gán value cho form
                    inputTime.value = slot;
                    btnSubmit.disabled = false;
                    btnSubmit.style.opacity = 1;
                };
            }
            return btn;
        }

        function loadSlots() {
            if (!dateSelect || !dateSelect.value) return;
            
            const selectedDate = dateSelect.value;
            inputDate.value = selectedDate;
            
            slotsSang.innerHTML = '<p style="grid-column: 1 / -1; font-size: 13px; color: #888;">Đang tải...</p>';
            slotsChieu.innerHTML = '<p style="grid-column: 1 / -1; font-size: 13px; color: #888;">Đang tải...</p>';
            
            fetch("../../admin/ajax/ajax_check_slots.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `ngaykham=${selectedDate}&bacsi=${encodeURIComponent(bacsiName)}`
            })
            .then(res => res.json())
            .then(data => {
                slotsSang.innerHTML = '';
                slotsChieu.innerHTML = '';
                
                const bookedSlots = data.booked || [];
                const casang = data.casang || [];
                const cachieu = data.cachieu || [];

                if (casang.length === 0) {
                    slotsSang.innerHTML = '<p style="grid-column: 1 / -1; font-size: 13px; color: #888;">Không có lịch buổi sáng</p>';
                } else {
                    casang.forEach(slot => {
                        const isBooked = bookedSlots.includes(slot);
                        slotsSang.appendChild(createSlotButton(slot, isBooked));
                    });
                }

                if (cachieu.length === 0) {
                    slotsChieu.innerHTML = '<p style="grid-column: 1 / -1; font-size: 13px; color: #888;">Không có lịch buổi chiều</p>';
                } else {
                    cachieu.forEach(slot => {
                        const isBooked = bookedSlots.includes(slot);
                        slotsChieu.appendChild(createSlotButton(slot, isBooked));
                    });
                }
            })
            .catch(err => {
                console.error("Lỗi khi tải lịch:", err);
                slotsSang.innerHTML = '<p style="grid-column: 1 / -1; font-size: 13px; color: red;">Lỗi kết nối máy chủ</p>';
                slotsChieu.innerHTML = '';
            });
        }

        if (dateSelect) {
            dateSelect.addEventListener('change', loadSlots);
            loadSlots(); // Init lần đầu
        }
    </script>
</body>
</html>
