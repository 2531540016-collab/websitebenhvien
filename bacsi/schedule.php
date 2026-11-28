<?php
require_once __DIR__ . '/includes/auth.php';
$doctor = require_doctor();
$bs     = (int)$doctor['ma_bs'];
$title  = 'Quản lý lịch khám';
$page   = 'schedule';

$now   = date('Y-m-d H:i:00');
$today = date('Y-m-d');

// ======================================================================
// XỬ LÝ THAO TÁC (POST): edit | done | cancel | restore
// ======================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['action'] ?? '';
    $id  = (int)($_POST['id'] ?? 0);
    $ma  = ma_lk($id);

    $go = function (string $msg, string $type = 'ok') use ($id) {
        flash_bs($msg, $type);
        bs_redirect('schedule.php' . ($type === 'ok' ? '' : '?id=' . $id));
    };

    $st = db()->prepare('SELECT ngay_kham, ngay_cu, trang_thai FROM PHIEU_KHAM WHERE ma_pk = ? AND ma_bs = ? AND trang_thai IN ' . BS_VISIBLE);
    $st->execute([$id, $bs]);
    $cur = $st->fetch();
    if (!$cur) $go('Không tìm thấy lịch khám.', 'error');
    if ($cur['trang_thai'] === 'Đã khám') $go('Lịch khám đã hoàn tất, không thể thay đổi.', 'error');

    // Bác sĩ đã có lịch khác (chưa huỷ) vào đúng thời điểm này?
    $busy = function (string $when) use ($bs, $id): bool {
        $q = db()->prepare("SELECT 1 FROM PHIEU_KHAM WHERE ma_bs = ? AND ngay_kham = ? AND trang_thai NOT IN ('Đã hủy', 'Từ chối') AND ma_pk <> ? LIMIT 1");
        $q->execute([$bs, $when, $id]);
        return (bool)$q->fetchColumn();
    };

    switch ($act) {
        case 'edit':
            $d    = DateTime::createFromFormat('Y-m-d\TH:i', (string)($_POST['appt'] ?? ''));
            $room = (int)($_POST['room'] ?? 0);
            if (!$d || $room < 1) $go('Ngày giờ hoặc phòng khám không hợp lệ.', 'error');
            $when = $d->format('Y-m-d H:i:00');
            if ($when !== $cur['ngay_kham'] && $when < $now) $go('Không thể đổi sang thời điểm đã qua.', 'error');
            if ($busy($when)) $go('Bạn đã có lịch khám khác vào thời điểm này.', 'error');
            $ngay_cu = $when !== $cur['ngay_kham'] ? $cur['ngay_kham'] : $cur['ngay_cu'];
            db()->prepare("UPDATE PHIEU_KHAM SET ngay_cu = ?, ngay_kham = ?, phong = ?, trang_thai = 'Đã phê duyệt',
                           ghi_chu = IF(trang_thai = 'Đã hủy', NULL, ghi_chu) WHERE ma_pk = ? AND ma_bs = ?")
                ->execute([$ngay_cu, $when, $room, $id, $bs]);
            $go($cur['trang_thai'] === 'Đã hủy' ? "Đã khôi phục và đổi lịch $ma" : "Đã đổi lịch $ma sang " . fmt_dt($when));

        case 'done':
            if ($cur['trang_thai'] !== 'Đã phê duyệt') $go('Chỉ hoàn tất được lịch đang chờ khám.', 'error');
            if (substr($cur['ngay_kham'], 0, 10) > $today) $go('Chưa đến ngày khám.', 'error');
            db()->prepare("UPDATE PHIEU_KHAM SET trang_thai = 'Đã khám', chan_doan = ?, ghi_chu = ? WHERE ma_pk = ? AND ma_bs = ?")
                ->execute([trim($_POST['dx'] ?? '') ?: null, trim($_POST['note'] ?? '') ?: null, $id, $bs]);
            $go("Đã hoàn tất lịch khám $ma");

        case 'cancel':
            $note = trim($_POST['note'] ?? '');
            if ($note === '') $go('Vui lòng nhập lý do huỷ.', 'error');
            if ($cur['trang_thai'] !== 'Đã phê duyệt') $go('Lịch khám này đã được huỷ trước đó.', 'error');
            db()->prepare("UPDATE PHIEU_KHAM SET trang_thai = 'Đã hủy', ghi_chu = ? WHERE ma_pk = ? AND ma_bs = ?")
                ->execute([str_cut($note, 300), $id, $bs]);
            $go("Đã huỷ lịch khám $ma");

        case 'restore':
            if ($cur['trang_thai'] !== 'Đã hủy') $go('Chỉ khôi phục được lịch đã huỷ.', 'error');
            if ($cur['ngay_kham'] < $now || $busy($cur['ngay_kham'])) $go('Giờ cũ đã qua hoặc đã có lịch khác, hãy đổi lịch để khôi phục.', 'error');
            db()->prepare("UPDATE PHIEU_KHAM SET trang_thai = 'Đã phê duyệt', ghi_chu = NULL WHERE ma_pk = ? AND ma_bs = ?")
                ->execute([$id, $bs]);
            $go("Đã khôi phục lịch khám $ma");

        default:
            $go('Thao tác không hợp lệ.', 'error');
    }
}

// ======================================================================
// HIỂN THỊ (GET): bộ lọc + tìm kiếm
// ======================================================================
$tab     = $_GET['tab'] ?? 'all';
$q       = trim($_GET['q'] ?? '');
$focusId = (int)($_GET['id'] ?? 0);
$TABS    = ['all' => 'Tất cả', 'today' => 'Hôm nay', 'soon' => 'Sắp tới', 'done' => 'Đã khám', 'cancel' => 'Đã huỷ'];
if (!isset($TABS[$tab])) $tab = 'all';

// Số liệu thẻ (toàn bộ lịch của bác sĩ)
$st = db()->prepare("SELECT
        COALESCE(SUM(trang_thai <> 'Đã hủy'), 0)                                AS tong,
        COALESCE(SUM(DATE(ngay_kham) = ? AND trang_thai <> 'Đã hủy'), 0)        AS hom_nay,
        COALESCE(SUM(DATE(ngay_kham) > ? AND trang_thai <> 'Đã hủy'), 0)        AS sap_toi,
        COALESCE(SUM(trang_thai = 'Đã khám'), 0)                                AS da_kham,
        COUNT(*)                                                                 AS tat_ca
    FROM PHIEU_KHAM WHERE ma_bs = ? AND trang_thai IN " . BS_VISIBLE);
$st->execute([$today, $today, $bs]);
$stats = $st->fetch();

$sql = "SELECT pk.ma_pk, pk.ngay_kham, pk.ngay_cu, pk.phong, pk.trieu_chung, pk.ghi_chu, pk.trang_thai,
               bn.ho_ten, bn.email, bn.so_dien_thoai
        FROM PHIEU_KHAM pk JOIN BENH_NHAN bn ON bn.ma_bn = pk.ma_bn
        WHERE pk.ma_bs = ? AND pk.trang_thai IN " . BS_VISIBLE;
$params = [$bs];
switch ($tab) {
    case 'today':  $sql .= " AND DATE(pk.ngay_kham) = ? AND pk.trang_thai <> 'Đã hủy'"; $params[] = $today; break;
    case 'soon':   $sql .= " AND DATE(pk.ngay_kham) > ? AND pk.trang_thai <> 'Đã hủy'"; $params[] = $today; break;
    case 'done':   $sql .= " AND pk.trang_thai = 'Đã khám'"; break;
    case 'cancel': $sql .= " AND pk.trang_thai = 'Đã hủy'"; break;
}
if ($q !== '') {
    $sql .= " AND (CONCAT('LK', LPAD(pk.ma_pk, 3, '0')) LIKE ? OR bn.ho_ten LIKE ? OR bn.so_dien_thoai LIKE ?
                   OR bn.email LIKE ? OR pk.trieu_chung LIKE ? OR CAST(pk.phong AS CHAR) LIKE ?)";
    array_push($params, "%$q%", "%$q%", "%$q%", "%$q%", "%$q%", "%$q%");
}
$sql .= ' ORDER BY pk.ngay_kham';
$st = db()->prepare($sql);
$st->execute($params);
$list = $st->fetchAll();

// Các mốc giờ bác sĩ đang bận -> để biết lịch đã huỷ có khôi phục thẳng được không
$st = db()->prepare("SELECT ngay_kham FROM PHIEU_KHAM WHERE ma_bs = ? AND trang_thai NOT IN ('Đã hủy', 'Từ chối')");
$st->execute([$bs]);
$busyTimes = array_flip(array_column($st->fetchAll(), 'ngay_kham'));

$extra_head = '<style>
        .data-table.wide { min-width: 1280px; }
        .btn-danger { background: var(--danger); }
        .btn-danger:hover { background: #b91c1c; }
        .dialog-form .sub-text { margin-top: -8px; }
        tr.hl td { background: #f0fdfa; }
        tr.hl td:first-child { box-shadow: inset 3px 0 0 var(--primary-color); }
        .actions form { display: inline; }
    </style>';

require __DIR__ . '/includes/header.php';
?>
                <section class="cards-grid-4x1" aria-label="Số liệu">
                    <div class="card"><div class="card-icon blue"><i class="fa-solid fa-calendar-check"></i></div><div class="card-title">Tổng lịch khám</div><div class="card-number"><?= (int)$stats['tong'] ?></div></div>
                    <div class="card"><div class="card-icon green"><i class="fa-solid fa-calendar-day"></i></div><div class="card-title">Hôm nay</div><div class="card-number"><?= (int)$stats['hom_nay'] ?></div></div>
                    <div class="card"><div class="card-icon orange"><i class="fa-solid fa-calendar-plus"></i></div><div class="card-title">Sắp tới</div><div class="card-number"><?= (int)$stats['sap_toi'] ?></div></div>
                    <div class="card"><div class="card-icon purple"><i class="fa-solid fa-check-double"></i></div><div class="card-title">Đã khám</div><div class="card-number"><?= (int)$stats['da_kham'] ?></div></div>
                </section>

                <section class="table-section">
                    <div class="toolbar">
                        <form class="search-box" method="get" role="search">
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <input type="hidden" name="tab" value="<?= h($tab) ?>">
                            <input type="search" name="q" value="<?= h($q) ?>" placeholder="Tìm theo mã, tên, SĐT, triệu chứng, phòng..." aria-label="Tìm kiếm">
                        </form>
                        <div class="tab-buttons" role="group" aria-label="Bộ lọc">
                            <?php foreach ($TABS as $k => $label): ?>
                                <a class="btn-tab<?= $k === $tab ? ' active' : '' ?>" href="schedule.php?tab=<?= $k ?><?= $q !== '' ? '&q=' . urlencode($q) : '' ?>" style="text-decoration:none;"><?= $label ?></a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="table-scroll">
                        <table class="data-table wide">
                            <thead>
                                <tr><th>MÃ LỊCH KHÁM</th><th>HỌ TÊN BỆNH NHÂN</th><th>SỐ ĐIỆN THOẠI</th><th>TRIỆU CHỨNG</th><th>NGÀY KHÁM</th><th>PHÒNG KHÁM</th><th>TRẠNG THÁI</th><th>GHI CHÚ</th><th>THAO TÁC</th></tr>
                            </thead>
                            <tbody>
                            <?php foreach ($list as $x):
                                $tt       = $x['trang_thai'];
                                $dataAttr = 'data-id="' . (int)$x['ma_pk'] . '" data-name="' . h($x['ho_ten']) . '" data-label="' . ma_lk($x['ma_pk']) . ' · ' . h(fmt_dt($x['ngay_kham']))
                                          . '" data-appt="' . h(to_local($x['ngay_kham'])) . '" data-room="' . (int)$x['phong'] . '"';
                            ?>
                                <tr<?= (int)$x['ma_pk'] === $focusId ? ' class="hl" id="row-focus"' : '' ?>>
                                    <td><strong><?= ma_lk($x['ma_pk']) ?></strong></td>
                                    <td><div class="patient-info"><div class="avatar-round"><?= h(initial($x['ho_ten'])) ?></div><div><strong><?= h($x['ho_ten']) ?></strong><div class="sub-text"><?= h($x['email']) ?></div></div></div></td>
                                    <td><?= h($x['so_dien_thoai']) ?></td>
                                    <td><span class="sym" title="<?= h($x['trieu_chung']) ?>"><?= h($x['trieu_chung']) ?></span></td>
                                    <td><?= h(fmt_dt($x['ngay_kham'])) ?><?php if ($x['ngay_cu']): ?><div class="sub-text">Dời từ <?= h(fmt_dt($x['ngay_cu'])) ?></div><?php endif; ?></td>
                                    <td><span class="badge process">Phòng <?= h($x['phong']) ?></span></td>
                                    <td><?= status_badge($tt) ?></td>
                                    <td><?php if ($x['ghi_chu']): ?><span class="sym" title="<?= h($x['ghi_chu']) ?>"><?= h($x['ghi_chu']) ?></span><?php else: ?><span class="sub-text">—</span><?php endif; ?></td>
                                    <td>
                                    <?php if ($tt === 'Đã phê duyệt'): ?>
                                        <div class="actions">
                                            <button type="button" class="btn-sm btn-edit" data-act="edit" <?= $dataAttr ?>>Đổi lịch</button>
                                            <?php if (substr($x['ngay_kham'], 0, 10) <= $today): ?>
                                                <button type="button" class="btn-sm btn-approve" data-act="done" <?= $dataAttr ?>>Hoàn tất</button>
                                            <?php endif; ?>
                                            <button type="button" class="btn-sm btn-reject" data-act="cancel" <?= $dataAttr ?>>Huỷ</button>
                                        </div>
                                    <?php elseif ($tt === 'Đã hủy'):
                                        $canRestore = $x['ngay_kham'] >= $now && !isset($busyTimes[$x['ngay_kham']]); ?>
                                        <div class="actions">
                                        <?php if ($canRestore): ?>
                                            <form method="post"><input type="hidden" name="action" value="restore"><input type="hidden" name="id" value="<?= (int)$x['ma_pk'] ?>"><button class="btn-sm btn-edit">Khôi phục</button></form>
                                        <?php else: ?>
                                            <button type="button" class="btn-sm btn-edit" data-act="edit" data-hint="<?= $x['ngay_kham'] < $now ? 'Giờ cũ đã qua, hãy chọn giờ mới để khôi phục.' : 'Giờ cũ đã có lịch khác, hãy chọn giờ mới để khôi phục.' ?>" <?= $dataAttr ?>>Khôi phục</button>
                                        <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="sub-text">Đã hoàn tất</span>
                                    <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (!$list): ?>
                                <tr><td class="empty" colspan="9">Không có lịch khám phù hợp.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <p class="table-footer">Hiển thị <?= count($list) ?> / <?= (int)$stats['tat_ca'] ?> lịch khám</p>
                </section>

    <dialog id="dlg" aria-labelledby="dlg-title">
        <form class="dialog-form" method="post" id="dlg-form">
            <h3 id="dlg-title"></h3>
            <p class="sub-text" id="dlg-sub"></p>
            <input type="hidden" name="action" id="f-action">
            <input type="hidden" name="id" id="f-id">
            <div id="grp-edit" style="display:flex;flex-direction:column;gap:14px">
                <label class="field">Ngày giờ khám<input type="datetime-local" name="appt" id="f-appt"></label>
                <label class="field">Phòng khám<select name="room" id="f-room"><?php foreach ([101, 102, 103, 104, 105] as $r): ?><option value="<?= $r ?>">Phòng <?= $r ?></option><?php endforeach; ?></select></label>
            </div>
            <div id="grp-done" style="display:flex;flex-direction:column;gap:14px">
                <label class="field">Chẩn đoán (không bắt buộc)<input type="text" name="dx" id="f-dx" maxlength="200"></label>
            </div>
            <div id="grp-note" style="display:flex;flex-direction:column;gap:14px;margin-top:14px">
                <label class="field"><span id="note-label"></span><textarea name="note" id="f-note" rows="3" maxlength="300"></textarea></label>
            </div>
            <div class="field-error" id="f-error" role="alert"></div>
            <div class="dialog-actions">
                <button type="button" class="btn-ghost" id="dlg-cancel">Đóng</button>
                <button type="submit" class="btn-primary" id="dlg-ok"></button>
            </div>
        </form>
    </dialog>
<?php
// Chỉ dùng JS để mở hộp thoại và kiểm tra nhanh; dữ liệu gửi bằng form POST thông thường.
$focusJs = $focusId ? 'document.getElementById("row-focus")?.scrollIntoView({block: "center"});' : '';
$extra_script = <<<HTML
<script>
const \$ = id => document.getElementById(id);
const TITLE = {edit: "Đổi lịch khám", done: "Hoàn tất khám", cancel: "Huỷ lịch khám"};
const OK    = {edit: "Lưu lịch mới", done: "Xác nhận hoàn tất", cancel: "Xác nhận huỷ"};
const show  = (id, on) => \$(id).style.display = on ? "flex" : "none";
document.addEventListener("click", e => {
  const b = e.target.closest("[data-act]"); if (!b) return;
  const mode = b.dataset.act;
  \$("f-action").value = mode; \$("f-id").value = b.dataset.id;
  \$("dlg-title").textContent = TITLE[mode];
  \$("dlg-sub").textContent = b.dataset.name + " · " + b.dataset.label;
  show("grp-edit", mode === "edit"); show("grp-done", mode === "done"); show("grp-note", mode !== "edit");
  \$("note-label").textContent = mode === "done" ? "Ghi chú khám (không bắt buộc)" : "Lý do huỷ";
  \$("f-appt").value = b.dataset.appt || ""; \$("f-room").value = b.dataset.room || "101";
  \$("f-dx").value = ""; \$("f-note").value = "";
  \$("f-error").textContent = b.dataset.hint || "";
  \$("dlg-ok").textContent = OK[mode];
  \$("dlg-ok").className = mode === "cancel" ? "btn-primary btn-danger" : "btn-primary";
  \$("dlg").showModal();
});
\$("dlg-cancel").addEventListener("click", () => \$("dlg").close());
\$("dlg-form").addEventListener("submit", e => {
  const mode = \$("f-action").value;
  if (mode === "edit" && !\$("f-appt").value) { e.preventDefault(); \$("f-error").textContent = "Vui lòng chọn ngày giờ khám."; }
  if (mode === "cancel" && !\$("f-note").value.trim()) { e.preventDefault(); \$("f-error").textContent = "Vui lòng nhập lý do huỷ."; }
});
$focusJs
</script>
HTML;
require __DIR__ . '/includes/footer.php';
