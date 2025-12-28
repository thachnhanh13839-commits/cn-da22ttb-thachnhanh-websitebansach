<?php 
$pageTitle = 'Tìm kiếm: ' . htmlspecialchars($keyword) . ' - BookStore';
require_once __DIR__ . '/../layouts/header.php';
?>

<style>
    .search-header {
        background: white;
        padding: 2rem;
        border-radius: 1rem;
        margin-bottom: 2rem;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    
    .search-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .search-title i {
        color: #2563eb;
    }
    
    .search-keyword {
        color: #2563eb;
        font-weight: 700;
        background: #eff6ff;
        padding: 0.25rem 0.75rem;
        border-radius: 0.375rem;
    }
    
    .search-count {
        color: #64748b;
        font-size: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .search-count strong {
        color: #2563eb;
        font-size: 1.25rem;
    }
    
    .no-results {
        text-align: center;
        padding: 5rem 2rem;
        background: white;
        border-radius: 1rem;
        border: 1px solid #e2e8f0;
    }
    
    .no-results-icon {
        width: 120px;
        height: 120px;
        background: #f1f5f9;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2rem;
    }
    
    .no-results-icon i {
        font-size: 3rem;
        color: #cbd5e1;
    }
    
    .no-results h3 {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1rem;
    }
    
    .no-results p {
        color: #64748b;
        font-size: 1rem;
        margin-bottom: 0.5rem;
    }
    
    .no-results .suggestions-title {
        color: #475569;
        font-weight: 600;
        font-size: 1rem;
        margin-top: 2rem;
        margin-bottom: 1rem;
    }
    
    .suggestions-list {
        list-style: none;
        padding: 0;
        max-width: 400px;
        margin: 0 auto 2rem;
        text-align: left;
    }
    
    .suggestions-list li {
        padding: 0.75rem 1rem;
        background: #f8fafc;
        border-radius: 0.5rem;
        margin-bottom: 0.5rem;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .suggestions-list li i {
        color: #2563eb;
        font-size: 0.9rem;
    }
</style>

<div class="search-header">
    <h1 class="search-title">
        <i class="fas fa-search"></i>
        <span>Kết quả tìm kiếm:</span>
        <span class="search-keyword"><?= htmlspecialchars($keyword) ?></span>
    </h1>
    <p class="search-count mb-0">
        <i class="fas fa-book"></i>
        <span>Tìm thấy <strong><?= $totalBooks ?></strong> kết quả</span>
    </p>
</div>

<?php if (empty($books)): ?>
    <div class="no-results">
        <div class="no-results-icon">
            <i class="fas fa-search"></i>
        </div>
        <h3>Không tìm thấy kết quả</h3>
        <p>Không tìm thấy sách nào phù hợp với từ khóa</p>
        <p style="font-size: 1.1rem; color: #2563eb; font-weight: 600;">"<?= htmlspecialchars($keyword) ?>"</p>
        
        <p class="suggestions-title">💡 Gợi ý tìm kiếm:</p>
        <ul class="suggestions-list">
            <li>
                <i class="fas fa-check-circle"></i>
                <span>Kiểm tra lại chính tả từ khóa</span>
            </li>
            <li>
                <i class="fas fa-check-circle"></i>
                <span>Thử sử dụng từ khóa khác</span>
            </li>
            <li>
                <i class="fas fa-check-circle"></i>
                <span>Sử dụng từ khóa ngắn gọn hơn</span>
            </li>
        </ul>
        
        <a href="<?= SITE_URL ?>/books" class="btn btn-primary btn-lg">
            <i class="fas fa-book me-2"></i>Xem tất cả sách
        </a>
    </div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($books as $book): ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="book-card">
                    <a href="<?= SITE_URL ?>/book/<?= $book['slug'] ?>" class="text-decoration-none">
                        <div class="book-image">
                            <img src="<?= getImageUrl($book['image']) ?>" alt="<?= htmlspecialchars($book['title']) ?>">
                            <?php if ($book['discount_price']): ?>
                                <?php $discount = round((($book['price'] - $book['discount_price']) / $book['price']) * 100); ?>
                                <span class="book-badge">-<?= $discount ?>%</span>
                            <?php endif; ?>
                        </div>
                    </a>
                    
                    <div class="book-content">
                        <a href="<?= SITE_URL ?>/book/<?= $book['slug'] ?>" class="text-decoration-none">
                            <h3 class="book-title"><?= htmlspecialchars($book['title']) ?></h3>
                        </a>
                        <p class="book-author">
                            <i class="fas fa-user me-1"></i><?= htmlspecialchars($book['author']) ?>
                        </p>
                        
                        <div class="book-price">
                            <span class="price-current"><?= formatPrice($book['discount_price'] ?? $book['price']) ?></span>
                            <?php if ($book['discount_price']): ?>
                                <span class="price-old"><?= formatPrice($book['price']) ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <a href="<?= SITE_URL ?>/book/<?= $book['slug'] ?>" class="btn-add-cart">
                            <i class="fas fa-eye me-2"></i>Xem nhanh
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <nav class="mt-5">
            <ul class="pagination justify-content-center">
                <?php if ($page > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="<?= SITE_URL ?>/search?q=<?= urlencode($keyword) ?>&page=<?= $page - 1 ?>">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                    </li>
                <?php endif; ?>
                
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="<?= SITE_URL ?>/search?q=<?= urlencode($keyword) ?>&page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
                
                <?php if ($page < $totalPages): ?>
                    <li class="page-item">
                        <a class="page-link" href="<?= SITE_URL ?>/search?q=<?= urlencode($keyword) ?>&page=<?= $page + 1 ?>">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    <?php endif; ?>
<?php endif; ?>

<style>
    /* Book Cards - Same style as home page */
    .book-card {
        background: white;
        border-radius: 0.75rem;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        border: 1px solid #e2e8f0;
    }
    
    .book-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(37, 99, 235, 0.15);
        border-color: #2563eb;
    }
    
    .book-image {
        position: relative;
        padding-top: 140%;
        overflow: hidden;
        background: #f3f4f6;
    }
    
    .book-image img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .book-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: #ef4444;
        color: white;
        padding: 0.35rem 0.75rem;
        border-radius: 0.375rem;
        font-size: 0.8rem;
        font-weight: 700;
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
    }
    
    .book-content {
        padding: 1rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    
    .book-title {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: #1e293b;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.4;
    }
    
    .book-author {
        color: #64748b;
        font-size: 0.875rem;
        margin-bottom: 0.75rem;
    }
    
    .book-price {
        margin-top: auto;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 0.75rem;
    }
    
    .price-current {
        font-size: 1.25rem;
        font-weight: 700;
        color: #2563eb;
    }
    
    .price-old {
        font-size: 0.9rem;
        color: #94a3b8;
        text-decoration: line-through;
    }
    
    .btn-add-cart {
        background: #2563eb;
        color: white;
        border: none;
        padding: 0.75rem;
        border-radius: 0.5rem;
        font-weight: 600;
        transition: all 0.2s;
        width: 100%;
        font-size: 0.95rem;
    }
    
    .btn-add-cart:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }
    
    /* Pagination */
    .pagination .page-link {
        color: #2563eb;
        border: 1px solid #e2e8f0;
        padding: 0.5rem 0.75rem;
        margin: 0 0.25rem;
        border-radius: 0.375rem;
        transition: all 0.2s;
    }
    
    .pagination .page-link:hover {
        background: #eff6ff;
        border-color: #2563eb;
    }
    
    .pagination .page-item.active .page-link {
        background: #2563eb;
        border-color: #2563eb;
        color: white;
    }
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
