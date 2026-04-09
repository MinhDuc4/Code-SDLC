<?php
$conn = mysqli_connect("localhost", "root", "", "food_shopping");
if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}
?>