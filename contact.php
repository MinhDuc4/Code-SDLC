<?php session_start(); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Liên hệ - Đức Food</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --primary-color: #be1c1c; }
        body { font-family: 'Roboto', sans-serif; background: #f4f4f4; margin: 0; }
        .contact-container { max-width: 900px; margin: 50px auto; display: grid; grid-template-columns: 1fr 1fr; gap: 20px; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .info-side h2 { color: var(--primary-color); text-transform: uppercase; }
        .info-list { list-style: none; padding: 0; }
        .info-list li { margin: 20px 0; display: flex; align-items: center; gap: 15px; }
        .info-list i { color: var(--primary-color); font-size: 20px; }
        .form-side input, .form-side textarea { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 5px; outline: none; }
        .btn-send { background: var(--primary-color); color: #fff; border: none; padding: 12px 25px; border-radius: 5px; cursor: pointer; font-weight: bold; width: 100%; transition: 0.3s; }
        .btn-send:hover { background: #333; }
    </style>
</head>
<body>

<div class="contact-container">
    <div class="info-side">
        <h2>Thông tin liên hệ</h2>
        <p>Chào bạn, mình là <strong>Nguyễn Minh Đức </strong> - người sáng lập của Đức Food. Mình rất vui khi bạn ghé thăm trang web và muốn liên hệ với mình. Dưới đây là một số cách để bạn có thể kết nối với mình:</p>
        <ul class="info-list">
            <li><i class="fa-solid fa-phone"></i> <span>0383 070 847 </span></li>
            <li><i class="fa-solid fa-envelope"></i> <span>minhduc812004@gmail.com. </span></li>
            <li><i class="fa-solid fa-location-dot"></i> <span>Nam Từ Liêm, Hà Nội</span></li>
            <li><i class="fa-solid fa-clock"></i> <span>Phục vụ: 08:00 - 22:00 hàng ngày</span></li>
        </ul>
        <div style="margin-top: 20px;">
            <a href="#" style="color: #3b5998; font-size: 25px; margin-right: 15px;"><i class="fa-brands fa-facebook"></i></a>
            <a href="#" style="color: #25d366; font-size: 25px;"><i class="fa-brands fa-whatsapp"></i></a>
        </div>
    </div>

    <div class="form-side">
        <form action="send-feedback.php" method="POST">
            <input type="text" name="name" placeholder="Họ và tên của bạn" required>
            <input type="email" name="email" placeholder="Địa chỉ Email">
            <textarea name="message" rows="5" placeholder="Bạn muốn nhắn nhủ gì tới Đức Food?" required></textarea>
            <button type="submit" class="btn-send">GỬI TIN NHẮN NGAY</button>
        </form>
    </div>
</div>

</body>
</html>