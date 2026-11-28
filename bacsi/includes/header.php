<?php
// Cần có sẵn: $doctor (từ require_doctor()), $title, $page; tuỳ chọn: $extra_head, $topbar_extra
$menu = [
    'dashboard' => ['index.php',    'fa-border-all',     'Tổng quan'],
    'schedule'  => ['schedule.php', 'fa-calendar-check', 'Quản lý lịch khám'],
    'patients'  => ['patients.php', 'fa-users',          'Hồ sơ bệnh nhân'],
    'profile'   => ['profile.php',  'fa-id-card',        'Thông tin cá nhân'],
];
?><!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($title) ?> - HealthCheck</title>
    <link rel="icon" type="image/png" href="logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="users.css">
    <?= $extra_head ?? '' ?>
</head>
<body>
    <div class="app-container">
        <aside class="sidebar" id="sidebar" aria-label="Menu chính">
            <div class="logo">
                <div class="logo-icon"><img src="logo.png" alt="Logo Bệnh viện XXX"></div>
                <div class="logo-text"><h2>Bệnh viện XXX</h2><span>DOCTOR PORTAL</span></div>
            </div>
            <ul class="menu">
                <?php foreach ($menu as $key => [$href, $icon, $label]): ?>
                    <li class="<?= $page === $key ? 'active' : '' ?>"><a href="<?= $href ?>"<?= $page === $key ? ' aria-current="page"' : '' ?>><i class="fa-solid <?= $icon ?>"></i> <?= $label ?></a></li>
                <?php endforeach; ?>
            </ul>
            <div class="user-profile">
                <div class="avatar"><?= h(initial($doctor['ho_ten'])) ?></div>
                <div class="user-info"><h4>BS. <?= h($doctor['ho_ten']) ?></h4><span><?= h($doctor['chuyen_khoa']) ?></span></div>
                <a href="logout.php" class="logout-btn" aria-label="Đăng xuất" style="display:flex;align-items:center;justify-content:center;"><i class="fa-solid fa-right-from-bracket"></i></a>
            </div>
        </aside>
        <div class="scrim" id="scrim"></div>

        <main class="main-content">
            <header class="topbar">
                <div class="page-title">
                    <button class="menu-toggle" id="menu-btn" aria-label="Mở hoặc đóng menu" aria-controls="sidebar"><i class="fa-solid fa-bars"></i></button>
                    <h2><?= h($title) ?></h2>
                </div>
                <div class="topbar-right">
                    <?= $topbar_extra ?? '' ?>
                    <div class="avatar-small"><?= h(initial($doctor['ho_ten'])) ?></div>
                </div>
            </header>
            <div class="content-wrapper">
                <?php show_flash_bs(); ?>
