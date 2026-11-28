<?php
// BƯỚC 5: KẾT NỐI CƠ SỞ DỮ LIỆU
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ql_datlichkham";

// Tạo kết nối bằng mysqli
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if (!$conn) {
    die("Kết nối cơ sở dữ liệu thất bại: " . mysqli_connect_error());
}

// Thiết lập mã hóa utf8mb4 để hỗ trợ tiếng Việt có dấu
mysqli_set_charset($conn, "utf8mb4");
?>
