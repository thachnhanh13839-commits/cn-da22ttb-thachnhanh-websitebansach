<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Book.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/Review.php';

class BookController {
    private $bookModel;
    private $categoryModel;
    private $reviewModel;
    
    public function __construct() {
        $this->bookModel = new Book();
        $this->categoryModel = new Category();
        $this->reviewModel = new Review();
    }
    
    // Trang chủ
    public function index() {
        $latestBooks = $this->bookModel->getLatestBooks(8);
        $bestSellers = $this->bookModel->getBestSellers(8);
        $categories = $this->categoryModel->getAllCategories();
        
        require_once __DIR__ . '/../views/home.php';
    }
    
    // Danh sách sách
    public function list() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $page = max(1, $page);
        
        $filters = [
            'category_id' => $_GET['category'] ?? null,
            'search' => $_GET['search'] ?? null,
            'min_price' => $_GET['min_price'] ?? null,
            'max_price' => $_GET['max_price'] ?? null,
            'sort' => $_GET['sort'] ?? 'created_at'
        ];
        
        $books = $this->bookModel->getAllBooks($page, ITEMS_PER_PAGE, $filters);
        $totalBooks = $this->bookModel->countBooks($filters);
        $totalPages = ceil($totalBooks / ITEMS_PER_PAGE);
        
        $categories = $this->categoryModel->getAllCategories();
        
        require_once __DIR__ . '/../views/books/list.php';
    }
    
    // Chi tiết sách
    public function detail($slug) {
        $book = $this->bookModel->getBookBySlug($slug);
        
        if (!$book) {
            $_SESSION['errors'] = ['Không tìm thấy sách'];
            redirect('/books');
        }
        
        // Tăng lượt xem
        $this->bookModel->incrementViews($book['id']);
        
        // Lấy sách liên quan
        $relatedBooks = $this->bookModel->getRelatedBooks($book['category_id'], $book['id'], 4);
        
        // Lấy đánh giá
        $reviews = $this->reviewModel->getReviewsByBook($book['id']);
        $ratingData = $this->reviewModel->getAverageRating($book['id']);
        
        require_once __DIR__ . '/../views/books/detail.php';
    }
    
    // Tìm kiếm
    public function search() {
        $keyword = $_GET['q'] ?? '';
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        
        $filters = ['search' => $keyword];
        $books = $this->bookModel->getAllBooks($page, ITEMS_PER_PAGE, $filters);
        $totalBooks = $this->bookModel->countBooks($filters);
        $totalPages = ceil($totalBooks / ITEMS_PER_PAGE);
        
        $categories = $this->categoryModel->getAllCategories();
        
        require_once __DIR__ . '/../views/books/search.php';
    }
    
    // Thêm đánh giá
    public function addReview() {
        if (!isLoggedIn() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/');
        }
        
        $bookId = (int)($_POST['book_id'] ?? 0);
        $rating = (int)($_POST['rating'] ?? 0);
        $comment = sanitize($_POST['comment'] ?? '');
        
        if ($bookId <= 0 || $rating < 1 || $rating > 5) {
            $_SESSION['errors'] = ['Dữ liệu không hợp lệ'];
            redirect('/books');
        }
        
        $data = [
            'book_id' => $bookId,
            'user_id' => $_SESSION['user_id'],
            'rating' => $rating,
            'comment' => $comment
        ];
        
        if ($this->reviewModel->createReview($data)) {
            $_SESSION['success'] = 'Đánh giá của bạn đang chờ duyệt';
        } else {
            $_SESSION['errors'] = ['Bạn đã đánh giá sách này rồi'];
        }
        
        $book = $this->bookModel->getBookById($bookId);
        redirect('/book/' . $book['slug']);
    }
    
    // Trang liên hệ
    public function contact() {
        require_once __DIR__ . '/../views/contact.php';
    }
    
    // Xử lý gửi tin nhắn liên hệ
    public function sendContact() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/contact');
        }
        
        require_once __DIR__ . '/../models/Contact.php';
        $contactModel = new Contact();
        
        $data = [
            'name' => sanitize($_POST['name'] ?? ''),
            'email' => sanitize($_POST['email'] ?? ''),
            'phone' => sanitize($_POST['phone'] ?? ''),
            'subject' => sanitize($_POST['subject'] ?? ''),
            'message' => sanitize($_POST['message'] ?? '')
        ];
        
        // Validate
        $errors = [];
        if (empty($data['name'])) $errors[] = 'Vui lòng nhập họ tên';
        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email không hợp lệ';
        }
        if (empty($data['subject'])) $errors[] = 'Vui lòng chọn chủ đề';
        if (empty($data['message'])) $errors[] = 'Vui lòng nhập nội dung';
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            redirect('/contact');
        }
        
        if ($contactModel->create($data)) {
            $_SESSION['success'] = 'Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi trong vòng 24h.';
        } else {
            $_SESSION['errors'] = ['Gửi tin nhắn thất bại. Vui lòng thử lại.'];
        }
        
        redirect('/contact');
    }
}
