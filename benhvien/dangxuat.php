<?php
require_once __DIR__ . '/../config/db.php';
unset($_SESSION['benhnhan']);
header('Location: dangnhap.php');
exit();
