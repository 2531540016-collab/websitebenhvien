<?php
require_once __DIR__ . '/../../config/db.php';

function get_db() {
    // Kết nối dùng chung với /bacsi và /benhvien: xem config/db.php
    return db();
}

function require_admin() {
    if (empty($_SESSION['admin'])) {
        header('Location: login.php');
        exit;
    }
}

function admin_user() {
    return $_SESSION['admin'] ?? null;
}

function flash_admin($msg = '', $type = 'ok') {
    if ($msg !== '') {
        $_SESSION['flash_admin'] = [$msg, $type];
    } else {
        $f = $_SESSION['flash_admin'] ?? null;
        unset($_SESSION['flash_admin']);
        return $f;
    }
}

function show_flash_admin() {
    if ($f = flash_admin()) {
        $class = $f[1] === 'ok' ? 'alert-success' : 'alert-danger';
        echo "<div class='alert {$class}' style='padding:12px 16px; margin-bottom:16px; border-radius:8px; background:" . ($f[1] === 'ok' ? '#d1fae5; color:#065f46;' : '#fee2e2; color:#991b1b;') . "'>" . htmlspecialchars($f[0]) . "</div>";
    }
}

function e_admin($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function loginAdmin($username, $password, $otp = '') {
    $db = get_db();
    $username = trim($username);
    $stmt = $db->prepare("SELECT * FROM TAI_KHOAN WHERE LOWER(ten_dang_nhap) = LOWER(?) AND vai_tro = 'admin'");
    $stmt->execute([$username]);
    $u = $stmt->fetch();
    if ($u) {
        $isCorrect = ($password === $u['mat_khau']) || (!empty($u['mat_khau']) && str_starts_with($u['mat_khau'], '$2y$') && password_verify($password, $u['mat_khau']));
        if ($isCorrect) {
            if (!empty($u['ma_otp']) && $u['ma_otp'] !== trim($otp)) {
                return [false, "Mã OTP không chính xác."];
            }
            return [true, $u];
        }
    }
    return [false, "Tên đăng nhập hoặc mật khẩu không đúng."];
}

function getDashboardStats() {
    $db = get_db();
    return [
        'tong_bn'    => (int)$db->query("SELECT COUNT(*) FROM BENH_NHAN")->fetchColumn(),
        'hen_hom_nay'=> (int)$db->query("SELECT COUNT(*) FROM PHIEU_KHAM WHERE DATE(ngay_kham) = CURRENT_DATE()")->fetchColumn(),
        'bs_truc'    => (int)$db->query("SELECT COUNT(*) FROM BAC_SI WHERE trang_thai = 'Đang làm'")->fetchColumn(),
        'lich_cho'   => (int)$db->query("SELECT COUNT(*) FROM PHIEU_KHAM WHERE trang_thai = 'Chờ phê duyệt'")->fetchColumn(),
        'bs_nghi'    => (int)$db->query("SELECT COUNT(*) FROM BAC_SI WHERE trang_thai = 'Nghỉ'")->fetchColumn()
    ];
}

function updateAppointmentStatus($ma_pk, $status) {
    $db = get_db();
    $stmt = $db->prepare("UPDATE PHIEU_KHAM SET trang_thai = ? WHERE ma_pk = ?");
    return $stmt->execute([$status, (int)$ma_pk]);
}

function changeAppointmentDoctor($ma_pk, $ma_bs_moi, $ly_do) {
    $db = get_db();
    try {
        $db->beginTransaction();
        $stmt = $db->prepare("SELECT ma_bn FROM PHIEU_KHAM WHERE ma_pk = ?");
        $stmt->execute([(int)$ma_pk]);
        $ma_bn = $stmt->fetchColumn();
        if (!$ma_bn) { $db->rollBack(); return false; }

        $stmt2 = $db->prepare("UPDATE PHIEU_KHAM SET ma_bs = ?, ly_do_doi_bs = ? WHERE ma_pk = ?");
        $stmt2->execute([(int)$ma_bs_moi, trim($ly_do), (int)$ma_pk]);

        $stmt3 = $db->prepare("INSERT INTO THONG_BAO (ma_bn, noi_dung) VALUES (?, ?)");
        $noi_dung = "Lịch khám LK" . str_pad($ma_pk, 3, '0', STR_PAD_LEFT) . " của bạn đã được chuyển bác sĩ phụ trách. Lý do: " . trim($ly_do);
        $stmt3->execute([$ma_bn, $noi_dung]);

        $db->commit();
        return true;
    } catch (Exception $e) {
        $db->rollBack();
        return false;
    }
}

function getAppointmentsWithDoctorOnLeave() {
    $db = get_db();
    $sql = "SELECT pk.*, bn.ho_ten AS ten_bn, bs.ho_ten AS ten_bs 
            FROM PHIEU_KHAM pk
            JOIN BENH_NHAN bn ON pk.ma_bn = bn.ma_bn
            JOIN BAC_SI bs ON pk.ma_bs = bs.ma_bs
            WHERE pk.trang_thai IN ('Chờ phê duyệt', 'Đã phê duyệt') AND bs.trang_thai = 'Nghỉ'";
    return $db->query($sql)->fetchAll();
}
?>