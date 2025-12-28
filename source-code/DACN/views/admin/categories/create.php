<?php 
$pageTitle = 'Thêm thể loại - Admin';
require_once __DIR__ . '/../../layouts/admin_header.php'; 
?>

<style>
    .page-header-card {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: white;
        padding: 2rem;
        border-radius: 1.25rem;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(37, 99, 235, 0.3);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .page-header-card h2 {
        font-size: 1.75rem;
        font-weight: 800;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .btn-back {
        background: rgba(255,255,255,0.2);
        backdrop-filter: blur(10px);
        color: white;
        border: 1px solid rgba(255,255,255,0.3);
        padding: 0.625rem 1.25rem;
        border-radius: 0.75rem;
        font-weight: 600;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .btn-back:hover {
        background: white;
        color: #2563eb;
        border-color: white;
    }
    
    .form-container {
        background: white;
        border-radius: 1.25rem;
        padding: 2.5rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        max-width: 700px;
        border: 1px solid #e2e8f0;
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
    
    textarea.form-control {
        resize: vertical;
        min-height: 120px;
    }
    
    .btn-submit {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: white;
        padding: 0.875rem 2rem;
        border: none;
        border-radius: 0.75rem;
        font-weight: 700;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    }
    
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
    }
    
    .btn-cancel {
        background: white;
        color: #64748b;
        border: 2px solid #e2e8f0;
        padding: 0.875rem 2rem;
        border-radius: 0.75rem;
        font-weight: 600;
        transition: all 0.3s;
    }
    
    .btn-cancel:hover {
        border-color: #2563eb;
        color: #2563eb;
    }
    
    .required-mark {
        color: #dc2626;
        font-weight: 700;
    }
</style>

<div class="page-header-card">
    <h2>
        <i class="fas fa-plus-circle"></i>
        Thêm thể loại mới
    </h2>
    <a href="<?= SITE_URL ?>/admin/categories" class="btn-back">
        <i class="fas fa-arrow-left"></i>Quay lại
    </a>
</div>

<div class="form-container">
    <form action="<?= SITE_URL ?>/admin/categories/create" method="POST">
        <div class="mb-4">
            <label class="form-label">
                <i class="fas fa-tag"></i>
                Tên thể loại <span class="required-mark">*</span>
            </label>
            <input type="text" name="name" class="form-control" required placeholder="Ví dụ: Văn học, Kinh tế, Kỹ năng sống...">
        </div>
        
        <div class="mb-4">
            <label class="form-label">
                <i class="fas fa-align-left"></i>
                Mô tả
            </label>
            <textarea name="description" class="form-control" rows="5" placeholder="Nhập mô tả ngắn về thể loại này để giúp người dùng hiểu rõ hơn..."></textarea>
        </div>
        
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn-submit">
                <i class="fas fa-save me-2"></i>Thêm thể loại
            </button>
            <a href="<?= SITE_URL ?>/admin/categories" class="btn-cancel">
                <i class="fas fa-times me-2"></i>Hủy bỏ
            </a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/../../layouts/admin_footer.php'; ?>
