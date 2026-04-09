<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "food_shopping");
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$total = 0;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ Hàng - Đức Food</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Roboto', sans-serif; background: #f9f9f9; padding: 20px; }
        .checkout-container { max-width: 800px; margin: 0 auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        h2 { color: #be1e2d; border-bottom: 2px solid #be1e2d; padding-bottom: 10px; margin-bottom: 20px; }
        .cart-item { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; }
        .info-form { margin-top: 30px; display: grid; gap: 15px; }
        input, textarea, select { padding: 12px; border: 1px solid #ddd; border-radius: 8px; width: 100%; }
        .method-choice { display: flex; gap: 20px; margin-top: 10px; }
        .method-item { flex: 1; text-align: center; border: 2px solid #eee; padding: 15px; border-radius: 10px; cursor: pointer; }
        .method-item input { display: none; }
        .method-item:has(input:checked) { border-color: #be1e2d; background: #fff5f5; }
        .btn-submit { background: #be1e2d; color: white; border: none; padding: 15px; border-radius: 30px; font-weight: bold; cursor: pointer; font-size: 16px; margin-top: 20px; }
    </style>
</head>
<body>

<div class="checkout-container">
    <h2><i class="fa-solid fa-basket-shopping"></i> Giỏ hàng của bạn</h2>
    
    <?php if(!empty($cart)): ?>
        <?php foreach($cart as $id => $item): 
            $subtotal = $item['price'] * $item['qty'];
            $total += $subtotal;
        ?>
            <div class="cart-item">
                <span><strong><?php echo $item['name']; ?></strong> (x<?php echo $item['qty']; ?>)</span>
                <span><?php echo number_format($subtotal, 0, ',', '.'); ?>đ</span>
            </div>
        <?php endforeach; ?>
        <h3 style="text-align: right; margin-top: 15px; color: #be1e2d;">Tổng cộng: <?php echo number_format($total, 0, ',', '.'); ?>đ</h3>

        <form action="process-order.php" method="POST" class="info-form">
            <h3>Thông tin giao hàng</h3>
            <input type="text" name="fullname" placeholder="Họ và tên của khách hàng" required>
            <input type="tel" name="phone" placeholder="Số điện thoại" required>
            <textarea name="address" rows="2" placeholder="Địa chỉ giao hàng chính xác" required></textarea>

            <h3>Kiểu thanh toán</h3>
            <div class="method-choice">
                <label class="method-item">
                    <input type="radio" name="payment_method" value="COD" checked>
                    <i class="fa-solid fa-money-bill-wave"></i><br>Trả tiền mặt (COD)
                </label>
                <label class="method-item">
                    <input type="radio" name="payment_method" value="ONLINE">
                    <i class="fa-solid fa-credit-card"></i><br>Chuyển khoản / QR
                </label>
            </div>

            <button type="submit" class="btn-submit">BẮT ĐẦU ĐẶT HÀNG</button>
        </form>

    <?php else: ?>
        <p style="text-align: center;">Giỏ hàng trống trơn. <a href="index.php">Quay lại mua sắm</a></p>
    <?php endif; ?>
</div>

</body>
</html>