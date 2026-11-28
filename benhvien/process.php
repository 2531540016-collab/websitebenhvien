<?php
// Xử lý đăng ký / đăng nhập bệnh nhân trên CSDL dùng chung "BenhVien" (bảng BENH_NHAN)
require_once __DIR__ . '/../config/db.php';

function back(string $page, string $key, string $msg): void {
    $_SESSION[$key] = $msg;
    header("Location: $page");
    exit();
}

// ========================================================
// 1. ĐĂNG KÝ TÀI KHOẢN (form dangki.php)
// ========================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'register') {
    $ho_ten        = trim($_POST['fullname'] ?? '');
    $so_dien_thoai = trim($_POST['phone'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $password      = (string)($_POST['password'] ?? '');
    $re_password   = (string)($_POST['confirm-pw'] ?? '');
    $ngay_sinh     = trim($_POST['dob'] ?? '') ?: null;
    $gioi_tinh     = trim($_POST['gender'] ?? 'Nam');
    $dia_chi       = trim($_POST['address'] ?? '') ?: null;
    $cccd          = preg_replace('/\D/', '', $_POST['cccd'] ?? '') ?: null;

    if ($ho_ten === '' || $email === '' || $so_dien_thoai === '' || $password === '') {
        back('dangki.php', 'flash_error', 'Vui lòng điền đầy đủ các thông tin bắt buộc (*)!');
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        back('dangki.php', 'flash_error', 'Địa chỉ email không đúng định dạng!');
    }
    if (!preg_match('/^0\d{9}$/', $so_dien_thoai)) {
        back('dangki.php', 'flash_error', 'Số điện thoại gồm 10 số, bắt đầu bằng 0!');
    }
    if (strlen($password) < 6) {
        back('dangki.php', 'flash_error', 'Mật khẩu phải chứa ít nhất 6 ký tự!');
    }
    if ($password !== $re_password) {
        back('dangki.php', 'flash_error', 'Mật khẩu xác nhận không khớp!');
    }
    if (!in_array($gioi_tinh, ['Nam', 'Nữ', 'Khác'], true)) $gioi_tinh = 'Nam';
    if ($cccd !== null && strlen($cccd) !== 12) {
        back('dangki.php', 'flash_error', 'Số CCCD gồm đúng 12 chữ số!');
    }

    $st = db()->prepare('SELECT 1 FROM BENH_NHAN WHERE email = ? OR so_dien_thoai = ? OR (? IS NOT NULL AND cccd = ?) LIMIT 1');
    $st->execute([$email, $so_dien_thoai, $cccd, $cccd]);
    if ($st->fetchColumn()) {
        back('dangki.php', 'flash_error', 'Email, Số điện thoại hoặc CCCD đã được đăng ký trước đó!');
    }

    try {
        db()->prepare('INSERT INTO BENH_NHAN (ho_ten, so_dien_thoai, email, mat_khau, ngay_sinh, gioi_tinh, dia_chi, cccd)
                       VALUES (?, ?, ?, ?, ?, ?, ?, ?)')
            ->execute([$ho_ten, $so_dien_thoai, $email, password_hash($password, PASSWORD_DEFAULT), $ngay_sinh, $gioi_tinh, $dia_chi, $cccd]);
    } catch (PDOException $e) {
        back('dangki.php', 'flash_error', 'Đăng ký thất bại, vui lòng kiểm tra lại thông tin.');
    }
    back('dangnhap.php', 'flash_success', 'Đăng ký tài khoản bệnh nhân thành công! Vui lòng đăng nhập.');
}

// ========================================================
// 2. ĐĂNG NHẬP (form dangnhap.php): SĐT / Email / mã BN001
// ========================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'login') {
    $login_input = trim($_POST['phone'] ?? '');
    $password    = (string)($_POST['password'] ?? '');

    if ($login_input === '' || $password === '') {
        back('dangnhap.php', 'flash_error', 'Vui lòng nhập số điện thoại / email và mật khẩu!');
    }

    $ma_bn = 0;
    if (preg_match('/^BN-?(\d+)$/i', $login_input, $m)) $ma_bn = (int)$m[1];

    $st = db()->prepare('SELECT * FROM BENH_NHAN WHERE email = ? OR so_dien_thoai = ? OR ma_bn = ? LIMIT 1');
    $st->execute([$login_input, $login_input, $ma_bn]);
    $bn = $st->fetch();

    if (!$bn) {
        back('dangnhap.php', 'flash_error', 'Tài khoản không tồn tại trong hệ thống!');
    }
    if (empty($bn['mat_khau']) || !password_verify($password, $bn['mat_khau'])) {
        back('dangnhap.php', 'flash_error', 'Mật khẩu không chính xác!');
    }

    unset($bn['mat_khau']);              // không giữ hash mật khẩu trong session
    session_regenerate_id(true);
    $_SESSION['benhnhan'] = $bn;
    header('Location: index.php');
    exit();
}

header('Location: dangnhap.php');
exit();
