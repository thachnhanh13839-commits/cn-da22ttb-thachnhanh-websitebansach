<?php
require_once __DIR__ . '/../config/database.php';

class Contact {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Tạo tin nhắn mới
    public function create($data) {
        $sql = "INSERT INTO contacts (name, email, phone, subject, message) 
                VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['name'],
            $data['email'],
            $data['phone'] ?? null,
            $data['subject'],
            $data['message']
        ]);
    }
    
    // Lấy tất cả tin nhắn (Admin)
    public function getAll($page = 1, $limit = 20, $status = null) {
        $offset = ($page - 1) * $limit;
        
        $where = "1=1";
        $params = [];
        
        if ($status) {
            $where .= " AND status = ?";
            $params[] = $status;
        }
        
        $sql = "SELECT * FROM contacts 
                WHERE $where 
                ORDER BY 
                    CASE status 
                        WHEN 'new' THEN 1 
                        WHEN 'read' THEN 2 
                        WHEN 'replied' THEN 3 
                    END,
                    created_at DESC 
                LIMIT ? OFFSET ?";
        
        $stmt = $this->db->prepare($sql);
        $params[] = $limit;
        $params[] = $offset;
        
        foreach ($params as $key => $value) {
            $stmt->bindValue($key + 1, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
        }
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Đếm tin nhắn
    public function count($status = null) {
        $where = "1=1";
        $params = [];
        
        if ($status) {
            $where .= " AND status = ?";
            $params[] = $status;
        }
        
        $sql = "SELECT COUNT(*) as total FROM contacts WHERE $where";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
    
    // Lấy chi tiết tin nhắn
    public function getById($id) {
        $sql = "SELECT c.*, u.full_name as replied_by_name 
                FROM contacts c
                LEFT JOIN users u ON c.replied_by = u.id
                WHERE c.id = ?";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // Đánh dấu đã đọc
    public function markAsRead($id) {
        $sql = "UPDATE contacts SET status = 'read' WHERE id = ? AND status = 'new'";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
    
    // Trả lời tin nhắn
    public function reply($id, $adminId, $reply) {
        $sql = "UPDATE contacts 
                SET status = 'replied', 
                    admin_reply = ?, 
                    replied_by = ?, 
                    replied_at = NOW() 
                WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$reply, $adminId, $id]);
    }
    
    // Xóa tin nhắn
    public function delete($id) {
        $sql = "DELETE FROM contacts WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
    
    // Đếm tin nhắn mới
    public function countNew() {
        return $this->count('new');
    }
}
