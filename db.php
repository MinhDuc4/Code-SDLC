<?php
// Thông số kết nối
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "food_shopping"; // Tên này phải khớp 100% với tên bạn vừa tạo ở Bước 1

// Tạo kết nối
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Kiểm tra kết nối (Dòng này giúp bạn biết chính xác nếu vẫn lỗi)
if (!$conn) {
    die("Kết nối database thất bại: " . mysqli_connect_error());
}

if (!session_id()) {
    session_start();
}
?>