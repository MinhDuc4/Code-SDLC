<?php
session_start();
$method = $_POST['payment_method'];
$name = $_POST['fullname'];

// Ở đây bạn viết code lưu đơn hàng vào Database (bảng orders)...

if ($method == "ONLINE") {
    // Nếu chọn thanh toán Online -> Dẫn sang trang QR
    header("Location: checkout-online.php");
} else {
    // Nếu chọn COD -> Báo thành công luôn
    echo "<script>
        alert('Cảm ơn $name! Đơn hàng đã được ghi nhận. Chúng tôi sẽ gọi xác nhận trong ít phút.');
        window.location.href = 'index.php';
    </script>";
    unset($_SESSION['cart']); // Xóa giỏ hàng sau khi đặt xong
}
?>