<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <title>Demo User</title>
</head>
<body>
<?php
session_start();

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
    
    public function insert($sql, $arr = []) {
        $this->select($sql, $arr);
        return $this->getRowCount();
    }
    
    public function update($sql, $arr = []) {
        $this->select($sql, $arr);
        return $this->getRowCount();
    }
}

// Class User
class User extends Db {
    public function register($data) {
        $data[':password'] = md5($data[':password']);
        $sql = "INSERT INTO users (email, password, name, address, phone) 
                VALUES (:email, :password, :name, :address, :phone)";
        return $this->insert($sql, $data);
    }
    
    public function login($email, $password) {
        $sql = "SELECT * FROM users WHERE email = :email AND password = :password";
        $result = $this->select($sql, [":email" => $email, ":password" => md5($password)]);
        return ($result && count($result) > 0) ? $result[0] : false;
    }
    
    public function emailExists($email) {
        $result = $this->select("SELECT COUNT(*) as c FROM users WHERE email = :email", [":email" => $email]);
        return $result[0]['c'] > 0;
    }
    
    public function updateInfo($data) {
        $sql = "UPDATE users SET name = :name, address = :address, phone = :phone WHERE email = :email";
        return $this->update($sql, $data);
    }
}

$user = new User();
$action = isset($_GET['action']) ? $_GET['action'] : 'login';

// Đăng xuất
if ($action == 'logout') {
    unset($_SESSION['user']);
    header("Location: lab8_5_demo_user.php");
    exit;
}

// Đăng ký
if (isset($_POST['register'])) {
    if ($user->emailExists(trim($_POST['email']))) {
        $msg = "<p style='color:red;'>Email đã tồn tại!</p>";
    } else {
        $n = $user->register([
            ':email' => trim($_POST['email']),
            ':password' => $_POST['password'],
            ':name' => trim($_POST['name']),
            ':address' => trim($_POST['address']),
            ':phone' => trim($_POST['phone'])
        ]);
        $msg = $n > 0 ? "<p style='color:green;'>Đăng ký thành công!</p>" : "<p style='color:red;'>Lỗi!</p>";
    }
}

// Đăng nhập
if (isset($_POST['login'])) {
    $userData = $user->login(trim($_POST['email']), $_POST['password']);
    if ($userData) {
        $_SESSION['user'] = $userData;
        $msg = "<p style='color:green;'>Đăng nhập thành công!</p>";
    } else {
        $msg = "<p style='color:red;'>Sai email hoặc mật khẩu!</p>";
    }
}

// Cập nhật
if (isset($_POST['update']) && isset($_SESSION['user'])) {
    $n = $user->updateInfo([
        ':email' => $_SESSION['user']['email'],
        ':name' => trim($_POST['name']),
        ':address' => trim($_POST['address']),
        ':phone' => trim($_POST['phone'])
    ]);
    if ($n > 0) {
        $_SESSION['user']['name'] = trim($_POST['name']);
        $_SESSION['user']['address'] = trim($_POST['address']);
        $_SESSION['user']['phone'] = trim($_POST['phone']);
        $msg = "<p style='color:green;'>Cập nhật thành công!</p>";
    }
}

// Lấy thông tin user an toàn
function getUserInfo($key) {
    if (isset($_SESSION['user'][$key])) {
        return $_SESSION['user'][$key];
    }
    return '';
}
?>

<h2>Demo Class User</h2>

<?php if (isset($msg)) echo $msg; ?>

<?php if (isset($_SESSION['user']) && isset($_SESSION['user']['email'])): ?>
    <h3>Xin chào, <?php echo getUserInfo('name'); ?>!</h3>
    <p>Email: <?php echo getUserInfo('email'); ?></p>
    <p>Địa chỉ: <?php echo getUserInfo('address'); ?></p>
    <p>Điện thoại: <?php echo getUserInfo('phone'); ?></p>
    <p><a href="?action=logout">Đăng xuất</a></p>
    
    <hr>
    <h3>Cập nhật thông tin</h3>
    <form method="post">
        <table border="1" cellpadding="5">
            <tr><td>Họ tên:</td><td><input type="text" name="name" value="<?php echo getUserInfo('name'); ?>" /></td></tr>
            <tr><td>Địa chỉ:</td><td><input type="text" name="address" value="<?php echo getUserInfo('address'); ?>" /></td></tr>
            <tr><td>Điện thoại:</td><td><input type="text" name="phone" value="<?php echo getUserInfo('phone'); ?>" /></td></tr>
            <tr><td colspan="2"><input type="submit" name="update" value="Cập nhật" /></td></tr>
        </table>
    </form>
<?php else: ?>
    <p><a href="?action=login">Đăng nhập</a> | <a href="?action=register">Đăng ký</a></p>
    
    <?php if ($action == 'login'): ?>
    <h3>Đăng nhập</h3>
    <form method="post">
        <table border="1" cellpadding="5">
            <tr><td>Email:</td><td><input type="email" name="email" required /></td></tr>
            <tr><td>Mật khẩu:</td><td><input type="password" name="password" required /></td></tr>
            <tr><td colspan="2"><input type="submit" name="login" value="Đăng nhập" /></td></tr>
        </table>
    </form>
    <p>Test: abcd@yahoo.com / 123456</p>
    <?php else: ?>
    <h3>Đăng ký</h3>
    <form method="post">
        <table border="1" cellpadding="5">
            <tr><td>Email:</td><td><input type="email" name="email" required /></td></tr>
            <tr><td>Mật khẩu:</td><td><input type="password" name="password" required /></td></tr>
            <tr><td>Họ tên:</td><td><input type="text" name="name" required /></td></tr>
            <tr><td>Địa chỉ:</td><td><input type="text" name="address" /></td></tr>
            <tr><td>Điện thoại:</td><td><input type="text" name="phone" /></td></tr>
            <tr><td colspan="2"><input type="submit" name="register" value="Đăng ký" /></td></tr>
        </table>
    </form>
    <?php endif; ?>
<?php endif; ?>
</body>
</html>
