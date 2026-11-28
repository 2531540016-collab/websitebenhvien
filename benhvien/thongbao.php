<?php
$trang_hien_tai = 'thongbao';
$tieu_de        = 'Thông Báo';
require_once __DIR__ . '/layout_header.php';

// ---- Thông báo cá nhân: sinh từ phiếu khám + đơn thuốc của bệnh nhân đang đăng nhập ----
$ds_tb = [];
if ($benhnhan) {
    $st = db()->prepare(
        "SELECT pk.ma_pk, pk.ngay_kham, pk.trang_thai, pk.chan_doan, bs.ho_ten AS ten_bs, bs.chuyen_khoa,
                (SELECT COUNT(*) FROM DON_THUOC dt WHERE dt.ma_pk = pk.ma_pk) AS so_thuoc
         FROM PHIEU_KHAM pk LEFT JOIN BAC_SI bs ON bs.ma_bs = pk.ma_bs
         WHERE pk.ma_bn = ? ORDER BY pk.ngay_kham DESC LIMIT 20"
    );
    $st->execute([(int)$benhnhan['ma_bn']]);
    $now = new DateTime();

    foreach ($st->fetchAll() as $r) {
        $ma    = 'LK' . str_pad($r['ma_pk'], 3, '0', STR_PAD_LEFT);
        $khoa  = $r['chuyen_khoa'] ?: 'chưa phân khoa';
        $thoi  = date('d/m/Y H:i', strtotime($r['ngay_kham']));
        $tt    = $r['trang_thai'];

        if ($tt === 'Đã khám') {
            $ds_tb[] = ['time' => $thoi, 'loai' => 'Kết quả khám', 'cls' => 'info',
                        'nd' => "Kết quả khám (Mã $ma, $khoa) đã sẵn sàng." . ($r['chan_doan'] ? ' Chẩn đoán: ' . $r['chan_doan'] : ''),
                        'tt' => 'Hoàn thành', 'tt_cls' => 'success', 'link' => 'hoso.php', 'nhan' => 'Xem hồ sơ'];
            if ((int)$r['so_thuoc'] > 0) {
                $ds_tb[] = ['time' => $thoi, 'loai' => 'Đơn thuốc điện tử', 'cls' => 'info',
                            'nd' => "Bác sĩ đã kê {$r['so_thuoc']} loại thuốc cho phiếu khám $ma.",
                            'tt' => 'Đã kê đơn', 'tt_cls' => 'success', 'link' => 'hoso.php', 'nhan' => 'Xem đơn thuốc'];
            }
        } elseif ($tt === 'Đã phê duyệt' && new DateTime($r['ngay_kham']) >= $now) {
            $ds_tb[] = ['time' => $thoi, 'loai' => 'Lịch hẹn sắp tới', 'cls' => 'warning',
                        'nd' => "Nhắc lịch hẹn khám $khoa vào lúc $thoi (Mã $ma).",
                        'tt' => 'Đã xác nhận', 'tt_cls' => 'success', 'link' => 'datlich.php', 'nhan' => 'Quản lý lịch hẹn'];
        } elseif ($tt === 'Chờ phê duyệt') {
            $ds_tb[] = ['time' => $thoi, 'loai' => 'Chờ phê duyệt', 'cls' => 'warning',
                        'nd' => "Lịch khám $khoa lúc $thoi (Mã $ma) đang chờ bệnh viện phê duyệt.",
                        'tt' => 'Chờ xử lý', 'tt_cls' => 'warning', 'link' => 'datlich.php', 'nhan' => 'Xem lịch hẹn'];
        } elseif (in_array($tt, ['Đã hủy', 'Từ chối'], true)) {
            $ds_tb[] = ['time' => $thoi, 'loai' => 'Lịch khám bị ' . mb_strtolower($tt === 'Đã hủy' ? 'hủy' : 'từ chối'), 'cls' => 'danger',
                        'nd' => "Lịch khám $khoa lúc $thoi (Mã $ma) " . ($tt === 'Đã hủy' ? 'đã được hủy.' : 'không được chấp nhận.') . ' Bạn có thể đặt lại lịch khác.',
                        'tt' => $tt, 'tt_cls' => 'danger', 'link' => 'datlich.php', 'nhan' => 'Đặt lại lịch'];
        }
    }
}

// ---- Thông báo chung của bệnh viện ----
$tb_chung = [
    ['icon' => 'fa-calendar-day',        'tieu_de' => 'Lịch làm việc Lễ/Tết',
     'nd' => 'Bệnh viện thông báo lịch nghỉ lễ và phân công ca trực cấp cứu 24/7 trong suốt kỳ nghỉ lễ sắp tới...', 'ngay' => '02/10/2026'],
    ['icon' => 'fa-syringe',             'tieu_de' => 'Chương trình tiêm chủng',
     'nd' => 'Khai trương đợt tiêm vắc xin phòng bệnh mùa thu đông cho trẻ em và người cao tuổi với nhiều ưu đãi...', 'ngay' => '28/09/2026'],
    ['icon' => 'fa-hand-holding-medical','tieu_de' => 'Khám sức khỏe miễn phí',
     'nd' => 'Chương trình tầm soát sức khỏe tim mạch và đái tháo đường miễn phí dành cho người dân trên 50 tuổi...', 'ngay' => '25/09/2026'],
];
?>

    <!-- SECTION 1: THÔNG BÁO CÁ NHÂN -->
    <div class="section-box">
        <div class="section-title"><i class="fa-regular fa-bell"></i> Thông báo y tế cá nhân</div>

        <?php if (!$benhnhan): ?>
            <p style="padding:14px 4px;">
                Vui lòng <a href="dangnhap.php"><strong>đăng nhập</strong></a> để xem thông báo về lịch khám, kết quả và đơn thuốc của bạn.
            </p>
        <?php else: ?>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>THỜI GIAN</th>
                        <th>LOẠI THÔNG BÁO</th>
                        <th>NỘI DUNG CHÍNH</th>
                        <th>TRẠNG THÁI</th>
                        <th>THAO TÁC</th>
                    </tr>
                </thead>
                <tbody>
                <?php if ($ds_tb): foreach ($ds_tb as $tb): ?>
                    <tr>
                        <td><strong><?php echo h($tb['time']); ?></strong></td>
                        <td><span class="badge <?php echo $tb['cls']; ?>"><?php echo h($tb['loai']); ?></span></td>
                        <td><?php echo h($tb['nd']); ?></td>
                        <td><span class="badge <?php echo $tb['tt_cls']; ?>"><?php echo h($tb['tt']); ?></span></td>
                        <td><a href="<?php echo h($tb['link']); ?>" class="btn-auth-login" style="padding: 4px 10px; font-size: 12px;"><?php echo h($tb['nhan']); ?></a></td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="5" style="text-align:center;padding:18px;">Bạn chưa có thông báo nào.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

    <!-- SECTION 2: THÔNG BÁO CHUNG BỆNH VIỆN -->
    <div class="section-box">
        <div class="section-title"><i class="fa-solid fa-bullhorn"></i> Thông báo chung từ Bệnh viện</div>
        <div class="cards-row">
            <?php foreach ($tb_chung as $t): ?>
            <div class="card-col col-3">
                <div class="section-title"><i class="fa-solid <?php echo $t['icon']; ?>"></i> <?php echo h($t['tieu_de']); ?></div>
                <p><?php echo h($t['nd']); ?></p>
                <span class="sub-text" style="margin-top: 10px; display: block; color: var(--text-gray);">Đăng ngày: <?php echo h($t['ngay']); ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

<?php require __DIR__ . '/layout_footer.php'; ?>
