<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Quản lý sách</title>
</head>
<body>
<h2>Quản lý sách</h2>

<?php
try {
    $pdh = new PDO("mysql:host=localhost;dbname=bookstore", "root", "");
    $pdh->query("SET NAMES 'utf8'");
} catch(Exception $e) {
    echo $e->getMessage();
    exit;
}

$catList = $pdh->query("SELECT * FROM category")->fetchAll(PDO::FETCH_ASSOC);
$pubList = $pdh->query("SELECT * FROM publisher")->fetchAll(PDO::FETCH_ASSOC);

// Xóa sách
if (isset($_GET["delete"])) {
    $sql = "DELETE FROM book WHERE book_id = :id";
    $stm = $pdh->prepare($sql);
    $stm->bindValue(":id", $_GET["delete"]);
    $stm->execute();
    if ($stm->rowCount() > 0) echo "<p style='color:green;'>Đã xóa!</p>";
}

// Thêm sách
if (isset($_POST["add"])) {
    $img = "";
    
    // Upload hình ảnh
    if (isset($_FILES["img"]) && $_FILES["img"]["error"] == 0) {
        $uploadDir = "lab8_5/image/book/";
        $fileName = $_FILES["img"]["name"];
        $targetFile = $uploadDir . $fileName;
        
        // Kiểm tra file hình ảnh
        $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
        $allowTypes = ["jpg", "jpeg", "png", "gif"];
        
        if (in_array($imageFileType, $allowTypes)) {
            if (move_uploaded_file($_FILES["img"]["tmp_name"], $targetFile)) {
                $img = $fileName;
            }
        }
    }
    
    $sql = "INSERT INTO book (book_id, book_name, description, price, img, pub_id, cat_id) 
            VALUES (:book_id, :book_name, :description, :price, :img, :pub_id, :cat_id)";
    $stm = $pdh->prepare($sql);
    $stm->execute([
        ":book_id" => trim($_POST["book_id"]),
        ":book_name" => trim($_POST["book_name"]),
        ":description" => trim($_POST["description"]),
        ":price" => (int)$_POST["price"],
        ":img" => $img,
        ":pub_id" => $_POST["pub_id"],
        ":cat_id" => $_POST["cat_id"]
    ]);
    if ($stm->rowCount() > 0) echo "<p style='color:green;'>Đã thêm!</p>";
    else echo "<p style='color:red;'>Lỗi thêm!</p>";
}
?>

<h3>Thêm sách mới</h3>
<form action="" method="post" enctype="multipart/form-data">
<table border="1" cellpadding="5">
    <tr><td>Mã sách:</td><td><input type="text" name="book_id" required /></td></tr>
    <tr><td>Tên sách:</td><td><input type="text" name="book_name" required /></td></tr>
    <tr><td>Mô tả:</td><td><textarea name="description"></textarea></td></tr>
    <tr><td>Giá:</td><td><input type="text" name="price" /></td></tr>
    <tr><td>Hình:</td><td><input type="file" name="img" accept="image/*" /></td></tr>
    <tr><td>Loại:</td><td>
        <select name="cat_id">
            <?php foreach($catList as $c): ?>
            <option value="<?php echo $c['cat_id']; ?>"><?php echo $c['cat_name']; ?></option>
            <?php endforeach; ?>
        </select>
    </td></tr>
    <tr><td>NXB:</td><td>
        <select name="pub_id">
            <?php foreach($pubList as $p): ?>
            <option value="<?php echo $p['pub_id']; ?>"><?php echo $p['pub_name']; ?></option>
            <?php endforeach; ?>
        </select>
    </td></tr>
    <tr><td colspan="2"><input type="submit" name="add" value="Thêm sách" /></td></tr>
</table>
</form>

<h3>Danh sách sách</h3>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>Mã</th>
        <th>Hình</th>
        <th>Tên sách</th>
        <th>Loại</th>
        <th>NXB</th>
        <th>Giá</th>
        <th>Xóa</th>
    </tr>
    <?php
    $sql = "SELECT b.*, c.cat_name, p.pub_name FROM book b 
            LEFT JOIN category c ON b.cat_id = c.cat_id 
            LEFT JOIN publisher p ON b.pub_id = p.pub_id";
    $rows = $pdh->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    foreach($rows as $row):
    ?>
    <tr>
        <td><?php echo $row["book_id"]; ?></td>
        <td><img src="lab8_5/image/book/<?php echo $row["img"]; ?>" width="50" /></td>
        <td><?php echo $row["book_name"]; ?></td>
        <td><?php echo $row["cat_name"]; ?></td>
        <td><?php echo $row["pub_name"]; ?></td>
        <td><?php echo number_format($row["price"], 0, ',', '.'); ?> đ</td>
        <td><a href="?delete=<?php echo $row['book_id']; ?>" onclick="return confirm('Xóa?');">Xóa</a></td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
