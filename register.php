<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký - Đức Food</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style_auth.css">
</head>
<body>
    <div class="main-wrapper">
        <div class="auth-card">
            <div class="auth-banner register-bg">
                <div class="banner-content">
                    <div class="logo">
                        <h1>Đức <span> Food</span></h1>
                    </div>
                    <p>Hàng ngàn món ngon đang chờ đợi bạn khám phá. Đăng ký ngay để nhận ưu đãi 50% cho đơn hàng đầu tiên!</p>
                </div>
            </div>

            <div class="auth-form-section">
                <div class="form-header">
                    <h2>Xin chào! 👋</h2>
                    <p>Vui lòng điền thông tin để tạo tài khoản</p>
                </div>

                <?php
                if (isset($_POST['register'])) {
                    // Kết nối database (Thay đổi thông số cho đúng với máy bạn)
                    $conn = mysqli_connect("localhost", "root", "", "food_shopping");

                    if (!$conn) {
                        echo '<div class="alert error">Kết nối thất bại: ' . mysqli_connect_error() . '</div>';
                    } else {
                        $username = mysqli_real_escape_string($conn, $_POST['username']);
                        $password = $_POST['password'];
                        $re_pass  = $_POST['re-password'];

                        // 1. Kiểm tra mật khẩu khớp nhau
                        if ($password != $re_pass) {
                            echo '<div class="alert error">Mật khẩu nhập lại không khớp!</div>';
                        } else {
                            try {
                                // 2. Thực hiện chèn dữ liệu
                                $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
                                if (mysqli_query($conn, $sql)) {
                                    echo '<div class="alert success">Đăng ký thành công! <a href="login.php" style="color: inherit; font-weight: bold;">Đăng nhập ngay</a></div>';
                                }
                            } catch (mysqli_sql_exception $e) {
                                // 3. Kiểm tra lỗi trùng tên đăng nhập (Duplicate entry)
                                if ($e->getCode() == 1062) {
                                    echo '<div class="alert error">Tên đăng nhập này đã tồn tại!</div>';
                                } else {
                                    echo '<div class="alert error">Lỗi hệ thống: ' . $e->getMessage() . '</div>';
                                }
                            }
                        }
                        mysqli_close($conn);
                    }
                }
                ?>
                <form method="POST" action="register.php" class="registration-form">
                    <div class="form-group">
                        <div class="input-box">
                            <i class="fa-solid fa-user"></i>
                            <input type="text" name="username" placeholder="Tên đăng nhập" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-box">
                            <i class="fa-solid fa-lock"></i>
                            <input type="password" name="password" placeholder="Mật khẩu" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-box">
                            <i class="fa-solid fa-shield-halved"></i>
                            <input type="password" name="re-password" placeholder="Xác nhận mật khẩu" required>
                        </div>
                    </div>

                    <div class="policy-group" style="text-align: left; font-size: 0.85rem; margin-bottom: 15px;">
                        <label style="color: #747d8c; cursor: pointer; display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox" style="accent-color: #f84d2a;" required> 
                            Tôi đồng ý với <a href="#" style="color: #f84d2a; text-decoration: none; font-weight: 600;">chính sách trang web</a>
                        </label>
                    </div>

                    <button type="submit" name="register" class="btn-main">
                        <span>Đăng Ký Tài Khoản</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>

                <div class="divider"><span>Hoặc đăng ký bằng</span></div>

                <div class="social-login">
                    <button class="btn-social google"><i class="fa-brands fa-google"></i></button>
                    <button class="btn-social facebook"><i class="fa-brands fa-facebook-f"></i></button>
                </div>

                <p class="switch-auth">
                    Bạn đã có tài khoản? <a href="login.php">Đăng nhập ngay</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>