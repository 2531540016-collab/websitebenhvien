Add-Type -AssemblyName System.Drawing

$width = 1600
$height = 920
$bmp = New-Object System.Drawing.Bitmap($width, $height)
$g = [System.Drawing.Graphics]::FromImage($bmp)
$g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
$g.TextRenderingHint = [System.Drawing.Text.TextRenderingHint]::ClearTypeGridFit

# Background
$bgBrush = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(248, 250, 252))
$g.FillRectangle($bgBrush, 0, 0, $width, $height)

# Fonts
$fontMainTitle = New-Object System.Drawing.Font("Segoe UI", 18, [System.Drawing.FontStyle]::Bold)
$fontSubTitle  = New-Object System.Drawing.Font("Segoe UI", 12, [System.Drawing.FontStyle]::Regular)
$fontBadge     = New-Object System.Drawing.Font("Segoe UI", 10, [System.Drawing.FontStyle]::Bold)
$fontCardTitle = New-Object System.Drawing.Font("Segoe UI", 12, [System.Drawing.FontStyle]::Bold)
$fontBoldText  = New-Object System.Drawing.Font("Segoe UI", 9.5, [System.Drawing.FontStyle]::Bold)
$fontNormText  = New-Object System.Drawing.Font("Segoe UI", 9.2, [System.Drawing.FontStyle]::Regular)
$fontCode      = New-Object System.Drawing.Font("Consolas", 9, [System.Drawing.FontStyle]::Bold)
$fontCodeSmall = New-Object System.Drawing.Font("Consolas", 8.5, [System.Drawing.FontStyle]::Regular)
$fontTrueFalse = New-Object System.Drawing.Font("Consolas", 12, [System.Drawing.FontStyle]::Bold)

# Colors
$brushTitle     = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(15, 23, 42))
$brushWhite     = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::White)
$brushDark      = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(30, 41, 59))
$brushMuted     = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(100, 116, 139))
$brushOrange    = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(234, 88, 12))
$brushTeal      = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(13, 148, 136))
$brushBlue      = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(2, 132, 199))
$brushGreen     = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(22, 163, 74))
$brushRed       = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(220, 38, 38))
$brushNavy      = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(15, 23, 42))

$penGray        = New-Object System.Drawing.Pen([System.Drawing.Color]::FromArgb(203, 213, 225), 1.5)
$penArrowBlue   = New-Object System.Drawing.Pen([System.Drawing.Color]::FromArgb(2, 132, 199), 2.5)
$penArrowGreen  = New-Object System.Drawing.Pen([System.Drawing.Color]::FromArgb(16, 185, 129), 2.5)
$penArrowOrange = New-Object System.Drawing.Pen([System.Drawing.Color]::FromArgb(234, 88, 12), 2)
$penBorderTeal  = New-Object System.Drawing.Pen([System.Drawing.Color]::FromArgb(13, 148, 136), 1.5)

# Setup Arrow Cap
$arrowCap = New-Object System.Drawing.Drawing2D.AdjustableArrowCap(5, 5, $true)
$penArrowBlue.CustomEndCap   = $arrowCap
$penArrowGreen.CustomEndCap  = $arrowCap
$penArrowOrange.CustomEndCap = $arrowCap

# 1. TOP HEADER
$badgeBrush = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(234, 88, 12))
$g.FillRectangle($badgeBrush, 40, 20, 250, 30)
$g.DrawString("KIẾN TRÚC HỆ THỐNG WEB", $fontBadge, $brushWhite, 52, 26)

$g.DrawString("THIẾT KẾ VÀ XÂY DỰNG HỆ THỐNG WEBSITE ĐẶT LỊCH KHÁM BỆNH ONLINE", $fontMainTitle, $brushTitle, 40, 56)
$g.DrawString("Mô hình hệ thống Web Client - Web Server (Apache + PHP) - Database (MySQL)", $fontSubTitle, $brushMuted, 40, 88)

# Helper function to draw rounded-like cards
function Draw-Card {
    param($x, $y, $w, $h, $title, $titleColor, $bgHeaderColor)
    $shadowBrush = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(15, 0, 0, 0))
    $g.FillRectangle($shadowBrush, $x + 3, $y + 3, $w, $h)
    
    $cardBg = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::White)
    $g.FillRectangle($cardBg, $x, $y, $w, $h)
    
    $borderPen = New-Object System.Drawing.Pen($bgHeaderColor, 1.5)
    $g.DrawRectangle($borderPen, $x, $y, $w, $h)
    
    # Card Header
    $headerBrush = New-Object System.Drawing.SolidBrush($bgHeaderColor)
    $g.FillRectangle($headerBrush, $x, $y, $w, 34)
    
    $sf = New-Object System.Drawing.StringFormat
    $sf.Alignment = [System.Drawing.StringAlignment]::Center
    $sf.LineAlignment = [System.Drawing.StringAlignment]::Center
    $headerRect = New-Object System.Drawing.RectangleF($x, $y, $w, 34)
    $g.DrawString($title, $fontCardTitle, $brushWhite, $headerRect, $sf)
}

# ========================================================
# KHỐI 1: CLIENT (Trình duyệt người dùng) - Top Left
# ========================================================
Draw-Card 40 130 300 230 "1. CLIENT (TRÌNH DUYỆT)" ([System.Drawing.Color]::White) ([System.Drawing.Color]::FromArgb(13, 148, 136))
$g.DrawString("Tác nhân sử dụng:", $fontBoldText, $brushTeal, 55, 175)
$g.DrawString("- Bệnh nhân (Đặt lịch, xem hồ sơ, đơn thuốc)", $fontNormText, $brushDark, 65, 198)
$g.DrawString("- Bác sĩ (Khám bệnh, chẩn đoán, kê đơn)", $fontNormText, $brushDark, 65, 220)
$g.DrawString("- Admin (Quản trị hệ thống, phê duyệt)", $fontNormText, $brushDark, 65, 242)

$g.DrawString("Giao diện Front-end:", $fontBoldText, $brushTeal, 55, 270)
$g.DrawString("HTML5 + CSS3 + FontAwesome", $fontCode, $brushDark, 65, 292)
$g.DrawString("Đường link: http://localhost/bv/", $fontCode, $brushBlue, 65, 314)
$g.DrawString("Gửi yêu cầu qua: HTTP GET / POST", $fontNormText, $brushMuted, 65, 335)

# ========================================================
# KHỐI 2: WEB SERVER (Apache + PHP) - Top Center
# ========================================================
Draw-Card 470 130 360 230 "2. WEB SERVER (APACHE + PHP)" ([System.Drawing.Color]::White) ([System.Drawing.Color]::FromArgb(15, 23, 42))

$g.DrawString("Máy chủ Web (Gói XAMPP Package):", $fontBoldText, $brushOrange, 485, 175)
$g.DrawString("- Apache: Tiếp nhận gói tin HTTP Request", $fontNormText, $brushDark, 495, 198)
$g.DrawString("- PHP Module: Xử lý logic backend (process.php)", $fontNormText, $brushDark, 495, 220)
$g.DrawString("- Quản lý phiên: Session ($_SESSION['benhnhan'])", $fontNormText, $brushDark, 495, 242)
$g.DrawString("- Mã hóa bảo mật: BCRYPT password_hash()", $fontNormText, $brushDark, 495, 264)

$g.DrawString("Kết nối Database (connect.php):", $fontBoldText, $brushBlue, 485, 295)
$g.DrawString('$conn = mysqli_connect("localhost", "root", "", "ql_datlichkham");', $fontCodeSmall, $brushDark, 495, 318)
$g.DrawString('mysqli_set_charset($conn, "utf8mb4");', $fontCodeSmall, $brushMuted, 495, 338)

# ========================================================
# KHỐI 3: DATABASE SERVER (MySQL) - Top Right
# ========================================================
Draw-Card 960 130 300 230 "3. DATABASE (MYSQL)" ([System.Drawing.Color]::White) ([System.Drawing.Color]::FromArgb(2, 132, 199))

$g.DrawString("Hệ quản trị CSDL MySQL:", $fontBoldText, $brushBlue, 975, 175)
$g.DrawString("Tên CSDL: ql_datlichkham", $fontCode, $brushDark, 985, 198)
$g.DrawString("Port: 3306 | Engine: InnoDB", $fontNormText, $brushMuted, 985, 220)

$g.DrawString("Danh sách 7 bảng dữ liệu:", $fontBoldText, $brushBlue, 975, 250)
$g.DrawString("1. BENH_NHAN    5. HOA_DON", $fontCode, $brushDark, 985, 275)
$g.DrawString("2. BAC_SI        6. DON_THUOC", $fontCode, $brushDark, 985, 295)
$g.DrawString("3. PHIEU_KHAM    7. LIEN_HE", $fontCode, $brushDark, 985, 315)
$g.DrawString("4. KHOA", $fontCode, $brushDark, 985, 335)

# ========================================================
# ARROWS: CLIENT <===> WEB SERVER
# ========================================================
# Request (Client -> Web Server)
$g.DrawLine($penArrowBlue, 340, 210, 465, 210)
$g.DrawString("HTTP Request (POST/GET)", $fontCode, $brushBlue, 342, 190)

# Response (Web Server -> Client)
$g.DrawLine($penArrowGreen, 470, 270, 345, 270)
$g.DrawString("HTTP Response (Mã HTML/CSS)", $fontCode, $brushGreen, 342, 275)

# ========================================================
# ARROWS: WEB SERVER <===> DATABASE
# ========================================================
# Query (Web Server -> DB)
$g.DrawLine($penArrowOrange, 830, 210, 955, 210)
$g.DrawString("Câu lệnh Query (SQL)", $fontCode, $brushOrange, 835, 190)

# Result (DB -> Web Server)
$g.DrawLine($penArrowGreen, 960, 270, 835, 270)
$g.DrawString("Kết quả trả về (Result)", $fontCode, $brushGreen, 840, 275)

# ========================================================
# KHỐI 4 (BÊN PHẢI): CƠ CHẾ PHÂN NHÁNH QUERY (SQL) & RESULT
# ========================================================
Draw-Card 860 390 700 490 "CƠ CHẾ PHÂN NHÁNH QUERY (SQL) & RESULT" ([System.Drawing.Color]::White) ([System.Drawing.Color]::FromArgb(234, 88, 12))

# Branch 1: INSERT, UPDATE, DELETE -> TRUE / FALSE
$rectBranch1 = New-Object System.Drawing.RectangleF(880, 435, 660, 85)
$fillB1 = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(254, 242, 242))
$g.FillRectangle($fillB1, $rectBranch1)
$penB1 = New-Object System.Drawing.Pen([System.Drawing.Color]::FromArgb(252, 165, 165), 1)
$g.DrawRectangle($penB1, 880, 435, 660, 85)

$g.DrawString("NHÓM 1: THAY ĐỔI DỮ LIỆU (CRUD: C, U, D)", $fontBoldText, $brushRed, 895, 445)
$g.DrawString("- INSERT INTO (Đăng ký bệnh nhân mới, thêm đơn thuốc)", $fontCodeSmall, $brushDark, 905, 468)
$g.DrawString("- UPDATE      (Cập nhật số điện thoại, sửa địa chỉ bệnh nhân)", $fontCodeSmall, $brushDark, 905, 485)
$g.DrawString("- DELETE      (Hủy lịch hẹn, xóa hồ sơ)", $fontCodeSmall, $brushDark, 905, 502)

$g.DrawString("KẾT QUẢ TRẢ VỀ:", $fontBoldText, $brushTitle, 1370, 455)
$g.DrawString("=> TRUE / FALSE", $fontTrueFalse, $brushRed, 1370, 475)
$g.DrawString('(Thành công / Thất bại)', $fontNormText, $brushMuted, 1370, 498)

# Branch 2: SELECT -> RecordSet -> fetch_assoc
$rectBranch2 = New-Object System.Drawing.RectangleF(880, 535, 660, 325)
$fillB2 = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(240, 253, 250))
$g.FillRectangle($fillB2, $rectBranch2)
$penB2 = New-Object System.Drawing.Pen([System.Drawing.Color]::FromArgb(94, 234, 212), 1)
$g.DrawRectangle($penB2, 880, 535, 660, 325)

$g.DrawString("NHÓM 2: ĐỌC DỮ LIỆU (CRUD: R - SELECT)", $fontBoldText, $brushTeal, 895, 545)
$g.DrawString("Câu lệnh: SELECT ma_bn, ho_ten, so_dien_thoai FROM benhnhan WHERE...", $fontCode, $brushDark, 905, 568)
$g.DrawString("KẾT QUẢ TRẢ VỀ:", $fontBoldText, $brushTitle, 895, 595)
$g.DrawString("=> Record Set (Tập hợp bản ghi: 0 dòng, 1 dòng hoặc N dòng)", $fontCode, $brushBlue, 1020, 595)

# Record Set Table illustration (matching teacher's whiteboard table)
$tbX = 905
$tbY = 625
$tbW = 340
$g.FillRectangle($brushNavy, $tbX, $tbY, $tbW, 25)
$g.DrawString("ma_bn", $fontCode, $brushWhite, $tbX + 15, $tbY + 5)
$g.DrawString("ho_ten", $fontCode, $brushWhite, $tbX + 90, $tbY + 5)
$g.DrawString("so_dien_thoai", $fontCode, $brushWhite, $tbX + 210, $tbY + 5)

$rows = @(
    @("0", "1", "Nguyễn Văn An", "0987654321"),
    @("1", "2", "Trần Thị Hoa",  "0901234567"),
    @("2", "3", "Lê Văn Bình",   "0912345678"),
    @("...", "...", "...", "...")
)
$curY = $tbY + 25
foreach ($r in $rows) {
    $bgRow = if ($curY % 50 -eq 0) { [System.Drawing.Color]::White } else { [System.Drawing.Color]::FromArgb(241, 245, 249) }
    $g.FillRectangle((New-Object System.Drawing.SolidBrush($bgRow)), $tbX, $curY, $tbW, 20)
    $g.DrawRectangle($penGray, $tbX, $curY, $tbW, 20)
    $g.DrawString($r[1], $fontCodeSmall, $brushDark, $tbX + 15, $curY + 3)
    $g.DrawString($r[2], $fontCodeSmall, $brushDark, $tbX + 90, $curY + 3)
    $g.DrawString($r[3], $fontCodeSmall, $brushDark, $tbX + 210, $curY + 3)
    $curY += 20
}

# Fetch Assoc & Array illustration (Right side of Branch 2)
$g.DrawString("CƠ CHẾ BÓC TÁCH DỮ LIỆU TẠI PHP:", $fontBoldText, $brushOrange, 1265, 625)
$g.DrawString("1. Hàm lấy từng bản ghi:", $fontNormText, $brushDark, 1265, 650)
$g.DrawString('$row = mysqli_fetch_assoc($res);', $fontCode, $brushBlue, 1275, 672)

$g.DrawString("2. Chuyển thành Mảng kết hợp (Key => Value):", $fontNormText, $brushDark, 1265, 700)
$g.DrawString('$row = [', $fontCode, $brushDark, 1275, 722)
$g.DrawString('  "ma_bn" => 1,', $fontCode, $brushTeal, 1290, 740)
$g.DrawString('  "ho_ten" => "Nguyễn Văn An",', $fontCode, $brushTeal, 1290, 758)
$g.DrawString('  "phone" => "0987654321"', $fontCode, $brushTeal, 1290, 776)
$g.DrawString('];', $fontCode, $brushDark, 1275, 794)

$g.DrawString("3. Đổ ra giao diện HTML:", $fontNormText, $brushDark, 1265, 818)
$g.DrawString('echo "<td>" . $row["ho_ten"] . "</td>";', $fontCodeSmall, $brushGreen, 1275, 838)

# ========================================================
# KHỐI 5 (BÊN TRÁI DƯỚI): QUY TRÌNH 7 BƯỚC PHÁT TRIỂN CHỨC NĂNG
# ========================================================
Draw-Card 40 390 800 490 "QUY TRÌNH 7 BƯỚC PHÁT TRIỂN CHỨC NĂNG" ([System.Drawing.Color]::White) ([System.Drawing.Color]::FromArgb(13, 148, 136))

$steps = @(
    @("B1. KHÁCH HÀNG -> YÊU CẦU -> PHÂN TÍCH CHỨC NĂNG", 
      "Người dùng cần đăng ký, đặt lịch khám bệnh, xem hồ sơ bệnh án, xem đơn thuốc online."),
    @("B2. XÁC ĐỊNH 3 YẾU TỐ CỐT LÕI", 
      "- Tác nhân: Bệnh nhân, Bác sĩ, Admin`n- Thao tác dữ liệu (CRUD): Thêm (C), Xem (R), Sửa (U), Xóa (D)`n- Thông tin (Data) View: Giao diện Form nhập, Bảng lịch sử khám, Danh mục khoa phòng"),
    @("B3. XÁC ĐỊNH BẢNG (TABLE) & TRƯỜNG (FIELDS) TRONG CSDL", 
      "Ánh xạ chức năng sang 7 bảng: BENH_NHAN, BAC_SI, PHIEU_KHAM, DON_THUOC, HOA_DON, KHOA, LIEN_HE"),
    @("B4. KẾT NỐI CƠ SỞ DỮ LIỆU (CONNECT)", 
      "Gọi file connect.php sử dụng mysqli_connect() với host: localhost, db: ql_datlichkham"),
    @("B5. THỰC THI CÂU TRUY VẤN SQL (QUERY)", 
      "Chuẩn bị và thực thi Prepared Statement (SELECT kiểm tra trùng, INSERT hồ sơ, UPDATE...)"),
    @("B6. XỬ LÝ KẾT QUẢ (RESULT)", 
      "Nhận kết quả: Nếu là C/U/D -> nhận True/False; Nếu là R -> nhận RecordSet rồi fetch_assoc()"),
    @("B7. PHẢN HỒI GIAO DIỆN (RESPONSE -> HTML)", 
      "Render dữ liệu thành mã HTML/CSS gửi về trình duyệt, cập nhật Session Flash Message thông báo.")
)

$stepY = 438
$idx = 1
foreach ($s in $steps) {
    # Circle number badge
    $circleBrush = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(13, 148, 136))
    $g.FillEllipse($circleBrush, 55, $stepY, 22, 22)
    $sfNum = New-Object System.Drawing.StringFormat
    $sfNum.Alignment = [System.Drawing.StringAlignment]::Center
    $sfNum.LineAlignment = [System.Drawing.StringAlignment]::Center
    $g.DrawString($idx.ToString(), $fontBoldText, $brushWhite, (New-Object System.Drawing.RectangleF(55, $stepY, 22, 22)), $sfNum)

    $g.DrawString($s[0], $fontBoldText, $brushNavy, 85, $stepY + 2)
    
    # Detail
    $detailY = $stepY + 22
    $lines = $s[1] -split "`n"
    foreach ($l in $lines) {
        $g.DrawString($l, $fontNormText, $brushDark, 85, $detailY)
        $detailY += 17
    }
    
    $stepY = $detailY + 8
    $idx++
}

# Save images to project directories
$out1 = "C:\Users\LAPTOP77\Downloads\bv\MoHinh_HeThong_Web.png"
$out2 = "C:\xampp\htdocs\bv\MoHinh_HeThong_Web.png"
$out3 = "C:\Users\LAPTOP77\.gemini\antigravity\brain\25f22a49-f593-4811-b198-9311408b5669\MoHinh_HeThong_Web.png"

$bmp.Save($out1, [System.Drawing.Imaging.ImageFormat]::Png)
$bmp.Save($out2, [System.Drawing.Imaging.ImageFormat]::Png)
$bmp.Save($out3, [System.Drawing.Imaging.ImageFormat]::Png)

$g.Dispose()
$bmp.Dispose()

Write-Host "RENDER_SUCCESS"
