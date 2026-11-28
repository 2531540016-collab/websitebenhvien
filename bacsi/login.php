<?php
require_once __DIR__ . '/includes/auth.php';
if (!empty($_SESSION['ma_bs'])) bs_redirect('index.php');

$err = '';
$u = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['u'] ?? '');
    $p = (string)($_POST['p'] ?? '');

    if ($u === '' || $p === '') {
        $err = 'Vui lòng nhập tài khoản và mật khẩu.';
    } else {
        // Đăng nhập bằng mã bác sĩ (số) hoặc email
        $st = db()->prepare('SELECT ma_bs, mat_khau FROM BAC_SI WHERE email = ? OR ma_bs = ? LIMIT 1');
        $st->execute([$u, ctype_digit($u) ? (int)$u : 0]);
        $bs = $st->fetch();
        if ($bs && !empty($bs['mat_khau']) && password_verify($p, $bs['mat_khau'])) {
            session_regenerate_id(true);
            $_SESSION['ma_bs'] = (int)$bs['ma_bs'];
            bs_redirect('index.php');
        }
        $err = 'Tài khoản hoặc mật khẩu không đúng.';
    }
}
?><!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - HealthCheck</title>
    <link rel="icon" type="image/png" href="logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="users.css">
    <style>
        .login-wrap { min-height: 100vh; min-height: 100dvh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .login-card { width: min(420px, 100%); background: var(--white); border-radius: 12px; box-shadow: 0 10px 40px rgba(15,23,42,0.08); padding: 32px; }
        .login-brand { display: flex; align-items: center; gap: 14px; margin-bottom: 24px; }
        .login-brand img { width: 48px; height: 48px; object-fit: contain; }
        .login-brand h1 { font-size: 20px; font-weight: 600; line-height: 1.2; }
        .login-brand span { font-size: 11px; color: var(--text-gray); letter-spacing: 1px; }
        .login-form { display: flex; flex-direction: column; gap: 16px; }
        .pw-box { position: relative; display: flex; }
        .pw-box input { flex: 1; padding-right: 44px; }
        .pw-toggle { position: absolute; right: 4px; top: 50%; transform: translateY(-50%); background: none; border: 0; color: var(--text-gray); padding: 8px 10px; }
        .pw-toggle:hover { color: var(--text-dark); }
        .login-msg { font-size: 13px; padding: 10px 14px; border-radius: 8px; background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }
        .login-form .btn-primary { width: 100%; padding: 11px 16px; font-size: 15px; }
        .login-hint { margin-top: 18px; font-size: 12px; color: var(--text-gray); text-align: center; }
    </style>
</head>
<body>
    <main class="login-wrap">
        <section class="login-card">
            <div class="login-brand">
                <img src="logo.png" alt="Logo Bệnh viện XXX">
                <div><h1>Bệnh viện XXX</h1><span>DOCTOR PORTAL</span></div>
            </div>
            <form class="login-form" method="post" autocomplete="on">
                <?php if ($err): ?><div class="login-msg" role="alert"><?= h($err) ?></div><?php endif; ?>
                <label class="field">Mã bác sĩ hoặc email
                    <input type="text" name="u" value="<?= h($u) ?>" autocomplete="username" autofocus required>
                </label>
                <label class="field">Mật khẩu
                    <div class="pw-box">
                        <input type="password" name="p" id="p" autocomplete="current-password" required>
                        <button type="button" class="pw-toggle" id="pw-toggle" aria-label="Hiện mật khẩu"><i class="fa-regular fa-eye"></i></button>
                    </div>
                </label>
                <button type="submit" class="btn-primary">Đăng nhập</button>
            </form>
            <p class="login-hint">Quên mật khẩu? Vui lòng liên hệ quản trị viên.</p>
        </section>
    </main>
<script>
document.getElementById("pw-toggle").addEventListener("click", function () {
  var p = document.getElementById("p"), show = p.type === "password";
  p.type = show ? "text" : "password";
  this.firstElementChild.className = show ? "fa-regular fa-eye-slash" : "fa-regular fa-eye";
});
</script>
</body>
</html>
