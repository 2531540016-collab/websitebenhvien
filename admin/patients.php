<?php
require_once __DIR__ . '/includes/functions_admin.php';
$title = 'Quản lý bệnh nhân'; $page = 'patients';
$db = get_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['btn_add'])) {
        $ho_ten = trim($_POST['ho_ten']);
        $cccd = trim($_POST['cccd']);
        $sdt = trim($_POST['so_dien_thoai']);

        $check = $db->prepare("SELECT COUNT(*) FROM BENH_NHAN WHERE cccd = ?");
        $check->execute([$cccd]);
        if ($check->fetchColumn() > 0) {
            flash_admin("Lỗi: Số CCCD $cccd đã tồn tại!", "error");
        } else {
            $stmt = $db->prepare("INSERT INTO BENH_NHAN (ho_ten, cccd, so_dien_thoai, gioi_tinh) VALUES (?, ?, ?, ?)");
            $stmt->execute([$ho_ten, $cccd, $sdt, $_POST['gioi_tinh']]);
            flash_admin("Thêm bệnh nhân mới thành công!");
        }
    } elseif (isset($_POST['btn_delete'])) {
        $stmt = $db->prepare("DELETE FROM BENH_NHAN WHERE ma_bn = ?");
        $stmt->execute([(int)$_POST['ma_bn']]);
        flash_admin("Đã xóa bệnh nhân khỏi hệ thống.");
    }
    header('Location: patients.php'); exit;
}

$patients = $db->query("SELECT * FROM BENH_NHAN ORDER BY ma_bn DESC")->fetchAll();
require __DIR__ . '/includes/header.php';
?>

<section class="table-section" style="margin-bottom:24px; padding:20px;">
    <h3><i class="fa-solid fa-user-plus"></i> Thêm Bệnh nhân mới</h3>
    <form method="post" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)) 120px; gap:12px; margin-top:14px;">
        <input type="text" name="ho_ten" placeholder="Họ và tên *" required style="padding:10px; border:1px solid #cbd5e1; border-radius:6px;">
        <input type="text" name="cccd" placeholder="Số CCCD (12 số) *" required pattern="\d{12}" title="12 chữ số" style="padding:10px; border:1px solid #cbd5e1; border-radius:6px;">
        <input type="text" name="so_dien_thoai" placeholder="Số điện thoại *" required style="padding:10px; border:1px solid #cbd5e1; border-radius:6px;">
        <select name="gioi_tinh" style="padding:10px; border:1px solid #cbd5e1; border-radius:6px;">
            <option value="Nam">Nam</option>
            <option value="Nữ">Nữ</option>
            <option value="Khác">Khác</option>
        </select>
        <button type="submit" name="btn_add" class="btn-primary" style="cursor:pointer; border:none;"><i class="fa-solid fa-plus"></i> Thêm</button>
    </form>
</section>

<section class="table-section">
    <div class="table-header">
        <h3>Danh sách Bệnh nhân (<?= count($patients) ?>)</h3>
    </div>
    <div class="table-scroll">
        <table class="data-table wide">
            <thead>
                <tr>
                    <th>MÃ BỆNH NHÂN</th>
                    <th>HỌ TÊN</th>
                    <th>CCCD</th>
                    <th>SỐ ĐIỆN THOẠI</th>
                    <th>GIỚI TÍNH</th>
                    <th>THAO TÁC</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($patients as $bn): ?>
                <tr>
                    <td><strong>BN<?= str_pad($bn['ma_bn'], 3, '0', STR_PAD_LEFT) ?></strong></td>
                    <td><strong><?= e_admin($bn['ho_ten']) ?></strong></td>
                    <td><?= e_admin($bn['cccd'] ?? '—') ?></td>
                    <td><?= e_admin($bn['so_dien_thoai']) ?></td>
                    <td><?= e_admin($bn['gioi_tinh']) ?></td>
                    <td>
                        <form method="post" style="display:inline;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa bệnh nhân này?')">
                            <input type="hidden" name="ma_bn" value="<?= $bn['ma_bn'] ?>">
                            <button type="submit" name="btn_delete" class="btn-sm btn-reject" style="border:none;cursor:pointer;"><i class="fa-solid fa-trash"></i> Xóa</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>