<?php
/**
 * KẾT NỐI DUY NHẤT tới CSDL "BenhVien" cho cả 3 website: /admin, /bacsi, /benhvien.
 * Mọi trang chỉ cần:  require_once __DIR__ . '/../config/db.php';   rồi dùng db().
 * Muốn đổi mật khẩu MySQL / tên CSDL thì chỉ sửa MỘT chỗ ở đây.
 */
if (session_status() === PHP_SESSION_NONE) session_start();
date_default_timezone_set('Asia/Ho_Chi_Minh');

const DB_HOST = 'localhost';
const DB_NAME = 'BenhVien';
const DB_USER = 'root';
const DB_PASS = '';

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            http_response_code(500);
            die('Lỗi kết nối CSDL BenhVien: ' . htmlspecialchars($e->getMessage()));
        }
    }
    return $pdo;
}

/** Thoát ký tự HTML khi in ra trang. */
function h($s): string {
    return htmlspecialchars((string)($s ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Tương thích code cũ dùng biến $conn. */
$conn = db();
