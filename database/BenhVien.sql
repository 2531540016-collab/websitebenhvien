-- ==============================================================================
-- CSDL DUY NHẤT "BenhVien" (MySQL / MariaDB) dùng chung cho 3 website:
--   /benhvien (bệnh nhân)   /admin (quản trị)   /bacsi (bác sĩ)
-- Import:  /opt/lampp/bin/mysql -u root < database/BenhVien.sql
-- LƯU Ý: chạy file này sẽ XOÁ và tạo lại các bảng bên dưới.
-- Trên Linux tên bảng phân biệt hoa/thường -> luôn viết HOA: BENH_NHAN, BAC_SI...
--
-- Luồng trạng thái của PHIEU_KHAM (dùng chung 3 site):
--   Bệnh nhân đặt   -> 'Chờ phê duyệt'
--   Admin duyệt     -> 'Đã phê duyệt'  (= "Chờ khám" bên phía bác sĩ)  | 'Từ chối'
--   Bác sĩ hoàn tất -> 'Đã khám'
--   Bác sĩ huỷ      -> 'Đã hủy'  (bác sĩ có thể khôi phục lại 'Đã phê duyệt')
-- ==============================================================================

SET NAMES utf8mb4;   -- bắt buộc để tiếng Việt không bị lỗi font khi import
CREATE DATABASE IF NOT EXISTS BenhVien CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE BenhVien;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS THONG_BAO;
DROP TABLE IF EXISTS TAI_KHOAN;
DROP TABLE IF EXISTS HOA_DON;
DROP TABLE IF EXISTS DON_THUOC;
DROP TABLE IF EXISTS LICH_HEN;
DROP TABLE IF EXISTS PHIEU_KHAM;
DROP TABLE IF EXISTS BAC_SI;
DROP TABLE IF EXISTS BENH_NHAN;
SET FOREIGN_KEY_CHECKS = 1;

-- ------------------------------------------------------------------------------
-- 1. BENH_NHAN
-- ------------------------------------------------------------------------------
CREATE TABLE BENH_NHAN (
    ma_bn         INT PRIMARY KEY AUTO_INCREMENT,
    ho_ten        VARCHAR(100) NOT NULL,
    ngay_sinh     DATE NULL,
    gioi_tinh     VARCHAR(10) NULL CHECK (gioi_tinh IN ('Nam', 'Nữ', 'Khác')),
    so_dien_thoai VARCHAR(15),
    email         VARCHAR(100) UNIQUE,
    mat_khau      VARCHAR(255),
    dia_chi       VARCHAR(200),
    so_bhyt       VARCHAR(20),
    cccd          VARCHAR(20) UNIQUE
);

-- ------------------------------------------------------------------------------
-- 2. BAC_SI  (có mật khẩu để đăng nhập cổng bác sĩ; trang_thai do admin quản lý)
-- ------------------------------------------------------------------------------
CREATE TABLE BAC_SI (
    ma_bs         INT PRIMARY KEY AUTO_INCREMENT,
    ho_ten        VARCHAR(100) NOT NULL,
    cccd          VARCHAR(20) UNIQUE,
    gioi_tinh     VARCHAR(10) NULL CHECK (gioi_tinh IN ('Nam', 'Nữ', 'Khác')),
    chuyen_khoa   VARCHAR(100),
    so_dien_thoai VARCHAR(15),
    email         VARCHAR(100) UNIQUE,
    mat_khau      VARCHAR(255),
    phong         INT NULL,                                   -- phòng khám mặc định
    trang_thai    VARCHAR(20) NOT NULL DEFAULT 'Đang làm' CHECK (trang_thai IN ('Đang làm', 'Nghỉ')),
    lich_hen      DATE NULL
);

-- ------------------------------------------------------------------------------
-- 3. PHIEU_KHAM  (= lịch khám + kết quả khám; MỘT nguồn dữ liệu cho cả 3 site)
-- ------------------------------------------------------------------------------
CREATE TABLE PHIEU_KHAM (
    ma_pk         INT PRIMARY KEY AUTO_INCREMENT,
    ma_bn         INT NOT NULL,
    ma_bs         INT NULL,
    ngay_kham     DATETIME NOT NULL,
    ngay_cu       DATETIME NULL,                              -- giờ khám cũ trước khi đổi lịch
    phong         INT NULL,
    trieu_chung   VARCHAR(255),
    chan_doan     VARCHAR(255),
    ghi_chu       VARCHAR(300),                               -- ghi chú khám hoặc lý do huỷ
    ly_do_doi_bs  VARCHAR(255),                               -- admin đổi bác sĩ phụ trách
    trang_thai    VARCHAR(20) NOT NULL DEFAULT 'Chờ phê duyệt'
        CHECK (trang_thai IN ('Chờ phê duyệt', 'Đã phê duyệt', 'Đã khám', 'Từ chối', 'Đã hủy')),
    ngay_tao      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ma_bn) REFERENCES BENH_NHAN(ma_bn) ON DELETE CASCADE,
    FOREIGN KEY (ma_bs) REFERENCES BAC_SI(ma_bs),
    INDEX idx_pk_bs_ngay (ma_bs, ngay_kham),
    INDEX idx_pk_bn (ma_bn)
);

-- ------------------------------------------------------------------------------
-- 4. DON_THUOC, 5. HOA_DON
-- ------------------------------------------------------------------------------
CREATE TABLE DON_THUOC (
    ma_dt         INT PRIMARY KEY AUTO_INCREMENT,
    ma_pk         INT NOT NULL,
    ten_thuoc     VARCHAR(100) NOT NULL,
    so_luong      INT NOT NULL,
    lieu_dung     VARCHAR(150),
    don_gia       DECIMAL(10,2),
    FOREIGN KEY (ma_pk) REFERENCES PHIEU_KHAM(ma_pk) ON DELETE CASCADE
);

CREATE TABLE HOA_DON (
    ma_hd         INT PRIMARY KEY AUTO_INCREMENT,
    ma_pk         INT NOT NULL UNIQUE,
    ngay_lap      DATE NOT NULL,
    tong_tien     DECIMAL(12,2),
    hinh_thuc_tt  VARCHAR(30),
    trang_thai    VARCHAR(20),
    FOREIGN KEY (ma_pk) REFERENCES PHIEU_KHAM(ma_pk) ON DELETE CASCADE
);

-- ------------------------------------------------------------------------------
-- 6. LICH_HEN  (giữ lại theo slide thuyết trình; website KHÔNG dùng bảng này,
--    lịch khám nằm trong PHIEU_KHAM)
-- ------------------------------------------------------------------------------
CREATE TABLE LICH_HEN (
    ma_ca         INT PRIMARY KEY AUTO_INCREMENT,
    ma_bn         INT NOT NULL,
    ma_bs         INT NULL,
    ma_pk         INT NULL,
    loai_kham     VARCHAR(50) NOT NULL,
    ngay_hen      DATE NOT NULL,
    gio           TIME NOT NULL,
    trang_thai    VARCHAR(20) NOT NULL DEFAULT 'Chờ xác nhận'
        CHECK (trang_thai IN ('Chờ xác nhận', 'Đã xác nhận', 'Đang khám', 'Hoàn thành', 'Đã hủy')),
    FOREIGN KEY (ma_bn) REFERENCES BENH_NHAN(ma_bn) ON DELETE CASCADE,
    FOREIGN KEY (ma_bs) REFERENCES BAC_SI(ma_bs),
    FOREIGN KEY (ma_pk) REFERENCES PHIEU_KHAM(ma_pk) ON DELETE SET NULL
);

-- ------------------------------------------------------------------------------
-- 7. TAI_KHOAN (đăng nhập admin)  &  8. THONG_BAO (admin gửi cho bệnh nhân)
-- ------------------------------------------------------------------------------
CREATE TABLE TAI_KHOAN (
    ma_tk         INT PRIMARY KEY AUTO_INCREMENT,
    ten_dang_nhap VARCHAR(50) NOT NULL UNIQUE,
    mat_khau      VARCHAR(255) NOT NULL,
    vai_tro       VARCHAR(20) NOT NULL DEFAULT 'admin',
    ma_otp        VARCHAR(10) NULL                            -- để NULL = không yêu cầu OTP
);

CREATE TABLE THONG_BAO (
    ma_tb         INT PRIMARY KEY AUTO_INCREMENT,
    ma_bn         INT NOT NULL,
    noi_dung      VARCHAR(500) NOT NULL,
    da_doc        TINYINT(1) NOT NULL DEFAULT 0,
    ngay_tao      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ma_bn) REFERENCES BENH_NHAN(ma_bn) ON DELETE CASCADE
);

-- ==============================================================================
-- DỮ LIỆU MẪU
--   Admin     : admin / admin123
--   Bác sĩ    : mã bác sĩ (1..5) hoặc email (a@benhvien.vn ...) / 12345678
--   Bệnh nhân : số điện thoại hoặc email / 123456
-- ==============================================================================
INSERT INTO TAI_KHOAN (ten_dang_nhap, mat_khau, vai_tro) VALUES
('admin', '$2y$10$aQLeC2Ld1AkQPb.GyK6ybebmtiTfb.nlRP8AEHeAdXiQ/HffMjdQu', 'admin');

INSERT INTO BAC_SI (ma_bs, ho_ten, cccd, gioi_tinh, chuyen_khoa, so_dien_thoai, email, mat_khau, phong, trang_thai, lich_hen) VALUES
(1, 'Nguyễn Hoàng A', '079201000001', 'Nam', 'Nội tổng quát', '0281111111', 'a@benhvien.vn', '$2y$10$3Iavp4frYGZqqXKvFkh70OA7vswBZlfTiCRGCrgXxtRfx7Euh9Ra6', 101, 'Đang làm', '2026-10-01'),
(2, 'Trần Thu B',      '079201000002', 'Nữ',  'Tiêu hóa',      '0282222222', 'b@benhvien.vn', '$2y$10$3Iavp4frYGZqqXKvFkh70OA7vswBZlfTiCRGCrgXxtRfx7Euh9Ra6', 102, 'Đang làm', '2026-10-02'),
(3, 'Lê Quang C',      '079201000003', 'Nam', 'Tim mạch',      '0283333333', 'c@benhvien.vn', '$2y$10$3Iavp4frYGZqqXKvFkh70OA7vswBZlfTiCRGCrgXxtRfx7Euh9Ra6', 103, 'Đang làm', '2026-10-03'),
(4, 'Phạm Mai D',      '079201000004', 'Nữ',  'Tai mũi họng',  '0284444444', 'd@benhvien.vn', '$2y$10$3Iavp4frYGZqqXKvFkh70OA7vswBZlfTiCRGCrgXxtRfx7Euh9Ra6', 104, 'Đang làm', '2026-10-04'),
(5, 'Võ Đức E',        '079201000005', 'Nam', 'Da liễu',       '0285555555', 'e@benhvien.vn', '$2y$10$3Iavp4frYGZqqXKvFkh70OA7vswBZlfTiCRGCrgXxtRfx7Euh9Ra6', 105, 'Nghỉ',     '2026-10-05');

INSERT INTO BENH_NHAN (ma_bn, ho_ten, ngay_sinh, gioi_tinh, so_dien_thoai, email, mat_khau, dia_chi, so_bhyt, cccd) VALUES
(1, 'Nguyễn Văn A', '1990-03-01', 'Nam', '0901234567', 'nguyenvana@gmail.com', '$2y$10$lUoaE5FaWzPVzylptijeC.vvJwSVVp/poJ77b8DuQmL7MFgDOXjHy', '12 Lê Lợi, Quận 1, TP.HCM', 'DN4797912345', '079090000001'),
(2, 'Trần Thị B',   '1985-07-02', 'Nữ',  '0912345678', 'tranthib@gmail.com',   '$2y$10$lUoaE5FaWzPVzylptijeC.vvJwSVVp/poJ77b8DuQmL7MFgDOXjHy', '13 Lê Lợi, Quận 1, TP.HCM', 'DN4797923456', '079085000002'),
(3, 'Lê Minh C',    '2001-11-03', 'Nam', '0923456789', 'leminhc@gmail.com',    '$2y$10$lUoaE5FaWzPVzylptijeC.vvJwSVVp/poJ77b8DuQmL7MFgDOXjHy', '14 Lê Lợi, Quận 1, TP.HCM', 'HS4797934567', '079201000003'),
(4, 'Phạm Thị D',   '1972-01-04', 'Nữ',  '0934567890', 'phamthid@gmail.com',   '$2y$10$lUoaE5FaWzPVzylptijeC.vvJwSVVp/poJ77b8DuQmL7MFgDOXjHy', '15 Lê Lợi, Quận 1, TP.HCM', 'HT4797945678', '079172000004'),
(5, 'Hoàng Quốc E', '1998-09-05', 'Nam', '0945678901', 'hoangquoce@gmail.com',  '$2y$10$lUoaE5FaWzPVzylptijeC.vvJwSVVp/poJ77b8DuQmL7MFgDOXjHy', '16 Lê Lợi, Quận 1, TP.HCM', 'DN4797956789', '079098000005');

-- Lịch sử khám (đã hoàn tất)
INSERT INTO PHIEU_KHAM (ma_pk, ma_bn, ma_bs, ngay_kham, phong, trieu_chung, chan_doan, ghi_chu, trang_thai) VALUES
(1, 1, 1, '2026-10-01 08:30:00', 101, 'Sốt nhẹ, ho khan',      'Viêm họng cấp',          'Uống thuốc đủ liều, tái khám nếu sốt lại', 'Đã khám'),
(2, 2, 2, '2026-10-02 09:00:00', 102, 'Đau bụng âm ỉ, ợ chua',  'Viêm dạ dày nhẹ',        'Tránh đồ cay nóng',                        'Đã khám'),
(3, 3, 3, '2026-10-03 10:15:00', 103, 'Hồi hộp, tim đập nhanh', 'Rối loạn thần kinh tim', NULL,                                       'Đã khám'),
(4, 4, 4, '2026-10-04 14:00:00', 104, 'Nghẹt mũi, ngứa tai',    'Viêm mũi dị ứng',        NULL,                                       'Đã khám'),
(5, 5, 5, '2026-10-05 15:30:00', 105, 'Nổi mẩn ngứa',           'Viêm da tiếp xúc',       NULL,                                       'Đã khám');

-- Lịch khám hôm nay / sắp tới (ngày tính theo thời điểm import để luôn có dữ liệu demo)
INSERT INTO PHIEU_KHAM (ma_bn, ma_bs, ngay_kham, phong, trieu_chung, chan_doan, ghi_chu, trang_thai) VALUES
(1, 1, TIMESTAMP(CURDATE(), '08:00:00'),                           101, 'Ho kéo dài, mệt mỏi',     'Viêm phế quản nhẹ', 'Nghỉ ngơi, uống nhiều nước', 'Đã khám'),
(2, 2, TIMESTAMP(CURDATE(), '09:30:00'),                           102, 'Đau thượng vị sau ăn',    NULL, NULL,                'Đã phê duyệt'),
(3, 3, TIMESTAMP(CURDATE(), '14:00:00'),                           103, 'Đau tức ngực nhẹ',        NULL, NULL,                'Chờ phê duyệt'),
(4, 4, TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 1 DAY), '08:00:00'), 104, 'Ù tai, đau họng',         NULL, NULL,                'Đã phê duyệt'),
(5, 1, TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 2 DAY), '09:30:00'), 101, 'Khám sức khỏe tổng quát', NULL, NULL,                'Chờ phê duyệt'),
(1, 3, TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 3 DAY), '15:30:00'), 103, 'Kiểm tra huyết áp',       NULL, 'Bệnh nhân báo bận', 'Đã hủy'),
(2, 5, TIMESTAMP(DATE_ADD(CURDATE(), INTERVAL 1 DAY), '14:00:00'), 105, 'Nổi mề đay',              NULL, NULL,                'Đã phê duyệt');

INSERT INTO DON_THUOC (ma_dt, ma_pk, ten_thuoc, so_luong, lieu_dung, don_gia) VALUES
(1, 1, 'Paracetamol 500mg', 20, 'Uống 1 viên khi sốt, cách nhau 6 giờ', 1500.00),
(2, 1, 'Amoxicillin 500mg', 14, 'Uống 1 viên x 2 lần/ngày sau ăn',      3000.00),
(3, 2, 'Omeprazole 20mg',   14, 'Uống 1 viên trước ăn sáng',            4000.00),
(4, 3, 'Cetirizine 10mg',   10, 'Uống 1 viên buổi tối',                 2500.00),
(5, 4, 'Amlodipine 5mg',    30, 'Uống 1 viên mỗi sáng',                 3500.00),
(6, 5, 'Vitamin C 500mg',   30, 'Uống 1 viên mỗi ngày',                 1000.00);

INSERT INTO LICH_HEN (ma_ca, ma_bn, ma_bs, ma_pk, loai_kham, ngay_hen, gio, trang_thai) VALUES
(1, 1, 1, 1, 'Khám Nội',      CURDATE(), '08:00:00', 'Đang khám'),
(2, 2, 2, 2, 'Khám Tiêu hóa', CURDATE(), '09:30:00', 'Đã xác nhận'),
(3, 3, 3, 3, 'Khám Tim mạch', CURDATE(), '14:00:00', 'Chờ xác nhận');
