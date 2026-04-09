<?php session_start(); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Gửi Đánh Giá - Đức Food</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Roboto', sans-serif; background: #f4f4f4; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; }
        .rating-container { background: #fff; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        h2 { color: #be1e2d; text-align: center; text-transform: uppercase; margin-bottom: 25px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input, select, textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        textarea { resize: none; }
        .btn-submit { background: #be1e2d; color: white; border: none; padding: 15px; width: 100%; border-radius: 8px; cursor: pointer; font-weight: bold; font-size: 16px; margin-top: 10px; transition: 0.3s; }
        .btn-submit:hover { background: #961521; }
        .back-link { display: block; text-align: center; margin-top: 15px; color: #888; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>

<div class="rating-container">
    <h2><i class="fa-solid fa-pen-to-square"></i> Đánh giá món ăn</h2>
    <form action="send-feedback.php" method="POST">
        <div class="form-group">
            <label>Tên của bạn:</label>
            <input type="text" name="name" placeholder="Nhập tên của bạn..." required>
        </div>

        <div class="form-group">
            <label>Món ăn đã trải nghiệm:</label>
            <input type="text" name="product_name" placeholder="VD: Cơm Gà, Trà Đào..." required>
        </div>

        <div class="form-group">
            <label>Mức độ hài lòng:</label>
            <select name="rating">
                <option value="5">⭐⭐⭐⭐⭐ Rất ngon</option>
                <option value="4">⭐⭐⭐⭐ Tốt</option>
                <option value="3">⭐⭐⭐ Tạm được</option>
                <option value="2">⭐⭐ Kém</option>
                <option value="1">⭐ Tệ</option>
            </select>
        </div>

        <div class="form-group">
            <label>Cảm nhận của bạn:</label>
            <textarea name="content" rows="4" placeholder="Viết cảm nhận tại đây..." required></textarea>
        </div>

        <div class="form-group">
            <label>Link hình ảnh món ăn (nếu có):</label>
            <input type="text" name="image_url" placeholder="Dán link ảnh món ăn...">
        </div>

        <button type="submit" class="btn-submit">GỬI ĐÁNH GIÁ NGAY</button>
        <a href="index.php" class="back-link"><i class="fa-solid fa-arrow-left"></i> Quay lại trang chủ</a>
    </form>
</div>

</body>
</html>