<?php
// Dùng chung cho các trang /bacsi: kết nối DB, kiểm tra đăng nhập, hàm hiển thị.
require_once __DIR__ . '/../../config/db.php';

// Bác sĩ chỉ thấy lịch ĐÃ được admin phê duyệt (và các lịch đã khám / đã huỷ sau đó).
const BS_VISIBLE = "('Đã phê duyệt', 'Đã khám', 'Đã hủy')";

// trạng thái trong DB => [class badge, nhãn hiển thị]
const STATUS_UI = [
    'Đã phê duyệt' => ['process', 'Chờ khám'],
    'Đã khám'      => ['success', 'Đã khám'],
    'Đã hủy'       => ['danger',  'Đã huỷ'],
];

function bs_redirect(string $url): void { header('Location: ' . $url); exit; }

/** Bắt buộc đăng nhập; trả về dòng BAC_SI của bác sĩ hiện tại. */
function require_doctor(): array {
    if (empty($_SESSION['ma_bs'])) bs_redirect('login.php');
    $st = db()->prepare('SELECT ma_bs, ho_ten, cccd, gioi_tinh, email, so_dien_thoai, chuyen_khoa, trang_thai FROM BAC_SI WHERE ma_bs = ?');
    $st->execute([(int)$_SESSION['ma_bs']]);
    $d = $st->fetch();
    if (!$d) { unset($_SESSION['ma_bs']); bs_redirect('login.php'); }
    return $d;
}

function flash_bs(string $msg = '', string $type = 'ok') {
    if ($msg !== '') { $_SESSION['flash_bs'] = [$msg, $type]; return null; }
    $f = $_SESSION['flash_bs'] ?? null;
    unset($_SESSION['flash_bs']);
    return $f;
}

function show_flash_bs(): void {
    if ($f = flash_bs()) {
        $ok = $f[1] === 'ok';
        echo "<div role='status' style='padding:12px 16px;margin-bottom:16px;border-radius:8px;background:"
           . ($ok ? '#d1fae5;color:#065f46;' : '#fee2e2;color:#991b1b;') . "'>" . h($f[0]) . '</div>';
    }
}

/** Chữ cái đầu của tên (dùng cho avatar). Không bắt buộc bật mbstring. */
function initial(string $name): string {
    $w = preg_split('/\s+/', trim($name));
    $c = preg_match('/./u', (string)end($w), $m) ? $m[0] : '?';
    return function_exists('mb_strtoupper') ? mb_strtoupper($c) : strtoupper($c);
}

/** Cắt chuỗi tối đa $n ký tự (an toàn với tiếng Việt). */
function str_cut(string $s, int $n): string {
    if (function_exists('mb_substr')) return mb_substr($s, 0, $n);
    return preg_match('/^.{0,' . $n . '}/us', $s, $m) ? $m[0] : substr($s, 0, $n);
}

function ma_lk($id): string { return 'LK' . str_pad((string)$id, 3, '0', STR_PAD_LEFT); }
function fmt_dt(string $s): string { return date('d/m/Y H:i', strtotime($s)); }
function to_local(string $s): string { return date('Y-m-d\TH:i', strtotime($s)); }

function status_badge(string $tt): string {
    [$cls, $label] = STATUS_UI[$tt] ?? ['muted', $tt];
    return '<span class="badge ' . h($cls) . '">' . h($label) . '</span>';
}
