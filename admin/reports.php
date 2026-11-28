<?php
require_once __DIR__ . '/includes/functions_admin.php';
$title = 'Báo cáo Thống kê'; $page = 'reports';
$db = get_db();

$total_booked = (int)$db->query("SELECT COUNT(*) FROM PHIEU_KHAM")->fetchColumn();
$success_count = (int)$db->query("SELECT COUNT(*) FROM PHIEU_KHAM WHERE trang_thai IN ('Đã phê duyệt', 'Đã khám')")->fetchColumn();
$rate = $total_booked > 0 ? round(($success_count / $total_booked) * 100, 1) : 0;
$leave_docs = (int)$db->query("SELECT COUNT(*) FROM BAC_SI WHERE trang_thai = 'Nghỉ'")->fetchColumn();

$by_month = $db->query("SELECT MONTH(ngay_kham) as thang, COUNT(*) as so_luong FROM PHIEU_KHAM GROUP BY MONTH(ngay_kham)")->fetchAll();
$leave_list = $db->query("SELECT * FROM BAC_SI WHERE trang_thai = 'Nghỉ'")->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<section class="cards-grid-4x1" style="margin-bottom:24px;">
    <div class="card">
        <div class="card-icon blue"><i class="fa-solid fa-users"></i></div>
        <div class="card-title">Người đăng ký khám</div>
        <div class="card-number"><?= $total_booked ?></div>
    </div>
    <div class="card">
        <div class="card-icon orange"><i class="fa-solid fa-user-clock"></i></div>
        <div class="card-title">Bác sĩ nghỉ phép</div>
        <div class="card-number"><?= $leave_docs ?></div>
    </div>
    <div class="card">
        <div class="card-icon green"><i class="fa-solid fa-circle-check"></i></div>
        <div class="card-title">Ca khám thành công</div>
        <div class="card-number"><?= $success_count ?></div>
    </div>
    <div class="card">
        <div class="card-icon purple"><i class="fa-solid fa-percent"></i></div>
        <div class="card-title">Tỷ lệ thành công</div>
        <div class="card-number"><?= $rate ?>%</div>
    </div>
</section>

<section class="table-section" style="margin-bottom:24px;">
    <div class="table-header"><h3>Thống kê số lượng lượt khám theo Tháng (AD06)</h3></div>
    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>THÁNG</th>
                    <th>SỐ LƯỢNG ĐĂNG KÝ</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($by_month as $m): ?>
                <tr>
                    <td><strong>Tháng <?= $m['thang'] ?></strong></td>
                    <td><strong><?= $m['so_luong'] ?> lượt</strong></td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$by_month): ?>
                <tr><td colspan="2" class="empty">Chưa có dữ liệu thống kê.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="table-section">
    <div class="table-header"><h3>Bác sĩ đang nghỉ phép</h3></div>
    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>BÁC SĨ</th>
                    <th>CHUYÊN NGÀNH</th>
                    <th>TRẠNG THÁI</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($leave_list as $l): ?>
                <tr>
                    <td><strong><?= e_admin($l['ho_ten']) ?></strong></td>
                    <td><?= e_admin($l['chuyen_khoa']) ?></td>
                    <td><span class="badge danger">Đang nghỉ</span></td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$leave_list): ?>
                <tr><td colspan="3" class="empty">Hiện tại không có bác sĩ nào nghỉ phép.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>