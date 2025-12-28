V<?php 
$pageTitle = 'Chi tiết đơn hàng - BookStore';
require_once __DIR__ . '/../layouts/header.php';

if (!isLoggedIn()) {
    redirect('/login');
}

$statusText = [
    'pending' => 'Chờ xác nhận',
    'processing' => 'Đang xử lý',
    'shipping' => 'Đang giao',
    'completed' => 'Hoàn thành',
    'cancelled' => 'Đã hủy'
];
?>

<style>
    .order-detail-wrapper {
        max-width: 1200px;
        margin: 0 auto;
    }
    

    .info-card {
        background: white;
        border-radius: 0.75rem;
        padding: 1.25rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border: 1px solid #e5e7eb;
        transition: all 0.3s;
    }
    
    .info-card:hover {
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.12);
        border-color: #2563eb;
        transform: translateY(-1px);
    }
    
    .info-card-title {
        font-size: 1rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #2563eb;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .info-card-title i {
        color: #2563eb;
        font-size: 0.95rem;
    }
    
    .info-table {
        width: 100%;
    }
    
    .info-table tr {
        border-bottom: 1px solid #f8fafc;
    }
    
    .info-table tr:last-child {
        border-bottom: none;
    }
    
    .info-table td {
        padding: 0.65rem 0;
        vertical-align: top;
    }
    
    .info-label {
        color: #64748b;
        font-weight: 500;
        width: 140px;
        font-size: 0.85rem;
    }
    
    .info-value {
        color: #1e293b;
        font-weight: 600;
        font-size: 0.85rem;
    }
    
    .products-card {
        background: white;
        border-radius: 1rem;
        padding: 2rem;
        box-shadow: 0 2px 15px rgba(0,0,0,0.06);
        border: 1px solid #e5e7eb;
        margin-bottom: 2rem;
    }
    
    .products-title {
        font-size: 1.3rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 3px solid #2563eb;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .products-title i {
        color: #2563eb;
    }
    
    .order-item {
        display: flex;
        gap: 1rem;
        padding: 1rem;
        border-radius: 0.5rem;
        background: #f9fafb;
        margin-bottom: 0.75rem;
        transition: all 0.3s;
        border: 2px solid transparent;
    }
    
    .order-item:hover {
        background: white;
        border-color: #2563eb;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.1);
        transform: translateX(3px);
    }
    
    .order-item:last-child {
        margin-bottom: 0;
    }
    
    .item-image {
        width: 70px;
        height: 95px;
        object-fit: cover;
        border-radius: 0.5rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        flex-shrink: 0;
    }
    
    .item-info {
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    
    .item-title {
        font-weight: 700;
        font-size: 0.95rem;
        margin-bottom: 0.25rem;
        color: #1e293b;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .item-author {
        color: #64748b;
        font-size: 0.8rem;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .item-details {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.75rem;
        margin-top: auto;
        padding-top: 0.75rem;
        border-top: 1px solid #e5e7eb;
    }
    
    .item-detail-box {
        text-align: center;
    }
    
    .item-detail-label {
        color: #64748b;
        font-size: 0.75rem;
        margin-bottom: 0.2rem;
        display: block;
    }
    
    .item-detail-value {
        color: #2563eb;
        font-weight: 700;
        font-size: 0.9rem;
    }
    
    .summary-card {
        background: white;
        border-radius: 1rem;
        padding: 2rem;
        box-shadow: 0 2px 15px rgba(0,0,0,0.06);
        border: 1px solid #e5e7eb;
        margin-bottom: 2rem;
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 0;
        border-bottom: 1px solid #f3f4f6;
        font-size: 1rem;
    }
    
    .summary-row:last-child {
        border-bottom: none;
    }
    
    .summary-label {
        color: #64748b;
        font-weight: 500;
    }
    
    .summary-value {
        font-weight: 700;
        color: #1e293b;
    }
    
    .summary-total-row {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        padding: 0.875rem 1rem;
        border-radius: 0.5rem;
        margin-top: 0.75rem;
        border: 2px solid #bfdbfe;
    }
    
    .summary-total-label {
        font-size: 0.95rem;
        font-weight: 700;
        color: #1e293b;
    }
    
    .summary-total {
        font-size: 1.4rem;
        font-weight: 800;
        color: #2563eb;
        letter-spacing: -0.5px;
    }
    
    .action-buttons {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }
    
    .btn-back {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        color: #475569;
        border: 2px solid #cbd5e1;
        padding: 0.875rem 2rem;
        border-radius: 0.75rem;
        font-weight: 700;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        position: relative;
        overflow: hidden;
    }
    
    .btn-back::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.5), transparent);
        transition: left 0.5s;
    }
    
    .btn-back:hover::before {
        left: 100%;
    }
    
    .btn-back:hover {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border-color: #2563eb;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.3);
    }
    
    .btn-back:hover i {
        color: white;
    }
    
    .btn-cancel {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        border: none;
        padding: 0.875rem 2rem;
        border-radius: 0.75rem;
        font-weight: 700;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
        text-decoration: none;
        position: relative;
        overflow: hidden;
    }
    
    .btn-cancel::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.5s;
    }
    
    .btn-cancel:hover::before {
        left: 100%;
    }
    
    .btn-cancel:hover {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
        color: white;
    }
    
    .btn-shop {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: white;
        border: none;
        padding: 0.875rem 2rem;
        border-radius: 0.75rem;
        font-weight: 600;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    }
    
    .btn-shop:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
        color: white;
    }
    
    @media (max-width: 768px) {
        .item-details {
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }
        
        .item-detail-box {
            text-align: left;
            display: flex;
            justify-content: space-between;
        }
    }
</style>

<div class="order-detail-wrapper">
    <!-- Order Info Card -->
    <div class="info-card mb-4">
        <div class="row">
            <div class="col-md-7 mb-3 mb-md-0">
                <h5 class="info-card-title">
                    <i class="fas fa-user-circle"></i>
                    Thông tin khách hàng
                </h5>
                <table class="info-table">
                    <tr>
                        <td class="info-label">Họ tên:</td>
                        <td class="info-value"><?= htmlspecialchars($order['full_name']) ?></td>
                    </tr>
                    <tr>
                        <td class="info-label">Số điện thoại:</td>
                        <td class="info-value"><?= htmlspecialchars($order['phone']) ?></td>
                    </tr>
                    <tr>
                        <td class="info-label">Địa chỉ:</td>
                        <td class="info-value"><?= htmlspecialchars($order['address']) ?></td>
                    </tr>
                    <?php if ($order['note']): ?>
                    <tr>
                        <td class="info-label">Ghi chú:</td>
                        <td class="info-value"><?= htmlspecialchars($order['note']) ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
            
            <div class="col-md-5">
                <h5 class="info-card-title">
                    <i class="fas fa-receipt"></i>
                    Thanh toán
                </h5>
                <table class="info-table">
                    <tr>
                        <td class="info-label">Phương thức:</td>
                        <td class="info-value"><?= $order['payment_method'] === 'cod' ? 'COD' : 'Online' ?></td>
                    </tr>
                    <tr>
                        <td class="info-label">Tạm tính:</td>
                        <td class="info-value"><?= formatPrice($order['total_amount']) ?></td>
                    </tr>
                    <tr>
                        <td class="info-label">Phí vận chuyển:</td>
                        <td class="info-value" style="color: #10b981;">Miễn phí</td>
                    </tr>
                </table>
                <div class="summary-total-row" style="margin-top: 0.75rem;">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="summary-total-label">Tổng cộng:</span>
                        <span class="summary-total"><?= formatPrice($order['total_amount']) ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Products -->
    <div class="products-card">
        <h5 class="products-title">
            <i class="fas fa-shopping-bag"></i>
            Sản phẩm đã đặt
        </h5>
        
        <?php foreach ($orderDetails as $item): ?>
            <div class="order-item">
                <img src="<?= getImageUrl($item['image']) ?>" alt="<?= htmlspecialchars($item['title']) ?>" class="item-image">
                <div class="item-info">
                    <div class="item-title"><?= htmlspecialchars($item['title']) ?></div>
                    <div class="item-author">
                        <i class="fas fa-user"></i>
                        <?= htmlspecialchars($item['author']) ?>
                    </div>
                    <div class="item-details">
                        <div class="item-detail-box">
                            <span class="item-detail-label">Số lượng</span>
                            <span class="item-detail-value">x<?= $item['quantity'] ?></span>
                        </div>
                        <div class="item-detail-box">
                            <span class="item-detail-label">Đơn giá</span>
                            <span class="item-detail-value"><?= formatPrice($item['price']) ?></span>
                        </div>
                        <div class="item-detail-box">
                            <span class="item-detail-label">Thành tiền</span>
                            <span class="item-detail-value"><?= formatPrice($item['price'] * $item['quantity']) ?></span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    

    <!-- Action Buttons -->
    <div class="action-buttons">
        <a href="<?= SITE_URL ?>/my-orders" class="btn-back">
            <i class="fas fa-arrow-left"></i>
            Quay lại
        </a>
        
        <?php if ($order['status'] === 'pending'): ?>
            <a href="<?= SITE_URL ?>/orders/cancel/<?= $order['id'] ?>" class="btn-cancel confirm-delete">
                <i class="fas fa-times-circle"></i>
                Hủy đơn hàng
            </a>
        <?php endif; ?>
        
        <?php if ($order['status'] === 'completed'): ?>
            <a href="<?= SITE_URL ?>/books" class="btn-shop">
                <i class="fas fa-shopping-cart"></i>
                Mua thêm
            </a>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
