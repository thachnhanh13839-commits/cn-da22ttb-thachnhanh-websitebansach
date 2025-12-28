<?php 
$pageTitle = 'Trang chủ - BookStore';
require_once __DIR__ . '/layouts/header.php'; 
?>

<style>
    /* Hero Carousel */
    .hero-carousel {
        border-radius: 1.5rem;
        overflow: hidden;
        margin-bottom: 3rem;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
    }
    
    .hero-slide {
        height: 550px;
        background-size: cover;
        background-position: center;
        position: relative;
        display: flex;
        align-items: center;
    }
    
    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.7) 0%, rgba(29, 78, 216, 0.5) 50%, rgba(0, 0, 0, 0.7) 100%);
        z-index: 1;
    }
    
    .hero-overlay::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at center, transparent 0%, rgba(0, 0, 0, 0.4) 100%);
    }
    
    .hero-content {
        position: relative;
        z-index: 2;
        color: white;
        text-align: center;
        padding: 3rem 2rem;
        max-width: 900px;
        margin: 0 auto;
    }
    
    .hero-title {
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 1.5rem;
        text-shadow: 0 4px 20px rgba(0, 0, 0, 0.6), 0 2px 8px rgba(37, 99, 235, 0.4);
        letter-spacing: -0.5px;
        line-height: 1.2;
        animation: fadeInUp 0.8s ease-out 0.2s both;
    }
    
    .hero-subtitle {
        font-size: 1.35rem;
        margin-bottom: 2rem;
        opacity: 0.98;
        text-shadow: 0 2px 12px rgba(0, 0, 0, 0.6), 0 1px 4px rgba(0, 0, 0, 0.3);
        font-weight: 400;
        line-height: 1.6;
        animation: fadeInUp 0.8s ease-out 0.4s both;
    }
    
    .hero-buttons {
        animation: fadeInUp 0.8s ease-out 0.6s both;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(40px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .hero-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .btn-hero-primary {
        background: #2563eb;
        color: white;
        padding: 1rem 2.5rem;
        font-size: 1.05rem;
        font-weight: 700;
        border-radius: 0.75rem;
        border: none;
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
        transition: all 0.3s;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .btn-hero-primary:hover {
        background: #1d4ed8;
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(37, 99, 235, 0.5);
    }
    
    .btn-hero-outline {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(15px);
        color: white;
        padding: 1rem 2.5rem;
        font-size: 1.05rem;
        font-weight: 700;
        border-radius: 0.75rem;
        border: 2px solid rgba(255, 255, 255, 0.5);
        transition: all 0.3s;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .btn-hero-outline:hover {
        background: white;
        color: #2563eb;
        border-color: white;
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(255, 255, 255, 0.4);
    }
    
    /* Carousel Controls */
    .carousel-control-prev,
    .carousel-control-next {
        width: 56px;
        height: 56px;
        background: linear-gradient(135deg, rgba(37, 99, 235, 0.95) 0%, rgba(29, 78, 216, 0.95) 100%);
        border-radius: 50%;
        top: 50%;
        transform: translateY(-50%);
        opacity: 1;
        transition: all 0.3s;
        z-index: 10;
        cursor: pointer;
        border: 3px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(10px);
    }
    
    .carousel-control-prev {
        left: 20px;
    }
    
    .carousel-control-next {
        right: 20px;
    }
    
    .carousel-control-prev:hover,
    .carousel-control-next:hover {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        transform: translateY(-50%) scale(1.1);
        box-shadow: 0 8px 25px rgba(37, 99, 235, 0.5);
        border-color: rgba(255, 255, 255, 0.6);
    }
    
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        width: 1.5rem;
        height: 1.5rem;
    }
    
    .carousel-control-icon {
        font-size: 1.5rem;
        color: white;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
    }
    
    /* Carousel Indicators - Progress Bar Style */
    .carousel-indicators {
        bottom: 25px;
        margin-bottom: 0;
        gap: 8px;
        display: flex;
        justify-content: center;
    }
    
    .carousel-indicators button {
        width: 40px;
        height: 4px;
        border-radius: 2px;
        background: rgba(255, 255, 255, 0.4);
        border: none;
        margin: 0;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }
    
    .carousel-indicators button::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        height: 100%;
        width: 0;
        background: linear-gradient(90deg, #60a5fa 0%, #2563eb 100%);
        transition: width 0.3s;
    }
    
    .carousel-indicators button.active {
        background: rgba(255, 255, 255, 0.9);
        box-shadow: 0 2px 8px rgba(255, 255, 255, 0.3);
    }
    
    .carousel-indicators button.active::before {
        width: 100%;
    }
    
    /* Slide Animations */
    .animate-slide-up {
        animation: slideUpFade 0.8s ease-out;
    }
    
    @keyframes slideUpFade {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .carousel-item-next .hero-title,
    .carousel-item-prev .hero-title {
        animation-delay: 0.2s;
    }
    
    .carousel-item-next .hero-subtitle,
    .carousel-item-prev .hero-subtitle {
        animation-delay: 0.4s;
    }
    
    .carousel-item-next .hero-buttons,
    .carousel-item-prev .hero-buttons {
        animation-delay: 0.6s;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Hero Stats */
    .hero-stats {
        display: flex;
        justify-content: center;
        gap: 3rem;
        margin-top: 3rem;
        flex-wrap: wrap;
    }
    
    .hero-stat-item {
        text-align: center;
    }
    
    .hero-stat-number {
        font-size: 2.5rem;
        font-weight: 800;
        display: block;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
    }
    
    .hero-stat-label {
        font-size: 1rem;
        opacity: 0.95;
        text-shadow: 0 1px 5px rgba(0, 0, 0, 0.2);
    }
    
    .hero-stats {
        animation: fadeInUp 1.4s ease-out;
    }
    
    /* Section Titles */
    .section-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 2rem;
        position: relative;
        padding-bottom: 0.75rem;
        color: #1e293b;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 60px;
        height: 4px;
        background: #2563eb;
        border-radius: 2px;
    }
    
    .section-title i {
        color: #2563eb;
        margin-right: 0.5rem;
    }
    
    .btn-view-all {
        color: #2563eb;
        text-decoration: none;
        font-weight: 500;
        font-size: 0.95rem;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }
    
    .btn-view-all:hover {
        color: #1d4ed8;
        gap: 0.5rem;
    }
    
    .btn-view-all i {
        font-size: 0.875rem;
    }
    
    /* Book Cards */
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
        display: inline-block;
        text-align: center;
        text-decoration: none;
    }
    
    .btn-add-cart:hover {
        background: #1d4ed8;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        color: white;
    }
    
    .btn-add-cart:active {
        transform: translateY(0);
    }
    
    /* Categories - Minimal Design - 2 Rows Grid */
    .categories-icon-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
        gap: 0.75rem;
        grid-auto-rows: 1fr;
    }
    
    @media (max-width: 768px) {
        .categories-icon-grid {
            grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
        }
    }
    
    .category-card-icon {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 0.5rem;
        padding: 0.75rem 1rem;
        text-decoration: none;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
    }
    
    .category-card-icon:hover {
        border-color: #2563eb;
        background: #f8fafc;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.1);
    }
    
    .category-title-icon {
        font-size: 0.9rem;
        font-weight: 500;
        color: #475569;
        margin: 0;
    }
    
    .category-card-icon:hover .category-title-icon {
        color: #2563eb;
    }
</style>

<!-- Hero Slider Section -->
<div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel" data-bs-interval="4000">
    <!-- Indicators -->
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
    </div>
    
    <!-- Slides -->
    <div class="carousel-inner">
        <!-- Slide 1 -->
        <div class="carousel-item active">
            <div class="hero-slide" style="background-image: url('<?= SITE_URL ?>/public/images/banner1.jpg');">
                <div class="hero-overlay"></div>
                <div class="container">
                    <div class="hero-content">
                        <h1 class="hero-title animate-slide-up">Chào mừng đến ThachNhanhBook</h1>
                        <p class="hero-subtitle animate-slide-up">Khám phá hàng ngàn đầu sách hay với giá tốt nhất</p>
                        <div class="hero-buttons animate-slide-up">
                            <a href="<?= SITE_URL ?>/books" class="btn btn-hero-primary">
                                <i class="fas fa-shopping-bag me-2"></i>Mua sắm ngay
                            </a>
                            <a href="<?= SITE_URL ?>/books?sort=popular" class="btn btn-hero-outline">
                                <i class="fas fa-fire me-2"></i>Sách bán chạy
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Slide 2 -->
        <div class="carousel-item">
            <div class="hero-slide" style="background-image: url('<?= SITE_URL ?>/public/images/banner2.jpg');">
                <div class="hero-overlay"></div>
                <div class="container">
                    <div class="hero-content">
                        <h1 class="hero-title animate-slide-up">Sách Mới Nhất 2025</h1>
                        <p class="hero-subtitle animate-slide-up">Cập nhật liên tục các đầu sách hot nhất thị trường</p>
                        <div class="hero-buttons animate-slide-up">
                            <a href="<?= SITE_URL ?>/books" class="btn btn-hero-primary">
                                <i class="fas fa-star me-2"></i>Khám phá ngay
                            </a>
                            <a href="<?= SITE_URL ?>/books?sort=price_asc" class="btn btn-hero-outline">
                                <i class="fas fa-tags me-2"></i>Giá tốt nhất
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Slide 3 -->
        <div class="carousel-item">
            <div class="hero-slide" style="background-image: url('<?= SITE_URL ?>/public/images/banner3.jpg');">
                <div class="hero-overlay"></div>
                <div class="container">
                    <div class="hero-content">
                        <h1 class="hero-title animate-slide-up">Ưu Đãi Đặc Biệt</h1>
                        <p class="hero-subtitle animate-slide-up">Giảm giá lên đến 50% cho các đầu sách chọn lọc</p>
                        <div class="hero-buttons animate-slide-up">
                            <a href="<?= SITE_URL ?>/books" class="btn btn-hero-primary">
                                <i class="fas fa-gift me-2"></i>Xem ưu đãi
                            </a>
                            <a href="<?= SITE_URL ?>/books" class="btn btn-hero-outline">
                                <i class="fas fa-percent me-2"></i>Săn sale ngay
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-icon"><i class="fas fa-chevron-left"></i></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-icon"><i class="fas fa-chevron-right"></i></span>
    </button>
</div>

<!-- Latest Books -->
<section class="mb-5 fade-in-up">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title mb-0"><i class="fas fa-sparkles"></i>Sách mới nhất</h2>
        <a href="<?= SITE_URL ?>/books" class="btn-view-all">
            Xem tất cả <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>
    
    <div class="row g-4">
        <?php foreach ($latestBooks as $book): ?>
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
                        
                        <button type="button" class="btn-add-cart" onclick="showQuickView(<?= $book['id'] ?>)"><i class="fas fa-eye me-2"></i>Xem nhanh</button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Best Sellers -->
<section class="mb-5 fade-in-up">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="section-title mb-0"><i class="fas fa-fire"></i>Sách bán chạy</h2>
        <a href="<?= SITE_URL ?>/books?sort=popular" class="btn-view-all">
            Xem tất cả <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>
    
    <div class="row g-4">
        <?php foreach ($bestSellers as $book): ?>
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
                        
                        <button type="button" class="btn-add-cart" onclick="showQuickView(<?= $book['id'] ?>)"><i class="fas fa-eye me-2"></i>Xem nhanh</button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Features -->
<section class="mb-5">
    <div class="row g-3">
        <div class="col-md-3 col-sm-6">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <div class="feature-content">
                    <h5>Giao hàng nhanh</h5>
                    <p>Giao hàng toàn quốc 2-3 ngày</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="feature-card">
                <div class="feature-icon feature-icon-green">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div class="feature-content">
                    <h5>Thanh toán an toàn</h5>
                    <p>Bảo mật thông tin 100%</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="feature-card">
                <div class="feature-icon feature-icon-orange">
                    <i class="fas fa-undo"></i>
                </div>
                <div class="feature-content">
                    <h5>Đổi trả dễ dàng</h5>
                    <p>Đổi trả trong vòng 7 ngày</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="feature-card">
                <div class="feature-icon feature-icon-cyan">
                    <i class="fas fa-headset"></i>
                </div>
                <div class="feature-content">
                    <h5>Hỗ trợ 24/7</h5>
                    <p>Luôn sẵn sàng hỗ trợ bạn</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    .feature-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: all 0.2s;
        height: 100%;
    }
    
    .feature-card:hover {
        border-color: #2563eb;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.1);
        transform: translateY(-2px);
    }
    
    .feature-icon {
        width: 56px;
        height: 56px;
        background: #eff6ff;
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    .feature-icon i {
        font-size: 1.5rem;
        color: #2563eb;
    }
    
    .feature-icon-green {
        background: #f0fdf4;
    }
    
    .feature-icon-green i {
        color: #10b981;
    }
    
    .feature-icon-orange {
        background: #fffbeb;
    }
    
    .feature-icon-orange i {
        color: #f59e0b;
    }
    
    .feature-icon-cyan {
        background: #ecfeff;
    }
    
    .feature-icon-cyan i {
        color: #06b6d4;
    }
    
    .feature-content {
        flex: 1;
    }
    
    .feature-content h5 {
        font-size: 1rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.25rem;
    }
    
    .feature-content p {
        font-size: 0.875rem;
        color: #64748b;
        margin: 0;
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
        font-size: 1.125rem;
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
</style>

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

// Convert all quick view links to buttons
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-add-cart').forEach(function(link) {
        if (link.tagName === 'A' && link.textContent.includes('Xem nhanh')) {
            const href = link.getAttribute('href');
            const bookSlug = href.split('/').pop();
            
            // Get book ID from data attribute or extract from somewhere
            const bookCard = link.closest('.book-card');
            const bookLink = bookCard.querySelector('a[href*="/book/"]');
            const fullHref = bookLink.getAttribute('href');
            
            // Create button
            const button = document.createElement('button');
            button.type = 'button';
            button.className = link.className;
            button.innerHTML = link.innerHTML;
            button.setAttribute('data-book-slug', bookSlug);
            button.onclick = function(e) {
                e.preventDefault();
                showQuickViewBySlug(bookSlug);
            };
            
            link.parentNode.replaceChild(button, link);
        }
    });
});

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

function showQuickViewBySlug(slug) {
    // Fetch book data by slug
    fetch('<?= SITE_URL ?>/api/book.php?slug=' + slug)
        .then(response => {
            console.log('API Response status:', response.status);
            return response.json();
        })
        .then(book => {
            console.log('Book data received:', book);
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
            console.error('Error fetching book:', error);
            alert('Không thể tải thông tin sách');
        });
}

function showQuickView(bookId) {
    // Fetch book data
    fetch('<?= SITE_URL ?>/api/book.php?id=' + bookId)
        .then(response => response.json())
        .then(book => {
            currentBookData = book;
            
            // Update modal content
            document.getElementById('qv-image').src = getImageUrl(book.image);
            document.getElementById('qv-image').alt = book.title;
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

<?php require_once __DIR__ . '/layouts/footer.php'; ?>


