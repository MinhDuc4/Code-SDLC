<?php
$conn = mysqli_connect("localhost", "root", "", "food_shopping");
if (!$conn) { die("Kết nối thất bại"); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $rating = (int)$_POST['rating'];
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    $image_url = mysqli_real_escape_string($conn, $_POST['image_url']);

    if(empty($image_url)) {
        $image_url = "https://via.placeholder.com/150?text=DucFood"; // Ảnh mặc định nếu khách không nhập
    }

    $sql = "INSERT INTO reviews (name, product_name, rating, content, image_url) 
            VALUES ('$name', '$product_name', $rating, '$content', '$image_url')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>
                alert('Cảm ơn bạn đã gửi đánh giá!');
                window.location.href = 'index.php';
              </script>";
    }
}
?>