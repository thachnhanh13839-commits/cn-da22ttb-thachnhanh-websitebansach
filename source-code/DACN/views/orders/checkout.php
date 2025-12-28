<?php 
$pageTitle = 'Thanh toán - BookStore';
require_once __DIR__ . '/../layouts/header.php';

if (!isLoggedIn()) {
    redirect('/login');
}

$user = getCurrentUser();
require_once __DIR__ . '/../../models/User.php';
$userModel = new User();
$userInfo = $userModel->getUserById($user['id']);
?>

<style>
    .checkout-page {
        background: #f8fafc;
        padding: 2rem 0;
        min-height: 100vh;
    }
    
    .checkout-container {
        background: white;
        border-radius: 1rem;
        padding: 2rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        border: 1px solid #e2e8f0;
    }
    
    .checkout-header {
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 1.25rem;
        margin-bottom: 2rem;
    }
    
    .checkout-header h2 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }
    
    .section-title {
        font-size: 1.125rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .section-title i {
        color: #2563eb;
    }
    
    .order-summary {
        background: white;
        border-radius: 1rem;
        padding: 1.5rem;
        position: sticky;
        top: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    
    .order-item {
        display: flex;
        gap: 0.75rem;
        padding: 0.75rem;
        margin-bottom: 0.75rem;
        background: #f8fafc;
        border-radius: 0.5rem;
        border: 1px solid #e2e8f0;
    }
    
    .order-item-image {
        width: 50px;
        height: 70px;
        object-fit: cover;
        border-radius: 0.375rem;
        border: 1px solid #e2e8f0;
    }
    
    .order-item-info {
        flex: 1;
    }
    
    .order-item-title {
        font-weight: 600;
        font-size: 0.875rem;
        margin-bottom: 0.25rem;
        color: #1e293b;
        line-height: 1.3;
    }
    
    .order-item-quantity {
        font-size: 0.8rem;
        color: #64748b;
        margin-bottom: 0.25rem;
    }
    
    .order-item-price {
        color: #2563eb;
        font-weight: 700;
        font-size: 0.95rem;
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.95rem;
    }
    
    .summary-row span:first-child {
        color: #64748b;
    }
    
    .summary-row span:last-child {
        font-weight: 600;
        color: #1e293b;
    }
    
    .summary-total-row {
        background: #f8fafc;
        padding: 1rem;
        border-radius: 0.5rem;
        margin: 1rem 0;
        border: none;
    }
    
    .summary-total {
        font-size: 1.5rem;
        font-weight: 700;
        color: #dc2626;
    }
    
    .btn-place-order {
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
    
    .btn-place-order:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }
    
    .payment-method {
        border: 2px solid #e2e8f0;
        border-radius: 0.75rem;
        padding: 1.25rem;
        margin-bottom: 1rem;
        cursor: pointer;
        transition: all 0.2s;
        position: relative;
    }
    
    .payment-method:hover {
        border-color: #2563eb;
        background: #f8fafc;
    }
    
    .payment-method input[type="radio"] {
        position: absolute;
        opacity: 0;
    }
    
    .payment-method input[type="radio"]:checked ~ label {
        color: #1e293b;
    }
    
    .payment-method input[type="radio"]:checked ~ .payment-method-content {
        border-left: 4px solid #2563eb;
        padding-left: 1rem;
    }
    
    .payment-method input[type="radio"]:checked ~ * {
        opacity: 1;
    }
    
    .payment-method.selected {
        border-color: #2563eb;
        background: #eff6ff;
    }
    
    .payment-method-icon {
        width: 48px;
        height: 48px;
        background: #f1f5f9;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    .payment-method-icon i {
        font-size: 1.5rem;
    }
    
    .payment-method-content {
        flex: 1;
        transition: all 0.2s;
    }
    
    .payment-method-title {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.25rem;
    }
    
    .payment-method-desc {
        font-size: 0.875rem;
        color: #64748b;
        margin: 0;
    }
    
    /* Confirm Modal */
    .confirm-modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.6);
        z-index: 9999;
        animation: fadeIn 0.3s ease;
    }
    
    .confirm-modal-overlay.active {
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .confirm-modal {
        background: white;
        border-radius: 1rem;
        padding: 2rem;
        max-width: 450px;
        width: 90%;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        animation: slideUp 0.3s ease;
        position: relative;
    }
    
    .confirm-modal-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
    }
    
    .confirm-modal-icon i {
        font-size: 2rem;
        color: #2563eb;
    }
    
    .confirm-modal-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        text-align: center;
        margin-bottom: 0.75rem;
    }
    
    .confirm-modal-message {
        color: #64748b;
        text-align: center;
        margin-bottom: 2rem;
        line-height: 1.6;
    }
    
    .confirm-modal-actions {
        display: flex;
        gap: 1rem;
    }
    
    .confirm-modal-btn {
        flex: 1;
        padding: 0.875rem;
        border: none;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .confirm-modal-btn-primary {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: white;
    }
    
    .confirm-modal-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
    }
    
    .confirm-modal-btn-secondary {
        background: #f1f5f9;
        color: #64748b;
    }
    
    .confirm-modal-btn-secondary:hover {
        background: #e2e8f0;
        color: #475569;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="checkout-page">
<div class="container">
<div class="row">
    <div class="col-lg-8">
        <div class="checkout-container">
            <div class="checkout-header">
                <h2><i class="fas fa-credit-card me-2"></i>Thông tin thanh toán</h2>
            </div>
            
            <form action="<?= SITE_URL ?>/place-order" method="POST" id="checkoutForm">
                <h4 class="section-title"><i class="fas fa-user"></i>Thông tin người nhận</h4>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Họ và tên <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control" required 
                               value="<?= htmlspecialchars($userInfo['full_name']) ?>">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Số điện thoại <span class="text-danger">*</span></label>
                        <input type="tel" name="phone" class="form-control" required 
                               value="<?= htmlspecialchars($userInfo['phone']) ?>">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label fw-bold">Địa chỉ nhận hàng <span class="text-danger">*</span></label>
                    <textarea name="address" class="form-control" rows="3" required 
                              placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố"><?php 
                        // Tự động điền địa chỉ đã lưu
                        $savedAddress = [];
                        if (!empty($userInfo['address'])) $savedAddress[] = $userInfo['address'];
                        if (!empty($userInfo['district'])) $savedAddress[] = $userInfo['district'];
                        if (!empty($userInfo['city'])) $savedAddress[] = $userInfo['city'];
                        echo htmlspecialchars(implode(', ', $savedAddress));
                    ?></textarea>
                    <?php if (!empty($userInfo['address'])): ?>
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Địa chỉ mặc định từ tài khoản của bạn. Bạn có thể chỉnh sửa nếu cần.
                        </small>
                    <?php else: ?>
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Bạn chưa lưu địa chỉ mặc định. <a href="<?= SITE_URL ?>/profile">Cập nhật tại đây</a>
                        </small>
                    <?php endif; ?>
                </div>
                
                <div class="mb-4">
                    <label class="form-label fw-bold">Ghi chú đơn hàng</label>
                    <textarea name="note" class="form-control" rows="2" 
                              placeholder="Ghi chú về đơn hàng, ví dụ: thời gian hay chỉ dẫn địa điểm giao hàng chi tiết hơn"></textarea>
                </div>
                
                <h4 class="section-title"><i class="fas fa-wallet"></i>Phương thức thanh toán</h4>
                
                <label class="payment-method" for="cod">
                    <input type="radio" name="payment_method" value="cod" id="cod" checked>
                    <div class="d-flex align-items-center gap-3 payment-method-content">
                        <div class="payment-method-icon">
                            <i class="fas fa-money-bill-wave" style="color: #10b981;"></i>
                        </div>
                        <div>
                            <div class="payment-method-title">Thanh toán khi nhận hàng (COD)</div>
                            <p class="payment-method-desc">Thanh toán bằng tiền mặt khi nhận hàng</p>
                        </div>
                    </div>
                </label>
                
                <label class="payment-method" for="online">
                    <input type="radio" name="payment_method" value="online" id="online">
                    <div class="d-flex align-items-center gap-3 payment-method-content">
                        <div class="payment-method-icon">
                            <i class="fas fa-credit-card" style="color: #2563eb;"></i>
                        </div>
                        <div>
                            <div class="payment-method-title">Thanh toán online</div>
                            <p class="payment-method-desc">Thanh toán qua VNPay, Momo (Đang phát triển)</p>
                        </div>
                    </div>
                </label>
                
                <div class="alert alert-info mt-3">
                    <i class="fas fa-info-circle me-2"></i>
                    Đơn hàng của bạn sẽ được xử lý trong vòng 24h. Thời gian giao hàng dự kiến 2-3 ngày.
                </div>
            </form>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="order-summary">
            <h4 class="mb-4">Đơn hàng của bạn</h4>
            
            <div class="order-items mb-3">
                <?php foreach ($cartItems as $item): ?>
                    <div class="order-item">
                        <img src="<?= getImageUrl($item['book']['image']) ?>" alt="<?= htmlspecialchars($item['book']['title']) ?>" class="order-item-image">
                        <div class="order-item-info">
                            <div class="order-item-title"><?= htmlspecialchars($item['book']['title']) ?></div>
                            <div class="order-item-quantity">SL: <?= $item['quantity'] ?></div>
                            <div class="order-item-price"><?= formatPrice($item['subtotal']) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div class="summary-row">
                <span>Tạm tính:</span>
                <span class="fw-bold"><?= formatPrice($total) ?></span>
            </div>
            
            <div class="summary-row">
                <span>Phí vận chuyển:</span>
                <span class="text-success fw-bold">Miễn phí</span>
            </div>
            
            <div class="summary-row summary-total-row">
                <span style="font-weight: 700; color: #1e293b;">Tổng cộng:</span>
                <span class="summary-total"><?= formatPrice($total) ?></span>
            </div>
            
            <button type="submit" form="checkoutForm" class="btn btn-place-order mt-3">
                <i class="fas fa-check-circle me-2"></i>Đặt hàng
            </button>
            
            <a href="<?= SITE_URL ?>/cart" class="btn btn-outline-secondary w-100 mt-2">
                <i class="fas fa-arrow-left me-2"></i>Quay lại giỏ hàng
            </a>
            
            <div class="mt-4 text-center">
                <small class="text-muted">
                    <i class="fas fa-shield-alt me-1"></i>
                    Thông tin của bạn được bảo mật 100%
                </small>
            </div>
        </div>
    </div>
</div>
</div>
</div>

<!-- Confirm Modal -->
<div class="confirm-modal-overlay" id="confirmModal">
    <div class="confirm-modal">
        <div class="confirm-modal-icon">
            <i class="fas fa-shopping-bag"></i>
        </div>
        <h3 class="confirm-modal-title">Xác nhận đặt hàng</h3>
        <p class="confirm-modal-message">
            Bạn có chắc chắn muốn đặt hàng với thông tin đã nhập?<br>
            Đơn hàng sẽ được xử lý ngay sau khi xác nhận.
        </p>
        <div class="confirm-modal-actions">
            <button type="button" class="confirm-modal-btn confirm-modal-btn-secondary" onclick="closeConfirmModal()">
                <i class="fas fa-times me-2"></i>Hủy
            </button>
            <button type="button" class="confirm-modal-btn confirm-modal-btn-primary" onclick="confirmOrder()">
                <i class="fas fa-check me-2"></i>Xác nhận
            </button>
        </div>
    </div>
</div>

<script>
// Payment method selection visual feedback
document.querySelectorAll('.payment-method').forEach(method => {
    method.addEventListener('click', function() {
        document.querySelectorAll('.payment-method').forEach(m => m.classList.remove('selected'));
        this.classList.add('selected');
    });
});

let formToSubmit = null;

function showConfirmModal() {
    document.getElementById('confirmModal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function closeConfirmModal() {
    document.getElementById('confirmModal').classList.remove('active');
    document.body.style.overflow = '';
}

function confirmOrder() {
    closeConfirmModal();
    if (formToSubmit) {
        formToSubmit.submit();
    }
}

// Close modal when clicking outside
document.getElementById('confirmModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeConfirmModal();
    }
});

// Close modal with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeConfirmModal();
    }
});

document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
    
    if (paymentMethod === 'online') {
        // Show alert for online payment
        const alertModal = document.createElement('div');
        alertModal.className = 'confirm-modal-overlay active';
        alertModal.innerHTML = `
            <div class="confirm-modal">
                <div class="confirm-modal-icon" style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);">
                    <i class="fas fa-exclamation-triangle" style="color: #f59e0b;"></i>
                </div>
                <h3 class="confirm-modal-title">Thông báo</h3>
                <p class="confirm-modal-message">
                    Tính năng thanh toán online đang được phát triển.<br>
                    Vui lòng chọn phương thức thanh toán COD.
                </p>
                <div class="confirm-modal-actions">
                    <button type="button" class="confirm-modal-btn confirm-modal-btn-primary" onclick="this.closest('.confirm-modal-overlay').remove(); document.body.style.overflow = '';" style="width: 100%;">
                        <i class="fas fa-check me-2"></i>Đã hiểu
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(alertModal);
        document.body.style.overflow = 'hidden';
        return false;
    }
    
    formToSubmit = this;
    showConfirmModal();
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
