<?php 
$pageTitle = 'Quản lý người dùng - Admin';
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
    
    .user-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }
    
    .user-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .user-avatar::after {
        content: '';
        position: absolute;
        inset: -3px;
        border-radius: 50%;
        background: inherit;
        opacity: 0.2;
        filter: blur(8px);
        z-index: -1;
    }
    
    .user-avatar:hover {
        transform: scale(1.1);
        animation: pulse 1s infinite;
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
    
    .user-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .user-name {
        font-weight: 700;
        color: #1e293b;
        font-size: 1rem;
    }
    
    .email-text {
        color: #64748b;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .email-text i {
        color: #2563eb;
    }
    
    .phone-text {
        color: #64748b;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .phone-text i {
        color: #2563eb;
    }
    
    .role-badge {
        padding: 0.4rem 1rem;
        border-radius: 2rem;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .role-badge i {
        font-size: 0.8rem;
    }
    
    .role-admin {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #92400e;
    }
    
    .role-user {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #1e40af;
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
    
    .status-active {
        background: #d1fae5;
        color: #065f46;
    }
    
    .status-blocked {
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
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        border: 2px solid;
        font-weight: 600;
        transition: all 0.3s;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .action-btn:hover {
        transform: translateY(-2px);
    }
    
    .btn-block {
        border-color: #dc2626;
        color: #dc2626;
        background: #fef2f2;
    }
    
    .btn-block:hover {
        background: #dc2626;
        color: white;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
    }
    
    .btn-unblock {
        border-color: #059669;
        color: #059669;
        background: #f0fdf4;
    }
    
    .btn-unblock:hover {
        background: #059669;
        color: white;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3);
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
        <i class="fas fa-users"></i>
        Quản lý người dùng
    </h2>
    <div class="header-stats">
        <span class="stats-badge">
            <i class="fas fa-user-friends"></i>
            Tổng: <strong><?= $totalUsers ?></strong> người dùng
        </span>
    </div>
</div>

<div class="table-container">
    
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Người dùng</th>
                    <th>Email</th>
                    <th>Số điện thoại</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <i class="fas fa-users"></i>
                                <p>Không có người dùng nào</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><strong style="color: #64748b;">#<?= $user['id'] ?></strong></td>
                            <td>
                                <div class="user-info">
                                    <div class="user-avatar">
                                        <?php if (!empty($user['avatar'])): ?>
                                            <img src="<?= SITE_URL ?>/public/uploads/avatars/<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar">
                                        <?php else: ?>
                                            <?= strtoupper(substr($user['full_name'], 0, 1)) ?>
                                        <?php endif; ?>
                                    </div>
                                    <span class="user-name"><?= htmlspecialchars($user['full_name']) ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="email-text">
                                    <i class="fas fa-envelope"></i>
                                    <?= htmlspecialchars($user['email']) ?>
                                </span>
                            </td>
                            <td>
                                <span class="phone-text">
                                    <i class="fas fa-phone"></i>
                                    <?= htmlspecialchars($user['phone']) ?>
                                </span>
                            </td>
                            <td>
                                <span class="role-badge role-<?= $user['role'] ?>">
                                    <i class="fas fa-<?= $user['role'] === 'admin' ? 'crown' : 'user' ?>"></i>
                                    <?= $user['role'] === 'admin' ? 'Quản trị viên' : 'Người dùng' ?>
                                </span>
                            </td>
                            <td>
                                <span class="status-badge status-<?= $user['status'] ?>">
                                    <?= $user['status'] === 'active' ? 'Hoạt động' : 'Bị khóa' ?>
                                </span>
                            </td>
                            <td>
                                <span class="date-text">
                                    <i class="fas fa-clock"></i>
                                    <?= formatDate($user['created_at']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($user['role'] !== 'admin'): ?>
                                    <form action="<?= SITE_URL ?>/admin/user-status" method="POST" class="d-inline">
                                        <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                        <input type="hidden" name="status" value="<?= $user['status'] === 'active' ? 'blocked' : 'active' ?>">
                                        <button type="submit" class="action-btn btn-<?= $user['status'] === 'active' ? 'block' : 'unblock' ?>">
                                            <i class="fas fa-<?= $user['status'] === 'active' ? 'ban' : 'check-circle' ?>"></i>
                                            <?= $user['status'] === 'active' ? 'Khóa' : 'Mở khóa' ?>
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span style="color: #94a3b8; font-size: 0.9rem;">
                                        <i class="fas fa-shield-alt"></i> Admin
                                    </span>
                                <?php endif; ?>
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
                        <a class="page-link" href="?page=<?= $i ?>">
                            <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../../layouts/admin_footer.php'; ?>
