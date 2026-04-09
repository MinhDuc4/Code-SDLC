<?php
session_start(); 

$conn = mysqli_connect("localhost", "root", "", "food_shopping");
if (!$conn) { die("Kết nối thất bại: " . mysqli_connect_error()); }

// 1. Lấy dữ liệu từ Database
$sql = "SELECT * FROM products WHERE category = 'mon-chay'"; 
$result = mysqli_query($conn, $sql);

// 2. DANH SÁCH MÓN CHAY (Đã thêm ID để đặt hàng không lỗi)
$ds_mon_chay = [
    ['id' => 'c1', 'name' => 'Lẩu Nấm Thiên Nhiên', 'price' => 180000, 'image' => 'https://images.unsplash.com/photo-1547592166-23ac45744acd?w=500'],
    ['id' => 'c2', 'name' => 'Đậu Hũ Sốt Nấm Đông Cô', 'price' => 45000, 'image' => 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=500'],
    ['id' => 'c3', 'name' => 'Mì Quảng Chay Hội An', 'price' => 35000, 'image' => 'https://images.unsplash.com/photo-1582878826629-29b7ad1cdc43?w=500'],
    ['id' => 'c4', 'name' => 'Gỏi Ngó Sen Tôm Chay', 'price' => 55000, 'image' => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=500'],
    ['id' => 'c5', 'name' => 'Nấm Đùi Gà Kho Tiêu', 'price' => 45000, 'image' => 'https://images.unsplash.com/photo-1626074353765-517a681e40be?w=500'],
    ['id' => 'c6', 'name' => 'Salad Trái Cây Tươi', 'price' => 30000, 'image' => 'https://images.unsplash.com/photo-1519996529931-28324d5a630e?w=500']
];

// Tính tổng số lượng món trong giỏ để hiện lên icon
$cart_count = 0;
if(isset($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $item) {
        $cart_count += (isset($item['qty']) ? $item['qty'] : 0);
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đức Food - Thực Đơn Món Chay </title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary-color: #be1c1c; --text-main: #333; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Roboto', sans-serif; }
        body { background-color: #fff; color: var(--text-main); }
        header { border-bottom: 1px solid #eee; padding: 15px 0; }
        .container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }
        .header-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; }
        .logo h1 { color: var(--primary-color); font-size: 24px; text-transform: uppercase; }
        .logo span { color: #333; font-weight: 300; }
        .search-box { flex: 1; margin: 0 50px; }
        .search-box input { width: 100%; padding: 8px 15px; border: 1px solid #ddd; border-radius: 20px; background: #f9f9f9; outline: none; }
        
        /* Giỏ hàng icon */
        .cart-status { position: relative; color: var(--primary-color); text-decoration: none; font-size: 20px; margin-right: 15px; }
        .cart-badge { position: absolute; top: -10px; right: -10px; background: #333; color: #fff; font-size: 10px; padding: 2px 6px; border-radius: 50%; }

        .user-action { font-size: 14px; color: #666; display: flex; align-items: center; gap: 8px; }
        .user-name { font-weight: 700; color: var(--primary-color); }
        .logout-link { text-decoration: none; color: #999; font-size: 12px; transition: 0.3s; }
        .logout-link:hover { color: #d32f2f; }

        nav { display: flex; justify-content: center; border-top: 1px solid #eee; padding-top: 10px; }
        nav a { text-decoration: none; color: #555; font-weight: 500; font-size: 13px; margin: 0 15px; text-transform: uppercase; }
        nav a:hover, nav a.active { color: var(--primary-color); }
        nav a.active { border-bottom: 2px solid var(--primary-color); padding-bottom: 5px; }

        .section-title { text-align: center; margin: 40px 0; }
        .section-title h2 { font-size: 20px; text-transform: uppercase; display: inline-block; padding-bottom: 5px; border-bottom: 2px solid var(--primary-color); }
        
        .food-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 50px; }
        .food-card { background: #fff; border: 1px solid #eee; border-radius: 8px; overflow: hidden; text-align: center; transition: 0.3s; padding-bottom: 15px; }
        .food-card:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.1); transform: translateY(-3px); }
        .img-box { width: 100%; height: 200px; overflow: hidden; }
        .img-box img { width: 100%; height: 100%; object-fit: cover; }
        .food-info { padding: 15px; }
        .food-info h3 { font-size: 15px; margin-bottom: 10px; color: #444; height: 40px; overflow: hidden; }
        .price { color: var(--primary-color); font-weight: 700; font-size: 16px; margin-bottom: 15px; }
        .btn-order { background: var(--primary-color); color: #fff; border: none; padding: 8px 20px; border-radius: 20px; font-size: 12px; cursor: pointer; text-transform: uppercase; display: inline-flex; align-items: center; gap: 8px; width: 100%; justify-content: center; }
    </style>
</head>
<body>

<header>
    <div class="container">
        <div class="header-top">
            <div class="logo"><h1>Đức<span> Food</span></h1></div>
            <div class="search-box"><input type="text" placeholder="Tìm kiếm món chay thanh tịnh..."></div>
            <div class="user-action">
                <a href="cart.php" class="cart-status">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <?php if($cart_count > 0): ?>
                        <span class="cart-badge"><?php echo $cart_count; ?></span>
                    <?php endif; ?>
                </a>

                <i class="fa-regular fa-circle-user"></i> 
                Chào, <span class="user-name"><?php echo isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']) : 'Ducter'; ?></span>
                <a href="logout.php" class="logout-link">(Thoát)</a>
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
    <div class="section-title"><h2>Thực đơn món chay của chúng tôi</h2></div>
    <div class="food-grid">
        <?php 
        if(mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                render_card($row);
            }
        } else {
            foreach($ds_mon_chay as $mon) {
                render_card($mon);
            }
        }

        function render_card($data) { ?>
            <div class="food-card">
                <div class="img-box">
                    <img src="<?php echo htmlspecialchars($data['image']); ?>" alt="Food">
                </div>
                <div class="food-info">
                    <h3><?php echo htmlspecialchars($data['name']); ?></h3>
                    <p class="price"><?php echo number_format($data['price'], 0, ',', '.'); ?> đ</p>
                    
                    <form action="add-to-cart.php" method="POST">
                        <input type="hidden" name="id" value="<?php echo (isset($data['id']) ? $data['id'] : $data['name']); ?>">
                        <input type="hidden" name="name" value="<?php echo htmlspecialchars($data['name']); ?>">
                        <input type="hidden" name="price" value="<?php echo $data['price']; ?>">
                        <input type="hidden" name="image" value="<?php echo $data['image']; ?>">
                        <button type="submit" class="btn-order">
                            <i class="fa-solid fa-leaf"></i> ĐẶT MÓN
                        </button>
                    </form>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>