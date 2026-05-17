<!-- Dashboard Admin -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<style>
    .stat-card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); text-align: center; transition: transform 0.3s; }
    .stat-card:hover { transform: translateY(-3px); }
    .stat-card .number { font-size: 36px; font-weight: 700; }
    .stat-card .label { color: #666; font-size: 14px; margin-top: 5px; }
    .stat-card.primary .number { color: #2196F3; }
    .stat-card.warning .number { color: #ff9800; }
    .stat-card.success .number { color: #4caf50; }
    .stat-card.danger .number { color: #f44336; }
    .stat-card.info .number { color: #00bcd4; }
    .chart-card { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); margin-top: 20px; }
    .chart-card h5 { color: #333; margin-bottom: 15px; }
</style>

<?php
$pkCtrl = new PhieukhamController();
$bsCtrl = new BacsiController();
$userCtrl = new UserController();

// Đếm thống kê
$totalPK = mysqli_fetch_assoc($pkCtrl->demPK())['total'] ?? 0;
$totalCho = mysqli_fetch_assoc($pkCtrl->demPKTheoTrangThai('cho_xac_nhan'))['total'] ?? 0;
$totalDaKham = mysqli_fetch_assoc($pkCtrl->demPKTheoTrangThai('da_kham'))['total'] ?? 0;
$totalQuaHan = mysqli_fetch_assoc($pkCtrl->demPKTheoTrangThai('qua_han'))['total'] ?? 0;
$totalBS = mysqli_fetch_assoc($bsCtrl->demBS())['total'] ?? 0;
$totalUser = mysqli_fetch_assoc($userCtrl->demUser())['total'] ?? 0;

// Thống kê theo tháng
$kqThang = $pkCtrl->thongKeTheoThang();
$thangData = [];
$soluongData = [];
while ($row = mysqli_fetch_assoc($kqThang)) {
    $thangData[] = 'Tháng ' . $row['thang'];
    $soluongData[] = (int)$row['soluong'];
}

// Top bác sĩ
$kqTopBS = $pkCtrl->topBacSi();
$topBSNames = [];
$topBSCounts = [];
while ($row = mysqli_fetch_assoc($kqTopBS)) {
    $topBSNames[] = $row['bacsi'];
    $topBSCounts[] = (int)$row['soluong'];
}
?>

<div class="container-fluid mt-3">
    <h3 class="mb-4"><i class="ti-dashboard"></i> Dashboard Tổng quan</h3>
    
    <!-- Thống kê tổng -->
    <div class="row g-3 mb-4">
        <div class="col-md-2">
            <div class="stat-card primary">
                <div class="number"><?php echo $totalPK; ?></div>
                <div class="label">📋 Tổng phiếu khám</div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="stat-card warning">
                <div class="number"><?php echo $totalCho; ?></div>
                <div class="label">⏳ Chờ xác nhận</div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="stat-card success">
                <div class="number"><?php echo $totalDaKham; ?></div>
                <div class="label">✅ Đã xác nhận</div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="stat-card danger">
                <div class="number"><?php echo $totalQuaHan; ?></div>
                <div class="label">❌ Quá hạn</div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="stat-card info">
                <div class="number"><?php echo $totalBS; ?></div>
                <div class="label">👨‍⚕️ Bác sĩ</div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="stat-card primary">
                <div class="number"><?php echo $totalUser; ?></div>
                <div class="label">👤 Người dùng</div>
            </div>
        </div>
    </div>

    <!-- Biểu đồ -->
    <div class="row">
        <div class="col-md-7">
            <div class="chart-card">
                <h5><i class="ti-bar-chart"></i> Số lượng đặt khám theo tháng</h5>
                <canvas id="chartThang" height="250"></canvas>
            </div>
        </div>
        <div class="col-md-5">
            <div class="chart-card">
                <h5><i class="ti-star"></i> Top bác sĩ được đặt lịch nhiều nhất</h5>
                <canvas id="chartTopBS" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
// Biểu đồ cột - Theo tháng
new Chart(document.getElementById('chartThang'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($thangData); ?>,
        datasets: [{
            label: 'Số phiếu khám',
            data: <?php echo json_encode($soluongData); ?>,
            backgroundColor: 'rgba(33, 150, 243, 0.7)',
            borderColor: '#2196F3',
            borderWidth: 1,
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});

// Biểu đồ tròn - Top bác sĩ
new Chart(document.getElementById('chartTopBS'), {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode($topBSNames); ?>,
        datasets: [{
            data: <?php echo json_encode($topBSCounts); ?>,
            backgroundColor: ['#2196F3', '#4caf50', '#ff9800', '#e91e63', '#9c27b0'],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});
</script>
