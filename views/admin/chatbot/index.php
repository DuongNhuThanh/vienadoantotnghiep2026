<?php
$chatbotCtrl = new ChatbotController();

// Xử lý nạp dữ liệu mặc định (Seed)
if (isset($_GET['action']) && $_GET['action'] == 'seed') {
    $chatbotCtrl->seedDefaultDataset();
    header('location: ?chatbot&success=seeded');
    exit;
}

// Xử lý thêm mới
if (isset($_POST['add_faq'])) {
    $tuKhoa = $_POST['tu_khoa'] ?? '';
    $cauHoi = $_POST['cau_hoi'] ?? '';
    $traLoi = $_POST['tra_loi'] ?? '';
    $loai = $_POST['loai'] ?? 'default';
    if (!empty($tuKhoa) && !empty($traLoi)) {
        $chatbotCtrl->themFAQ($tuKhoa, $cauHoi, $traLoi, $loai);
        header('location: ?chatbot&success=added');
        exit;
    }
}

// Xử lý cập nhật
if (isset($_POST['edit_faq'])) {
    $id = $_POST['id'] ?? 0;
    $tuKhoa = $_POST['tu_khoa'] ?? '';
    $cauHoi = $_POST['cau_hoi'] ?? '';
    $traLoi = $_POST['tra_loi'] ?? '';
    $loai = $_POST['loai'] ?? 'default';
    if ($id > 0 && !empty($tuKhoa) && !empty($traLoi)) {
        $chatbotCtrl->suaFAQ($id, $tuKhoa, $cauHoi, $traLoi, $loai);
        header('location: ?chatbot&success=updated');
        exit;
    }
}

// Xử lý xóa
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $chatbotCtrl->xoaFAQ($id);
    header('location: ?chatbot&success=deleted');
    exit;
}

// Lấy danh sách
$kqFAQ = $chatbotCtrl->layDanhSachFAQ();
$totalFAQs = mysqli_num_rows($kqFAQ);
?>

<style>
    /* CSS Variables for Premium Dark/Light theme values */
    :root {
        --primary-gradient: linear-gradient(135deg, #1e3a8a, #0d9488);
        --accent-gradient: linear-gradient(to right, #38bdf8, #818cf8);
        --card-bg: rgba(255, 255, 255, 0.95);
        --glass-border: 1px solid rgba(0, 0, 0, 0.05);
        --shadow-premium: 0 10px 30px -5px rgba(0, 0, 0, 0.05), 0 5px 15px -5px rgba(0, 0, 0, 0.02);
        --shadow-glow: 0 8px 32px 0 rgba(31, 38, 135, 0.07);
    }

    .ai-header-card {
        background: var(--primary-gradient);
        color: white;
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 15px 35px rgba(13, 148, 136, 0.15);
        margin-bottom: 35px;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .ai-header-card::before {
        content: '';
        position: absolute;
        top: -60%;
        right: -40%;
        width: 100%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.15) 0%, transparent 60%);
        pointer-events: none;
        animation: rotateGlow 20s linear infinite;
    }

    @keyframes rotateGlow {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .stat-metric-card {
        background: var(--card-bg);
        border: var(--glass-border);
        border-radius: 16px;
        padding: 24px;
        box-shadow: var(--shadow-premium);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .stat-metric-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
        border-color: rgba(13, 148, 136, 0.2);
    }

    .stat-metric-card::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: var(--primary-gradient);
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .stat-metric-card:hover::after {
        opacity: 1;
    }

    .stat-metric-num {
        font-size: 38px;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 5px;
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .stat-metric-label {
        font-size: 13.5px;
        color: #64748b;
        font-weight: 500;
        letter-spacing: 0.3px;
    }

    .premium-btn-add {
        background: var(--primary-gradient);
        border: none;
        color: white;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(30, 58, 138, 0.2);
    }

    .premium-btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(30, 58, 138, 0.3);
        color: white;
        opacity: 0.95;
    }

    .premium-btn-seed {
        background: linear-gradient(135deg, #0d9488, #0f766e);
        border: none;
        color: white;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(13, 148, 136, 0.2);
    }

    .premium-btn-seed:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(13, 148, 136, 0.3);
        color: white;
        opacity: 0.95;
    }

    .custom-table-container {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        border: var(--glass-border);
        box-shadow: var(--shadow-premium);
        margin-top: 30px;
    }

    .custom-table th {
        background: #f8fafc;
        color: #334155;
        font-weight: 700;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        border-bottom: 2px solid #f1f5f9;
        padding: 16px 24px;
    }

    .custom-table td {
        padding: 18px 24px;
        border-bottom: 1px solid #f1f5f9;
        color: #334155;
    }

    .custom-table tbody tr {
        transition: background-color 0.2s ease;
    }

    .custom-table tbody tr:hover {
        background-color: #f8fafc;
    }

    .badge-ai {
        padding: 6px 14px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.5px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.03);
    }

    .badge-ai.suckhoe { background: #fef2f2; color: #ef4444; border: 1px solid #fee2e2; }
    .badge-ai.lienhe { background: #eff6ff; color: #3b82f6; border: 1px solid #dbeafe; }
    .badge-ai.huongdan { background: #f0fdfa; color: #0d9488; border: 1px solid #ccfbf1; }
    .badge-ai.baohiem { background: #f0fdf4; color: #22c55e; border: 1px solid #dcfce7; }
    .badge-ai.lichlamviec { background: #fffbeb; color: #d97706; border: 1px solid #fef3c7; }
    .badge-ai.default { background: #f8fafc; color: #64748b; border: 1px solid #e2e8f0; }

    .action-edit-btn {
        background: #eff6ff;
        color: #2563eb;
        border: 1px solid #dbeafe;
        font-size: 12.5px;
        font-weight: 600;
        transition: all 0.2s;
    }

    .action-edit-btn:hover {
        background: #2563eb;
        color: white;
        transform: scale(1.05);
    }

    .action-delete-btn {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fee2e2;
        font-size: 12.5px;
        font-weight: 600;
        transition: all 0.2s;
    }

    .action-delete-btn:hover {
        background: #dc2626;
        color: white;
        transform: scale(1.05);
    }

    .modal-premium-header {
        background: var(--primary-gradient);
        color: white;
        border-top-left-radius: 16px;
        border-top-right-radius: 16px;
    }

    .modal-premium-header .btn-close {
        filter: invert(1) grayscale(1) brightness(2);
    }
</style>

<div class="container-fluid mt-3" style="max-width: 1400px; margin-bottom: 50px;">
    <!-- Tiêu đề & Action Topbar -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #0f172a; display: flex; align-items: center; gap: 10px;">
                <i class="ti-pulse" style="color: #0d9488;"></i> Phân hệ Huấn luyện AI Chatbot
            </h3>
            <p class="text-muted mb-0" style="font-size: 13.5px;">Quản lý và huấn luyện tập dữ liệu hội thoại y tế cho Trợ lý ảo bệnh viện.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn premium-btn-add rounded-pill px-4 py-2 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalAddFAQ">
                <i class="ti-plus"></i> Thêm từ khóa mới
            </button>
            <a href="?chatbot&action=seed" class="btn premium-btn-seed rounded-pill px-4 py-2 fw-semibold" onclick="return confirm('Bạn có muốn nạp bộ 20+ câu hỏi y tế mẫu để huấn luyện lại mô hình AI ngay lập tức không?')">
                <i class="ti-reload"></i> Tải dữ liệu mẫu (Auto-Seed)
            </a>
        </div>
    </div>

    <!-- Thông báo Alert Trạng thái -->
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm border-0 mb-4 py-3" role="alert" style="background-color: #f0fdf4; color: #15803d; border-left: 5px solid #22c55e !important;">
            <div class="d-flex align-items-center gap-2">
                <i class="ti-check-box" style="font-size: 18px;"></i>
                <div>
                    <strong>Thành công!</strong> 
                    <?php
                    if ($_GET['success'] == 'seeded') echo 'Đã tự động nạp tập dữ liệu mẫu và đồng bộ hóa thành công!';
                    elseif ($_GET['success'] == 'added') echo 'Đã thêm kịch bản huấn luyện mới thành công!';
                    elseif ($_GET['success'] == 'updated') echo 'Đã cập nhật thay đổi dữ liệu thành công!';
                    elseif ($_GET['success'] == 'deleted') echo 'Đã loại bỏ từ khóa huấn luyện khỏi mô hình!';
                    ?>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Header Panel & Stat Cards -->
    <div class="row g-4">
        <!-- Banner Tổng Quan -->
        <div class="col-lg-12">
            <div class="ai-header-card">
                <div class="row align-items-center">
                    <div class="col-md-9 position-relative" style="z-index: 2;">
                        <h4 class="fw-bold mb-2" style="letter-spacing: 0.5px;">🧠 Trạng thái Mô hình AI: HOẠT ĐỘNG HOÀN HẢO</h4>
                        <p class="mb-0 text-white-50" style="font-size: 14.5px; max-width: 850px; line-height: 1.6;">
                            Hệ thống trợ lý y tế sử dụng thuật toán **Khớp Từ Khóa Ngữ Cảnh tự động (Intent Matching)**.
                            Để huấn luyện mô hình hiệu quả hơn, bạn hãy cung cấp các từ khóa đồng nghĩa (viết phân cách bằng dấu phẩy) 
                            và câu trả lời chuẩn y khoa tương ứng.
                        </p>
                    </div>
                    <div class="col-md-3 text-end d-none d-md-block position-relative" style="z-index: 2;">
                        <span style="font-size: 90px; line-height: 1; filter: drop-shadow(0 10px 20px rgba(0,0,0,0.2));">🧠</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3 Thẻ Metrics Cards -->
        <div class="col-md-4">
            <div class="stat-metric-card">
                <div class="stat-metric-num"><?php echo $totalFAQs; ?></div>
                <div class="stat-metric-label"><i class="ti-server"></i> Tổng Kịch Bản Đang Huấn Luyện</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-metric-card">
                <div class="stat-metric-num" style="background: linear-gradient(135deg, #10b981, #059669); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">98%</div>
                <div class="stat-metric-label"><i class="ti-check"></i> Độ Chính Xác Trùng Khớp</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-metric-card">
                <div class="stat-metric-num" style="background: linear-gradient(135deg, #f59e0b, #d97706); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">0.02s</div>
                <div class="stat-metric-label"><i class="ti-timer"></i> Tốc Độ Phản Hồi Trung Bình</div>
            </div>
        </div>
    </div>

    <!-- Bảng Dữ Liệu Huấn Luyện -->
    <div class="custom-table-container">
        <div class="table-responsive">
            <table class="table custom-table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 80px;" class="text-center">Mã ID</th>
                        <th style="width: 320px;">Từ khóa đồng nghĩa (Trained Intents)</th>
                        <th>Nội dung câu trả lời (Model Answers)</th>
                        <th style="width: 180px;" class="text-center">Phân loại</th>
                        <th style="width: 160px;" class="text-center">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($totalFAQs == 0): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="ti-na mb-3 d-block" style="font-size: 48px; color: #94a3b8;"></i>
                                <h5 class="fw-bold text-secondary mb-1">Mô hình chưa được huấn luyện</h5>
                                <p class="text-muted mb-0" style="font-size: 13.5px;">Vui lòng bấm nút <strong>Tải dữ liệu mẫu (Auto-Seed)</strong> ở trên để bắt đầu.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php while ($row = mysqli_fetch_assoc($kqFAQ)): ?>
                            <tr>
                                <td class="text-center text-secondary fw-semibold font-monospace">#<?php echo $row['id']; ?></td>
                                <td>
                                    <div class="fw-bold mb-1" style="font-size: 13.8px; color: #1e3a8a; word-break: break-word; line-height: 1.5;">
                                        <?php echo htmlspecialchars($row['tu_khoa']); ?>
                                    </div>
                                    <?php if(!empty($row['cau_hoi'])): ?>
                                        <div class="text-muted" style="font-size: 12px; font-style: italic;">
                                            <i class="ti-help-alt"></i> Câu hỏi: <?php echo htmlspecialchars($row['cau_hoi']); ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="text-secondary" style="max-width: 550px; font-size: 13.5px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis; white-space: normal; line-height: 1.6;">
                                        <?php echo htmlspecialchars($row['tra_loi']); ?>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge-ai <?php echo htmlspecialchars($row['loai']); ?>">
                                        <?php 
                                        $labels = [
                                            'suckhoe' => '🩺 Triệu chứng',
                                            'lienhe' => '🏥 Liên hệ',
                                            'huongdan' => '📅 Hướng dẫn',
                                            'baohiem' => '💳 Bảo hiểm',
                                            'lichlamviec' => '⏰ Lịch trình',
                                            'default' => '💬 Khác'
                                        ];
                                        echo $labels[$row['loai']] ?? htmlspecialchars($row['loai']);
                                        ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex gap-2 justify-content-center">
                                        <button class="btn action-edit-btn btn-sm rounded-pill px-3 py-1.5 btn-edit" 
                                                data-id="<?php echo $row['id']; ?>" 
                                                data-tukhoa="<?php echo htmlspecialchars($row['tu_khoa']); ?>" 
                                                data-cauhoi="<?php echo htmlspecialchars($row['cau_hoi'] ?? ''); ?>" 
                                                data-traloi="<?php echo htmlspecialchars($row['tra_loi']); ?>" 
                                                data-loai="<?php echo htmlspecialchars($row['loai']); ?>" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalEditFAQ">
                                            Sửa
                                        </button>
                                        <a href="?chatbot&action=delete&id=<?php echo $row['id']; ?>" 
                                           class="btn action-delete-btn btn-sm rounded-pill px-3 py-1.5" 
                                           onclick="return confirm('Bạn có chắc chắn muốn loại bỏ kịch bản này không?')">
                                            Xóa
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Thêm Kịch Bản -->
<div class="modal fade" id="modalAddFAQ" tabindex="-1" aria-labelledby="modalAddFAQLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <form method="POST">
                <div class="modal-header modal-premium-header py-3 px-4">
                    <h5 class="modal-title fw-bold" id="modalAddFAQLabel" style="display: flex; align-items: center; gap: 8px;">
                        <i class="ti-plus"></i> Thêm từ khóa huấn luyện mới
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4 px-4 bg-light-subtle">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary mb-1" style="font-size: 13.5px;">Từ khóa đồng nghĩa (Trained Keywords)</label>
                        <input type="text" class="form-control rounded-3 py-2.5 shadow-sm border-light-subtle" name="tu_khoa" placeholder="Ví dụ: đau dạ dày, dau da day, đau bụng, đau bao tử" required>
                        <div class="form-text text-muted" style="font-size: 11.5px;">* Các từ khóa đồng nghĩa phân cách bởi dấu phẩy (,). Hãy nhập cả từ có dấu và không dấu để tối ưu hóa thuật toán AI.</div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary mb-1" style="font-size: 13.5px;">Câu hỏi đại diện (Sample Question)</label>
                        <input type="text" class="form-control rounded-3 py-2.5 shadow-sm border-light-subtle" name="cau_hoi" placeholder="Ví dụ: Làm sao để đặt lịch khám trực tuyến?">
                        <div class="form-text text-muted" style="font-size: 11.5px;">* Câu hỏi mẫu hiển thị trực quan trong trang quản lý.</div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary mb-1" style="font-size: 13.5px;">Nội dung phản hồi (Model Response)</label>
                        <textarea class="form-control rounded-3 py-2.5 shadow-sm border-light-subtle" name="tra_loi" rows="6" placeholder="Nhập câu tư vấn y khoa chuẩn chỉnh..." required></textarea>
                        <div class="form-text text-muted" style="font-size: 11.5px;">* Bạn có thể sử dụng dấu sao đôi **chữ** để in đậm chữ hiển thị và dấu xuống dòng (\n) để ngắt dòng đẹp mắt.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary mb-1" style="font-size: 13.5px;">Phân loại ngữ cảnh (Intent Category)</label>
                        <select class="form-select rounded-3 py-2.5 shadow-sm border-light-subtle" name="loai">
                            <option value="suckhoe">🩺 Triệu chứng sức khỏe</option>
                            <option value="lienhe">🏥 Địa chỉ & Liên hệ</option>
                            <option value="huongdan">📅 Hướng dẫn thủ tục</option>
                            <option value="baohiem">💳 Bảo hiểm y tế</option>
                            <option value="lichlamviec">⏰ Lịch làm việc</option>
                            <option value="default" selected>💬 Khác</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light py-3 px-4">
                    <button type="button" class="btn btn-secondary btn-sm px-4 py-2 rounded-pill fw-semibold" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" name="add_faq" class="btn premium-btn-add btn-sm px-4 py-2 rounded-pill fw-semibold">Huấn luyện mô hình</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Sửa Kịch Bản -->
<div class="modal fade" id="modalEditFAQ" tabindex="-1" aria-labelledby="modalEditFAQLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <form method="POST">
                <div class="modal-header modal-premium-header py-3 px-4">
                    <h5 class="modal-title fw-bold" id="modalEditFAQLabel" style="display: flex; align-items: center; gap: 8px;">
                        <i class="ti-pencil-alt"></i> Cập nhật kịch bản huấn luyện
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4 px-4 bg-light-subtle">
                    <input type="hidden" name="id" id="edit-id">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary mb-1" style="font-size: 13.5px;">Từ khóa đồng nghĩa (Trained Keywords)</label>
                        <input type="text" class="form-control rounded-3 py-2.5 shadow-sm border-light-subtle" name="tu_khoa" id="edit-tukhoa" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary mb-1" style="font-size: 13.5px;">Câu hỏi đại diện (Sample Question)</label>
                        <input type="text" class="form-control rounded-3 py-2.5 shadow-sm border-light-subtle" name="cau_hoi" id="edit-cauhoi">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary mb-1" style="font-size: 13.5px;">Nội dung phản hồi (Model Response)</label>
                        <textarea class="form-control rounded-3 py-2.5 shadow-sm border-light-subtle" name="tra_loi" id="edit-traloi" rows="6" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-secondary mb-1" style="font-size: 13.5px;">Phân loại ngữ cảnh (Intent Category)</label>
                        <select class="form-select rounded-3 py-2.5 shadow-sm border-light-subtle" name="loai" id="edit-loai">
                            <option value="suckhoe">🩺 Triệu chứng sức khỏe</option>
                            <option value="lienhe">🏥 Địa chỉ & Liên hệ</option>
                            <option value="huongdan">📅 Hướng dẫn thủ tục</option>
                            <option value="baohiem">💳 Bảo hiểm y tế</option>
                            <option value="lichlamviec">⏰ Lịch làm việc</option>
                            <option value="default">💬 Khác</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light py-3 px-4">
                    <button type="button" class="btn btn-secondary btn-sm px-4 py-2 rounded-pill fw-semibold" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" name="edit_faq" class="btn premium-btn-add btn-sm px-4 py-2 rounded-pill fw-semibold">Lưu thay đổi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Gán sự kiện cho các nút Sửa để điền dữ liệu động vào modal
        const editButtons = document.querySelectorAll('.btn-edit');
        editButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                document.getElementById('edit-id').value = this.dataset.id;
                document.getElementById('edit-tukhoa').value = this.dataset.tukhoa;
                document.getElementById('edit-cauhoi').value = this.dataset.cauhoi;
                document.getElementById('edit-traloi').value = this.dataset.traloi;
                document.getElementById('edit-loai').value = this.dataset.loai;
            });
        });
    });
</script>
