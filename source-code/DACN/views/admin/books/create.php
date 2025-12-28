<?php 
$pageTitle = 'Thêm sách mới - Admin';
require_once __DIR__ . '/../../layouts/admin_header.php'; 
?>

<style>
    .create-book-header {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border-radius: 1rem;
        padding: 2rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 4px 20px rgba(37, 99, 235, 0.3);
    }
    
    .create-book-header h2 {
        margin: 0;
        font-size: 1.75rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .create-book-header p {
        margin: 0.5rem 0 0 0;
        opacity: 0.95;
        font-size: 0.95rem;
    }
    
    .form-container {
        background: white;
        border-radius: 1rem;
        padding: 2.5rem;
        box-shadow: 0 2px 20px rgba(0,0,0,0.08);
        border: 1px solid #e5e7eb;
    }
    
    .form-section {
        margin-bottom: 2rem;
        padding-bottom: 2rem;
        border-bottom: 2px solid #f3f4f6;
    }
    
    .form-section:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .form-section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .form-section-title i {
        color: #2563eb;
        font-size: 1.2rem;
    }
    
    .form-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }
    
    .form-control, .form-select {
        border: 2px solid #e5e7eb;
        border-radius: 0.5rem;
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }
    
    .image-upload-area {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border: 3px dashed #cbd5e1;
        border-radius: 1rem;
        padding: 2rem;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .image-upload-area:hover {
        border-color: #2563eb;
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
    }
    
    .image-upload-area.has-image {
        padding: 0;
        border: 3px solid #2563eb;
    }
    
    .image-preview {
        width: 100%;
        height: 400px;
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }
    
    .image-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .image-preview-placeholder {
        text-align: center;
        color: #64748b;
    }
    
    .image-preview-placeholder i {
        font-size: 4rem;
        color: #cbd5e1;
        margin-bottom: 1rem;
    }
    
    .image-preview-placeholder p {
        margin: 0;
        font-size: 1rem;
        font-weight: 500;
    }
    
    .image-preview-placeholder small {
        color: #94a3b8;
        font-size: 0.85rem;
    }
    
    .change-image-btn {
        position: absolute;
        top: 1rem;
        right: 1rem;
        background: rgba(255, 255, 255, 0.95);
        border: none;
        border-radius: 0.5rem;
        padding: 0.5rem 1rem;
        font-size: 0.85rem;
        font-weight: 600;
        color: #2563eb;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        transition: all 0.3s ease;
    }
    
    .change-image-btn:hover {
        background: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    
    .input-group-text {
        background: #f8fafc;
        border: 2px solid #e5e7eb;
        border-right: none;
        color: #64748b;
        font-weight: 600;
    }
    
    .input-group .form-control {
        border-left: none;
    }
    
    .input-group:focus-within .input-group-text {
        border-color: #2563eb;
        color: #2563eb;
    }
    
    .btn-create {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border: none;
        padding: 0.875rem 2.5rem;
        font-size: 1rem;
        font-weight: 600;
        border-radius: 0.75rem;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }
    
    .btn-create:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.4);
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
    }
    
    .btn-cancel {
        background: white;
        border: 2px solid #e5e7eb;
        padding: 0.875rem 2rem;
        font-size: 1rem;
        font-weight: 600;
        border-radius: 0.75rem;
        color: #6b7280;
        transition: all 0.3s ease;
    }
    
    .btn-cancel:hover {
        border-color: #d1d5db;
        background: #f9fafb;
        color: #374151;
    }
    
    .required-badge {
        background: #fee2e2;
        color: #dc2626;
        padding: 0.125rem 0.5rem;
        border-radius: 0.25rem;
        font-size: 0.75rem;
        font-weight: 600;
        margin-left: 0.5rem;
    }
    
    .info-text {
        font-size: 0.85rem;
        color: #6b7280;
        margin-top: 0.25rem;
    }
    
    .back-button {
        background: white;
        border: 2px solid #e5e7eb;
        padding: 0.625rem 1.25rem;
        border-radius: 0.5rem;
        color: #6b7280;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
        margin-bottom: 1.5rem;
    }
    
    .back-button:hover {
        border-color: #2563eb;
        color: #2563eb;
        background: #eff6ff;
    }
</style>

<a href="<?= SITE_URL ?>/admin/books" class="back-button">
    <i class="fas fa-arrow-left"></i>
    Quay lại danh sách
</a>

<div class="create-book-header">
    <h2>
        <i class="fas fa-book-medical"></i>
        Thêm sách mới
    </h2>
    <p>Điền thông tin chi tiết để thêm sách mới vào hệ thống</p>
</div>

<div class="form-container">
    
    <form action="<?= SITE_URL ?>/admin/books/create" method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-lg-8">
                <!-- Thông tin cơ bản -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-info-circle"></i>
                        Thông tin cơ bản
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">
                            Tên sách
                            <span class="required-badge">Bắt buộc</span>
                        </label>
                        <input type="text" name="title" class="form-control" placeholder="Nhập tên sách..." required>
                        <div class="info-text">Tên sách sẽ hiển thị trên trang chủ và trang chi tiết</div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Tác giả
                                <span class="required-badge">Bắt buộc</span>
                            </label>
                            <input type="text" name="author" class="form-control" placeholder="Nhập tên tác giả..." required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Thể loại
                                <span class="required-badge">Bắt buộc</span>
                            </label>
                            <select name="category_id" class="form-select" required>
                                <option value="">-- Chọn thể loại --</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Mô tả sách</label>
                        <textarea name="description" class="form-control" rows="5" placeholder="Nhập mô tả chi tiết về nội dung sách..."></textarea>
                        <div class="info-text">Mô tả chi tiết giúp khách hàng hiểu rõ hơn về nội dung sách</div>
                    </div>
                </div>
                
                <!-- Thông tin giá và kho -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-dollar-sign"></i>
                        Giá và tồn kho
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">
                                Giá gốc
                                <span class="required-badge">Bắt buộc</span>
                            </label>
                            <div class="input-group">
                                <input type="number" name="price" class="form-control" min="0" step="1" placeholder="0" required>
                                <span class="input-group-text">₫</span>
                            </div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Giá khuyến mãi</label>
                            <div class="input-group">
                                <input type="number" name="discount_price" class="form-control" min="0" step="1" placeholder="0">
                                <span class="input-group-text">₫</span>
                            </div>
                            <div class="info-text">Để trống nếu không có khuyến mãi</div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">
                                Số lượng tồn kho
                                <span class="required-badge">Bắt buộc</span>
                            </label>
                            <input type="number" name="stock" class="form-control" min="0" value="0" placeholder="0" required>
                        </div>
                    </div>
                </div>
                
                <!-- Thông tin xuất bản -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-building"></i>
                        Thông tin xuất bản
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Số trang</label>
                            <input type="number" name="pages" class="form-control" min="0" placeholder="0">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Nhà xuất bản</label>
                            <input type="text" name="publisher" class="form-control" placeholder="Tên nhà xuất bản...">
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Năm xuất bản</label>
                            <input type="number" name="publish_year" class="form-control" min="1900" max="<?= date('Y') ?>" placeholder="<?= date('Y') ?>">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <!-- Upload ảnh -->
                <div class="form-section">
                    <div class="form-section-title">
                        <i class="fas fa-image"></i>
                        Ảnh bìa sách
                    </div>
                    
                    <input type="file" name="image" class="d-none" accept="image/*" id="imageInput">
                    
                    <div class="image-upload-area" id="uploadArea" onclick="document.getElementById('imageInput').click()">
                        <div class="image-preview" id="imagePreview">
                            <div class="image-preview-placeholder">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <p>Nhấn để chọn ảnh</p>
                                <small>Định dạng: JPG, PNG (Tối đa 5MB)</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="info-text mt-2">
                        <i class="fas fa-info-circle me-1"></i>
                        Khuyến nghị: Ảnh có tỷ lệ 2:3 (ví dụ: 400x600px)
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-4 pt-4 border-top d-flex gap-3">
            <button type="submit" class="btn-create">
                <i class="fas fa-check-circle me-2"></i>
                Thêm sách mới
            </button>
            <a href="<?= SITE_URL ?>/admin/books" class="btn-cancel">
                <i class="fas fa-times me-2"></i>
                Hủy bỏ
            </a>
        </div>
    </form>
</div>

<script>
document.getElementById('imageInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const uploadArea = document.getElementById('uploadArea');
    const preview = document.getElementById('imagePreview');
    
    if (file) {
        // Kiểm tra kích thước file (5MB)
        if (file.size > 5 * 1024 * 1024) {
            alert('Kích thước file quá lớn! Vui lòng chọn file nhỏ hơn 5MB.');
            return;
        }
        
        // Kiểm tra định dạng file
        if (!file.type.match('image.*')) {
            alert('Vui lòng chọn file ảnh!');
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            uploadArea.classList.add('has-image');
            preview.innerHTML = `
                <img src="${e.target.result}" alt="Preview">
                <button type="button" class="change-image-btn" onclick="document.getElementById('imageInput').click(); event.stopPropagation();">
                    <i class="fas fa-sync-alt me-1"></i>
                    Đổi ảnh
                </button>
            `;
        }
        reader.readAsDataURL(file);
    }
});

// Ngăn form submit khi click vào nút đổi ảnh
document.addEventListener('click', function(e) {
    if (e.target.closest('.change-image-btn')) {
        e.preventDefault();
        e.stopPropagation();
    }
});

// Validation form trước khi submit
document.querySelector('form').addEventListener('submit', function(e) {
    const price = parseFloat(document.querySelector('input[name="price"]').value);
    const discountPrice = parseFloat(document.querySelector('input[name="discount_price"]').value);
    
    if (discountPrice && discountPrice >= price) {
        e.preventDefault();
        alert('Giá khuyến mãi phải nhỏ hơn giá gốc!');
        return false;
    }
});
</script>

<?php require_once __DIR__ . '/../../layouts/admin_footer.php'; ?>
