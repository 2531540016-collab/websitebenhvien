<?php
// GET  api/appointments.php -> danh sách lịch khám của bác sĩ đang đăng nhập
// POST api/appointments.php {action: edit | done | cancel | restore, id, ...}
require __DIR__ . '/db.php';
$bs = doctorId();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $st = db()->prepare("SELECT pk.ma_phieu AS id, pk.ma_bn AS pid, bn.ho_ten AS n, bn.email AS e, bn.sdt AS p,
            pk.trieu_chung AS sym, DATE_FORMAT(pk.ngay_kham, '%Y-%m-%dT%H:%i') AS appt,
            DATE_FORMAT(pk.ngay_cu, '%Y-%m-%dT%H:%i') AS prev, pk.phong AS room,
            CASE pk.trang_thai WHEN 'da_kham' THEN 'done' WHEN 'da_huy' THEN 'cancel' ELSE 'pending' END AS status,
            COALESCE(pk.ghi_chu, '') AS note
        FROM PHIEU_KHAM pk JOIN BENH_NHAN bn ON bn.ma_bn = pk.ma_bn
        WHERE pk.ma_bs = ? ORDER BY pk.ngay_kham");
    $st->execute([$bs]);
    out(array_map(fn($r) => ['id' => (string)$r['id'], 'pid' => (string)$r['pid'], 'room' => (int)$r['room']] + $r, $st->fetchAll()));
}

$in = body();
$act = $in['action'] ?? '';
$id = (string)($in['id'] ?? '');
$st = db()->prepare('SELECT ngay_kham, trang_thai FROM PHIEU_KHAM WHERE ma_phieu = ? AND ma_bs = ?');
$st->execute([$id, $bs]);
$cur = $st->fetch();
if (!$cur) fail('Không tìm thấy lịch khám.', 404);
if ($cur['trang_thai'] === 'da_kham') fail('Lịch khám đã hoàn tất, không thể thay đổi.', 409);

$now = date('Y-m-d H:i:s');
$busy = function (string $when) use ($bs, $id): bool {
    $q = db()->prepare("SELECT 1 FROM PHIEU_KHAM WHERE ma_bs = ? AND ngay_kham = ? AND trang_thai <> 'da_huy' AND ma_phieu <> ? LIMIT 1");
    $q->execute([$bs, $when, $id]);
    return (bool)$q->fetchColumn();
};

switch ($act) {
    case 'edit':
        $d = DateTime::createFromFormat('Y-m-d\TH:i', (string)($in['appt'] ?? ''));
        $room = (int)($in['room'] ?? 0);
        if (!$d || $room < 1) fail('Ngày giờ hoặc phòng khám không hợp lệ.');
        $when = $d->format('Y-m-d H:i:00');
        if ($when !== $cur['ngay_kham'] && $when < $now) fail('Không thể đổi sang thời điểm đã qua.');
        if ($busy($when)) fail('Bạn đã có lịch khám khác vào thời điểm này.', 409);
        // Thứ tự SET quan trọng: MySQL/MariaDB tính từ trái sang phải
        db()->prepare("UPDATE PHIEU_KHAM SET ngay_cu = IF(ngay_kham <> ?, ngay_kham, ngay_cu),
                ghi_chu = IF(trang_thai = 'da_huy', NULL, ghi_chu), ngay_kham = ?, phong = ?, trang_thai = 'cho_kham'
            WHERE ma_phieu = ? AND ma_bs = ?")->execute([$when, $when, $room, $id, $bs]);
        break;
    case 'done':
        if ($cur['trang_thai'] !== 'cho_kham') fail('Chỉ hoàn tất được lịch đang chờ khám.', 409);
        if (substr($cur['ngay_kham'], 0, 10) > date('Y-m-d')) fail('Chưa đến ngày khám.', 409);
        db()->prepare("UPDATE PHIEU_KHAM SET trang_thai = 'da_kham', chan_doan = ?, ghi_chu = ? WHERE ma_phieu = ? AND ma_bs = ?")
            ->execute([trim($in['dx'] ?? '') ?: null, trim($in['note'] ?? '') ?: null, $id, $bs]);
        break;
    case 'cancel':
        $note = trim($in['note'] ?? '');
        if ($note === '') fail('Vui lòng nhập lý do huỷ.');
        if ($cur['trang_thai'] !== 'cho_kham') fail('Lịch khám này đã được huỷ trước đó.', 409);
        db()->prepare("UPDATE PHIEU_KHAM SET trang_thai = 'da_huy', ghi_chu = ? WHERE ma_phieu = ? AND ma_bs = ?")->execute([$note, $id, $bs]);
        break;
    case 'restore':
        if ($cur['trang_thai'] !== 'da_huy') fail('Chỉ khôi phục được lịch đã huỷ.', 409);
        if ($cur['ngay_kham'] < $now || $busy($cur['ngay_kham'])) fail('Giờ cũ đã qua hoặc đã có lịch khác, hãy đổi lịch để khôi phục.', 409);
        db()->prepare("UPDATE PHIEU_KHAM SET trang_thai = 'cho_kham', ghi_chu = NULL WHERE ma_phieu = ? AND ma_bs = ?")->execute([$id, $bs]);
        break;
    default:
        fail('Thao tác không hợp lệ.');
}
out(['ok' => true]);
