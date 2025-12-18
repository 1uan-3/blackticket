<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Phân trang sách</title>
</head>
<body>
<?php
// Class Db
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
    
    public function select($sql, $arr = []) {
        $stm = $this->dbh->prepare($sql);
        $stm->execute($arr);
        $this->_numRow = $stm->rowCount();
        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }
}

// Class Book với phân trang
class Book extends Db {
    public function count() {
        $result = $this->select("SELECT COUNT(*) as total FROM book");
        return $result[0]['total'];
    }
    
    public function getWithPagination($page = 1, $perPage = 6) {
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT b.*, c.cat_name, p.pub_name FROM book b 
                LEFT JOIN category c ON b.cat_id = c.cat_id 
                LEFT JOIN publisher p ON b.pub_id = p.pub_id 
                ORDER BY b.book_id LIMIT $offset, $perPage";
        return $this->select($sql);
    }
    
    public function getTotalPages($perPage = 6) {
        return ceil($this->count() / $perPage);
    }
}

$book = new Book();
$perPage = 6;
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;

$totalPages = $book->getTotalPages($perPage);
if ($currentPage > $totalPages) $currentPage = $totalPages;

$books = $book->getWithPagination($currentPage, $perPage);
$totalBooks = $book->count();

$start = ($currentPage - 1) * $perPage + 1;
$end = min($currentPage * $perPage, $totalBooks);
?>

<h2>Danh sách sách (Phân trang)</h2>

<p>Hiển thị <b><?php echo $start; ?> - <?php echo $end; ?></b> / <b><?php echo $totalBooks; ?></b> sách 
| Trang <b><?php echo $currentPage; ?></b> / <b><?php echo $totalPages; ?></b></p>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Mã</th>
        <th>Hình</th>
        <th>Tên sách</th>
        <th>Loại</th>
        <th>NXB</th>
        <th>Giá</th>
    </tr>
    <?php foreach($books as $b): ?>
    <tr>
        <td><?php echo $b['book_id']; ?></td>
        <td><img src="lab8_5/image/book/<?php echo $b['img']; ?>" width="50" /></td>
        <td><?php echo $b['book_name']; ?></td>
        <td><?php echo $b['cat_name']; ?></td>
        <td><?php echo $b['pub_name']; ?></td>
        <td><?php echo number_format($b['price'], 0, ',', '.'); ?> đ</td>
    </tr>
    <?php endforeach; ?>
</table>

<br>
<!-- Phân trang -->
<div>
    <?php if ($currentPage > 1): ?>
        <a href="?page=1">Đầu</a> |
        <a href="?page=<?php echo $currentPage - 1; ?>">Trước</a> |
    <?php endif; ?>
    
    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <?php if ($i == $currentPage): ?>
            <b>[<?php echo $i; ?>]</b>
        <?php else: ?>
            <a href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
        <?php endif; ?>
    <?php endfor; ?>
    
    <?php if ($currentPage < $totalPages): ?>
        | <a href="?page=<?php echo $currentPage + 1; ?>">Sau</a>
        | <a href="?page=<?php echo $totalPages; ?>">Cuối</a>
    <?php endif; ?>
</div>
</body>
</html>
