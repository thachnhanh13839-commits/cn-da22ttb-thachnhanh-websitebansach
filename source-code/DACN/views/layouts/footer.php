        </div>
    </main>
    
    <!-- Footer -->
    <footer style="background: white; border-top: 1px solid #e2e8f0; padding: 3rem 0 0; margin-top: 4rem;">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <img src="<?= SITE_URL ?>/public/images/logosach.jpg" alt="ThachNhanhBook Logo" style="height: 48px; margin-right: 12px; border-radius: 0.5rem;">
                        <h5 class="mb-0" style="font-weight: 800; font-size: 1.5rem; font-style: italic; letter-spacing: -0.5px;">
                            <span style="color: #2563eb;">ThachNhanh</span><span style="color: #1e293b;">Book</span>
                        </h5>
                    </div>
                    <p style="color: #64748b; line-height: 1.6; margin-bottom: 1.5rem;">Nhà sách trực tuyến uy tín, cung cấp hàng ngàn đầu sách chất lượng với giá tốt nhất.</p>
                    <div class="social-icons" style="display: flex; gap: 0.75rem;">
                        <a href="#" style="width: 40px; height: 40px; background: #eff6ff; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; color: #2563eb; text-decoration: none; transition: all 0.2s;">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" style="width: 40px; height: 40px; background: #eff6ff; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; color: #2563eb; text-decoration: none; transition: all 0.2s;">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" style="width: 40px; height: 40px; background: #eff6ff; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; color: #2563eb; text-decoration: none; transition: all 0.2s;">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" style="width: 40px; height: 40px; background: #eff6ff; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; color: #2563eb; text-decoration: none; transition: all 0.2s;">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
                
                <div class="col-md-2 mb-4">
                    <h5 style="color: #1e293b; font-weight: 600; font-size: 1.125rem; margin-bottom: 1.25rem;">Về chúng tôi</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" style="color: #64748b; text-decoration: none; transition: color 0.2s;">Giới thiệu</a></li>
                        <li class="mb-2"><a href="#" style="color: #64748b; text-decoration: none; transition: color 0.2s;">Liên hệ</a></li>
                        <li class="mb-2"><a href="#" style="color: #64748b; text-decoration: none; transition: color 0.2s;">Tuyển dụng</a></li>
                    </ul>
                </div>
                
                <div class="col-md-3 mb-4">
                    <h5 style="color: #1e293b; font-weight: 600; font-size: 1.125rem; margin-bottom: 1.25rem;">Chính sách</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" style="color: #64748b; text-decoration: none; transition: color 0.2s;">Chính sách đổi trả</a></li>
                        <li class="mb-2"><a href="#" style="color: #64748b; text-decoration: none; transition: color 0.2s;">Chính sách bảo mật</a></li>
                        <li class="mb-2"><a href="#" style="color: #64748b; text-decoration: none; transition: color 0.2s;">Điều khoản sử dụng</a></li>
                    </ul>
                </div>
                
                <div class="col-md-3 mb-4">
                    <h5 style="color: #1e293b; font-weight: 600; font-size: 1.125rem; margin-bottom: 1.25rem;">Liên hệ</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2" style="color: #64748b; display: flex; align-items: flex-start; gap: 0.5rem;">
                            <i class="fas fa-map-marker-alt" style="color: #2563eb; margin-top: 0.25rem;"></i>
                            <span>Phường Nguyệt Hóa, Tỉnh Vĩnh Long</span>
                        </li>
                        <li class="mb-2" style="color: #64748b; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-phone" style="color: #2563eb;"></i>
                            <span>0364394023</span>
                        </li>
                        <li class="mb-2" style="color: #64748b; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fas fa-envelope" style="color: #2563eb;"></i>
                            <span>thachnhanhbook@gmail.com</span>
                        </li>
                    </ul>
                </div>
            </div>
            
            <hr style="border-color: #e2e8f0; margin: 2rem 0 0;">
            
            <div class="text-center" style="padding: 1.5rem 0; background: #f8fafc;">
                <p class="mb-0" style="color: #64748b; font-size: 0.95rem;">
                    &copy; <?= date('Y') ?> ThachNhanhBook. All rights reserved. Developed with 
                    <i class="fas fa-heart" style="color: #ef4444; margin: 0 0.25rem;"></i>
                </p>
            </div>
        </div>
    </footer>
    
    <style>
        footer .social-icons a:hover {
            background: #2563eb !important;
            color: white !important;
            transform: translateY(-2px);
        }
        
        footer a:hover {
            color: #2563eb !important;
        }
    </style>
    
    <!-- Delete Confirm Modal -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border: none; border-radius: 1rem; overflow: hidden;">
                <div class="modal-body" style="padding: 0;">
                    <div style="background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); padding: 2rem; text-align: center; color: white;">
                        <div style="width: 64px; height: 64px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                            <i class="fas fa-exclamation-triangle" style="font-size: 2rem;"></i>
                        </div>
                        <h4 style="font-weight: 700; margin-bottom: 0.5rem;">Xác nhận xóa</h4>
                        <p style="opacity: 0.95; margin: 0;">Bạn có chắc chắn muốn xóa không?</p>
                    </div>
                    <div style="padding: 2rem;">
                        <div class="d-grid gap-2">
                            <button type="button" id="confirmDeleteBtn" class="btn btn-danger" style="padding: 0.875rem; font-weight: 600; border-radius: 0.75rem; background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%); border: none;">
                                <i class="fas fa-trash-alt me-2"></i>Xác nhận xóa
                            </button>
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" style="padding: 0.875rem; font-weight: 600; border-radius: 0.75rem; border: 2px solid #e2e8f0; color: #64748b;">
                                <i class="fas fa-times me-2"></i>Hủy bỏ
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <!-- Order Success Modal -->
    <div class="modal fade" id="orderSuccessModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border: none; border-radius: 1rem; overflow: hidden;">
                <div class="modal-body" style="padding: 0;">
                    <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); padding: 2.5rem; text-align: center; color: white;">
                        <div style="width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; animation: scaleIn 0.5s ease-out;">
                            <i class="fas fa-check-circle" style="font-size: 2.5rem;"></i>
                        </div>
                        <h3 style="font-weight: 800; margin-bottom: 0.75rem; font-size: 1.75rem;">Đặt hàng thành công!</h3>
                        <p style="opacity: 0.95; margin: 0; font-size: 1.05rem;">Cảm ơn bạn đã đặt hàng. Chúng tôi sẽ xử lý đơn hàng của bạn sớm nhất.</p>
                    </div>
                    <div style="padding: 2rem;">
                        <div class="d-grid gap-2">
                            <a href="<?= SITE_URL ?>/my-orders" class="btn btn-primary" style="padding: 0.875rem; font-weight: 600; border-radius: 0.75rem; background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); border: none;">
                                <i class="fas fa-list-alt me-2"></i>Xem đơn hàng của tôi
                            </a>
                            <a href="<?= SITE_URL ?>/books" class="btn btn-outline-secondary btn-continue-shopping" style="padding: 0.875rem; font-weight: 600; border-radius: 0.75rem; border: 2px solid #e2e8f0; color: #64748b; text-decoration: none;">
                                <i class="fas fa-shopping-bag me-2"></i>Tiếp tục mua sắm
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <style>
        @keyframes scaleIn {
            from {
                transform: scale(0);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }
        
        .btn-continue-shopping:hover,
        .btn-cart-continue:hover {
            background: white !important;
            border-color: #2563eb !important;
            color: #2563eb !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2) !important;
        }
        
        .btn-continue-shopping:hover i,
        .btn-cart-continue:hover i {
            color: #2563eb !important;
        }
    </style>

    <!-- Cart Success Modal -->
    <div class="modal fade" id="cartSuccessModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border: none; border-radius: 1rem; overflow: hidden;">
                <div class="modal-body" style="padding: 0;">
                    <div style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); padding: 2rem; text-align: center; color: white;">
                        <div style="width: 64px; height: 64px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                            <i class="fas fa-check" style="font-size: 2rem;"></i>
                        </div>
                        <h4 style="font-weight: 700; margin-bottom: 0.5rem;">Thêm vào giỏ hàng thành công!</h4>
                        <p style="opacity: 0.95; margin: 0;">Sản phẩm đã được thêm vào giỏ hàng của bạn</p>
                    </div>
                    <div style="padding: 2rem;">
                        <div class="d-grid gap-2">
                            <a href="<?= SITE_URL ?>/checkout" class="btn btn-primary" style="padding: 0.875rem; font-weight: 600; border-radius: 0.75rem; background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); border: none;">
                                <i class="fas fa-shopping-bag me-2"></i>Thanh toán ngay
                            </a>
                            <button type="button" class="btn btn-outline-secondary btn-cart-continue" data-bs-dismiss="modal" style="padding: 0.875rem; font-weight: 600; border-radius: 0.75rem; border: 2px solid #e2e8f0; color: #64748b;">
                                <i class="fas fa-arrow-left me-2"></i>Tiếp tục mua sắm
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Search Suggestions Script -->
    <script>
    (function() {
        const searchInput = document.getElementById('searchInput');
        const searchSuggestions = document.getElementById('searchSuggestions');
        let searchTimeout = null;
        
        console.log('Search suggestions initialized');
        console.log('Search input:', searchInput);
        console.log('Search suggestions container:', searchSuggestions);
        
        if (!searchInput || !searchSuggestions) {
            console.error('Search elements not found!');
            return;
        }
        
        searchInput.addEventListener('input', function() {
            const query = this.value.trim();
            console.log('Search query:', query);
            
            clearTimeout(searchTimeout);
            
            if (query.length < 2) {
                searchSuggestions.classList.remove('active');
                return;
            }
            
            searchTimeout = setTimeout(() => {
                fetchSuggestions(query);
            }, 300);
        });
        
        function fetchSuggestions(query) {
            const url = '<?= SITE_URL ?>/api/search-suggestions.php?q=' + encodeURIComponent(query);
            console.log('Fetching suggestions from:', url);
            
            fetch(url)
                .then(response => {
                    console.log('Response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Suggestions received:', data);
                    displaySuggestions(data);
                })
                .catch(error => {
                    console.error('Error fetching suggestions:', error);
                });
        }
        
        function displaySuggestions(suggestions) {
            if (suggestions.length === 0) {
                searchSuggestions.innerHTML = `
                    <div class="suggestion-empty">
                        <i class="fas fa-search"></i>
                        <p>Không tìm thấy kết quả</p>
                    </div>
                `;
                searchSuggestions.classList.add('active');
                return;
            }
            
            let html = '';
            suggestions.forEach(book => {
                const imageUrl = book.image ? '<?= SITE_URL ?>/public/uploads/' + book.image : '<?= SITE_URL ?>/public/images/logosach.jpg';
                html += `
                    <a href="<?= SITE_URL ?>/book/${book.slug}" class="suggestion-item">
                        <img src="${imageUrl}" alt="${book.title}" class="suggestion-image" onerror="this.src='<?= SITE_URL ?>/public/images/logosach.jpg'">
                        <div class="suggestion-info">
                            <div class="suggestion-title">${book.title}</div>
                            <div class="suggestion-author">${book.author}</div>
                        </div>
                    </a>
                `;
            });
            
            searchSuggestions.innerHTML = html;
            searchSuggestions.classList.add('active');
        }
        
        // Close suggestions when clicking outside
        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !searchSuggestions.contains(e.target)) {
                searchSuggestions.classList.remove('active');
            }
        });
        
        // Close suggestions on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                searchSuggestions.classList.remove('active');
            }
        });
    })();
    </script>
    
    <!-- Custom JS -->
    <script>
        // Toast notification functions
        function closeToast() {
            const toast = document.getElementById('toastNotification');
            if (toast) {
                toast.style.animation = 'toastSlideOut 0.3s ease-out';
                setTimeout(() => {
                    toast.remove();
                }, 300);
            }
        }
        
        // Auto close toast after 4 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const toast = document.getElementById('toastNotification');
            if (toast) {
                setTimeout(() => {
                    closeToast();
                }, 4000);
            }
        });
        
        // Auto hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
        
        // Confirm delete actions with modal
        let deleteUrl = '';
        document.querySelectorAll('.confirm-delete').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                deleteUrl = this.href || this.getAttribute('data-url');
                const deleteModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
                deleteModal.show();
            });
        });
        
        // Confirm delete button in modal
        const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
        if (confirmDeleteBtn) {
            confirmDeleteBtn.addEventListener('click', function() {
                if (deleteUrl) {
                    window.location.href = deleteUrl;
                }
            });
        }
        
        // Hero Carousel Auto-play - FORCE START
        document.addEventListener('DOMContentLoaded', function() {
            const heroCarousel = document.getElementById('heroCarousel');
            if (heroCarousel) {
                // Khởi tạo carousel với cấu hình tự động chạy
                const carousel = new bootstrap.Carousel(heroCarousel, {
                    interval: 5000,      // 5 giây
                    ride: 'carousel',    // Tự động chạy
                    pause: 'hover',      // Dừng khi hover
                    wrap: true,          // Loop vô hạn
                    touch: true          // Hỗ trợ swipe trên mobile
                });
                
                // BẮT BUỘC bắt đầu chạy
                carousel.cycle();
                
                console.log('✅ Carousel đã khởi động tự động!');
                
                // Restart animations on slide change
                heroCarousel.addEventListener('slide.bs.carousel', function (e) {
                    const activeSlide = e.relatedTarget;
                    const animatedElements = activeSlide.querySelectorAll('.animate-slide-up');
                    
                    animatedElements.forEach(el => {
                        el.style.animation = 'none';
                        setTimeout(() => {
                            el.style.animation = '';
                        }, 10);
                    });
                });
                
                // Debug: Log khi slide thay đổi
                heroCarousel.addEventListener('slid.bs.carousel', function (e) {
                    console.log('🎠 Đã chuyển sang slide:', e.to + 1);
                });
                
                // BACKUP: Nếu Bootstrap không tự động chạy, dùng setInterval
                let autoplayInterval = setInterval(function() {
                    if (!heroCarousel.matches(':hover')) {
                        carousel.next();
                    }
                }, 5000);
                
                // Dừng interval khi hover
                heroCarousel.addEventListener('mouseenter', function() {
                    clearInterval(autoplayInterval);
                });
                
                // Khởi động lại khi rời chuột
                heroCarousel.addEventListener('mouseleave', function() {
                    autoplayInterval = setInterval(function() {
                        carousel.next();
                    }, 5000);
                });
                
                // Đảm bảo nút prev/next hoạt động
                const prevBtn = document.querySelector('.carousel-control-prev');
                const nextBtn = document.querySelector('.carousel-control-next');
                
                if (prevBtn) {
                    prevBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        carousel.prev();
                        console.log('⬅️ Prev clicked');
                    });
                }
                
                if (nextBtn) {
                    nextBtn.addEventListener('click', function(e) {
                        e.preventDefault();
                        carousel.next();
                        console.log('➡️ Next clicked');
                    });
                }
                
            } else {
                console.error('❌ Không tìm thấy carousel!');
            }
        });
        
        // Show cart success modal if added to cart
        <?php if (isset($_SESSION['cart_added']) && $_SESSION['cart_added']): ?>
            const cartModal = new bootstrap.Modal(document.getElementById('cartSuccessModal'));
            cartModal.show();
            <?php unset($_SESSION['cart_added']); ?>
        <?php endif; ?>
        
        // Show order success modal if order placed
        <?php if (isset($_SESSION['order_success']) && $_SESSION['order_success']): ?>
            const orderModal = new bootstrap.Modal(document.getElementById('orderSuccessModal'));
            orderModal.show();
            <?php 
            unset($_SESSION['order_success']); 
            unset($_SESSION['order_id']);
            ?>
        <?php endif; ?>
    </script>
</body>
</html>
