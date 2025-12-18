<?php
/**
 * Class User - Quản lý người dùng (khách hàng)
 * Kế thừa từ class Db
 */
class User extends Db {
    
    /**
     * Đăng ký tài khoản mới
     * @param array $data Dữ liệu đăng ký
     * @return int Số dòng được thêm
     */
    public function register($data) {
        // Mã hóa mật khẩu bằng MD5
        $data[':matkhau'] = md5($data[':matkhau']);
        
        $sql = "INSERT INTO khachhang (email, matkhau, tenkh, diachi, dienthoai) 
                VALUES (:email, :matkhau, :tenkh, :diachi, :dienthoai)";
        return $this->insert($sql, $data);
    }
    
    /**
     * Đăng nhập
     * @param string $email Email đăng nhập
     * @param string $password Mật khẩu
     * @return array|false Thông tin user hoặc false nếu thất bại
     */
    public function login($email, $password) {
        $sql = "SELECT * FROM khachhang WHERE email = :email AND matkhau = :matkhau";
        $result = $this->select($sql, [
            ":email" => $email,
            ":matkhau" => md5($password)
        ]);
        
        if ($result && count($result) > 0) {
            return $result[0];
        }
        return false;
    }
    
    /**
     * Kiểm tra email đã tồn tại chưa
     * @param string $email Email cần kiểm tra
     * @return bool
     */
    public function emailExists($email) {
        $sql = "SELECT COUNT(*) as count FROM khachhang WHERE email = :email";
        $result = $this->select($sql, [":email" => $email]);
        return $result[0]['count'] > 0;
    }
    
    /**
     * Lấy thông tin user theo email
     * @param string $email Email
     * @return array|null
     */
    public function getByEmail($email) {
        $sql = "SELECT email, tenkh, diachi, dienthoai FROM khachhang WHERE email = :email";
        $result = $this->select($sql, [":email" => $email]);
        return $result ? $result[0] : null;
    }
    
    /**
     * Cập nhật thông tin user
     * @param array $data Dữ liệu cập nhật
     * @return int Số dòng được cập nhật
     */
    public function updateInfo($data) {
        $sql = "UPDATE khachhang SET tenkh = :tenkh, diachi = :diachi, dienthoai = :dienthoai 
                WHERE email = :email";
        return $this->update($sql, $data);
    }
    
    /**
     * Đổi mật khẩu
     * @param string $email Email
     * @param string $oldPassword Mật khẩu cũ
     * @param string $newPassword Mật khẩu mới
     * @return bool
     */
    public function changePassword($email, $oldPassword, $newPassword) {
        // Kiểm tra mật khẩu cũ
        $sql = "SELECT * FROM khachhang WHERE email = :email AND matkhau = :matkhau";
        $result = $this->select($sql, [
            ":email" => $email,
            ":matkhau" => md5($oldPassword)
        ]);
        
        if ($result && count($result) > 0) {
            // Cập nhật mật khẩu mới
            $sql = "UPDATE khachhang SET matkhau = :matkhau WHERE email = :email";
            $n = $this->update($sql, [
                ":email" => $email,
                ":matkhau" => md5($newPassword)
            ]);
            return $n > 0;
        }
        return false;
    }
    
    /**
     * Lấy danh sách tất cả khách hàng
     * @return array
     */
    public function list() {
        $sql = "SELECT email, tenkh, diachi, dienthoai FROM khachhang ORDER BY tenkh";
        return $this->select($sql);
    }
    
    /**
     * Xóa tài khoản
     * @param string $email Email
     * @return int Số dòng bị xóa
     */
    public function remove($email) {
        $sql = "DELETE FROM khachhang WHERE email = :email";
        return $this->delete($sql, [":email" => $email]);
    }
}
?>
