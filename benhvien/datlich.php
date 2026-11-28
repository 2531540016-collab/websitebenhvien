<?php
require_once __DIR__ . '/../config/db.php';

$benhnhan = $_SESSION['benhnhan'] ?? null;
$ma_bn    = $benhnhan ? (int)$benhnhan['ma_bn'] : null;

$thongbao = $_SESSION['flash_ok'] ?? '';  unset($_SESSION['flash_ok']);
$loi      = '';

// Một khung giờ coi là "bận" nếu đã có phiếu chưa bị huỷ / từ chối
const TT_BAN = "trang_thai NOT IN ('Đã hủy', 'Từ chối')";

// Danh sách khoa / bác sĩ lấy trực tiếp từ bảng BAC_SI (chỉ bác sĩ đang làm việc)
$ds_bs   = db()->query("SELECT ma_bs, ho_ten, chuyen_khoa, phong FROM BAC_SI WHERE trang_thai = 'Đang làm' ORDER BY chuyen_khoa, ho_ten")->fetchAll();
$ds_khoa = array_values(array_unique(array_column($ds_bs, 'chuyen_khoa')));

// ---- Xử lý gửi form đặt lịch ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_datlich'])) {
    if (!$benhnhan) {
        $loi = 'Vui lòng đăng nhập để đặt lịch khám!';
    } else {
        $khoa  = trim($_POST['a_dept'] ?? '');
        $ma_bs = trim($_POST['a_doctor'] ?? 'bs_auto');
        $ngay  = trim($_POST['a_date'] ?? '');
        $gio   = trim($_POST['a_time'] ?? '');
        $tc    = trim($_POST['a_symptoms'] ?? '');
        $dt    = DateTime::createFromFormat('Y-m-d H:i', "$ngay $gio");

        if ($khoa === '' || !$dt || $tc === '') {
            $loi = 'Vui lòng chọn Chuyên khoa, Ngày khám, Giờ khám và nhập triệu chứng!';
        } elseif ($dt < new DateTime()) {
            $loi = 'Thời điểm khám không thể ở trong quá khứ! Vui lòng chọn từ hiện tại trở đi.';
        } else {
            $when = $dt->format('Y-m-d H:i:00');

            // Bệnh nhân đã có lịch cùng giờ?
            $q = db()->prepare('SELECT 1 FROM PHIEU_KHAM WHERE ma_bn = ? AND ngay_kham = ? AND ' . TT_BAN . ' LIMIT 1');
            $q->execute([$ma_bn, $when]);
            if ($q->fetchColumn()) {
                $loi = "Bạn đã có lịch khám khác vào lúc {$gio} ngày {$dt->format('d/m/Y')}!";
            } else {
                // Tìm bác sĩ còn trống giờ này
                $busy = 'NOT EXISTS (SELECT 1 FROM PHIEU_KHAM pk WHERE pk.ma_bs = bs.ma_bs AND pk.ngay_kham = ? AND pk.' . TT_BAN . ')';
                if ($ma_bs === 'bs_auto' || $ma_bs === '') {
                    $q = db()->prepare("SELECT bs.* FROM BAC_SI bs WHERE bs.chuyen_khoa = ? AND bs.trang_thai = 'Đang làm' AND $busy ORDER BY bs.ma_bs LIMIT 1");
                    $q->execute([$khoa, $when]);
                    $bs = $q->fetch();
                    if (!$bs) $loi = "Khoa {$khoa} đã kín lịch vào khung giờ này. Vui lòng chọn giờ khác!";
                } else {
                    $q = db()->prepare("SELECT bs.* FROM BAC_SI bs WHERE bs.ma_bs = ? AND bs.chuyen_khoa = ? AND bs.trang_thai = 'Đang làm' AND $busy");
                    $q->execute([(int)$ma_bs, $khoa, $when]);
                    $bs = $q->fetch();
                    if (!$bs) $loi = 'Bác sĩ đã chọn không thuộc khoa này, đang nghỉ hoặc đã kín lịch vào khung giờ đó. Vui lòng chọn giờ hoặc bác sĩ khác!';
                }

                if (empty($loi)) {
                    db()->prepare("INSERT INTO PHIEU_KHAM (ma_bn, ma_bs, ngay_kham, phong, trieu_chung, trang_thai) VALUES (?, ?, ?, ?, ?, 'Chờ phê duyệt')")
                        ->execute([$ma_bn, $bs['ma_bs'], $when, $bs['phong'], $tc]);
                    $_SESSION['flash_ok'] = 'Đặt lịch khám thành công! Lịch đang chờ bệnh viện phê duyệt.';
                    header('Location: datlich.php');   // tránh gửi lại form khi F5
                    exit();
                }
            }
        }
    }
}

// ---- Danh sách lịch khám của bệnh nhân ----
$ds_lich = [];
if ($benhnhan) {
    $q = db()->prepare("SELECT pk.ma_pk, pk.ngay_kham, pk.phong, pk.trang_thai, bs.ho_ten AS ten_bs, bs.chuyen_khoa
                        FROM PHIEU_KHAM pk LEFT JOIN BAC_SI bs ON bs.ma_bs = pk.ma_bs
                        WHERE pk.ma_bn = ? ORDER BY pk.ngay_kham DESC");
    $q->execute([$ma_bn]);
    $ds_lich = $q->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt Lịch Khám - Bệnh viện Đa khoa Xây dựng</title>
    <link rel="icon" type="image/png" href="logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="trang_web_b_nh_vi_n.css">
</head>
<body>

<div class="container">

    <!-- HEADER GIAO DIỆN BỆNH NHÂN -->
    <header>
        <div class="header-top">
            <div class="logo-box">
                <div class="logo-icon-badge">
                    <i class="fa-solid fa-hospital"></i>
                </div>
                <div class="logo-text-wrap">
                    <h2>HEALTHCHECK</h2>
                    <span>PATIENT PORTAL</span>
                </div>
            </div>

            <div class="header-info">
                <div class="hospital-title">
                    <i class="fa-solid fa-heart-pulse"></i> BỆNH VIỆN ĐA KHOA XÂY DỰNG
                </div>
                <div class="search-and-emergency">
                    <div class="search-box">
                        <i class="fa-solid fa-magnifying-glass search-icon-inside"></i>
                        <input type="text" placeholder="Nhập tên bác sĩ cần tìm...">
                        <button type="button"><i class="fa-solid fa-search"></i> Tìm kiếm</button>
                    </div>
                    <div class="emergency-box">
                        <i class="fa-solid fa-phone-volume"></i> SĐT Khẩn cấp: 115 - 024.3838.9999
                    </div>
                </div>
            </div>

            <div class="header-auth-actions">
                <?php if ($benhnhan): ?>
                    <a href="hoso.php" class="btn-auth-login"><i class="fa-solid fa-circle-user"></i> <?php echo h($benhnhan['ho_ten']); ?></a>
                    <a href="dangxuat.php" class="btn-auth-register"><i class="fa-solid fa-right-from-bracket"></i> Đăng xuất</a>
                <?php else: ?>
                    <a href="dangnhap.php" class="btn-auth-login"><i class="fa-solid fa-right-to-bracket"></i> Đăng nhập</a>
                    <a href="dangki.php" class="btn-auth-register"><i class="fa-solid fa-user-plus"></i> Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>

        <nav class="navbar">
            <a href="hoso.php" class="nav-item"><i class="fa-solid fa-id-card-clip"></i> Hồ sơ</a>
            <a href="patient_notifications.html" class="nav-item"><i class="fa-regular fa-bell"></i> Thông báo</a>
            <a href="patient_departments.html" class="nav-item"><i class="fa-solid fa-clinic-medical"></i> Phòng/Khoa dịch vụ</a>
            <a href="patient_contact.html" class="nav-item"><i class="fa-solid fa-headset"></i> Hướng dẫn liên hệ</a>
            <a href="datlich.php" class="nav-item active"><i class="fa-regular fa-calendar-check"></i> Đặt lịch khám</a>
        </nav>
    </header>

    <?php if (!empty($thongbao)): ?>
        <div style="padding: 12px 16px; background: #e6fffa; color: #0d9488; border: 1px solid #b2f5ea; border-radius: 8px; margin-bottom: 20px; font-weight: 600;">
            <i class="fa-solid fa-circle-check"></i> <?php echo h($thongbao); ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($loi)): ?>
        <div style="padding: 12px 16px; background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; border-radius: 8px; margin-bottom: 20px; font-weight: 600;">
            <i class="fa-solid fa-triangle-exclamation"></i> <?php echo h($loi); ?>
        </div>
    <?php endif; ?>

    <!-- SECTION 1: FORM ĐẶT LỊCH KHÁM -->
    <div class="section-box">
        <div class="section-title"><i class="fa-regular fa-calendar-plus"></i> Biểu mẫu Đặt lịch khám trực tuyến</div>
        <form id="appointment-form" method="POST" action="datlich.php">
            <div class="form-row-2">
                <div class="form-group">
                    <label for="a-name">Họ và tên bệnh nhân *</label>
                    <input type="text" id="a-name" name="a_name" value="<?php echo h($benhnhan['ho_ten'] ?? ''); ?>" placeholder="Ví dụ: Nguyễn Thị Hoa" required>
                </div>
                <div class="form-group">
                    <label for="a-phone">Số điện thoại liên hệ *</label>
                    <input type="tel" id="a-phone" name="a_phone" value="<?php echo h($benhnhan['so_dien_thoai'] ?? ''); ?>" placeholder="Ví dụ: 0901234567" required>
                </div>
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label for="a-dept">Chọn Chuyên khoa khám *</label>
                    <select id="a-dept" name="a_dept" required>
                        <option value="">-- Chọn Khoa khám --</option>
                        <?php foreach ($ds_khoa as $k): ?>
                            <option value="<?php echo h($k); ?>"><?php echo h($k); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="a-doctor">Chọn Bác sĩ (Không bắt buộc)</label>
                    <select id="a-doctor" name="a_doctor">
                        <option value="bs_auto">-- Để Bệnh viện tự phân công --</option>
                        <?php foreach ($ds_bs as $d): ?>
                            <option value="<?php echo (int)$d['ma_bs']; ?>" data-dept="<?php echo h($d['chuyen_khoa']); ?>">BS. <?php echo h($d['ho_ten']); ?> (<?php echo h($d['chuyen_khoa']); ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label for="a-date">Chọn Ngày khám *</label>
                    <input type="date" id="a-date" name="a_date" required min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                </div>
                <div class="form-group">
                    <label for="a-time">Chọn Khung giờ khám *</label>
                    <select id="a-time" name="a_time" required>
                        <option value="08:00">08:00 - 09:00 (Buổi sáng)</option>
                        <option value="09:30">09:30 - 10:30 (Buổi sáng)</option>
                        <option value="14:00">14:00 - 15:00 (Buổi chiều)</option>
                        <option value="15:30">15:30 - 16:30 (Buổi chiều)</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="a-symptoms">Triệu chứng hoặc Lý do khám *</label>
                <textarea id="a-symptoms" name="a_symptoms" rows="3" placeholder="Mô tả sơ lược về các triệu chứng khó chịu hoặc nhu cầu khám sức khỏe..." required></textarea>
            </div>

            <button type="submit" name="btn_datlich" class="btn-primary-action"><i class="fa-regular fa-calendar-check"></i> Xác nhận Đặt lịch khám</button>
        </form>
    </div>

    <!-- SECTION 2: DANH SÁCH LỊCH HẸN CỦA BỆNH NHÂN -->
    <div class="section-box">
        <div class="section-title"><i class="fa-solid fa-list-check"></i> Lịch hẹn khám đã đăng ký của bạn</div>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>MÃ PHIẾU</th>
                        <th>KHOA KHÁM</th>
                        <th>BÁC SĨ</th>
                        <th>NGÀY KHÁM</th>
                        <th>GIỜ KHÁM</th>
                        <th>TRẠNG THÁI</th>
                    </tr>
                </thead>
                <tbody id="appt-list-body">
                    <?php if ($ds_lich): foreach ($ds_lich as $row):
                        $tt = $row['trang_thai'];
                        $cls = $tt === 'Đã khám' ? 'success' : (in_array($tt, ['Chờ phê duyệt', 'Đã phê duyệt'], true) ? 'info' : 'danger');
                        $nhan = $tt === 'Đã phê duyệt' ? 'Đã xác nhận - chờ khám' : $tt;
                    ?>
                        <tr>
                            <td><strong>LK<?php echo str_pad($row['ma_pk'], 3, '0', STR_PAD_LEFT); ?></strong></td>
                            <td><?php echo h($row['chuyen_khoa']); ?><?php echo $row['phong'] ? ' (Phòng ' . (int)$row['phong'] . ')' : ''; ?></td>
                            <td><?php echo $row['ten_bs'] ? 'BS. ' . h($row['ten_bs']) : 'Chưa phân công'; ?></td>
                            <td><?php echo date('d/m/Y', strtotime($row['ngay_kham'])); ?></td>
                            <td><?php echo date('H:i', strtotime($row['ngay_kham'])); ?></td>
                            <td><span class="badge <?php echo $cls; ?>"><?php echo h($nhan); ?></span></td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="6" style="text-align:center;padding:18px;"><?php echo $benhnhan ? 'Bạn chưa có lịch hẹn khám nào.' : 'Vui lòng đăng nhập để xem lịch hẹn của bạn.'; ?></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- FOOTER -->
    <footer>
        <div class="footer-top-row">
            <div class="footer-brand">
                <i class="fa-solid fa-hospital fa-lg" style="color: var(--primary-color);"></i>
                <h3>BỆNH VIỆN ĐA KHOA XÂY DỰNG</h3>
            </div>
            <div class="footer-links">
                <a href="index.php">Trang chủ Bệnh nhân</a>
                <a href="hoso.php">Hồ sơ bệnh nhân</a>
                <a href="patient_notifications.html">Thông báo</a>
                <a href="patient_departments.html">Phòng/Khoa dịch vụ</a>
                <a href="patient_contact.html">Hướng dẫn liên hệ</a>
                <a href="datlich.php">Đặt lịch khám</a>
                <a href="dangnhap.php">Đăng nhập Bệnh nhân</a>
            </div>
        </div>
        <div class="footer-bottom-row">
            <div>© 2026 Bệnh viện Đa khoa Xây dựng. Tất cả quyền được bảo lưu.</div>
            <div>Hotline hỗ trợ kỹ thuật & cấp cứu: 115 - 024.3838.9999</div>
        </div>
    </footer>

</div>

<script>
(function () {
  var dept = document.getElementById('a-dept'), doc = document.getElementById('a-doctor');
  if (!dept || !doc) return;
  function filter() {
    Array.prototype.forEach.call(doc.options, function (o) {
      var ok = !o.dataset.dept || !dept.value || o.dataset.dept === dept.value;
      o.hidden = !ok; o.disabled = !ok;
    });
    if (doc.selectedOptions[0] && doc.selectedOptions[0].disabled) doc.value = 'bs_auto';
  }
  dept.addEventListener('change', filter); filter();
})();
</script>
</body>
</html>