<?php
/**
 * Class News - Quản lý tin tức
 * Kế thừa từ class Db
 */
class News extends Db {
    
    /**
     * Lấy danh sách tất cả tin tức
     * @param int $limit Số lượng tin cần lấy (0 = tất cả)
     * @return array
     */
    public function list($limit = 0) {
        $sql = "SELECT * FROM news ORDER BY id DESC";
        if ($limit > 0) {
            $sql .= " LIMIT 0, $limit";
        }
        return $this->select($sql);
    }
    
    /**
     * Lấy chi tiết 1 tin theo ID
     * @param int $id Mã tin tức
     * @return array|null
     */
    public function detail($id) {
        $sql = "SELECT * FROM news WHERE id = :id";
        $result = $this->select($sql, [":id" => $id]);
        return $result ? $result[0] : null;
    }
    
    /**
     * Lấy danh sách tin hot
     * @param int $limit Số lượng tin cần lấy
     * @return array
     */
    public function getHot($limit = 10) {
        $sql = "SELECT * FROM news WHERE hot = 1 ORDER BY id DESC LIMIT 0, $limit";
        return $this->select($sql);
    }
    
    /**
     * Thêm tin tức mới
     * @param array $data Dữ liệu tin tức
     * @return int Số dòng được thêm
     */
    public function add($data) {
        $sql = "INSERT INTO news (title, content, hot) VALUES (:title, :content, :hot)";
        return $this->insert($sql, $data);
    }
    
    /**
     * Cập nhật tin tức
     * @param array $data Dữ liệu cập nhật
     * @return int Số dòng được cập nhật
     */
    public function edit($data) {
        $sql = "UPDATE news SET title = :title, content = :content, hot = :hot WHERE id = :id";
        return $this->update($sql, $data);
    }
    
    /**
     * Xóa tin tức
     * @param int $id Mã tin tức
     * @return int Số dòng bị xóa
     */
    public function remove($id) {
        $sql = "DELETE FROM news WHERE id = :id";
        return $this->delete($sql, [":id" => $id]);
    }
    
    /**
     * Tìm kiếm tin tức
     * @param string $keyword Từ khóa tìm kiếm
     * @return array
     */
    public function search($keyword) {
        $sql = "SELECT * FROM news WHERE title LIKE :keyword OR content LIKE :keyword ORDER BY id DESC";
        return $this->select($sql, [":keyword" => "%$keyword%"]);
    }
    
    /**
     * Đếm tổng số tin tức
     * @return int
     */
    public function count() {
        $sql = "SELECT COUNT(*) as total FROM news";
        $result = $this->select($sql);
        return $result[0]['total'];
    }
}
?>
