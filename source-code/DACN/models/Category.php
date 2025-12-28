<?php
require_once __DIR__ . '/../config/database.php';

class Category {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Lấy tất cả thể loại
    public function getAllCategories() {
        $sql = "SELECT c.*, COUNT(b.id) as book_count 
                FROM categories c 
                LEFT JOIN books b ON c.id = b.category_id AND b.status = 'active'
                GROUP BY c.id 
                ORDER BY c.name ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }
    
    // Lấy thể loại theo ID
    public function getCategoryById($id) {
        $sql = "SELECT * FROM categories WHERE id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Lấy thể loại theo slug
    public function getCategoryBySlug($slug) {
        $sql = "SELECT * FROM categories WHERE slug = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$slug]);
        return $stmt->fetch();
    }
    
    // Thêm thể loại mới
    public function createCategory($data) {
        $sql = "INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['name'],
            $data['slug'],
            $data['description'] ?? null
        ]);
    }
    
    // Cập nhật thể loại
    public function updateCategory($id, $data) {
        $sql = "UPDATE categories SET name = ?, slug = ?, description = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['name'],
            $data['slug'],
            $data['description'] ?? null,
            $id
        ]);
    }
    
    // Xóa thể loại
    public function deleteCategory($id) {
        // Kiểm tra xem có sách nào thuộc thể loại này không
        $sql = "SELECT COUNT(*) as count FROM books WHERE category_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        
        if ($result['count'] > 0) {
            return false; // Không thể xóa vì còn sách
        }
        
        $sql = "DELETE FROM categories WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
}
