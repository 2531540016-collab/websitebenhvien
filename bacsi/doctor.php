<?php
require_once __DIR__ . '/../config/db.php';
$bs = doctorId();

function me(string $bs): array {
    $st = db()->prepare('SELECT ma_bs AS id, ho_ten AS n, cccd, gioi_tinh AS g, email AS e, sdt AS p, chuyen_khoa AS spec, trang_thai AS status FROM BAC_SI WHERE ma_bs = ?');
    $st->execute([$bs]);
    $r = $st->fetch();
    if (!$r) fail('Không tìm thấy thông tin bác sĩ.', 404);
    $r['id'] = (string)$r['id'];
    return $r;
}
if ($_SERVER['REQUEST_METHOD'] === 'GET') out(me($bs));

$in = body();
if (($in['action'] ?? '') === 'info') {
    $n = trim($in['n'] ?? ''); $g = $in['g'] ?? ''; $e = trim($in['e'] ?? ''); $p = trim($in['p'] ?? '');
    if ($n === '') fail('Vui lòng nhập họ và tên.');
    if (!in_array($g, ['Nam', 'Nữ', 'Khác'], true)) fail('Giới tính không hợp lệ.');
    if (!filter_var($e, FILTER_VALIDATE_EMAIL)) fail('Email chưa đúng định dạng.');
    if ($p !== '' && !preg_match('/^0\d{9}$/', $p)) fail('Số điện thoại gồm 10 số, bắt đầu bằng 0.');
    db()->prepare('UPDATE BAC_SI SET ho_ten = ?, gioi_tinh = ?, email = ?, sdt = ? WHERE ma_bs = ?')->execute([$n, $g, $e, $p, $bs]);
    out(me($bs));
}
if (($in['action'] ?? '') === 'password') {
    $old = (string)($in['old'] ?? ''); $new = (string)($in['new'] ?? '');
    if (strlen($new) < 8) fail('Mật khẩu mới cần tối thiểu 8 ký tự.');
    if ($new === $old) fail('Mật khẩu mới phải khác mật khẩu hiện tại.');
    $st = db()->prepare('SELECT mat_khau FROM BAC_SI WHERE ma_bs = ?');
    $st->execute([$bs]);
    if (!password_verify($old, (string)$st->fetchColumn())) fail('Mật khẩu hiện tại không đúng.', 403);
    db()->prepare('UPDATE BAC_SI SET mat_khau = ? WHERE ma_bs = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $bs]);
    out(['ok' => true]);
}
fail('Thao tác không hợp lệ.');
