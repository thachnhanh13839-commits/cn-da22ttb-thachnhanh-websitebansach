<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Book.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Review.php';

class AdminController {
    private $bookModel;
    private $categoryModel;
    private $orderModel;
    private $userModel;
    private $reviewModel;
    
    public function __construct() {
        // Kiểm tra quyền admin
        if (!isAdmin()) {
            $_SESSION['errors'] = ['Bạn không có quyền truy cập'];
            redirect('/');
        }
        
        $this->bookModel = new Book();
        $this->categoryModel = new Category();
        $this->orderModel = new Order();
        $this->userModel = new User();
        $this->reviewModel = new Review();
    }
    
    // Dashboard
    public function dashboard() {
        // Thống kê tổng quan
        $stats = [
            'total_books' => $this->bookModel->countBooks([]),
            'total_users' => $this->userModel->countUsers(),
            'total_orders' => $this->orderModel->countOrders([]),
            'revenue' => $this->orderModel->getRevenue()
        ];
        
        // Doanh thu 7 ngày gần nhất
        $revenueChart = $this->orderModel->getRevenueByDate(7);
        
        // Đơn hàng mới nhất
        $latestOrders = $this->orderModel->getAllOrders(1, 5);
        
        require_once __DIR__ . '/../views/admin/dashboard.php';
    }
    
    // ========== QUẢN LÝ SÁCH ==========
    
    public function books() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $filters = ['search' => $_GET['search'] ?? null];
        
        $books = $this->bookModel->getAllBooks($page, 20, $filters);
        $totalBooks = $this->bookModel->countBooks($filters);
        $totalPages = ceil($totalBooks / 20);
        
        require_once __DIR__ . '/../views/admin/books/list.php';
    }
    
    public function createBook() {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $categories = $this->categoryModel->getAllCategories();
            require_once __DIR__ . '/../views/admin/books/create.php';
            return;
        }
        
        // POST - Xử lý thêm sách
        $errors = [];
        
        $title = sanitize($_POST['title'] ?? '');
        $author = sanitize($_POST['author'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $description = sanitize($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $discountPrice = !empty($_POST['discount_price']) ? (float)$_POST['discount_price'] : null;
        $pages = !empty($_POST['pages']) ? (int)$_POST['pages'] : null;
        $publisher = sanitize($_POST['publisher'] ?? '');
        $publishYear = !empty($_POST['publish_year']) ? (int)$_POST['publish_year'] : null;
        $stock = (int)($_POST['stock'] ?? 0);
        
        if (empty($title)) $errors[] = 'Vui lòng nhập tên sách';
        if (empty($author)) $errors[] = 'Vui lòng nhập tác giả';
        if ($categoryId <= 0) $errors[] = 'Vui lòng chọn thể loại';
        if ($price <= 0) $errors[] = 'Giá phải lớn hơn 0';
        
        // Upload ảnh
        $image = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $image = uploadImage($_FILES['image'], 'books');
            if (!$image) {
                $errors[] = 'Upload ảnh thất bại';
            }
        }
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            redirect('/admin/books/create');
        }
        
        $data = [
            'title' => $title,
            'slug' => generateSlug($title),
            'author' => $author,
            'category_id' => $categoryId,
            'description' => $description,
            'price' => $price,
            'discount_price' => $discountPrice,
            'image' => $image,
            'pages' => $pages,
            'publisher' => $publisher,
            'publish_year' => $publishYear,
            'stock' => $stock
        ];
        
        if ($this->bookModel->createBook($data)) {
            $_SESSION['success'] = 'Thêm sách thành công';
            redirect('/admin/books');
        } else {
            $_SESSION['errors'] = ['Thêm sách thất bại'];
            redirect('/admin/books/create');
        }
    }
    
    public function editBook($id) {
        $book = $this->bookModel->getBookById($id);
        if (!$book) {
            $_SESSION['errors'] = ['Không tìm thấy sách'];
            redirect('/admin/books');
        }
        
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $categories = $this->categoryModel->getAllCategories();
            require_once __DIR__ . '/../views/admin/books/edit.php';
            return;
        }
        
        // POST - Xử lý cập nhật
        $errors = [];
        
        $title = sanitize($_POST['title'] ?? '');
        $author = sanitize($_POST['author'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $description = sanitize($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $discountPrice = !empty($_POST['discount_price']) ? (float)$_POST['discount_price'] : null;
        $pages = !empty($_POST['pages']) ? (int)$_POST['pages'] : null;
        $publisher = sanitize($_POST['publisher'] ?? '');
        $publishYear = !empty($_POST['publish_year']) ? (int)$_POST['publish_year'] : null;
        $stock = (int)($_POST['stock'] ?? 0);
        
        if (empty($title)) $errors[] = 'Vui lòng nhập tên sách';
        if (empty($author)) $errors[] = 'Vui lòng nhập tác giả';
        if ($categoryId <= 0) $errors[] = 'Vui lòng chọn thể loại';
        if ($price <= 0) $errors[] = 'Giá phải lớn hơn 0';
        
        // Upload ảnh mới (nếu có)
        $image = $book['image'];
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $newImage = uploadImage($_FILES['image'], 'books');
            if ($newImage) {
                $image = $newImage;
            }
        }
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            redirect('/admin/books/edit/' . $id);
        }
        
        $data = [
            'title' => $title,
            'slug' => generateSlug($title),
            'author' => $author,
            'category_id' => $categoryId,
            'description' => $description,
            'price' => $price,
            'discount_price' => $discountPrice,
            'image' => $image,
            'pages' => $pages,
            'publisher' => $publisher,
            'publish_year' => $publishYear,
            'stock' => $stock
        ];
        
        if ($this->bookModel->updateBook($id, $data)) {
            $_SESSION['success'] = 'Cập nhật sách thành công';
            redirect('/admin/books');
        } else {
            $_SESSION['errors'] = ['Cập nhật thất bại'];
            redirect('/admin/books/edit/' . $id);
        }
    }
    
    public function deleteBook($id) {
        if ($this->bookModel->deleteBook($id)) {
            $_SESSION['success'] = 'Xóa sách thành công';
        } else {
            $_SESSION['errors'] = ['Xóa sách thất bại'];
        }
        redirect('/admin/books');
    }
    
    // ========== QUẢN LÝ ĐƠN HÀNG ==========
    
    public function orders() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $filters = [
            'status' => $_GET['status'] ?? null,
            'search' => $_GET['search'] ?? null
        ];
        
        $orders = $this->orderModel->getAllOrders($page, 20, $filters);
        $totalOrders = $this->orderModel->countOrders($filters);
        $totalPages = ceil($totalOrders / 20);
        
        require_once __DIR__ . '/../views/admin/orders/list.php';
    }
    
    public function orderDetail($id) {
        $order = $this->orderModel->getOrderById($id);
        if (!$order) {
            $_SESSION['errors'] = ['Không tìm thấy đơn hàng'];
            redirect('/admin/orders');
        }
        
        $orderDetails = $this->orderModel->getOrderDetails($id);
        
        require_once __DIR__ . '/../views/admin/orders/detail.php';
    }
    
    public function updateOrderStatus() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/admin/orders');
        }
        
        $orderId = (int)($_POST['order_id'] ?? 0);
        $status = $_POST['status'] ?? '';
        
        if ($this->orderModel->updateStatus($orderId, $status)) {
            $_SESSION['success'] = 'Cập nhật trạng thái thành công';
        } else {
            $_SESSION['errors'] = ['Cập nhật thất bại'];
        }
        
        redirect('/admin/orders/' . $orderId);
    }
    
    // ========== QUẢN LÝ NGƯỜI DÙNG ==========
    
    public function users() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $users = $this->userModel->getAllUsers($page, 20);
        $totalUsers = $this->userModel->countUsers();
        $totalPages = ceil($totalUsers / 20);
        
        require_once __DIR__ . '/../views/admin/users/list.php';
    }
    
    public function updateUserStatus() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/admin/users');
        }
        
        $userId = (int)($_POST['user_id'] ?? 0);
        $status = $_POST['status'] ?? '';
        
        if ($this->userModel->updateStatus($userId, $status)) {
            $_SESSION['success'] = 'Cập nhật trạng thái thành công';
        } else {
            $_SESSION['errors'] = ['Cập nhật thất bại'];
        }
        
        redirect('/admin/users');
    }
    
    // ========== QUẢN LÝ THỂ LOẠI ==========
    
    public function categories() {
        $categories = $this->categoryModel->getAllCategories();
        require_once __DIR__ . '/../views/admin/categories/list.php';
    }
    
    public function createCategory() {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            require_once __DIR__ . '/../views/admin/categories/create.php';
            return;
        }
        
        $name = sanitize($_POST['name'] ?? '');
        $description = sanitize($_POST['description'] ?? '');
        
        if (empty($name)) {
            $_SESSION['errors'] = ['Vui lòng nhập tên thể loại'];
            redirect('/admin/categories/create');
        }
        
        $data = [
            'name' => $name,
            'slug' => generateSlug($name),
            'description' => $description
        ];
        
        if ($this->categoryModel->createCategory($data)) {
            $_SESSION['success'] = 'Thêm thể loại thành công';
            redirect('/admin/categories');
        } else {
            $_SESSION['errors'] = ['Thêm thất bại'];
            redirect('/admin/categories/create');
        }
    }
    
    public function deleteCategory($id) {
        if ($this->categoryModel->deleteCategory($id)) {
            $_SESSION['success'] = 'Xóa thể loại thành công';
        } else {
            $_SESSION['errors'] = ['Không thể xóa thể loại này (còn sách)'];
        }
        redirect('/admin/categories');
    }
    
    // ========== QUẢN LÝ ĐÁNH GIÁ ==========
    
    public function reviews() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $status = $_GET['status'] ?? null;
        
        $reviews = $this->reviewModel->getAllReviews($page, 20, $status);
        
        require_once __DIR__ . '/../views/admin/reviews/list.php';
    }
    
    public function updateReviewStatus() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/admin/reviews');
        }
        
        $reviewId = (int)($_POST['review_id'] ?? 0);
        $status = $_POST['status'] ?? '';
        
        if ($this->reviewModel->updateStatus($reviewId, $status)) {
            $_SESSION['success'] = 'Cập nhật trạng thái thành công';
        } else {
            $_SESSION['errors'] = ['Cập nhật thất bại'];
        }
        
        redirect('/admin/reviews');
    }
    
    // ========== QUẢN LÝ TIN NHẮN LIÊN HỆ ==========
    
    public function contacts() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $status = $_GET['status'] ?? null;
        
        require_once __DIR__ . '/../models/Contact.php';
        $contactModel = new Contact();
        
        $contacts = $contactModel->getAll($page, 20, $status);
        $totalContacts = $contactModel->count($status);
        $totalPages = ceil($totalContacts / 20);
        
        // Đếm theo trạng thái
        $newCount = $contactModel->count('new');
        $readCount = $contactModel->count('read');
        $repliedCount = $contactModel->count('replied');
        
        require_once __DIR__ . '/../views/admin/contacts/list.php';
    }
    
    public function replyContact() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/admin/contacts');
        }
        
        require_once __DIR__ . '/../models/Contact.php';
        $contactModel = new Contact();
        
        $contactId = (int)($_POST['contact_id'] ?? 0);
        $reply = sanitize($_POST['reply'] ?? '');
        
        if (empty($reply)) {
            $_SESSION['errors'] = ['Vui lòng nhập nội dung trả lời'];
            redirect('/admin/contacts');
        }
        
        if ($contactModel->reply($contactId, $_SESSION['user_id'], $reply)) {
            $_SESSION['success'] = 'Đã trả lời tin nhắn thành công';
        } else {
            $_SESSION['errors'] = ['Trả lời thất bại'];
        }
        
        redirect('/admin/contacts');
    }
    
    public function deleteContact() {
        $id = (int)($_GET['id'] ?? 0);
        
        require_once __DIR__ . '/../models/Contact.php';
        $contactModel = new Contact();
        
        if ($contactModel->delete($id)) {
            $_SESSION['success'] = 'Đã xóa tin nhắn';
        } else {
            $_SESSION['errors'] = ['Xóa thất bại'];
        }
        
        redirect('/admin/contacts');
    }
}
