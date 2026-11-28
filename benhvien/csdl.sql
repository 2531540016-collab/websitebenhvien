-- ========================================================
-- CƠ SỞ DỮ LIỆU: ql_datlichkham
-- ĐỀ TÀI: WEBSITE ĐẶT LỊCH KHÁM BỆNH ONLINE - PHÂN HỆ BỆNH NHÂN
-- ========================================================
CREATE DATABASE IF NOT EXISTS ql_datlichkham CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ql_datlichkham;

-- 1. BẢNG BỆNH NHÂN (CRUD: C, R, U)
CREATE TABLE IF NOT EXISTS benhnhan (
    ma_bn INT AUTO_INCREMENT PRIMARY KEY,
    ho_ten VARCHAR(100) NOT NULL,
    so_dien_thoai VARCHAR(15) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    mat_khau VARCHAR(255) NOT NULL,
    ngay_sinh DATE NULL,
    gioi_tinh VARCHAR(10) NULL,
    dia_chi VARCHAR(255) NULL,
    ngay_tao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. BẢNG LỊCH KHÁM & LỊCH SỬ KHÁM BỆNH (CRUD: C, R)
CREATE TABLE IF NOT EXISTS lichkham (
    ma_lich INT AUTO_INCREMENT PRIMARY KEY,
    ma_bn INT NOT NULL,
    chuyen_khoa VARCHAR(100) NOT NULL,
    bac_si VARCHAR(100) NOT NULL,
    ngay_kham DATE NOT NULL,
    gio_kham TIME NOT NULL,
    trieu_chung TEXT NULL,
    chuan_doan TEXT NULL,
    trang_thai VARCHAR(50) DEFAULT 'Chờ khám', -- 'Chờ khám', 'Đã khám', 'Đã hủy'
    ngay_dat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ma_bn) REFERENCES benhnhan(ma_bn) ON DELETE CASCADE
);

-- 3. BẢNG ĐƠN THUỐC (CRUD: R)
CREATE TABLE IF NOT EXISTS donthuoc (
    ma_don INT AUTO_INCREMENT PRIMARY KEY,
    ma_lich INT NOT NULL,
    ten_thuoc VARCHAR(150) NOT NULL,
    so_luong VARCHAR(50) NOT NULL,
    cach_dung VARCHAR(255) NOT NULL,
    ghi_chu TEXT NULL,
    FOREIGN KEY (ma_lich) REFERENCES lichkham(ma_lich) ON DELETE CASCADE
);

-- ========================================================
-- DỮ LIỆU MẪU ĐỂ TEST NGAY (Mật khẩu: 123456)
-- ========================================================

-- Tài khoản bệnh nhân mẫu
INSERT INTO benhnhan (ma_bn, ho_ten, so_dien_thoai, email, mat_khau, ngay_sinh, gioi_tinh, dia_chi)
VALUES 
(1, 'Nguyễn Văn An', '0987654321', 'benhnhan@gmail.com', '$2y$10$q9rLQ/aBuUbvGOaoEfOyQ.AEnRONqqNc2iux90Z3L8J1E57JjGBAO', '1998-05-15', 'Nam', '123 Nguyễn Trãi, Quận 1, TP.HCM')
ON DUPLICATE KEY UPDATE ho_ten = VALUES(ho_ten);

-- Lịch sử khám mẫu
INSERT INTO lichkham (ma_lich, ma_bn, chuyen_khoa, bac_si, ngay_kham, gio_kham, trieu_chung, chuan_doan, trang_thai)
VALUES 
(1, 1, 'Khoa Nội Tổng Quát', 'BS. CKII Trần Quốc Huy', '2026-10-15', '08:30:00', 'Đau bụng âm ỉ, ợ chua, mệt mỏi', 'Viêm dạ dày cấp tính', 'Đã khám'),
(2, 1, 'Khoa Tai Mũi Họng', 'BS. ThS Lê Thị Mai', '2026-10-25', '14:00:00', 'Đau họng, sốt nhẹ, khan tiếng', 'Viêm họng hạt cấp', 'Đã khám'),
(3, 1, 'Khoa Mắt', 'BS. CKI Vũ Hoàng Long', '2026-11-05', '09:00:00', 'Mỏi mắt, nhìn mờ khi làm việc', NULL, 'Chờ khám')
ON DUPLICATE KEY UPDATE chuyen_khoa = VALUES(chuyen_khoa);

-- Đơn thuốc mẫu đi kèm lần khám
INSERT INTO donthuoc (ma_don, ma_lich, ten_thuoc, so_luong, cach_dung, ghi_chu)
VALUES 
(1, 1, 'Nexium 40mg (Esomeprazole)', '20 viên', 'Uống 1 viên trước bữa ăn sáng 30 phút', 'Tránh thức ăn cay nóng'),
(2, 1, 'Phosphalugel (Thuốc dạ dày chữ P)', '1 hộp (26 gói)', 'Uống 1 gói khi đau hoặc sau ăn 2 giờ', 'Uống trực tiếp'),
(3, 2, 'Augmentin 1g (Amoxicillin/Clavulanate)', '14 viên', 'Sáng 1 viên, tối 1 viên sau ăn', 'Uống đủ 7 ngày'),
(4, 2, 'Strepsils ngậm ho', '2 vỉ', 'Ngậm 1 viên khi rát cổ (tối đa 6 viên/ngày)', 'Không nhai nuốt chửng')
ON DUPLICATE KEY UPDATE ten_thuoc = VALUES(ten_thuoc);
