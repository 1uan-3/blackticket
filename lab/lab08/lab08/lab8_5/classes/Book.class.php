<?php
/**
 * Class Book - Quản lý sách
 * Kế thừa từ class Db
 */
class Book extends Db {
    
    /**
     * Lấy ngẫu nhiên n sách
     * @param int $n Số lượng sách
     * @return array
     */
    public function getRand($n) {
        $sql = "SELECT masach, tensach, hinh, gia FROM sach ORDER BY RAND() LIMIT 0, $n";
        return $this->select($sql);
    }
    
    /**
     * Lấy sách theo nhà xuất bản
     * @param string $manxb Mã NXB
     * @return array
     */
    public function getByPublisher($manxb) {
        $sql = "SELECT masach, tensach, hinh, gia FROM sach WHERE manxb = :manxb";
        return $this->select($sql, [":manxb" => $manxb]);
    }
    
    /**
     * Lấy sách theo loại
     * @param string $maloai Mã loại
     * @return array
     */
    public function getByCategory($maloai) {
        $sql = "SELECT masach, tensach, hinh, gia FROM sach WHERE maloai = :maloai";
        return $this->select($sql, [":maloai" => $maloai]);
    }
    
    /**
     * Lấy chi tiết sách theo mã
     * @param string $masach Mã sách
     * @return array|null
     */
    public function getById($masach) {
        $sql = "SELECT s.*, l.tenloai, n.tennxb 
                FROM sach s 
                LEFT JOIN loai l ON s.maloai = l.maloai 
                LEFT JOIN nhaxb n ON s.manxb = n.manxb 
                WHERE s.masach = :masach";
        $result = $this->select($sql, [":masach" => $masach]);
        return $result ? $result[0] : null;
    }
    
    /**
     * Lấy tất cả sách
     * @return array
     */
    public function getAll() {
        $sql = "SELECT s.*, l.tenloai, n.tennxb 
                FROM sach s 
                LEFT JOIN loai l ON s.maloai = l.maloai 
                LEFT JOIN nhaxb n ON s.manxb = n.manxb 
                ORDER BY s.masach";
        return $this->select($sql);
    }
    
    /**
     * Tìm kiếm sách
     * @param string $keyword Từ khóa
     * @return array
     */
    public function search($keyword) {
        $sql = "SELECT s.*, l.tenloai, n.tennxb 
                FROM sach s 
                LEFT JOIN loai l ON s.maloai = l.maloai 
                LEFT JOIN nhaxb n ON s.manxb = n.manxb 
                WHERE s.tensach LIKE :keyword OR s.mota LIKE :keyword";
        return $this->select($sql, [":keyword" => "%$keyword%"]);
    }
    
    /**
     * Đếm tổng số sách
     * @return int
     */
    public function count() {
        $sql = "SELECT COUNT(*) as total FROM sach";
        $result = $this->select($sql);
        return $result[0]['total'];
    }
    
    /**
     * Lấy sách có phân trang
     * @param int $page Trang hiện tại
     * @param int $perPage Số sách mỗi trang
     * @return array
     */
    public function getWithPagination($page = 1, $perPage = 6) {
        $offset = ($page - 1) * $perPage;
        $sql = "SELECT s.*, l.tenloai, n.tennxb 
                FROM sach s 
                LEFT JOIN loai l ON s.maloai = l.maloai 
                LEFT JOIN nhaxb n ON s.manxb = n.manxb 
                ORDER BY s.masach 
                LIMIT $offset, $perPage";
        return $this->select($sql);
    }
    
    /**
     * Tính tổng số trang
     * @param int $perPage Số sách mỗi trang
     * @return int
     */
    public function getTotalPages($perPage = 6) {
        $total = $this->count();
        return ceil($total / $perPage);
    }
    
    /**
     * Thêm sách mới
     * @param array $data Dữ liệu sách
     * @return int
     */
    public function add($data) {
        $sql = "INSERT INTO sach (masach, tensach, mota, gia, hinh, manxb, maloai) 
                VALUES (:masach, :tensach, :mota, :gia, :hinh, :manxb, :maloai)";
        return $this->insert($sql, $data);
    }
    
    /**
     * Cập nhật sách
     * @param array $data Dữ liệu cập nhật
     * @return int
     */
    public function edit($data) {
        $sql = "UPDATE sach SET tensach = :tensach, mota = :mota, gia = :gia, 
                hinh = :hinh, manxb = :manxb, maloai = :maloai 
                WHERE masach = :masach";
        return $this->update($sql, $data);
    }
    
    /**
     * Xóa sách
     * @param string $masach Mã sách
     * @return int
     */
    public function remove($masach) {
        $sql = "DELETE FROM sach WHERE masach = :masach";
        return $this->delete($sql, [":masach" => $masach]);
    }
    
    /**
     * Lấy danh sách loại sách
     * @return array
     */
    public function getCategories() {
        return $this->select("SELECT * FROM loai ORDER BY tenloai");
    }
    
    /**
     * Lấy danh sách NXB
     * @return array
     */
    public function getPublishers() {
        return $this->select("SELECT * FROM nhaxb ORDER BY tennxb");
    }
}
?>