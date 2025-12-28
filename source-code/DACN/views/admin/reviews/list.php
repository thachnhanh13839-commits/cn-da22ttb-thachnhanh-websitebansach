<?php 
$pageTitle = 'Quản lý đánh giá - Admin';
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
    
    .book-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .book-info i {
        color: #2563eb;
        font-size: 1rem;
    }
    
    .book-title {
        font-weight: 700;
        color: #1e293b;
        font-size: 0.95rem;
    }
    
    .user-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .user-avatar {
        width: 40px;
        height: 40px;
        overflow: hidden;
        border-radius: 50%;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1rem;
    }
    
    .user-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .user-name {
        font-weight: 600;
        color: #1e293b;
        font-size: 0.95rem;
    }
    
    .rating-display {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
    }
    
    .rating-stars {
        display: flex;
        gap: 0.25rem;
        font-size: 1rem;
    }
    
    .rating-stars i {
        color: #fbbf24;
    }
    
    .rating-stars i.star-empty {
        color: #e5e7eb;
    }
    
    .rating-number {
        font-size: 0.85rem;
        font-weight: 700;
        color: #64748b;
    }
    
    .comment-text {
        color: #64748b;
        font-size: 0.9rem;
        max-width: 250px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-style: italic;
    }
    
    .no-comment {
        color: #94a3b8;
        font-size: 0.9rem;
        font-style: italic;
    }
    
    .status-badge {
        padding: 0.4rem 1rem;
        border-radius: 2rem;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .status-badge::before {
        content: '';
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
        animation: pulse 2s infinite;
    }
    
    .status-pending { 
        background: #fef3c7; 
        color: #92400e; 
    }
    .status-approved { 
        background: #d1fae5; 
        color: #065f46; 
    }
    .status-rejected { 
        background: #fee2e2; 
        color: #991b1b; 
    }
    
    .date-text {
        color: #64748b;
        font-size: 0.9rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .action-btn {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 0.5rem;
        border: 2px solid;
        transition: all 0.3s;
        font-size: 0.9rem;
    }
    
    .action-btn:hover {
        transform: translateY(-2px);
    }
    
    .btn-approve {
        border-color: #059669;
        color: #059669;
        background: #f0fdf4;
    }
    
    .btn-approve:hover {
        background: #059669;
        color: white;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3);
    }
    
    .btn-reject {
        border-color: #dc2626;
        color: #dc2626;
        background: #fef2f2;
    }
    
    .btn-reject:hover {
        background: #dc2626;
        color: white;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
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
</style>

<div class="page-header d-flex justify-content-between align-items-center">
    <h2>
        <i class="fas fa-comments"></i>
        Quản lý đánh giá
    </h2>
    <div class="header-stats">
        <span class="stats-badge">
            <i class="fas fa-star"></i>
            Tổng: <strong><?= count($reviews) ?></strong> đánh giá
        </span>
    </div>
</div>

<div class="table-container">
    <!-- Filter Tabs -->
    <div class="filter-tabs">
        <a href="<?= SITE_URL ?>/admin/reviews" class="filter-tab <?= empty($_GET['status']) ? 'active' : '' ?>">
            Tất cả
        </a>
        <a href="<?= SITE_URL ?>/admin/reviews?status=pending" class="filter-tab <?= ($_GET['status'] ?? '') === 'pending' ? 'active' : '' ?>">
            Chờ duyệt
        </a>
        <a href="<?= SITE_URL ?>/admin/reviews?status=approved" class="filter-tab <?= ($_GET['status'] ?? '') === 'approved' ? 'active' : '' ?>">
            Đã duyệt
        </a>
        <a href="<?= SITE_URL ?>/admin/reviews?status=rejected" class="filter-tab <?= ($_GET['status'] ?? '') === 'rejected' ? 'active' : '' ?>">
            Từ chối
        </a>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Sách</th>
                    <th>Người đánh giá</th>
                    <th>Đánh giá</th>
                    <th>Nội dung</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reviews)): ?>
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <i class="fas fa-comments"></i>
                                <p>Chưa có đánh giá nào</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($reviews as $review): ?>
                        <tr>
                            <td><strong style="color: #64748b;">#<?= $review['id'] ?></strong></td>
                            <td>
                                <div class="book-info">
                                    <i class="fas fa-book"></i>
                                    <span class="book-title"><?= htmlspecialchars($review['book_title']) ?></span>
                                </div>
                            </td>
                            <td>
                                <div class="user-info">
                                    <div class="user-avatar">
                                        <?php if (!empty($review['user_avatar'])): ?>
                                            <img src="<?= SITE_URL ?>/public/uploads/avatars/<?= htmlspecialchars($review['user_avatar']) ?>" alt="Avatar">
                                        <?php else: ?>
                                            <?= strtoupper(substr($review['user_name'], 0, 1)) ?>
                                        <?php endif; ?>
                                    </div>
                                    <span class="user-name"><?= htmlspecialchars($review['user_name']) ?></span>
                                </div>
                            </td>
                            <td>
                                <div class="rating-display">
                                    <div class="rating-stars">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star<?= $i > $review['rating'] ? ' star-empty' : '' ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <span class="rating-number"><?= $review['rating'] ?>/5</span>
                                </div>
                            </td>
                            <td>
                                <?php if ($review['comment']): ?>
                                    <div class="comment-text" title="<?= htmlspecialchars($review['comment']) ?>">
                                        <?= htmlspecialchars(substr($review['comment'], 0, 50)) ?><?= strlen($review['comment']) > 50 ? '...' : '' ?>
                                    </div>
                                <?php else: ?>
                                    <span class="no-comment">Không có bình luận</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php
                                $statusClass = 'status-' . $review['status'];
                                $statusText = [
                                    'pending' => 'Chờ duyệt',
                                    'approved' => 'Đã duyệt',
                                    'rejected' => 'Từ chối'
                                ];
                                ?>
                                <span class="status-badge <?= $statusClass ?>">
                                    <?= $statusText[$review['status']] ?>
                                </span>
                            </td>
                            <td>
                                <span class="date-text">
                                    <i class="fas fa-clock"></i>
                                    <?= formatDate($review['created_at']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($review['status'] === 'pending'): ?>
                                    <div class="d-flex gap-2">
                                        <form action="<?= SITE_URL ?>/admin/review-status" method="POST" class="d-inline">
                                            <input type="hidden" name="review_id" value="<?= $review['id'] ?>">
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="action-btn btn-approve" title="Duyệt">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        <form action="<?= SITE_URL ?>/admin/review-status" method="POST" class="d-inline">
                                            <input type="hidden" name="review_id" value="<?= $review['id'] ?>">
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="action-btn btn-reject" title="Từ chối">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    </div>
                                <?php else: ?>
                                    <span style="color: #94a3b8; font-size: 0.9rem;">
                                        <i class="fas fa-check-circle"></i> Đã xử lý
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/admin_footer.php'; ?>
