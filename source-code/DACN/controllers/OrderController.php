<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../models/Book.php';

class OrderController {
    private $orderModel;
    private $bookModel;
    
    public function __construct() {
        $this->orderModel = new Order();
        $this->bookModel = new Book();
    }
    
    // Trang checkout
    public function checkout() {
        if (!isLoggedIn()) {
            $_SESSION['redirect_after_login'] = '/checkout';
            redirect('/login');
        }
        
        if (empty($_SESSION['cart'])) {
            $_SESSION['errors'] = ['Giỏ hàng trống'];
            redirect('/cart');
        }
        
        // Lấy thông tin giỏ hàng
        $cartItems = $this->getCartItems();
        $total = $this->getCartTotal();
        
        require_once __DIR__ . '/../views/orders/checkout.php';
    }
    
    // Xử lý đặt hàng
    public function placeOrder() {
        if (!isLoggedIn() || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('/');
        }
        
        if (empty($_SESSION['cart'])) {
            $_SESSION['errors'] = ['Giỏ hàng trống'];
            redirect('/cart');
        }
        
        $errors = [];
        
        // Validate
        $fullName = sanitize($_POST['full_name'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $address = sanitize($_POST['address'] ?? '');
        $note = sanitize($_POST['note'] ?? '');
        $paymentMethod = $_POST['payment_method'] ?? 'cod';
        
        if (empty($fullName)) $errors[] = 'Vui lòng nhập họ tên';
        if (empty($phone)) $errors[] = 'Vui lòng nhập số điện thoại';
        if (empty($address)) $errors[] = 'Vui lòng nhập địa chỉ';
        
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            redirect('/checkout');
        }
        
        // Chuẩn bị dữ liệu đơn hàng
        $cartItems = $this->getCartItems();
        $total = $this->getCartTotal();
        
        $orderData = [
            'user_id' => $_SESSION['user_id'],
            'full_name' => $fullName,
            'phone' => $phone,
            'address' => $address,
            'note' => $note,
            'total_amount' => $total,
            'payment_method' => $paymentMethod,
            'items' => []
        ];
        
        foreach ($cartItems as $item) {
            $orderData['items'][] = [
                'book_id' => $item['book']['id'],
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ];
        }
        
        // Tạo đơn hàng
        $orderId = $this->orderModel->createOrder($orderData);
        
        if ($orderId) {
            // Xóa giỏ hàng
            $_SESSION['cart'] = [];
            $_SESSION['order_success'] = true;
            $_SESSION['order_id'] = $orderId;
            redirect('/orders/' . $orderId);
        } else {
            $_SESSION['errors'] = ['Đặt hàng thất bại. Vui lòng thử lại.'];
            redirect('/checkout');
        }
    }
    
    // Danh sách đơn hàng của user
    public function myOrders() {
        if (!isLoggedIn()) {
            redirect('/login');
        }
        
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $orders = $this->orderModel->getOrdersByUser($_SESSION['user_id'], $page, 10);
        
        require_once __DIR__ . '/../views/orders/my-orders.php';
    }
    
    // Chi tiết đơn hàng
    public function detail($id) {
        if (!isLoggedIn()) {
            redirect('/login');
        }
        
        $order = $this->orderModel->getOrderById($id);
        
        if (!$order || ($order['user_id'] != $_SESSION['user_id'] && !isAdmin())) {
            $_SESSION['errors'] = ['Không tìm thấy đơn hàng'];
            redirect('/my-orders');
        }
        
        $orderDetails = $this->orderModel->getOrderDetails($id);
        
        require_once __DIR__ . '/../views/orders/detail.php';
    }
    
    // Hủy đơn hàng
    public function cancel($id) {
        if (!isLoggedIn()) {
            redirect('/login');
        }
        
        if ($this->orderModel->cancelOrder($id, $_SESSION['user_id'])) {
            $_SESSION['success'] = 'Cập nhật trạng thái thành công';
        } else {
            $_SESSION['errors'] = ['Không thể hủy đơn hàng này'];
        }
        
        redirect('/orders/' . $id);
    }
    
    // Helper functions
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
    
    private function getCartTotal() {
        $total = 0;
        $items = $this->getCartItems();
        
        foreach ($items as $item) {
            $total += $item['subtotal'];
        }
        
        return $total;
    }
}
