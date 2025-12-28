<?php
// Lấy avatar của user nếu đã đăng nhập
$userAvatar = null;
if (isLoggedIn()) {
    require_once __DIR__ . '/../../models/User.php';
    $userModel = new User();
    $currentUser = $userModel->getUserById($_SESSION['user_id']);
    $userAvatar = $currentUser['avatar'] ?? null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'ThachNhanhBook - Nhà Sách Trực Tuyến' ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/jpeg" href="<?= SITE_URL ?>/public/images/logosach.jpg">
    <link rel="shortcut icon" type="image/jpeg" href="<?= SITE_URL ?>/public/images/logosach.jpg">
    <link rel="apple-touch-icon" href="<?= SITE_URL ?>/public/images/logosach.jpg">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= SITE_URL ?>/public/css/style.css">
    
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #1e40af;
            --success-color: #10b981;
            --danger-color: #ef4444;
            --warning-color: #f59e0b;
            --dark-color: #1f2937;
            --light-color: #ffffff;
            --border-color: #dbeafe;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            color: #374151;
            background-color: #fafafa;
            line-height: 1.6;
        }
        
        /* Navbar */
        .navbar {
            background: white;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
            backdrop-filter: blur(10px);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 3px solid #2563eb;
        }
        
        .navbar-brand {
            font-size: 1.75rem;
            font-weight: 700;
            color: #2563eb;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
        }
        
        .navbar-brand img {
            height: 48px;
            width: auto;
            transition: transform 0.2s;
        }
        
        .navbar-brand:hover img {
            transform: scale(1.03);
        }
        
        .navbar-brand .brand-name {
            font-size: 1.5rem;
            font-weight: 800;
            font-style: italic;
            letter-spacing: -0.5px;
        }
        
        .navbar-brand .brand-primary {
            color: #2563eb;
        }
        
        .navbar-brand .brand-secondary {
            color: #1e293b;
        }
        
        .navbar-brand:hover .brand-primary {
            color: #1d4ed8;
        }
        
        .navbar-nav .nav-link {
            color: #374151 !important;
            font-weight: 600;
            padding: 0.5rem 1rem !important;
            transition: all 0.3s;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            white-space: nowrap;
        }
        
        .navbar-nav .nav-link:hover {
            color: #2563eb !important;
            background: #eff6ff;
        }
        
        .navbar-nav .nav-link i {
            color: #2563eb;
            width: 20px;
            text-align: center;
        }
        
        .nav-user-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 0.5rem;
            border: 2px solid #2563eb;
        }
        
        .nav-user-initial {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: white;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.75rem;
            margin-right: 0.5rem;
            border: 2px solid #2563eb;
        }
        
        .search-form {
            max-width: 500px;
            position: relative;
        }
        
        .search-form input {
            border-radius: 3rem 0 0 3rem;
            border: none;
            padding: 0.7rem 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        
        .search-form input:focus {
            outline: none;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            transform: translateY(-1px);
        }
        
        /* Search Suggestions */
        .search-suggestions {
            position: absolute;
            top: 100%;
            left: 0;
            right: 60px;
            background: white;
            border-radius: 1rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            margin-top: 0.5rem;
            max-height: 400px;
            overflow-y: auto;
            z-index: 1000;
            display: none;
        }
        
        .search-suggestions.active {
            display: block;
        }
        
        .suggestion-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.75rem 1rem;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            color: inherit;
            border-bottom: 1px solid #f3f4f6;
        }
        
        .suggestion-item:last-child {
            border-bottom: none;
        }
        
        .suggestion-item:hover {
            background: #f8fafc;
        }
        
        .suggestion-image {
            width: 40px;
            height: 56px;
            object-fit: cover;
            border-radius: 0.25rem;
            flex-shrink: 0;
        }
        
        .suggestion-info {
            flex: 1;
            min-width: 0;
        }
        
        .suggestion-title {
            font-weight: 600;
            color: #1e293b;
            font-size: 0.9rem;
            margin-bottom: 0.125rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .suggestion-author {
            font-size: 0.8rem;
            color: #64748b;
        }
        
        .suggestion-empty {
            padding: 2rem;
            text-align: center;
            color: #94a3b8;
        }
        
        .suggestion-empty i {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: #cbd5e1;
        }
        
        .search-form button {
            border-radius: 0 3rem 3rem 0;
            border: none;
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            color: white;
            padding: 0.7rem 1.8rem;
            font-weight: 700;
            transition: all 0.3s;
            box-shadow: 0 2px 10px rgba(37, 99, 235, 0.3);
        }
        
        .search-form button:hover {
            background: linear-gradient(135deg, #1e40af 0%, #1e3a8a 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.5);
        }
        
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #f59e0b;
            color: white;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            font-size: 0.75rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 10px rgba(245, 158, 11, 0.6);
            animation: cartPulse 2s ease-in-out infinite;
            border: 2px solid white;
        }
        
        @keyframes cartPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        /* Alert Messages */
        .alert {
            border-radius: 1rem;
            border: none;
            padding: 1.2rem 1.8rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            animation: slideInDown 0.5s ease-out;
        }
        
        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .alert-success {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #065f46;
            border-left: 5px solid #10b981;
        }
        
        .alert-danger {
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            color: #7f1d1d;
            border-left: 5px solid #dc2626;
            font-weight: 600;
        }
        
        /* Toast Notifications - Enhanced Design */
        .toast-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 10000;
            min-width: 420px;
            max-width: 500px;
            background: white;
            border-radius: 1rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15), 0 0 0 1px rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            gap: 1.25rem;
            padding: 1.75rem;
            animation: toastSlideIn 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
            overflow: hidden;
        }
        
        @keyframes toastSlideIn {
            from {
                opacity: 0;
                transform: translateX(400px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }
        
        @keyframes toastSlideOut {
            from {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
            to {
                opacity: 0;
                transform: translateX(400px) scale(0.9);
            }
        }
        
        .toast-notification::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            width: 6px;
        }
        
        .toast-success::before {
            background: linear-gradient(180deg, #10b981, #059669);
            box-shadow: 0 0 20px rgba(16, 185, 129, 0.5);
        }
        
        .toast-error::before {
            background: linear-gradient(180deg, #ef4444, #dc2626);
            box-shadow: 0 0 20px rgba(239, 68, 68, 0.5);
        }
        
        .toast-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1.75rem;
            position: relative;
            animation: iconPulse 2s ease-in-out infinite;
        }
        
        @keyframes iconPulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }
        
        .toast-success .toast-icon {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #059669;
            box-shadow: 0 4px 20px rgba(16, 185, 129, 0.3);
        }
        
        .toast-success .toast-icon::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 2px solid #10b981;
            opacity: 0.3;
            animation: ripple 1.5s ease-out infinite;
        }
        
        @keyframes ripple {
            0% {
                transform: scale(1);
                opacity: 0.3;
            }
            100% {
                transform: scale(1.4);
                opacity: 0;
            }
        }
        
        .toast-error .toast-icon {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #dc2626;
            box-shadow: 0 4px 20px rgba(239, 68, 68, 0.3);
        }
        
        .toast-content {
            flex: 1;
        }
        
        .toast-title {
            font-size: 1.2rem;
            font-weight: 800;
            color: #1e293b;
            margin-bottom: 0.5rem;
            letter-spacing: -0.3px;
        }
        
        .toast-message {
            color: #64748b;
            font-size: 1rem;
            line-height: 1.6;
            font-weight: 500;
        }
        
        .toast-close {
            background: #f1f5f9;
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            color: #64748b;
            flex-shrink: 0;
        }
        
        .toast-close:hover {
            background: #e2e8f0;
            color: #1e293b;
            transform: rotate(90deg) scale(1.1);
        }
        
        @media (max-width: 576px) {
            .toast-notification {
                min-width: calc(100% - 40px);
                max-width: calc(100% - 40px);
                right: 20px;
                left: 20px;
            }
        }
        
        /* Footer */
        footer {
            background: white;
            color: #6b7280;
            padding: 3rem 0 1rem;
            margin-top: 4rem;
            border-top: 3px solid #2563eb;
            box-shadow: 0 -2px 15px rgba(0, 0, 0, 0.05);
        }
        
        footer h5 {
            color: #1f2937;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        footer a {
            color: #6b7280;
            text-decoration: none;
            transition: color 0.3s;
        }
        
        footer a:hover {
            color: #2563eb;
        }
        
        footer .fab {
            color: #2563eb;
            transition: all 0.3s;
        }
        
        footer .fab:hover {
            color: #1e40af;
            transform: scale(1.2);
        }
        
        footer .social-icons a {
            display: inline-block;
            width: 40px;
            height: 40px;
            line-height: 40px;
            text-align: center;
            border-radius: 50%;
            background: #eff6ff;
            transition: all 0.3s;
        }
        
        footer .social-icons a:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
        }
        
        footer .social-icons a:hover i {
            color: white !important;
        }
        
        footer .fas {
            color: #2563eb;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .search-form {
                margin: 1rem 0;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="<?= SITE_URL ?>">
                <img src="<?= SITE_URL ?>/public/images/logosach.jpg" alt="ThachNhanhBook Logo">
                <span class="brand-name">
                    <span class="brand-primary">ThachNhanh</span><span class="brand-secondary">Book</span>
                </span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- Search Form -->
                <form action="<?= SITE_URL ?>/search" method="GET" class="d-flex mx-auto search-form" id="searchForm">
                    <input type="text" name="q" class="form-control" placeholder="Tìm kiếm sách..." value="<?= $_GET['q'] ?? '' ?>" id="searchInput" autocomplete="off">
                    <button type="submit" class="btn">
                        <i class="fas fa-search"></i>
                    </button>
                    <div class="search-suggestions" id="searchSuggestions"></div>
                </form>
                
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= SITE_URL ?>">
                            <i class="fas fa-home"></i> Trang chủ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= SITE_URL ?>/books">
                            <i class="fas fa-book-open"></i> Sách
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= SITE_URL ?>/contact">
                            <i class="fas fa-phone-alt"></i> Liên hệ
                        </a>
                    </li>
                    <li class="nav-item position-relative">
                        <a class="nav-link" href="<?= SITE_URL ?>/cart">
                            <i class="fas fa-shopping-cart"></i> Giỏ hàng
                            <?php 
                            require_once __DIR__ . '/../../controllers/CartController.php';
                            $cartCount = CartController::getCartCount();
                            if ($cartCount > 0): 
                            ?>
                                <span class="cart-badge"><?= $cartCount ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    
                    <?php if (isLoggedIn()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <?php if (!empty($userAvatar)): ?>
                                    <img src="<?= SITE_URL ?>/public/uploads/avatars/<?= htmlspecialchars($userAvatar) ?>" alt="Avatar" class="nav-user-avatar">
                                <?php else: ?>
                                    <span class="nav-user-initial"><?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?></span>
                                <?php endif; ?>
                                <?= $_SESSION['user_name'] ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="<?= SITE_URL ?>/profile">
                                        <i class="fas fa-user-circle"></i>
                                        <span>Tài khoản</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="<?= SITE_URL ?>/my-orders">
                                        <i class="fas fa-shopping-bag"></i>
                                        <span>Đơn hàng</span>
                                    </a>
                                </li>
                                <?php if (isAdmin()): ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item" href="<?= SITE_URL ?>/admin">
                                            <i class="fas fa-cog"></i>
                                            <span>Quản trị</span>
                                        </a>
                                    </li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger" href="<?= SITE_URL ?>/logout">
                                        <i class="fas fa-sign-out-alt"></i>
                                        <span>Đăng xuất</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= SITE_URL ?>/login">
                                <i class="fas fa-sign-in-alt"></i> Đăng nhập
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= SITE_URL ?>/register">
                                <i class="fas fa-user-plus"></i> Đăng ký
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Toast Notifications (Outside container for proper positioning) -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="toast-notification toast-success" id="toastNotification">
            <div class="toast-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="toast-content">
                <div class="toast-title">Thành công!</div>
                <div class="toast-message"><?= $_SESSION['success'] ?></div>
            </div>
            <button class="toast-close" onclick="closeToast()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['errors'])): ?>
        <div class="toast-notification toast-error" id="toastNotification">
            <div class="toast-icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <div class="toast-content">
                <div class="toast-title">Lỗi!</div>
                <div class="toast-message">
                    <?php foreach ($_SESSION['errors'] as $error): ?>
                        <div><?= $error ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
            <button class="toast-close" onclick="closeToast()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <?php unset($_SESSION['errors']); ?>
    <?php endif; ?>
    
    <!-- Main Content -->
    <main class="py-4">
        <div class="container">
