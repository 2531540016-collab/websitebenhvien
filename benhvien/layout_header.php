<?php
// Header + thanh điều hướng DÙNG CHUNG cho các trang bệnh nhân (thongbao / phongkhoa / lienhe).
// Trước khi include, trang gọi cần đặt:  $trang_hien_tai = 'thongbao';  $tieu_de = '...';
require_once __DIR__ . '/../config/db.php';   // session_start() + db() nằm trong file này

if (!function_exists('h')) {
    function h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
}

$benhnhan       = $_SESSION['benhnhan'] ?? null;      // null = chưa đăng nhập
$trang_hien_tai = $trang_hien_tai ?? '';
$tieu_de        = $tieu_de ?? 'Cổng thông tin bệnh nhân';

$menu = [
    'hoso'      => ['hoso.php',      'fa-solid fa-id-card-clip',      'Hồ sơ'],
    'thongbao'  => ['thongbao.php',  'fa-regular fa-bell',            'Thông báo'],
    'phongkhoa' => ['phongkhoa.php', 'fa-solid fa-clinic-medical',    'Phòng/Khoa dịch vụ'],
    'lienhe'    => ['lienhe.php',    'fa-solid fa-headset',           'Hướng dẫn liên hệ'],
    'datlich'   => ['datlich.php',   'fa-regular fa-calendar-check',  'Đặt lịch khám'],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo h($tieu_de); ?> - Bệnh viện XXX</title>
    <link rel="icon" type="image/png" href="logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="trang_web_b_nh_vi_n.css">
</head>
<body>

<div class="container">

    <header>
        <div class="header-top">
            <a href="index.php" class="logo-box" style="text-decoration:none;color:inherit;">
                <div class="logo-icon-badge"><i class="fa-solid fa-hospital"></i></div>
                <div class="logo-text-wrap">
                    <h2>HEALTHCHECK</h2>
                    <span>PATIENT PORTAL</span>
                </div>
            </a>

            <div class="header-info">
                <div class="hospital-title">
                    <i class="fa-solid fa-heart-pulse"></i> BỆNH VIỆN XXX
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
            <?php foreach ($menu as $key => [$href, $icon, $nhan]): ?>
                <a href="<?php echo $href; ?>" class="nav-item<?php echo $key === $trang_hien_tai ? ' active' : ''; ?>"><i class="<?php echo $icon; ?>"></i> <?php echo $nhan; ?></a>
            <?php endforeach; ?>
        </nav>
    </header>
