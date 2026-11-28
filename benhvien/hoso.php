<?php
require_once __DIR__ . '/../config/db.php';

// Hồ sơ y tế là dữ liệu riêng tư: bắt buộc đăng nhập
if (empty($_SESSION['benhnhan'])) {
    $_SESSION['flash_error'] = 'Vui lòng đăng nhập để xem hồ sơ bệnh nhân.';
    header('Location: dangnhap.php');
    exit();
}
$ma_bn = (int)$_SESSION['benhnhan']['ma_bn'];

// ---- Cập nhật thông tin liên hệ ----
$thongbao = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btn_update_profile'])) {
    $sdt    = trim($_POST['p_phone'] ?? '');
    $email  = trim($_POST['p_email'] ?? '');
    $diachi = trim($_POST['p_address'] ?? '');

    if (!preg_match('/^0\d{9}$/', $sdt) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $thongbao = 'Số điện thoại (10 số, bắt đầu bằng 0) hoặc email chưa đúng định dạng!';
    } else {
        $dup = db()->prepare('SELECT 1 FROM BENH_NHAN WHERE (email = ? OR so_dien_thoai = ?) AND ma_bn <> ? LIMIT 1');
        $dup->execute([$email, $sdt, $ma_bn]);
        if ($dup->fetchColumn()) {
            $thongbao = 'Email hoặc số điện thoại đã được tài khoản khác sử dụng!';
        } else {
            db()->prepare('UPDATE BENH_NHAN SET so_dien_thoai = ?, email = ?, dia_chi = ? WHERE ma_bn = ?')
                ->execute([$sdt, $email, $diachi ?: null, $ma_bn]);
            $thongbao = 'Cập nhật thông tin hồ sơ bệnh nhân thành công!';
        }
    }
}

// ---- Thông tin bệnh nhân (đọc lại từ DB) ----
$st = db()->prepare('SELECT ma_bn, ho_ten, ngay_sinh, gioi_tinh, so_dien_thoai, email, dia_chi, so_bhyt, cccd FROM BENH_NHAN WHERE ma_bn = ?');
$st->execute([$ma_bn]);
$bn = $st->fetch();
if (!$bn) { unset($_SESSION['benhnhan']); header('Location: dangnhap.php'); exit(); }
$_SESSION['benhnhan'] = array_merge($_SESSION['benhnhan'], $bn);
$benhnhan = $_SESSION['benhnhan'];

// ---- Lịch sử khám + đơn thuốc ----
$st = db()->prepare("SELECT pk.ma_pk, pk.ngay_kham, pk.chan_doan, pk.trang_thai, bs.ho_ten AS ten_bs, bs.chuyen_khoa,
        (SELECT GROUP_CONCAT(CONCAT(dt.ten_thuoc, ' (', dt.so_luong, ') - HD: ', COALESCE(dt.lieu_dung, '')) SEPARATOR '; ')
           FROM DON_THUOC dt WHERE dt.ma_pk = pk.ma_pk) AS don_thuoc
    FROM PHIEU_KHAM pk LEFT JOIN BAC_SI bs ON bs.ma_bs = pk.ma_bs
    WHERE pk.ma_bn = ? ORDER BY pk.ngay_kham DESC");
$st->execute([$ma_bn]);
$ds_lich = $st->fetchAll();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hồ Sơ Bệnh Nhân - Bệnh viện Đa khoa Xây dựng</title>
    <link rel="icon" type="image/png" href="logo.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="trang_web_b_nh_vi_n.css">
    <style>
        .profile-header-card {
            display: flex;
            align-items: center;
            gap: 24px;
            background: linear-gradient(135deg, #111c2a 0%, #0d9488 100%);
            color: var(--white);
            padding: 28px;
            border-radius: var(--radius-lg);
            margin-bottom: 24px;
            box-shadow: var(--shadow-md);
            flex-wrap: wrap;
        }

        .profile-avatar-big {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: var(--white);
            color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            font-weight: 700;
            border: 4px solid rgba(255, 255, 255, 0.3);
            flex-shrink: 0;
        }

        .profile-meta {
            flex: 1;
        }

        .profile-meta h2 {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .profile-meta p {
            font-size: 14px;
            color: #e2e8f0;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .vitals-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .vital-card {
            background: #f8fafc;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 16px;
            text-align: center;
        }

        .vital-card i {
            font-size: 24px;
            color: var(--primary-color);
            margin-bottom: 8px;
        }

        .vital-card .vital-val {
            font-size: 20px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .vital-card .vital-lbl {
            font-size: 12px;
            color: var(--text-gray);
        }

        @media (max-width: 768px) {
            .vitals-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .profile-header-card {
                flex-direction: column;
                text-align: center;
            }
            .profile-meta p {
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<div class="container">

    <!-- HEADER GIAO DIỆN BỆNH NHÂN -->
    <header>
        <div class="header-top">
            <div class="logo-box">
                <div class="logo-icon-badge">
                    <i class="fa-solid fa-hospital"></i>
                </div>
                <div class="logo-text-wrap">
                    <h2>HEALTHCHECK</h2>
                    <span>PATIENT PORTAL</span>
                </div>
            </div>

            <div class="header-info">
                <div class="hospital-title">
                    <i class="fa-solid fa-heart-pulse"></i> BỆNH VIỆN ĐA KHOA XÂY DỰNG
                </div>
                <div class="search-and-emergency">
                    <div class="search-box">
                        <i class="fa-solid fa-magnifying-glass search-icon-inside"></i>
                        <input type="text" placeholder="Nhập tên bác sĩ cần tìm...">
                        <button type="button"><i class="fa-solid fa-search"></i> Tìm kiếm</button>
                    </div>
                    <div class="emergency-box">
                        <i class="fa-solid fa-phone-volume"></i> SĐT Khẩn cấp: 115 - 024.3838.9999
                    </div>
                </div>
            </div>

            <div class="header-auth-actions">
                <?php if ($benhnhan): ?>
                    <a href="hoso.php" class="btn-auth-login"><i class="fa-solid fa-circle-user"></i> <?php echo htmlspecialchars($benhnhan['ho_ten']); ?></a>
                    <a href="dangxuat.php" class="btn-auth-register"><i class="fa-solid fa-right-from-bracket"></i> Đăng xuất</a>
                <?php else: ?>
                    <a href="dangnhap.php" class="btn-auth-login"><i class="fa-solid fa-right-to-bracket"></i> Đăng nhập</a>
                    <a href="dangki.php" class="btn-auth-register"><i class="fa-solid fa-user-plus"></i> Đăng ký</a>
                <?php endif; ?>
            </div>
        </div>

        <nav class="navbar">
            <a href="hoso.php" class="nav-item active"><i class="fa-solid fa-id-card-clip"></i> Hồ sơ</a>
            <a href="patient_notifications.html" class="nav-item"><i class="fa-regular fa-bell"></i> Thông báo</a>
            <a href="patient_departments.html" class="nav-item"><i class="fa-solid fa-clinic-medical"></i> Phòng/Khoa dịch vụ</a>
            <a href="patient_contact.html" class="nav-item"><i class="fa-solid fa-headset"></i> Hướng dẫn liên hệ</a>
            <a href="datlich.php" class="nav-item"><i class="fa-regular fa-calendar-check"></i> Đặt lịch khám</a>
        </nav>
    </header>

    <?php if (!empty($thongbao)): ?>
        <div style="padding: 14px 18px; margin-bottom: 20px; background: #e6fffa; color: #0d9488; border: 1px solid #b2f5ea; border-radius: 8px; font-weight: 600;">
            <i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($thongbao); ?>
        </div>
    <?php endif; ?>

    <!-- THẺ TỔNG QUAN HỒ SƠ BỆNH NHÂN -->
    <div class="profile-header-card">
        <div class="profile-avatar-big">
            <i class="fa-solid fa-user-injured"></i>
        </div>
        <div class="profile-meta">
            <h2><?php echo htmlspecialchars($bn['ho_ten']); ?> <span class="badge success" style="font-size: 13px;">Tài khoản đã xác thực</span></h2>
            <p>
                <span><i class="fa-solid fa-id-badge"></i> Mã Bệnh Nhân: <strong>BN-<?php echo str_pad($bn['ma_bn'], 6, '0', STR_PAD_LEFT); ?></strong></span>
                <span><i class="fa-solid fa-cake-candles"></i> Ngày sinh: <?php echo !empty($bn['ngay_sinh']) ? date('d/m/Y', strtotime($bn['ngay_sinh'])) : 'Chưa cập nhật'; ?></span>
                <span><i class="fa-solid fa-venus-mars"></i> Giới tính: <?php echo htmlspecialchars($bn['gioi_tinh'] ?: 'Chưa cập nhật'); ?></span>
                <span><i class="fa-solid fa-credit-card"></i> Thẻ BHYT: <?php echo htmlspecialchars($bn['so_bhyt'] ?: 'Chưa cập nhật'); ?></span>
            </p>
        </div>
        <div>
            <button class="btn-auth-login" style="background: rgba(255,255,255,0.2); color: white; border: 1px solid white;"><i class="fa-solid fa-file-pdf"></i> Tải Hồ sơ PDF</button>
        </div>
    </div>

    <!-- CHỈ SỐ SỨC KHỎE HIỆN TẠI -->
    <div class="vitals-grid">
        <div class="vital-card">
            <i class="fa-solid fa-droplet"></i>
            <div class="vital-val">O (Rh+)</div>
            <div class="vital-lbl">Nhóm máu</div>
        </div>
        <div class="vital-card">
            <i class="fa-solid fa-weight-scale"></i>
            <div class="vital-val">54 kg</div>
            <div class="vital-lbl">Cân nặng (BMI: 20.8)</div>
        </div>
        <div class="vital-card">
            <i class="fa-solid fa-ruler-vertical"></i>
            <div class="vital-val">161 cm</div>
            <div class="vital-lbl">Chiều cao</div>
        </div>
        <div class="vital-card">
            <i class="fa-solid fa-heart-pulse"></i>
            <div class="vital-val">120/80 mmHg</div>
            <div class="vital-lbl">Huyết áp trung bình</div>
        </div>
    </div>

    <!-- HÀNG 2 CỘT: CẬP NHẬT THÔNG TIN CÁ NHÂN & TIỀN SỬ BỆNH LÝ -->
    <div class="cards-row">
        <!-- CỘT 1: THÔNG TIN CHI TIẾT & SỬA -->
        <div class="card-col col-3">
            <div class="section-title"><i class="fa-solid fa-user-pen"></i> Thông tin liên hệ & Cập nhật</div>
            <form id="profile-edit-form" method="POST" action="hoso.php">
                <div class="form-group">
                    <label for="p-phone">Số điện thoại chính</label>
                    <input type="tel" id="p-phone" name="p_phone" value="<?php echo htmlspecialchars($bn['so_dien_thoai'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="p-email">Địa chỉ Email</label>
                    <input type="email" id="p-email" name="p_email" value="<?php echo htmlspecialchars($bn['email'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="p-address">Địa chỉ thường trú</label>
                    <input type="text" id="p-address" name="p_address" value="<?php echo htmlspecialchars($bn['dia_chi'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="p-relative">Người liên hệ khẩn cấp (SĐT)</label>
                    <input type="text" id="p-relative" name="p_relative" value="Trần Quốc Hùng (Chồng) - 0912345678">
                </div>
                <button type="submit" name="btn_update_profile" class="btn-primary-action" style="width: 100%;"><i class="fa-solid fa-floppy-disk"></i> Lưu thay đổi thông tin</button>
            </form>
        </div>

        <!-- CỘT 2: TIỀN SỬ BỆNH LÝ & BẢO HIỂM -->
        <div class="card-col col-3">
            <div class="section-title"><i class="fa-solid fa-notes-medical"></i> Tiền sử y tế & Dị ứng</div>
            
            <div style="margin-bottom: 16px;">
                <strong><i class="fa-solid fa-triangle-exclamation" style="color: var(--danger);"></i> Tiền sử dị ứng:</strong>
                <p style="margin-top: 4px;">- Dị ứng nhẹ với Penicillin<br>- Dị ứng Phấn hoa mùa xuân</p>
            </div>

            <div style="margin-bottom: 16px;">
                <strong><i class="fa-solid fa-stethoscope" style="color: var(--primary-color);"></i> Bệnh lý mãn tính:</strong>
                <p style="margin-top: 4px;">- Tiền sử đau dạ dày nhẹ (Năm 2023)<br>- Thiếu máu nhẹ theo đợt</p>
            </div>

            <div>
                <strong><i class="fa-solid fa-shield-halved" style="color: #0d9488;"></i> Thông tin Bảo hiểm Y tế:</strong>
                <p style="margin-top: 4px;">Nơi đăng ký KCB ban đầu: <em>Bệnh viện Đa khoa Xây dựng</em><br>Hạn giá trị thẻ: 31/12/2026 (Còn hiệu lực)</p>
            </div>
        </div>
    </div>

    <!-- SECTION: LỊCH SỬ KHÁM BỆNH & ĐƠN THUỐC ĐIỆN TỬ -->
    <div class="section-box">
        <div class="section-title"><i class="fa-solid fa-clock-rotate-left"></i> Lịch sử khám bệnh & Đơn thuốc đã kê</div>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>NGÀY KHÁM</th>
                        <th>CHUYÊN KHOA</th>
                        <th>BÁC SĨ ĐIỀU TRỊ</th>
                        <th>CHẨN ĐOÁN CHI TIẾT</th>
                        <th>ĐƠN THUỐC / KẾT QUẢ</th>
                        <th>TRẠNG THÁI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($ds_lich): foreach ($ds_lich as $row):
                        $tt  = $row['trang_thai'];
                        $cls = $tt === 'Đã khám' ? 'success' : (in_array($tt, ['Chờ phê duyệt', 'Đã phê duyệt'], true) ? 'info' : 'danger');
                        $nhan = $tt === 'Đã khám' ? 'Hoàn thành' : ($tt === 'Đã phê duyệt' ? 'Chờ khám' : $tt);
                    ?>
                        <tr>
                            <td><strong><?php echo date('d/m/Y', strtotime($row['ngay_kham'])); ?></strong></td>
                            <td><?php echo htmlspecialchars($row['chuyen_khoa'] ?? ''); ?></td>
                            <td><?php echo $row['ten_bs'] ? 'BS. ' . htmlspecialchars($row['ten_bs']) : 'Chưa phân công'; ?></td>
                            <td><?php echo htmlspecialchars($row['chan_doan'] ?: 'Đang chờ khám'); ?></td>
                            <td>
                                <?php if (!empty($row['don_thuoc'])): ?>
                                    <span style="color: var(--primary-color); font-weight: 600;"><?php echo htmlspecialchars($row['don_thuoc']); ?></span>
                                <?php else: ?>
                                    <span class="sub-text">Chưa có đơn thuốc</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="badge <?php echo $cls; ?>"><?php echo htmlspecialchars($nhan); ?></span></td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td colspan="6" style="text-align:center;padding:18px;">Chưa có lịch sử khám bệnh.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- FOOTER -->
    <footer>
        <div class="footer-top-row">
            <div class="footer-brand">
                <i class="fa-solid fa-hospital fa-lg" style="color: var(--primary-color);"></i>
                <h3>BỆNH VIỆN ĐA KHOA XÂY DỰNG</h3>
            </div>
            <div class="footer-links">
                <a href="index.php">Trang chủ Bệnh nhân</a>
                <a href="hoso.php">Hồ sơ bệnh nhân</a>
                <a href="patient_notifications.html">Thông báo</a>
                <a href="patient_departments.html">Phòng/Khoa dịch vụ</a>
                <a href="patient_contact.html">Hướng dẫn liên hệ</a>
                <a href="datlich.php">Đặt lịch khám</a>
                <a href="dangnhap.php">Đăng nhập Bệnh nhân</a>
            </div>
        </div>
        <div class="footer-bottom-row">
            <div>© 2026 Bệnh viện Đa khoa Xây dựng. Tất cả quyền được bảo lưu.</div>
            <div>Hotline hỗ trợ kỹ thuật & cấp cứu: 115 - 024.3838.9999</div>
        </div>
    </footer>

</div>

</body>
</html>