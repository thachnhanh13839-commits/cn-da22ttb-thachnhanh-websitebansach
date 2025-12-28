<?php 
$pageTitle = 'Tài khoản của tôi - BookStore';
require_once __DIR__ . '/../layouts/header.php';

if (!isLoggedIn()) {
    redirect('/login');
}

// Lấy thống kê
require_once __DIR__ . '/../../models/Order.php';
$orderModel = new Order();
$userOrders = $orderModel->getOrdersByUser($_SESSION['user_id'], 1, 1000);
$totalOrders = count($userOrders);
$totalSpent = array_sum(array_column($userOrders, 'total_amount'));
$completedOrders = count(array_filter($userOrders, function($o) { return $o['status'] === 'completed'; }));
?>

<style>
    .profile-page {
        background: #f8fafc;
        padding: 2rem 0;
        min-height: 100vh;
    }
    
    .profile-layout {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 1.5rem;
    }
    
    @media (max-width: 768px) {
        .profile-layout {
            grid-template-columns: 1fr;
        }
    }
    
    /* Sidebar */
    .profile-sidebar {
        background: white;
        border-radius: 1rem;
        padding: 0;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        border: 1px solid #e2e8f0;
        height: fit-content;
        position: sticky;
        top: 100px;
    }
    
    .sidebar-header {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        padding: 2rem 1.5rem;
        text-align: center;
        border-radius: 1rem 1rem 0 0;
        position: relative;
        overflow: hidden;
    }
    
    .sidebar-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><defs><pattern id="grid" width="20" height="20" patternUnits="userSpaceOnUse"><path d="M 20 0 L 0 0 0 20" fill="none" stroke="rgba(255,255,255,0.05)" stroke-width="1"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)"/></svg>');
        opacity: 0.5;
    }
    
    .sidebar-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #2563eb;
        font-size: 2rem;
        font-weight: 700;
        margin: 0 auto 1rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        position: relative;
        z-index: 1;
        cursor: pointer;
        overflow: hidden;
        transition: transform 0.3s;
    }
    
    .sidebar-avatar:hover {
        transform: scale(1.05);
    }
    
    .sidebar-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .avatar-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.6);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s;
        color: white;
        font-size: 1.5rem;
    }
    
    .sidebar-avatar:hover .avatar-overlay {
        opacity: 1;
    }
    
    #avatarInput {
        display: none;
    }
    
    .sidebar-name {
        color: white;
        font-size: 1.125rem;
        font-weight: 700;
        margin-bottom: 0.25rem;
        position: relative;
        z-index: 1;
    }
    
    .sidebar-email {
        color: rgba(255,255,255,0.9);
        font-size: 0.875rem;
        position: relative;
        z-index: 1;
    }
    
    .sidebar-menu {
        padding: 0;
        list-style: none;
        margin: 0;
    }
    
    .sidebar-menu-item {
        border-bottom: 1px solid #f1f5f9;
    }
    
    .sidebar-menu-item:last-child {
        border-bottom: none;
    }
    
    .sidebar-menu-link {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem 1.5rem;
        color: #64748b;
        text-decoration: none;
        transition: all 0.2s;
        font-weight: 500;
    }
    
    .sidebar-menu-link:hover {
        background: #f8fafc;
        color: #2563eb;
        padding-left: 2rem;
    }
    
    .sidebar-menu-link.active {
        background: #eff6ff;
        color: #2563eb;
        font-weight: 600;
        border-left: 3px solid #2563eb;
    }
    
    .sidebar-menu-icon {
        width: 20px;
        text-align: center;
        font-size: 1.125rem;
    }
    
    /* Main Content */
    .profile-main {
        background: white;
        border-radius: 1rem;
        padding: 2rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        border: 1px solid #e2e8f0;
    }
    
    .section-title {
        font-size: 1.5rem;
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
    
    /* Stats Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }
    
    .stat-card {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        padding: 1.5rem;
        transition: all 0.3s;
    }
    
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(37, 99, 235, 0.15);
        border-color: #2563eb;
    }
    
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }
    
    .stat-icon.blue {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        color: #2563eb;
    }
    
    .stat-icon.green {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        color: #10b981;
    }
    
    .stat-icon.orange {
        background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%);
        color: #f59e0b;
    }
    
    .stat-value {
        font-size: 1.75rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.25rem;
    }
    
    .stat-label {
        color: #64748b;
        font-size: 0.875rem;
        font-weight: 500;
    }
    
    /* Form Styles */
    .form-section {
        display: none;
    }
    
    .form-section.active {
        display: block;
        animation: fadeIn 0.3s;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .form-label {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.5rem;
        font-size: 0.95rem;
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
        font-size: 0.95rem;
    }
    
    .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        outline: none;
    }
    
    .form-control:disabled {
        background: #f8fafc;
        color: #64748b;
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 0.5rem;
        font-weight: 600;
        transition: all 0.2s;
        color: white;
    }
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
    }
    
    .info-box {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 0.75rem;
        padding: 1rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: start;
        gap: 0.75rem;
    }
    
    .info-box i {
        color: #2563eb;
        font-size: 1.25rem;
        margin-top: 0.125rem;
    }
    
    .info-box-content {
        flex: 1;
    }
    
    .info-box-title {
        font-weight: 600;
        color: #1e40af;
        margin-bottom: 0.25rem;
    }
    
    .info-box-text {
        color: #1e40af;
        font-size: 0.875rem;
        margin: 0;
    }
</style>

<div class="profile-page">
<div class="container">
<div class="profile-layout">
    <!-- Sidebar -->
    <aside class="profile-sidebar">
        <div class="sidebar-header">
            <form id="avatarForm" action="<?= SITE_URL ?>/update-avatar" method="POST" enctype="multipart/form-data">
                <div class="sidebar-avatar" onclick="document.getElementById('avatarInput').click()">
                    <?php if (!empty($user['avatar'])): ?>
                        <img src="<?= SITE_URL ?>/public/uploads/avatars/<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar">
                    <?php else: ?>
                        <?= strtoupper(substr($user['full_name'], 0, 1)) ?>
                    <?php endif; ?>
                    <div class="avatar-overlay">
                        <i class="fas fa-camera"></i>
                    </div>
                </div>
                <input type="file" id="avatarInput" name="avatar" accept="image/*" onchange="uploadAvatar(this)">
            </form>
            <div class="sidebar-name"><?= htmlspecialchars($user['full_name']) ?></div>
            <div class="sidebar-email"><?= htmlspecialchars($user['email']) ?></div>
        </div>
        
        <ul class="sidebar-menu">
            <li class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link active" data-section="overview">
                    <i class="fas fa-chart-line sidebar-menu-icon"></i>
                    <span>Tổng quan</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link" data-section="info">
                    <i class="fas fa-user sidebar-menu-icon"></i>
                    <span>Thông tin cá nhân</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link" data-section="address">
                    <i class="fas fa-map-marker-alt sidebar-menu-icon"></i>
                    <span>Địa chỉ giao hàng</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link" data-section="password">
                    <i class="fas fa-lock sidebar-menu-icon"></i>
                    <span>Đổi mật khẩu</span>
                </a>
            </li>
            <li class="sidebar-menu-item">
                <a href="<?= SITE_URL ?>/my-orders" class="sidebar-menu-link">
                    <i class="fas fa-shopping-bag sidebar-menu-icon"></i>
                    <span>Đơn hàng của tôi</span>
                </a>
            </li>
        </ul>
    </aside>
    
    <!-- Main Content -->
    <main class="profile-main">
        <!-- Tổng quan -->
        <div class="form-section active" id="section-overview">
            <h2 class="section-title">
                <i class="fas fa-chart-line"></i>
                <span>Thống kê tài khoản</span>
            </h2>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-value"><?= $totalOrders ?></div>
                    <div class="stat-label">Tổng đơn hàng</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="stat-value"><?= $completedOrders ?></div>
                    <div class="stat-label">Đã hoàn thành</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div class="stat-value"><?= formatPrice($totalSpent) ?></div>
                    <div class="stat-label">Tổng chi tiêu</div>
                </div>
            </div>
            
            <div class="info-box">
                <i class="fas fa-user-circle"></i>
                <div class="info-box-content">
                    <div class="info-box-title">Thông tin tài khoản</div>
                    <p class="info-box-text">
                        Tham gia từ: <strong><?= formatDate($user['created_at']) ?></strong><br>
                        Vai trò: <strong><?= $user['role'] === 'admin' ? 'Quản trị viên' : 'Thành viên' ?></strong>
                    </p>
                </div>
            </div>
            
            <a href="<?= SITE_URL ?>/my-orders" class="btn btn-primary">
                <i class="fas fa-shopping-bag me-2"></i>Xem đơn hàng của tôi
            </a>
        </div>
        
        <!-- Thông tin cá nhân -->
        <div class="form-section" id="section-info">
            <h2 class="section-title">
                <i class="fas fa-user"></i>
                <span>Thông tin cá nhân</span>
            </h2>
            
            <form action="<?= SITE_URL ?>/profile-update" method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-user"></i>
                            Họ và tên
                        </label>
                        <input type="text" name="full_name" class="form-control" required 
                               value="<?= htmlspecialchars($user['full_name']) ?>"
                               placeholder="Nhập họ và tên">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-envelope"></i>
                            Email
                        </label>
                        <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Email không thể thay đổi
                        </small>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-phone"></i>
                            Số điện thoại
                        </label>
                        <input type="tel" name="phone" class="form-control" required 
                               value="<?= htmlspecialchars($user['phone']) ?>"
                               placeholder="Nhập số điện thoại">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-calendar"></i>
                            Ngày tham gia
                        </label>
                        <input type="text" class="form-control" value="<?= formatDate($user['created_at']) ?>" disabled>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Cập nhật thông tin
                </button>
            </form>
        </div>
        
        <!-- Địa chỉ giao hàng -->
        <div class="form-section" id="section-address">
            <h2 class="section-title">
                <i class="fas fa-map-marker-alt"></i>
                <span>Địa chỉ giao hàng</span>
            </h2>
            
            <div class="info-box">
                <i class="fas fa-info-circle"></i>
                <div class="info-box-content">
                    <div class="info-box-title">Địa chỉ mặc định</div>
                    <p class="info-box-text">Địa chỉ này sẽ được sử dụng làm mặc định khi đặt hàng</p>
                </div>
            </div>
            
            <form action="<?= SITE_URL ?>/profile-update" method="POST">
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-home"></i>
                        Địa chỉ chi tiết
                    </label>
                    <input type="text" name="address" class="form-control" 
                           value="<?= htmlspecialchars($user['address'] ?? '') ?>"
                           placeholder="Số nhà, tên đường...">
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-city"></i>
                            Quận/Huyện
                        </label>
                        <input type="text" name="district" class="form-control" 
                               value="<?= htmlspecialchars($user['district'] ?? '') ?>"
                               placeholder="Nhập quận/huyện">
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <label class="form-label">
                            <i class="fas fa-map"></i>
                            Tỉnh/Thành phố
                        </label>
                        <input type="text" name="city" class="form-control" 
                               value="<?= htmlspecialchars($user['city'] ?? '') ?>"
                               placeholder="Nhập tỉnh/thành phố">
                    </div>
                </div>
                
                <input type="hidden" name="phone" value="<?= htmlspecialchars($user['phone']) ?>">
                <input type="hidden" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>">
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Lưu địa chỉ
                </button>
            </form>
        </div>
        
        <!-- Đổi mật khẩu -->
        <div class="form-section" id="section-password">
            <h2 class="section-title">
                <i class="fas fa-lock"></i>
                <span>Đổi mật khẩu</span>
            </h2>
            
            <div class="info-box">
                <i class="fas fa-shield-alt"></i>
                <div class="info-box-content">
                    <div class="info-box-title">Bảo mật tài khoản</div>
                    <p class="info-box-text">Đổi mật khẩu thường xuyên để bảo vệ tài khoản của bạn</p>
                </div>
            </div>
            
            <form action="<?= SITE_URL ?>/change-password" method="POST">
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-lock"></i>
                        Mật khẩu hiện tại
                    </label>
                    <input type="password" name="current_password" class="form-control" required
                           placeholder="Nhập mật khẩu hiện tại">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-key"></i>
                        Mật khẩu mới
                    </label>
                    <input type="password" name="new_password" class="form-control" required minlength="6"
                           placeholder="Nhập mật khẩu mới">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Tối thiểu 6 ký tự
                    </small>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-check-circle"></i>
                        Xác nhận mật khẩu mới
                    </label>
                    <input type="password" name="confirm_password" class="form-control" required
                           placeholder="Nhập lại mật khẩu mới">
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-key me-2"></i>Đổi mật khẩu
                </button>
            </form>
        </div>
    </main>
</div>
</div>
</div>

<script>
// Sidebar navigation
document.querySelectorAll('.sidebar-menu-link[data-section]').forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Update active link
        document.querySelectorAll('.sidebar-menu-link').forEach(l => l.classList.remove('active'));
        this.classList.add('active');
        
        // Show corresponding section
        const sectionId = this.dataset.section;
        document.querySelectorAll('.form-section').forEach(section => {
            section.classList.remove('active');
        });
        document.getElementById('section-' + sectionId).classList.add('active');
        
        // Scroll to top
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});

// Upload avatar
function uploadAvatar(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        
        // Validate file type
        if (!file.type.match('image.*')) {
            alert('Vui lòng chọn file ảnh!');
            return;
        }
        
        // Validate file size (max 2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('Kích thước ảnh không được vượt quá 2MB!');
            return;
        }
        
        // Submit form
        document.getElementById('avatarForm').submit();
    }
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
