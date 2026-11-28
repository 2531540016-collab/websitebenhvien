<?php
require_once __DIR__ . '/includes/functions_admin.php';
$title = 'Quản lý bác sĩ'; $page = 'doctors';
$db = get_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_status'])) {
    $ma_bs = (int)$_POST['ma_bs'];
    $new_status = $_POST['current_status'] === 'Đang làm' ? 'Nghỉ' : 'Đang làm';
    $stmt = $db->prepare("UPDATE BAC_SI SET trang_thai = ? WHERE ma_bs = ?");
    $stmt->execute([$new_status, $ma_bs]);
    flash_admin("Đã cập nhật trạng thái làm việc của bác sĩ!");
    header('Location: doctors.php'); exit;
}

$doctors = $db->query("SELECT * FROM BAC_SI ORDER BY ma_bs ASC")->fetchAll();
require __DIR__ . '/includes/header.php';
?>

<section class="table-section">
    <div class="table-header flex-between">
        <h3>Danh sách Bác sĩ (AD05)</h3>
    </div>
    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>MÃ BÁC SĨ</th>
                    <th>HỌ TÊN BÁC SĨ</th>
                    <th>CHUYÊN NGÀNH</th>
                    <th>EMAIL / SĐT</th>
                    <th>TRẠNG THÁI</th>
                    <th>THAO TÁC</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($doctors as $d): ?>
                <tr>
                    <td><strong>BS<?= str_pad($d['ma_bs'], 3, '0', STR_PAD_LEFT) ?></strong></td>
                    <td><strong><?= e_admin($d['ho_ten']) ?></strong></td>
                    <td><?= e_admin($d['chuyen_khoa']) ?></td>
                    <td><?= e_admin($d['email']) ?><br><span class="sub-text"><?= e_admin($d['so_dien_thoai']) ?></span></td>
                    <td>
                        <span class="badge <?= $d['trang_thai'] === 'Đang làm' ? 'success' : 'muted' ?>">
                            <?= e_admin($d['trang_thai']) ?>
                        </span>
                    </td>
                    <td>
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="ma_bs" value="<?= $d['ma_bs'] ?>">
                            <input type="hidden" name="current_status" value="<?= $d['trang_thai'] ?>">
                            <button type="submit" name="toggle_status" class="btn-lock" style="padding:6px 12px;border-radius:6px;cursor:pointer;">
                                <?= $d['trang_thai'] === 'Đang làm' ? '<i class="fa-solid fa-user-clock"></i> Cho nghỉ' : '<i class="fa-solid fa-user-check"></i> Đi làm lại' ?>
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>