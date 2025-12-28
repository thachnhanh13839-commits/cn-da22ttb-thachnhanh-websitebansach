<?php
require_once __DIR__ . '/../config/database.php';

class Review {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Thêm đánh giá mới
    public function createReview($data) {
        // Kiểm tra user đã đánh giá sách này chưa
        $check = "SELECT id FROM reviews WHERE book_id = ? AND user_id = ? LIMIT 1";
        $stmt = $this->db->prepare($check);
        $stmt->execute([$data['book_id'], $data['user_id']]);
        
        if ($stmt->fetch()) {
            return false; // Đã đánh giá rồi
        }
        
        $sql = "INSERT INTO reviews (book_id, user_id, rating, comment) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['book_id'],
            $data['user_id'],
            $data['rating'],
            $data['comment'] ?? null
        ]);
    }
    
    // Lấy đánh giá theo sách
    public function getReviewsByBook($bookId, $status = 'approved') {
        $sql = "SELECT r.*, u.full_name as user_name, u.avatar as user_avatar 
                FROM reviews r 
                LEFT JOIN users u ON r.user_id = u.id 
                WHERE r.book_id = ? AND r.status = ? 
                ORDER BY r.created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$bookId, $status]);
        return $stmt->fetchAll();
    }
    
    // Lấy điểm trung bình của sách
    public function getAverageRating($bookId) {
        $sql = "SELECT 
                    AVG(rating) as avg_rating,
                    COUNT(*) as total_reviews
                FROM reviews 
                WHERE book_id = ? AND status = 'approved'";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$bookId]);
        return $stmt->fetch();
    }
    
    // Lấy tất cả đánh giá (Admin)
    public function getAllReviews($page = 1, $limit = 20, $status = null) {
        $offset = ($page - 1) * $limit;
        $where = "1=1";
        $params = [];
        
        if ($status) {
            $where = "r.status = ?";
            $params[] = $status;
        }
        
        $sql = "SELECT r.*, u.full_name as user_name, u.avatar as user_avatar, b.title as book_title 
                FROM reviews r 
                LEFT JOIN users u ON r.user_id = u.id 
                LEFT JOIN books b ON r.book_id = b.id 
                WHERE $where 
                ORDER BY r.created_at DESC 
                LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        $params[] = $limit;
        $params[] = $offset;
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key + 1, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // Cập nhật trạng thái đánh giá
    public function updateStatus($id, $status) {
        $sql = "UPDATE reviews SET status = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$status, $id]);
    }
    
    // Xóa đánh giá
    public function deleteReview($id) {
        $sql = "DELETE FROM reviews WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
}
