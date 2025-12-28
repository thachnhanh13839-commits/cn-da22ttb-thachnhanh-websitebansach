<?php
require_once __DIR__ . '/../config/database.php';

class Book {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    // Lấy tất cả sách với phân trang
    public function getAllBooks($page = 1, $limit = 12, $filters = []) {
        $offset = ($page - 1) * $limit;
        $where = ["status = 'active'"];
        $params = [];
        
        // Lọc theo category
        if (!empty($filters['category_id'])) {
            $where[] = "category_id = ?";
            $params[] = $filters['category_id'];
        }
        
        // Tìm kiếm
        if (!empty($filters['search'])) {
            $where[] = "(title LIKE ? OR author LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        // Lọc theo giá
        if (!empty($filters['min_price'])) {
            $where[] = "price >= ?";
            $params[] = $filters['min_price'];
        }
        if (!empty($filters['max_price'])) {
            $where[] = "price <= ?";
            $params[] = $filters['max_price'];
        }
        
        $whereClause = implode(' AND ', $where);
        
        // Sắp xếp
        $orderBy = "created_at DESC";
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'price_asc':
                    $orderBy = "price ASC";
                    break;
                case 'price_desc':
                    $orderBy = "price DESC";
                    break;
                case 'name_asc':
                    $orderBy = "title ASC";
                    break;
                case 'popular':
                    $orderBy = "views DESC";
                    break;
            }
        }
        
        $sql = "SELECT b.*, c.name as category_name 
                FROM books b 
                LEFT JOIN categories c ON b.category_id = c.id 
                WHERE $whereClause 
                ORDER BY $orderBy 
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
    
    // Đếm tổng số sách
    public function countBooks($filters = []) {
        $where = ["status = 'active'"];
        $params = [];
        
        if (!empty($filters['category_id'])) {
            $where[] = "category_id = ?";
            $params[] = $filters['category_id'];
        }
        
        if (!empty($filters['search'])) {
            $where[] = "(title LIKE ? OR author LIKE ?)";
            $searchTerm = '%' . $filters['search'] . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        if (!empty($filters['min_price'])) {
            $where[] = "price >= ?";
            $params[] = $filters['min_price'];
        }
        if (!empty($filters['max_price'])) {
            $where[] = "price <= ?";
            $params[] = $filters['max_price'];
        }
        
        $whereClause = implode(' AND ', $where);
        $sql = "SELECT COUNT(*) as total FROM books WHERE $whereClause";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch()['total'];
    }
    
    // Lấy chi tiết sách
    public function getBookById($id) {
        $sql = "SELECT b.*, c.name as category_name, c.slug as category_slug
                FROM books b 
                LEFT JOIN categories c ON b.category_id = c.id 
                WHERE b.id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    // Lấy sách theo slug
    public function getBookBySlug($slug) {
        $sql = "SELECT b.*, c.name as category_name, c.slug as category_slug
                FROM books b 
                LEFT JOIN categories c ON b.category_id = c.id 
                WHERE b.slug = ? AND b.status = 'active' LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$slug]);
        return $stmt->fetch();
    }
    
    // Tăng lượt xem
    public function incrementViews($id) {
        $sql = "UPDATE books SET views = views + 1 WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
    
    // Lấy sách liên quan (cùng thể loại)
    public function getRelatedBooks($categoryId, $currentBookId, $limit = 4) {
        $sql = "SELECT * FROM books 
                WHERE category_id = ? AND id != ? AND status = 'active' 
                ORDER BY RAND() LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(2, $currentBookId, PDO::PARAM_INT);
        $stmt->bindValue(3, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // Lấy sách bán chạy
    public function getBestSellers($limit = 8) {
        $sql = "SELECT b.*, c.name as category_name, COUNT(od.id) as total_sold
                FROM books b
                LEFT JOIN categories c ON b.category_id = c.id
                LEFT JOIN order_details od ON b.id = od.book_id
                WHERE b.status = 'active'
                GROUP BY b.id
                ORDER BY total_sold DESC, b.views DESC
                LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // Lấy sách mới nhất
    public function getLatestBooks($limit = 8) {
        $sql = "SELECT b.*, c.name as category_name 
                FROM books b 
                LEFT JOIN categories c ON b.category_id = c.id 
                WHERE b.status = 'active' 
                ORDER BY b.created_at DESC 
                LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // Thêm sách mới (Admin)
    public function createBook($data) {
        $sql = "INSERT INTO books (title, slug, author, category_id, description, price, discount_price, image, pages, publisher, publish_year, stock) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['title'],
            $data['slug'],
            $data['author'],
            $data['category_id'],
            $data['description'],
            $data['price'],
            $data['discount_price'] ?? null,
            $data['image'] ?? null,
            $data['pages'] ?? null,
            $data['publisher'] ?? null,
            $data['publish_year'] ?? null,
            $data['stock'] ?? 0
        ]);
    }
    
    // Cập nhật sách (Admin)
    public function updateBook($id, $data) {
        $sql = "UPDATE books SET 
                title = ?, slug = ?, author = ?, category_id = ?, description = ?, 
                price = ?, discount_price = ?, pages = ?, publisher = ?, publish_year = ?, stock = ?";
        
        $params = [
            $data['title'],
            $data['slug'],
            $data['author'],
            $data['category_id'],
            $data['description'],
            $data['price'],
            $data['discount_price'] ?? null,
            $data['pages'] ?? null,
            $data['publisher'] ?? null,
            $data['publish_year'] ?? null,
            $data['stock'] ?? 0
        ];
        
        if (!empty($data['image'])) {
            $sql .= ", image = ?";
            $params[] = $data['image'];
        }
        
        $sql .= " WHERE id = ?";
        $params[] = $id;
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }
    
    // Xóa sách (Admin)
    public function deleteBook($id) {
        $sql = "DELETE FROM books WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }
    
    // Cập nhật trạng thái
    public function updateStatus($id, $status) {
        $sql = "UPDATE books SET status = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$status, $id]);
    }
    
    // Cập nhật số lượng tồn kho
    public function updateStock($id, $quantity) {
        $sql = "UPDATE books SET stock = stock - ? WHERE id = ? AND stock >= ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$quantity, $id, $quantity]);
    }
}
