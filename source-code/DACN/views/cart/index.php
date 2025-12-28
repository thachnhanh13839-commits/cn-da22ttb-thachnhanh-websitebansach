<?php 
$pageTitle = 'Giỏ hàng - BookStore';
require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../../controllers/CartController.php';

$cartController = new CartController();
$cartItems = [];
$total = 0;

if (!empty($_SESSION['cart'])) {
    require_once __DIR__ . '/../../models/Book.php';
    $bookModel = new Book();
    
    foreach ($_SESSION['cart'] as $bookId => $quantity) {
        $book = $bookModel->getBookById($bookId);
        if ($book && $book['status'] === 'active') {
            $price = $book['discount_price'] ?? $book['price'];
            $cartItems[] = [
                'book' => $book,
                'quantity' => $quantity,
                'price' => $price,
                'subtotal' => $price * $quantity
            ];
            $total += $price * $quantity;
        }
    }
}
?>

<style>
    .cart-page {
        background: #f8fafc;
        min-height: 100vh;
        padding: 2rem 0;
    }
    
    .cart-container {
        background: white;
        border-radius: 1rem;
        padding: 2rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    
    .cart-header {
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 1.5rem;
        margin-bottom: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .cart-header h2 {
        color: #1e293b;
        margin: 0;
        font-size: 1.75rem;
        font-weight: 700;
    }
    
    .cart-badge {
        background: #eff6ff;
        color: #2563eb;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.95rem;
    }
    
    .cart-item {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        padding: 1.5rem;
        margin-bottom: 1rem;
        display: flex;
        gap: 1.5rem;
        align-items: center;
        transition: all 0.2s ease;
    }
    
    .cart-item:hover {
        border-color: #2563eb;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.08);
    }
    
    .cart-item-image-wrapper {
        position: relative;
        flex-shrink: 0;
    }
    
    .cart-item-image {
        width: 100px;
        height: 140px;
        object-fit: cover;
        border-radius: 0.5rem;
        border: 1px solid #e2e8f0;
    }
    
    .stock-badge {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        background: #10b981;
        color: white;
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        font-size: 0.7rem;
        font-weight: 600;
    }
    
    .cart-item-info {
        flex: 1;
    }
    
    .cart-item-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.5rem;
        line-height: 1.4;
    }
    
    .cart-item-title a {
        color: #1e293b;
        text-decoration: none;
        transition: color 0.2s;
    }
    
    .cart-item-title a:hover {
        color: #2563eb;
    }
    
    .cart-item-author {
        color: #64748b;
        font-size: 0.9rem;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .price-wrapper {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-top: 0.5rem;
    }
    
    .cart-item-price {
        font-size: 1.25rem;
        font-weight: 700;
        color: #2563eb;
    }
    
    .original-price {
        font-size: 0.95rem;
        color: #94a3b8;
        text-decoration: line-through;
    }
    
    .discount-badge {
        background: #fef2f2;
        color: #dc2626;
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        font-size: 0.8rem;
        font-weight: 600;
    }
    
    .quantity-control {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: #f8fafc;
        padding: 0.5rem;
        border-radius: 0.5rem;
        border: 1px solid #e2e8f0;
    }
    
    .quantity-btn {
        width: 36px;
        height: 36px;
        border: 1px solid #e2e8f0;
        background: white;
        color: #2563eb;
        border-radius: 0.375rem;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
        font-weight: 600;
    }
    
    .quantity-btn:hover {
        background: #2563eb;
        color: white;
        border-color: #2563eb;
    }
    
    .quantity-input {
        width: 60px;
        text-align: center;
        border: 1px solid #e2e8f0;
        border-radius: 0.375rem;
        padding: 0.5rem;
        font-weight: 600;
        font-size: 1rem;
        color: #1e293b;
        background: white;
    }
    
    .item-actions {
        text-align: right;
        min-width: 120px;
    }
    
    .item-subtotal {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.75rem;
    }
    
    .btn-remove {
        background: transparent;
        color: #64748b;
        border: none;
        padding: 0.5rem;
        font-weight: 500;
        transition: all 0.2s;
        text-decoration: none;
        display: inline-block;
        font-size: 0.9rem;
    }
    
    .btn-remove:hover {
        color: #dc2626;
    }
    
    .cart-summary {
        background: white;
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        position: sticky;
        top: 20px;
        border: 1px solid #e2e8f0;
    }
    
    .summary-header {
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 1rem;
        margin-bottom: 1.5rem;
    }
    
    .summary-header h4 {
        color: #1e293b;
        margin: 0;
        font-size: 1.25rem;
        font-weight: 700;
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .summary-row span:first-child {
        color: #64748b;
        font-weight: 500;
        font-size: 0.95rem;
    }
    
    .summary-row span:last-child {
        font-weight: 600;
        color: #1e293b;
    }
    
    .summary-total-row {
        background: #f8fafc;
        border: none;
        border-radius: 0.5rem;
        padding: 1rem;
        margin: 1rem 0;
    }
    
    .summary-total {
        font-size: 1.5rem;
        font-weight: 700;
        color: #dc2626;
    }
    
    .btn-checkout {
        background: #2563eb;
        color: white;
        padding: 1rem;
        border: none;
        border-radius: 0.5rem;
        font-weight: 600;
        width: 100%;
        font-size: 1rem;
        transition: all 0.2s;
    }
    
    .btn-checkout:hover {
        background: #1d4ed8;
    }
    
    .btn-continue {
        background: white;
        color: #64748b;
        border: 1px solid #e2e8f0;
        padding: 0.875rem;
        border-radius: 0.5rem;
        font-weight: 500;
        width: 100%;
        transition: all 0.2s;
        margin-top: 0.75rem;
    }
    
    .btn-continue:hover {
        border-color: #2563eb;
        color: #2563eb;
    }
    
    .security-badge {
        background: #f8fafc;
        padding: 0.75rem;
        border-radius: 0.5rem;
        text-align: center;
        margin-top: 1rem;
        border: 1px solid #e2e8f0;
    }
    
    .security-badge i {
        color: #10b981;
        font-size: 1.1rem;
        margin-bottom: 0.25rem;
    }
    
    .empty-cart {
        text-align: center;
        padding: 4rem 2rem;
    }
    
    .empty-cart-icon {
        width: 120px;
        height: 120px;
        background: #f1f5f9;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
    }
    
    .empty-cart i {
        font-size: 3.5rem;
        color: #cbd5e1;
    }
    
    .empty-cart h4 {
        font-size: 1.5rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.75rem;
    }
    
    .btn-explore-books {
        display: inline-block;
        background: #2563eb;
        color: white;
        padding: 0.875rem 2rem;
        border-radius: 0.5rem;
        font-weight: 500;
        font-size: 1rem;
        text-decoration: none;
        transition: all 0.2s;
        border: none;
    }
    
    .btn-explore-books:hover {
        background: #1d4ed8;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
    }
    
    .btn-clear-cart {
        background: white;
        color: #64748b;
        border: 1px solid #e2e8f0;
        padding: 0.625rem 1.25rem;
        border-radius: 0.5rem;
        font-weight: 500;
        transition: all 0.2s;
        font-size: 0.95rem;
    }
    
    .btn-clear-cart:hover {
        border-color: #dc2626;
        color: #dc2626;
    }
    
    .voucher-section {
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        padding: 1rem;
        border-radius: 0.5rem;
        margin-bottom: 1.5rem;
    }
    
    .voucher-input-group {
        display: flex;
        gap: 0.5rem;
        margin-top: 0.75rem;
    }
    
    .voucher-input {
        flex: 1;
        padding: 0.625rem;
        border: 1px solid #e2e8f0;
        border-radius: 0.375rem;
        font-size: 0.95rem;
    }
    
    .voucher-input:focus {
        outline: none;
        border-color: #2563eb;
    }
    
    .btn-apply-voucher {
        background: #2563eb;
        color: white;
        border: none;
        padding: 0.625rem 1rem;
        border-radius: 0.375rem;
        font-weight: 500;
        white-space: nowrap;
        font-size: 0.95rem;
        transition: all 0.2s;
    }
    
    .btn-apply-voucher:hover {
        background: #1d4ed8;
    }
    
    @media (max-width: 768px) {
        .cart-item {
            flex-direction: column;
            text-align: center;
        }
        
        .cart-item-image {
            width: 100%;
            max-width: 200px;
            height: auto;
        }
        
        .quantity-control {
            justify-content: center;
        }
        
        .item-actions {
            width: 100%;
        }
    }
</style>

<div class="cart-page">
<div class="container">
<div class="row">
    <div class="col-lg-8">
        <div class="cart-container">
            <div class="cart-header">
                <div>
                    <h2>Giỏ hàng của bạn</h2>
                </div>
                <div class="cart-badge">
                    <?= count($cartItems) ?> sản phẩm
                </div>
            </div>
            
            <?php if (empty($cartItems)): ?>
                <div class="empty-cart">
                    <div class="empty-cart-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h4>Giỏ hàng trống</h4>
                    <p class="text-muted mb-4">Hãy thêm sản phẩm vào giỏ hàng để tiếp tục mua sắm</p>
                    <a href="<?= SITE_URL ?>/books" class="btn-explore-books">
                        Khám phá sách ngay
                    </a>
                </div>
            <?php else: ?>
                <?php foreach ($cartItems as $item): ?>
                    <div class="cart-item">
                        <div class="cart-item-image-wrapper">
                            <img src="<?= getImageUrl($item['book']['image']) ?>" alt="<?= htmlspecialchars($item['book']['title']) ?>" class="cart-item-image">
                            <?php if ($item['book']['stock'] > 0): ?>
                                <span class="stock-badge">
                                    <i class="fas fa-check-circle me-1"></i>Còn hàng
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="cart-item-info">
                            <h3 class="cart-item-title">
                                <a href="<?= SITE_URL ?>/book/<?= $item['book']['slug'] ?>">
                                    <?= htmlspecialchars($item['book']['title']) ?>
                                </a>
                            </h3>
                            <p class="cart-item-author">
                                <i class="fas fa-pen-fancy"></i>
                                <?= htmlspecialchars($item['book']['author']) ?>
                            </p>
                            <div class="price-wrapper">
                                <span class="cart-item-price"><?= formatPrice($item['price']) ?></span>
                                <?php if (isset($item['book']['discount_price']) && $item['book']['discount_price'] < $item['book']['price']): ?>
                                    <span class="original-price"><?= formatPrice($item['book']['price']) ?></span>
                                    <span class="discount-badge">
                                        -<?= round((1 - $item['book']['discount_price'] / $item['book']['price']) * 100) ?>%
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="quantity-control">
                            <form action="<?= SITE_URL ?>/cart/update" method="POST" class="d-inline">
                                <input type="hidden" name="book_id" value="<?= $item['book']['id'] ?>">
                                <input type="hidden" name="quantity" value="<?= max(1, $item['quantity'] - 1) ?>">
                                <button type="submit" class="quantity-btn">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </form>
                            
                            <input type="number" class="quantity-input" value="<?= $item['quantity'] ?>" min="1" max="<?= $item['book']['stock'] ?>" readonly>
                            
                            <form action="<?= SITE_URL ?>/cart/update" method="POST" class="d-inline">
                                <input type="hidden" name="book_id" value="<?= $item['book']['id'] ?>">
                                <input type="hidden" name="quantity" value="<?= min($item['book']['stock'], $item['quantity'] + 1) ?>">
                                <button type="submit" class="quantity-btn">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </form>
                        </div>
                        
                        <div class="item-actions">
                            <div class="item-subtotal"><?= formatPrice($item['subtotal']) ?></div>
                            <a href="<?= SITE_URL ?>/cart/remove?id=<?= $item['book']['id'] ?>" class="btn-remove confirm-delete">
                                <i class="fas fa-trash-alt me-1"></i>Xóa
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <div class="mt-4 text-center">
                    <a href="<?= SITE_URL ?>/cart/clear" class="btn btn-clear-cart confirm-delete">
                        <i class="fas fa-trash-alt me-2"></i>Xóa toàn bộ giỏ hàng
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <?php if (!empty($cartItems)): ?>
        <div class="col-lg-4">
            <div class="cart-summary">
                <div class="summary-header">
                    <h4>Tóm tắt đơn hàng</h4>
                </div>
                
                <div class="voucher-section">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-ticket-alt me-2" style="color: #64748b;"></i>
                        <strong style="color: #64748b; font-size: 0.95rem;">Mã giảm giá</strong>
                    </div>
                    <div class="voucher-input-group">
                        <input type="text" class="voucher-input" placeholder="Nhập mã giảm giá">
                        <button class="btn-apply-voucher">Áp dụng</button>
                    </div>
                </div>
                
                <div class="summary-row">
                    <span>Tạm tính:</span>
                    <span><?= formatPrice($total) ?></span>
                </div>
                
                <div class="summary-row">
                    <span>Phí vận chuyển:</span>
                    <span style="color: #10b981;">Miễn phí</span>
                </div>
                
                <div class="summary-row">
                    <span>Giảm giá:</span>
                    <span style="color: #64748b;">-0₫</span>
                </div>
                
                <div class="summary-row summary-total-row">
                    <span style="font-weight: 700; color: #1e293b;">Tổng cộng:</span>
                    <span class="summary-total"><?= formatPrice($total) ?></span>
                </div>
                
                <a href="<?= SITE_URL ?>/checkout" class="btn btn-checkout">
                    Thanh toán
                </a>
                
                <a href="<?= SITE_URL ?>/books" class="btn btn-continue">
                    Tiếp tục mua sắm
                </a>
                
                <div class="security-badge">
                    <i class="fas fa-shield-alt"></i>
                    <small style="color: #64748b; font-weight: 500; font-size: 0.85rem;">
                        Thanh toán an toàn & bảo mật
                    </small>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
</div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
