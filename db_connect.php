<?php
$host = "localhost";
$dbname = "buoi2_php";
$username = "root";
$password = ""; // ❌ Cố tình nhập sai để test lỗi

try {
    // Tạo kết nối PDO
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );

    // Thiết lập chế độ báo lỗi
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // ✅ Kết nối thành công thì KHÔNG echo gì
} catch (PDOException $e) {
    // ❌ Không hiển thị lỗi kỹ thuật
    echo "Hệ thống đang bảo trì, vui lòng quay lại sau";
    // Có thể dùng exit để dừng chương trình
    exit();
}
