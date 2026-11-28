<?php
require_once __DIR__ . '/../config/db.php';

$benhnhan = isset($_SESSION['benhnhan']) ? $_SESSION['benhnhan'] : null;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Bệnh Viện - Cổng Thông Tin Bệnh Nhân</title>
    <link rel="icon" type="image/png" href="logo.png">
    <!-- Nhúng FontAwesome để dùng Icon đồng bộ với hệ thống Doctor/Admin -->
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

            <!-- Nút đăng nhập & đăng ký dành riêng cho bệnh nhân -->
            <div class="header-auth-actions">
                <?php if ($benhnhan): ?>
                    <a href="hoso.php" class="btn-auth-login"><i class="fa-solid fa-circle-user"></i> <?php echo htmlspecialchars($benhnhan['ho_ten']); ?></a>
                    <a href="dangxuat.php" class="btn-auth-register"><i class="fa-solid fa-right-from-bracket"></i> Đăng xuất</a>
                <?php else: ?>
                    <a href="dangnhap.php" class="btn-auth-login"><i class="fa-solid fa-right-to-bracket"></i> Đăng nhập</a>
                    <a href="dangki.php" class="btn-auth-register"><i class="fa-solid fa-user-plus"></i> Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>

        <!-- Thanh công cụ đúng 5 mục liên kết đầy đủ các trang -->
        <nav class="navbar">
            <a href="hoso.php" class="nav-item"><i class="fa-solid fa-id-card-clip"></i> Hồ sơ</a>
            <a href="patient_notifications.html" class="nav-item"><i class="fa-regular fa-bell"></i> Thông báo</a>
            <a href="patient_departments.html" class="nav-item"><i class="fa-solid fa-clinic-medical"></i> Phòng/Khoa dịch vụ</a>
            <a href="patient_contact.html" class="nav-item"><i class="fa-solid fa-headset"></i> Hướng dẫn liên hệ</a>
            <a href="datlich.php" class="nav-item"><i class="fa-regular fa-calendar-check"></i> Đặt lịch khám</a>
        </nav>
    </header>

    <!-- SECTION 1: HÌNH ẢNH BỆNH VIỆN -->
    <div class="section-box">
        <div class="section-title"><i class="fa-regular fa-images"></i> Một số hình ảnh của bệnh viện</div>
        <div class="scroll-container">
            <div class="main-slider-item">
                <div class="img-placeholder">
                    <i class="fa-solid fa-building-hospital"></i>
                    [Hình ảnh trống 1]
                </div>
                <p style="text-align: center; font-size: 13px;">Khuôn viên toàn cảnh bệnh viện</p>
            </div>
            <div class="main-slider-item">
                <div class="img-placeholder">
                    <i class="fa-solid fa-door-open"></i>
                    [Hình ảnh trống 2]
                </div>
                <p style="text-align: center; font-size: 13px;">Sảnh đón tiếp bệnh nhân</p>
            </div>
            <div class="main-slider-item">
                <div class="img-placeholder">
                    <i class="fa-solid fa-user-nurse"></i>
                    [Hình ảnh trống 3]
                </div>
                <p style="text-align: center; font-size: 13px;">Phòng phẫu thuật hiện đại</p>
            </div>
            <div class="main-slider-item">
                <div class="img-placeholder">
                    <i class="fa-solid fa-bed-pulse"></i>
                    [Hình ảnh trống 4]
                </div>
                <p style="text-align: center; font-size: 13px;">Khu điều trị nội trú</p>
            </div>
        </div>
    </div>

    <!-- CARDS ROW 1: BỐ CỤC 3 CỘT -->
    <div class="cards-row">
        <!-- Ô 1: Giới thiệu về lịch sử -->
        <div class="card-col col-3">
            <div class="section-title"><i class="fa-solid fa-landmark"></i> Giới thiệu về lịch sử</div>
            <div class="scroll-container">
                <div style="min-width: 100%;">
                    <div class="img-placeholder">
                        <i class="fa-solid fa-clock-rotate-left"></i>
                        [Hình ảnh trống]
                    </div>
                    <p>Bệnh viện được thành lập từ năm 1995 với chặng đường phát triển hơn 25 năm phục vụ sức khỏe cộng đồng...</p>
                </div>
            </div>
        </div>

        <!-- Ô 2: Chuyên môn -->
        <div class="card-col col-3">
            <div class="section-title"><i class="fa-solid fa-stethoscope"></i> Chuyên môn</div>
            <div class="scroll-container">
                <div style="min-width: 100%;">
                    <div class="img-placeholder">
                        <i class="fa-solid fa-user-doctor"></i>
                        [Hình ảnh trống]
                    </div>
                    <p>Đội ngũ y bác sĩ giàu kinh nghiệm, chuyên môn cao trong các lĩnh vực Nội khoa, Ngoại khoa, Nhi khoa...</p>
                </div>
            </div>
        </div>

        <!-- Ô 3: Thông tin cơ sở vật chất -->
        <div class="card-col col-3">
            <div class="section-title"><i class="fa-solid fa-microscope"></i> Thông tin cơ sở vật chất</div>
            <div class="scroll-container">
                <div style="min-width: 100%;">
                    <div class="img-placeholder">
                        <i class="fa-solid fa-notes-medical"></i>
                        [Hình ảnh trống]
                    </div>
                    <p>Trang thiết bị máy móc đạt chuẩn quốc tế như máy chụp MRI, CT Scanner, phòng xét nghiệm tự động...</p>
                </div>
            </div>
        </div>
    </div>

    <!-- CARDS ROW 2: BỐ CỤC 4 CỘT -->
    <div class="cards-row">
        <!-- Ô 1: Liệt kê dịch vụ nổi bật -->
        <div class="card-col col-4">
            <div class="section-title"><i class="fa-solid fa-star"></i> Dịch vụ nổi bật</div>
            <div class="scroll-container">
                <div style="min-width: 100%;">
                    <div class="img-placeholder">
                        <i class="fa-solid fa-list-check"></i>
                        [Hình ảnh trống]
                    </div>
                    <p>- Khám sức khỏe tổng quát<br>- Tầm soát ung thư<br>- Dịch vụ cấp cứu 24/7</p>
                </div>
            </div>
        </div>

        <!-- Ô 2: Các khoa -->
        <div class="card-col col-4">
            <div class="section-title"><i class="fa-solid fa-sitemap"></i> Các khoa</div>
            <div class="scroll-container">
                <div style="min-width: 100%;">
                    <div class="img-placeholder">
                        <i class="fa-solid fa-hospital-user"></i>
                        [Hình ảnh trống]
                    </div>
                    <p>Khoa Cấp cứu, Khoa Tim mạch, Khoa X-quang, Khoa Tai Mũi Họng, Khoa Sản...</p>
                </div>
            </div>
        </div>

        <!-- Ô 3: Khoe bằng khen chứng nhận -->
        <div class="card-col col-4">
            <div class="section-title"><i class="fa-solid fa-award"></i> Bằng khen chứng nhận</div>
            <div class="scroll-container">
                <div style="min-width: 100%;">
                    <div class="img-placeholder">
                        <i class="fa-solid fa-certificate"></i>
                        [Hình ảnh trống]
                    </div>
                    <p>Đạt chứng nhận Bệnh viện xuất sắc năm 2022, Huân chương lao động hạng Nhất...</p>
                </div>
            </div>
        </div>

        <!-- Ô 4: Chỗ dán nhãn video và gg map -->
        <div class="card-col col-4">
            <div class="section-title"><i class="fa-solid fa-map-location-dot"></i> Video & Bản đồ</div>
            <div class="scroll-container">
                <div style="min-width: 100%;">
                    <div class="img-placeholder">
                        <i class="fa-solid fa-video"></i>
                        [Khung Video / Bản đồ]
                    </div>
                    <p>Địa chỉ: 123 Đường ABC, Quận XYZ, TP.HCM.<br>Xem bản đồ chỉ đường và video giới thiệu.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER ĐỒNG BỘ GIAO DIỆN -->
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
                <a href="bacsi/login.html">Cổng Nội bộ (Doctor/Admin)</a>
            </div>
        </div>
        <div class="footer-bottom-row">
            <div>© 2026 Bệnh viện Đa khoa Xây dựng. Tất cả quyền được bảo lưu.</div>
            <div>Hotline hỗ trợ kỹ thuật & cấp cứu: 115 - 024.3838.9999</div>
        </div>
    </footer>

</div>

</body>
</html>
