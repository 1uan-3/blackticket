<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Tìm kiếm sách</title>
</head>
<body>
<h2>Tìm kiếm sách</h2>

<form action="" method="post">
    <label>Nhập tên sách cần tìm:</label><br>
    <input type="text" name="keyword" value="<?php echo isset($_POST['keyword']) ? htmlspecialchars($_POST['keyword']) : ''; ?>" />
    <input type="submit" name="search" value="Tìm kiếm" />
</form>
<hr>

<?php
try {
    $pdh = new PDO("mysql:host=localhost;dbname=bookstore", "root", "");
    $pdh->query("SET NAMES 'utf8'");
} catch(Exception $e) {
    echo $e->getMessage();
    exit;
}

if (isset($_POST["search"])) {
    $keyword = trim($_POST["keyword"]);
    
    if (!empty($keyword)) {
        $sql = "SELECT b.book_id, b.book_name, b.price, b.img, c.cat_name, p.pub_name
                FROM book b 
                LEFT JOIN category c ON b.cat_id = c.cat_id 
                LEFT JOIN publisher p ON b.pub_id = p.pub_id 
                WHERE b.book_name LIKE :keyword OR b.description LIKE :keyword";
        
        $stm = $pdh->prepare($sql);
        $stm->bindValue(":keyword", "%$keyword%");
        $stm->execute();
        $rows = $stm->fetchAll(PDO::FETCH_ASSOC);
        $count = count($rows);
        
        echo "<p>Tìm thấy <b>$count</b> kết quả cho: <b>" . htmlspecialchars($keyword) . "</b></p>";
        
        if ($count > 0) {
?>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>Mã sách</th>
        <th>Hình</th>
        <th>Tên sách</th>
        <th>Loại</th>
        <th>NXB</th>
        <th>Giá</th>
    </tr>
    <?php foreach($rows as $row): ?>
    <tr>
        <td><?php echo $row["book_id"]; ?></td>
        <td><img src="lab8_5/image/book/<?php echo $row["img"]; ?>" width="50" /></td>
        <td><?php echo $row["book_name"]; ?></td>
        <td><?php echo $row["cat_name"]; ?></td>
        <td><?php echo $row["pub_name"]; ?></td>
        <td><?php echo number_format($row["price"], 0, ',', '.'); ?> đ</td>
    </tr>
    <?php endforeach; ?>
</table>
<?php
        }
    } else {
        echo "<p style='color:red;'>Vui lòng nhập từ khóa!</p>";
    }
}
?>
</body>
</html>
