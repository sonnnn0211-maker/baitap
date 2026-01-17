
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Form POST</title>
</head>
<body>
    <h2>Form đăng ký (POST)</h2>

    <form method="post" action="">
        <label>Tên:</label>
        <input type="text" name="ten"><br><br>

        <label>Mật khẩu:</label>
        <input type="password" name="matkhau"><br><br>

        <input type="submit" value="Đăng ký">
    </form>

    <?php
        if (isset($_POST['ten']) && $_POST['ten'] != "") {
            echo "<p>Đã nhận thông tin của <b>" . $_POST['ten'] . "</b></p>";
        }
    ?>
</body>
</html>
