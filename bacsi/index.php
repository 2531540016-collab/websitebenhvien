<?php
require_once __DIR__ . '/includes/auth.php';
$doctor = require_doctor();
$bs     = (int)$doctor['ma_bs'];
$title  = 'Tổng quan';
$page   = 'dashboard';

$today = date('Y-m-d');
$mon   = date('Y-m-d', strtotime('monday this week'));
$sun   = date('Y-m-d', strtotime('sunday this week'));

// ---- Số liệu thẻ ----
$st = db()->prepare("SELECT
        COALESCE(SUM(DATE(ngay_kham) = ? AND trang_thai <> 'Đã hủy'), 0)             AS hom_nay,
        COALESCE(SUM(DATE(ngay_kham) = ? AND trang_thai = 'Đã khám'), 0)             AS da_xong,
        COALESCE(SUM(DATE(ngay_kham) BETWEEN ? AND ? AND trang_thai <> 'Đã hủy'), 0) AS tuan,
        COUNT(DISTINCT ma_bn)                                                         AS benh_nhan,
        COUNT(*)                                                                      AS tong
    FROM PHIEU_KHAM WHERE ma_bs = ? AND trang_thai IN " . BS_VISIBLE);
$st->execute([$today, $today, $mon, $sun, $bs]);
$stats = $st->fetch();

// ---- Danh sách lịch hẹn (có tìm kiếm) ----
$q   = trim($_GET['q'] ?? '');
$sql = "SELECT pk.ma_pk, bn.ho_ten, bn.so_dien_thoai, pk.ngay_kham, pk.trieu_chung, pk.trang_thai
        FROM PHIEU_KHAM pk JOIN BENH_NHAN bn ON bn.ma_bn = pk.ma_bn
        WHERE pk.ma_bs = ? AND pk.trang_thai IN " . BS_VISIBLE;
$params = [$bs];
if ($q !== '') {
    $sql .= " AND (CONCAT('LK', LPAD(pk.ma_pk, 3, '0')) LIKE ? OR bn.ho_ten LIKE ? OR bn.so_dien_thoai LIKE ? OR pk.trieu_chung LIKE ?)";
    array_push($params, "%$q%", "%$q%", "%$q%", "%$q%");
}
$sql .= ' ORDER BY pk.ngay_kham';
$st = db()->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll();

$topbar_extra = '<form class="search-box" method="get" role="search"><i class="fa-solid fa-magnifying-glass"></i>'
    . '<input type="search" name="q" value="' . h($q) . '" placeholder="Tìm kiếm bệnh nhân, lịch hẹn..." aria-label="Tìm kiếm"></form>';
$extra_head = '<style>a.btn-sm { display: inline-block; text-decoration: none; white-space: nowrap; }</style>';

require __DIR__ . '/includes/header.php';
?>
                <section class="cards-grid-2x2" aria-label="Số liệu">
                    <div class="card">
                        <div class="card-icon blue"><i class="fa-solid fa-clipboard-user"></i></div>
                        <div class="card-title">Số ca hôm nay</div>
                        <div class="card-number"><?= (int)$stats['hom_nay'] ?></div>
                    </div>
                    <div class="card">
                        <div class="card-icon green"><i class="fa-solid fa-check-double"></i></div>
                        <div class="card-title">Đã khám xong hôm nay</div>
                        <div class="card-number"><?= (int)$stats['da_xong'] ?></div>
                    </div>
                    <div class="card">
                        <div class="card-icon orange"><i class="fa-regular fa-calendar"></i></div>
                        <div class="card-title">Tổng lịch hẹn tuần</div>
                        <div class="card-number"><?= (int)$stats['tuan'] ?></div>
                    </div>
                    <div class="card">
                        <div class="card-icon purple"><i class="fa-solid fa-file-medical"></i></div>
                        <div class="card-title">Hồ sơ bệnh nhân</div>
                        <div class="card-number"><?= (int)$stats['benh_nhan'] ?></div>
                    </div>
                </section>

                <section class="table-section">
                    <div class="table-header"><h3>Danh sách lịch hẹn khám</h3></div>
                    <div class="table-scroll">
                        <table class="data-table">
                            <thead>
                                <tr><th>TÊN BỆNH NHÂN</th><th>SĐT</th><th>NGÀY KHÁM</th><th>TRIỆU CHỨNG</th><th>TRẠNG THÁI</th><th>THAO TÁC</th></tr>
                            </thead>
                            <tbody>
                            <?php foreach ($rows as $r): ?>
                                <tr>
                                    <td><div class="patient-info"><div class="avatar-round"><?= h(initial($r['ho_ten'])) ?></div><div><strong><?= h($r['ho_ten']) ?></strong><div class="sub-text"><?= ma_lk($r['ma_pk']) ?></div></div></div></td>
                                    <td><?= h($r['so_dien_thoai']) ?></td>
                                    <td><?= h(fmt_dt($r['ngay_kham'])) ?></td>
                                    <td><span class="sym" title="<?= h($r['trieu_chung']) ?>"><?= h($r['trieu_chung']) ?></span></td>
                                    <td><?= status_badge($r['trang_thai']) ?></td>
                                    <td><a class="btn-sm btn-edit" href="schedule.php?id=<?= (int)$r['ma_pk'] ?>" aria-label="Xem chi tiết lịch khám <?= ma_lk($r['ma_pk']) ?>">Chi tiết</a></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (!$rows): ?>
                                <tr><td class="empty" colspan="6">Không có lịch hẹn phù hợp.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <p class="table-footer">Hiển thị <?= count($rows) ?> / <?= (int)$stats['tong'] ?> lịch hẹn</p>
                </section>
<?php require __DIR__ . '/includes/footer.php'; ?>
