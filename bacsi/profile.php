<?php
require_once __DIR__ . '/includes/auth.php';
$doctor = require_doctor();
$bs     = (int)$doctor['ma_bs'];
$title  = 'Thông tin cá nhân';
$page   = 'profile';

$msg = ['info' => null, 'pw' => null];   // [nội dung, 'ok'|'error']
$editing = false;
$form = $doctor;                          // giá trị hiển thị trong form

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $act = $_POST['action'] ?? '';

    if ($act === 'info') {
        $n = trim($_POST['n'] ?? '');
        $g = $_POST['g'] ?? '';
        $e = trim($_POST['e'] ?? '');
        $p = trim($_POST['p'] ?? '');
        $form = array_merge($doctor, ['ho_ten' => $n, 'gioi_tinh' => $g, 'email' => $e, 'so_dien_thoai' => $p]);

        if ($n === '')                                             $msg['info'] = ['Vui lòng nhập họ và tên.', 'error'];
        elseif (!in_array($g, ['Nam', 'Nữ', 'Khác'], true))        $msg['info'] = ['Giới tính không hợp lệ.', 'error'];
        elseif (!filter_var($e, FILTER_VALIDATE_EMAIL))            $msg['info'] = ['Email chưa đúng định dạng.', 'error'];
        elseif ($p !== '' && !preg_match('/^0\d{9}$/', $p))        $msg['info'] = ['Số điện thoại gồm 10 số, bắt đầu bằng 0.', 'error'];
        else {
            $dup = db()->prepare('SELECT 1 FROM BAC_SI WHERE email = ? AND ma_bs <> ?');
            $dup->execute([$e, $bs]);
            if ($dup->fetchColumn()) {
                $msg['info'] = ['Email này đã được bác sĩ khác sử dụng.', 'error'];
            } else {
                db()->prepare('UPDATE BAC_SI SET ho_ten = ?, gioi_tinh = ?, email = ?, so_dien_thoai = ? WHERE ma_bs = ?')
                    ->execute([$n, $g, $e, $p ?: null, $bs]);
                flash_bs('Đã lưu thông tin cá nhân');
                bs_redirect('profile.php');
            }
        }
        $editing = $msg['info'] !== null;   // lỗi -> giữ chế độ chỉnh sửa
    }

    if ($act === 'password') {
        $old = (string)($_POST['old'] ?? '');
        $new = (string)($_POST['new'] ?? '');
        $new2 = (string)($_POST['new2'] ?? '');
        if ($old === '' || $new === '' || $new2 === '')  $msg['pw'] = ['Vui lòng nhập đủ các trường.', 'error'];
        elseif (strlen($new) < 8)                         $msg['pw'] = ['Mật khẩu mới cần tối thiểu 8 ký tự.', 'error'];
        elseif ($new === $old)                            $msg['pw'] = ['Mật khẩu mới phải khác mật khẩu hiện tại.', 'error'];
        elseif ($new !== $new2)                           $msg['pw'] = ['Mật khẩu nhập lại không khớp.', 'error'];
        else {
            $st = db()->prepare('SELECT mat_khau FROM BAC_SI WHERE ma_bs = ?');
            $st->execute([$bs]);
            if (!password_verify($old, (string)$st->fetchColumn())) {
                $msg['pw'] = ['Mật khẩu hiện tại không đúng.', 'error'];
            } else {
                db()->prepare('UPDATE BAC_SI SET mat_khau = ? WHERE ma_bs = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $bs]);
                flash_bs('Đã cập nhật mật khẩu.');
                bs_redirect('profile.php');
            }
        }
    }
}

$extra_head = '<link rel="stylesheet" href="profile.css">';
$dis = $editing ? '' : ' disabled';

function msg_box(?array $m): string {
    if (!$m) return '';
    return '<div class="form-msg ' . h($m[1]) . '" role="status">' . h($m[0]) . '</div>';
}

require __DIR__ . '/includes/header.php';
?>
                <section class="card profile-head">
                    <div class="profile-avatar" aria-hidden="true"><?= h(initial($doctor['ho_ten'])) ?></div>
                    <div class="profile-meta">
                        <h3>BS. <?= h($doctor['ho_ten']) ?></h3>
                        <p>Chuyên khoa <?= h($doctor['chuyen_khoa']) ?></p>
                        <div class="chips"><span class="badge role">BS<?= str_pad($doctor['ma_bs'], 3, '0', STR_PAD_LEFT) ?></span><span class="badge success"><?= h($doctor['trang_thai']) ?></span></div>
                    </div>
                </section>

                <div class="profile-grid">
                    <form class="table-section" method="post" id="info-form">
                        <input type="hidden" name="action" value="info">
                        <div class="table-header flex-between">
                            <h3>Thông tin cá nhân</h3>
                            <div class="actions">
                                <button type="button" class="btn-ghost" id="edit-btn"<?= $editing ? ' hidden' : '' ?>><i class="fa-solid fa-pen"></i> Chỉnh sửa</button>
                                <a href="profile.php" class="btn-ghost" id="cancel-btn"<?= $editing ? '' : ' hidden' ?> style="text-decoration:none;display:inline-flex;align-items:center;">Huỷ</a>
                                <button type="submit" class="btn-primary" id="save-btn"<?= $editing ? '' : ' hidden' ?>>Lưu thay đổi</button>
                            </div>
                        </div>
                        <?= msg_box($msg['info']) ?>
                        <div class="form-grid">
                            <label class="field">Mã bác sĩ <i class="fa-solid fa-lock lock-ico" title="Do quản trị viên quản lý"></i><input type="text" value="BS<?= str_pad($doctor['ma_bs'], 3, '0', STR_PAD_LEFT) ?>" disabled></label>
                            <label class="field">Họ và tên<input name="n" type="text" value="<?= h($form['ho_ten']) ?>" data-edit<?= $dis ?>></label>
                            <label class="field">CCCD <i class="fa-solid fa-lock lock-ico" title="Do quản trị viên quản lý"></i><input type="text" value="<?= h($doctor['cccd']) ?>" disabled></label>
                            <label class="field">Giới tính<select name="g" data-edit<?= $dis ?>><?php foreach (['Nam', 'Nữ', 'Khác'] as $g): ?><option<?= ($form['gioi_tinh'] ?? '') === $g ? ' selected' : '' ?>><?= $g ?></option><?php endforeach; ?></select></label>
                            <label class="field">Email<input name="e" type="email" value="<?= h($form['email']) ?>" data-edit<?= $dis ?>></label>
                            <label class="field">Số điện thoại<input name="p" type="text" value="<?= h($form['so_dien_thoai']) ?>" placeholder="10 chữ số, bắt đầu bằng 0" data-edit<?= $dis ?>></label>
                            <label class="field">Chuyên ngành <i class="fa-solid fa-lock lock-ico" title="Do quản trị viên quản lý"></i><input type="text" value="<?= h($doctor['chuyen_khoa']) ?>" disabled></label>
                            <label class="field">Trạng thái làm việc <i class="fa-solid fa-lock lock-ico" title="Do quản trị viên quản lý"></i><input type="text" value="<?= h($doctor['trang_thai']) ?>" disabled></label>
                        </div>
                        <p class="hint"><i class="fa-solid fa-lock lock-ico"></i> Các trường có biểu tượng khoá do quản trị viên quản lý. Liên hệ admin nếu cần thay đổi.</p>
                    </form>

                    <form class="table-section" method="post" id="pw-form">
                        <input type="hidden" name="action" value="password">
                        <div class="table-header"><h3>Đổi mật khẩu</h3></div>
                        <div class="pw-stack">
                            <?= msg_box($msg['pw']) ?>
                            <label class="field">Mật khẩu hiện tại<input name="old" type="password" autocomplete="current-password"></label>
                            <label class="field">Mật khẩu mới<input name="new" type="password" autocomplete="new-password" placeholder="Tối thiểu 8 ký tự"></label>
                            <label class="field">Nhập lại mật khẩu mới<input name="new2" type="password" autocomplete="new-password"></label>
                            <button type="submit" class="btn-primary">Cập nhật mật khẩu</button>
                        </div>
                    </form>
                </div>
<?php
// JS chỉ bật/tắt chế độ chỉnh sửa trên giao diện; dữ liệu lưu bằng form POST.
$extra_script = <<<'HTML'
<script>
document.getElementById("edit-btn")?.addEventListener("click", () => {
  document.querySelectorAll("[data-edit]").forEach(el => el.disabled = false);
  document.getElementById("edit-btn").hidden = true;
  document.getElementById("cancel-btn").hidden = false;
  document.getElementById("save-btn").hidden = false;
  document.querySelector("[name=n]").focus();
});
</script>
HTML;
require __DIR__ . '/includes/footer.php';
