<?php
$trang_hien_tai = 'lienhe';
$tieu_de        = 'Hướng Dẫn Liên Hệ';
require_once __DIR__ . '/layout_header.php';

$thongbao = $_SESSION['flash_ok'] ?? '';  unset($_SESSION['flash_ok']);
$loi      = '';

$ds_dich_vu = [
    'Tư vấn chung'            => 'Tư vấn chung',
    'Khoa Tim mạch'           => 'Khoa Tim mạch',
    'Khoa Nhi'                => 'Khoa Nhi',
    'Khoa Ngoại tổng hợp'     => 'Khoa Ngoại tổng hợp',
    'Thủ tục Bảo hiểm Y tế'   => 'Thủ tục Bảo hiểm Y tế',
];

// Giá trị điền sẵn (lấy từ tài khoản đang đăng nhập, hoặc giữ lại khi nhập lỗi)
$f = [
    'name'    => $benhnhan['ho_ten']        ?? '',
    'phone'   => $benhnhan['so_dien_thoai'] ?? '',
    'email'   => $benhnhan['email']         ?? '',
    'dept'    => 'Tư vấn chung',
    'message' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_lienhe'])) {
    foreach ($f as $k => $_) $f[$k] = trim($_POST["c_$k"] ?? '');

    if ($f['name'] === '' || $f['phone'] === '' || $f['message'] === '') {
        $loi = 'Vui lòng nhập Họ tên, Số điện thoại và Nội dung thắc mắc!';
    } elseif (!preg_match('/^0\d{9}$/', $f['phone'])) {
        $loi = 'Số điện thoại gồm 10 số, bắt đầu bằng 0!';
    } elseif ($f['email'] !== '' && !filter_var($f['email'], FILTER_VALIDATE_EMAIL)) {
        $loi = 'Địa chỉ email không đúng định dạng!';
    } elseif (!isset($ds_dich_vu[$f['dept']])) {
        $loi = 'Khoa / dịch vụ không hợp lệ!';
    } else {
        // TODO (nếu cần lưu): INSERT vào bảng LIEN_HE trong DB BenhVien
        $_SESSION['flash_ok'] = 'Cảm ơn bạn đã gửi thắc mắc! Bộ phận Chăm sóc khách hàng sẽ phản hồi qua điện thoại/email trong thời gian sớm nhất.';
        header('Location: lienhe.php');     // tránh gửi lại form khi F5
        exit();
    }
}
?>

    <?php if ($thongbao): ?>
        <div style="padding: 12px 16px; background: #e6fffa; color: #0d9488; border: 1px solid #b2f5ea; border-radius: 8px; margin-bottom: 20px; font-weight: 600;">
            <i class="fa-solid fa-circle-check"></i> <?php echo h($thongbao); ?>
        </div>
    <?php endif; ?>
    <?php if ($loi): ?>
        <div style="padding: 12px 16px; background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; border-radius: 8px; margin-bottom: 20px; font-weight: 600;">
            <i class="fa-solid fa-triangle-exclamation"></i> <?php echo h($loi); ?>
        </div>
    <?php endif; ?>

    <!-- SECTION 1: THÔNG TIN LIÊN HỆ -->
    <div class="section-box">
        <div class="section-title"><i class="fa-solid fa-address-book"></i> Thông tin liên hệ & Đường dây nóng</div>
        <div class="cards-row">
            <div class="card-col col-3">
                <div class="section-title"><i class="fa-solid fa-location-dot"></i> Địa chỉ chính</div>
                <p><strong>Bệnh viện XXX</strong><br>123 Đường Nguyễn Trãi, Phường Thanh Xuân, Hà Nội.</p>
                <span class="badge info" style="margin-top: 10px; display: inline-block;">Cổng chính: 123 Nguyễn Trãi</span>
            </div>
            <div class="card-col col-3">
                <div class="section-title"><i class="fa-solid fa-phone"></i> Số điện thoại hỗ trợ</div>
                <p><strong>Cấp cứu 24/7:</strong> 115 - 024.3838.9999<br><strong>Tổng đài đặt khám:</strong> 1900 6868<br><strong>Chăm sóc khách hàng:</strong> 024.3838.8888</p>
            </div>
            <div class="card-col col-3">
                <div class="section-title"><i class="fa-solid fa-clock"></i> Thời gian làm việc</div>
                <p><strong>Khám thường:</strong> Thứ 2 - Thứ 7 (07:00 - 17:00)<br><strong>Khám yêu cầu:</strong> Chủ nhật (07:30 - 12:00)<br><strong>Khoa Cấp cứu:</strong> Phục vụ 24/24h liên tục.</p>
            </div>
        </div>
    </div>

    <!-- SECTION 2: GỬI THẮC MẮC TRỰC TUYẾN -->
    <div class="section-box">
        <div class="section-title"><i class="fa-solid fa-paper-plane"></i> Gửi câu hỏi / Yêu cầu tư vấn trực tuyến</div>
        <form id="contact-form" method="POST" action="lienhe.php">
            <div class="form-row-2">
                <div class="form-group">
                    <label for="c-name">Họ và tên bệnh nhân *</label>
                    <input type="text" id="c-name" name="c_name" value="<?php echo h($f['name']); ?>" placeholder="Nhập họ tên của bạn" required>
                </div>
                <div class="form-group">
                    <label for="c-phone">Số điện thoại liên hệ *</label>
                    <input type="tel" id="c-phone" name="c_phone" value="<?php echo h($f['phone']); ?>" placeholder="Nhập số điện thoại" required>
                </div>
            </div>
            <div class="form-row-2">
                <div class="form-group">
                    <label for="c-email">Địa chỉ Email</label>
                    <input type="email" id="c-email" name="c_email" value="<?php echo h($f['email']); ?>" placeholder="example@gmail.com">
                </div>
                <div class="form-group">
                    <label for="c-dept">Khoa / Dịch vụ cần hỏi</label>
                    <select id="c-dept" name="c_dept">
                        <?php foreach ($ds_dich_vu as $val => $nhan): ?>
                            <option value="<?php echo h($val); ?>"<?php echo $f['dept'] === $val ? ' selected' : ''; ?>><?php echo h($nhan); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label for="c-message">Nội dung thắc mắc / Yêu cầu hỗ trợ *</label>
                <textarea id="c-message" name="c_message" rows="4" placeholder="Nhập chi tiết nội dung bạn cần bệnh viện giải đáp..." required><?php echo h($f['message']); ?></textarea>
            </div>
            <button type="submit" name="btn_lienhe" class="btn-primary-action"><i class="fa-solid fa-paper-plane"></i> Gửi thắc mắc</button>
        </form>
    </div>

<?php require __DIR__ . '/layout_footer.php'; ?>
