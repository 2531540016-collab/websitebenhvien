<?php
$trang_hien_tai = 'phongkhoa';
$tieu_de        = 'Phòng/Khoa Dịch Vụ';
require_once __DIR__ . '/layout_header.php';

$ds_khoa = [
    ['fa-truck-medical', 'Khoa Cấp cứu',            'Tiếp nhận và xử lý các ca cấp cứu y tế 24/24h. Đội ngũ y bác sĩ phản ứng nhanh, trang thiết bị hiện đại.', 'Tầng 1 - Nhà A'],
    ['fa-heart-pulse',   'Khoa Tim mạch',           'Khám, điều trị chuyên sâu các bệnh lý về tim mạch, huyết áp, mạch máu và can thiệp nội mạch.',              'Tầng 2 - Nhà B'],
    ['fa-baby',          'Khoa Nhi',                'Chăm sóc sức khỏe toàn diện cho trẻ sơ sinh và trẻ nhỏ. Không gian khám thân thiện, nhẹ nhàng.',           'Tầng 3 - Nhà A'],
    ['fa-x-ray',         'Khoa Chẩn đoán hình ảnh', 'Thực hiện các kỹ thuật chụp X-quang, CT-Scanner, MRI 3.0T và siêu âm màu 4D chất lượng cao.',            'Tầng 1 - Nhà B'],
    ['fa-vial',          'Khoa Xét nghiệm',         'Hệ thống xét nghiệm tự động đạt tiêu chuẩn ISO 15189, trả kết quả nhanh chóng và chính xác.',              'Tầng 2 - Nhà A'],
    ['fa-tooth',         'Khoa Răng Hàm Mặt',       'Khám và điều trị các bệnh lý răng miệng, nha khoa thẩm mỹ, cấy ghép Implant chuyên nghiệp.',               'Tầng 4 - Nhà B'],
    ['fa-eye',           'Khoa Mắt',                'Tầm soát, điều trị khúc xạ, mộng thịt, cườm khô và phẫu thuật Phaco hiện đại không đau.',                  'Tầng 4 - Nhà A'],
    ['fa-user-nurse',    'Khoa Ngoại tổng hợp',     'Phẫu thuật nội soi ít xâm lấn, phẫu thuật tiêu hóa, gan mật và chấn thương chỉnh hình.',                    'Tầng 5 - Nhà A'],
];

$ds_goi = [
    ['fa-notes-medical', 'Khám tổng quát định kỳ', 'Gói khám sức khỏe toàn diện bao gồm xét nghiệm máu, siêu âm, X-quang và tư vấn bác sĩ chuyên khoa.',      'Đặt lịch gói này'],
    ['fa-shield-virus',  'Tầm soát ung thư sớm',   'Sử dụng hệ thống xét nghiệm chỉ số sinh học và chẩn đoán hình ảnh tầm soát sớm các ung thư phổ biến.',       'Đặt lịch gói này'],
    ['fa-id-card',       'Khám Bảo hiểm Y tế',     'Áp dụng thông tuyến BHYT toàn quốc, đảm bảo quyền lợi tối đa và thủ tục thanh toán nhanh gọn.',               'Đặt lịch khám BHYT'],
];
?>

    <!-- SECTION 1: CÁC KHOA CHUYÊN MÔN -->
    <div class="section-box">
        <div class="section-title"><i class="fa-solid fa-sitemap"></i> Danh sách các Khoa chuyên môn</div>
        <?php foreach (array_chunk($ds_khoa, 4) as $hang): ?>
        <div class="cards-row">
            <?php foreach ($hang as [$icon, $ten, $mota, $vitri]): ?>
            <div class="card-col col-4">
                <div class="section-title"><i class="fa-solid <?php echo $icon; ?>"></i> <?php echo h($ten); ?></div>
                <p><?php echo h($mota); ?></p>
                <div style="margin-top: auto; padding-top: 10px;">
                    <span class="badge info"><?php echo h($vitri); ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- SECTION 2: DỊCH VỤ NỔI BẬT -->
    <div class="section-box">
        <div class="section-title"><i class="fa-solid fa-star"></i> Các Gói Dịch Vụ Khám Y Tế Nổi Bật</div>
        <div class="cards-row">
            <?php foreach ($ds_goi as [$icon, $ten, $mota, $nut]): ?>
            <div class="card-col col-3">
                <div class="section-title"><i class="fa-solid <?php echo $icon; ?>"></i> <?php echo h($ten); ?></div>
                <p><?php echo h($mota); ?></p>
                <div style="margin-top: 15px;">
                    <a href="datlich.php" class="btn-primary-action" style="padding: 8px 16px; font-size: 13px; width: 100%;"><i class="fa-regular fa-calendar-check"></i> <?php echo h($nut); ?></a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

<?php require __DIR__ . '/layout_footer.php'; ?>
