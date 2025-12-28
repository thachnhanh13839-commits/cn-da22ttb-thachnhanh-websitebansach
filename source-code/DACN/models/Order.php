<?php
require_once __DIR__ . '/../config/database.php';

class Order {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Tạo đơn hàng mới
    public function createOrder($data) {
        try {
            $this->db->beginTransaction();
            
            // Tạo mã đơn hàng
            $orderCode = 'ORD' . time() . rand(1000, 9999);
            
            // Insert order
            $sql = "INSERT INTO orders (user_id, order_code, full_name, phone, address, note, total_amount, payment_method) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                $data['user_id'],
                $orderCode,
                $data['full_name'],
                $data['phone'],
                $data['address'],
                $data['note'] ?? null,
                $data['total_amount'],
                $data['payment_method'] ?? 'cod'
            ]);
            
            $orderId = $this->db->lastInsertId();
            
            // Insert order details
            $sql = "INSERT INTO order_details (order_id, book_id, quantity, price) VALUES (?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            
            foreach ($data['items'] as $item) {
                $stmt->execute([
                    $orderId,
                    $item['book_id'],
                    $item['quantity'],
                    $item['price']
                ]);
                
                // Cập nhật tồn kho
                $updateStock = "UPDATE books SET stock = stock - ? WHERE id = ?";
                $stmtStock = $this->db->prepare($updateStock);
                $stmtStock->execute([$item['quantity'], $item['book_id']]);
            }
            
            $this->db->commit();
            return $orderId;
            
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
    
    // Lấy đơn hàng theo user
    public function getOrdersByUser($userId, $page = 1, $limit = 10) {
        $offset = ($page - 1) * $limit;
        $sql = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $userId, PDO::PARAM_INT);
        $stmt->bindValue(2, $limit, PDO::PARAM_INT);
        $stmt->bindValue(3, $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // Lấy chi tiết đơn hàng
    public function getOrderById($id) {
        $sql = "SELECT o.*, u.full_name as user_name, u.email as user_email 
                FROM orders o 
                LEFT JOIN users u ON o.user_id = u.id 
                WHERE o.id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Lấy chi tiết sản phẩm trong đơn hàng
    public function getOrderDetails($orderId) {
        $sql = "SELECT od.*, b.title, b.image, b.author 
                FROM order_details od 
                LEFT JOIN books b ON od.book_id = b.id 
                WHERE od.order_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$orderId]);
        return $stmt->fetchAll();
    }
    
    // Lấy tất cả đơn hàng (Admin)
    public function getAllOrders($page = 1, $limit = 20, $filters = []) {
        $offset = ($page - 1) * $limit;
        $where = ["1=1"];
        $params = [];
        
        if (!empty($filters['status'])) {
            $where[] = "o.status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['search'])) {
            $where[] = "(o.order_code LIKE ? OR o.full_name LIKE ? OR o.phone LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $whereClause = implode(' AND ', $where);
        
        $sql = "SELECT o.*, u.email as user_email, u.avatar as user_avatar 
                FROM orders o 
                LEFT JOIN users u ON o.user_id = u.id 
                WHERE $whereClause 
                ORDER BY o.created_at DESC 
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
    
    // Đếm tổng đơn hàng
    public function countOrders($filters = []) {
        $where = ["1=1"];
        $params = [];
        
        if (!empty($filters['status'])) {
            $where[] = "o.status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['search'])) {
            $where[] = "(o.order_code LIKE ? OR o.full_name LIKE ? OR o.phone LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $whereClause = implode(' AND ', $where);
        $sql = "SELECT COUNT(*) as total FROM orders o WHERE $whereClause";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch()['total'];
    }
    
    // Cập nhật trạng thái đơn hàng
    public function updateStatus($id, $status) {
        $sql = "UPDATE orders SET status = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$status, $id]);
    }
    
    // Hủy đơn hàng
    public function cancelOrder($id, $userId = null) {
        // Nếu có userId, kiểm tra quyền sở hữu
        if ($userId) {
            $sql = "UPDATE orders SET status = 'cancelled' WHERE id = ? AND user_id = ? AND status = 'pending'";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$id, $userId]);
        } else {
            // Admin có thể hủy bất kỳ đơn nào
            $sql = "UPDATE orders SET status = 'cancelled' WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$id]);
        }
    }
    
    // Thống kê doanh thu
    public function getRevenue($startDate = null, $endDate = null) {
        $where = ["status = 'completed'"];
        $params = [];
        
        if ($startDate) {
            $where[] = "DATE(created_at) >= ?";
            $params[] = $startDate;
        }
        if ($endDate) {
            $where[] = "DATE(created_at) <= ?";
            $params[] = $endDate;
        }
        
        $whereClause = implode(' AND ', $where);
        
        $sql = "SELECT 
                    COUNT(*) as total_orders,
                    SUM(total_amount) as total_revenue,
                    AVG(total_amount) as avg_order_value
                FROM orders 
                WHERE $whereClause";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }
    
    // Thống kê theo ngày
    public function getRevenueByDate($days = 7) {
        $sql = "SELECT 
                    DATE(created_at) as date,
                    COUNT(*) as orders,
                    SUM(total_amount) as revenue
                FROM orders 
                WHERE status = 'completed' AND created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)
                GROUP BY DATE(created_at)
                ORDER BY date DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $days, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // Đếm số đơn hàng pending
    public function countPendingOrders() {
        $sql = "SELECT COUNT(*) as count FROM orders WHERE status = 'pending'";
        $stmt = $this->db->query($sql);
        $result = $stmt->fetch();
        return $result['count'] ?? 0;
    }
}
