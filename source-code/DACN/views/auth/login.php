<?php 
$pageTitle = 'Đăng nhập - BookStore';
require_once __DIR__ . '/../layouts/header.php'; 
?>

<style>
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
    
    .auth-page {
        background: #f8fafc;
        min-height: 100vh;
        display: flex;
        align-items: center;
        padding: 2rem 0;
    }
    
    .auth-container {
        max-width: 450px;
        margin: 0 auto;
        animation: fadeInUp 0.6s ease-out;
    }
    
    .auth-card {
        background: white;
        border-radius: 1.25rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }
    
    .auth-header {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        padding: 2.5rem 2rem;
        text-align: center;
        color: white;
    }
    
    .auth-icon {
        width: 80px;
        height: 80px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
    }
    
    .auth-icon i {
        font-size: 2.5rem;
    }
    
    .auth-header h2 {
        font-weight: 800;
        margin-bottom: 0.5rem;
        font-size: 1.75rem;
    }
    
    .auth-header p {
        opacity: 0.95;
        margin: 0;
        font-size: 1.05rem;
    }
    
    .auth-body {
        padding: 2.5rem 2rem;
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
        font-size: 0.9rem;
    }
    
    .form-control {
        padding: 0.875rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 0.75rem;
        transition: all 0.3s;
        font-size: 0.95rem;
    }
    
    .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        outline: none;
    }
    
    .form-control::placeholder {
        color: #94a3b8;
    }
    
    .btn-login {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: white;
        padding: 1rem;
        border: none;
        border-radius: 0.75rem;
        font-weight: 700;
        width: 100%;
        transition: all 0.3s;
        font-size: 1.05rem;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    }
    
    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
    }
    
    .btn-login:active {
        transform: translateY(0);
    }
    
    .form-check-input:checked {
        background-color: #2563eb;
        border-color: #2563eb;
    }
    
    .form-check-label {
        color: #64748b;
        font-size: 0.9rem;
    }
    
    .divider {
        text-align: center;
        margin: 1.75rem 0;
        position: relative;
    }
    
    .divider::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 1px;
        background: #e2e8f0;
    }
    
    .divider span {
        background: white;
        padding: 0 1rem;
        position: relative;
        color: #64748b;
        font-weight: 500;
        font-size: 0.9rem;
    }
    
    .auth-footer {
        text-align: center;
        padding: 0 2rem 2rem;
    }
    
    .auth-footer p {
        color: #64748b;
        margin: 0;
        font-size: 0.95rem;
    }
    
    .auth-footer a {
        color: #2563eb;
        text-decoration: none;
        font-weight: 700;
    }
    
    .auth-footer a:hover {
        text-decoration: underline;
    }
</style>

<div class="auth-page">
<div class="container">
<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <div class="auth-icon">
                <i class="fas fa-sign-in-alt"></i>
            </div>
            <h2>Đăng nhập</h2>
            <p>Chào mừng bạn quay trở lại!</p>
        </div>
        
        <div class="auth-body">
        <form action="<?= SITE_URL ?>/login-process" method="POST">
            <div class="mb-3">
                <label for="email" class="form-label">
                    <i class="fas fa-envelope me-2"></i>Email
                </label>
                <input type="email" class="form-control" id="email" name="email" required placeholder="your@email.com">
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">
                    <i class="fas fa-lock me-2"></i>Mật khẩu
                </label>
                <input type="password" class="form-control" id="password" name="password" required placeholder="••••••••">
            </div>
            
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember">
                <label class="form-check-label" for="remember">
                    Ghi nhớ đăng nhập
                </label>
            </div>
            
            <button type="submit" class="btn btn-login">
                <i class="fas fa-sign-in-alt me-2"></i>Đăng nhập
            </button>
        </form>
        </div>
        
        <div class="divider">
            <span>hoặc</span>
        </div>
        
        <div class="auth-footer">
            <p>Chưa có tài khoản? 
                <a href="<?= SITE_URL ?>/register">Đăng ký ngay</a>
            </p>
        </div>
    </div>
</div>
</div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
