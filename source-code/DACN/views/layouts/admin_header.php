<?php
// Get pending orders count for notification badge
require_once __DIR__ . '/../../models/Order.php';
$orderModel = new Order();
$pendingOrdersCount = $orderModel->countPendingOrders();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Admin - ThachNhanhBook' ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #2563eb;
            --secondary-color: #1e40af;
            --sidebar-width: 260px;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f9fafb;
        }
        
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        
        .admin-sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
        }
        
        .admin-sidebar::-webkit-scrollbar {
            width: 6px;
        }
        
        .admin-sidebar::-webkit-scrollbar-thumb {
            background: rgba(37, 99, 235, 0.5);
            border-radius: 3px;
        }
        
        .admin-sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(37, 99, 235, 0.7);
        }
        
        .sidebar-header {
            padding: 2rem 1.5rem 2rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background: rgba(37, 99, 235, 0.1);
        }
        
        .sidebar-brand {
            font-size: 1.3rem;
            font-weight: 700;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.3s;
        }
        
        .sidebar-brand:hover {
            transform: translateX(3px);
        }
        
        .sidebar-brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.4);
            background: white;
            padding: 6px;
            flex-shrink: 0;
        }
        
        .sidebar-brand-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        .sidebar-brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.2;
        }
        
        .sidebar-brand-name {
            font-style: italic;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        
        .sidebar-brand-name .text-primary {
            color: #60a5fa !important;
        }
        
        .sidebar-brand-name .text-dark {
            color: #e2e8f0 !important;
        }
        
        .sidebar-brand-subtitle {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.6);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .sidebar-menu {
            padding: 1.5rem 0;
        }
        
        .menu-section-title {
            padding: 0.5rem 1.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.5);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 1rem;
        }
        
        .menu-item {
            padding: 0.875rem 1.5rem;
            margin: 0.25rem 0.75rem;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.875rem;
            transition: all 0.3s;
            border-radius: 0.75rem;
            font-weight: 500;
            position: relative;
            overflow: hidden;
        }
        
        .menu-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 3px;
            background: linear-gradient(180deg, #2563eb 0%, #1d4ed8 100%);
            transform: scaleY(0);
            transition: transform 0.3s;
        }
        
        .menu-item:hover,
        .menu-item.active {
            background: rgba(37, 99, 235, 0.15);
            color: white;
            transform: translateX(3px);
        }
        
        .menu-item:hover::before,
        .menu-item.active::before {
            transform: scaleY(1);
        }
        
        .menu-item i {
            width: 20px;
            text-align: center;
            font-size: 1.1rem;
        }
        
        .menu-item:hover i,
        .menu-item.active i {
            color: #60a5fa;
        }
        
        .menu-item-badge {
            margin-left: auto;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 0.25rem 0.5rem;
            border-radius: 1rem;
            min-width: 24px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(245, 158, 11, 0.4);
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                box-shadow: 0 2px 8px rgba(245, 158, 11, 0.4);
            }
            50% {
                transform: scale(1.05);
                box-shadow: 0 4px 12px rgba(245, 158, 11, 0.6);
            }
        }
        
        .menu-divider {
            border-color: rgba(255,255,255,0.1);
            margin: 1rem 1.5rem;
        }
        
        .admin-content {
            margin-left: var(--sidebar-width);
            flex: 1;
            padding: 2rem;
        }
        
        .admin-header {
            background: white;
            padding: 1rem 2rem;
            border-radius: 1rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <!-- Sidebar -->
        <div class="admin-sidebar">
            <div class="sidebar-header">
                <a href="<?= SITE_URL ?>/admin" class="sidebar-brand">
                    <div class="sidebar-brand-icon">
                        <img src="<?= SITE_URL ?>/public/images/logosach.jpg" alt="ThachNhanhBook Logo">
                    </div>
                    <div class="sidebar-brand-text">
                        <span class="sidebar-brand-name">
                            <span class="text-primary">ThachNhanh</span><span class="text-dark">Book</span>
                        </span>
                        <span class="sidebar-brand-subtitle">Admin Panel</span>
                    </div>
                </a>
            </div>
            
            <div class="sidebar-menu">
                <div class="menu-section-title">Tổng quan</div>
                <a href="<?= SITE_URL ?>/admin" class="menu-item">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
                
                <div class="menu-section-title">Quản lý</div>
                <a href="<?= SITE_URL ?>/admin/books" class="menu-item">
                    <i class="fas fa-book"></i>
                    <span>Quản lý sách</span>
                </a>
                
                <a href="<?= SITE_URL ?>/admin/categories" class="menu-item">
                    <i class="fas fa-tags"></i>
                    <span>Thể loại</span>
                </a>
                
                <a href="<?= SITE_URL ?>/admin/orders" class="menu-item">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Đơn hàng</span>
                    <?php if ($pendingOrdersCount > 0): ?>
                        <span class="menu-item-badge"><?= $pendingOrdersCount ?></span>
                    <?php endif; ?>
                </a>
                
                <a href="<?= SITE_URL ?>/admin/users" class="menu-item">
                    <i class="fas fa-users"></i>
                    <span>Người dùng</span>
                </a>
                
                <a href="<?= SITE_URL ?>/admin/reviews" class="menu-item">
                    <i class="fas fa-comments"></i>
                    <span>Đánh giá</span>
                </a>
                
                <a href="<?= SITE_URL ?>/admin/contacts" class="menu-item">
                    <i class="fas fa-envelope"></i>
                    <span>Tin nhắn</span>
                    <?php
                    require_once __DIR__ . '/../../models/Contact.php';
                    $contactModel = new Contact();
                    $newContactsCount = $contactModel->countNew();
                    if ($newContactsCount > 0):
                    ?>
                        <span class="menu-item-badge"><?= $newContactsCount ?></span>
                    <?php endif; ?>
                </a>
                
                <hr class="menu-divider">
                
                <a href="<?= SITE_URL ?>" class="menu-item">
                    <i class="fas fa-home"></i>
                    <span>Về trang chủ</span>
                </a>
                
                <a href="<?= SITE_URL ?>/logout" class="menu-item">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Đăng xuất</span>
                </a>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="admin-content">
            <div class="admin-header">
                <div>
                    <h5 class="mb-0">Xin chào, <?= $_SESSION['user_name'] ?>!</h5>
                    <small class="text-muted">Quản trị viên</small>
                </div>
                
                <div class="user-info">
                    <div class="user-avatar">
                        <?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?>
                    </div>
                    <div>
                        <div class="fw-bold"><?= $_SESSION['user_name'] ?></div>
                        <small class="text-muted"><?= $_SESSION['user_email'] ?></small>
                    </div>
                </div>
            </div>
            
            <?php 
            // Clear flash messages without displaying
            if (isset($_SESSION['success'])) unset($_SESSION['success']);
            if (isset($_SESSION['errors'])) unset($_SESSION['errors']);
            ?>
