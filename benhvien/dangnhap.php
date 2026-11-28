<?php
require_once __DIR__ . '/../config/db.php';
if (isset($_SESSION['benhnhan'])) {
    header("Location: index.php");
    exit();
}

// 100% PHP: Nhận thông báo lỗi hoặc thành công từ Session Flash hoặc URL GET
$error_msg = isset($_SESSION['flash_error']) ? $_SESSION['flash_error'] : (isset($_GET['error']) ? trim($_GET['error']) : '');
unset($_SESSION['flash_error']);

$success_msg = isset($_SESSION['flash_success']) ? $_SESSION['flash_success'] : (isset($_GET['success']) ? trim($_GET['success']) : '');
unset($_SESSION['flash_success']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Bệnh nhân - Bệnh viện Đa khoa Xây dựng</title>
    <link rel="icon" type="image/png" href="logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="patient-auth.css">
</head>
<body>
    <div class="auth-container">
        <!-- BÊN TRÁI: GIỚI THIỆU CỔNG BỆNH NHÂN -->
        <aside class="auth-brand">
            <div class="logo">
                <div class="logo-icon"><i class="fa-solid fa-hospital"></i></div>
                <div class="logo-text">
                    <h2>Bệnh viện XXX</h2>
                    <span>PATIENT PORTAL</span>
                </div>
            </div>
            
            <div class="brand-copy">
                <h1>Cổng thông tin & Tra cứu sức khỏe dành cho Bệnh nhân</h1>
                <p>Đăng nhập để đặt lịch khám online, xem kết quả xét nghiệm, quản lý hồ sơ bệnh án cá nhân và nhận thông báo từ bác sĩ.</p>
                <ul class="brand-features">
                    <li><i class="fa-solid fa-circle-check"></i> Đặt lịch khám nhanh chóng 24/7</li>
                    <li><i class="fa-solid fa-circle-check"></i> Xem lịch sử khám & đơn thuốc điện tử</li>
                    <li><i class="fa-solid fa-circle-check"></i> Bảo mật tuyệt đối thông tin y tế</li>
                </ul>
            </div>
            
            <div class="brand-foot">© 2026 Bệnh viện Đa khoa Xây dựng</div>
        </aside>

        <!-- BÊN PHẢI: FORM ĐĂNG NHẬP -->
        <main class="auth-main">
            <form class="auth-card" id="patient-login-form" method="POST" action="process.php">
                <input type="hidden" name="action" value="login">
                <div>
                    <h2>Đăng nhập Bệnh nhân</h2>
                </div>
                <p class="lead">Nhập Số điện thoại / Email và mật khẩu để tiếp tục.</p>

                <!-- THÔNG BÁO LỖI HOẶC THÀNH CÔNG BẰNG 100% PHP -->
                <?php if (!empty($error_msg)): ?>
                    <div class="form-msg error" role="alert" style="display: block; margin-bottom: 15px; padding: 12px 14px; background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; border-radius: 8px; font-weight: 600;">
                        <i class="fa-solid fa-triangle-exclamation"></i> <?php echo htmlspecialchars($error_msg); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($success_msg)): ?>
                    <div class="form-msg success" role="alert" style="display: block; margin-bottom: 15px; padding: 12px 14px; background: #e6fffa; color: #0d9488; border: 1px solid #b2f5ea; border-radius: 8px; font-weight: 600;">
                        <i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($success_msg); ?>
                    </div>
                <?php endif; ?>

                <label class="field" for="phone">Số điện thoại / Email
                    <span class="input-wrap">
                        <i class="fa-solid fa-phone"></i>
                        <input id="phone" name="phone" placeholder="Ví dụ: 0901234567 hoặc hoa.nt@gmail.com" required>
                    </span>
                </label>

                <label class="field" for="password">Mật khẩu
                    <span class="input-wrap">
                        <i class="fa-solid fa-lock"></i>
                        <input id="password" name="password" type="password" placeholder="Nhập mật khẩu" required>
                    </span>
                </label>

                <div class="row-between">
                    <label class="remember"><input type="checkbox" id="remember" name="remember" checked> Ghi nhớ đăng nhập</label>
                    <a href="mailto:hotro@benhvien.vn" class="link-btn">Quên mật khẩu?</a>
                </div>

                <button class="btn-primary" type="submit" name="btn_dangnhap" id="submit-btn">Đăng nhập</button>

                <div class="auth-alt">
                    Chưa có tài khoản? <a href="dangki.php">Đăng ký ngay</a>
                </div>

                <div class="emergency-note">
                    <i class="fa-solid fa-phone-volume"></i> Cấp cứu 24/7: <strong>115</strong> hoặc <strong>024.3838.9999</strong>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
