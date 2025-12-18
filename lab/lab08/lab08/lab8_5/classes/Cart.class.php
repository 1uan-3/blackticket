<?php
/**
 * Class Cart - Quản lý giỏ hàng
 * Kế thừa từ class Db
 */
class Cart extends Db {
    
    /**
     * Khởi tạo giỏ hàng trong session
     */
    public function __construct() {
        parent::__construct();
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }
    
    /**
     * Thêm sản phẩm vào giỏ hàng
     * @param string $masach Mã sách
     * @param int $quantity Số lượng
     * @return bool
     */
    public function add($masach, $quantity = 1) {
        // Lấy thông tin sách từ database
        $sql = "SELECT masach, tensach, gia, hinh FROM sach WHERE masach = :masach";
        $result = $this->select($sql, [":masach" => $masach]);
        
        if ($result && count($result) > 0) {
            $book = $result[0];
            
            // Kiểm tra sách đã có trong giỏ chưa
            if (isset($_SESSION['cart'][$masach])) {
                $_SESSION['cart'][$masach]['quantity'] += $quantity;
            } else {
                $_SESSION['cart'][$masach] = [
                    'masach' => $book['masach'],
                    'tensach' => $book['tensach'],
                    'gia' => $book['gia'],
                    'hinh' => $book['hinh'],
                    'quantity' => $quantity
                ];
            }
            return true;
        }
        return false;
    }
    
    /**
     * Cập nhật số lượng sản phẩm
     * @param string $masach Mã sách
     * @param int $quantity Số lượng mới
     * @return bool
     */
    public function update($masach, $quantity) {
        if (isset($_SESSION['cart'][$masach])) {
            if ($quantity > 0) {
                $_SESSION['cart'][$masach]['quantity'] = $quantity;
            } else {
                $this->remove($masach);
            }
            return true;
        }
        return false;
    }
    
    /**
     * Xóa sản phẩm khỏi giỏ hàng
     * @param string $masach Mã sách
     * @return bool
     */
    public function remove($masach) {
        if (isset($_SESSION['cart'][$masach])) {
            unset($_SESSION['cart'][$masach]);
            return true;
        }
        return false;
    }
    
    /**
     * Xóa toàn bộ giỏ hàng
     */
    public function clear() {
        $_SESSION['cart'] = [];
    }
    
    /**
     * Lấy danh sách sản phẩm trong giỏ hàng
     * @return array
     */
    public function getItems() {
        return $_SESSION['cart'];
    }
    
    /**
     * Đếm số lượng sản phẩm trong giỏ
     * @return int
     */
    public function count() {
        $total = 0;
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['quantity'];
        }
        return $total;
    }
    
    /**
     * Tính tổng tiền giỏ hàng
     * @return float
     */
    public function getTotal() {
        $total = 0;
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['gia'] * $item['quantity'];
        }
        return $total;
    }
    
    /**
     * Hiển thị giỏ hàng dạng HTML
     * @return string
     */
    public function display() {
        $html = '<table class="cart-table">';
        $html .= '<tr><th>Hình</th><th>Tên sách</th><th>Giá</th><th>SL</th><th>Thành tiền</th><th>Xóa</th></tr>';
        
        foreach ($_SESSION['cart'] as $item) {
            $subtotal = $item['gia'] * $item['quantity'];
            $html .= '<tr>';
            $html .= '<td><img src="image/book/' . $item['hinh'] . '" width="50"></td>';
            $html .= '<td>' . $item['tensach'] . '</td>';
            $html .= '<td>' . number_format($item['gia'], 0, ',', '.') . ' đ</td>';
            $html .= '<td>' . $item['quantity'] . '</td>';
            $html .= '<td>' . number_format($subtotal, 0, ',', '.') . ' đ</td>';
            $html .= '<td><a href="?action=remove&id=' . $item['masach'] . '">Xóa</a></td>';
            $html .= '</tr>';
        }
        
        $html .= '<tr><td colspan="4"><strong>Tổng cộng:</strong></td>';
        $html .= '<td colspan="2"><strong>' . number_format($this->getTotal(), 0, ',', '.') . ' đ</strong></td></tr>';
        $html .= '</table>';
        
        return $html;
    }
    
    /**
     * Lưu đơn hàng vào database
     * @param string $email Email khách hàng
     * @param array $info Thông tin giao hàng
     * @return string|false Mã hóa đơn hoặc false nếu thất bại
     */
    public function checkout($email, $info) {
        if (empty($_SESSION['cart'])) {
            return false;
        }
        
        // Tạo mã hóa đơn
        $mahd = $email . '_' . time();
        
        // Thêm hóa đơn
        $sql = "INSERT INTO hoadon (mahd, email, ngayhd, tennguoinhan, diachinguoinhan, ngaynhan, dienthoainguoinhan) 
                VALUES (:mahd, :email, NOW(), :tennguoinhan, :diachinguoinhan, :ngaynhan, :dienthoainguoinhan)";
        $n = $this->insert($sql, [
            ':mahd' => $mahd,
            ':email' => $email,
            ':tennguoinhan' => $info['tennguoinhan'],
            ':diachinguoinhan' => $info['diachinguoinhan'],
            ':ngaynhan' => $info['ngaynhan'],
            ':dienthoainguoinhan' => $info['dienthoainguoinhan']
        ]);
        
        if ($n > 0) {
            // Thêm chi tiết hóa đơn
            foreach ($_SESSION['cart'] as $item) {
                $sql = "INSERT INTO chitiethd (mahd, masach, soluong, gia) 
                        VALUES (:mahd, :masach, :soluong, :gia)";
                $this->insert($sql, [
                    ':mahd' => $mahd,
                    ':masach' => $item['masach'],
                    ':soluong' => $item['quantity'],
                    ':gia' => $item['gia']
                ]);
            }
            
            // Xóa giỏ hàng
            $this->clear();
            return $mahd;
        }
        
        return false;
    }
}
?>
