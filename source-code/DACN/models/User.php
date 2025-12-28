<?php
require_once __DIR__ . '/../config/database.php';

class User {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Đăng ký user mới
    public function register($data) {
        $sql = "INSERT INTO users (full_name, email, phone, password) VALUES (?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        $hashedPassword = password_hash($data['password'], PASSWORD_HASH_ALGO);
        return $stmt->execute([
            $data['full_name'],
            $data['email'],
            $data['phone'],
            $hashedPassword
        ]);
    }
    
    // Đăng nhập
    public function login($email, $password) {
        $sql = "SELECT * FROM users WHERE email = ? AND status = 'active' LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }
    
    // Kiểm tra email đã tồn tại
    public function emailExists($email) {
        $sql = "SELECT id FROM users WHERE email = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$email]);
        return $stmt->fetch() !== false;
    }
    
    // Lấy thông tin user theo ID
    public function getUserById($id) {
        $sql = "SELECT * FROM users WHERE id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Cập nhật thông tin user
    public function updateProfile($id, $data) {
        $sql = "UPDATE users SET full_name = ?, phone = ?, address = ?, district = ?, city = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['full_name'],
            $data['phone'],
            $data['address'] ?? null,
            $data['district'] ?? null,
            $data['city'] ?? null,
            $id
        ]);
    }
    
    // Đổi mật khẩu
    public function changePassword($id, $newPassword) {
        $sql = "UPDATE users SET password = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $hashedPassword = password_hash($newPassword, PASSWORD_HASH_ALGO);
        return $stmt->execute([$hashedPassword, $id]);
    }
    
    // Cập nhật avatar
    public function updateAvatar($id, $filename) {
        $sql = "UPDATE users SET avatar = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$filename, $id]);
    }
    
    // Lấy tất cả users (cho admin)
    public function getAllUsers($page = 1, $limit = 20) {
        $offset = ($page - 1) * $limit;
        $sql = "SELECT id, full_name, email, phone, avatar, role, status, created_at 
                FROM users ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->bindValue(2, $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // Đếm tổng số users
    public function countUsers() {
        $sql = "SELECT COUNT(*) as total FROM users";
        $stmt = $this->db->query($sql);
        return $stmt->fetch()['total'];
    }
    
    // Cập nhật trạng thái user (admin)
    public function updateStatus($id, $status) {
        $sql = "UPDATE users SET status = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$status, $id]);
    }
    
    // Xóa user
    public function deleteUser($id) {
        $sql = "DELETE FROM users WHERE id = ? AND role != 'admin'";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
}
