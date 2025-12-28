<?php 
$pageTitle = 'Quản lý sách - Admin';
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
    }
    
    .search-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
    }
    
    .stats-badge {
        background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
        padding: 0.75rem 1.5rem;
        border-radius: 0.75rem;
        font-weight: 600;
        color: #475569;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .stats-badge strong {
        color: #2563eb;
        font-size: 1.25rem;
    }
    
    .book-thumbnail {
        width: 60px;
        height: 85px;
        object-fit: cover;
        border-radius: 0.75rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        transition: all 0.3s;
    }
    
    .book-thumbnail:hover {
        transform: scale(1.1);
        box-shadow: 0 8px 20px rgba(0,0,0,0.25);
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
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        transform: scale(1.01);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    
    .table tbody td {
        padding: 1.25rem 1rem;
        vertical-align: middle;
        border: none;
    }
    
    .book-title {
        font-weight: 700;
        color: #1e293b;
        font-size: 1rem;
        margin-bottom: 0.25rem;
    }
    
    .book-views {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        color: #64748b;
        font-size: 0.85rem;
    }
    
    .price-current {
        font-size: 1.15rem;
        font-weight: 800;
        color: #dc2626;
    }
    
    .price-old {
        color: #94a3b8;
        text-decoration: line-through;
        font-size: 0.9rem;
    }
    
    .stock-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.4rem 1rem;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.9rem;
    }
    
    .stock-available {
        background: #d1fae5;
        color: #065f46;
    }
    
    .stock-low {
        background: #fef3c7;
        color: #92400e;
    }
    
    .stock-out {
        background: #fee2e2;
        color: #991b1b;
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
    }
    
    .status-active {
        background: #d1fae5;
        color: #065f46;
    }
    
    .status-inactive {
        background: #fee2e2;
        color: #991b1b;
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
    
    .btn-edit {
        border-color: #2563eb;
        color: #2563eb;
        background: #eff6ff;
    }
    
    .btn-edit:hover {
        background: #2563eb;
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
    
    .category-tag {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        color: #1e40af;
        padding: 0.35rem 0.85rem;
        border-radius: 0.5rem;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-block;
    }
    
    .author-name {
        color: #64748b;
        font-size: 0.95rem;
        font-weight: 500;
    }
    
    .filter-section {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 1.5rem;
        border-radius: 1rem;
        margin-bottom: 1.5rem;
    }
</style>

<div class="page-header d-flex justify-content-between align-items-center">
    <h2>
        <i class="fas fa-book"></i>
        Quản lý sách
    </h2>
    <a href="<?= SITE_URL ?>/admin/books/create" class="add-btn">
        <i class="fas fa-plus me-2"></i>Thêm sách mới
    </a>
</div>

<div class="table-container">
    <div class="filter-section">
        <div class="row align-items-center">
            <div class="col-md-7">
                <form action="<?= SITE_URL ?>/admin/books" method="GET" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control search-bar" placeholder="🔍 Tìm kiếm theo tên sách, tác giả..." 
                           value="<?= $_GET['search'] ?? '' ?>">
                    <button type="submit" class="search-btn">
                        <i class="fas fa-search me-2"></i>Tìm kiếm
                    </button>
                </form>
            </div>
            <div class="col-md-5 text-end">
                <span class="stats-badge">
                    <i class="fas fa-books"></i>
                    Tổng: <strong><?= $totalBooks ?></strong> sách
                </span>
            </div>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Ảnh</th>
                    <th>Tên sách</th>
                    <th>Tác giả</th>
                    <th>Thể loại</th>
                    <th>Giá</th>
                    <th>Tồn kho</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($books)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted">Không có sách nào</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($books as $book): ?>
                        <tr>
                            <td><strong style="color: #64748b;">#<?= $book['id'] ?></strong></td>
                            <td>
                                <img src="<?= getImageUrl($book['image']) ?>" alt="<?= htmlspecialchars($book['title']) ?>" class="book-thumbnail">
                            </td>
                            <td>
                                <div class="book-title"><?= htmlspecialchars($book['title']) ?></div>
                                <div class="book-views">
                                    <i class="fas fa-eye"></i>
                                    <?= number_format($book['views']) ?> lượt xem
                                </div>
                            </td>
                            <td><span class="author-name"><?= htmlspecialchars($book['author']) ?></span></td>
                            <td><span class="category-tag"><?= htmlspecialchars($book['category_name']) ?></span></td>
                            <td>
                                <div class="price-current"><?= formatPrice($book['discount_price'] ?? $book['price']) ?></div>
                                <?php if ($book['discount_price']): ?>
                                    <div class="price-old"><?= formatPrice($book['price']) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php 
                                $stock = $book['stock'];
                                if ($stock > 20): 
                                    $stockClass = 'stock-available';
                                    $stockIcon = 'fa-check-circle';
                                elseif ($stock > 0): 
                                    $stockClass = 'stock-low';
                                    $stockIcon = 'fa-exclamation-circle';
                                else: 
                                    $stockClass = 'stock-out';
                                    $stockIcon = 'fa-times-circle';
                                endif;
                                ?>
                                <span class="stock-badge <?= $stockClass ?>">
                                    <i class="fas <?= $stockIcon ?>"></i>
                                    <?= $stock > 0 ? $stock : 'Hết hàng' ?>
                                </span>
                            </td>
                            <td>
                                <span class="status-badge status-<?= $book['status'] ?>">
                                    <?= $book['status'] === 'active' ? 'Hoạt động' : 'Ẩn' ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="<?= SITE_URL ?>/book/<?= $book['slug'] ?>" class="action-btn btn-view" target="_blank" title="Xem">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?= SITE_URL ?>/admin/books/edit/<?= $book['id'] ?>" class="action-btn btn-edit" title="Sửa">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?= SITE_URL ?>/admin/books/delete/<?= $book['id'] ?>" class="action-btn btn-delete confirm-delete" title="Xóa">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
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
                        <a class="page-link" href="?page=<?= $i ?><?= !empty($_GET['search']) ? '&search=' . urlencode($_GET['search']) : '' ?>">
                            <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../../layouts/admin_footer.php'; ?>
