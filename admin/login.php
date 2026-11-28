<?php
require_once __DIR__ . '/includes/functions_admin.php';
if (admin_user()) { header('Location: index.php'); exit; }

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = trim($_POST['username'] ?? '');
    $pass = $_POST['password'] ?? '';
    $otp  = trim($_POST['otp'] ?? '');

    [$ok, $res] = loginAdmin($user, $pass, $otp);
    if ($ok) {
        $_SESSION['admin'] = $res;
        header('Location: index.php');
        exit;
    } else {
        $err = $res;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Admin - HealthCheck</title>
    <link rel="icon" type="image/png" href="../logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/admin/css/admin.css">
    <link rel="stylesheet" href="/admin/css/login.css">
</head>
<body>
<div class="login-page">
    <div class="login-brand">
        <div class="logo">
            <div class="logo-text">
                <h2>Bệnh viện Đa khoa</h2>
                <span>CỔNG QUẢN TRỊ VIÊN</span>
            </div>
        </div>
        <div class="brand-copy">
            <h1>Hệ thống Quản lý Bệnh viện & Đặt lịch Khám</h1>
            <p>Đăng nhập để điều hành lịch khám, quản lý danh sách bệnh nhân và đội ngũ bác sĩ.</p>
        </div>
        <div class="brand-foot">&copy; <?= date('Y') ?> HealthCheck Admin Portal</div>
    </div>
    <main class="login-main">
        <form class="login-card" method="post">
            <h2>Đăng nhập Hệ thống</h2>
            <?php if ($err): ?>
                <div style="color: #ef4444; background: #fee2e2; padding: 10px 14px; border-radius: 6px; font-size: 14px;"><?= e_admin($err) ?></div>
            <?php endif; ?>
            <label class="field" style="display:flex;flex-direction:column;gap:6px;">Tên đăng nhập
                <input type="text" name="username" required value="admin" style="padding:10px;border:1px solid #cbd5e1;border-radius:6px;">
            </label>
            <label class="field" style="display:flex;flex-direction:column;gap:6px;">Mật khẩu
                <input type="password" name="password" required style="padding:10px;border:1px solid #cbd5e1;border-radius:6px;">
            </label>
            <label class="field" style="display:flex;flex-direction:column;gap:6px;">Mã OTP (6 số)
                <input type="text" name="otp" placeholder="Nhập OTP nếu có" style="padding:10px;border:1px solid #cbd5e1;border-radius:6px;">
            </label>
            <button type="submit" class="btn-primary" style="padding:12px;margin-top:10px;cursor:pointer;">Đăng nhập Quản trị</button>
        </form>
    </main>
</div>
</body>
</html>