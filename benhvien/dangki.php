<?php
require_once __DIR__ . '/../config/db.php';
if (isset($_SESSION['benhnhan'])) {
    header("Location: index.php");
    exit();
}

// 100% PHP: Nhận thông báo lỗi từ Session Flash hoặc URL GET
$error_msg = isset($_SESSION['flash_error']) ? $_SESSION['flash_error'] : (isset($_GET['error']) ? trim($_GET['error']) : '');
unset($_SESSION['flash_error']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký Tài khoản Bệnh nhân - Bệnh viện Đa khoa Xây dựng</title>
    <link rel="icon" type="image/png" href="logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="patient-auth.css">
</head>
<body>
    <div class="auth-container">
        <!-- BÊN TRÁI: GIỚI THIỆU THÀNH VIÊN BỆNH NHÂN -->
        <aside class="auth-brand">
            <div class="logo">
                <div class="logo-icon"><i class="fa-solid fa-hospital"></i></div>
                <div class="logo-text">
                    <h2>Bệnh viện XXX</h2>
                    <span>PATIENT PORTAL</span>
                </div>
            </div>
            
            <div class="brand-copy">
                <h1>Tạo tài khoản Bệnh nhân mới</h1>
                <p>Đăng ký tài khoản cá nhân giúp bạn chủ động đăng ký khám bệnh, theo dõi hồ sơ y tế gia đình và giảm thời gian chờ đợi tại viện.</p>
                <ul class="brand-features">
                    <li><i class="fa-solid fa-circle-check"></i> Đặt lịch khám nhanh chóng 24/7</li>
                    <li><i class="fa-solid fa-circle-check"></i> Xem lịch sử khám & đơn thuốc điện tử</li>
                    <li><i class="fa-solid fa-circle-check"></i> Bảo mật tuyệt đối thông tin y tế</li>
                </ul>
            </div>
            
            <div class="brand-foot">© 2026 Bệnh viện Đa khoa Xây dựng</div>
        </aside>

        <!-- BÊN PHẢI: FORM ĐĂNG KÝ -->
        <main class="auth-main">
            <form class="auth-card auth-card-wide" id="patient-register-form" method="POST" action="process.php">
                <input type="hidden" name="action" value="register">
                <div>
                    <h2>Đăng ký Tài khoản Bệnh nhân</h2>
                </div>
                <p class="lead">Vui lòng điền đầy đủ các thông tin có dấu (*) để tạo hồ sơ bệnh án điện tử.</p>

                <!-- THÔNG BÁO LỖI BẰNG 100% PHP -->
                <?php if (!empty($error_msg)): ?>
                    <div class="form-msg error" role="alert" style="display: block; margin-bottom: 15px; padding: 12px 14px; background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; border-radius: 8px; font-weight: 600;">
                        <i class="fa-solid fa-triangle-exclamation"></i> <?php echo htmlspecialchars($error_msg); ?>
                    </div>
                <?php endif; ?>

                <div class="form-grid-2">
                    <label class="field" for="fullname">Họ và tên *
                        <span class="input-wrap">
                            <i class="fa-solid fa-user"></i>
                            <input id="fullname" name="fullname" placeholder="Ví dụ: Nguyễn Văn An" required>
                        </span>
                    </label>

                    <label class="field" for="phone">Số điện thoại *
                        <span class="input-wrap">
                            <i class="fa-solid fa-phone"></i>
                            <input id="phone" name="phone" type="tel" placeholder="Ví dụ: 0912345678" required>
                        </span>
                    </label>

                    <label class="field" for="email">Địa chỉ Email *
                        <span class="input-wrap">
                            <i class="fa-solid fa-envelope"></i>
                            <input id="email" name="email" type="email" placeholder="example@email.com" required>
                        </span>
                    </label>

                    <label class="field" for="dob">Ngày tháng năm sinh
                        <span class="input-wrap">
                            <i class="fa-solid fa-calendar"></i>
                            <input id="dob" name="dob" type="date">
                        </span>
                    </label>

                    <label class="field" for="password">Mật khẩu (tối thiểu 6 ký tự) *
                        <span class="input-wrap">
                            <i class="fa-solid fa-lock"></i>
                            <input id="password" name="password" type="password" placeholder="Tạo mật khẩu an toàn" required minlength="6">
                        </span>
                    </label>

                    <label class="field" for="confirm-pw">Xác nhận lại mật khẩu *
                        <span class="input-wrap">
                            <i class="fa-solid fa-shield-halved"></i>
                            <input id="confirm-pw" name="confirm-pw" type="password" placeholder="Nhập lại mật khẩu trên" required minlength="6">
                        </span>
                    </label>

                    <label class="field" for="gender">Giới tính
                        <span class="input-wrap">
                            <i class="fa-solid fa-venus-mars"></i>
                            <select id="gender" name="gender">
                                <option value="Nam">Nam</option>
                                <option value="Nữ">Nữ</option>
                                <option value="Khác">Khác</option>
                            </select>
                        </span>
                    </label>

                    <label class="field" for="cccd">Số CCCD (12 số)
                        <span class="input-wrap">
                            <i class="fa-solid fa-id-card"></i>
                            <input id="cccd" name="cccd" inputmode="numeric" maxlength="12" pattern="\d{12}" placeholder="Giúp bác sĩ tra cứu hồ sơ của bạn">
                        </span>
                    </label>

                    <label class="field" for="address">Địa chỉ thường trú
                        <span class="input-wrap">
                            <i class="fa-solid fa-location-dot"></i>
                            <input id="address" name="address" placeholder="Số nhà, đường, phường/xã, quận/huyện">
                        </span>
                    </label>
                </div>

                <div class="terms-wrap">
                    <label class="remember">
                        <input type="checkbox" id="terms" name="terms" required checked>
                        <span>Tôi cam kết thông tin khai báo là hoàn toàn chính xác và đồng ý với điều khoản bảo mật của Bệnh viện.</span>
                    </label>
                </div>

                <button class="btn-primary" type="submit" name="btn_dangky" id="submit-btn">Đăng ký tài khoản</button>

                <div class="auth-alt">
                    Đã có tài khoản Bệnh nhân? <a href="dangnhap.php">Đăng nhập ngay</a>
                </div>
            </form>
        </main>
    </div>
</body>
</html>
