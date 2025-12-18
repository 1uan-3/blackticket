<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Class Book kế thừa Db</title>
</head>
<body>
<?php
// CLASS Db
class Db {
    private $_numRow;
    protected $dbh = null;
    
    public function __construct() {
        try {
            $this->dbh = new PDO("mysql:host=localhost;dbname=bookstore", "root", "");
            $this->dbh->query("SET NAMES 'utf8'");
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage(); exit();
        }
    }
    
    public function getRowCount() { return $this->_numRow; }
    
    private function query($sql, $arr = []) {
        $stm = $this->dbh->prepare($sql);
        $stm->execute($arr);
        $this->_numRow = $stm->rowCount();
        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function select($sql, $arr = []) { return $this->query($sql, $arr); }
    public function insert($sql, $arr = []) { $this->query($sql, $arr); return $this->getRowCount(); }
    public function delete($sql, $arr = []) { $this->query($sql, $arr); return $this->getRowCount(); }
}

// CLASS Book kế thừa Db
class Book extends Db {
    public function getAll() {
        return $this->select("SELECT b.*, c.cat_name, p.pub_name FROM book b 
            LEFT JOIN category c ON b.cat_id = c.cat_id 
            LEFT JOIN publisher p ON b.pub_id = p.pub_id");
    }
    
    public function add($data) {
        $sql = "INSERT INTO book (book_id, book_name, description, price, img, pub_id, cat_id) 
                VALUES (:book_id, :book_name, :description, :price, :img, :pub_id, :cat_id)";
        return $this->insert($sql, $data);
    }
    
    public function remove($id) {
        return $this->delete("DELETE FROM book WHERE book_id = :id", [":id" => $id]);
    }
    
    public function getCategories() { return $this->select("SELECT * FROM category"); }
    public function getPublishers() { return $this->select("SELECT * FROM publisher"); }
    
    // Upload hình ảnh
    public function uploadImage($file) {
        if ($file["error"] == 0) {
            $uploadDir = "lab8_5/image/book/";
            $fileName = $file["name"];
            $targetFile = $uploadDir . $fileName;
            
            $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
            $allowTypes = ["jpg", "jpeg", "png", "gif"];
            
            if (in_array($imageFileType, $allowTypes)) {
                if (move_uploaded_file($file["tmp_name"], $targetFile)) {
                    return $fileName;
                }
            }
        }
        return "";
    }
}

$book = new Book();

// Xóa
if (isset($_GET["delete"])) {
    if ($book->remove($_GET["delete"]) > 0) echo "<p style='color:green;'>Đã xóa!</p>";
}

// Thêm
if (isset($_POST["add"])) {
    $img = "";
    if (isset($_FILES["img"])) {
        $img = $book->uploadImage($_FILES["img"]);
    }
    
    $n = $book->add([
        ":book_id" => trim($_POST["book_id"]),
        ":book_name" => trim($_POST["book_name"]),
        ":description" => trim($_POST["description"]),
        ":price" => (int)$_POST["price"],
        ":img" => $img,
        ":pub_id" => $_POST["pub_id"],
        ":cat_id" => $_POST["cat_id"]
    ]);
    echo $n > 0 ? "<p style='color:green;'>Đã thêm!</p>" : "<p style='color:red;'>Lỗi!</p>";
}

$catList = $book->getCategories();
$pubList = $book->getPublishers();
?>

<h2>Quản lý sách (Class Book kế thừa Db)</h2>

<h3>Thêm sách</h3>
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
    <tr><td colspan="2"><input type="submit" name="add" value="Thêm" /></td></tr>
</table>
</form>

<h3>Danh sách sách</h3>
<table border="1" cellpadding="5" cellspacing="0">
    <tr><th>Mã</th><th>Hình</th><th>Tên sách</th><th>Loại</th><th>NXB</th><th>Giá</th><th>Xóa</th></tr>
    <?php foreach($book->getAll() as $row): ?>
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
