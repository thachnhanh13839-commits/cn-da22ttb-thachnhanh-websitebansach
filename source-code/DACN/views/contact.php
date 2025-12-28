<?php 
$pageTitle = 'Liên hệ - BookStore';
require_once __DIR__ . '/layouts/header.php';
?>

<style>
    .contact-page {
        background: #f8fafc;
        padding: 3rem 0;
        min-height: 100vh;
    }
    
    .contact-header {
        text-align: center;
        margin-bottom: 3rem;
    }
    
    .contact-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1rem;
    }
    
    .contact-header p {
        font-size: 1.125rem;
        color: #64748b;
        max-width: 600px;
        margin: 0 auto;
    }
    
    .contact-card {
        background: white;
        border-radius: 1rem;
        padding: 2rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        border: 1px solid #e2e8f0;
        height: 100%;
        transition: all 0.3s;
    }
    
    .contact-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(37, 99, 235, 0.15);
        border-color: #2563eb;
    }
    
    .contact-icon {
        width: 60px;
        height: 60px;
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        margin-bottom: 1.5rem;
    }
    
    .contact-icon.blue {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        color: #2563eb;
    }
    
    .contact-icon.green {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        color: #10b981;
    }
    
    .contact-icon.orange {
        background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%);
        color: #f59e0b;
    }
    
    .contact-icon.purple {
        background: linear-gradient(135deg, #faf5ff 0%, #f3e8ff 100%);
        color: #a855f7;
    }
    
    .contact-card h3 {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.75rem;
    }
    
    .contact-card p {
        color: #64748b;
        margin-bottom: 0.5rem;
        line-height: 1.6;
    }
    
    .contact-card a {
        color: #2563eb;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.2s;
    }
    
    .contact-card a:hover {
        color: #1d4ed8;
        text-decoration: underline;
    }
    
    .contact-form-section {
        background: white;
        border-radius: 1rem;
        padding: 2.5rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        border: 1px solid #e2e8f0;
    }
    
    .section-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .section-title i {
        color: #2563eb;
    }
    
    .form-label {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .form-label i {
        color: #2563eb;
    }
    
    .form-control {
        border: 1px solid #e2e8f0;
        border-radius: 0.5rem;
        padding: 0.75rem;
        transition: all 0.2s;
    }
    
    .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        outline: none;
    }
    
    .btn-submit {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: white;
        padding: 0.875rem 2rem;
        border: none;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.2s;
        cursor: pointer;
    }
    
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
    }
    
    .map-section {
        background: white;
        border-radius: 1rem;
        padding: 2rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        border: 1px solid #e2e8f0;
        margin-top: 2rem;
    }
    
    .map-container {
        border-radius: 0.75rem;
        overflow: hidden;
        height: 400px;
        border: 1px solid #e2e8f0;
    }
    
    .map-container iframe {
        width: 100%;
        height: 100%;
        border: none;
    }
    
    .info-box {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 0.75rem;
        padding: 1.25rem;
        margin-bottom: 1.5rem;
    }
    
    .info-box i {
        color: #2563eb;
        font-size: 1.25rem;
        margin-right: 0.75rem;
    }
    
    .info-box-text {
        color: #1e40af;
        margin: 0;
        line-height: 1.6;
    }
</style>

<div class="contact-page">
<div class="container">
    <div class="contact-header">
        <h1>📞 Liên hệ với chúng tôi</h1>
        <p>Chúng tôi luôn sẵn sàng lắng nghe và hỗ trợ bạn. Hãy liên hệ với chúng tôi qua các kênh dưới đây!</p>
    </div>
    
    <!-- Contact Info Cards -->
    <div class="row g-4 mb-5">
        <div class="col-lg-3 col-md-6">
            <div class="contact-card">
                <div class="contact-icon blue">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <h3>Điện thoại</h3>
                <p>Liên hệ trực tiếp</p>
                <a href="tel:0123456789">0123 456 789</a><br>
                <a href="tel:0987654321">0987 654 321</a>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6">
            <div class="contact-card">
                <div class="contact-icon green">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3>Email</h3>
                <p>Gửi email cho chúng tôi</p>
                <a href="mailto:contact@bookstore.com">contact@bookstore.com</a><br>
                <a href="mailto:support@bookstore.com">support@bookstore.com</a>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6">
            <div class="contact-card">
                <div class="contact-icon orange">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3>Địa chỉ</h3>
                <p>Ghé thăm cửa hàng</p>
                <p style="color: #1e293b; font-weight: 500;">
                    123 Nguyễn Văn Linh<br>
                    Quận 7, TP. HCM
                </p>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6">
            <div class="contact-card">
                <div class="contact-icon purple">
                    <i class="fas fa-clock"></i>
                </div>
                <h3>Giờ làm việc</h3>
                <p>Thời gian mở cửa</p>
                <p style="color: #1e293b; font-weight: 500;">
                    T2 - T6: 8:00 - 20:00<br>
                    T7 - CN: 9:00 - 18:00
                </p>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Contact Form -->
        <div class="col-lg-6 mb-4">
            <div class="contact-form-section">
                <h2 class="section-title">
                    <i class="fas fa-paper-plane"></i>
                    <span>Gửi tin nhắn</span>
                </h2>
                
                <div class="info-box">
                    <i class="fas fa-info-circle"></i>
                    <span class="info-box-text">
                        Điền thông tin bên dưới và chúng tôi sẽ phản hồi trong vòng 24h
                    </span>
                </div>
                
                <form action="<?= SITE_URL ?>/contact/send" method="POST" id="contactForm">
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-user"></i>
                            Họ và tên <span class="text-danger">*</span>
                        </label>
                        <input type="text" name="name" class="form-control" required 
                               placeholder="Nhập họ và tên của bạn"
                               value="<?= isLoggedIn() ? htmlspecialchars($_SESSION['user_name']) : '' ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-envelope"></i>
                            Email <span class="text-danger">*</span>
                        </label>
                        <input type="email" name="email" class="form-control" required 
                               placeholder="Nhập email của bạn"
                               value="<?= isLoggedIn() ? htmlspecialchars($_SESSION['user_email']) : '' ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-phone"></i>
                            Số điện thoại
                        </label>
                        <input type="tel" name="phone" class="form-control" 
                               placeholder="Nhập số điện thoại (tùy chọn)">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-tag"></i>
                            Chủ đề <span class="text-danger">*</span>
                        </label>
                        <select name="subject" class="form-control" required>
                            <option value="">-- Chọn chủ đề --</option>
                            <option value="order">Hỏi về đơn hàng</option>
                            <option value="product">Hỏi về sản phẩm</option>
                            <option value="payment">Hỏi về thanh toán</option>
                            <option value="shipping">Hỏi về vận chuyển</option>
                            <option value="complaint">Khiếu nại</option>
                            <option value="other">Khác</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            <i class="fas fa-comment"></i>
                            Nội dung <span class="text-danger">*</span>
                        </label>
                        <textarea name="message" class="form-control" rows="5" required 
                                  placeholder="Nhập nội dung tin nhắn của bạn..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-paper-plane me-2"></i>Gửi tin nhắn
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Map & Social -->
        <div class="col-lg-6">
            <div class="contact-form-section">
                <h2 class="section-title">
                    <i class="fas fa-map-marked-alt"></i>
                    <span>Vị trí cửa hàng</span>
                </h2>
                
                <div class="map-container">
                    <!-- Google Maps Embed - Thay đổi địa chỉ của bạn -->
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.6306489630184!2d106.69252631533397!3d10.762622392330!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f38f9ed887b%3A0x14aded5703768989!2zUXXhuq1uIDcsIEjhu5MgQ2jDrSBNaW5oLCBWaeG7h3QgTmFt!5e0!3m2!1svi!2s!4v1234567890123!5m2!1svi!2s"
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                
                <div class="mt-4">
                    <h3 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-bottom: 1rem;">
                        <i class="fas fa-share-alt me-2" style="color: #2563eb;"></i>
                        Kết nối với chúng tôi
                    </h3>
                    
                    <div class="d-flex gap-3">
                        <a href="https://facebook.com" target="_blank" 
                           style="width: 48px; height: 48px; background: #1877f2; color: white; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; text-decoration: none; transition: all 0.2s;"
                           onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 6px 20px rgba(24, 119, 242, 0.4)'"
                           onmouseout="this.style.transform=''; this.style.boxShadow=''">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        
                        <a href="https://instagram.com" target="_blank"
                           style="width: 48px; height: 48px; background: linear-gradient(45deg, #f09433 0%,#e6683c 25%,#dc2743 50%,#cc2366 75%,#bc1888 100%); color: white; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; text-decoration: none; transition: all 0.2s;"
                           onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 6px 20px rgba(225, 48, 108, 0.4)'"
                           onmouseout="this.style.transform=''; this.style.boxShadow=''">
                            <i class="fab fa-instagram"></i>
                        </a>
                        
                        <a href="https://twitter.com" target="_blank"
                           style="width: 48px; height: 48px; background: #1da1f2; color: white; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; text-decoration: none; transition: all 0.2s;"
                           onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 6px 20px rgba(29, 161, 242, 0.4)'"
                           onmouseout="this.style.transform=''; this.style.boxShadow=''">
                            <i class="fab fa-twitter"></i>
                        </a>
                        
                        <a href="https://youtube.com" target="_blank"
                           style="width: 48px; height: 48px; background: #ff0000; color: white; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; text-decoration: none; transition: all 0.2s;"
                           onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 6px 20px rgba(255, 0, 0, 0.4)'"
                           onmouseout="this.style.transform=''; this.style.boxShadow=''">
                            <i class="fab fa-youtube"></i>
                        </a>
                        
                        <a href="https://zalo.me" target="_blank"
                           style="width: 48px; height: 48px; background: #0068ff; color: white; border-radius: 0.5rem; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; text-decoration: none; transition: all 0.2s;"
                           onmouseover="this.style.transform='translateY(-4px)'; this.style.boxShadow='0 6px 20px rgba(0, 104, 255, 0.4)'"
                           onmouseout="this.style.transform=''; this.style.boxShadow=''">
                            <i class="fas fa-comment-dots"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script>
// Form đã được xử lý bởi PHP, không cần AJAX
</script>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>
