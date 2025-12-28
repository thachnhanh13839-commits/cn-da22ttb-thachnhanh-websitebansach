<?php 
$pageTitle = 'Danh sách sách - BookStore';
require_once __DIR__ . '/../layouts/header.php'; 
?>

<style>
    .filter-sidebar {
        background: white;
        border-radius: 1.2rem;
        padding: 2rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
        border: 1px solid #f3f4f6;
        position: sticky;
        top: 100px;
    }
    
    .filter-title {
        font-weight: 800;
        font-size: 1.3rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 3px solid var(--primary-color);
        color: var(--dark-color);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .filter-title i {
        color: var(--primary-color);
    }
    
    .filter-section {
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #f3f4f6;
    }
    
    .filter-section:last-of-type {
        border-bottom: none;
    }
    
    .filter-label {
        font-weight: 700;
        font-size: 0.95rem;
        margin-bottom: 0.8rem;
        color: #374151;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .filter-label i {
        color: var(--primary-color);
        font-size: 0.9rem;
    }
    
    .form-select,
    .form-control {
        border: 2px solid #e5e7eb;
        border-radius: 0.75rem;
        padding: 0.75rem 1rem;
        font-weight: 500;
        transition: all 0.3s;
        background: white;
        cursor: pointer;
    }
    
    .form-select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%232563eb' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 16px 12px;
        padding-right: 2.5rem;
    }
    
    .form-select:hover {
        border-color: #2563eb;
        background-color: #f8fafc;
    }
    
    .form-select:focus,
    .form-control:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        background-color: white;
    }
    
    .form-select option {
        padding: 0.75rem;
        font-weight: 500;
    }
    
    .form-select option:hover {
        background: #eff6ff;
    }
    
    .btn-filter-apply {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        border: none;
        padding: 0.9rem;
        border-radius: 0.75rem;
        font-weight: 700;
        width: 100%;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    }
    
    .btn-filter-apply:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
    }
    
    .btn-filter-clear {
        background: white;
        color: #6b7280;
        border: 2px solid #e5e7eb;
        padding: 0.9rem;
        border-radius: 0.75rem;
        font-weight: 700;
        width: 100%;
        transition: all 0.3s;
        margin-top: 0.75rem;
    }
    
    .btn-filter-clear:hover {
        background: #f9fafb;
        border-color: var(--danger-color);
        color: var(--danger-color);
    }
    
    .price-range-inputs {
        display: flex;
        gap: 0.75rem;
        align-items: center;
    }
    
    .price-range-separator {
        color: #9ca3af;
        font-weight: 600;
    }
    
    .book-card {
        background: white;
        border-radius: 1.2rem;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
        border: 1px solid rgba(0,0,0,0.05);
    }
    
    .book-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 20px 40px rgba(37, 99, 235, 0.25);
        border-color: rgba(37, 99, 235, 0.3);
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
        top: 12px;
        right: 12px;
        background: #fbbf24;
        color: #7f1d1d;
        padding: 0.4rem 1rem;
        border-radius: 2rem;
        font-size: 0.85rem;
        font-weight: 800;
        box-shadow: 0 4px 15px rgba(251, 191, 36, 0.5);
        border: 2px solid white;
    }
    
    .book-content {
        padding: 1.2rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    
    .book-title {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--dark-color);
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .book-author {
        color: #6b7280;
        font-size: 0.9rem;
        margin-bottom: 0.8rem;
    }
    
    .book-price {
        margin-top: auto;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }
    
    .price-current {
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--danger-color);
    }
    
    .price-old {
        font-size: 1rem;
        color: #9ca3af;
        text-decoration: line-through;
    }
    
    .btn-add-cart {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        border: none;
        padding: 0.8rem;
        border-radius: 0.75rem;
        font-weight: 700;
        transition: all 0.3s;
        width: 100%;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        position: relative;
        overflow: hidden;
    }
    
    .btn-add-cart::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.5s;
    }
    
    .btn-add-cart:hover::before {
        left: 100%;
    }
    
    .btn-add-cart:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
    }
    
    .pagination {
        margin-top: 2rem;
    }
    
    .page-link {
        color: var(--primary-color);
        border: 2px solid #e5e7eb;
        margin: 0 0.2rem;
        border-radius: 0.5rem;
    }
    
    .page-link:hover {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
    }
    
    .page-item.active .page-link {
        background: var(--primary-color);
        border-color: var(--primary-color);
    }
    
    .books-header {
        background: white;
        border-radius: 1rem;
        padding: 1.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        border: 1px solid #e2e8f0;
    }
    
    .books-header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .books-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .books-title i {
        color: #2563eb;
        font-size: 1.5rem;
    }
    
    .books-count {
        background: #eff6ff;
        color: #2563eb;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.95rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .books-count i {
        font-size: 0.875rem;
    }
    
    @media (max-width: 768px) {
        .books-header-content {
            flex-direction: column;
            gap: 1rem;
            text-align: center;
        }
    }
    
    /* Quick View Modal */
    .quick-view-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.7);
        z-index: 9999;
        animation: fadeIn 0.3s ease;
    }
    
    .quick-view-overlay.active {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }
    
    .quick-view-modal {
        background: white;
        border-radius: 1rem;
        max-width: 900px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        animation: slideUp 0.3s ease;
        position: relative;
    }
    
    .quick-view-close {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: white;
        border: none;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        z-index: 10;
        transition: all 0.2s;
    }
    
    .quick-view-close:hover {
        background: #f3f4f6;
        transform: rotate(90deg);
    }
    
    .quick-view-content {
        padding: 2rem;
    }
    
    .quick-view-image {
        width: 100%;
        max-height: 500px;
        object-fit: cover;
        border-radius: 0.75rem;
        margin-bottom: 1rem;
        background: #f3f4f6;
    }
    
    .quick-view-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.75rem;
    }
    
    .quick-view-author {
        color: #64748b;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .quick-view-price {
        font-size: 1.75rem;
        font-weight: 700;
        color: #2563eb;
        margin-bottom: 1rem;
    }
    
    .quick-view-price-old {
        color: #94a3b8;
        text-decoration: line-through;
        margin-left: 0.75rem;
    }
    
    .quick-view-description {
        color: #475569;
        line-height: 1.6;
        margin-bottom: 1.5rem;
        max-height: 4.8em;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        text-overflow: ellipsis;
    }
    
    .quick-view-actions {
        display: flex;
        gap: 1rem;
    }
    
    .quick-view-btn {
        flex: 1;
        padding: 1rem;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
    }
    
    .quick-view-btn-primary {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: white;
    }
    
    .quick-view-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
    }
    
    .quick-view-btn-secondary {
        background: white;
        color: #2563eb;
        border: 2px solid #2563eb;
    }
    
    .quick-view-btn-secondary:hover {
        background: #eff6ff;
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

<div class="row">
    <!-- Sidebar Filter -->
    <div class="col-lg-3">
        <div class="filter-sidebar">
            <h5 class="filter-title">
                <i class="fas fa-sliders-h"></i>
                <span>Bộ lọc</span>
            </h5>
            
            <form action="<?= SITE_URL ?>/books" method="GET">
                <!-- Category Filter -->
                <div class="filter-section">
                    <label class="filter-label">
                        <i class="fas fa-tags"></i>
                        <span>Thể loại</span>
                    </label>
                    <select name="category" class="form-select">
                        <option value="">Tất cả thể loại</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= ($filters['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <!-- Price Filter -->
                <div class="filter-section">
                    <label class="filter-label">
                        <i class="fas fa-dollar-sign"></i>
                        <span>Khoảng giá</span>
                    </label>
                    <div class="price-range-inputs">
                        <input type="number" name="min_price" class="form-control" placeholder="Từ" 
                               value="<?= $filters['min_price'] ?? '' ?>">
                        <span class="price-range-separator">—</span>
                        <input type="number" name="max_price" class="form-control" placeholder="Đến" 
                               value="<?= $filters['max_price'] ?? '' ?>">
                    </div>
                </div>
                
                <!-- Sort -->
                <div class="filter-section">
                    <label class="filter-label">
                        <i class="fas fa-sort-amount-down"></i>
                        <span>Sắp xếp</span>
                    </label>
                    <select name="sort" class="form-select">
                        <option value="created_at" <?= ($filters['sort'] == 'created_at') ? 'selected' : '' ?>>🆕 Mới nhất</option>
                        <option value="price_asc" <?= ($filters['sort'] == 'price_asc') ? 'selected' : '' ?>>💰 Giá tăng dần</option>
                        <option value="price_desc" <?= ($filters['sort'] == 'price_desc') ? 'selected' : '' ?>>💎 Giá giảm dần</option>
                        <option value="name_asc" <?= ($filters['sort'] == 'name_asc') ? 'selected' : '' ?>>🔤 Tên A-Z</option>
                        <option value="popular" <?= ($filters['sort'] == 'popular') ? 'selected' : '' ?>>🔥 Phổ biến</option>
                    </select>
                </div>
                
                <button type="submit" class="btn-filter-apply">
                    <i class="fas fa-check-circle me-2"></i>Áp dụng bộ lọc
                </button>
                
                <?php if (!empty(array_filter($filters))): ?>
                    <a href="<?= SITE_URL ?>/books" class="btn btn-filter-clear">
                        <i class="fas fa-redo me-2"></i>Đặt lại bộ lọc
                    </a>
                <?php endif; ?>
            </form>
        </div>
    </div>
    
    <!-- Books List -->
    <div class="col-lg-9">
        <div class="books-header">
            <div class="books-header-content">
                <h2 class="books-title">
                    <i class="fas fa-book"></i>
                    <span>Danh sách sách</span>
                </h2>
                <span class="books-count">
                    <i class="fas fa-box"></i>
                    <?= $totalBooks ?> cuốn sách
                </span>
            </div>
        </div>
        
        <?php if (empty($books)): ?>
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle fa-3x mb-3"></i>
                <h5>Không tìm thấy sách nào</h5>
                <p>Vui lòng thử lại với bộ lọc khác</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($books as $book): ?>
                    <div class="col-lg-4 col-md-6">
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
                                
                                <button type="button" class="btn-add-cart" onclick="showQuickView(<?= $book['id'] ?>)">
                                    <i class="fas fa-eye me-2"></i>Xem nhanh
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <nav aria-label="Page navigation" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?= $page - 1 ?><?= http_build_query(array_filter($filters)) ? '&' . http_build_query(array_filter($filters)) : '' ?>">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?><?= http_build_query(array_filter($filters)) ? '&' . http_build_query(array_filter($filters)) : '' ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($page < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?= $page + 1 ?><?= http_build_query(array_filter($filters)) ? '&' . http_build_query(array_filter($filters)) : '' ?>">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Quick View Modal -->
<div class="quick-view-overlay" id="quickViewModal">
    <div class="quick-view-modal">
        <button class="quick-view-close" onclick="closeQuickView()">
            <i class="fas fa-times"></i>
        </button>
        <div class="quick-view-content">
            <div class="row">
                <div class="col-md-5">
                    <img id="qv-image" src="" alt="" class="quick-view-image">
                </div>
                <div class="col-md-7">
                    <h2 id="qv-title" class="quick-view-title"></h2>
                    <p id="qv-author" class="quick-view-author"></p>
                    <div id="qv-price" class="quick-view-price"></div>
                    <p id="qv-description" class="quick-view-description"></p>
                    <div class="quick-view-actions">
                        <button class="quick-view-btn quick-view-btn-secondary" onclick="viewDetail()">
                            <i class="fas fa-info-circle me-2"></i>Xem chi tiết
                        </button>
                        <button class="quick-view-btn quick-view-btn-primary" onclick="addToCartFromQuickView()">
                            <i class="fas fa-cart-plus me-2"></i>Thêm vào giỏ
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let currentBookData = null;

function getImageUrl(imagePath) {
    console.log('Image path received:', imagePath);
    if (!imagePath || imagePath === 'null' || imagePath === 'undefined') {
        return '<?= SITE_URL ?>/public/images/logosach.jpg';
    }
    
    // If image path already contains http, use it as is
    if (imagePath.startsWith('http://') || imagePath.startsWith('https://')) {
        console.log('Using full URL:', imagePath);
        return imagePath;
    }
    
    // If it's just a filename like "books/abc.jpg", prepend uploads URL
    const finalUrl = '<?= SITE_URL ?>/public/uploads/' + imagePath;
    console.log('Final image URL:', finalUrl);
    return finalUrl;
}

function showQuickView(bookId) {
    // Fetch book data
    fetch('<?= SITE_URL ?>/api/book.php?id=' + bookId)
        .then(response => response.json())
        .then(book => {
            currentBookData = book;
            
            // Update modal content
            const imgElement = document.getElementById('qv-image');
            const imageUrl = getImageUrl(book.image);
            
            // Set default image first
            imgElement.src = '<?= SITE_URL ?>/public/images/logosach.jpg';
            imgElement.alt = book.title;
            
            // Then try to load the actual image
            const testImg = new Image();
            testImg.onload = function() {
                console.log('Image loaded successfully:', imageUrl);
                imgElement.src = imageUrl;
            };
            testImg.onerror = function() {
                console.error('Image failed to load:', imageUrl);
                console.log('Using fallback image');
            };
            testImg.src = imageUrl;
            
            document.getElementById('qv-title').textContent = book.title;
            document.getElementById('qv-author').innerHTML = '<i class="fas fa-user me-2"></i>Tác giả: ' + book.author;
            
            let priceHtml = formatPrice(book.discount_price || book.price);
            if (book.discount_price) {
                priceHtml += '<span class="quick-view-price-old">' + formatPrice(book.price) + '</span>';
            }
            document.getElementById('qv-price').innerHTML = priceHtml;
            
            document.getElementById('qv-description').textContent = book.description || 'Chưa có mô tả';
            
            // Show modal
            document.getElementById('quickViewModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Không thể tải thông tin sách');
        });
}

function closeQuickView() {
    document.getElementById('quickViewModal').classList.remove('active');
    document.body.style.overflow = '';
}

function viewDetail() {
    if (currentBookData) {
        window.location.href = '<?= SITE_URL ?>/book/' + currentBookData.slug;
    }
}

function addToCartFromQuickView() {
    if (currentBookData) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= SITE_URL ?>/cart/add';
        
        const bookIdInput = document.createElement('input');
        bookIdInput.type = 'hidden';
        bookIdInput.name = 'book_id';
        bookIdInput.value = currentBookData.id;
        
        const quantityInput = document.createElement('input');
        quantityInput.type = 'hidden';
        quantityInput.name = 'quantity';
        quantityInput.value = '1';
        
        form.appendChild(bookIdInput);
        form.appendChild(quantityInput);
        document.body.appendChild(form);
        form.submit();
    }
}

function formatPrice(price) {
    return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(price);
}

// Close modal when clicking outside
document.getElementById('quickViewModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeQuickView();
    }
});

// Close modal with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeQuickView();
    }
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
