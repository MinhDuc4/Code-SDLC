<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - Đức Food</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="style_auth.css">
</head>
<body>
    <div class="main-wrapper">
        <div class="auth-card">
            <div class="auth-banner login-bg">
                <div class="banner-content">
                    <div class="logo">
                        <h1> Đức <span> Food</span></h1>
                    </div>
                    <p>Mừng bạn trở lại! Đăng nhập ngay để tiếp tục khám phá những món ăn ngon nhất từ chúng tôi.</p>
                </div>
            </div>

            <div class="auth-form-section">
                <div class="form-header">
                    <h2>Xin chào! 👋</h2>
                    <p>Vui lòng đăng nhập vào tài khoản của bạn</p>
                </div>

                <?php
                session_start(); // Bắt đầu phiên làm việc để lưu trạng thái đăng nhập
                
                if (isset($_POST['login'])) {
                    // Kết nối Database
                    $conn = mysqli_connect("localhost", "root", "", "food_shopping");

                    if (!$conn) {
                        echo '<div class="alert error">Kết nối thất bại!</div>';
                    } else {
                        $username = mysqli_real_escape_string($conn, $_POST['username']);
                        $password = $_POST['password'];

                        // Kiểm tra tài khoản
                        $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
                        $result = mysqli_query($conn, $sql);

                        if (mysqli_num_rows($result) > 0) {
                            // Lấy thông tin user (nếu cần dùng ở trang chủ)
                            $_SESSION['user'] = $username;

                            // ĐIỀU HƯỚNG SANG TRANG CHỦ
                            header("Location: index.php");
                            exit(); // Dừng script ngay lập tức sau khi điều hướng
                        } else {
                            echo '<div class="alert error">Sai tên đăng nhập hoặc mật khẩu!</div>';
                        }
                        mysqli_close($conn);
                    }
                }
                ?>
                <form method="POST" action="login.php" class="registration-form">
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

                    <div class="options-group" style="display: flex; justify-content: space-between; font-size: 0.85rem; margin-bottom: 20px;">
                        <label style="color: #747d8c; cursor: pointer; display: flex; align-items: center; gap: 5px;">
                            <input type="checkbox" style="accent-color: #f84d2a;"> Ghi nhớ tôi
                        </label>
                        <a href="#" style="color: #f84d2a; text-decoration: none; font-weight: 600;">Quên mật khẩu?</a>
                    </div>

                    <button type="submit" name="login" class="btn-main">
                        <span>Đăng Nhập Ngay</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>

                <div class="divider"><span>Hoặc đăng nhập bằng</span></div>

                <div class="social-login">
                    <button class="btn-social google"><i class="fa-brands fa-google"></i></button>
                    <button class="btn-social facebook"><i class="fa-brands fa-facebook-f"></i></button>
                </div>

                <p class="switch-auth">
                    Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>