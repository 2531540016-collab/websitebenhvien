# BÁO CÁO GIỮA KỲ LẦN 2: HỆ THỐNG ĐẶT LỊCH KHÁM BỆNH ONLINE
**HỌC PHẦN: LẬP TRÌNH WEB | NHÓM 1**  
*(Tài liệu chuẩn hóa sườn 7 bước logic B1 → B7 ngắn gọn, súc tích phục vụ chia Slide Canva / PPT)*

---

# PHẦN I: TRÌNH BÀY DATABASE TRONG MYSQL

### 1.1. Biểu đồ quan hệ thực thể (ERD Diagram)
Hệ thống sử dụng cơ sở dữ liệu quan hệ MySQL chuẩn hóa (Database: `BenhVien` / `ql_datlichkham`), kết nối đầy đủ **9 bảng thực thể (Entities)**:
1. `ADMIN` (Quản trị viên)
2. `BENH_NHAN` (Hồ sơ người bệnh)
3. `BAC_SI` (Đội ngũ bác sĩ)
4. `LICH_HEN` (Lịch đặt khám)
5. `PHIEU_KHAM` (Phiếu khám bệnh)
6. `DON_THUOC` (Đơn thuốc điện tử)
7. `HOA_DON` (Hóa đơn viện phí)
8. `THONG_BAO` (Thông báo người bệnh)
9. `LIEN_HE` (Ý kiến đóng góp & Thắc mắc)

```mermaid
erDiagram
    ADMIN ||--o{ LICH_HEN : "phe duyet"
    ADMIN ||--o{ BAC_SI : "quan ly"
    BENH_NHAN ||--o{ LICH_HEN : "dat"
    BENH_NHAN ||--o{ PHIEU_KHAM : "kham"
    BENH_NHAN ||--o{ THONG_BAO : "nhan"
    BENH_NHAN ||--o{ LIEN_HE : "gui gop y"
    BAC_SI ||--o{ LICH_HEN : "phu trach"
    BAC_SI ||--o{ PHIEU_KHAM : "kham"
    PHIEU_KHAM ||--o{ DON_THUOC : "ke"
    PHIEU_KHAM ||--|| HOA_DON : "thanh toan"

    ADMIN {
        int ma_admin PK "Mã quản trị viên"
        varchar tai_khoan "Tên tài khoản admin (Unique)"
        varchar mat_khau "Mật khẩu mã hóa"
        varchar ho_ten "Họ tên admin"
    }

    BENH_NHAN {
        int ma_bn PK "Mã bệnh nhân (AI)"
        varchar ho_ten "Họ và tên"
        varchar so_dien_thoai "SĐT đăng nhập (Unique)"
        varchar email "Email (Unique)"
        varchar mat_khau "Mật khẩu mã hóa"
        date ngay_sinh "Ngày sinh"
        varchar gioi_tinh "Giới tính"
        varchar dia_chi "Địa chỉ cư trú"
    }

    BAC_SI {
        int ma_bs PK "Mã bác sĩ (AI)"
        varchar ho_ten "Họ tên bác sĩ"
        varchar cccd "Số CCCD"
        varchar chuyen_khoa "Chuyên khoa công tác"
        varchar so_dien_thoai "Số điện thoại"
        varchar email "Email liên hệ"
        varchar mat_khau "Mật khẩu bác sĩ"
        varchar trang_thai "Dang lam / Nghi"
    }

    LICH_HEN {
        int ma_ca PK "Mã ca hẹn khám"
        int ma_bn FK "Bệnh nhân đặt"
        int ma_bs FK "Bác sĩ phụ trách"
        varchar loai_kham "Chuyên khoa khám"
        date ngay_hen "Ngày hẹn khám"
        time gio "Giờ hẹn"
        int phong "Phòng khám"
        varchar trieu_chung "Triệu chứng ban đầu"
        varchar trang_thai "Cho xac nhan / Da xac nhan"
        varchar ghi_chu "Ghi chú điều phối"
    }

    PHIEU_KHAM {
        int ma_pk PK "Mã phiếu khám"
        int ma_bn FK "Bệnh nhân khám"
        int ma_bs FK "Bác sĩ khám"
        datetime ngay_kham "Thời điểm khám"
        varchar trieu_chung "Triệu chứng thực tế"
        varchar chan_doan "Kết luận chẩn đoán"
        varchar trang_thai "cho_kham / da_kham"
    }

    DON_THUOC {
        int ma_dt PK "Mã dòng thuốc"
        int ma_pk FK "Thuộc phiếu khám nào"
        varchar ten_thuoc "Tên thuốc biệt dược"
        int so_luong "Số lượng viên/gói"
        varchar lieu_dung "Hướng dẫn liều dùng"
    }

    HOA_DON {
        int ma_hd PK "Mã hóa đơn"
        int ma_pk FK "Liên kết phiếu khám (1-1)"
        date ngay_lap "Ngày xuất hóa đơn"
        decimal tong_tien "Tổng tiền viện phí"
        varchar trang_thai "Da thanh toan"
    }

    THONG_BAO {
        int ma_tb PK "Mã thông báo"
        int ma_bn FK "Bệnh nhân nhận"
        varchar tieu_de "Tiêu đề thông báo"
        text noi_dung "Nội dung thông báo"
        int da_xem "0: Chưa xem, 1: Đã xem"
    }

    LIEN_HE {
        int ma_lh PK "Mã câu hỏi"
        varchar ho_ten "Họ tên người gửi"
        varchar so_dien_thoai "Số điện thoại liên hệ"
        varchar email "Email nhận phản hồi"
        text noi_dung "Nội dung thắc mắc"
    }
```

---

### 1.2. Cấu trúc chi tiết các bảng trong MySQL (Kiểu dữ liệu, Ràng buộc, Đặc tính)

#### 1. Bảng `BENH_NHAN` / `benhnhan` (Quản lý hồ sơ & tài khoản người bệnh)
| Tên Cột (Field) | Kiểu Dữ Liệu | Khóa & Ràng Buộc | Đặc Tính (Attributes) | Ý Nghĩa / Mục Đích Sử Dụng |
|:---|:---|:---:|:---|:---|
| `ma_bn` | `INT` | **PRIMARY KEY** | `AUTO_INCREMENT`, UNSIGNED | Mã định danh duy nhất của bệnh nhân |
| `ho_ten` | `VARCHAR(100)` | NOT NULL | UTF-8 General | Họ và tên đầy đủ của bệnh nhân |
| `cccd` | `VARCHAR(20)` | UNIQUE, NULL | Chuỗi 12 số | Số Căn cước công dân tra cứu hồ sơ |
| `so_dien_thoai` | `VARCHAR(15)` | **UNIQUE, NOT NULL** | Index | SĐT dùng đăng nhập và liên hệ khẩn |
| `email` | `VARCHAR(100)` | **UNIQUE, NOT NULL** | Format Email | Email nhận thông báo, kiểm tra trùng lặp |
| `mat_khau` | `VARCHAR(255)` | NOT NULL | Hash BCRYPT / MD5 | Mật khẩu bảo mật đăng nhập |
| `ngay_sinh` | `DATE` | NULL | YYYY-MM-DD | Ngày tháng năm sinh tính tuổi |
| `gioi_tinh` | `VARCHAR(10)` | CHECK in ('Nam','Nữ') | UTF-8 | Giới tính bệnh nhân |
| `dia_chi` | `VARCHAR(200)` | NULL | UTF-8 Text | Địa chỉ thường trú |

#### 2. Bảng `BAC_SI` (Quản lý đội ngũ bác sĩ & lịch trực)
| Tên Cột (Field) | Kiểu Dữ Liệu | Khóa & Ràng Buộc | Đặc Tính | Ý Nghĩa / Mục Đích Sử Dụng |
|:---|:---|:---:|:---|:---|
| `ma_bs` | `INT` | **PRIMARY KEY** | `AUTO_INCREMENT` | Mã định danh bác sĩ |
| `ho_ten` | `VARCHAR(100)` | NOT NULL | UTF-8 | Họ tên học hàm, học vị bác sĩ |
| `cccd` | `VARCHAR(20)` | UNIQUE, NULL | Chuỗi số | Định danh bác sĩ |
| `chuyen_khoa` | `VARCHAR(100)` | NOT NULL | Index | Khoa công tác (Tim mạch, Nhi, Nội...) |
| `so_dien_thoai` | `VARCHAR(15)` | NULL | Chuỗi 10 số | SĐT liên hệ công tác |
| `email` | `VARCHAR(100)` | UNIQUE, NOT NULL | Format Email | Tài khoản đăng nhập cổng Bác sĩ |
| `mat_khau` | `VARCHAR(255)` | NOT NULL | Hash BCRYPT | Mật khẩu xác thực phân hệ Bác sĩ |
| `trang_thai` | `VARCHAR(20)` | DEFAULT 'Dang lam' | CHECK ('Dang lam','Nghi') | Trạng thái công tác (cho phép/chặn duyệt lịch) |

#### 3. Bảng `LICH_HEN` / `lichkham` (Quản lý lịch đặt khám & phân công)
| Tên Cột (Field) | Kiểu Dữ Liệu | Khóa & Ràng Buộc | Đặc Tính | Ý Nghĩa / Mục Đích Sử Dụng |
|:---|:---|:---:|:---|:---|
| `ma_ca` | `INT` | **PRIMARY KEY** | `AUTO_INCREMENT` | Mã ca đặt lịch hẹn |
| `ma_bn` | `INT` | **FOREIGN KEY** | REFERENCES `BENH_NHAN(ma_bn)` | Bệnh nhân đăng ký lịch |
| `ma_bs` | `INT` | **FOREIGN KEY** | REFERENCES `BAC_SI(ma_bs)` | Bác sĩ phụ trách ca khám |
| `loai_kham` | `VARCHAR(100)` | NOT NULL | UTF-8 | Chuyên khoa hoặc dịch vụ đăng ký |
| `ngay_hen` | `DATE` | NOT NULL | CHECK >= CURDATE() | Ngày hẹn đến khám bệnh |
| `gio` | `TIME` | NOT NULL | HH:MM:SS | Khung giờ hẹn khám |
| `phong` | `INT` | DEFAULT 101 | Số phòng khám | Vị trí phòng bác sĩ tiếp nhận |
| `trieu_chung` | `TEXT` | NULL | UTF-8 Text | Triệu chứng mô tả ban đầu |
| `trang_thai` | `VARCHAR(30)` | DEFAULT 'Cho xac nhan' | Index | 'Cho xac nhan','Da xac nhan','Da tu choi','Da huy' |
| `ghi_chu` | `VARCHAR(255)` | NULL | UTF-8 | Lý do từ chối/hủy/đổi bác sĩ |
| `ma_bs_cu` | `INT` | NULL | FK lịch sử | Lưu mã bác sĩ cũ khi có đổi bác sĩ |

#### 4. Bảng `PHIEU_KHAM` (Phiếu khám bệnh & Kết luận chẩn đoán)
| Tên Cột (Field) | Kiểu Dữ Liệu | Khóa & Ràng Buộc | Đặc Tính | Ý Nghĩa / Mục Đích Sử Dụng |
|:---|:---|:---:|:---|:---|
| `ma_pk` | `INT` | **PRIMARY KEY** | `AUTO_INCREMENT` | Mã phiếu khám thực tế |
| `ma_bn` | `INT` | **FOREIGN KEY** | REFERENCES `BENH_NHAN(ma_bn)` | Bệnh nhân được khám |
| `ma_bs` | `INT` | **FOREIGN KEY** | REFERENCES `BAC_SI(ma_bs)` | Bác sĩ thực hiện khám |
| `ngay_kham` | `DATETIME` | NOT NULL | YYYY-MM-DD HH:MM | Thời điểm thực hiện khám bệnh |
| `trieu_chung` | `TEXT` | NULL | UTF-8 | Triệu chứng lâm sàng ghi nhận |
| `chan_doan` | `TEXT` | NULL | UTF-8 | Kết luận bệnh lý của bác sĩ |
| `ghi_chu` | `VARCHAR(255)` | NULL | Dặn dò | Hướng dẫn điều trị, hẹn tái khám |
| `trang_thai` | `VARCHAR(30)` | DEFAULT 'cho_kham' | 'cho_kham','da_kham','da_huy' | Tiến trình hoàn thành ca khám |

#### 5. Bảng `DON_THUOC` / `donthuoc` (Đơn thuốc điện tử trực tuyến)
| Tên Cột (Field) | Kiểu Dữ Liệu | Khóa & Ràng Buộc | Đặc Tính | Ý Nghĩa / Mục Đích Sử Dụng |
|:---|:---|:---:|:---|:---|
| `ma_dt` | `INT` | **PRIMARY KEY** | `AUTO_INCREMENT` | Mã dòng thuốc |
| `ma_pk` | `INT` | **FOREIGN KEY** | REFERENCES `PHIEU_KHAM(ma_pk)` ON DELETE CASCADE | Thuộc phiếu khám nào |
| `ten_thuoc` | `VARCHAR(100)` | NOT NULL | Index | Tên hoạt chất / biệt dược |
| `so_luong` | `INT` | NOT NULL | CHECK > 0 | Số lượng viên/gói/hộp |
| `lieu_dung` | `VARCHAR(150)` | NOT NULL | UTF-8 | Hướng dẫn uống (sáng/trưa/tối) |
| `don_gia` | `DECIMAL(12,2)` | DEFAULT 0 | Tiền tệ VNĐ | Đơn giá thuốc |

#### 6. Bảng `HOA_DON` (Hóa đơn viện phí)
| Tên Cột (Field) | Kiểu Dữ Liệu | Khóa & Ràng Buộc | Đặc Tính | Ý Nghĩa / Mục Đích Sử Dụng |
|:---|:---|:---:|:---|:---|
| `ma_hd` | `INT` | **PRIMARY KEY** | `AUTO_INCREMENT` | Mã hóa đơn thanh toán |
| `ma_pk` | `INT` | **FOREIGN KEY, UNIQUE** | REFERENCES `PHIEU_KHAM(ma_pk)` | Quan hệ 1-1 với phiếu khám |
| `ngay_lap` | `DATE` | NOT NULL | YYYY-MM-DD | Ngày xuất hóa đơn |
| `tong_tien` | `DECIMAL(12,2)` | NOT NULL | CHECK >= 0 | Tổng tiền viện phí + tiền thuốc |
| `hinh_thuc_tt` | `VARCHAR(50)` | DEFAULT 'Tien mat' | Tiền mặt / Chuyển khoản | Hình thức bệnh nhân chi trả |
| `trang_thai` | `VARCHAR(30)` | DEFAULT 'Da thanh toan' | Trạng thái thu phí | Xác nhận hoàn tất viện phí |

#### 7. Bảng `THONG_BAO` (Thông báo gửi cho bệnh nhân)
| Tên Cột (Field) | Kiểu Dữ Liệu | Khóa & Ràng Buộc | Đặc Tính | Ý Nghĩa / Mục Đích Sử Dụng |
|:---|:---|:---:|:---|:---|
| `ma_tb` | `INT` | **PRIMARY KEY** | `AUTO_INCREMENT` | Mã thông báo |
| `ma_bn` | `INT` | **FOREIGN KEY** | REFERENCES `BENH_NHAN(ma_bn)` | Bệnh nhân nhận thông báo |
| `tieu_de` | `VARCHAR(200)` | NOT NULL | UTF-8 | Tiêu đề thông báo ngắn |
| `noi_dung` | `TEXT` | NOT NULL | UTF-8 | Nội dung chi tiết (duyệt lịch, đổi BS) |
| `ngay_tao` | `DATETIME` | DEFAULT CURRENT_TIMESTAMP | Thời gian tạo | Thời điểm hệ thống gửi tin |
| `da_xem` | `INT` | DEFAULT 0 | 0: Chưa xem, 1: Đã xem | Đếm số thông báo chưa đọc trên chuông |

#### 8. Bảng `LIEN_HE` (Phản hồi & Thắc mắc trực tuyến)
| Tên Cột (Field) | Kiểu Dữ Liệu | Khóa & Ràng Buộc | Đặc Tính | Ý Nghĩa / Mục Đích Sử Dụng |
|:---|:---|:---:|:---|:---|
| `ma_lh` | `INT` | **PRIMARY KEY** | `AUTO_INCREMENT` | Mã câu hỏi liên hệ |
| `ho_ten` | `VARCHAR(100)` | NOT NULL | UTF-8 | Người gửi câu hỏi |
| `so_dien_thoai` | `VARCHAR(15)` | NOT NULL | Chuỗi số | SĐT nhận tư vấn |
| `email` | `VARCHAR(100)` | NULL | Email | Email nhận giải đáp |
| `noi_dung` | `TEXT` | NOT NULL | UTF-8 | Nội dung thắc mắc / khiếu nại |
| `ngay_gui` | `DATETIME` | DEFAULT CURRENT_TIMESTAMP | Thời gian gửi | Lưu thời điểm nhận phản hồi |

#### 9. Bảng `ADMIN` (Tài khoản phân hệ Quản trị)
| Tên Cột (Field) | Kiểu Dữ Liệu | Khóa & Ràng Buộc | Đặc Tính | Ý Nghĩa / Mục Đích Sử Dụng |
|:---|:---|:---:|:---|:---|
| `ma_admin` | `INT` | **PRIMARY KEY** | `AUTO_INCREMENT` | Mã quản trị viên |
| `tai_khoan` | `VARCHAR(50)` | **UNIQUE, NOT NULL** | Index | Tên đăng nhập admin |
| `mat_khau` | `VARCHAR(255)` | NOT NULL | Hash MD5 / BCRYPT | Mật khẩu xác thực quyền cao nhất |
| `ho_ten` | `VARCHAR(100)` | NOT NULL | UTF-8 | Họ tên người vận hành hệ thống |

---

### 1.3. Phương thức viết ở đâu (Vị trí & Cách thức triển khai phương thức xử lý CSDL)

#### A. Phương thức giao tiếp dữ liệu HTTP (Frontend ➔ Backend)
* **Phương thức `POST`:** Sử dụng bắt buộc cho toàn bộ các Form có tính bảo mật cao (Đăng ký, Đăng nhập, Đặt lịch, Cập nhật hồ sơ, Đổi mật khẩu, Thêm bệnh nhân, Duyệt/Hủy lịch) để **không làm lộ tham số và mật khẩu trên thanh URL**, đồng thời truyền được dữ liệu lớn (textarea triệu chứng).
* **Phương thức `GET`:** Sử dụng cho các thao tác tra cứu, lọc danh sách (`?search=...`, `?tab=...`), phân trang và chức năng Đăng xuất (`dangxuat.php`).

#### B. Phương thức kết nối CSDL (Database Connection Methods)
* **`connect.php`:** Viết phương thức kết nối chuẩn thủ tục `mysqli_connect()`, kiểm tra lỗi `mysqli_connect_error()` và đặt bảng mã `mysqli_set_charset($conn, "utf8mb4")`. Dùng cho phân hệ Bệnh nhân 1 và Admin.
* **`bacsi/db.php`:** Viết phương thức kết nối hướng đối tượng qua **`PDO`** (`new PDO('mysql:host=localhost;dbname=BenhVien;charset=utf8mb4', ...)`), cài đặt `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` và hàm dùng chung `db()`, `doctorId()`, `out()`, `fail()`.
* **`benh_nhan/dbcon.php`:** Viết theo mô hình hướng đối tượng (OOP Class `dbcon`), khởi tạo qua `__construct()`, định nghĩa phương thức `ThemLichKham()` và `UpdateThongTinBenhNhan()`.

#### C. Bảng tổng hợp: Phương thức viết ở file nào ↔ Tương tác với bảng nào
| Phân hệ | File mã nguồn | Phương thức / Hàm viết trong file | Tương tác Bảng CSDL | Thao tác CRUD |
|:---|:---|:---|:---|:---:|
| **Bệnh nhân 1** | `process.php` | Xử lý `POST`: Đăng ký tài khoản (kiểm tra trùng, hash pass), Đăng nhập (so khớp pass, cấp Session) | `BENH_NHAN` | **C, R** |
| **Bệnh nhân 1** | `hoso.php` | Xử lý `POST`: `btn_update_profile` tại đầu file (Self-handling), truy vấn `JOIN` đọc hồ sơ, lịch sử, đơn thuốc | `BENH_NHAN`, `LICH_HEN`, `DON_THUOC` | **R, U** |
| **Bệnh nhân 1** | `dangxuat.php` | Xử lý `GET`: Hủy phiên làm việc `session_destroy()`, redirect trang login | Session | **-** |
| **Bệnh nhân 2** | `dat_lich_kham.php` | Xử lý `POST`: Gọi phương thức `ThemLichKham()` từ class `dbcon` | `LICH_HEN`, `BENH_NHAN` | **C, R** |
| **Bệnh nhân 2** | `Cau_hoi.php` | Xử lý `POST`: Thêm câu hỏi liên hệ vào CSDL | `LIEN_HE` | **C** |
| **Bác sĩ** | `bacsi/doctor.php` | Xử lý API `GET` lấy profile BS, `POST` cập nhật thông tin và đổi mật khẩu | `BAC_SI` | **R, U** |
| **Bác sĩ** | `bacsi/appointments.php`| Xử lý API `GET` danh sách ca khám, `POST` hoàn thành khám, hủy ca, đổi giờ | `PHIEU_KHAM`, `BENH_NHAN` | **R, U** |
| **Bác sĩ** | `bacsi/patient.php` | Xử lý API `GET`: Tra cứu hồ sơ bệnh án theo CCCD | `BENH_NHAN`, `PHIEU_KHAM` | **R** |
| **Admin** | `admin/admin.html` | Xử lý `GET` số liệu 4 KPI, `POST` duyệt nhanh / từ chối nhanh lịch hôm nay | `BENH_NHAN`, `BAC_SI`, `LICH_HEN` | **R, U** |
| **Admin** | `admin/appointments.html`| Xử lý duyệt toàn diện (chặn nếu BS nghỉ) và Modal đổi bác sĩ thay thế | `LICH_HEN`, `BAC_SI`, `THONG_BAO` | **R, U, C** |
| **Admin** | `admin/doctors.html` | Xử lý cập nhật chuyển đổi trạng thái công tác của bác sĩ | `BAC_SI` | **R, U** |
| **Admin** | `admin/patients.html`| Xử lý thêm mới bệnh nhân, tìm kiếm và xóa hồ sơ rác | `BENH_NHAN` | **C, R, D** |

---

### 1.4. Dữ liệu Database trong MySQL (Sample Data)
```sql
-- 1. Bảng BENH_NHAN
INSERT INTO BENH_NHAN (ma_bn, ho_ten, so_dien_thoai, email, mat_khau, ngay_sinh, gioi_tinh, dia_chi) VALUES
(1, 'Nguyễn Thị Hoa', '0901234567', 'hoa.nt@gmail.com', MD5('123456'), '1995-03-12', 'Nữ', '123 Cách Mạng Tháng 8, Q.3, TP.HCM'),
(2, 'Trần Quốc Hùng', '0912345678', 'hung.tq@gmail.com', MD5('123456'), '1988-11-20', 'Nam', '45 Hoàng Diệu, Q.4, TP.HCM');

-- 2. Bảng BAC_SI
INSERT INTO BAC_SI (ma_bs, ho_ten, cccd, chuyen_khoa, so_dien_thoai, email, mat_khau, trang_thai) VALUES
(1, 'BS. Nguyễn Minh Khoa', '079085001111', 'Tim mạch', '0901111222', 'khoa.nm@hospital.vn', MD5('123456'), 'Dang lam'),
(2, 'BS. Trần Thị Lan', '079188002222', 'Nhi', '0902222333', 'lan.tt@hospital.vn', MD5('123456'), 'Dang lam'),
(3, 'BS. Lê Văn Phúc', '079082003333', 'Nội tổng quát', '0903333444', 'phuc.lv@hospital.vn', MD5('123456'), 'Nghi');

-- 3. Bảng LICH_HEN
INSERT INTO LICH_HEN (ma_ca, ma_bn, ma_bs, loai_kham, ngay_hen, gio, phong, trieu_chung, trang_thai) VALUES
(1, 1, 1, 'Tim mạch', CURDATE(), '08:30:00', 101, 'Tức ngực, khó thở nhẹ', 'Cho xac nhan'),
(2, 2, 2, 'Nhi tổng quát', CURDATE(), '09:15:00', 102, 'Sốt nhẹ kéo dài', 'Da xac nhan');

-- 4. Bảng PHIEU_KHAM & DON_THUOC
INSERT INTO PHIEU_KHAM (ma_pk, ma_bn, ma_bs, ngay_kham, trieu_chung, chan_doan, trang_thai) VALUES
(101, 1, 1, NOW(), 'Hồi hộp, đau thắt ngực', 'Thiếu máu cơ tim nhẹ', 'da_kham');

INSERT INTO DON_THUOC (ma_dt, ma_pk, ten_thuoc, so_luong, lieu_dung) VALUES
(1, 101, 'Aspirin 81mg', 30, 'Ngày 1 viên sau ăn sáng'),
(2, 101, 'Bisoprolol 2.5mg', 30, 'Ngày 1 viên buổi sáng');
```

---

# PHẦN II: TRÌNH BÀY CÁC CHỨC NĂNG SITE PUBLIC (BỆNH NHÂN)

## A. PHÂN HỆ BỆNH NHÂN 1

---

### CN 1: ĐĂNG KÝ TÀI KHOẢN BỆNH NHÂN (CRUD: C KÈM R KIỂM TRA TRÙNG)
* **B1: Xác định yêu cầu:** Cho phép bệnh nhân mới tạo tài khoản. Bắt buộc kiểm tra trùng Email và Số điện thoại trước khi lưu vào CSDL.
* **B2: Xác định chức năng:**
  * **Tác nhân:** Bệnh nhân mới (khách vãng lai).
  * **Thông tin (DB):** Họ tên, SĐT, Email, Mật khẩu, Ngày sinh, Giới tính, Địa chỉ.
  * **Thao tác (CRUD):** `R` (Kiểm tra trùng) + `C` (Thêm mới tài khoản).
  * **Table & Fields:** `BENH_NHAN` (`ho_ten`, `so_dien_thoai`, `email`, `mat_khau`, `ngay_sinh`, `gioi_tinh`, `dia_chi`).
  * **Kiểm tra user tồn tại không:** Có, SELECT đối chiếu `email` hoặc `so_dien_thoai`.
  * **Tông màu & Phông:** Teal `#0d9488`, Dark Navy `#111c2a`, phông `Segoe UI`.
* **B3: Thiết kế layout:** 
  * Form dùng method `POST` để bảo mật dữ liệu, `action="process.php"`.
  * Giao diện Card căn giữa, chứa các ô nhập thông tin, radio giới tính, nút submit *"Đăng ký"*.
* **B4: Xác định cấu trúc bảng:** Table `BENH_NHAN` với các field: `fullname` ➔ `ho_ten`, `phone` ➔ `so_dien_thoai`, `email` ➔ `email`, `password` ➔ `mat_khau`.
* **B5: Connect database:**
  ```php
  $conn = mysqli_connect("localhost", "root", "", "ql_datlichkham");
  mysqli_set_charset($conn, "utf8mb4");
  ```
* **B6: Câu truy vấn SQL:**
  ```sql
  -- Kiểm tra trùng
  SELECT ma_bn FROM benhnhan WHERE email = '$email' OR so_dien_thoai = '$phone';
  -- Thêm mới
  INSERT INTO benhnhan (ho_ten, so_dien_thoai, email, mat_khau, ngay_sinh, gioi_tinh, dia_chi)
  VALUES ('$name', '$phone', '$email', '$pass_hash', '$dob', '$gender', '$address');
  ```
* **B7: Kiểm tra Result:**
  * **Nếu trùng (TRUE):** Thông báo *"Email/SĐT đã tồn tại"* ➔ Giữ lại `dangki.php`.
  * **Nếu thành công (TRUE):** Báo *"Đăng ký thành công"* ➔ Redirect sang **`dangnhap.php`**.
  * **Nếu lỗi (FALSE):** Báo lỗi ➔ Redirect lại **`dangki.php`**.
* **Giao diện sản phẩm hoàn chỉnh:** Trang `dangki.php` có Logo bệnh viện, form đăng ký 2 cột responsive, thông báo Alert validate dữ liệu tức thì.

---

### CN 2: ĐĂNG NHẬP - ĐĂNG XUẤT TÀI KHOẢN (CRUD: R)
* **B1: Xác định yêu cầu:** Xác thực bệnh nhân qua Email/SĐT và mật khẩu. Đăng nhập thành công tạo Session; Đăng xuất hủy Session an toàn.
* **B2: Xác định chức năng:**
  * **Tác nhân:** Bệnh nhân đã đăng ký.
  * **Thông tin (DB):** Tài khoản đăng nhập (Email/SĐT) và Mật khẩu.
  * **Thao tác (CRUD):** `R` (Đọc so khớp dữ liệu).
  * **Table & Fields:** `BENH_NHAN` (`email`, `so_dien_thoai`, `mat_khau`, `ma_bn`, `ho_ten`).
  * **Kiểm tra user tồn tại không:** Có, đối chiếu tài khoản và kiểm tra `password_verify()`.
  * **Tông màu & Phông:** Teal `#0d9488`, Dark Navy `#111c2a`, phông `Segoe UI`.
* **B3: Thiết kế layout:** Form method `POST`, `action="process.php"`. Giao diện 2 cột gồm hình ảnh thương hiệu và form nhập tài khoản + mật khẩu.
* **B4: Xác định cấu trúc bảng:** Table `BENH_NHAN` (`email`, `so_dien_thoai`, `mat_khau`).
* **B5: Connect database:** `require_once 'connect.php';`
* **B6: Câu truy vấn SQL:**
  ```sql
  SELECT * FROM benhnhan WHERE email = '$login' OR so_dien_thoai = '$login' LIMIT 1;
  ```
* **B7: Kiểm tra Result:**
  * **Nếu TRUE:** Lưu `$_SESSION['benhnhan'] = $user;` ➔ Redirect sang **`index.php`**.
  * **Nếu FALSE:** Báo *"Sai tài khoản hoặc mật khẩu"* ➔ Giữ lại **`dangnhap.php`**.
  * **Đăng xuất (`dangxuat.php`):** Gọi `session_destroy()` ➔ Redirect về **`dangnhap.php`**.
* **Giao diện sản phẩm hoàn chỉnh:** Màn hình `dangnhap.php` gọn gàng, có nút ẩn/hiện mật khẩu, link quên mật khẩu và link chuyển sang trang đăng ký.

---

### CN 3: TRANG CHỦ BỆNH NHÂN (CRUD: R)
* **B1: Xác định yêu cầu:** Hiển thị Dashboard bệnh nhân: Lời chào mừng cá nhân hóa, tóm tắt lịch khám sắp diễn ra và menu dịch vụ nhanh.
* **B2: Xác định chức năng:**
  * **Tác nhân:** Bệnh nhân đã đăng nhập (`isset($_SESSION['benhnhan'])`).
  * **Thông tin (DB):** Họ tên bệnh nhân, số lịch hẹn sắp tới, danh sách ca khám gần nhất.
  * **Thao tác (CRUD):** `R` (Đọc dữ liệu tổng hợp).
  * **Table & Fields:** `BENH_NHAN` (`ho_ten`), `LICH_HEN` (`ma_ca`, `ngay_hen`, `gio`, `loai_kham`).
  * **Kiểm tra tồn tại:** Bắt buộc kiểm tra Session. Nếu chưa đăng nhập ➔ Redirect về `dangnhap.php`.
  * **Tông màu & Phông:** Teal `#0d9488`, Dark Navy `#111c2a`, phông `Segoe UI`.
* **B3: Thiết kế layout:** Header chứa logo, hotline 115, avatar chào mừng; 3 thẻ Card KPI số liệu; Bảng tóm tắt lịch khám sắp tới.
* **B4: Xác định cấu trúc bảng:** Table `benhnhan` và `lichkham`.
* **B5: Connect database:** `require_once 'connect.php';`
* **B6: Câu truy vấn SQL:**
  ```sql
  -- Lấy thông tin BN
  SELECT * FROM benhnhan WHERE ma_bn = '$ma_bn';
  -- Lấy 3 lịch hẹn sắp tới
  SELECT * FROM lichkham WHERE ma_bn = '$ma_bn' AND ngay_kham >= CURDATE() ORDER BY ngay_kham ASC LIMIT 3;
  ```
* **B7: Kiểm tra Result:**
  * **Nếu TRUE:** Render dữ liệu động lên trang chủ `index.php`.
  * **Nếu không có lịch:** Hiển thị thông báo *"Chưa có lịch khám sắp tới, bấm Đặt lịch ngay"*.
* **Giao diện sản phẩm hoàn chỉnh:** Trang `index.php` chuyên nghiệp với banner y tế, các nút bấm tắt sang Đặt lịch và Hồ sơ cá nhân.

---

### CN 4: XEM & QUẢN LÝ HỒ SƠ CÁ NHÂN (XEM, SỬA HỒ SƠ, LỊCH SỬ KHÁM, ĐƠN THUỐC) (CRUD: R, U)
*(Chức năng làm chính nhiều nhất và phức tạp nhất)*
* **B1: Xác định yêu cầu:** Trung tâm y tế cá nhân: Cho phép xem hồ sơ, chỉnh sửa SĐT/địa chỉ, xem toàn bộ lịch sử các lần khám và tra cứu đơn thuốc điện tử tương ứng.
* **B2: Xác định chức năng:**
  * **Tác nhân:** Bệnh nhân đang đăng nhập.
  * **Thông tin (DB):** Thông tin bệnh nhân, danh sách phiếu khám, danh mục đơn thuốc.
  * **Thao tác (CRUD):** `R` (Đọc hồ sơ, lịch sử, đơn thuốc) + `U` (Cập nhật SĐT, địa chỉ).
  * **Table & Fields:** `BENH_NHAN`, `LICH_KHAM`, `DON_THUOC`.
  * **Kiểm tra tồn tại:** Xác thực `$_SESSION['benhnhan']['ma_bn']`.
  * **Tông màu & Phông:** Teal `#0d9488`, Dark Navy `#111c2a`, phông `Segoe UI`.
* **B3: Thiết kế layout:**
  * Header Profile với Avatar lớn, mã BN, thẻ BHYT.
  * Hệ thống 3 Tab: Tab 1 (Xem & Sửa thông tin qua Form `POST`), Tab 2 (Bảng lịch sử khám), Tab 3 (Bảng đơn thuốc điện tử).
* **B4: Xác định cấu trúc bảng:** 
  * Cập nhật: `benhnhan` (`so_dien_thoai`, `dia_chi` WHERE `ma_bn`).
  * Xem: `lichkham` kết hợp `donthuoc` qua `ma_lich`.
* **B5: Connect database:** `require_once 'connect.php';`
* **B6: Câu truy vấn SQL:**
  ```sql
  -- 1. Cập nhật hồ sơ (U)
  UPDATE benhnhan SET so_dien_thoai = '$phone', dia_chi = '$address' WHERE ma_bn = '$ma_bn';
  -- 2. Xem lịch sử khám & đơn thuốc kết hợp (R)
  SELECT lk.*, dt.ten_thuoc, dt.so_luong, dt.cach_dung 
  FROM lichkham lk 
  LEFT JOIN donthuoc dt ON lk.ma_lich = dt.ma_lich 
  WHERE lk.ma_bn = '$ma_bn' ORDER BY lk.ngay_kham DESC;
  ```
* **B7: Kiểm tra Result:**
  * **Cập nhật TRUE:** Đồng bộ lại `$_SESSION['benhnhan']` ➔ Thông báo *"Cập nhật hồ sơ thành công"* trên `hoso.php`.
  * **Cập nhật FALSE:** Báo lỗi cập nhật.
* **Giao diện sản phẩm hoàn chỉnh:** Trang `hoso.php` đa năng, hỗ trợ chuyển đổi mượt mà giữa xem thông tin, chỉnh sửa, lịch sử bệnh án và toa thuốc.

---

## B. PHÂN HỆ BỆNH NHÂN 2

---

### CN 5: ĐẶT LỊCH KHÁM BỆNH (CRUD: C, R, U)
* **B1: Xác định yêu cầu:** Cho phép bệnh nhân chọn chuyên khoa, bác sĩ, ngày giờ khám và nhập triệu chứng. Bắt buộc kiểm tra trùng lịch (bác sĩ/bệnh nhân không được có 2 lịch cùng giờ). Cho phép hủy lịch (U).
* **B2: Xác định chức năng:**
  * **Tác nhân:** Bệnh nhân.
  * **Thông tin (DB):** Chuyên khoa, bác sĩ, ngày hẹn, giờ hẹn, triệu chứng.
  * **Thao tác (CRUD):** `R` (Kiểm tra trùng ca) + `C` (Tạo lịch hẹn) + `U` (Hủy lịch).
  * **Table & Fields:** `LICH_HEN` (`ma_bn`, `ma_bs`, `loai_kham`, `ngay_hen`, `gio`, `trieu_chung`, `trang_thai`).
  * **Kiểm tra trùng:** Kiểm tra trùng `ma_bs` hoặc `ma_bn` tại cùng `ngay_hen` và `gio`.
  * **Tông màu & Phông:** Teal `#0d9488`, Dark Navy `#111c2a`, phông `Segoe UI`.
* **B3: Thiết kế layout:** Form 2 cột `method="POST"` action `dat_lich_kham.php`. Dropdown khoa, bác sĩ, bộ chọn ngày giờ, textarea triệu chứng và nút *"Xác nhận đặt lịch"*.
* **B4: Xác định cấu trúc bảng:** Table `LICH_HEN` (`ma_ca`, `ma_bn`, `ma_bs`, `loai_kham`, `ngay_hen`, `gio`, `trieu_chung`).
* **B5: Connect database:** `require_once 'dbcon.php';`
* **B6: Câu truy vấn SQL:**
  ```sql
  -- Kiểm tra trùng (R)
  SELECT ma_ca FROM LICH_HEN WHERE (ma_bs = '$bs' OR ma_bn = '$bn') AND ngay_hen = '$ngay' AND gio = '$gio' AND trang_thai <> 'Da tu choi';
  -- Thêm mới lịch hẹn (C)
  INSERT INTO LICH_HEN (ma_bn, ma_bs, loai_kham, ngay_hen, gio, trieu_chung, trang_thai)
  VALUES ('$bn', '$bs', '$khoa', '$ngay', '$gio', '$symptom', 'Cho xac nhan');
  -- Hủy lịch (U)
  UPDATE LICH_HEN SET trang_thai = 'Da huy' WHERE ma_ca = '$ma_ca';
  ```
* **B7: Kiểm tra Result:**
  * **Trùng lịch (TRUE):** Báo *"Khung giờ này đã kín, vui lòng chọn giờ khác!"*.
  * **Không trùng (FALSE):** Thêm mới thành công ➔ Báo *"Đặt lịch thành công"* và chuyển về danh sách lịch.
* **Giao diện sản phẩm hoàn chỉnh:** Trang `dat_lich_kham.php` có form chọn ngày trực quan, giới hạn ngày tối thiểu là ngày hôm sau.

---

### CN 6: THÔNG BÁO - XEM VÀ ĐÁNH DẤU ĐÃ XEM (CRUD: R, U)
* **B1: Xác định yêu cầu:** Bệnh nhân xem các thông báo từ bệnh viện (xác nhận lịch, dời lịch, nhắc tái khám) và có thể đánh dấu "Đã xem".
* **B2: Xác định chức năng:**
  * **Tác nhân:** Bệnh nhân.
  * **Thông tin (DB):** Tiêu đề, nội dung, thời gian nhận, trạng thái đọc (`da_xem`).
  * **Thao tác (CRUD):** `R` (Xem thông báo) + `U` (Đổi `da_xem = 1`).
  * **Table & Fields:** `THONG_BAO` (`ma_tb`, `ma_bn`, `tieu_de`, `noi_dung`, `ngay_tao`, `da_xem`).
  * **Tông màu & Phông:** Teal `#0d9488`, Dark Navy `#111c2a`, phông `Segoe UI`.
* **B3: Thiết kế layout:** Danh sách card thông báo có icon chuông, bộ lọc (Tất cả / Chưa đọc), nút *"Đánh dấu tất cả đã đọc"*.
* **B4: Xác định cấu trúc bảng:** Table `THONG_BAO` (`ma_tb`, `ma_bn`, `tieu_de`, `noi_dung`, `da_xem`).
* **B5: Connect database:** `require_once 'connect.php';`
* **B6: Câu truy vấn SQL:**
  ```sql
  -- Xem danh sách (R)
  SELECT * FROM THONG_BAO WHERE ma_bn = '$ma_bn' ORDER BY ngay_tao DESC;
  -- Đánh dấu đã xem (U)
  UPDATE THONG_BAO SET da_xem = 1 WHERE ma_bn = '$ma_bn';
  ```
* **B7: Kiểm tra Result:**
  * **Nếu TRUE:** Huy hiệu chuông thông báo giảm về 0, chuyển đổi style thông báo sang đã đọc.
* **Giao diện sản phẩm hoàn chỉnh:** Trang `patient_notifications.html` với danh sách card trực quan, phân biệt rõ màu thông báo mới.

---

### CN 7: GỬI THẮC MẮC / PHẢN HỒI LIÊN HỆ (CRUD: C)
* **B1: Xác định yêu cầu:** Cho phép người dùng gửi câu hỏi, thắc mắc dịch vụ đến ban quản trị bệnh viện.
* **B2: Xác định chức năng:**
  * **Tác nhân:** Bệnh nhân hoặc khách truy cập.
  * **Thông tin (DB):** Họ tên, SĐT, Email, Nội dung câu hỏi.
  * **Thao tác (CRUD):** `C` (Create bản ghi mới).
  * **Table & Fields:** `LIEN_HE` (`ho_ten`, `so_dien_thoai`, `email`, `noi_dung`).
  * **Tông màu & Phông:** Teal `#0d9488`, Dark Navy `#111c2a`, phông `Segoe UI`.
* **B3: Thiết kế layout:** Form liên hệ `POST` action `Cau_hoi.php`, trường họ tên, SĐT, email, textarea nội dung và nút *"Gửi thắc mắc"*.
* **B4: Xác định cấu trúc bảng:** Table `LIEN_HE` (`ma_lh`, `ho_ten`, `so_dien_thoai`, `email`, `noi_dung`, `ngay_gui`).
* **B5: Connect database:** `require_once 'dbcon.php';`
* **B6: Câu truy vấn SQL:**
  ```sql
  INSERT INTO LIEN_HE (ho_ten, so_dien_thoai, email, noi_dung, ngay_gui) 
  VALUES ('$name', '$phone', '$email', '$content', NOW());
  ```
* **B7: Kiểm tra Result:**
  * **Nếu TRUE:** Xuất Alert *"Gửi câu hỏi thành công! Bệnh viện sẽ phản hồi sớm nhất."*.
  * **Nếu FALSE:** Báo lỗi kết nối.
* **Giao diện sản phẩm hoàn chỉnh:** Trang `Cau_hoi.php` kết hợp thông tin bản đồ, hotline cấp cứu và form gửi tin nhắn tiện lợi.

---

### CN 8: XEM DANH SÁCH KHOA VÀ DỊCH VỤ (CRUD: R)
* **B1: Xác định yêu cầu:** Hiển thị danh sách các chuyên khoa, mô tả dịch vụ, số phòng khám và các bác sĩ phụ trách để bệnh nhân tham khảo trước khi đặt lịch.
* **B2: Xác định chức năng:**
  * **Tác nhân:** Bệnh nhân & khách vãng lai.
  * **Thông tin (DB):** Chuyên khoa, mô tả, danh sách bác sĩ thuộc khoa.
  * **Thao tác (CRUD):** `R` (Read danh sách).
  * **Table & Fields:** `BAC_SI` (`chuyen_khoa`, `ho_ten`, `trang_thai`).
  * **Tông màu & Phông:** Teal `#0d9488`, Dark Navy `#111c2a`, phông `Segoe UI`.
* **B3: Thiết kế layout:** Lưới Grid các chuyên khoa (Tim mạch, Nhi, Nội, Ngoại, Mắt, Tai Mũi Họng) kèm ô tìm kiếm khoa real-time và nút *"Đặt lịch tại khoa này"*.
* **B4: Xác định cấu trúc bảng:** Table `BAC_SI` (`chuyen_khoa`, `ho_ten`).
* **B5: Connect database:** `require_once 'connect.php';`
* **B6: Câu truy vấn SQL:**
  ```sql
  SELECT chuyen_khoa, COUNT(ma_bs) AS so_bac_si, GROUP_CONCAT(ho_ten SEPARATOR ', ') AS ds_bac_si 
  FROM BAC_SI WHERE trang_thai = 'Dang lam' GROUP BY chuyen_khoa;
  ```
* **B7: Kiểm tra Result:**
  * **Nếu TRUE:** Render các card dịch vụ động kèm danh sách bác sĩ trực thuộc khoa.
* **Giao diện sản phẩm hoàn chỉnh:** Trang `patient_departments.html` hiển thị thẻ card khoa hiện đại, icon chuyên ngành bắt mắt.

---

# PHẦN III: TRÌNH BÀY CÁC CHỨC NĂNG SITE NỘI BỘ - BÁC SĨ

---

### CN 9: TRANG CHỦ BÁC SĨ - THỐNG KÊ CA KHÁM (CRUD: R)
* **B1: Xác định yêu cầu:** Bác sĩ đăng nhập xem Dashboard: Tổng ca khám hôm nay, số ca đang chờ, số ca đã hoàn thành, số ca hủy.
* **B2: Xác định chức năng:**
  * **Tác nhân:** Bác sĩ đang đăng nhập (`$_SESSION['ma_bs']`).
  * **Thông tin (DB):** Tổng số ca khám trong ngày của bác sĩ theo trạng thái.
  * **Thao tác (CRUD):** `R` (Aggregate Count).
  * **Table & Fields:** `PHIEU_KHAM` (`ma_bs`, `ngay_kham`, `trang_thai`).
  * **Tông màu & Phông:** Teal `#0d9488`, Dark Navy `#111c2a`, phông `Segoe UI`.
* **B3: Thiết kế layout:** Topbar chào bác sĩ, 4 Card KPI số liệu thống kê (Tổng ca, Chờ khám, Đã khám, Ca hủy), bảng ca trực hôm nay.
* **B4: Xác định cấu trúc bảng:** Table `PHIEU_KHAM` (`ma_bs`, `ngay_kham`, `trang_thai`).
* **B5: Connect database:** `require_once 'db.php'; $bs = doctorId();`
* **B6: Câu truy vấn SQL:**
  ```sql
  SELECT COUNT(*) AS tong_ca,
         SUM(CASE WHEN trang_thai = 'cho_kham' THEN 1 ELSE 0 END) AS cho_kham,
         SUM(CASE WHEN trang_thai = 'da_kham' THEN 1 ELSE 0 END) AS da_kham
  FROM PHIEU_KHAM WHERE ma_bs = ? AND DATE(ngay_kham) = CURDATE();
  ```
* **B7: Kiểm tra Result:**
  * **Nếu TRUE:** Trả về JSON hiển thị số liệu trực tiếp lên 4 thẻ thống kê.
* **Giao diện sản phẩm hoàn chỉnh:** Trang `bacsi/bác si.html` giao diện gọn gàng, cập nhật số liệu trực tiếp thời gian thực.

---

### CN 10: XEM VÀ QUẢN LÝ LỊCH KHÁM CỦA BÁC SĨ (CRUD: R)
* **B1: Xác định yêu cầu:** Bác sĩ xem danh sách các bệnh nhân đã đăng ký khám với mình, cập nhật trạng thái (đã khám / dời giờ).
* **B2: Xác định chức năng:**
  * **Tác nhân:** Bác sĩ.
  * **Thông tin (DB):** Mã phiếu, tên bệnh nhân, SĐT, ngày giờ, triệu chứng, phòng khám.
  * **Thao tác (CRUD):** `R` (Xem danh sách lịch) + `U` (Cập nhật kết quả khám).
  * **Table & Fields:** `PHIEU_KHAM` JOIN `BENH_NHAN`.
* **B3: Thiết kế layout:** Thanh tìm kiếm ca khám, bộ lọc trạng thái (Tất cả / Chờ khám / Đã khám), bảng dữ liệu chi tiết kèm nút *"Khám & Kê đơn"*.
* **B4: Xác định cấu trúc bảng:** `PHIEU_KHAM` (`ma_pk`, `ngay_kham`, `trieu_chung`, `trang_thai`) JOIN `BENH_NHAN` (`ho_ten`, `so_dien_thoai`).
* **B5: Connect database:** `require_once 'db.php';`
* **B6: Câu truy vấn SQL:**
  ```sql
  SELECT pk.ma_pk, bn.ho_ten, bn.so_dien_thoai, pk.trieu_chung, pk.ngay_kham, pk.phong, pk.trang_thai
  FROM PHIEU_KHAM pk JOIN BENH_NHAN bn ON bn.ma_bn = pk.ma_bn
  WHERE pk.ma_bs = ? ORDER BY pk.ngay_kham ASC;
  ```
* **B7: Kiểm tra Result:**
  * **Nếu TRUE:** Render toàn bộ danh sách bệnh nhân chờ khám vào bảng dữ liệu.
* **Giao diện sản phẩm hoàn chỉnh:** Trang `doctor-schedule.html` hiển thị bảng rộng, lọc nhanh theo trạng thái ca khám.

---

### CN 11: TRA CỨU HỒ SƠ BỆNH NHÂN THEO CCCD (CRUD: R)
* **B1: Xác định yêu cầu:** Cho phép bác sĩ nhập số CCCD (12 số) của bệnh nhân để tra cứu ngay tiền sử bệnh lý và các đợt khám trước đó.
* **B2: Xác định chức năng:**
  * **Tác nhân:** Bác sĩ phụ trách.
  * **Thông tin (DB):** CCCD, họ tên, năm sinh, lịch sử chẩn đoán các lần khám trước.
  * **Thao tác (CRUD):** `R` (Truy vấn đối chiếu).
  * **Table & Fields:** `BENH_NHAN` (`cccd`, `ho_ten`), `PHIEU_KHAM` (`ngay_kham`, `trieu_chung`, `chan_doan`).
  * **Kiểm tra:** Kiểm tra chuỗi nhập đúng 12 chữ số.
* **B3: Thiết kế layout:** Khung nhập CCCD tra cứu lớn ở giữa, thẻ kết quả thông tin cá nhân và timeline lịch sử khám bệnh trước đây.
* **B4: Xác định cấu trúc bảng:** `BENH_NHAN` và `PHIEU_KHAM`.
* **B5: Connect database:** `require_once 'db.php';`
* **B6: Câu truy vấn SQL:**
  ```sql
  -- Lấy thông tin BN
  SELECT * FROM BENH_NHAN WHERE cccd = ? LIMIT 1;
  -- Lấy lịch sử bệnh án
  SELECT ngay_kham, trieu_chung, chan_doan, ghi_chu FROM PHIEU_KHAM WHERE ma_bn = ? ORDER BY ngay_kham DESC;
  ```
* **B7: Kiểm tra Result:**
  * **Tìm thấy (TRUE):** Trả về toàn bộ hồ sơ kèm lịch sử bệnh án.
  * **Không thấy (FALSE):** Báo lỗi 404 *"Không tìm thấy hồ sơ bệnh nhân!"*.
* **Giao diện sản phẩm hoàn chỉnh:** Trang `doctor-patients.html` trực quan, hiển thị tiền sử bệnh rõ ràng.

---

### CN 12: XEM HỒ SƠ CÁ NHÂN, ĐỔI THÔNG TIN VÀ ĐỔI MẬT KHẨU BÁC SĨ (CRUD: R, U)
* **B1: Xác định yêu cầu:** Bác sĩ xem hồ sơ chuyên môn, cập nhật SĐT/Email và đổi mật khẩu bảo mật tài khoản.
* **B2: Xác định chức năng:**
  * **Tác nhân:** Bác sĩ.
  * **Thông tin (DB):** Họ tên, chuyên khoa, email, SĐT, mật khẩu cũ, mật khẩu mới.
  * **Thao tác (CRUD):** `R` (Xem hồ sơ) + `U` (Đổi thông tin & mật khẩu).
  * **Table & Fields:** `BAC_SI` (`ma_bs`, `ho_ten`, `email`, `so_dien_thoai`, `mat_khau`).
* **B3: Thiết kế layout:** Header Profile thẻ ngành y tế; Form 1 đổi thông tin cá nhân; Form 2 đổi mật khẩu (có nút lưu).
* **B4: Xác định cấu trúc bảng:** Table `BAC_SI` (`email`, `so_dien_thoai`, `mat_khau`).
* **B5: Connect database:** `require_once 'db.php';`
* **B6: Câu truy vấn SQL:**
  ```sql
  -- Cập nhật thông tin (U)
  UPDATE BAC_SI SET ho_ten = ?, email = ?, so_dien_thoai = ? WHERE ma_bs = ?;
  -- Cập nhật mật khẩu mới (U)
  UPDATE BAC_SI SET mat_khau = MD5(?) WHERE ma_bs = ?;
  ```
* **B7: Kiểm tra Result:**
  * **Thành công (TRUE):** Xuất Toast thông báo *"Cập nhật thông tin / Đổi mật khẩu thành công"*.
  * **Mật khẩu cũ sai (FALSE):** Báo *"Mật khẩu hiện tại không đúng"*.
* **Giao diện sản phẩm hoàn chỉnh:** Trang `doctor-profile.html` đồng bộ giao diện người dùng, chia rõ 2 phân vùng thao tác.

---

# PHẦN IV: TRÌNH BÀY CÁC CHỨC NĂNG SITE ADMIN (QUẢN TRỊ VIÊN)

---

### CN 13: ĐĂNG NHẬP VÀ XÁC THỰC TÀI KHOẢN ADMIN (CRUD: R)
* **B1: Xác định yêu cầu:** Xác thực quyền quản trị viên cao nhất trước khi cho phép vào khu vực quản trị toàn viện.
* **B2: Xác định chức năng:**
  * **Tác nhân:** Quản trị viên (Admin).
  * **Thông tin (DB):** Tên tài khoản quản trị và Mật khẩu.
  * **Thao tác (CRUD):** `R` (Xác thực đăng nhập).
  * **Table & Fields:** `ADMIN` (`tai_khoan`, `mat_khau`, `ho_ten`).
  * **Kiểm tra tồn tại:** So khớp tài khoản và mật khẩu mã hóa.
* **B3: Thiết kế layout:** Form đăng nhập quản trị độc lập `method="POST"` action `admin_auth.php`, căn giữa màn hình.
* **B4: Xác định cấu trúc bảng:** Table `ADMIN` (`tai_khoan`, `mat_khau`).
* **B5: Connect database:** `require_once 'connect.php';`
* **B6: Câu truy vấn SQL:**
  ```sql
  SELECT ma_admin, ho_ten FROM ADMIN WHERE tai_khoan = '$user' AND mat_khau = MD5('$pass') LIMIT 1;
  ```
* **B7: Kiểm tra Result:**
  * **Nếu TRUE:** Cấp quyền `$_SESSION['admin_auth'] = true;` ➔ Redirect vào **`admin.html`**.
  * **Nếu FALSE:** Báo *"Sai tài khoản hoặc mật khẩu quản trị!"* ➔ Giữ lại trang login.
* **Giao diện sản phẩm hoàn chỉnh:** Trang `admin/login.html` tông màu Dark Navy `#111c2a` sang trọng, viền bảo mật cao cấp.

---

### CN 14: XEM TỔNG QUAN HỆ THỐNG - DASHBOARD ADMIN (CRUD: R)
* **B1: Xác định yêu cầu:** Cung cấp báo cáo nhanh 4 chỉ số cốt lõi: Tổng bệnh nhân, Số lịch hẹn hôm nay, Số bác sĩ trực hôm nay, Tổng người dùng hệ thống.
* **B2: Xác định chức năng:**
  * **Tác nhân:** Quản trị viên.
  * **Thông tin (DB):** Số lượng bản ghi đếm từ `BENH_NHAN`, `BAC_SI`, `LICH_HEN`.
  * **Thao tác (CRUD):** `R` (Aggregate Count theo Slide 8-13 PPTX của Khoa).
  * **Table & Fields:** `BENH_NHAN`, `BAC_SI`, `LICH_HEN`.
* **B3: Thiết kế layout:** Topbar tìm kiếm & avatar admin; Banner thông báo ca cần duyệt; Grid 4 Card số liệu; Bảng lịch hẹn hôm nay.
* **B4: Xác định cấu trúc bảng:** `BENH_NHAN`, `BAC_SI`, `LICH_HEN`.
* **B5: Connect database:** `require_once 'connect.php';`
* **B6: Câu truy vấn SQL (Slide 8-13 PPTX):**
  ```sql
  SELECT COUNT(*) AS tong_benh_nhan FROM BENH_NHAN;
  SELECT COUNT(*) AS lich_hen_hom_nay FROM LICH_HEN WHERE ngay_hen = CURDATE();
  SELECT COUNT(DISTINCT ma_bs) AS bac_si_truc FROM LICH_HEN WHERE ngay_hen = CURDATE();
  SELECT (SELECT COUNT(*) FROM BENH_NHAN) + (SELECT COUNT(*) FROM BAC_SI) AS tong_nguoi;
  ```
* **B7: Kiểm tra Result:**
  * **Nếu TRUE:** Dữ liệu tự động hiển thị lên 4 thẻ Card và bảng lịch hẹn hôm nay.
* **Giao diện sản phẩm hoàn chỉnh:** Trang `admin/admin.html` giao diện quản trị toàn diện, trực quan.

---

### CN 15: DUYỆT NHANH LỊCH HẸN TRÊN DASHBOARD (CRUD: R & U)
* **B1: Xác định yêu cầu:** Cho phép Admin duyệt hoặc từ chối trực tiếp các ca hẹn trong ngày ngay tại bảng Dashboard chỉ bằng 1 cú click.
* **B2: Xác định chức năng:**
  * **Tác nhân:** Quản trị viên.
  * **Thông tin (DB):** Mã ca, tên bệnh nhân, bác sĩ, giờ hẹn, trạng thái.
  * **Thao tác (CRUD):** `R` (Lấy danh sách) + `U` (Đổi `trang_thai = 'Da xac nhan'` / `'Da tu choi'`).
  * **Table & Fields:** `LICH_HEN` (`ma_ca`, `trang_thai`).
* **B3: Thiết kế layout:** Cột thao tác của bảng lịch hẹn có 2 nút: Nút xanh *"Duyệt"* và Nút đỏ *"Từ chối"*.
* **B4: Xác định cấu trúc bảng:** Table `LICH_HEN` (`trang_thai` WHERE `ma_ca`).
* **B5: Connect database:** `require_once 'connect.php';`
* **B6: Câu truy vấn SQL:**
  ```sql
  -- Duyệt nhanh
  UPDATE LICH_HEN SET trang_thai = 'Da xac nhan' WHERE ma_ca = '$id';
  -- Từ chối nhanh
  UPDATE LICH_HEN SET trang_thai = 'Da tu choi' WHERE ma_ca = '$id';
  ```
* **B7: Kiểm tra Result:**
  * **Nếu TRUE:** Đổi ngay Badge trạng thái thành màu xanh "Đã xác nhận", ẩn nút duyệt và giảm số lượng pending.
* **Giao diện sản phẩm hoàn chỉnh:** Thao tác ngay tại bảng "Lịch hẹn hôm nay" trong file `admin.html`.

---

### CN 16: QUẢN LÝ THÔNG TIN BỆNH NHÂN (CRUD: C, R, D)
* **B1: Xác định yêu cầu:** Quản lý danh bạ bệnh nhân toàn viện: Xem danh sách, tìm kiếm theo tên/CCCD, thêm mới hồ sơ bệnh nhân tại quầy và xóa hồ sơ rác.
* **B2: Xác định chức năng:**
  * **Tác nhân:** Quản trị viên.
  * **Thông tin (DB):** Họ tên, CCCD, Email, SĐT, Giới tính, Triệu chứng.
  * **Thao tác (CRUD):** `C` (Thêm mới) + `R` (Xem & Tìm kiếm) + `D` (Xóa hồ sơ).
  * **Table & Fields:** `BENH_NHAN` (`ma_bn`, `ho_ten`, `cccd`, `email`, `so_dien_thoai`, `gioi_tinh`).
* **B3: Thiết kế layout:** Thanh công cụ tìm kiếm, nút xanh *"Thêm bệnh nhân"*, bảng danh sách có cột thao tác xóa, modal popup thêm mới.
* **B4: Xác định cấu trúc bảng:** Table `BENH_NHAN`.
* **B5: Connect database:** `require_once 'connect.php';`
* **B6: Câu truy vấn SQL:**
  ```sql
  -- Xem & tìm kiếm (R)
  SELECT * FROM BENH_NHAN WHERE ho_ten LIKE '%$key%' OR cccd LIKE '%$key%';
  -- Thêm mới (C)
  INSERT INTO BENH_NHAN (ho_ten, cccd, email, so_dien_thoai, gioi_tinh, mat_khau) VALUES ('$n', '$cccd', '$e', '$p', '$g', MD5('123456'));
  -- Xóa (D)
  DELETE FROM BENH_NHAN WHERE ma_bn = '$id';
  ```
* **B7: Kiểm tra Result:**
  * **Nếu thêm/xóa TRUE:** Báo Toast thành công và tự động cập nhật lại dòng dữ liệu trong bảng.
* **Giao diện sản phẩm hoàn chỉnh:** Trang `admin/patients.html` có modal thêm bệnh nhân kiểm tra định dạng CCCD 12 số, SĐT 10 số.

---

### CN 17: QUẢN LÝ LỊCH LÀM VIỆC CỦA BÁC SĨ (CRUD: R & U)
* **B1: Xác định yêu cầu:** Theo dõi tình trạng làm việc của bác sĩ (Đang làm / Nghỉ phép) và chuyển đổi trạng thái khi bác sĩ xin nghỉ.
* **B2: Xác định chức năng:**
  * **Tác nhân:** Quản trị viên.
  * **Thông tin (DB):** Họ tên bác sĩ, chuyên khoa, trạng thái (`Dang lam`, `Nghi`).
  * **Thao tác (CRUD):** `R` (Xem danh sách) + `U` (Cập nhật trạng thái công tác).
  * **Table & Fields:** `BAC_SI` (`ma_bs`, `ho_ten`, `chuyen_khoa`, `trang_thai`).
* **B3: Thiết kế layout:** 4 Thẻ KPI bác sĩ, bảng danh sách bác sĩ kèm nút chuyển trạng thái *"Cho nghỉ"* / *"Đi làm lại"*.
* **B4: Xác định cấu trúc bảng:** Table `BAC_SI` (`trang_thai` WHERE `ma_bs`).
* **B5: Connect database:** `require_once 'connect.php';`
* **B6: Câu truy vấn SQL:**
  ```sql
  UPDATE BAC_SI SET trang_thai = IF(trang_thai = 'Dang lam', 'Nghi', 'Dang lam') WHERE ma_bs = '$id';
  ```
* **B7: Kiểm tra Result:**
  * **Nếu chuyển sang "Nghi" (TRUE):** Hệ thống đánh dấu bác sĩ đang nghỉ và kích hoạt cảnh báo đổi bác sĩ cho các lịch hẹn bị ảnh hưởng.
* **Giao diện sản phẩm hoàn chỉnh:** Trang `admin/doctors.html` với badge màu xanh (Đang làm) và màu cam (Nghỉ).

---

### CN 18: BÁO CÁO THỐNG KÊ ĐĂNG KÝ KHÁM (CRUD: R)
* **B1: Xác định yêu cầu:** Báo cáo định kỳ (Hôm nay, 7 ngày qua, 30 ngày qua) về số người đăng ký khám, tỷ lệ ca khám thành công và số bác sĩ nghỉ phép.
* **B2: Xác định chức năng:**
  * **Tác nhân:** Quản trị viên / Ban giám đốc.
  * **Thông tin (DB):** Số lượng ca hẹn theo ngày, số ca hoàn thành.
  * **Thao tác (CRUD):** `R` (Thống kê theo chu kỳ thời gian).
  * **Table & Fields:** `LICH_HEN`, `PHIEU_KHAM`.
* **B3: Thiết kế layout:** Bộ nút chọn chu kỳ (Hôm nay / Tuần này / Tháng này), 4 Card KPI báo cáo, bảng đối soát dữ liệu theo từng ngày.
* **B4: Xác định cấu trúc bảng:** Table `LICH_HEN` (`ngay_hen`, `trang_thai`).
* **B5: Connect database:** `require_once 'connect.php';`
* **B6: Câu truy vấn SQL:**
  ```sql
  SELECT DATE(ngay_hen) AS ngay, COUNT(*) AS so_luong_dang_ky,
         SUM(CASE WHEN trang_thai = 'Da xac nhan' THEN 1 ELSE 0 END) AS ca_thanh_cong
  FROM LICH_HEN WHERE ngay_hen BETWEEN DATE_SUB(CURDATE(), INTERVAL 30 DAY) AND CURDATE()
  GROUP BY DATE(ngay_hen) ORDER BY ngay DESC;
  ```
* **B7: Kiểm tra Result:**
  * **Nếu TRUE:** Dữ liệu tự động đổ về bảng so sánh và biểu đồ thống kê.
* **Giao diện sản phẩm hoàn chỉnh:** Trang `admin/reports.html` chuẩn báo cáo phục vụ theo dõi và in ấn.

---

### CN 19: DUYỆT VÀ TỪ CHỐI LỊCH KHÁM TOÀN DIỆN (CRUD: U)
* **B1: Xác định yêu cầu:** Quản lý toàn bộ lịch hẹn trong hệ thống. Kiểm tra nếu bác sĩ phụ trách đang nghỉ thì **chặn không cho duyệt** và bắt buộc phải đổi bác sĩ trước.
* **B2: Xác định chức năng:**
  * **Tác nhân:** Quản trị viên.
  * **Thông tin (DB):** Ca khám, chuyên khoa, bác sĩ, trạng thái công tác của bác sĩ.
  * **Thao tác (CRUD):** `U` (Cập nhật trạng thái duyệt/từ chối).
  * **Table & Fields:** `LICH_HEN` (`trang_thai`), `BAC_SI` (`trang_thai`).
  * **Ràng buộc:** Bác sĩ phải ở trạng thái `'Dang lam'` mới được duyệt.
* **B3: Thiết kế layout:** Bảng lịch khám nâng cao, dòng có bác sĩ đang nghỉ sẽ được viền đỏ nổi bật (`row-alert`) kèm nút *"Đổi bác sĩ"*.
* **B4: Xác định cấu trúc bảng:** `LICH_HEN` và `BAC_SI`.
* **B5: Connect database:** `require_once 'connect.php';`
* **B6: Câu truy vấn SQL:**
  ```sql
  -- Kiểm tra trạng thái BS
  SELECT trang_thai FROM BAC_SI WHERE ma_bs = '$ma_bs';
  -- Phê duyệt (U)
  UPDATE LICH_HEN SET trang_thai = 'Da xac nhan' WHERE ma_ca = '$id';
  -- Từ chối (U)
  UPDATE LICH_HEN SET trang_thai = 'Da tu choi', ghi_chu = '$ly_do' WHERE ma_ca = '$id';
  ```
* **B7: Kiểm tra Result:**
  * **Bác sĩ đang nghỉ (FALSE):** Xuất Toast cảnh báo *"Bác sĩ đang nghỉ, hãy đổi bác sĩ trước khi duyệt lịch!"*.
  * **Hợp lệ (TRUE):** Cập nhật trạng thái ca khám thành công.
* **Giao diện sản phẩm hoàn chỉnh:** Trang `admin/appointments.html` lọc theo tab (Chờ phê duyệt, Đã duyệt, Cần đổi bác sĩ).

---

### CN 20: CẬP NHẬT ĐỔI BÁC SĨ THAY THẾ (CRUD: R, U, C)
* **B1: Xác định yêu cầu:** Khi bác sĩ phụ trách bị ốm/nghỉ phép, Admin đổi ca khám sang một bác sĩ khác cùng chuyên khoa không bị trùng giờ, đồng thời tự động gửi thông báo cho bệnh nhân.
* **B2: Xác định chức năng:**
  * **Tác nhân:** Quản trị viên.
  * **Thông tin (DB):** Ca khám, bác sĩ hiện tại, bác sĩ thay thế, lý do đổi.
  * **Thao tác (CRUD):** `R` (Lọc bác sĩ cùng khoa rảnh giờ) + `U` (Đổi `ma_bs`) + `C` (Tạo bản ghi thông báo mới).
  * **Table & Fields:** `LICH_HEN` (`ma_bs`, `ma_bs_cu`, `ghi_chu`), `THONG_BAO` (`ma_bn`, `tieu_de`, `noi_dung`).
* **B3: Thiết kế layout:** Hộp thoại Modal Popup `#dlg-doc` gồm: Thông tin ca khám hiện tại, Dropdown lý do đổi, Dropdown chọn bác sĩ thay thế và nút *"Xác nhận đổi"*.
* **B4: Xác định cấu trúc bảng:** `LICH_HEN` và `THONG_BAO`.
* **B5: Connect database:** `require_once 'connect.php';`
* **B6: Câu truy vấn SQL:**
  ```sql
  -- 1. Tìm bác sĩ cùng chuyên khoa không trùng giờ (R)
  SELECT ma_bs, ho_ten FROM BAC_SI 
  WHERE trang_thai = 'Dang lam' AND ma_bs <> '$bs_cu'
    AND ma_bs NOT IN (SELECT ma_bs FROM LICH_HEN WHERE ngay_hen = '$ngay' AND gio = '$gio' AND trang_thai <> 'Da tu choi');
  -- 2. Cập nhật đổi bác sĩ (U)
  UPDATE LICH_HEN SET ma_bs_cu = ma_bs, ma_bs = '$bs_moi', ghi_chu = '$ly_do' WHERE ma_ca = '$id';
  -- 3. Tạo thông báo cho bệnh nhân (C)
  INSERT INTO THONG_BAO (ma_bn, tieu_de, noi_dung, ngay_tao, da_xem)
  VALUES ('$ma_bn', 'Đổi bác sĩ khám', 'Ca khám ngày $ngay đã được chuyển sang $ten_bs_moi do $ly_do', NOW(), 0);
  ```
* **B7: Kiểm tra Result:**
  * **Nếu TRUE:** Cập nhật bảng ngay lập tức và thông báo Toast *"Đã đổi bác sĩ và gửi thông báo cho bệnh nhân thành công!"*.
* **Giao diện sản phẩm hoàn chỉnh:** Modal dialog trên trang `admin/appointments.html` tự động kiểm tra trùng giờ bác sĩ thay thế.

---

# BẢNG TỔNG KẾT 20 CHỨC NĂNG PHỤC VỤ THUYẾT TRÌNH

| STT | Phân hệ | Tên chức năng | Thao tác CRUD | File giao diện / Mã nguồn |
|:---:|:---|:---|:---:|:---|
| 1 | Bệnh nhân 1 | Đăng ký tài khoản (kiểm tra trùng) | C, R | `dangki.php`, `process.php` |
| 2 | Bệnh nhân 1 | Đăng nhập & Đăng xuất tài khoản | R | `dangnhap.php`, `dangxuat.php` |
| 3 | Bệnh nhân 1 | Trang chủ Bệnh nhân (Dashboard) | R | `index.php`, `trang_web_b_nh_vi_n.css` |
| 4 | Bệnh nhân 1 | Xem & quản lý hồ sơ, lịch sử, đơn thuốc | R, U | `hoso.php` *(Chức năng làm chính nhiều nhất)* |
| 5 | Bệnh nhân 2 | Đặt lịch khám bệnh (kiểm tra trùng) | C, R, U | `dat_lich_kham.php`, `datlich.php` |
| 6 | Bệnh nhân 2 | Thông báo: Xem & đánh dấu đã xem | R, U | `patient_notifications.html` |
| 7 | Bệnh nhân 2 | Gửi thắc mắc / Phản hồi liên hệ | C | `Cau_hoi.php`, `patient_contact.html` |
| 8 | Bệnh nhân 2 | Xem danh sách Khoa & Dịch vụ | R | `patient_departments.html` |
| 9 | Bác sĩ | Trang chủ Bác sĩ: Thống kê ca khám | R | `bacsi/bác si.html`, `doctor.php` |
| 10 | Bác sĩ | Xem và quản lý lịch khám bệnh | R, U | `bacsi/doctor-schedule.html` |
| 11 | Bác sĩ | Tra cứu hồ sơ bệnh án qua CCCD 12 số | R | `bacsi/doctor-patients.html` |
| 12 | Bác sĩ | Xem hồ sơ, đổi thông tin & đổi mật khẩu | R, U | `bacsi/doctor-profile.html` |
| 13 | Admin | Đăng nhập & xác thực quản trị | R | `admin/login.html`, `login.css` |
| 14 | Admin | Xem tổng quan hệ thống (Dashboard 4 KPI) | R | `admin/admin.html`, `admin.css` |
| 15 | Admin | Duyệt nhanh lịch hẹn trên Dashboard | R, U | `admin/admin.html` |
| 16 | Admin | Quản lý thông tin bệnh nhân (Thêm, Xóa, Tìm) | C, R, D | `admin/patients.html` |
| 17 | Admin | Quản lý lịch làm việc của bác sĩ | R, U | `admin/doctors.html` |
| 18 | Admin | Báo cáo thống kê đăng ký khám theo chu kỳ | R | `admin/reports.html` |
| 19 | Admin | Duyệt và từ chối lịch toàn diện | U | `admin/appointments.html` |
| 20 | Admin | Cập nhật đổi bác sĩ thay thế | R, U, C | `admin/appointments.html` (modal) |

---
*Báo cáo được biên soạn ngắn gọn, đúng trọng tâm, giữ trọn vẹn 100% cấu trúc logic 7 bước của Giảng viên để phục vụ trình chiếu slide Canva/PPT thành công.*
