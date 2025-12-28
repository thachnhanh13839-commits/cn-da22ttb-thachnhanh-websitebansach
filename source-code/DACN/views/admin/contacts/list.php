<?php
$pageTitle = 'Quản lý tin nhắn - Admin';
require_once __DIR__ . '/../../layouts/admin_header.php';
?>

<style>
    .contacts-page {
        padding: 2rem;
    }
    
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 1rem;
        padding: 2rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);
    }
    
    .page-header h2 {
        margin: 0;
        font-size: 1.75rem;
        font-weight: 700;
        color: white;
    }
    
    .page-header p {
        margin: 0.5rem 0 0 0;
        opacity: 0.9;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .stat-card {
        background: white;
        border-radius: 1rem;
        padding: 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        border: 1px solid #e2e8f0;
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 4px;
        height: 100%;
        background: var(--card-color);
    }
    
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.12);
    }
    
    .stat-card.new {
        --card-color: #f59e0b;
    }
    
    .stat-card.read {
        --card-color: #3b82f6;
    }
    
    .stat-card.replied {
        --card-color: #10b981;
    }
    
    .stat-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1rem;
    }
    
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    
    .stat-card.new .stat-icon {
        background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%);
        color: #f59e0b;
    }
    
    .stat-card.read .stat-icon {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        color: #3b82f6;
    }
    
    .stat-card.replied .stat-icon {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        color: #10b981;
    }
    
    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #1e293b;
        line-height: 1;
    }
    
    .stat-label {
        color: #64748b;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
    
    .filter-tabs {
        background: white;
        border-radius: 1rem;
        padding: 1rem;
        margin-bottom: 2rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    
    .filter-tab {
        padding: 0.75rem 1.5rem;
        border-radius: 0.5rem;
        border: 2px solid #e2e8f0;
        background: white;
        color: #64748b;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .filter-tab:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
    }
    
    .filter-tab.active {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-color: #667eea;
        color: white;
    }
    
    .filter-tab .badge {
        background: rgba(255,255,255,0.2);
        padding: 0.25rem 0.5rem;
        border-radius: 0.375rem;
        font-size: 0.75rem;
    }
    
    .contacts-table-wrapper {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    
    .table {
        margin: 0;
    }
    
    .table thead {
        background: #f8fafc;
    }
    
    .table thead th {
        border: none;
        padding: 1rem;
        font-weight: 600;
        color: #475569;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.2s;
    }
    
    .table tbody tr:hover {
        background: #f8fafc;
    }
    
    .table tbody tr.new-message {
        background: #fffbeb;
    }
    
    .table tbody tr.new-message:hover {
        background: #fef3c7;
    }
    
    .table tbody td {
        padding: 1rem;
        vertical-align: middle;
    }
    
    .contact-name {
        font-weight: 600;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .contact-email {
        color: #64748b;
        font-size: 0.875rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }
    
    .subject-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        padding: 0.375rem 0.75rem;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        font-weight: 500;
        background: #f1f5f9;
        color: #475569;
    }
    
    .status-badge {
        padding: 0.375rem 0.75rem;
        border-radius: 0.5rem;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .status-badge.new {
        background: #fef3c7;
        color: #92400e;
    }
    
    .status-badge.read {
        background: #dbeafe;
        color: #1e40af;
    }
    
    .status-badge.replied {
        background: #d1fae5;
        color: #065f46;
    }
    
    .action-buttons {
        display: flex;
        gap: 0.5rem;
    }
    
    .btn-action {
        width: 36px;
        height: 36px;
        border-radius: 0.5rem;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .btn-view {
        background: #eff6ff;
        color: #2563eb;
    }
    
    .btn-view:hover {
        background: #2563eb;
        color: white;
        transform: translateY(-2px);
    }
    
    .btn-delete {
        background: #fef2f2;
        color: #dc2626;
    }
    
    .btn-delete:hover {
        background: #dc2626;
        color: white;
        transform: translateY(-2px);
    }
    
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }
    
    .empty-state i {
        font-size: 4rem;
        color: #cbd5e1;
        margin-bottom: 1rem;
    }
    
    .empty-state h3 {
        color: #64748b;
        margin-bottom: 0.5rem;
    }
    
    .empty-state p {
        color: #94a3b8;
    }
    
    /* Modal Styles */
    .modal-content {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    }
    
    .modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 1rem 1rem 0 0;
        padding: 1.5rem;
    }
    
    .modal-header .btn-close {
        filter: brightness(0) invert(1);
    }
    
    .modal-body {
        padding: 2rem;
    }
    
    .info-row {
        margin-bottom: 1.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .info-row:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    
    .info-label {
        font-weight: 600;
        color: #475569;
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .info-value {
        color: #1e293b;
        padding: 0.75rem;
        background: #f8fafc;
        border-radius: 0.5rem;
    }
    
    .reply-section {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 0.75rem;
        padding: 1.25rem;
    }
</style>

<div class="contacts-page">
    <div class="page-header">
        <h2><i class="fas fa-envelope me-2"></i>Quản lý tin nhắn liên hệ</h2>
        <p>Xem và trả lời tin nhắn từ khách hàng</p>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card new">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="fas fa-envelope"></i>
                </div>
            </div>
            <div class="stat-value"><?= $newCount ?></div>
            <div class="stat-label">Tin nhắn mới</div>
        </div>
        
        <div class="stat-card read">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="fas fa-envelope-open"></i>
                </div>
            </div>
            <div class="stat-value"><?= $readCount ?></div>
            <div class="stat-label">Đã đọc</div>
        </div>
        
        <div class="stat-card replied">
            <div class="stat-header">
                <div class="stat-icon">
                    <i class="fas fa-reply"></i>
                </div>
            </div>
            <div class="stat-value"><?= $repliedCount ?></div>
            <div class="stat-label">Đã trả lời</div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="filter-tabs">
        <a href="<?= SITE_URL ?>/admin/contacts" 
           class="filter-tab <?= !isset($_GET['status']) ? 'active' : '' ?>">
            <i class="fas fa-list"></i>
            Tất cả
            <span class="badge"><?= $totalContacts ?></span>
        </a>
        <a href="<?= SITE_URL ?>/admin/contacts?status=new" 
           class="filter-tab <?= ($_GET['status'] ?? '') === 'new' ? 'active' : '' ?>">
            <i class="fas fa-envelope"></i>
            Mới
            <span class="badge"><?= $newCount ?></span>
        </a>
        <a href="<?= SITE_URL ?>/admin/contacts?status=read" 
           class="filter-tab <?= ($_GET['status'] ?? '') === 'read' ? 'active' : '' ?>">
            <i class="fas fa-envelope-open"></i>
            Đã đọc
            <span class="badge"><?= $readCount ?></span>
        </a>
        <a href="<?= SITE_URL ?>/admin/contacts?status=replied" 
           class="filter-tab <?= ($_GET['status'] ?? '') === 'replied' ? 'active' : '' ?>">
            <i class="fas fa-check-circle"></i>
            Đã trả lời
            <span class="badge"><?= $repliedCount ?></span>
        </a>
    </div>

    <!-- Contacts Table -->
    <div class="contacts-table-wrapper">
        <table class="table">
            <thead>
                <tr>
                    <th width="5%">ID</th>
                    <th width="20%">Người gửi</th>
                    <th width="15%">Chủ đề</th>
                    <th width="30%">Nội dung</th>
                    <th width="10%">Trạng thái</th>
                    <th width="12%">Ngày gửi</th>
                    <th width="8%">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($contacts)): ?>
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <h3>Chưa có tin nhắn</h3>
                                <p>Tin nhắn từ khách hàng sẽ hiển thị ở đây</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($contacts as $contact): ?>
                        <tr class="<?= $contact['status'] === 'new' ? 'new-message' : '' ?>">
                            <td><strong>#<?= $contact['id'] ?></strong></td>
                            <td>
                                <div class="contact-name">
                                    <?= htmlspecialchars($contact['name']) ?>
                                    <?php if ($contact['status'] === 'new'): ?>
                                        <i class="fas fa-circle" style="font-size: 0.5rem; color: #f59e0b;"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="contact-email">
                                    <i class="fas fa-envelope"></i>
                                    <?= htmlspecialchars($contact['email']) ?>
                                </div>
                            </td>
                            <td>
                                <?php
                                $subjects = [
                                    'order' => ['icon' => '📦', 'text' => 'Đơn hàng'],
                                    'product' => ['icon' => '📚', 'text' => 'Sản phẩm'],
                                    'payment' => ['icon' => '💳', 'text' => 'Thanh toán'],
                                    'shipping' => ['icon' => '🚚', 'text' => 'Vận chuyển'],
                                    'complaint' => ['icon' => '⚠️', 'text' => 'Khiếu nại'],
                                    'other' => ['icon' => '📝', 'text' => 'Khác']
                                ];
                                $subj = $subjects[$contact['subject']] ?? ['icon' => '📝', 'text' => 'Khác'];
                                ?>
                                <span class="subject-badge">
                                    <?= $subj['icon'] ?> <?= $subj['text'] ?>
                                </span>
                            </td>
                            <td>
                                <small style="color: #64748b;">
                                    <?= htmlspecialchars(substr($contact['message'], 0, 80)) ?><?= strlen($contact['message']) > 80 ? '...' : '' ?>
                                </small>
                            </td>
                            <td>
                                <?php if ($contact['status'] === 'new'): ?>
                                    <span class="status-badge new">Mới</span>
                                <?php elseif ($contact['status'] === 'read'): ?>
                                    <span class="status-badge read">Đã đọc</span>
                                <?php else: ?>
                                    <span class="status-badge replied">Đã trả lời</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <small style="color: #64748b;">
                                    <?= formatDate($contact['created_at']) ?>
                                </small>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <button class="btn-action btn-view" 
                                            onclick="viewContact(<?= htmlspecialchars(json_encode($contact)) ?>)"
                                            title="Xem chi tiết">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <a href="<?= SITE_URL ?>/admin/contacts/delete?id=<?= $contact['id'] ?>" 
                                       class="btn-action btn-delete"
                                       onclick="return confirm('Xóa tin nhắn này?')"
                                       title="Xóa">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?><?= isset($_GET['status']) ? '&status=' . $_GET['status'] : '' ?>">
                            <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>

<!-- Modal Chi tiết & Trả lời -->
<div class="modal fade" id="contactModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-envelope me-2"></i>Chi tiết tin nhắn</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="info-row">
                    <div class="info-label">
                        <i class="fas fa-user"></i> Người gửi
                    </div>
                    <div class="info-value" id="modalName"></div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">
                        <i class="fas fa-envelope"></i> Email
                    </div>
                    <div class="info-value" id="modalEmail"></div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">
                        <i class="fas fa-phone"></i> Số điện thoại
                    </div>
                    <div class="info-value" id="modalPhone"></div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">
                        <i class="fas fa-tag"></i> Chủ đề
                    </div>
                    <div class="info-value" id="modalSubject"></div>
                </div>
                
                <div class="info-row">
                    <div class="info-label">
                        <i class="fas fa-comment"></i> Nội dung
                    </div>
                    <div class="info-value" id="modalMessage" style="white-space: pre-wrap;"></div>
                </div>
                
                <div class="info-row" id="replySection" style="display: none;">
                    <div class="info-label">
                        <i class="fas fa-reply"></i> Trả lời của admin
                    </div>
                    <div class="reply-section" id="modalReply"></div>
                </div>
                
                <hr>
                
                <form action="<?= SITE_URL ?>/admin/contacts/reply" method="POST" id="replyForm">
                    <input type="hidden" name="contact_id" id="contactId">
                    <div class="mb-3">
                        <label class="form-label info-label">
                            <i class="fas fa-reply"></i> Trả lời tin nhắn
                        </label>
                        <textarea name="reply" class="form-control" rows="4" required 
                                  placeholder="Nhập nội dung trả lời..." style="border-radius: 0.5rem;"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; padding: 0.75rem 1.5rem; border-radius: 0.5rem;">
                        <i class="fas fa-paper-plane me-2"></i>Gửi trả lời
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function viewContact(contact) {
    document.getElementById('modalName').textContent = contact.name;
    document.getElementById('modalEmail').textContent = contact.email;
    document.getElementById('modalPhone').textContent = contact.phone || 'Không có';
    
    const subjects = {
        'order': '📦 Đơn hàng',
        'product': '📚 Sản phẩm',
        'payment': '💳 Thanh toán',
        'shipping': '🚚 Vận chuyển',
        'complaint': '⚠️ Khiếu nại',
        'other': '📝 Khác'
    };
    document.getElementById('modalSubject').textContent = subjects[contact.subject] || contact.subject;
    document.getElementById('modalMessage').textContent = contact.message;
    document.getElementById('contactId').value = contact.id;
    
    // Hiển thị reply nếu có
    if (contact.admin_reply) {
        document.getElementById('replySection').style.display = 'block';
        document.getElementById('modalReply').textContent = contact.admin_reply;
        document.getElementById('replyForm').style.display = 'none';
    } else {
        document.getElementById('replySection').style.display = 'none';
        document.getElementById('replyForm').style.display = 'block';
    }
    
    new bootstrap.Modal(document.getElementById('contactModal')).show();
}
</script>

<?php require_once __DIR__ . '/../../layouts/admin_footer.php'; ?>

<div class="admin-content">
    <div class="content-header">
        <h2><i class="fas fa-envelope me-2"></i>Quản lý tin nhắn liên hệ</h2>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stat-card" style="border-left: 4px solid #f59e0b;">
                <div class="stat-icon" style="background: #fff7ed; color: #f59e0b;">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-value"><?= $newCount ?></div>
                    <div class="stat-label">Tin nhắn mới</div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="stat-card" style="border-left: 4px solid #2563eb;">
                <div class="stat-icon" style="background: #eff6ff; color: #2563eb;">
                    <i class="fas fa-envelope-open"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-value"><?= $readCount ?></div>
                    <div class="stat-label">Đã đọc</div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="stat-card" style="border-left: 4px solid #10b981;">
                <div class="stat-icon" style="background: #f0fdf4; color: #10b981;">
                    <i class="fas fa-reply"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-value"><?= $repliedCount ?></div>
                    <div class="stat-label">Đã trả lời</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="filter-section mb-4">
        <div class="btn-group">
            <a href="<?= SITE_URL ?>/admin/contacts" 
               class="btn <?= !isset($_GET['status']) ? 'btn-primary' : 'btn-outline-primary' ?>">
                Tất cả (<?= $totalContacts ?>)
            </a>
            <a href="<?= SITE_URL ?>/admin/contacts?status=new" 
               class="btn <?= ($_GET['status'] ?? '') === 'new' ? 'btn-warning' : 'btn-outline-warning' ?>">
                Mới (<?= $newCount ?>)
            </a>
            <a href="<?= SITE_URL ?>/admin/contacts?status=read" 
               class="btn <?= ($_GET['status'] ?? '') === 'read' ? 'btn-info' : 'btn-outline-info' ?>">
                Đã đọc (<?= $readCount ?>)
            </a>
            <a href="<?= SITE_URL ?>/admin/contacts?status=replied" 
               class="btn <?= ($_GET['status'] ?? '') === 'replied' ? 'btn-success' : 'btn-outline-success' ?>">
                Đã trả lời (<?= $repliedCount ?>)
            </a>
        </div>
    </div>

    <!-- Contacts Table -->
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th width="5%">ID</th>
                    <th width="15%">Người gửi</th>
                    <th width="15%">Email/SĐT</th>
                    <th width="15%">Chủ đề</th>
                    <th width="25%">Nội dung</th>
                    <th width="10%">Trạng thái</th>
                    <th width="10%">Ngày gửi</th>
                    <th width="5%">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($contacts)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Chưa có tin nhắn nào</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($contacts as $contact): ?>
                        <tr class="<?= $contact['status'] === 'new' ? 'table-warning' : '' ?>">
                            <td><strong>#<?= $contact['id'] ?></strong></td>
                            <td>
                                <strong><?= htmlspecialchars($contact['name']) ?></strong>
                                <?php if ($contact['status'] === 'new'): ?>
                                    <span class="badge bg-warning ms-1">Mới</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <small>
                                    <i class="fas fa-envelope me-1"></i><?= htmlspecialchars($contact['email']) ?><br>
                                    <?php if ($contact['phone']): ?>
                                        <i class="fas fa-phone me-1"></i><?= htmlspecialchars($contact['phone']) ?>
                                    <?php endif; ?>
                                </small>
                            </td>
                            <td>
                                <?php
                                $subjects = [
                                    'order' => '📦 Đơn hàng',
                                    'product' => '📚 Sản phẩm',
                                    'payment' => '💳 Thanh toán',
                                    'shipping' => '🚚 Vận chuyển',
                                    'complaint' => '⚠️ Khiếu nại',
                                    'other' => '📝 Khác'
                                ];
                                echo $subjects[$contact['subject']] ?? $contact['subject'];
                                ?>
                            </td>
                            <td>
                                <small><?= htmlspecialchars(substr($contact['message'], 0, 100)) ?><?= strlen($contact['message']) > 100 ? '...' : '' ?></small>
                            </td>
                            <td>
                                <?php if ($contact['status'] === 'new'): ?>
                                    <span class="badge bg-warning">Mới</span>
                                <?php elseif ($contact['status'] === 'read'): ?>
                                    <span class="badge bg-info">Đã đọc</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Đã trả lời</span>
                                <?php endif; ?>
                            </td>
                            <td><small><?= formatDate($contact['created_at']) ?></small></td>
                            <td>
                                <button class="btn btn-sm btn-primary" 
                                        onclick="viewContact(<?= htmlspecialchars(json_encode($contact)) ?>)">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <a href="<?= SITE_URL ?>/admin/contacts/delete?id=<?= $contact['id'] ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Xóa tin nhắn này?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
        <nav>
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?><?= isset($_GET['status']) ? '&status=' . $_GET['status'] : '' ?>">
                            <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>
</div>

<!-- Modal Chi tiết & Trả lời -->
<div class="modal fade" id="contactModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-envelope me-2"></i>Chi tiết tin nhắn</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <strong>Người gửi:</strong> <span id="modalName"></span>
                </div>
                <div class="mb-3">
                    <strong>Email:</strong> <span id="modalEmail"></span>
                </div>
                <div class="mb-3">
                    <strong>Số điện thoại:</strong> <span id="modalPhone"></span>
                </div>
                <div class="mb-3">
                    <strong>Chủ đề:</strong> <span id="modalSubject"></span>
                </div>
                <div class="mb-3">
                    <strong>Nội dung:</strong>
                    <div class="p-3 bg-light rounded mt-2" id="modalMessage"></div>
                </div>
                <div class="mb-3" id="replySection" style="display: none;">
                    <strong>Trả lời của admin:</strong>
                    <div class="p-3 bg-success bg-opacity-10 rounded mt-2" id="modalReply"></div>
                </div>
                
                <hr>
                
                <form action="<?= SITE_URL ?>/admin/contacts/reply" method="POST" id="replyForm">
                    <input type="hidden" name="contact_id" id="contactId">
                    <div class="mb-3">
                        <label class="form-label"><strong>Trả lời tin nhắn:</strong></label>
                        <textarea name="reply" class="form-control" rows="4" required 
                                  placeholder="Nhập nội dung trả lời..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-reply me-2"></i>Gửi trả lời
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function viewContact(contact) {
    document.getElementById('modalName').textContent = contact.name;
    document.getElementById('modalEmail').textContent = contact.email;
    document.getElementById('modalPhone').textContent = contact.phone || 'Không có';
    
    const subjects = {
        'order': '📦 Đơn hàng',
        'product': '📚 Sản phẩm',
        'payment': '💳 Thanh toán',
        'shipping': '🚚 Vận chuyển',
        'complaint': '⚠️ Khiếu nại',
        'other': '📝 Khác'
    };
    document.getElementById('modalSubject').textContent = subjects[contact.subject] || contact.subject;
    document.getElementById('modalMessage').textContent = contact.message;
    document.getElementById('contactId').value = contact.id;
    
    // Hiển thị reply nếu có
    if (contact.admin_reply) {
        document.getElementById('replySection').style.display = 'block';
        document.getElementById('modalReply').textContent = contact.admin_reply;
        document.getElementById('replyForm').style.display = 'none';
    } else {
        document.getElementById('replySection').style.display = 'none';
        document.getElementById('replyForm').style.display = 'block';
    }
    
    new bootstrap.Modal(document.getElementById('contactModal')).show();
}
</script>

<?php require_once __DIR__ . '/../../layouts/admin_footer.php'; ?>
