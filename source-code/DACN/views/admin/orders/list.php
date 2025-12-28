<?php 
$pageTitle = 'Quản lý đơn hàng - Admin';
require_once __DIR__ . '/../../layouts/admin_header.php'; 
?>

<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
    }
    
    .page-header {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: white;
        padding: 2rem;
        border-radius: 1.25rem;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(37, 99, 235, 0.3);
        animation: fadeInUp 0.4s ease-out;
    }
    
    .page-header h2 {
        font-size: 1.75rem;
        font-weight: 800;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .stats-badge {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        padding: 0.75rem 1.5rem;
        border-radius: 0.75rem;
        font-weight: 600;
        color: white;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }
    
    .stats-badge strong {
        font-size: 1.25rem;
    }
    
    .table-container {
        background: white;
        border-radius: 1.25rem;
        padding: 2.5rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        border: 1px solid rgba(0,0,0,0.04);
        animation: fadeInUp 0.6s ease-out;
    }
    
    .filter-tabs {
        display: flex;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        padding: 1rem;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 1rem;
    }
    
    .filter-tab {
        padding: 0.65rem 1.25rem;
        border-radius: 0.75rem;
        border: 2px solid transparent;
        background: white;
        color: #64748b;
        text-decoration: none;
        transition: all 0.3s;
        font-weight: 600;
        font-size: 0.9rem;
    }
    
    .filter-tab:hover {
        border-color: #2563eb;
        color: #2563eb;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
    }
    
    .filter-tab.active {
        border-color: #2563eb;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    }
    
    .search-section {
        margin-bottom: 1.5rem;
    }
    
    .search-bar {
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        border-radius: 0.75rem;
        padding: 0.75rem 1.25rem;
        transition: all 0.3s;
        font-size: 0.95rem;
    }
    
    .search-bar:focus {
        background: white;
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        outline: none;
    }
    
    .search-btn {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 0.75rem;
        font-weight: 600;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        white-space: nowrap;
    }
    
    .search-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
    }
    
    .table {
        margin-bottom: 0;
    }
    
    .table thead th {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        color: #475569;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
        padding: 1.25rem 1rem;
        border: none;
        white-space: nowrap;
    }
    
    .table tbody tr {
        transition: all 0.3s;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .table tbody tr:hover {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        transform: scale(1.01);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.1);
    }
    
    .table tbody td {
        padding: 1.25rem 1rem;
        vertical-align: middle;
        border: none;
    }
    
    .order-code {
        font-family: 'Courier New', monospace;
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-weight: 700;
        color: #2563eb;
        display: inline-block;
    }
    
    .customer-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .customer-avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1rem;
        overflow: hidden;
    }
    
    .customer-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .customer-name {
        font-weight: 600;
        color: #1e293b;
    }
    
    .phone-number {
        color: #64748b;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .phone-number i {
        color: #2563eb;
    }
    
    .price-tag {
        font-size: 1.15rem;
        font-weight: 800;
        color: #dc2626;
    }
    
    .order-status {
        padding: 0.4rem 1rem;
        border-radius: 2rem;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .order-status::before {
        content: '';
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
        animation: pulse 2s infinite;
    }
    
    .status-pending { background: #fef3c7; color: #92400e; }
    .status-processing { background: #dbeafe; color: #1e40af; }
    .status-shipping { background: #e0e7ff; color: #4338ca; }
    .status-completed { background: #d1fae5; color: #065f46; }
    .status-cancelled { background: #fee2e2; color: #991b1b; }
    
    .date-text {
        color: #64748b;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .action-btn {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        color: #2563eb;
        border: 2px solid #2563eb;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-weight: 600;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        font-size: 0.9rem;
    }
    
    .action-btn:hover {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }
    
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #94a3b8;
    }
    
    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.3;
    }
    
    .empty-state p {
        font-size: 1.1rem;
        margin: 0;
    }
    
    .pagination {
        gap: 0.5rem;
    }
    
    .pagination .page-item .page-link {
        border: 2px solid #e2e8f0;
        color: #475569;
        font-weight: 600;
        border-radius: 0.5rem;
        padding: 0.5rem 1rem;
        transition: all 0.3s;
    }
    
    .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border-color: #2563eb;
        color: white;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }
    
    .pagination .page-item .page-link:hover {
        background: #f8fafc;
        border-color: #2563eb;
        color: #2563eb;
        transform: translateY(-2px);
    }
</style>

<div class="page-header d-flex justify-content-between align-items-center">
    <h2>
        <i class="fas fa-shopping-cart"></i>
        Quản lý đơn hàng
    </h2>
    <div class="header-stats">
        <span class="stats-badge">
            <i class="fas fa-receipt"></i>
            Tổng: <strong><?= $totalOrders ?></strong> đơn
        </span>
    </div>
</div>

<div class="table-container">
    <!-- Filter Tabs -->
    <div class="filter-tabs">
        <a href="<?= SITE_URL ?>/admin/orders" class="filter-tab <?= empty($_GET['status']) ? 'active' : '' ?>">
            Tất cả
        </a>
        <a href="<?= SITE_URL ?>/admin/orders?status=pending" class="filter-tab <?= ($_GET['status'] ?? '') === 'pending' ? 'active' : '' ?>">
            Chờ xác nhận
        </a>
        <a href="<?= SITE_URL ?>/admin/orders?status=processing" class="filter-tab <?= ($_GET['status'] ?? '') === 'processing' ? 'active' : '' ?>">
            Đang xử lý
        </a>
        <a href="<?= SITE_URL ?>/admin/orders?status=shipping" class="filter-tab <?= ($_GET['status'] ?? '') === 'shipping' ? 'active' : '' ?>">
            Đang giao
        </a>
        <a href="<?= SITE_URL ?>/admin/orders?status=completed" class="filter-tab <?= ($_GET['status'] ?? '') === 'completed' ? 'active' : '' ?>">
            Hoàn thành
        </a>
        <a href="<?= SITE_URL ?>/admin/orders?status=cancelled" class="filter-tab <?= ($_GET['status'] ?? '') === 'cancelled' ? 'active' : '' ?>">
            Đã hủy
        </a>
    </div>
    
    <!-- Search -->
    <div class="search-section">
        <form action="<?= SITE_URL ?>/admin/orders" method="GET" class="d-flex gap-2">
            <?php if (!empty($_GET['status'])): ?>
                <input type="hidden" name="status" value="<?= $_GET['status'] ?>">
            <?php endif; ?>
            <input type="text" name="search" class="form-control search-bar" placeholder="🔍 Tìm mã đơn, tên khách hàng, SĐT..." 
                   value="<?= $_GET['search'] ?? '' ?>">
            <button type="submit" class="search-btn">
                <i class="fas fa-search me-2"></i>Tìm kiếm
            </button>
        </form>
    </div>
    
    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>SĐT</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Ngày đặt</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="fas fa-shopping-cart"></i>
                                <p>Không có đơn hàng nào</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><span class="order-code"><?= $order['order_code'] ?></span></td>
                            <td>
                                <div class="customer-info">
                                    <div class="customer-avatar">
                                        <?php if (!empty($order['user_avatar'])): ?>
                                            <img src="<?= SITE_URL ?>/public/uploads/avatars/<?= htmlspecialchars($order['user_avatar']) ?>" alt="Avatar">
                                        <?php else: ?>
                                            <?= strtoupper(substr($order['full_name'], 0, 1)) ?>
                                        <?php endif; ?>
                                    </div>
                                    <span class="customer-name"><?= htmlspecialchars($order['full_name']) ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="phone-number">
                                    <i class="fas fa-phone"></i>
                                    <?= htmlspecialchars($order['phone']) ?>
                                </span>
                            </td>
                            <td><span class="price-tag"><?= formatPrice($order['total_amount']) ?></span></td>
                            <td>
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
                            </td>
                            <td>
                                <span class="date-text">
                                    <i class="fas fa-clock"></i>
                                    <?= formatDate($order['created_at']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?= SITE_URL ?>/admin/orders/<?= $order['id'] ?>" class="action-btn btn-view">
                                    <i class="fas fa-eye me-1"></i> Chi tiết
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <nav aria-label="Page navigation" class="mt-4">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?><?= !empty($_GET['status']) ? '&status=' . $_GET['status'] : '' ?><?= !empty($_GET['search']) ? '&search=' . urlencode($_GET['search']) : '' ?>">
                            <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../../layouts/admin_footer.php'; ?>
