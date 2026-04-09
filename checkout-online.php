<?php
session_start();

// 1. XÓA GIỎ HÀNG NGAY KHI VÀO TRANG
if (isset($_SESSION['cart'])) {
    unset($_SESSION['cart']);
}

// 2. LẤY TỔNG TIỀN (Truyền từ trang trước qua link: checkout-online.php?total=50000)
$total_amount = isset($_GET['total']) ? (int)$_GET['total'] : 0;
$account_no = "00800100204"; // Số tài khoản MB của Ducter
$account_name = "NGUYEN MINH DUC";
$bank_id = "MB"; // Mã ngân hàng Quân Đội
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh Toán MB Bank - Đức Food</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --mb-blue: #003092; --mb-red: #ee1d23; --text-main: #333; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Roboto', sans-serif; }
        body { background: #f0f2f5; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 20px; }

        .payment-card { background: white; padding: 30px; border-radius: 25px; box-shadow: 0 15px 35px rgba(0,0,0,0.1); text-align: center; max-width: 450px; width: 100%; border-top: 8px solid var(--mb-blue); }
        
        .logo-mb { width: 120px; margin-bottom: 20px; }
        
        .qr-wrapper { background: #fff; padding: 15px; border: 2px dashed #ddd; border-radius: 15px; display: inline-block; margin-bottom: 20px; }
        .qr-code { width: 260px; height: auto; display: block; }

        .info-box { background: #f8f9fa; padding: 20px; border-radius: 15px; text-align: left; margin-bottom: 25px; border: 1px solid #eee; }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 14px; color: #555; border-bottom: 1px solid #ececec; padding-bottom: 5px; }
        .info-row:last-child { border: none; }
        .info-row strong { color: #222; }
        .price-tag { color: var(--mb-red); font-weight: 800; font-size: 18px; }

        .btn-confirm { background: var(--mb-blue); color: white; border: none; padding: 15px 30px; border-radius: 50px; cursor: pointer; text-decoration: none; font-weight: bold; display: block; transition: 0.3s; font-size: 16px; }
        .btn-confirm:hover { background: #002570; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(0,48,146,0.3); }
    </style>
</head>
<body>

<div class="payment-card">
    <h2 style="margin-bottom: 10px; font-size: 20px;">Quét mã chuyển khoản</h2>
        <p style="color: #666; font-size: 13px; margin-bottom: 20px;">Quý khách vui lòng sử dụng ứng dụng MB Bank để quét mã QR bên dưới và hoàn tất thanh toán.</p>

    <div class="qr-wrapper">
        <img src="https://img.vietqr.io/image/<?php echo $bank_id; ?>-<?php echo $account_no; ?>-compact2.jpg?amount=<?php echo $total_amount; ?>&addInfo=Ducter%20thanh%20toan%20Duc%20Food&accountName=<?php echo urlencode($account_name); ?>" 
             alt="Mã QR MB Bank" class="qr-code">
    </div>

    <div class="info-box">
        <div class="info-row"><span>Chủ tài khoản:</span> <strong><?php echo $account_name; ?></strong></div>
        <div class="info-row"><span>Số tài khoản:</span> <strong><?php echo $account_no; ?></strong></div>
        <div class="info-row"><span>Nội dung:</span> <strong>Thanh toán đơn hàng Đức Food</strong></div>
        <div class="info-row"><span>Số tiền:</span> <strong class="price-tag"><?php echo number_format($total_amount, 0, ',', '.'); ?>đ</strong></div>
    </div>

    <a href="index.php" class="btn-confirm">TÔI ĐÃ CHUYỂN KHOẢN XONG</a>
    <a href="index.php" style="display:block; margin-top:15px; color:#999; font-size:12px; text-decoration:none;">Quay lại trang chủ</a>
</div>

</body>
</html>