<?php require_once __DIR__ . '/functions_admin.php'; require_admin(); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e_admin($title ?? 'Admin Portal') ?> - HealthCheck</title>
    <link rel="icon" type="image/png" href="../logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/admin/css/admin.css">
    <link rel="stylesheet" href="/admin/css/users.css">
</head>
<body>
    <div class="app-container">

        <aside class="sidebar" id="sidebar" aria-label="Menu chính">
            <div class="logo">
                <div class="logo-icon"><img src="logo.png" alt="Logo Bệnh viện"></div>
                <div class="logo-text">
                    <h2>Bệnh viện đa khoa</h2>
                    <span>ADMIN PORTAL</span>
                </div>
            </div>
            <ul class="menu">
                <li class="<?= ($page ?? '') === 'dashboard' ? 'active' : '' ?>"><a href="index.php"><i class="fa-solid fa-border-all"></i> Tổng quan</a></li>
                <li class="<?= ($page ?? '') === 'patients' ? 'active' : '' ?>"><a href="patients.php"><i class="fa-solid fa-user-group"></i> Quản lý bệnh nhân</a></li>
                <li class="<?= ($page ?? '') === 'doctors' ? 'active' : '' ?>"><a href="doctors.php"><i class="fa-solid fa-user-doctor"></i> Quản lý bác sĩ</a></li>
                <li class="<?= ($page ?? '') === 'appointments' ? 'active' : '' ?>"><a href="appointments.php"><i class="fa-solid fa-calendar-check"></i> Quản lý lịch khám</a></li>
                <li class="<?= ($page ?? '') === 'reports' ? 'active' : '' ?>"><a href="reports.php"><i class="fa-solid fa-chart-simple"></i> Báo cáo</a></li>
            </ul>
            <div class="user-profile">
                <div class="avatar">AT</div>
                <div class="user-info">
                    <h4><?= e_admin(admin_user()['ten_dang_nhap']) ?></h4>
                    <span>Quản trị viên</span>
                </div>
                <a href="logout.php" class="logout-btn" aria-label="Đăng xuất" style="display:flex;align-items:center;justify-content:center;"><i class="fa-solid fa-right-from-bracket"></i></a>
            </div>
        </aside>
        <div class="scrim" id="scrim"></div>
        <main class="main-content">
            <header class="topbar">
                <div class="page-title">
                    <button class="menu-toggle" id="menu-btn" aria-label="Mở hoặc đóng menu"><i class="fa-solid fa-bars"></i></button>
                    <h2><?= e_admin($title ?? 'Hệ thống Quản trị') ?></h2>
                </div>
                <div class="topbar-right">
                    <div class="avatar-small">AT</div>
                </div>
            </header>
            <div class="content-wrapper">
                <?php show_flash_admin(); ?>
