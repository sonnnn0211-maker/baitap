<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Form GET</title>
</head>
<body>
    <h2>Form tìm kiếm (GET)</h2>

    <form method="get" action="">
        <label>Từ khóa:</label>
        <input type="text" name="keyword">
        <input type="submit" value="Tìm kiếm">
    </form>

    <?php
        if (isset($_GET['keyword']) && $_GET['keyword'] != "") {
            echo "<p>Bạn đang tìm kiếm từ khóa: <b>" . $_GET['keyword'] . "</b></p>";
        }
    ?>
</body>
</html>
