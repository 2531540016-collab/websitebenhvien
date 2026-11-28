<?php
require_once __DIR__ . '/../config/db.php';
unset($_SESSION['ma_bs']);   // chỉ đăng xuất bác sĩ, không ảnh hưởng phiên admin / bệnh nhân
header('Location: login.php');
exit;
