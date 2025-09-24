<?php
$host = "localhost";
$user = "root";   // user mặc định của XAMPP
$pass = "";       // mật khẩu (nếu có thì thêm vào)
$db   = "studentdb2"; // đổi theo tên DB bạn dùng

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>
