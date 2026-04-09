<?php 
session_start(); 

$conn = mysqli_connect("localhost", "root", "", "food_shopping");
if (!$conn) { die("Kết nối thất bại: " . mysqli_connect_error()); }

// 1. Lấy dữ liệu từ Database
$sql = "SELECT * FROM products WHERE category = 'mon-man'"; 
$result = mysqli_query($conn, $sql);

// 2. DỮ LIỆU MẪU (Bổ sung thêm trường 'id' để hệ thống nhận diện được món)
$ds_mon_man = [
    ['id' => 'm1', 'name' => 'Burger Bò Phô Mai Đặc Biệt', 'price' => 55000, 'image' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=500'],
    ['id' => 'm2', 'name' => 'Pizza Hải Sản Viền Phô Mai', 'price' => 120000, 'image' => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=500'],
    ['id' => 'm3', 'name' => 'Cơm Gà Xối Mỡ Giòn Rụm', 'price' => 45000, 'image' => 'https://images.unsplash.com/photo-1598515214211-89d3c73ae83b?w=500'],
    ['id' => 'm4', 'name' => 'Mì Ý Sốt Bò Bằm', 'price' => 65000, 'image' => 'https://images.unsplash.com/photo-1551183053-bf91a1d81141?w=500'],
    ['id' => 'm5', 'name' => 'Sườn Nướng BBQ', 'price' => 150000, 'image' => 'https://images.unsplash.com/photo-1544025162-d76694265947?w=500'],
    ['id' => 'm6', 'name' => 'Gà Rán KFC (2 miếng)', 'price' => 79000, 'image' => 'https://images.unsplash.com/photo-1562967914-608f82629710?w=500']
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
    <title>Đức Food - Món Mặn</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary-color: #be1e2d; --text-main: #333; }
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
        .logout-btn { text-decoration: none; color: #999; font-size: 12px; margin-left: 5px; }

        nav { display: flex; justify-content: center; border-top: 1px solid #eee; padding-top: 10px; }
        nav a { text-decoration: none; color: #555; font-weight: 500; font-size: 13px; margin: 0 15px; text-transform: uppercase; padding-bottom: 5px; }
        nav a:hover, nav a.active { color: var(--primary-color); }
        nav a.active { border-bottom: 2px solid var(--primary-color); }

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
        .btn-order:hover { background: #961521; }
    </style>
</head>
<body>

<header>
    <div class="container">
        <div class="header-top">
            <div class="logo"><h1>Đức<span> Food</span></h1></div>
            <div class="search-box"><input type="text" placeholder="Tìm kiếm món mặn..."></div>
            <div class="user-action">
                <a href="cart.php" class="cart-status">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <?php if($cart_count > 0): ?>
                        <span class="cart-badge"><?php echo $cart_count; ?></span>
                    <?php endif; ?>
                </a>

                <?php if(isset($_SESSION['user'])): ?>
                    <i class="fa-regular fa-circle-user"></i> 
                    Chào, <span class="user-name"><?php echo htmlspecialchars($_SESSION['user']); ?></span>
                    <a href="logout.php" class="logout-btn">(Thoát)</a>
                <?php else: ?>
                    <a href="login.php" style="text-decoration: none; color: #666;"><i class="fa-regular fa-user"></i> Đăng nhập</a>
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
    <div class="section-title"><h2>Thực đơn món mặn của chúng tôi</h2></div>
    <div class="food-grid">
        <?php 
        if(mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                hien_thi_mon($row);
            }
        } else {
            foreach($ds_mon_man as $item) {
                hien_thi_mon($item);
            }
        }

        function hien_thi_mon($mon) { ?>
            <div class="food-card">
                <div class="img-box">
                    <img src="<?php echo htmlspecialchars($mon['image']); ?>" alt="Sản phẩm">
                </div>
                <div class="food-info">
                    <h3><?php echo htmlspecialchars($mon['name']); ?></h3>
                    <p class="price"><?php echo number_format($mon['price'], 0, ',', '.'); ?> đ</p>
                    
                    <form action="add-to-cart.php" method="POST">
                        <input type="hidden" name="id" value="<?php echo (isset($mon['id']) ? $mon['id'] : $mon['name']); ?>">
                        <input type="hidden" name="name" value="<?php echo htmlspecialchars($mon['name']); ?>">
                        <input type="hidden" name="price" value="<?php echo $mon['price']; ?>">
                        <input type="hidden" name="image" value="<?php echo $mon['image']; ?>">
                        <button type="submit" class="btn-order">
                            <i class="fa-solid fa-cart-shopping"></i> ĐẶT MÓN
                        </button>
                    </form>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>