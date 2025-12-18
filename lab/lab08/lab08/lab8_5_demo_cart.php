<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Demo Giỏ hàng</title>
</head>
<body>
<?php
session_start();

// Class Db
class Db {
    protected $dbh = null;
    
    public function __construct() {
        try {
            $this->dbh = new PDO("mysql:host=localhost;dbname=bookstore", "root", "");
            $this->dbh->query("SET NAMES 'utf8'");
        } catch(PDOException $e) {
            echo "Error: " . $e->getMessage(); exit();
        }
    }
    
    public function select($sql, $arr = []) {
        $stm = $this->dbh->prepare($sql);
        $stm->execute($arr);
        return $stm->fetchAll(PDO::FETCH_ASSOC);
    }
}

// Class Cart
class Cart extends Db {
    public function __construct() {
        parent::__construct();
        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    }
    
    public function add($book_id, $qty = 1) {
        $result = $this->select("SELECT book_id, book_name, price, img FROM book WHERE book_id = :id", [":id" => $book_id]);
        if ($result && count($result) > 0) {
            $book = $result[0];
            if (isset($_SESSION['cart'][$book_id])) {
                $_SESSION['cart'][$book_id]['qty'] += $qty;
            } else {
                $_SESSION['cart'][$book_id] = [
                    'book_id' => $book['book_id'],
                    'book_name' => $book['book_name'],
                    'price' => $book['price'],
                    'img' => $book['img'],
                    'qty' => $qty
                ];
            }
            return true;
        }
        return false;
    }
    
    public function update($book_id, $qty) {
        if (isset($_SESSION['cart'][$book_id])) {
            if ($qty > 0) $_SESSION['cart'][$book_id]['qty'] = $qty;
            else $this->remove($book_id);
            return true;
        }
        return false;
    }
    
    public function remove($book_id) {
        if (isset($_SESSION['cart'][$book_id])) {
            unset($_SESSION['cart'][$book_id]);
            return true;
        }
        return false;
    }
    
    public function clear() { $_SESSION['cart'] = []; }
    public function getItems() { return $_SESSION['cart']; }
    
    public function count() {
        $total = 0;
        foreach ($_SESSION['cart'] as $item) $total += $item['qty'];
        return $total;
    }
    
    public function getTotal() {
        $total = 0;
        foreach ($_SESSION['cart'] as $item) $total += $item['price'] * $item['qty'];
        return $total;
    }
    
    public function getBooks($limit = 8) {
        return $this->select("SELECT book_id, book_name, price, img FROM book ORDER BY RAND() LIMIT 0, $limit");
    }
}

$cart = new Cart();
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action == 'add' && isset($_GET['id'])) {
    $cart->add($_GET['id']);
    $msg = "<p style='color:green;'>Đã thêm vào giỏ!</p>";
}
if ($action == 'remove' && isset($_GET['id'])) {
    $cart->remove($_GET['id']);
    $msg = "<p style='color:green;'>Đã xóa!</p>";
}
if ($action == 'clear') {
    $cart->clear();
    $msg = "<p style='color:green;'>Đã xóa giỏ hàng!</p>";
}
if (isset($_POST['update'])) {
    foreach ($_POST['qty'] as $id => $qty) $cart->update($id, (int)$qty);
    $msg = "<p style='color:green;'>Đã cập nhật!</p>";
}

$books = $cart->getBooks(8);
$cartItems = $cart->getItems();
?>

<h2>Demo Class Cart (Giỏ hàng)</h2>

<?php if (isset($msg)) echo $msg; ?>

<h3>Sách (Click để thêm vào giỏ)</h3>
<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <?php foreach($books as $b): ?>
        <td align="center" width="120">
            <img src="lab8_5/image/book/<?php echo $b['img']; ?>" width="60" /><br>
            <?php echo substr($b['book_name'], 0, 20); ?>...<br>
            <b><?php echo number_format($b['price'], 0, ',', '.'); ?> đ</b><br>
            <a href="?action=add&id=<?php echo $b['book_id']; ?>">+ Thêm</a>
        </td>
        <?php endforeach; ?>
    </tr>
</table>

<hr>
<h3>Giỏ hàng (<?php echo $cart->count(); ?> sản phẩm)</h3>

<?php if (count($cartItems) > 0): ?>
<form method="post">
<table border="1" cellpadding="5" cellspacing="0">
    <tr><th>Hình</th><th>Tên sách</th><th>Giá</th><th>SL</th><th>Thành tiền</th><th>Xóa</th></tr>
    <?php foreach($cartItems as $item): ?>
    <tr>
        <td><img src="lab8_5/image/book/<?php echo $item['img']; ?>" width="40" /></td>
        <td><?php echo $item['book_name']; ?></td>
        <td><?php echo number_format($item['price'], 0, ',', '.'); ?> đ</td>
        <td><input type="number" name="qty[<?php echo $item['book_id']; ?>]" value="<?php echo $item['qty']; ?>" min="0" style="width:50px;" /></td>
        <td><?php echo number_format($item['price'] * $item['qty'], 0, ',', '.'); ?> đ</td>
        <td><a href="?action=remove&id=<?php echo $item['book_id']; ?>">Xóa</a></td>
    </tr>
    <?php endforeach; ?>
    <tr><td colspan="4"><b>Tổng cộng:</b></td><td colspan="2"><b><?php echo number_format($cart->getTotal(), 0, ',', '.'); ?> đ</b></td></tr>
</table>
<br>
<input type="submit" name="update" value="Cập nhật" />
<a href="?action=clear" onclick="return confirm('Xóa hết?');">Xóa giỏ hàng</a>
</form>
<?php else: ?>
<p>Giỏ hàng trống!</p>
<?php endif; ?>
</body>
</html>
