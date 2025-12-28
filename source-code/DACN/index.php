<?php
/**
 * Front Controller - Router
 * Điều hướng tất cả request
 */

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

// Lấy URI và loại bỏ query string
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri = str_replace('/DACN', '', $uri); // Nếu chạy trong subfolder
$uri = trim($uri, '/');

// Routing
$routes = [
    '' => ['BookController', 'index'],
    'books' => ['BookController', 'list'],
    'search' => ['BookController', 'search'],
    'contact' => ['BookController', 'contact'],
    'contact/send' => ['BookController', 'sendContact'],
    
    // Auth
    'register' => ['AuthController', 'showRegister'],
    'register-process' => ['AuthController', 'register'],
    'login' => ['AuthController', 'showLogin'],
    'login-process' => ['AuthController', 'login'],
    'logout' => ['AuthController', 'logout'],
    'profile' => ['AuthController', 'showProfile'],
    'profile-update' => ['AuthController', 'updateProfile'],
    'change-password' => ['AuthController', 'changePassword'],
    'update-avatar' => ['AuthController', 'updateAvatar'],
    
    // Cart
    'cart' => ['CartController', 'index'],
    'cart/add' => ['CartController', 'add'],
    'cart/update' => ['CartController', 'update'],
    'cart/remove' => ['CartController', 'remove'],
    'cart/clear' => ['CartController', 'clear'],
    
    // Orders
    'checkout' => ['OrderController', 'checkout'],
    'place-order' => ['OrderController', 'placeOrder'],
    'my-orders' => ['OrderController', 'myOrders'],
    
    // Reviews
    'review/add' => ['BookController', 'addReview'],
    
    // Admin
    'admin' => ['AdminController', 'dashboard'],
    'admin/books' => ['AdminController', 'books'],
    'admin/books/create' => ['AdminController', 'createBook'],
    'admin/orders' => ['AdminController', 'orders'],
    'admin/users' => ['AdminController', 'users'],
    'admin/categories' => ['AdminController', 'categories'],
    'admin/categories/create' => ['AdminController', 'createCategory'],
    'admin/reviews' => ['AdminController', 'reviews'],
    'admin/contacts' => ['AdminController', 'contacts'],
    'admin/contacts/reply' => ['AdminController', 'replyContact'],
    'admin/contacts/delete' => ['AdminController', 'deleteContact'],
    'admin/order-status' => ['AdminController', 'updateOrderStatus'],
    'admin/user-status' => ['AdminController', 'updateUserStatus'],
    'admin/review-status' => ['AdminController', 'updateReviewStatus'],
];

// Xử lý dynamic routes
if (preg_match('#^book/([a-z0-9-]+)$#', $uri, $matches)) {
    require_once __DIR__ . '/controllers/BookController.php';
    $controller = new BookController();
    $controller->detail($matches[1]);
    exit;
}

if (preg_match('#^orders/(\d+)$#', $uri, $matches)) {
    require_once __DIR__ . '/controllers/OrderController.php';
    $controller = new OrderController();
    $controller->detail($matches[1]);
    exit;
}

if (preg_match('#^admin/books/edit/(\d+)$#', $uri, $matches)) {
    require_once __DIR__ . '/controllers/AdminController.php';
    $controller = new AdminController();
    $controller->editBook($matches[1]);
    exit;
}

if (preg_match('#^admin/books/delete/(\d+)$#', $uri, $matches)) {
    require_once __DIR__ . '/controllers/AdminController.php';
    $controller = new AdminController();
    $controller->deleteBook($matches[1]);
    exit;
}

if (preg_match('#^admin/orders/(\d+)$#', $uri, $matches)) {
    require_once __DIR__ . '/controllers/AdminController.php';
    $controller = new AdminController();
    $controller->orderDetail($matches[1]);
    exit;
}

if (preg_match('#^admin/categories/delete/(\d+)$#', $uri, $matches)) {
    require_once __DIR__ . '/controllers/AdminController.php';
    $controller = new AdminController();
    $controller->deleteCategory($matches[1]);
    exit;
}

if (preg_match('#^orders/cancel/(\d+)$#', $uri, $matches)) {
    require_once __DIR__ . '/controllers/OrderController.php';
    $controller = new OrderController();
    $controller->cancel($matches[1]);
    exit;
}

// Static routes
if (isset($routes[$uri])) {
    list($controllerName, $method) = $routes[$uri];
    
    require_once __DIR__ . '/controllers/' . $controllerName . '.php';
    $controller = new $controllerName();
    $controller->$method();
} else {
    // 404 Not Found
    http_response_code(404);
    echo '<h1>404 - Không tìm thấy trang</h1>';
    echo '<a href="' . SITE_URL . '">Về trang chủ</a>';
}
