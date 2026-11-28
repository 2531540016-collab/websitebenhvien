<?php
// GET api/patient.php?cccd=<12 số> -> hồ sơ bệnh nhân và lịch sử khám (mới nhất trước)
require_once __DIR__ . '/../config/db.php';
doctorId(); // chỉ bác sĩ đã đăng nhập mới được tra cứu

$cccd = preg_replace('/\D/', '', $_GET['cccd'] ?? '');
if (strlen($cccd) !== 12) fail('Số CCCD gồm đúng 12 chữ số.');

$st = db()->prepare('SELECT ma_bn AS id, ho_ten AS n, cccd, email AS e, sdt AS p, gioi_tinh AS g, nam_sinh AS yob FROM BENH_NHAN WHERE cccd = ?');
$st->execute([$cccd]);
$p = $st->fetch();
if (!$p) fail('Không tìm thấy hồ sơ bệnh nhân.', 404);

$v = db()->prepare("SELECT DATE_FORMAT(ngay_kham, '%Y-%m-%dT%H:%i') AS d, trieu_chung AS sym, COALESCE(chan_doan, '') AS dx,
        COALESCE(ghi_chu, '') AS note,
        CASE trang_thai WHEN 'da_kham' THEN 'done' WHEN 'da_huy' THEN 'cancel' ELSE 'pending' END AS st
    FROM PHIEU_KHAM WHERE ma_bn = ? ORDER BY ngay_kham DESC");
$v->execute([$p['id']]);
$p['id'] = (string)$p['id'];
$p['yob'] = (int)$p['yob'];
$p['v'] = $v->fetchAll();
if (!$p['v']) $p['v'] = [['d' => date('Y-m-d\TH:i'), 'sym' => 'Chưa có lần khám nào', 'dx' => '', 'note' => '', 'st' => 'cancel']];
out($p);
