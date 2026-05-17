<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<style>
    /* Premium Glassmorphism Stylesheet */
    :root {
        --glass-bg: rgba(255, 255, 255, 0.65);
        --glass-border: rgba(255, 255, 255, 0.4);
        --glass-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.08);
        --glass-blur: blur(12px) saturate(180%);
    }

    .glass-container {
        padding: 24px;
        background: var(--glass-bg);
        backdrop-filter: var(--glass-blur);
        -webkit-backdrop-filter: var(--glass-blur);
        border: 1px solid var(--glass-border);
        border-radius: 20px;
        box-shadow: var(--glass-shadow);
        transition: all 0.3s ease;
        margin-top: 15px;
    }

    .glass-card {
        padding: 20px;
        background: rgba(255, 255, 255, 0.55);
        backdrop-filter: var(--glass-blur);
        -webkit-backdrop-filter: var(--glass-blur);
        border: 1px solid var(--glass-border);
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .glass-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 100%; height: 5px;
    }

    .glass-card.all::before { background: linear-gradient(90deg, #2196F3, #00BCD4); }
    .glass-card.zalo::before { background: linear-gradient(90deg, #0d6efd, #0dcaf0); }
    .glass-card.sms::before { background: linear-gradient(90deg, #20c997, #198754); }

    .glass-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(31, 38, 135, 0.12);
    }

    .glass-card .number {
        font-size: 38px;
        font-weight: 800;
        margin-top: 5px;
        background: linear-gradient(45deg, #1565C0, #00838F);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .glass-card.zalo .number { background: linear-gradient(45deg, #0d6efd, #0a58ca); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .glass-card.sms .number { background: linear-gradient(45deg, #198754, #146c43); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

    .glass-card .label {
        color: #555;
        font-size: 13px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.8px;
    }

    /* Channels & badges style */
    .badge-zalo {
        background: rgba(13, 110, 253, 0.12);
        color: #0d6efd;
        border: 1px solid rgba(13, 110, 253, 0.25);
        font-weight: 700;
        border-radius: 30px;
        padding: 5px 12px;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .badge-sms {
        background: rgba(32, 201, 151, 0.12);
        color: #198754;
        border: 1px solid rgba(32, 201, 151, 0.25);
        font-weight: 700;
        border-radius: 30px;
        padding: 5px 12px;
        font-size: 12px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .status-success {
        background: rgba(25, 135, 84, 0.1);
        color: #198754;
        border: 1px solid rgba(25, 135, 84, 0.2);
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 12px;
    }

    /* Table styling */
    .glass-table {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid var(--glass-border);
        box-shadow: 0 4px 12px rgba(0,0,0,0.02);
    }

    .glass-table th {
        background: rgba(227, 242, 253, 0.6) !important;
        color: #1565c0 !important;
        font-weight: 700 !important;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: 0.5px;
        padding: 15px !important;
    }

    .glass-table td {
        padding: 16px 15px !important;
        background: rgba(255, 255, 255, 0.45) !important;
        border-bottom: 1px solid rgba(0,0,0,0.04) !important;
        vertical-align: middle;
    }

    .glass-table tr:hover td {
        background: rgba(255, 255, 255, 0.85) !important;
    }

    /* Filter Panel */
    .filter-panel {
        background: rgba(255, 255, 255, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.5);
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 20px;
    }

    .btn-filter {
        border-radius: 20px;
        padding: 6px 16px;
        font-weight: 600;
        font-size: 13px;
        transition: all 0.2s ease;
        border: 1px solid transparent;
    }

    .btn-filter.active {
        background-color: #2196F3 !important;
        color: #fff !important;
        box-shadow: 0 4px 10px rgba(33, 150, 243, 0.3);
    }

    .search-box {
        border-radius: 30px;
        padding: 8px 20px;
        border: 1px solid rgba(0,0,0,0.15);
        background: rgba(255,255,255,0.7);
        font-size: 14px;
        transition: all 0.3s;
    }

    .search-box:focus {
        background: #fff;
        border-color: #2196F3;
        box-shadow: 0 0 0 3px rgba(33,150,243,0.15);
        outline: none;
    }

    .noidung-preview {
        max-width: 550px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        cursor: pointer;
        color: #555;
        font-size: 13.5px;
    }
</style>

<div class="container-fluid glass-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-0 text-primary fw-bold"><i class="ti-bell"></i> Nhật Ký Gửi Tin Thông Báo</h3>
            <p class="text-muted mb-0 mt-1" style="font-size:13.5px;">Theo dõi và kiểm toán các tin nhắn chăm sóc bệnh nhân tự động gửi qua Zalo và SMS.</p>
        </div>
    </div>

    <!-- Quick Stats Grid (Optimized 3-Column Layout) -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="glass-card all">
                <div class="number"><?php echo $totalAll; ?></div>
                <div class="label">Tổng thông báo</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card zalo">
                <div class="number"><?php echo $totalZalo; ?></div>
                <div class="label">💬 Zalo ZNS</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card sms">
                <div class="number"><?php echo $totalSMS; ?></div>
                <div class="label">📱 Tin nhắn SMS</div>
            </div>
        </div>
    </div>

    <!-- Interactive Filters -->
    <div class="filter-panel d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex gap-2">
            <button class="btn btn-light btn-filter active" onclick="filterChannel('Tất cả', this)">Tất cả</button>
            <button class="btn btn-light btn-filter" onclick="filterChannel('Zalo ZNS', this)">Zalo ZNS</button>
            <button class="btn btn-light btn-filter" onclick="filterChannel('SMS', this)">SMS</button>
        </div>
        <div style="min-width: 300px;">
            <input type="text" id="searchInput" class="form-control search-box" placeholder="🔍 Tìm theo Tên hoặc Số điện thoại..." onkeyup="searchLogs()">
        </div>
    </div>

    <!-- Table Logs -->
    <div class="table-responsive">
        <table class="table glass-table align-middle">
            <thead>
                <tr>
                    <th style="width: 100px;">Mã Phiếu</th>
                    <th style="width: 180px;">Người Nhận</th>
                    <th style="width: 180px;">Kênh Truyền</th>
                    <th>Nội Dung Chi Tiết</th>
                    <th style="width: 120px; text-align: center;">Trạng Thế</th>
                    <th style="width: 160px;">Thời Gian Gửi</th>
                </tr>
            </thead>
            <tbody id="logsTableBody">
                <?php if ($kq && mysqli_num_rows($kq) > 0) { 
                    while ($row = mysqli_fetch_assoc($kq)) { 
                        $loaihinh = $row['loaihinh'];
                ?>
                    <tr class="log-row" data-channel="<?php echo htmlspecialchars($loaihinh); ?>">
                        <td class="fw-bold text-primary">#<?php echo $row['maphieu']; ?></td>
                        <td>
                            <div class="fw-semibold text-dark"><?php echo htmlspecialchars($row['nguoigiaotiep']); ?></div>
                            <div class="text-muted" style="font-size:12px;"><?php echo htmlspecialchars($row['sdt_email']); ?></div>
                        </td>
                        <td>
                            <?php if ($loaihinh == 'Zalo ZNS') { ?>
                                <span class="badge-zalo"><i class="ti-comment-alt"></i> Zalo ZNS</span>
                            <?php } else { ?>
                                <span class="badge-sms"><i class="ti-mobile"></i> SMS</span>
                            <?php } ?>
                        </td>
                        <td>
                            <div class="noidung-preview" onclick="showFullContent(this)" title="Bấm vào để xem nội dung đầy đủ">
                                <?php echo htmlspecialchars($row['noidung']); ?>
                            </div>
                            <div class="d-none full-content"><?php echo htmlspecialchars($row['noidung']); ?></div>
                        </td>
                        <td class="text-center">
                            <span class="status-success">✓ <?php echo htmlspecialchars($row['trangthai']); ?></span>
                        </td>
                        <td class="text-muted" style="font-size: 13.5px;">
                            <?php echo date('d/m/Y H:i:s', strtotime($row['ngaygui'])); ?>
                        </td>
                    </tr>
                <?php } } else { ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            <i class="ti-info-alt" style="font-size:40px; color:#ccc; display:block; margin-bottom:10px;"></i>
                            Chưa có lịch sử thông báo nào được ghi nhận.
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal xem chi tiết tin nhắn đầy đủ -->
<div class="modal fade" id="contentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius:16px; border:none; box-shadow:0 10px 40px rgba(0,0,0,0.15); overflow:hidden;">
            <div class="modal-header bg-primary text-white" style="border:none;">
                <h5 class="modal-title fw-bold"><i class="ti-comment-alt"></i> Chi Tiết Nội Dung Tin Nhắn</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" style="background:#f8f9fa;">
                <div id="modalBodyContent" style="background:white; border-radius:12px; padding:20px; border:1px solid #e9ecef; max-height:450px; overflow-y:auto; font-family: 'Inter', sans-serif; line-height: 1.6; color: #333;"></div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let currentFilter = 'Tất cả';

    function filterChannel(channel, btn) {
        currentFilter = channel;
        
        // Active button styling
        document.querySelectorAll('.btn-filter').forEach(el => el.classList.remove('active'));
        btn.classList.add('active');

        applyFilters();
    }

    function searchLogs() {
        applyFilters();
    }

    function applyFilters() {
        const query = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('.log-row');

        rows.forEach(row => {
            const channel = row.getAttribute('data-channel');
            const rowText = row.innerText.toLowerCase();

            const matchesChannel = (currentFilter === 'Tất cả' || channel === currentFilter);
            const matchesSearch = rowText.includes(query);

            if (matchesChannel && matchesSearch) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    function showFullContent(el) {
        const fullContent = el.nextElementSibling.innerHTML;
        const bodyContent = document.getElementById('modalBodyContent');
        
        bodyContent.textContent = fullContent;
        
        const myModal = new bootstrap.Modal(document.getElementById('contentModal'));
        myModal.show();
    }
</script>
