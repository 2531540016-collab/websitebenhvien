<?php
session_start();
date_default_timezone_set('Asia/Ho_Chi_Minh');
header('Content-Type: application/json; charset=utf-8');

function db(): PDO {
    static $pdo = null;
    if (!$pdo) {
        $pdo = new PDO('mysql:host=localhost;dbname=BenhVien;charset=utf8mb4', 'root', '', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}
function out($data, int $code = 200): void { http_response_code($code); echo json_encode($data, JSON_UNESCAPED_UNICODE); exit; }
function fail(string $msg, int $code = 400): void { out(['error' => $msg], $code); }
function body(): array { return json_decode(file_get_contents('php://input'), true) ?? []; }

function doctorId(): string {
    if (empty($_SESSION['ma_bs'])) fail('Chưa đăng nhập.', 401);
    return (string)$_SESSION['ma_bs'];
}
set_exception_handler(fn($e) => fail('Lỗi máy chủ, vui lòng thử lại sau.', 500));
