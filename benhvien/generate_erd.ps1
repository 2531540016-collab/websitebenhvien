Add-Type -AssemblyName System.Drawing

$width = 1520
$height = 760
$bmp = New-Object System.Drawing.Bitmap($width, $height)
$g = [System.Drawing.Graphics]::FromImage($bmp)
$g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
$g.TextRenderingHint = [System.Drawing.Text.TextRenderingHint]::ClearTypeGridFit

# Background
$bgBrush = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(248, 250, 252))
$g.FillRectangle($bgBrush, 0, 0, $width, $height)

# Fonts
$fontTitle = New-Object System.Drawing.Font("Segoe UI", 20, [System.Drawing.FontStyle]::Bold)
$fontBadge = New-Object System.Drawing.Font("Segoe UI", 10, [System.Drawing.FontStyle]::Bold)
$fontHeader = New-Object System.Drawing.Font("Segoe UI", 11, [System.Drawing.FontStyle]::Bold)
$fontFieldKey = New-Object System.Drawing.Font("Consolas", 9, [System.Drawing.FontStyle]::Bold)
$fontFieldName = New-Object System.Drawing.Font("Consolas", 9, [System.Drawing.FontStyle]::Bold)
$fontFieldType = New-Object System.Drawing.Font("Consolas", 8.5, [System.Drawing.FontStyle]::Regular)
$fontCardinality = New-Object System.Drawing.Font("Segoe UI", 11, [System.Drawing.FontStyle]::Bold)

# Colors
$brushTitle = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(15, 23, 42))
$brushWhite = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::White)
$brushPK = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(234, 88, 12))
$brushFK = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(2, 132, 199))
$brushUQ = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(147, 51, 234))
$brushField = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(30, 41, 59))
$brushType = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(100, 116, 139))
$penLine = New-Object System.Drawing.Pen([System.Drawing.Color]::FromArgb(100, 116, 139), 2)

# Top Badge: CO SO DU LIEU MYSQL
$badgeBrush = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(234, 88, 12))
$g.FillRectangle($badgeBrush, 40, 25, 210, 30)
$g.DrawString("CO SO DU LIEU MYSQL", $fontBadge, $brushWhite, 55, 31)

# Title: BIEU DO ERD CUA HE THONG
$g.DrawString("Bieu do ERD cua he thong", $fontTitle, $brushTitle, 40, 65)

# Function to draw table
function Draw-EntityTable {
    param(
        $x, $y, $w, $h,
        $title,
        $headerColor,
        $fields
    )
    $borderPen = New-Object System.Drawing.Pen($headerColor, 1.5)
    $headerBrush = New-Object System.Drawing.SolidBrush($headerColor)
    $bodyBrush = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::White)

    # Box shadow
    $shadowBrush = New-Object System.Drawing.SolidBrush([System.Drawing.Color]::FromArgb(18, 0, 0, 0))
    $g.FillRectangle($shadowBrush, $x + 2, $y + 2, $w, $h)

    # Main box
    $g.FillRectangle($bodyBrush, $x, $y, $w, $h)
    $g.DrawRectangle($borderPen, $x, $y, $w, $h)

    # Header
    $headerHeight = 32
    $g.FillRectangle($headerBrush, $x, $y, $w, $headerHeight)
    
    $sf = New-Object System.Drawing.StringFormat
    $sf.Alignment = [System.Drawing.StringAlignment]::Center
    $sf.LineAlignment = [System.Drawing.StringAlignment]::Center
    $headerRect = New-Object System.Drawing.RectangleF($x, $y, $w, $headerHeight)
    $g.DrawString($title, $fontHeader, $brushWhite, $headerRect, $sf)

    # Fields
    $rowY = $y + $headerHeight + 8
    foreach ($f in $fields) {
        $k = $f[0]
        $n = $f[1]
        $t = $f[2]

        if ($k -eq 'PK') {
            $g.DrawString('PK', $fontFieldKey, $brushPK, $x + 10, $rowY)
        } elseif ($k -eq 'FK') {
            $g.DrawString('FK', $fontFieldKey, $brushFK, $x + 10, $rowY)
        } elseif ($k -eq 'UQ') {
            $g.DrawString('UQ', $fontFieldKey, $brushUQ, $x + 10, $rowY)
        }

        $g.DrawString($n, $fontFieldName, $brushField, $x + 36, $rowY)
        
        $nameSize = $g.MeasureString($n, $fontFieldName)
        $g.DrawString($t, $fontFieldType, $brushType, $x + 36 + $nameSize.Width + 2, $rowY + 0.5)

        $rowY += 19
    }
}

# 1. KHOA (Teal)
$fieldsKhoa = @(
    @('PK', 'ma_khoa', 'INT'),
    @('',   'ten_khoa', 'VARCHAR(100)'),
    @('',   'mo_ta', 'VARCHAR(255)'),
    @('',   'vi_tri', 'VARCHAR(50)'),
    @('',   'phong', 'VARCHAR(20)'),
    @('',   'icon', 'VARCHAR(40)')
)
Draw-EntityTable 40 120 230 170 'KHOA' ([System.Drawing.Color]::FromArgb(13, 148, 136)) $fieldsKhoa

# 2. BAC_SI (Teal)
$fieldsBacSi = @(
    @('PK', 'ma_bs', 'INT'),
    @('',   'ho_ten', 'VARCHAR(100)'),
    @('FK', 'ma_khoa', 'INT'),
    @('',   'so_dien_thoai', 'VARCHAR(15)'),
    @('',   'email', 'VARCHAR(100)'),
    @('',   'gioi_thieu', 'VARCHAR(500)'),
    @('',   'trang_thai', 'ENUM')
)
Draw-EntityTable 320 120 250 190 'BAC_SI' ([System.Drawing.Color]::FromArgb(13, 148, 136)) $fieldsBacSi

# 3. PHIEU_KHAM (Navy)
$fieldsPhieuKham = @(
    @('PK', 'ma_pk', 'INT'),
    @('FK', 'ma_bn', 'INT'),
    @('FK', 'ma_bs', 'INT'),
    @('',   'ngay_kham', 'DATETIME'),
    @('',   'trieu_chung', 'VARCHAR(255)'),
    @('',   'chan_doan', 'VARCHAR(255)'),
    @('',   'trang_thai', 'ENUM'),
    @('',   'ngay_tao', 'DATETIME')
)
Draw-EntityTable 620 120 260 210 'PHIEU_KHAM' ([System.Drawing.Color]::FromArgb(15, 23, 42)) $fieldsPhieuKham

# 4. BENH_NHAN (Teal)
$fieldsBenhNhan = @(
    @('PK', 'ma_bn', 'INT'),
    @('',   'ho_ten', 'VARCHAR(100)'),
    @('',   'ngay_sinh', 'DATE'),
    @('',   'gioi_tinh', 'ENUM'),
    @('UQ', 'so_dien_thoai', 'VARCHAR(15)'),
    @('UQ', 'email', 'VARCHAR(100)'),
    @('',   'mat_khau', 'VARCHAR(255)'),
    @('',   'dia_chi', 'VARCHAR(200)'),
    @('',   'so_bhyt', 'VARCHAR(20)'),
    @('',   'ngay_tao', 'DATETIME')
)
Draw-EntityTable 930 120 250 245 'BENH_NHAN' ([System.Drawing.Color]::FromArgb(13, 148, 136)) $fieldsBenhNhan

# ROW 2: LIEN_HE (Slate), HOA_DON (Sky Blue), DON_THUOC (Sky Blue)
# 5. LIEN_HE (Slate)
$fieldsLienHe = @(
    @('PK', 'ma_lh', 'INT'),
    @('',   'ho_ten', 'VARCHAR(100)'),
    @('',   'so_dien_thoai', 'VARCHAR(15)'),
    @('',   'email', 'VARCHAR(100)'),
    @('',   'chu_de', 'VARCHAR(60)'),
    @('',   'noi_dung', 'TEXT'),
    @('',   'ngay_tao', 'DATETIME')
)
Draw-EntityTable 120 450 240 190 'LIEN_HE' ([System.Drawing.Color]::FromArgb(71, 85, 105)) $fieldsLienHe

# 6. HOA_DON (Sky Blue)
$fieldsHoaDon = @(
    @('PK', 'ma_hd', 'INT'),
    @('FK', 'ma_pk', 'INT'),
    @('',   'ngay_lap', 'DATE'),
    @('',   'tong_tien', 'DECIMAL(12,2)'),
    @('',   'hinh_thuc_tt', 'VARCHAR(30)'),
    @('',   'trang_thai', 'VARCHAR(20)')
)
Draw-EntityTable 480 450 240 170 'HOA_DON' ([System.Drawing.Color]::FromArgb(2, 132, 199)) $fieldsHoaDon

# 7. DON_THUOC (Sky Blue)
$fieldsDonThuoc = @(
    @('PK', 'ma_dt', 'INT'),
    @('FK', 'ma_pk', 'INT'),
    @('',   'ten_thuoc', 'VARCHAR(100)'),
    @('',   'so_luong', 'INT'),
    @('',   'lieu_dung', 'VARCHAR(150)'),
    @('',   'don_gia', 'DECIMAL(10,2)')
)
Draw-EntityTable 780 450 240 170 'DON_THUOC' ([System.Drawing.Color]::FromArgb(2, 132, 199)) $fieldsDonThuoc

# ----------------- RELATIONSHIP LINES -----------------
# 1. KHOA (1) ----- (N) BAC_SI
$g.DrawLine($penLine, 270, 180, 320, 180)
$g.DrawString('1', $fontCardinality, $brushField, 275, 158)
$g.DrawString('N', $fontCardinality, $brushField, 302, 158)

# 2. BAC_SI (1) ----- (N) PHIEU_KHAM
$g.DrawLine($penLine, 570, 180, 620, 180)
$g.DrawString('1', $fontCardinality, $brushField, 575, 158)
$g.DrawString('N', $fontCardinality, $brushField, 602, 158)

# 3. PHIEU_KHAM (N) ----- (1) BENH_NHAN
$g.DrawLine($penLine, 880, 180, 930, 180)
$g.DrawString('N', $fontCardinality, $brushField, 885, 158)
$g.DrawString('1', $fontCardinality, $brushField, 912, 158)

# 4. PHIEU_KHAM (1) ----- (1) HOA_DON
$p1 = [System.Drawing.Point]::new(700, 330)
$p2 = [System.Drawing.Point]::new(700, 390)
$p3 = [System.Drawing.Point]::new(600, 390)
$p4 = [System.Drawing.Point]::new(600, 450)
[System.Drawing.Point[]]$ptsHoaDon = @($p1, $p2, $p3, $p4)
$g.DrawLines($penLine, $ptsHoaDon)
$g.DrawString('1', $fontCardinality, $brushField, 706, 338)
$g.DrawString('1', $fontCardinality, $brushField, 606, 424)

# 5. PHIEU_KHAM (1) ----- (N) DON_THUOC
$q1 = [System.Drawing.Point]::new(800, 330)
$q2 = [System.Drawing.Point]::new(800, 390)
$q3 = [System.Drawing.Point]::new(900, 390)
$q4 = [System.Drawing.Point]::new(900, 450)
[System.Drawing.Point[]]$ptsDonThuoc = @($q1, $q2, $q3, $q4)
$g.DrawLines($penLine, $ptsDonThuoc)
$g.DrawString('1', $fontCardinality, $brushField, 782, 338)
$g.DrawString('N', $fontCardinality, $brushField, 906, 424)

# Save images
$out1 = 'C:\Users\LAPTOP77\Downloads\bv\ERD_HeThong_Moi.png'
$out2 = 'C:\xampp\htdocs\bv\ERD_HeThong_Moi.png'
$out3 = 'C:\Users\LAPTOP77\.gemini\antigravity\brain\25f22a49-f593-4811-b198-9311408b5669\ERD_HeThong_Moi.png'

$bmp.Save($out1, [System.Drawing.Imaging.ImageFormat]::Png)
$bmp.Save($out2, [System.Drawing.Imaging.ImageFormat]::Png)
$bmp.Save($out3, [System.Drawing.Imaging.ImageFormat]::Png)

$g.Dispose()
$bmp.Dispose()

Write-Host 'RENDER_ERD_SUCCESS'
