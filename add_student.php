<?php
// Xử lý khi submit form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Nhúng file kết nối DB
    require_once "db_connect.php";

    // Kiểm tra tồn tại dữ liệu trước khi lấy (tránh Warning)
    $fullname = $_POST["fullname"] ?? "";
    $student_code = $_POST["student_code"] ?? "";
    $email = $_POST["email"] ?? "";

    // Câu lệnh INSERT dùng Prepared Statement
    $sql = "INSERT INTO students (fullname, student_code, email)
            VALUES (:fullname, :student_code, :email)";

    $stmt = $conn->prepare($sql);

    // Gán giá trị cho các tham số
    $stmt->bindParam(":fullname", $fullname);
    $stmt->bindParam(":student_code", $student_code);
    $stmt->bindParam(":email", $email);

    // Thực thi
    if ($stmt->execute()) {
        echo "<p style='color:green;'>Thêm sinh viên thành công!</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm sinh viên</title>
</head>
<body>
    <h2>Thêm sinh viên</h2>

    <form method="post">
        <label>Họ tên:</label><br>
        <input type="text" name="fullname" required><br><br>

        <label>Mã SV:</label><br>
        <input type="text" name="student_code" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <button type="submit">Thêm mới</button>
    </form>
</body>
</html>
