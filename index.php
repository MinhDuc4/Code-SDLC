<?php
session_start(); 

$conn = mysqli_connect("localhost", "root", "", "food_shopping");
if (!$conn) { die("Kết nối thất bại: " . mysqli_connect_error()); }

$sql = "SELECT * FROM products LIMIT 3"; 
$result = mysqli_query($conn, $sql);

$total_items = 0;
if(isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $item) {
        if (isset($item['qty'])) {
            $total_items += $item['qty'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đức Food - Khám Phá Thực Đơn</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #be1e2d;
            --bg-light: #f4f4f4;
            --text-main: #333;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Roboto', sans-serif; }
        body { background-color: #fff; color: var(--text-main); }

        header { border-bottom: 1px solid #eee; padding: 15px 0; }
        .container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }
        
        .header-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .logo h1 { color: var(--primary-color); font-size: 24px; text-transform: uppercase; }
        .logo span { color: #333; font-weight: 300; }
        
        .search-box { flex: 1; margin: 0 50px; position: relative; }
        .search-box input { width: 100%; padding: 8px 15px; border: 1px solid #ddd; border-radius: 20px; background: #f9f9f9; }

        .user-action { font-size: 14px; color: #666; display: flex; align-items: center; gap: 15px; }
        .user-name { font-weight: 700; color: var(--primary-color); }
        .logout-btn { text-decoration: none; color: #999; font-size: 12px; margin-left: 5px; }
        .logout-btn:hover { color: var(--primary-color); }
        .login-link { text-decoration: none; color: #666; }
        
        .cart-status { position: relative; color: var(--primary-color); text-decoration: none; font-size: 18px; }
        .cart-badge { position: absolute; top: -10px; right: -10px; background: #333; color: #fff; font-size: 10px; padding: 2px 5px; border-radius: 50%; }

        nav { display: flex; justify-content: center; border-top: 1px solid #eee; padding-top: 10px; }
        nav a { text-decoration: none; color: #555; font-weight: 500; font-size: 13px; margin: 0 15px; text-transform: uppercase; }
        nav a:hover { color: var(--primary-color); }

        .section-title { text-align: center; margin: 40px 0; position: relative; }
        .section-title h2 { font-size: 20px; text-transform: uppercase; display: inline-block; padding-bottom: 5px; border-bottom: 2px solid var(--primary-color); }

        .food-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 50px; }

        .food-card { 
            background: #fff; border: 1px solid #eee; border-radius: 8px; overflow: hidden; 
            text-align: center; transition: 0.3s; padding-bottom: 15px;
        }
        .food-card:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.1); transform: translateY(-5px); }

        .img-box { width: 100%; height: 200px; overflow: hidden; background: #f9f9f9; }
        .img-box img { width: 100%; height: 100%; object-fit: cover; transition: 0.5s; }
        .food-card:hover img { transform: scale(1.05); }

        .food-info { padding: 15px; }
        .food-info h3 { font-size: 15px; margin-bottom: 10px; color: #444; font-weight: 500; }
        .price { color: var(--primary-color); font-weight: 700; font-size: 16px; margin-bottom: 15px; }

        .btn-order { 
            background: var(--primary-color); color: #fff; border: none; padding: 8px 20px; 
            border-radius: 20px; font-size: 12px; cursor: pointer; text-transform: uppercase;
            display: inline-flex; align-items: center; gap: 8px; width: 100%; justify-content: center;
        }
        .btn-order:hover { background: #961521; }

        /* Testimonials */
        .testimonials { background: #fdfdfd; padding: 60px 0; border-top: 1px solid #eee; margin-top: 40px; }
        .testimonial-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; margin-top: 30px; }
        .testimonial-card { background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); text-align: center; border: 1px solid #f0f0f0; }
        .testimonial-card img { width: 65px; height: 65px; border-radius: 50%; object-fit: cover; margin-bottom: 10px; border: 2px solid var(--primary-color); }
        .stars { color: #f1c40f; margin-bottom: 10px; font-size: 12px; }
        
        footer { background: #222; color: #fff; padding: 40px 0; margin-top: 50px; }
        .footer-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 40px; }
        .footer-col h3 { color: var(--primary-color); margin-bottom: 20px; font-size: 18px; text-transform: uppercase; }
        .footer-col p, .footer-col li { color: #aaa; font-size: 14px; line-height: 1.8; list-style: none; }
        .footer-col i { color: var(--primary-color); margin-right: 10px; }

        /* Modal Style */
        #orderModal { display:none; position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.6); align-items: center; justify-content: center; backdrop-filter: blur(3px); }
        .modal-content { background: white; padding: 35px; border-radius: 20px; text-align: center; width: 90%; max-width: 450px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        .modal-btn { padding: 15px; border: 2px solid #ddd; border-radius: 12px; background: #fff; cursor: pointer; transition: 0.3s; text-decoration: none; display: block; }
        .modal-btn:hover { border-color: var(--primary-color); background: #fff5f5; }

        @media (max-width: 768px) {
            .food-grid, .footer-grid, .testimonial-grid { grid-template-columns: 1fr; }
            .search-box { display: none; }
        }
    </style>
</head>
<body>

<header>
    <div class="container">
        <div class="header-top">
            <div class="logo"><h1>Đức<span> Food</span></h1></div>
            <div class="search-box">
                <input type="text" placeholder="Tìm kiếm món ăn...">
            </div>
            
            <div class="user-action">
                <a href="cart.php" class="cart-status">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span class="cart-badge"><?php echo $total_items; ?></span>
                </a>

                <?php if(isset($_SESSION['user'])): ?>
                    <i class="fa-regular fa-circle-user"></i> 
                    Chào, <span class="user-name"><?php echo htmlspecialchars($_SESSION['user']); ?></span>
                    <a href="logout.php" class="logout-btn">(Thoát)</a>
                <?php else: ?>
                    <a href="login.php" class="login-link">
                        <i class="fa-regular fa-user"></i> Đăng nhập
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <nav>
            <a href="index.php">TRANG CHỦ</a>
            <a href="mon-man.php">MÓN MẶN</a>
            <a href="mon-chay.php">MÓN CHAY</a>
            <a href="nuoc-uong.php">NƯỚC UỐNG</a>
            <a href="contact.php">LIÊN HỆ</a> 
        </nav>
    </div>
</header>

<div class="container">
    <div class="section-title">
        <h2>Khám phá thực đơn của chúng tôi</h2>
    </div>

    <div class="food-grid">
        <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <div class="food-card">
                    <div class="img-box">
                        <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="Sản phẩm">
                    </div>
                    <div class="food-info">
                        <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                        <p class="price"><?php echo number_format($row['price'], 0, ',', '.'); ?> đ</p>
                        
                        <form action="add-to-cart.php" method="POST" class="order-form">
                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                            <input type="hidden" name="name" value="<?php echo htmlspecialchars($row['name']); ?>">
                            <input type="hidden" name="price" value="<?php echo $row['price']; ?>">
                            <input type="hidden" name="image" value="<?php echo $row['image']; ?>">
                            <button type="submit" class="btn-order">
                                <i class="fa-solid fa-cart-shopping"></i> ĐẶT MÓN
                            </button>
                        </form>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align: center; width: 100%;">Hiện chưa có món ăn nào.</p>
        <?php endif; ?>
    </div>
</div>

<section class="testimonials">
    <div class="container">
        <div class="section-title"><h2>Khách hàng nói gì về Đức Food</h2></div>
        
        <div class="testimonial-grid">
            <?php
            $res_rev = mysqli_query($conn, "SELECT * FROM reviews ORDER BY id DESC LIMIT 3");
            if($res_rev && mysqli_num_rows($res_rev) > 0):
                while($rev = mysqli_fetch_assoc($res_rev)): ?>
                    <div class="testimonial-card">
                        <img src="<?php echo htmlspecialchars($rev['image_url']); ?>" alt="User">
                        <div class="stars">
                            <?php for($i=1; $i<=$rev['rating']; $i++) echo '<i class="fas fa-star"></i>'; ?>
                        </div>
                        <p style="font-weight:bold; color:var(--primary-color); font-size:13px;">Món: <?php echo htmlspecialchars($rev['product_name'] ?? 'Đang cập nhật'); ?></p>
                        <p>"<?php echo htmlspecialchars($rev['content']); ?>"</p>
                        <h4><?php echo htmlspecialchars($rev['name']); ?></h4>
                    </div>
                <?php endwhile;
            else: ?>
                <p style="text-align:center; width:100%;">Chưa có đánh giá nào.</p>
            <?php endif; ?>
        </div>

        <hr style="margin: 50px 0; border: 0; border-top: 1px dashed #ddd;">

        <div class="add-review-form" style="max-width: 700px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #eee;">
            <h3 style="text-align: center; color: var(--primary-color); margin-bottom: 20px; text-transform: uppercase; font-size: 18px;">Gửi đánh giá của bạn</h3>
            <form action="send-feedback.php" method="POST">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                    <input type="text" name="name" placeholder="Tên của bạn" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <input type="text" name="product_name" placeholder="Tên món ăn đã mua" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                </div>
                <div style="margin-bottom: 15px;">
                    <select name="rating" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                        <option value="5">⭐⭐⭐⭐⭐ Rất ngon</option>
                        <option value="4">⭐⭐⭐⭐ Tốt</option>
                        <option value="3">⭐⭐⭐ Bình thường</option>
                        <option value="2">⭐⭐ Kém</option>
                        <option value="1">⭐ Tệ</option>
                    </select>
                </div>
                <textarea name="content" rows="3" placeholder="Chia sẻ cảm nhận..." required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin-bottom: 15px; resize: none;"></textarea>
                <input type="text" name="image_url" placeholder="Link ảnh minh họa (nếu có)" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; margin-bottom: 20px;">
                <button type="submit" style="background: var(--primary-color); color: white; border: none; padding: 12px; width: 100%; border-radius: 25px; font-weight: bold; cursor: pointer; text-transform: uppercase;">Gửi đánh giá ngay</button>
            </form>
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <h3>VỀ ĐỨC FOOD</h3>
                <p>Hương vị truyền thống, phục vụ tận tâm. Chúng tôi cam kết mang đến cho bạn những bữa ăn ngon sạch và nhanh chóng nhất.</p>
            </div>
            <div class="footer-col">
                <h3>THÔNG TIN LIÊN HỆ</h3>
                <ul>
                    <li><i class="fa-solid fa-location-dot"></i> Nam Từ Liêm, Hà Nội</li>
                    <li><i class="fa-solid fa-phone"></i> Hotline: 0383 070 847</li>
                    <li><i class="fa-solid fa-envelope"></i> Email: minhduc812004@gmail.com</li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>THEO DÕI ĐỨC FOOD</h3>
                <div style="font-size: 24px; display: flex; gap: 20px;">
                    <a href="#" style="color: #fff;"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#" style="color: #fff;"><i class="fa-brands fa-zalo"></i></a>
                    <a href="#" style="color: #fff;"><i class="fa-brands fa-tiktok"></i></a>
                </div>
                <p style="margin-top: 20px; font-size: 12px; color: #666;">&copy; 2026 Duc Food. Thiết kế bởi Duc Food.</p>
            </div>
        </div>
    </div>
</footer>

<div id="orderModal">
    <div class="modal-content">
        <div style="color: var(--primary-color); font-size: 45px; margin-bottom: 15px;"><i class="fa-solid fa-cart-arrow-down"></i></div>
        <h2 style="margin-bottom: 10px; font-size: 22px;">Xác nhận đơn hàng</h2>
        <p style="color: #777; margin-bottom: 25px;">Món ăn đã được thêm! Ducter muốn chọn kiểu nào?</p>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <button onclick="orderSuccess()" class="modal-btn">
                <i class="fa-solid fa-truck-fast" style="color: #28a745; font-size: 20px; display: block; margin-bottom: 8px;"></i>
                <span style="font-weight: bold; color: #28a745;">Đặt thành công</span>
                <small style="display: block; font-size: 10px; color: #999;">Nhận hàng trả tiền</small>
            </button>
            <a href="checkout-online.php" class="modal-btn">
                <i class="fa-solid fa-credit-card" style="color: #007bff; font-size: 20px; display: block; margin-bottom: 8px;"></i>
                <span style="font-weight: bold; color: #007bff;">Thanh toán luôn</span>
                <small style="display: block; font-size: 10px; color: #999;">Chuyển khoản / QR</small>
            </a>
        </div>
        <button onclick="closeModal()" style="margin-top: 20px; background: none; border: none; color: #bbb; cursor: pointer; font-size: 13px;">Mua tiếp</button>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('.order-form').submit(function(e) {
        e.preventDefault();
        var formData = $(this).serialize();
        $.ajax({
            url: 'add-to-cart.php', // File này phải thực hiện lưu session giỏ hàng
            type: 'POST',
            data: formData,
            success: function() {
                // Hiện Modal thông báo đã thêm thành công
                $('#orderModal').css('display', 'flex');
                
                // Cập nhật số lượng trên icon giỏ hàng (Badge)
                var badge = $('.cart-badge');
                var currentQty = parseInt(badge.text()) || 0;
                badge.text(currentQty + 1);
            }
        });
    });
});

// Thêm hàm này để khi khách nhấn nút trong Modal sẽ đi tới giỏ hàng
function goToCart() {
    window.location.href = 'cart.php';
}
        });
    });
});

// Hàm khi nhấn nút "Xác nhận/Tiếp tục" trong Modal
function goToCart() {
    window.location.href = 'cart.php'; // Chuyển hướng sang trang nhập thông tin
}

function closeModal() { $('#orderModal').hide(); }
</script>

</body>
</html>