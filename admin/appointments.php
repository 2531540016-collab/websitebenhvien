<?php
require_once __DIR__ . '/includes/functions_admin.php';
$title = 'Quản lý lịch khám'; $page = 'appointments';
$db = get_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    updateAppointmentStatus((int)$_POST['ma_pk'], $_POST['status']);
    flash_admin("Đã cập nhật trạng thái lịch khám!");
    header('Location: appointments.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_change_doc'])) {
    $ma_pk = (int)$_POST['ma_pk'];
    $bs_moi = (int)$_POST['ma_bs_moi'];
    $ly_do = trim($_POST['ly_do']);
    if (changeAppointmentDoctor($ma_pk, $bs_moi, $ly_do)) {
        flash_admin("Đã đổi bác sĩ thành công và gửi thông báo cho bệnh nhân!");
    } else {
        flash_admin("Đổi bác sĩ thất bại!", "error");
    }
    header('Location: appointments.php'); exit;
}

$tab = $_GET['tab'] ?? 'all';
$q = trim($_GET['q'] ?? '');

$sql = "SELECT pk.*, bn.ho_ten AS ten_bn, bn.so_dien_thoai AS sdt_bn, bn.email AS email_bn, bs.ho_ten AS ten_bs, bs.trang_thai AS trang_thai_bs, bs.chuyen_khoa AS chuyen_khoa_bs
        FROM PHIEU_KHAM pk
        JOIN BENH_NHAN bn ON pk.ma_bn = bn.ma_bn
        JOIN BAC_SI bs ON pk.ma_bs = bs.ma_bs WHERE 1=1";

if ($tab === 'cho') $sql .= " AND pk.trang_thai = 'Chờ phê duyệt'";
elseif ($tab === 'da_duyet') $sql .= " AND pk.trang_thai = 'Đã phê duyệt'";
elseif ($tab === 'da_kham') $sql .= " AND pk.trang_thai = 'Đã khám'";
elseif ($tab === 'tu_choi') $sql .= " AND pk.trang_thai = 'Từ chối'";
elseif ($tab === 'can_doi') $sql .= " AND pk.trang_thai IN ('Chờ phê duyệt', 'Đã phê duyệt') AND bs.trang_thai = 'Nghỉ'";

$params = [];
if ($q !== '') {
    $sql .= " AND (bn.ho_ten LIKE ? OR bs.ho_ten LIKE ? OR pk.trieu_chung LIKE ?)";
    $params = ["%$q%", "%$q%", "%$q%"];
}
$sql .= " ORDER BY pk.ma_pk DESC";
$stmtList = $db->prepare($sql);
$stmtList->execute($params);
$list = $stmtList->fetchAll();

$active_doctors = $db->query("SELECT * FROM BAC_SI WHERE trang_thai = 'Đang làm'")->fetchAll();

require __DIR__ . '/includes/header.php';
?>

<section class="table-section">
    <div class="toolbar" style="margin-bottom:16px;">
        <div class="tab-buttons" role="group">
            <a href="appointments.php?tab=all" class="btn-tab <?= $tab==='all'?'active':'' ?>">Tất cả</a>
            <a href="appointments.php?tab=cho" class="btn-tab <?= $tab==='cho'?'active':'' ?>">Chờ phê duyệt</a>
            <a href="appointments.php?tab=da_duyet" class="btn-tab <?= $tab==='da_duyet'?'active':'' ?>">Đã phê duyệt</a>
            <a href="appointments.php?tab=da_kham" class="btn-tab <?= $tab==='da_kham'?'active':'' ?>">Đã khám</a>
            <a href="appointments.php?tab=tu_choi" class="btn-tab <?= $tab==='tu_choi'?'active':'' ?>">Từ chối</a>
            <a href="appointments.php?tab=can_doi" class="btn-tab <?= $tab==='can_doi'?'active':'' ?>" style="color:#ef4444;"><i class="fa-solid fa-triangle-exclamation"></i> Cần đổi bác sĩ (AD10)</a>
        </div>
        <form method="get" class="search-box" style="display:flex;align-items:center;">
            <input type="search" name="q" value="<?= e_admin($q) ?>" placeholder="Tìm theo tên, bác sĩ, triệu chứng..." style="padding:8px 12px;border:1px solid #cbd5e1;border-radius:6px;">
            <button type="submit" class="btn-primary" style="padding:8px 12px;margin-left:6px;border:none;cursor:pointer;">Tìm</button>
        </form>
    </div>

    <div class="table-scroll">
        <table class="data-table wide wider">
            <thead>
                <tr>
                    <th>MÃ LỊCH KHÁM</th>
                    <th>HỌ TÊN BỆNH NHÂN</th>
                    <th>SỐ ĐIỆN THOẠI</th>
                    <th>TRIỆU CHỨNG</th>
                    <th>NGÀY KHÁM</th>
                    <th>BÁC SĨ PHỤ TRÁCH</th>
                    <th>TRẠNG THÁI</th>
                    <th>THAO TÁC</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($list as $p): ?>
                <tr style="<?= $p['trang_thai_bs'] === 'Nghỉ' ? 'background:#fef2f2;' : '' ?>">
                    <td><strong>LK<?= str_pad($p['ma_pk'], 3, '0', STR_PAD_LEFT) ?></strong></td>
                    <td><strong><?= e_admin($p['ten_bn']) ?></strong></td>
                    <td><?= e_admin($p['sdt_bn']) ?></td>
                    <td><?= e_admin($p['trieu_chung']) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($p['ngay_kham'])) ?></td>
                    <td>
                        <strong><?= e_admin($p['ten_bs']) ?></strong>
                        <?php if ($p['trang_thai_bs'] === 'Nghỉ'): ?>
                            <br><span class="badge danger">BS đang nghỉ</span>
                        <?php endif; ?>
                        <?php if (!empty($p['ly_do_doi_bs'])): ?>
                            <br><span class="sub-text">(Đã đổi: <?= e_admin($p['ly_do_doi_bs']) ?>)</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="badge <?= in_array($p['trang_thai'], ['Đã phê duyệt','Đã khám'], true)?'success':($p['trang_thai']==='Chờ phê duyệt'?'warning':'danger') ?>">
                            <?= e_admin($p['trang_thai']) ?>
                        </span>
                    </td>
                    <td>
                        <div style="display:flex;gap:4px;flex-wrap:wrap;">
                            <?php if ($p['trang_thai'] === 'Chờ phê duyệt'): ?>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="ma_pk" value="<?= $p['ma_pk'] ?>">
                                    <button name="update_status" onclick="this.form.status.value='Đã phê duyệt'" class="btn-sm btn-approve" style="border:none;cursor:pointer;">Duyệt</button>
                                    <button name="update_status" onclick="this.form.status.value='Từ chối'" class="btn-sm btn-reject" style="border:none;cursor:pointer;">Từ chối</button>
                                    <input type="hidden" name="status" value="">
                                </form>
                            <?php endif; ?>
                            <button class="btn-lock" onclick="openChangeModal(<?= $p['ma_pk'] ?>, '<?= e_admin($p['ten_bs']) ?>')" style="padding:4px 8px;border-radius:4px;cursor:pointer;">Đổi BS</button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<dialog id="dlg-doc" style="border:none;border-radius:12px;padding:24px;box-shadow:0 10px 25px rgba(0,0,0,0.2);max-width:450px;width:100%;">
    <form method="post" class="dialog-form">
        <h3>Đổi bác sĩ cho lịch khám</h3>
        <input type="hidden" name="ma_pk" id="modal_ma_pk">
        <label class="field" style="display:flex;flex-direction:column;gap:6px;margin-top:12px;">Lý do đổi
            <select name="ly_do" required style="padding:10px;border:1px solid #cbd5e1;border-radius:6px;">
                <option value="Bác sĩ bị bệnh">Bác sĩ bị bệnh</option>
                <option value="Bác sĩ nghỉ phép">Bác sĩ nghỉ phép</option>
                <option value="Lý do khác">Lý do khác</option>
            </select>
        </label>
        <label class="field" style="display:flex;flex-direction:column;gap:6px;margin-top:12px;">Bác sĩ thay thế
            <select name="ma_bs_moi" required style="padding:10px;border:1px solid #cbd5e1;border-radius:6px;">
                <?php foreach ($active_doctors as $d): ?>
                    <option value="<?= $d['ma_bs'] ?>"><?= e_admin($d['ho_ten']) ?> (<?= e_admin($d['chuyen_khoa']) ?>)</option>
                <?php endforeach; ?>
            </select>
        </label>
        <div class="dialog-actions" style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px;">
            <button type="button" class="btn-ghost" onclick="document.getElementById('dlg-doc').close()">Hủy</button>
            <button type="submit" name="btn_change_doc" class="btn-primary" style="border:none;cursor:pointer;">Xác nhận đổi</button>
        </div>
    </form>
</dialog>

<script>
function openChangeModal(id, name) {
    document.getElementById('modal_ma_pk').value = id;
    document.getElementById('dlg-doc').showModal();
}
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>