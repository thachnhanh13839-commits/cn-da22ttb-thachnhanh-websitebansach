<?php 
$pageTitle = 'Chi tiết đơn hàng - Admin';
require_once __DIR__ . '/../../layouts/admin_header.php'; 
?>

<style>
    .order-container {
        background: white;
        border-radius: 1rem;
        padding: 2rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    }
    
    .order-header {
        border-bottom: 2px solid #e5e7eb;
        padding-bottom: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .order-status {
        padding: 0.5rem 1.5rem;
        border-radius: 2rem;
        font-size: 1rem;
        font-weight: 600;
    }
    
    .status-pending { background: #fef3c7; color: #92400e; }
    .status-processing { background: #dbeafe; color: #1e40af; }
    .status-shipping { background: #e0e7ff; color: #4338ca; }
    .status-completed { background: #d1fae5; color: #065f46; }
    .status-cancelled { background: #fee2e2; color: #991b1b; }
    
    .info-box {
        background: #f9fafb;
        border-radius: 0.75rem;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .product-item {
        border-bottom: 1px solid #e5e7eb;
        padding: 1rem 0;
    }
    
    .product-item:last-child {
        border-bottom: none;
    }
    
    .product-image {
        width: 60px;
        height: 84px;
        object-fit: cover;
        border-radius: 0.5rem;
    }
</style>

<div class="mb-4">
    <a href="<?= SITE_URL ?>/admin/orders" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Quay lại
    </a>
</div>

<div class="order-container">
    <div class="order-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h3 class="mb-2">Đơn hàng #<?= $order['order_code'] ?></h3>
                <p class="text-muted mb-0">Đặt lúc: <?= formatDate($order['created_at']) ?></p>
            </div>
            <div>
                <?php
                $statusClass = 'status-' . $order['status'];
                $statusText = [
                    'pending' => 'Chờ xác nhận',
                    'processing' => 'Đang xử lý',
                    'shipping' => 'Đang giao',
                    'completed' => 'Hoàn thành',
                    'cancelled' => 'Đã hủy'
                ];
                ?>
                <span class="order-status <?= $statusClass ?>">
                    <?= $statusText[$order['status']] ?>
                </span>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <div class="info-box">
                <h5 class="mb-3"><i class="fas fa-user me-2"></i>Thông tin khách hàng</h5>
                <table class="table table-borderless mb-0">
                    <tr>
                        <td width="120"><strong>Họ tên:</strong></td>
                        <td><?= htmlspecialchars($order['full_name']) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Email:</strong></td>
                        <td><?= htmlspecialchars($order['user_email']) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Số điện thoại:</strong></td>
                        <td><?= htmlspecialchars($order['phone']) ?></td>
                    </tr>
                    <tr>
                        <td><strong>Địa chỉ:</strong></td>
                        <td><?= htmlspecialchars($order['address']) ?></td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="info-box">
                <h5 class="mb-3"><i class="fas fa-info-circle me-2"></i>Thông tin đơn hàng</h5>
                <table class="table table-borderless mb-0">
                    <tr>
                        <td width="150"><strong>Phương thức TT:</strong></td>
                        <td><?= $order['payment_method'] === 'cod' ? 'COD (Thanh toán khi nhận hàng)' : 'Online' ?></td>
                    </tr>
                    <tr>
                        <td><strong>Tổng tiền:</strong></td>
                        <td class="text-danger fw-bold fs-5"><?= formatPrice($order['total_amount']) ?></td>
                    </tr>
                    <?php if ($order['note']): ?>
                    <tr>
                        <td><strong>Ghi chú:</strong></td>
                        <td><?= htmlspecialchars($order['note']) ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Products -->
    <div class="mt-4">
        <h5 class="mb-3"><i class="fas fa-box me-2"></i>Sản phẩm đã đặt</h5>
        <?php foreach ($orderDetails as $item): ?>
            <div class="product-item">
                <div class="d-flex align-items-center gap-3">
                    <img src="<?= getImageUrl($item['image']) ?>" alt="<?= htmlspecialchars($item['title']) ?>" class="product-image">
                    <div class="flex-grow-1">
                        <h6 class="mb-1"><?= htmlspecialchars($item['title']) ?></h6>
                        <p class="text-muted mb-0">
                            <small><i class="fas fa-user me-1"></i><?= htmlspecialchars($item['author']) ?></small>
                        </p>
                    </div>
                    <div class="text-center" style="min-width: 100px;">
                        <div class="text-muted">Số lượng</div>
                        <div class="fw-bold">x<?= $item['quantity'] ?></div>
                    </div>
                    <div class="text-end" style="min-width: 120px;">
                        <div class="text-muted">Đơn giá</div>
                        <div class="fw-bold"><?= formatPrice($item['price']) ?></div>
                    </div>
                    <div class="text-end" style="min-width: 120px;">
                        <div class="text-muted">Thành tiền</div>
                        <div class="fw-bold text-danger"><?= formatPrice($item['price'] * $item['quantity']) ?></div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Update Status -->
    <?php if ($order['status'] !== 'completed' && $order['status'] !== 'cancelled'): ?>
        <div class="mt-4 p-4 bg-light rounded">
            <h5 class="mb-3"><i class="fas fa-edit me-2"></i>Cập nhật trạng thái</h5>
            <form action="<?= SITE_URL ?>/admin/order-status" method="POST" class="row g-3">
                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                <div class="col-md-6">
                    <select name="status" class="form-select" required>
                        <option value="pending" <?= $order['status'] === 'pending' ? 'selected' : '' ?>>Chờ xác nhận</option>
                        <option value="processing" <?= $order['status'] === 'processing' ? 'selected' : '' ?>>Đang xử lý</option>
                        <option value="shipping" <?= $order['status'] === 'shipping' ? 'selected' : '' ?>>Đang giao</option>
                        <option value="completed" <?= $order['status'] === 'completed' ? 'selected' : '' ?>>Hoàn thành</option>
                        <option value="cancelled" <?= $order['status'] === 'cancelled' ? 'selected' : '' ?>>Hủy đơn</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Cập nhật
                    </button>
                </div>
            </form>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../../layouts/admin_footer.php'; ?>
