<?php
require_once __DIR__ . '/includes/functions_admin.php';
$title = 'Tổng quan hệ thống'; $page = 'dashboard';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_quick'])) {
    $ma_pk = (int)$_POST['ma_pk'];
    $act = $_POST['action_quick'] === 'approve' ? 'Đã phê duyệt' : 'Từ chối';
    updateAppointmentStatus($ma_pk, $act);
    flash_admin("Đã cập nhật trạng thái lịch khám LK" . str_pad($ma_pk, 3, '0', STR_PAD_LEFT) . " thành: $act");
    header('Location: index.php'); exit;
}

$stats = getDashboardStats(); 
$bs_nghi_list = getAppointmentsWithDoctorOnLeave(); 

$db = get_db();
$pending = $db->query("SELECT pk.*, bn.ho_ten AS ten_bn, bs.ho_ten AS ten_bs FROM PHIEU_KHAM pk JOIN BENH_NHAN bn ON pk.ma_bn = bn.ma_bn JOIN BAC_SI bs ON pk.ma_bs = bs.ma_bs WHERE pk.trang_thai = 'Chờ phê duyệt' LIMIT 10")->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<?php if (!empty($bs_nghi_list)): ?>
    <div class="alert-banner" role="status" style="margin-bottom:20px;">
        <div class="alert-text">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <strong><?= count($bs_nghi_list) ?> lịch hẹn</strong> đang có Bác sĩ nghỉ phép. Vui lòng xem xét và đổi bác sĩ.
        </div>
        <a href="appointments.php?tab=can_doi" class="alert-link">Xem ngay</a>
    </div>
<?php endif; ?>
<section class="cards-grid-4x1" aria-label="Số liệu chính">
    <div class="card">
        <div class="card-icon blue"><i class="fa-solid fa-users"></i></div>
        <div class="card-title">Tổng bệnh nhân</div>
        <div class="card-number"><?= $stats['tong_bn'] ?></div>
    </div>
    <div class="card">
        <div class="card-icon blue-light"><i class="fa-solid fa-calendar-day"></i></div>
        <div class="card-title">Lịch hẹn hôm nay</div>
        <div class="card-number"><?= $stats['hen_hom_nay'] ?></div>
        <div class="card-trend warning"><i class="fa-solid fa-clock"></i> <span><?= $stats['lich_cho'] ?></span> ca chờ xác nhận</div>
    </div>
    <div class="card">
        <div class="card-icon purple"><i class="fa-solid fa-user-doctor"></i></div>
        <div class="card-title">Bác sĩ trực</div>
        <div class="card-number"><?= $stats['bs_truc'] ?></div>
    </div>
    <div class="card">
        <div class="card-icon green"><i class="fa-solid fa-user-slash"></i></div>
        <div class="card-title">Bác sĩ nghỉ</div>
        <div class="card-number"><?= $stats['bs_nghi'] ?></div>
    </div>
</section>
<section class="table-section" id="lich-hen" style="margin-top:24px;">
    <div class="table-header flex-between">
        <h3>Lịch hẹn chờ phê duyệt <br><span class="sub-text"><?= date('d/m/Y') ?></span></h3>
    </div>
    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>MÃ LK</th>
                    <th>BỆNH NHÂN</th>
                    <th>BÁC SĨ PHỤ TRÁCH</th>
                    <th>NGÀY KHÁM</th>
                    <th>TRIỆU CHỨNG</th>
                    <th>TRẠNG THÁI</th>
                    <th>THAO TÁC</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pending as $p): ?>
                <tr>
                    <td><strong>LK<?= str_pad($p['ma_pk'], 3, '0', STR_PAD_LEFT) ?></strong></td>
                    <td><strong><?= e_admin($p['ten_bn']) ?></strong></td>
                    <td><?= e_admin($p['ten_bs']) ?></td>
                    <td><strong><?= date('d/m/Y H:i', strtotime($p['ngay_kham'])) ?></strong></td>
                    <td><?= e_admin($p['trieu_chung']) ?></td>
                    <td><span class="badge warning"><?= e_admin($p['trang_thai']) ?></span></td>
                    <td>
                        <form method="post" style="display:inline-flex;gap:6px;">
                            <input type="hidden" name="ma_pk" value="<?= $p['ma_pk'] ?>">
                            <button name="action_quick" value="approve" class="btn-sm btn-approve" style="border:none;cursor:pointer;">Duyệt</button>
                            <button name="action_quick" value="reject" class="btn-sm btn-reject" onclick="return confirm('Từ chối lịch khám này?')" style="border:none;cursor:pointer;">Từ chối</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$pending): ?>
                <tr><td colspan="7" class="empty" style="text-align:center;padding:20px;">Không có lịch khám nào đang chờ phê duyệt.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>