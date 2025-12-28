<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Book.php';

class CartController {
    private $bookModel;
    
    public function __construct() {
        $this->bookModel = new Book();
        
        // Khởi tạo giỏ hàng trong session
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }
    
    // Hiển thị giỏ hàng
    public function index() {
        $cartItems = $this->getCartItems();
        $total = $this->getCartTotal();
        
        require_once __DIR__ . '/../views/cart/index.php';
    }
    
    // Thêm vào giỏ hàng
    public function add() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/cart');
        }
        
        $bookId = (int)($_POST['book_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);
        $buyNow = isset($_POST['buy_now']) && $_POST['buy_now'] == '1';
        
        if ($bookId <= 0 || $quantity <= 0) {
            $_SESSION['errors'] = ['Dữ liệu không hợp lệ'];
            redirect('/books');
        }
        
        // Kiểm tra sách tồn tại
        $book = $this->bookModel->getBookById($bookId);
        if (!$book || $book['status'] !== 'active') {
            $_SESSION['errors'] = ['Sách không tồn tại'];
            redirect('/books');
        }
        
        // Kiểm tra tồn kho
        $currentQty = $_SESSION['cart'][$bookId] ?? 0;
        if ($currentQty + $quantity > $book['stock']) {
            $_SESSION['errors'] = ['Số lượng vượt quá tồn kho'];
            redirect('/book/' . $book['slug']);
        }
        
        // Thêm vào giỏ
        if (isset($_SESSION['cart'][$bookId])) {
            $_SESSION['cart'][$bookId] += $quantity;
        } else {
            $_SESSION['cart'][$bookId] = $quantity;
        }
        
        // Nếu là mua ngay, chuyển thẳng đến trang thanh toán
        if ($buyNow) {
            redirect('/checkout');
            return;
        }
        
        // Set flag để hiển thị modal
        $_SESSION['cart_added'] = true;
        
        // Redirect về trang trước hoặc giỏ hàng
        $referer = $_SERVER['HTTP_REFERER'] ?? SITE_URL . '/cart';
        header("Location: $referer");
        exit();
    }
    
    // Cập nhật số lượng
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/cart');
        }
        
        $bookId = (int)($_POST['book_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 0);
        
        if ($bookId <= 0) {
            redirect('/cart');
        }
        
        if ($quantity <= 0) {
            unset($_SESSION['cart'][$bookId]);
        } else {
            // Kiểm tra tồn kho
            $book = $this->bookModel->getBookById($bookId);
            if ($quantity > $book['stock']) {
                $_SESSION['errors'] = ['Số lượng vượt quá tồn kho'];
            } else {
                $_SESSION['cart'][$bookId] = $quantity;
                $_SESSION['success'] = 'Đã cập nhật giỏ hàng';
            }
        }
        
        redirect('/cart');
    }
    
    // Xóa khỏi giỏ hàng
    public function remove() {
        $bookId = (int)($_GET['id'] ?? 0);
        
        if ($bookId > 0 && isset($_SESSION['cart'][$bookId])) {
            unset($_SESSION['cart'][$bookId]);
            $_SESSION['success'] = 'Đã xóa khỏi giỏ hàng';
        }
        
        redirect('/cart');
    }
    
    // Xóa toàn bộ giỏ hàng
    public function clear() {
        $_SESSION['cart'] = [];
        $_SESSION['success'] = 'Đã xóa toàn bộ giỏ hàng';
        redirect('/cart');
    }
    
    // Lấy thông tin các sản phẩm trong giỏ
    private function getCartItems() {
        $items = [];
        
        if (empty($_SESSION['cart'])) {
            return $items;
        }
        
        foreach ($_SESSION['cart'] as $bookId => $quantity) {
            $book = $this->bookModel->getBookById($bookId);
            if ($book && $book['status'] === 'active') {
                $price = $book['discount_price'] ?? $book['price'];
                $items[] = [
                    'book' => $book,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $price * $quantity
                ];
            }
        }
        
        return $items;
    }
    
    // Tính tổng tiền giỏ hàng
    private function getCartTotal() {
        $total = 0;
        $items = $this->getCartItems();
        
        foreach ($items as $item) {
            $total += $item['subtotal'];
        }
        
        return $total;
    }
    
    // Đếm số lượng sản phẩm trong giỏ
    public static function getCartCount() {
        return array_sum($_SESSION['cart'] ?? []);
    }
}
