<?php
// Kết nối Database
include "db_connect.php";

// Câu lệnh SELECT
$sql = "SELECT * FROM students";

// Thực thi truy vấn
$stmt = $conn->prepare($sql);
$stmt->execute();

// Lấy dữ liệu dưới dạng mảng kết hợp
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sinh viên</title>
    <style>
        table {
            width: 80%;
            border-collapse: collapse;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        a {
            text-decoration: none;
            margin: 0 5px;
            color: blue;
        }
    </style>
</head>
<body>

<h2 style="text-align:center;">Danh sách sinh viên</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Họ tên</th>
        <th>Mã SV</th>
        <th>Email</th>
        <th>Hành động</th>
    </tr>

    <?php foreach ($students as $sv): ?>
        <tr>
            <td><?= $sv['id']; ?></td>
            <td><?= $sv['fullname']; ?></td>
            <td><?= $sv['student_code']; ?></td>
            <td><?= $sv['email']; ?></td>
            <td>
                <a href="#">Sửa</a> |
                <a href="#">Xóa</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
