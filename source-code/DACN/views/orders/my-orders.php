<?php 
$pageTitle = 'Đơn hàng của tôi - BookStore';
require_once __DIR__ . '/../layouts/header.php';

if (!isLoggedIn()) {
    redirect('/login');
}
?>

<style>
    .orders-page {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        padding: 3rem 0;
        min-height: 100vh;
    }
    
    .orders-container {
        background: white;
        border-radius: 1.5rem;
        padding: 2.5rem;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
    }
    
    .orders-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2.5rem;
        padding-bottom: 2rem;
        border-bottom: 3px solid #f1f5f9;
        position: relative;
    }
    
    .orders-header::after {
        content: '';
        position: absolute;
        bottom: -3px;
        left: 0;
        width: 80px;
        height: 3px;
        background: linear-gradient(90deg, #2563eb, #3b82f6);
        border-radius: 3px;
    }
    
    .orders-header h2 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .orders-header h2 i {
        color: #2563eb;
        font-size: 1.25rem;
    }
    
    .orders-count {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        color: #2563eb;
        padding: 0.5rem 1rem;
        border-radius: 1.5rem;
        font-weight: 600;
        font-size: 0.875rem;
        border: 2px solid #bfdbfe;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.12);
    }
    
    .order-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        padding: 1.25rem;
        margin-bottom: 1rem;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }
    
    .order-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: linear-gradient(180deg, #2563eb, #3b82f6);
        opacity: 0;
        transition: opacity 0.3s;
    }
    
    .order-card:hover {
        border-color: #2563eb;
        box-shadow: 0 12px 32px rgba(37, 99, 235, 0.15);
        transform: translateY(-4px);
    }
    
    .order-card:hover::before {
        opacity: 1;
    }
    
    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 0.875rem;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 1rem;
    }
    
    .order-code {
        font-size: 0.875rem;
        font-weight: 700;
        color: #1e293b;
        font-family: 'Courier New', monospace;
        background: #f8fafc;
        padding: 0.375rem 0.75rem;
        border-radius: 0.375rem;
        border: 1px solid #e2e8f0;
    }
    
    .order-date {
        font-size: 0.75rem;
        color: #64748b;
        margin-top: 0.25rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }
    
    .order-status {
        padding: 0.375rem 0.875rem;
        border-radius: 1.5rem;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    
    .status-pending { 
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #92400e;
        border: 2px solid #fbbf24;
    }
    .status-processing { 
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #1e40af;
        border: 2px solid #60a5fa;
    }
    .status-shipping { 
        background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
        color: #4338ca;
        border: 2px solid #818cf8;
    }
    .status-completed { 
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
        border: 2px solid #34d399;
    }
    .status-cancelled { 
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #991b1b;
        border: 2px solid #f87171;
    }
    
    .order-info {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.75rem;
        margin-bottom: 1rem;
    }
    
    @media (max-width: 768px) {
        .order-info {
            grid-template-columns: 1fr;
        }
    }
    
    .info-item {
        background: #f8fafc;
        padding: 0.625rem;
        border-radius: 0.5rem;
        border: 1px solid #e2e8f0;
        transition: all 0.2s;
    }
    
    .info-item:hover {
        border-color: #cbd5e1;
        background: white;
    }
    
    .info-label {
        color: #64748b;
        font-size: 0.7rem;
        margin-bottom: 0.25rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.375rem;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    
    .info-label i {
        font-size: 0.7rem;
        color: #2563eb;
    }
    
    .info-value {
        font-weight: 600;
        color: #1e293b;
        font-size: 0.875rem;
    }
    
    .order-total-item {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        border-color: #2563eb;
        border-width: 1px;
    }
    
    .order-total {
        font-size: 1.1rem;
        font-weight: 700;
        color: #2563eb;
    }
    
    .order-actions {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    
    .btn-view-detail {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: white;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.875rem;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25);
    }
    
    .btn-view-detail:hover {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35);
    }
    
    .btn-cancel-order {
        background: white;
        color: #dc2626;
        border: 1px solid #dc2626;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.875rem;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
    }
    
    .btn-cancel-order:hover {
        background: #dc2626;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.25);
    }
    
    .empty-orders {
        text-align: center;
        padding: 6rem 2rem;
    }
    
    .empty-orders-icon {
        width: 140px;
        height: 140px;
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2rem;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-10px);
        }
    }
    
    .empty-orders-icon i {
        font-size: 4rem;
        color: #cbd5e1;
    }
    
    .empty-orders h4 {
        font-size: 1.75rem;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 1rem;
    }
    
    .empty-orders p {
        color: #64748b;
        margin-bottom: 2.5rem;
        font-size: 1.1rem;
    }
</style>

<div class="orders-page">
<div class="container">
<div class="orders-container">
    <div class="orders-header">
        <h2><i class="fas fa-shopping-bag me-2"></i>Đơn hàng của tôi</h2>
        <?php if (!empty($orders)): ?>
            <span class="orders-count">
                <i class="fas fa-box me-1"></i><?= count($orders) ?> đơn hàng
            </span>
        <?php endif; ?>
    </div>
    
    <?php if (empty($orders)): ?>
        <div class="empty-orders">
            <div class="empty-orders-icon">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <h4>Bạn chưa có đơn hàng nào</h4>
            <p>Hãy bắt đầu mua sắm ngay!</p>
            <a href="<?= SITE_URL ?>/books" class="btn btn-primary btn-lg">
                <i class="fas fa-shopping-cart me-2"></i>Mua sắm ngay
            </a>
        </div>
    <?php else: ?>
        <?php foreach ($orders as $order): ?>
            <div class="order-card">
                <div class="order-header">
                    <div>
                        <div class="order-code"><?= $order['order_code'] ?></div>
                        <div class="order-date">
                            <i class="fas fa-clock me-1"></i><?= formatDate($order['created_at']) ?>
                        </div>
                    </div>
                    <?php
                    $statusClass = 'status-' . $order['status'];
                    $statusText = [
                        'pending' => 'Chờ xác nhận',
                        'processing' => 'Đang xử lý',
                        'shipping' => 'Đang giao',
                        'completed' => 'Hoàn thành',
                        'cancelled' => 'Đã hủy'
                    ];
                    $statusIcons = [
                        'pending' => 'fa-clock',
                        'processing' => 'fa-spinner',
                        'shipping' => 'fa-truck',
                        'completed' => 'fa-check-circle',
                        'cancelled' => 'fa-times-circle'
                    ];
                    ?>
                    <span class="order-status <?= $statusClass ?>">
                        <i class="fas <?= $statusIcons[$order['status']] ?>"></i>
                        <?= $statusText[$order['status']] ?>
                    </span>
                </div>
                
                <div class="order-info">
                    <div class="info-item">
                        <span class="info-label">
                            <i class="fas fa-user"></i>Người nhận
                        </span>
                        <span class="info-value"><?= htmlspecialchars($order['full_name']) ?></span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">
                            <i class="fas fa-phone"></i>Số điện thoại
                        </span>
                        <span class="info-value"><?= htmlspecialchars($order['phone']) ?></span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">
                            <i class="fas fa-map-marker-alt"></i>Địa chỉ
                        </span>
                        <span class="info-value"><?= htmlspecialchars($order['address']) ?></span>
                    </div>
                    
                    <div class="info-item order-total-item">
                        <span class="info-label">
                            <i class="fas fa-money-bill-wave"></i>Tổng tiền
                        </span>
                        <span class="order-total"><?= formatPrice($order['total_amount']) ?></span>
                    </div>
                </div>
                
                <div class="order-actions">
                    <a href="<?= SITE_URL ?>/orders/<?= $order['id'] ?>" class="btn-view-detail">
                        <i class="fas fa-eye"></i>Xem chi tiết
                    </a>
                    
                    <?php if ($order['status'] === 'pending'): ?>
                        <a href="<?= SITE_URL ?>/orders/cancel/<?= $order['id'] ?>" class="btn-cancel-order confirm-delete">
                            <i class="fas fa-times"></i>Hủy đơn
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
</div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
