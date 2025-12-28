<?php 
$pageTitle = 'Quản lý thể loại - Admin';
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
    
    .add-btn {
        background: white;
        color: #2563eb;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 0.75rem;
        font-weight: 600;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(255, 255, 255, 0.3);
    }
    
    .add-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(255, 255, 255, 0.4);
        color: #1d4ed8;
    }
    
    .table-container {
        background: white;
        border-radius: 1.25rem;
        padding: 2.5rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        border: 1px solid rgba(0,0,0,0.04);
        animation: fadeInUp 0.6s ease-out;
    }
    
    .category-icon {
        width: 55px;
        height: 55px;
        border-radius: 1rem;
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.3rem;
        transition: all 0.3s;
        position: relative;
    }
    
    .category-icon::after {
        content: '';
        position: absolute;
        inset: -5px;
        border-radius: 1rem;
        background: inherit;
        opacity: 0.2;
        filter: blur(10px);
        z-index: -1;
    }
    
    .category-icon:hover {
        transform: rotate(5deg) scale(1.1);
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
    
    .category-name {
        font-weight: 700;
        color: #1e293b;
        font-size: 1.05rem;
    }
    
    .slug-code {
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        color: #2563eb;
        padding: 0.4rem 0.9rem;
        border-radius: 0.5rem;
        font-family: 'Courier New', monospace;
        font-size: 0.9rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .description-text {
        color: #64748b;
        font-size: 0.95rem;
        max-width: 300px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    
    .book-count-badge {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #1e40af;
        padding: 0.5rem 1rem;
        border-radius: 2rem;
        font-size: 0.9rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .book-count-badge i {
        font-size: 0.85rem;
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
    
    .btn-view {
        border-color: #0ea5e9;
        color: #0ea5e9;
        background: #f0f9ff;
    }
    
    .btn-view:hover {
        background: #0ea5e9;
        color: white;
    }
    
    .btn-delete {
        border-color: #dc2626;
        color: #dc2626;
        background: #fef2f2;
    }
    
    .btn-delete:hover {
        background: #dc2626;
        color: white;
    }
    
    .btn-disabled {
        border-color: #cbd5e1;
        color: #94a3b8;
        background: #f8fafc;
        cursor: not-allowed;
        opacity: 0.6;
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
    
    .stats-summary {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 1.5rem;
        border-radius: 1rem;
        margin-bottom: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .stats-item {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .stats-icon {
        width: 50px;
        height: 50px;
        border-radius: 0.75rem;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.25rem;
    }
    
    .stats-info h3 {
        font-size: 1.75rem;
        font-weight: 800;
        color: #1e293b;
        margin: 0;
    }
    
    .stats-info p {
        font-size: 0.9rem;
        color: #64748b;
        margin: 0;
    }
</style>

<div class="page-header d-flex justify-content-between align-items-center">
    <h2>
        <i class="fas fa-tags"></i>
        Quản lý thể loại
    </h2>
    <a href="<?= SITE_URL ?>/admin/categories/create" class="add-btn">
        <i class="fas fa-plus me-2"></i>Thêm thể loại
    </a>
</div>

<div class="table-container">
    <div class="stats-summary">
        <div class="stats-item">
            <div class="stats-icon">
                <i class="fas fa-layer-group"></i>
            </div>
            <div class="stats-info">
                <h3><?= count($categories) ?></h3>
                <p>Tổng thể loại</p>
            </div>
        </div>
        <div class="stats-item">
            <div class="stats-icon" style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);">
                <i class="fas fa-book"></i>
            </div>
            <div class="stats-info">
                <h3><?= array_sum(array_column($categories, 'book_count')) ?></h3>
                <p>Tổng sách</p>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên thể loại</th>
                    <th>Slug</th>
                    <th>Mô tả</th>
                    <th>Số sách</th>
                    <th>Ngày tạo</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($categories)): ?>
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="fas fa-tags"></i>
                                <p>Chưa có thể loại nào</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php 
                    $gradients = [
                        'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
                        'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
                        'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
                        'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)',
                        'linear-gradient(135deg, #fa709a 0%, #fee140 100%)',
                        'linear-gradient(135deg, #30cfd0 0%, #330867 100%)',
                        'linear-gradient(135deg, #a8edea 0%, #fed6e3 100%)',
                        'linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%)',
                    ];
                    foreach ($categories as $index => $category): 
                        $gradient = $gradients[$index % count($gradients)];
                    ?>
                        <tr>
                            <td><strong style="color: #64748b;">#<?= $category['id'] ?></strong></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="category-icon" style="background: <?= $gradient ?>;">
                                        <i class="fas fa-book"></i>
                                    </div>
                                    <span class="category-name"><?= htmlspecialchars($category['name']) ?></span>
                                </div>
                            </td>
                            <td><span class="slug-code"><?= htmlspecialchars($category['slug']) ?></span></td>
                            <td><span class="description-text" title="<?= htmlspecialchars($category['description']) ?>"><?= htmlspecialchars($category['description']) ?></span></td>
                            <td>
                                <span class="book-count-badge">
                                    <i class="fas fa-book"></i>
                                    <?= $category['book_count'] ?> sách
                                </span>
                            </td>
                            <td>
                                <span class="date-text">
                                    <i class="fas fa-clock"></i>
                                    <?= formatDate($category['created_at']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="<?= SITE_URL ?>/books?category=<?= $category['id'] ?>" class="action-btn btn-view" target="_blank" title="Xem sách">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <?php if ($category['book_count'] == 0): ?>
                                        <a href="<?= SITE_URL ?>/admin/categories/delete/<?= $category['id'] ?>" class="action-btn btn-delete confirm-delete" title="Xóa">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    <?php else: ?>
                                        <button class="action-btn btn-disabled" disabled title="Không thể xóa (còn <?= $category['book_count'] ?> sách)">
                                            <i class="fas fa-lock"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../../layouts/admin_footer.php'; ?>
