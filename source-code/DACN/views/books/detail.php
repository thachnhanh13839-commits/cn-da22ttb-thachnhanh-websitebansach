<?php 
$pageTitle = htmlspecialchars($book['title']) . ' - BookStore';
require_once __DIR__ . '/../layouts/header.php'; 
?>

<style>
    .book-detail-page {
        background: #f8fafc;
        padding: 2rem 0;
        min-height: 100vh;
    }
    
    .book-detail-container {
        background: white;
        border-radius: 1rem;
        padding: 2.5rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        border: 1px solid #e2e8f0;
        margin-bottom: 2rem;
    }
    
    .book-image-wrapper {
        position: relative;
        border-radius: 0.75rem;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .book-detail-image {
        width: 100%;
        display: block;
        border-radius: 0.75rem;
    }
    
    .book-badge {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: #ef4444;
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-weight: 700;
        font-size: 0.95rem;
        box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
        z-index: 1;
    }
    
    .book-title {
        font-size: 1.875rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1rem;
        line-height: 1.3;
    }
    
    .book-author {
        font-size: 1rem;
        color: #64748b;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .book-author i {
        color: #2563eb;
    }
    
    .rating-stars {
        color: #fbbf24;
        font-size: 1.125rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .book-price-section {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        padding: 1.5rem;
        border-radius: 0.75rem;
        margin: 1.5rem 0;
        border: 1px solid #bfdbfe;
    }
    
    .price-current {
        font-size: 2rem;
        font-weight: 700;
        color: #2563eb;
    }
    
    .price-old {
        font-size: 1.125rem;
        color: #94a3b8;
        text-decoration: line-through;
        margin-left: 1rem;
    }
    
    .book-info-table {
        margin: 1.5rem 0;
        background: #f8fafc;
        border-radius: 0.75rem;
        padding: 1rem;
    }
    
    .book-info-table tr {
        border-bottom: 1px solid #e2e8f0;
    }
    
    .book-info-table tr:last-child {
        border-bottom: none;
    }
    
    .book-info-table td {
        padding: 0.875rem;
    }
    
    .book-info-table td:first-child {
        font-weight: 600;
        color: #64748b;
        width: 150px;
        font-size: 0.95rem;
    }
    
    .book-info-table td:last-child {
        color: #1e293b;
        font-weight: 500;
    }
    
    .quantity-selector {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin: 1.5rem 0;
        background: #f8fafc;
        padding: 1rem;
        border-radius: 0.75rem;
        border: 1px solid #e2e8f0;
    }
    
    .quantity-selector label {
        font-weight: 600;
        color: #1e293b;
        margin: 0;
    }
    
    .quantity-input {
        width: 80px;
        text-align: center;
        padding: 0.625rem;
        border: 1px solid #e2e8f0;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 1rem;
    }
    
    .action-buttons {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.75rem;
        margin-top: 1.5rem;
    }
    
    .action-buttons form {
        margin: 0;
    }
    
    .btn-add-to-cart,
    .btn-buy-now {
        width: 100%;
        padding: 1rem 1.5rem;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.2s;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }
    
    .btn-add-to-cart {
        background: white;
        color: #2563eb;
        border: 2px solid #2563eb;
    }
    
    .btn-add-to-cart:hover {
        background: #eff6ff;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
    }
    
    .btn-buy-now {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: white;
        border: none;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }
    
    .btn-buy-now:hover {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
    }
    
    @media (max-width: 576px) {
        .action-buttons {
            grid-template-columns: 1fr;
        }
    }
    
    .book-description-section {
        background: white;
        border-radius: 1rem;
        padding: 2rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        border: 1px solid #e2e8f0;
        margin-bottom: 2rem;
    }
    
    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .section-title i {
        color: #2563eb;
    }
    
    .book-description {
        color: #475569;
        line-height: 1.8;
        font-size: 1rem;
        position: relative;
        overflow: hidden;
        transition: max-height 0.3s ease;
    }
    
    .book-description.collapsed {
        max-height: 7.2em; /* ~4 lines at 1.8 line-height */
    }
    
    .book-description.collapsed::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3em;
        background: linear-gradient(to bottom, transparent, white);
    }
    
    .btn-toggle-description {
        margin-top: 1rem;
        background: #eff6ff;
        color: #2563eb;
        border: 1px solid #bfdbfe;
        padding: 0.625rem 1.25rem;
        border-radius: 0.5rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .btn-toggle-description:hover {
        background: #dbeafe;
        border-color: #93c5fd;
        transform: translateY(-1px);
    }
    
    .btn-toggle-description i {
        transition: transform 0.3s ease;
    }
    
    .btn-toggle-description.expanded i {
        transform: rotate(180deg);
    }
    
    .reviews-section {
        background: white;
        border-radius: 1rem;
        padding: 2rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        border: 1px solid #e2e8f0;
    }
    
    .review-form {
        background: #f8fafc;
        padding: 1.5rem;
        border-radius: 0.75rem;
        border: 1px solid #e2e8f0;
        margin-bottom: 2rem;
    }
    
    .rating-input {
        display: flex;
        gap: 0.5rem;
        margin-top: 0.5rem;
    }
    
    .rating-input input[type="radio"] {
        display: none;
    }
    
    .rating-input label {
        font-size: 2rem;
        color: #cbd5e1;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .rating-input label:hover,
    .rating-input input[type="radio"]:checked ~ label {
        color: #fbbf24;
    }
    
    .reviews-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    
    .review-item {
        background: #f8fafc;
        padding: 1.5rem;
        border-radius: 0.75rem;
        border: 1px solid #e2e8f0;
    }
    
    .review-user-row {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 0.25rem;
        margin-left: 1rem;
    }
    
    .review-avatar {
        width: 42px;
        height: 42px;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1.1rem;
        overflow: hidden;
        flex-shrink: 0;
    }
    
    .review-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .review-author {
        font-weight: 600;
        color: #1e293b;
        font-size: 1.1rem;
        line-height: 1.2;
    }
    
    .review-content {
        margin-left: calc(1rem + 50px + 1rem);
    }
    
    .review-date {
        color: #64748b;
        font-size: 0.875rem;
        display: flex;
        align-items: center;
        gap: 0.375rem;
        margin-bottom: 0.5rem;
    }
    
    .review-date i {
        font-size: 0.75rem;
    }
    
    .rating-stars {
        margin-bottom: 0.75rem;
    }
    
    .review-comment {
        color: #475569;
        line-height: 1.6;
        margin: 0;
    }
    
    .empty-reviews {
        text-align: center;
        padding: 4rem 2rem;
        color: #94a3b8;
    }
    
    .empty-reviews i {
        font-size: 4rem;
        margin-bottom: 1rem;
        color: #cbd5e1;
    }
    
    .empty-reviews p {
        font-size: 1.125rem;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 0.5rem;
    }
    
    .empty-reviews small {
        color: #94a3b8;
    }
    
    .related-books {
        margin-top: 3rem;
    }
    
    .related-books h3 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .related-books h3 i {
        color: #2563eb;
    }
    
    /* Book Cards for Related Books */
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
    
    .book-card .book-image {
        position: relative;
        padding-top: 140%;
        overflow: hidden;
        background: #f3f4f6;
    }
    
    .book-card .book-image img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }
    
    .book-card:hover .book-image img {
        transform: scale(1.05);
    }
    
    .book-card .book-content {
        padding: 1rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    
    .book-card .book-title {
        font-size: 0.95rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
        color: #1e293b;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        line-height: 1.4;
        min-height: 2.8rem;
    }
    
    .book-card .book-price {
        margin-top: auto;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .book-card .price-current {
        font-size: 1.125rem;
        font-weight: 700;
        color: #2563eb;
    }
    
    .book-card .price-old {
        font-size: 0.875rem;
        color: #94a3b8;
        text-decoration: line-through;
    }
    
    .review-section {
        background: white;
        border-radius: 1rem;
        padding: 2rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        margin-top: 2rem;
    }
    
    .review-item {
        border-bottom: 1px solid #e5e7eb;
        padding: 1.5rem 0;
    }
    
    .review-item:last-child {
        border-bottom: none;
    }
    
    .review-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }
    
    .review-author {
        font-weight: 600;
        color: var(--dark-color);
    }
    
    .review-date {
        color: #9ca3af;
        font-size: 0.9rem;
    }
</style>

<div class="book-detail-page">
<div class="container">
<div class="book-detail-container">
    <div class="row">
        <div class="col-md-4">
            <img src="<?= getImageUrl($book['image']) ?>" alt="<?= htmlspecialchars($book['title']) ?>" class="book-detail-image">
        </div>
        
        <div class="col-md-8">
            <?php if ($book['discount_price']): ?>
                <?php $discount = round((($book['price'] - $book['discount_price']) / $book['price']) * 100); ?>
                <span class="book-badge">Giảm <?= $discount ?>%</span>
            <?php endif; ?>
            
            <h1 class="book-title"><?= htmlspecialchars($book['title']) ?></h1>
            
            <p class="book-author">
                <i class="fas fa-user me-2"></i>Tác giả: <strong><?= htmlspecialchars($book['author']) ?></strong>
            </p>
            
            <?php if ($ratingData['total_reviews'] > 0): ?>
                <div class="rating-stars">
                    <?php 
                    $avgRating = round($ratingData['avg_rating']);
                    for ($i = 1; $i <= 5; $i++): 
                    ?>
                        <i class="fas fa-star<?= $i > $avgRating ? '-o' : '' ?>"></i>
                    <?php endfor; ?>
                    <span class="text-muted ms-2">(<?= $ratingData['total_reviews'] ?> đánh giá)</span>
                </div>
            <?php endif; ?>
            
            <div class="book-price-section">
                <span class="price-current"><?= formatPrice($book['discount_price'] ?? $book['price']) ?></span>
                <?php if ($book['discount_price']): ?>
                    <span class="price-old"><?= formatPrice($book['price']) ?></span>
                <?php endif; ?>
            </div>
            
            <table class="book-info-table w-100">
                <tr>
                    <td>Thể loại:</td>
                    <td><a href="<?= SITE_URL ?>/books?category=<?= $book['category_id'] ?>" class="text-primary"><?= htmlspecialchars($book['category_name']) ?></a></td>
                </tr>
                <?php if ($book['publisher']): ?>
                <tr>
                    <td>Nhà xuất bản:</td>
                    <td><?= htmlspecialchars($book['publisher']) ?></td>
                </tr>
                <?php endif; ?>
                <?php if ($book['publish_year']): ?>
                <tr>
                    <td>Năm xuất bản:</td>
                    <td><?= $book['publish_year'] ?></td>
                </tr>
                <?php endif; ?>
                <?php if ($book['pages']): ?>
                <tr>
                    <td>Số trang:</td>
                    <td><?= $book['pages'] ?> trang</td>
                </tr>
                <?php endif; ?>
                <tr>
                    <td>Tình trạng:</td>
                    <td>
                        <?php if ($book['stock'] > 0): ?>
                            <span class="text-success fw-bold"><i class="fas fa-check-circle"></i> Còn hàng (<?= $book['stock'] ?>)</span>
                        <?php else: ?>
                            <span class="text-danger fw-bold"><i class="fas fa-times-circle"></i> Hết hàng</span>
                        <?php endif; ?>
                    </td>
                </tr>
            </table>
            
            <?php if ($book['stock'] > 0): ?>
                <div class="quantity-selector">
                    <label class="fw-bold">Số lượng:</label>
                    <input type="number" id="quantityInput" class="quantity-input" value="1" min="1" max="<?= $book['stock'] ?>">
                </div>
                
                <div class="action-buttons">
                    <form action="<?= SITE_URL ?>/cart/add" method="POST">
                        <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                        <input type="hidden" name="quantity" id="addToCartQuantity" value="1">
                        <button type="submit" class="btn-add-to-cart">
                            <i class="fas fa-cart-plus"></i>
                            <span>Thêm vào giỏ</span>
                        </button>
                    </form>
                    
                    <form action="<?= SITE_URL ?>/cart/add" method="POST">
                        <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                        <input type="hidden" name="quantity" id="buyNowQuantity" value="1">
                        <input type="hidden" name="buy_now" value="1">
                        <button type="submit" class="btn-buy-now">
                            <i class="fas fa-bolt"></i>
                            <span>Mua ngay</span>
                        </button>
                    </form>
                </div>
                
                <script>
                // Sync quantity input with hidden fields
                document.getElementById('quantityInput').addEventListener('change', function() {
                    const quantity = this.value;
                    document.getElementById('addToCartQuantity').value = quantity;
                    document.getElementById('buyNowQuantity').value = quantity;
                });
                </script>
            <?php else: ?>
                <button class="btn btn-secondary" disabled style="width: 100%; padding: 1rem; border-radius: 0.5rem; font-weight: 600;">
                    <i class="fas fa-ban me-2"></i>Hết hàng
                </button>
            <?php endif; ?>
        </div>
    </div>
    
    <?php if ($book['description']): ?>
        <div class="book-description-section">
            <h3 class="section-title">
                <i class="fas fa-info-circle"></i>
                <span>Mô tả sản phẩm</span>
            </h3>
            <div class="book-description" id="bookDescription">
                <?= nl2br(htmlspecialchars($book['description'])) ?>
            </div>
            <button id="toggleDescBtn" class="btn-toggle-description" style="display: none;">
                <span id="toggleDescText">Xem thêm</span>
                <i id="toggleDescIcon" class="fas fa-chevron-down"></i>
            </button>
        </div>
    <?php endif; ?>
</div>

<!-- Reviews Section -->
<div class="reviews-section">
    <h3 class="section-title">
        <i class="fas fa-comments"></i>
        <span>Đánh giá sản phẩm</span>
    </h3>
    
    <?php if (isLoggedIn()): ?>
        <form action="<?= SITE_URL ?>/review/add" method="POST" class="review-form">
            <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
            
            <div class="mb-3">
                <label class="form-label fw-bold">Đánh giá của bạn:</label>
                <div class="rating-input">
                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <input type="radio" name="rating" value="<?= $i ?>" id="star<?= $i ?>" required>
                        <label for="star<?= $i ?>"><i class="fas fa-star"></i></label>
                    <?php endfor; ?>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label fw-bold">Nhận xét:</label>
                <textarea name="comment" class="form-control" rows="4" 
                          placeholder="Chia sẻ cảm nhận của bạn về sản phẩm..."
                          style="border: 1px solid #e2e8f0; border-radius: 0.5rem;"></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary" style="background: #2563eb; border: none; padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-weight: 600;">
                <i class="fas fa-paper-plane me-2"></i>Gửi đánh giá
            </button>
        </form>
    <?php else: ?>
        <div class="alert alert-info" style="background: #eff6ff; border: 1px solid #bfdbfe; color: #1e40af; border-radius: 0.75rem;">
            <i class="fas fa-info-circle me-2"></i>
            Vui lòng <a href="<?= SITE_URL ?>/login" style="color: #2563eb; font-weight: 600;">đăng nhập</a> để đánh giá sản phẩm
        </div>
    <?php endif; ?>
    
    <?php if (!empty($reviews)): ?>
        <h4 style="font-size: 1.25rem; font-weight: 600; color: #1e293b; margin: 2rem 0 1.5rem;">
            Các đánh giá khác 
            <span style="background: #eff6ff; color: #2563eb; padding: 0.25rem 0.75rem; border-radius: 0.375rem; font-size: 0.95rem; margin-left: 0.5rem;">
                <?= count($reviews) ?>
            </span>
        </h4>
        <div class="reviews-list">
            <?php foreach ($reviews as $review): ?>
                <div class="review-item">
                    <div class="review-user-row">
                        <div class="review-avatar">
                            <?php if (!empty($review['user_avatar'])): ?>
                                <img src="<?= SITE_URL ?>/public/uploads/avatars/<?= htmlspecialchars($review['user_avatar']) ?>" alt="Avatar">
                            <?php else: ?>
                                <?= strtoupper(substr($review['user_name'], 0, 1)) ?>
                            <?php endif; ?>
                        </div>
                        <div class="review-author"><?= htmlspecialchars($review['user_name']) ?></div>
                    </div>
                    <div class="review-content">
                        <div class="review-date">
                            <i class="fas fa-clock"></i> <?= formatDate($review['created_at']) ?>
                        </div>
                        <div class="rating-stars">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star<?= $i > $review['rating'] ? '-o' : '' ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <?php if ($review['comment']): ?>
                            <p class="review-comment"><?= nl2br(htmlspecialchars($review['comment'])) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-reviews">
            <i class="fas fa-comments"></i>
            <p>Chưa có đánh giá nào</p>
            <small>Hãy là người đầu tiên đánh giá sản phẩm này!</small>
        </div>
    <?php endif; ?>
</div>
</div>
</div>

<!-- Related Books -->
<?php if (!empty($relatedBooks)): ?>
    <div class="related-books">
        <h3 class="mb-4"><i class="fas fa-book me-2"></i>Sách liên quan</h3>
        <div class="row g-4">
            <?php foreach ($relatedBooks as $relatedBook): ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="book-card">
                        <a href="<?= SITE_URL ?>/book/<?= $relatedBook['slug'] ?>">
                            <div class="book-image">
                                <img src="<?= getImageUrl($relatedBook['image']) ?>" alt="<?= htmlspecialchars($relatedBook['title']) ?>">
                            </div>
                        </a>
                        <div class="book-content">
                            <a href="<?= SITE_URL ?>/book/<?= $relatedBook['slug'] ?>" class="text-decoration-none">
                                <h3 class="book-title"><?= htmlspecialchars($relatedBook['title']) ?></h3>
                            </a>
                            <p class="book-price">
                                <span class="price-current"><?= formatPrice($relatedBook['discount_price'] ?? $relatedBook['price']) ?></span>
                            </p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<style>
    .rating-input {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 0.5rem;
    }
    
    .rating-input input {
        display: none;
    }
    
    .rating-input label {
        cursor: pointer;
        font-size: 2rem;
        color: #d1d5db;
        transition: color 0.2s;
    }
    
    .rating-input input:checked ~ label,
    .rating-input label:hover,
    .rating-input label:hover ~ label {
        color: #fbbf24;
    }
</style>

<script>
// Toggle description expand/collapse
document.addEventListener('DOMContentLoaded', function() {
    const description = document.getElementById('bookDescription');
    const toggleBtn = document.getElementById('toggleDescBtn');
    const toggleText = document.getElementById('toggleDescText');
    const toggleIcon = document.getElementById('toggleDescIcon');
    
    if (description && toggleBtn) {
        // Check if description is longer than 4 lines
        const lineHeight = parseFloat(getComputedStyle(description).lineHeight);
        const maxHeight = lineHeight * 4;
        
        if (description.scrollHeight > maxHeight) {
            // Show toggle button if content is long
            toggleBtn.style.display = 'inline-flex';
            description.classList.add('collapsed');
            
            toggleBtn.addEventListener('click', function() {
                const isCollapsed = description.classList.contains('collapsed');
                
                if (isCollapsed) {
                    description.classList.remove('collapsed');
                    description.style.maxHeight = description.scrollHeight + 'px';
                    toggleText.textContent = 'Thu gọn';
                    toggleBtn.classList.add('expanded');
                } else {
                    description.classList.add('collapsed');
                    description.style.maxHeight = maxHeight + 'px';
                    toggleText.textContent = 'Xem thêm';
                    toggleBtn.classList.remove('expanded');
                }
            });
        }
    }
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
