-- ==============================================================================
-- HỆ THỐNG WEBSITE ĐẶT LỊCH KHÁM BỆNH ONLINE - NHÓM 1
-- BÀI THUYẾT TRÌNH DATABASE: TRẦN HOÀNG ĐĂNG KHOA
-- TRÍCH XUẤT TỪ FILE: dataseba của khoa.pptx
-- ==============================================================================

CREATE DATABASE IF NOT EXISTS BenhVien CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE BenhVien;

-- ==============================================================================
-- 1. TẠO CÁC BẢNG (DDL - CREATE TABLES) TRÍCH XUẤT TỪ HÌNH ẢNH TRONG SLIDE
-- ==============================================================================

-- Bảng 1: BENH_NHAN (Slide 4 - image9.png)
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS HOA_DON;
DROP TABLE IF EXISTS DON_THUOC;
DROP TABLE IF EXISTS PHIEU_KHAM;
DROP TABLE IF EXISTS LICH_HEN;
DROP TABLE IF EXISTS BAC_SI;
DROP TABLE IF EXISTS BENH_NHAN;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE BENH_NHAN (
    ma_bn         INT PRIMARY KEY AUTO_INCREMENT,
    ho_ten        VARCHAR(100) NOT NULL,
    ngay_sinh     DATE,
    gioi_tinh     VARCHAR(10) CHECK (gioi_tinh IN ('Nam', 'Nữ')),
    so_dien_thoai VARCHAR(15),
    email         VARCHAR(100) UNIQUE,
    mat_khau      VARCHAR(255),
    dia_chi       VARCHAR(200),
    so_bhyt       VARCHAR(20),
    cccd          VARCHAR(20)
);

-- Bảng 2: BAC_SI (Slide 4 - image9.png)
CREATE TABLE BAC_SI (
    ma_bs         INT PRIMARY KEY AUTO_INCREMENT,
    ho_ten        VARCHAR(100) NOT NULL,
    chuyen_khoa   VARCHAR(100),
    so_dien_thoai VARCHAR(15),
    email         VARCHAR(100),
    lich_hen      DATE
);

-- Bảng 3: PHIEU_KHAM (Slide 4 - image9.png)
CREATE TABLE PHIEU_KHAM (
    ma_pk         INT PRIMARY KEY AUTO_INCREMENT,
    ma_bn         INT NOT NULL,
    ma_bs         INT NULL,
    ngay_kham     DATETIME NOT NULL,
    trieu_chung   VARCHAR(255),
    chan_doan     VARCHAR(255),
    FOREIGN KEY (ma_bn) REFERENCES BENH_NHAN(ma_bn),
    FOREIGN KEY (ma_bs) REFERENCES BAC_SI(ma_bs)
);

-- Bảng 4: DON_THUOC (Slide 4 - image9.png)
CREATE TABLE DON_THUOC (
    ma_dt         INT PRIMARY KEY AUTO_INCREMENT,
    ma_pk         INT NOT NULL,
    ten_thuoc     VARCHAR(100) NOT NULL,
    so_luong      INT NOT NULL,
    lieu_dung     VARCHAR(150),
    don_gia       DECIMAL(10,2),
    FOREIGN KEY (ma_pk) REFERENCES PHIEU_KHAM(ma_pk)
);

-- Bảng 5: HOA_DON (Slide 4 - image10.png)
CREATE TABLE HOA_DON (
    ma_hd         INT PRIMARY KEY AUTO_INCREMENT,
    ma_pk         INT NOT NULL UNIQUE,
    ngay_lap      DATE NOT NULL,
    tong_tien     DECIMAL(12,2),
    hinh_thuc_tt  VARCHAR(30),
    trang_thai    VARCHAR(20),
    FOREIGN KEY (ma_pk) REFERENCES PHIEU_KHAM(ma_pk)
);

-- Bảng 6: LICH_HEN (Slide 4 - image10.png)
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
    FOREIGN KEY (ma_bn) REFERENCES BENH_NHAN(ma_bn),
    FOREIGN KEY (ma_bs) REFERENCES BAC_SI(ma_bs),
    FOREIGN KEY (ma_pk) REFERENCES PHIEU_KHAM(ma_pk)
);

-- ==============================================================================
-- 2. DỮ LIỆU MẪU (DML - INSERT DATA) TRÍCH XUẤT TỪ BẢNG DỮ LIỆU PHPMYADMIN
-- ==============================================================================

-- Dữ liệu mẫu Bảng BAC_SI (Slide 6 - image13.png)
INSERT INTO BAC_SI (ma_bs, ho_ten, chuyen_khoa, so_dien_thoai, email, lich_hen) VALUES
(1, 'BS. Nguyễn Hoàng A', 'Nội tổng quát', '0281111111', 'a@benhvien.vn', '2026-10-01'),
(2, 'BS. Trần Thu B', 'Tiêu hóa', '0282222222', 'b@benhvien.vn', '2026-10-02'),
(3, 'BS. Lê Quang C', 'Tim mạch', '0283333333', 'c@benhvien.vn', '2026-10-03'),
(4, 'BS. Phạm Mai D', 'Tai mũi họng', '0284444444', 'd@benhvien.vn', '2026-10-04'),
(5, 'BS. Võ Đức E', 'Da liễu', '0285555555', 'e@benhvien.vn', '2026-10-05');

-- Dữ liệu mẫu Bảng BENH_NHAN (Slide 6 - image14.png)
INSERT INTO BENH_NHAN (ma_bn, ho_ten, ngay_sinh, gioi_tinh, so_dien_thoai, dia_chi, so_bhyt) VALUES
(1, 'Nguyễn Văn A', '1990-03-01', 'Nam', '0901234567', '12 Lê Lợi, Quận 1, TP.HCM', 'DN4797912345'),
(2, 'Trần Thị B', '1985-07-02', 'Nữ', '0912345678', '13 Lê Lợi, Quận 1, TP.HCM', 'DN4797923456'),
(3, 'Lê Minh C', '2001-11-03', 'Nam', '0923456789', '14 Lê Lợi, Quận 1, TP.HCM', 'HS4797934567'),
(4, 'Phạm Thị D', '1972-01-04', 'Nữ', '0934567890', '15 Lê Lợi, Quận 1, TP.HCM', 'HT4797945678'),
(5, 'Hoàng Quốc E', '1998-09-05', 'Nam', '0945678901', '16 Lê Lợi, Quận 1, TP.HCM', 'DN4797956789');

-- Dữ liệu mẫu Bảng PHIEU_KHAM
INSERT INTO PHIEU_KHAM (ma_pk, ma_bn, ma_bs, ngay_kham, trieu_chung, chan_doan) VALUES
(1, 1, 1, '2026-10-01 08:30:00', 'Sốt nhẹ, ho khan', 'Viêm họng cấp'),
(2, 2, 2, '2026-10-02 09:00:00', 'Đau bụng âm ỉ, ợ chua', 'Viêm dạ dày nhẹ'),
(3, 3, 3, '2026-10-03 10:15:00', 'Hồi hộp, tim đập nhanh', 'Rối loạn thần kinh tim'),
(4, 4, 4, '2026-10-04 14:00:00', 'Nghẹt mũi, ngứa tai', 'Viêm mũi dị ứng'),
(5, 5, 5, '2026-10-05 15:30:00', 'Nổi mẩn ngứa', 'Viêm da tiếp xúc');

-- Dữ liệu mẫu Bảng DON_THUOC (Slide 6 - image15.png)
INSERT INTO DON_THUOC (ma_dt, ma_pk, ten_thuoc, so_luong, lieu_dung, don_gia) VALUES
(1, 1, 'Paracetamol 500mg', 20, 'Uống 1 viên khi sốt, cách nhau 6 giờ', 1500.00),
(2, 1, 'Amoxicillin 500mg', 14, 'Uống 1 viên x 2 lần/ngày sau ăn', 3000.00),
(3, 2, 'Omeprazole 20mg', 14, 'Uống 1 viên trước ăn sáng', 4000.00),
(4, 3, 'Cetirizine 10mg', 10, 'Uống 1 viên buổi tối', 2500.00),
(5, 4, 'Amlodipine 5mg', 30, 'Uống 1 viên mỗi sáng', 3500.00),
(6, 5, 'Vitamin C 500mg', 30, 'Uống 1 viên mỗi ngày', 1000.00);

-- Dữ liệu mẫu Bảng LICH_HEN
INSERT INTO LICH_HEN (ma_ca, ma_bn, ma_bs, ma_pk, loai_kham, ngay_hen, gio, trang_thai) VALUES
(1, 1, 1, 1, 'Khám Nội', CURDATE(), '08:00:00', 'Đang khám'),
(2, 2, 2, 2, 'Khám Tiêu hóa', CURDATE(), '09:30:00', 'Đã xác nhận'),
(3, 3, 3, 3, 'Khám Tim mạch', CURDATE(), '14:00:00', 'Chờ xác nhận');

-- ==============================================================================
-- 3. CÁC CÂU LỆNH TRUY VẤN KHAI THÁC DỮ LIỆU CHO PHP (TRÍCH XUẤT TỪ SLIDE 5 - 20)
-- ==============================================================================

-- [Slide 5]: Kiểm tra Database
USE BenhVien;
SHOW TABLES;

-- [Slide 6]: Kiểm tra các bảng
SELECT * FROM bac_si;
SELECT * FROM benh_nhan;
SELECT * FROM don_thuoc;
SELECT * FROM phieu_kham;
SELECT * FROM hoa_don;
SELECT * FROM lich_hen;

-- [Slide 8]: Khai thác (Admin) - Thống kê tổng số bệnh nhân
SELECT (SELECT COUNT(*) FROM BENH_NHAN) AS tong_benh_nhan;

-- [Slide 9]: Khai thác (Admin) - Thống kê số lịch hẹn hôm nay
SELECT COUNT(*) AS lich_hen_hom_nay FROM LICH_HEN WHERE ngay_hen = CURDATE();

-- [Slide 10]: Khai thác (Admin) - Thống kê số bác sĩ trực hôm nay
SELECT COUNT(DISTINCT ma_bs) AS bac_si_truc FROM LICH_HEN WHERE ngay_hen = CURDATE();

-- [Slide 11]: Khai thác (Admin) - Thống kê tổng người dùng hệ thống (Bệnh nhân + Bác sĩ)
SELECT (SELECT COUNT(*) FROM BENH_NHAN) + (SELECT COUNT(*) FROM BAC_SI) AS tong_nguoi;

-- [Slide 12 & 13]: Khai thác (Admin) - Danh sách chi tiết lịch hẹn hôm nay (Phục vụ Dashboard Admin)
SELECT 
    lh.ma_ca, 
    bn.ho_ten AS benh_nhan, 
    lh.loai_kham, 
    bs.ho_ten AS bac_si, 
    TIME_FORMAT(lh.gio, '%H:%i') AS gio, 
    lh.trang_thai 
FROM LICH_HEN lh
JOIN BENH_NHAN bn ON bn.ma_bn = lh.ma_bn 
JOIN BAC_SI bs ON bs.ma_bs = lh.ma_bs 
WHERE lh.ngay_hen = CURDATE() 
ORDER BY lh.gio;

-- [Slide 15]: Khai thác (Bệnh nhân) - Đăng ký tài khoản bệnh nhân mới
-- INSERT INTO BENH_NHAN (ho_ten, gioi_tinh, so_dien_thoai, email, ngay_sinh) VALUES (?, ?, ?, ?, ?);

-- [Slide 16]: Khai thác (Bệnh nhân) - Thêm lịch hẹn khám mới và Tạo phiếu khám
-- INSERT INTO LICH_HEN (ma_bn, ma_bs, loai_kham, ngay_hen, gio, trang_thai) VALUES (?, ?, ?, ?, ?, 'Chờ xác nhận');
-- INSERT INTO PHIEU_KHAM (ma_bn, ma_bs, ngay_kham, trieu_chung) VALUES (?, ?, ?, ?);

-- [Slide 18]: Khai thác (Bác sĩ) - Tìm kiếm và tra cứu danh sách hồ sơ bệnh nhân
-- SELECT DISTINCT bn.ma_bn, bn.ho_ten, bn.ngay_sinh, bn.gioi_tinh, bn.so_dien_thoai, bn.cccd 
-- FROM BENH_NHAN bn 
-- LEFT JOIN PHIEU_KHAM pk ON pk.ma_bn = bn.ma_bn 
-- WHERE bn.ma_bn LIKE ? OR bn.ho_ten LIKE ? OR bn.cccd LIKE ? OR bn.so_dien_thoai LIKE ? OR pk.trieu_chung LIKE ? 
-- ORDER BY bn.ma_bn;

-- [Slide 20]: Khai thác (Bác sĩ) - Quản lý lịch khám bệnh của Bác sĩ
-- SELECT lh.ma_ca, bn.ho_ten AS benh_nhan, lh.loai_kham, bs.ho_ten AS bac_si, TIME_FORMAT(lh.gio, '%H:%i') AS gio, lh.trang_thai, pk.trieu_chung 
-- FROM LICH_HEN lh 
-- JOIN BENH_NHAN bn ON bn.ma_bn = lh.ma_bn 
-- LEFT JOIN BAC_SI bs ON bs.ma_bs = lh.ma_bs 
-- LEFT JOIN PHIEU_KHAM pk ON pk.ma_pk = lh.ma_pk 
-- WHERE lh.ma_ca LIKE ? OR bn.ho_ten LIKE ? OR pk.trieu_chung LIKE ? 
-- ORDER BY lh.ngay_hen DESC, lh.gio;
