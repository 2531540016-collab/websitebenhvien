<?php
require_once __DIR__ . '/includes/auth.php';
$doctor = require_doctor();
$title  = 'Hồ sơ bệnh nhân';
$page   = 'patients';

// Trạng thái phiếu khám (DB) -> hiển thị phía hồ sơ bệnh nhân
const HIST_UI = [
    'Chờ phê duyệt' => ['process', 'Chờ khám'],
    'Đã phê duyệt'  => ['process', 'Chờ khám'],
    'Đã khám'       => ['success', 'Đã khám'],
    'Đã hủy'        => ['danger',  'Đã huỷ'],
    'Từ chối'       => ['danger',  'Đã huỷ'],
];

// ---- Tra cứu theo CCCD (GET ?cccd=...) ----
$raw   = $_GET['cccd'] ?? '';
$cccd  = preg_replace('/\D/', '', $raw);
$note  = 'Chỉ hiển thị hồ sơ khi nhập đúng số CCCD của bệnh nhân.';
$error = false;
$p     = null;
$hist  = [];
$searched = $raw !== '';

if ($searched) {
    if (strlen($cccd) !== 12) {
        $note = 'Số CCCD gồm đúng 12 chữ số. Vui lòng kiểm tra lại.';
        $error = true;
    } else {
        $st = db()->prepare('SELECT ma_bn, ho_ten, cccd, email, so_dien_thoai, gioi_tinh, ngay_sinh FROM BENH_NHAN WHERE cccd = ?');
        $st->execute([$cccd]);
        $p = $st->fetch();
        if (!$p) {
            $note = "Không tìm thấy hồ sơ nào có CCCD $cccd.";
            $error = true;
        } else {
            $note = 'Đã tìm thấy hồ sơ của ' . $p['ho_ten'] . '.';
            $st = db()->prepare('SELECT ngay_kham, trieu_chung, chan_doan, ghi_chu, trang_thai FROM PHIEU_KHAM WHERE ma_bn = ? ORDER BY ngay_kham DESC');
            $st->execute([$p['ma_bn']]);
            $hist = $st->fetchAll();
        }
    }
}

$lastDx = null;
foreach ($hist as $v) { if ($v['trang_thai'] === 'Đã khám' && $v['chan_doan']) { $lastDx = $v; break; } }
$yob = $p && $p['ngay_sinh'] ? (int)substr($p['ngay_sinh'], 0, 4) : null;

$extra_head = '<link rel="stylesheet" href="profile.css">
    <style>
        .search-form { display: flex; gap: 10px; flex-wrap: wrap; }
        .search-form .field { flex: 1; min-width: 240px; }
        .search-form input { font-size: 16px; letter-spacing: 1px; }
        .search-form .btns { display: flex; gap: 8px; align-items: flex-end; }
        .search-note { margin-top: 12px; font-size: 13px; color: var(--text-gray); }
        .search-note.error { color: var(--danger); }
        #result { display: flex; flex-direction: column; gap: 20px; margin-top: 20px; }
        #result .profile-head { margin-bottom: 0; }
        .info-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 18px; }
        .info-item small { display: block; font-size: 12px; color: var(--text-gray); margin-bottom: 2px; }
        .info-item span { font-size: 15px; font-weight: 500; word-break: break-word; }
        .summary-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
        .sym-box { background: #f8fafc; border: 1px solid var(--border-color); border-radius: 8px; padding: 14px 16px; font-size: 14px; }
        .sym-box small { display: block; font-size: 12px; color: var(--text-gray); margin-bottom: 4px; }
        .state { text-align: center; color: var(--text-gray); padding: 48px 16px; }
        .state i { font-size: 32px; color: #94a3b8; margin-bottom: 12px; display: block; }
        .data-table.hist { min-width: 900px; }
        a.btn-ghost { text-decoration: none; display: inline-flex; align-items: center; }
        @media (max-width: 700px) { .summary-grid { grid-template-columns: 1fr; } }
    </style>';

require __DIR__ . '/includes/header.php';
?>
                <section class="table-section">
                    <form class="search-form" method="get">
                        <label class="field">Số CCCD của bệnh nhân
                            <input type="text" name="cccd" id="cccd" value="<?= h($cccd) ?>" inputmode="numeric" maxlength="12" autocomplete="off" placeholder="Nhập đủ 12 chữ số">
                        </label>
                        <div class="btns">
                            <button type="submit" class="btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Tra cứu</button>
                            <a href="patients.php" class="btn-ghost">Xoá</a>
                        </div>
                    </form>
                    <p class="search-note<?= $error ? ' error' : '' ?>" role="status"><?= h($note) ?></p>
                </section>

                <div id="result">
                <?php if ($searched && !$p && !$error): ?>
                <?php elseif ($searched && $error && strlen($cccd) === 12 && !$p): ?>
                    <section class="table-section state"><i class="fa-regular fa-folder-open"></i>Kiểm tra lại số CCCD hoặc hỏi bệnh nhân đã đăng ký khám tại bệnh viện chưa.</section>
                <?php elseif ($p): ?>
                    <section class="card profile-head">
                        <div class="profile-avatar" aria-hidden="true"><?= h(initial($p['ho_ten'])) ?></div>
                        <div class="profile-meta">
                            <h3><?= h($p['ho_ten']) ?></h3>
                            <p>CCCD <?= h($p['cccd']) ?></p>
                            <div class="chips"><span class="badge role">BN<?= str_pad($p['ma_bn'], 3, '0', STR_PAD_LEFT) ?></span><span class="badge muted"><?= count($hist) ?> lần khám</span></div>
                        </div>
                    </section>
                    <section class="table-section">
                        <div class="table-header"><h3>Thông tin bệnh nhân</h3></div>
                        <div class="info-grid">
                            <?php foreach ([
                                ['Mã bệnh nhân', 'BN' . str_pad($p['ma_bn'], 3, '0', STR_PAD_LEFT)],
                                ['Số CCCD', $p['cccd']],
                                ['Giới tính', $p['gioi_tinh'] ?: 'Chưa cập nhật'],
                                ['Năm sinh', $yob ? $yob . ' (' . (date('Y') - $yob) . ' tuổi)' : 'Chưa cập nhật'],
                                ['Số điện thoại', $p['so_dien_thoai'] ?: '—'],
                                ['Email', $p['email'] ?: '—'],
                            ] as [$l, $t]): ?>
                                <div class="info-item"><small><?= $l ?></small><span><?= h($t) ?></span></div>
                            <?php endforeach; ?>
                        </div>
                    </section>
                    <?php if ($hist): ?>
                    <section class="table-section">
                        <div class="table-header"><h3>Bệnh chứng</h3></div>
                        <div class="summary-grid">
                            <div class="sym-box"><small>Triệu chứng gần nhất (<?= h(fmt_dt($hist[0]['ngay_kham'])) ?>)</small><?= h($hist[0]['trieu_chung']) ?></div>
                            <div class="sym-box"><small>Chẩn đoán gần nhất</small><?php if ($lastDx): ?><?= h($lastDx['chan_doan']) ?> <span class="sub-text">(<?= h(date('d/m/Y', strtotime($lastDx['ngay_kham']))) ?>)</span><?php else: ?>Chưa có chẩn đoán<?php endif; ?></div>
                        </div>
                    </section>
                    <?php endif; ?>
                    <section class="table-section">
                        <div class="table-header"><h3>Lịch sử khám và bệnh chứng</h3></div>
                        <div class="table-scroll"><table class="data-table hist">
                            <thead><tr><th>NGÀY KHÁM</th><th>TRIỆU CHỨNG</th><th>CHẨN ĐOÁN</th><th>KẾT LUẬN / GHI CHÚ</th><th>TRẠNG THÁI</th></tr></thead>
                            <tbody>
                            <?php foreach ($hist as $x): [$cls, $label] = HIST_UI[$x['trang_thai']] ?? ['muted', $x['trang_thai']]; ?>
                                <tr>
                                    <td><?= h(fmt_dt($x['ngay_kham'])) ?></td>
                                    <td><?= h($x['trieu_chung']) ?></td>
                                    <td><?= $x['chan_doan'] ? h($x['chan_doan']) : '<span class="sub-text">Chưa có</span>' ?></td>
                                    <td><?= $x['ghi_chu'] ? h($x['ghi_chu']) : '<span class="sub-text">—</span>' ?></td>
                                    <td><span class="badge <?= $cls ?>"><?= $label ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (!$hist): ?>
                                <tr><td class="empty" colspan="5">Bệnh nhân chưa có lần khám nào.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table></div>
                    </section>
                <?php endif; ?>
                </div>
<?php
$extra_script = '<script>document.getElementById("cccd").addEventListener("input", e => { e.target.value = e.target.value.replace(/\D/g, ""); });</script>';
require __DIR__ . '/includes/footer.php';
