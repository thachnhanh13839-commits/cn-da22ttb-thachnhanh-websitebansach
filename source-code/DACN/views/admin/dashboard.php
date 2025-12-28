<?php 
$pageTitle = 'Dashboard - Admin';
require_once __DIR__ . '/../layouts/admin_header.php'; 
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
    
    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.05);
        }
    }
    
    .stat-card {
        background: white;
        border-radius: 1.25rem;
        padding: 2rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid rgba(0,0,0,0.04);
        position: relative;
        overflow: hidden;
        animation: fadeInUp 0.6s ease-out;
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transform: translateX(-100%);
        transition: transform 0.6s;
    }
    
    .stat-card:hover::before {
        transform: translateX(100%);
    }
    
    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
    }
    
    .stat-icon {
        width: 70px;
        height: 70px;
        border-radius: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        color: white;
        position: relative;
        transition: all 0.3s;
    }
    
    .stat-card:hover .stat-icon {
        transform: rotate(5deg) scale(1.1);
    }
    
    .stat-icon::after {
        content: '';
        position: absolute;
        inset: -5px;
        border-radius: 1.25rem;
        background: inherit;
        opacity: 0.2;
        filter: blur(10px);
        z-index: -1;
    }
    
    .stat-value {
        font-size: 2.25rem;
        font-weight: 800;
        margin: 0.75rem 0 0.25rem;
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .stat-label {
        color: #64748b;
        font-size: 0.95rem;
        font-weight: 500;
        letter-spacing: 0.3px;
    }
    
    .stat-trend {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        font-size: 0.85rem;
        font-weight: 600;
        padding: 0.25rem 0.75rem;
        border-radius: 2rem;
        margin-top: 0.5rem;
    }
    
    .trend-up {
        background: #d1fae5;
        color: #065f46;
    }
    
    .trend-down {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .chart-container {
        background: white;
        border-radius: 1.25rem;
        padding: 2.5rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        margin-top: 2rem;
        border: 1px solid rgba(0,0,0,0.04);
        animation: fadeInUp 0.8s ease-out;
    }
    
    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 2px solid #f1f5f9;
    }
    
    .chart-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .chart-title i {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: white;
        border-radius: 0.75rem;
        font-size: 1.25rem;
    }
    
    .recent-orders {
        background: white;
        border-radius: 1.25rem;
        padding: 2.5rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
        margin-top: 2rem;
        border: 1px solid rgba(0,0,0,0.04);
        animation: fadeInUp 1s ease-out;
    }
    
    .recent-orders .table {
        margin-bottom: 0;
    }
    
    .recent-orders .table thead th {
        background: #f8fafc;
        color: #475569;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
        padding: 1rem;
        border: none;
    }
    
    .recent-orders .table tbody tr {
        transition: all 0.3s;
    }
    
    .recent-orders .table tbody tr:hover {
        background: #f8fafc;
        transform: scale(1.01);
    }
    
    .recent-orders .table tbody td {
        padding: 1.25rem 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .order-status {
        padding: 0.4rem 1rem;
        border-radius: 2rem;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .order-status::before {
        content: '';
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: currentColor;
        animation: pulse 2s infinite;
    }
    
    .status-pending { 
        background: #fef3c7; 
        color: #92400e; 
    }
    .status-processing { 
        background: #dbeafe; 
        color: #1e40af; 
    }
    .status-shipping { 
        background: #e0e7ff; 
        color: #4338ca; 
    }
    .status-completed { 
        background: #d1fae5; 
        color: #065f46; 
    }
    .status-cancelled { 
        background: #fee2e2; 
        color: #991b1b; 
    }
    
    .dashboard-header {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: white;
        padding: 2.5rem;
        border-radius: 1.25rem;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(37, 99, 235, 0.3);
        animation: fadeInUp 0.4s ease-out;
    }
    
    .dashboard-header h2 {
        font-size: 2rem;
        font-weight: 800;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .dashboard-header .date-time {
        opacity: 0.9;
        font-size: 0.95rem;
        margin-top: 0.5rem;
    }
    
    .action-btn {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 0.75rem;
        font-weight: 600;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    }
    
    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
        color: white;
    }
    
    .order-code {
        font-family: 'Courier New', monospace;
        background: #f1f5f9;
        padding: 0.4rem 0.8rem;
        border-radius: 0.5rem;
        font-weight: 700;
        color: #2563eb;
    }
    
    .price-tag {
        font-size: 1.1rem;
        font-weight: 700;
        color: #dc2626;
    }
</style>

<div class="dashboard-header">
    <h2>
        <i class="fas fa-chart-line"></i>
        Dashboard
    </h2>
    <div class="date-time">
        <i class="fas fa-calendar me-2"></i><?= date('d/m/Y H:i') ?>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <i class="fas fa-book"></i>
                </div>
                <div class="ms-3 flex-grow-1">
                    <div class="stat-value"><?= $stats['total_books'] ?></div>
                    <div class="stat-label">Tổng số sách</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <i class="fas fa-users"></i>
                </div>
                <div class="ms-3 flex-grow-1">
                    <div class="stat-value"><?= $stats['total_users'] ?></div>
                    <div class="stat-label">Người dùng</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="ms-3 flex-grow-1">
                    <div class="stat-value"><?= $stats['total_orders'] ?></div>
                    <div class="stat-label">Đơn hàng</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex align-items-center">
                <div class="stat-icon" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="ms-3 flex-grow-1">
                    <div class="stat-value"><?= formatPrice($stats['revenue']['total_revenue'] ?? 0) ?></div>
                    <div class="stat-label">Doanh thu</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Revenue Chart -->
<div class="chart-container">
    <div class="chart-header">
        <div class="chart-title">
            <i class="fas fa-chart-bar"></i>
            <span>Doanh thu 7 ngày gần nhất</span>
        </div>
    </div>
    <canvas id="revenueChart" height="80"></canvas>
</div>

<!-- Recent Orders -->
<div class="recent-orders">
    <div class="chart-header">
        <div class="chart-title">
            <i class="fas fa-list"></i>
            <span>Đơn hàng mới nhất</span>
        </div>
        <a href="<?= SITE_URL ?>/admin/orders" class="action-btn">
            Xem tất cả <i class="fas fa-arrow-right ms-2"></i>
        </a>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Ngày đặt</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($latestOrders)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">Chưa có đơn hàng nào</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($latestOrders as $order): ?>
                        <tr>
                            <td><span class="order-code"><?= $order['order_code'] ?></span></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-circle" style="width: 35px; height: 35px; background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; font-size: 0.9rem;">
                                        <?= strtoupper(substr($order['full_name'], 0, 1)) ?>
                                    </div>
                                    <span><?= htmlspecialchars($order['full_name']) ?></span>
                                </div>
                            </td>
                            <td><span class="price-tag"><?= formatPrice($order['total_amount']) ?></span></td>
                            <td>
                                <?php
                                $statusClass = 'status-' . $order['status'];
                                $statusText = [
                                    'pending' => 'Chờ xác nhận',
                                    'processing' => 'Đang xử lý',
                                    'shipping' => 'Đang giao',
                                    'completed' => 'Hoàn thành',
                                    'cancelled' => 'Đã hủy'
                                ];
                                ?>
                                <span class="order-status <?= $statusClass ?>">
                                    <?= $statusText[$order['status']] ?>
                                </span>
                            </td>
                            <td>
                                <div style="color: #64748b; font-size: 0.9rem;">
                                    <i class="fas fa-clock me-1"></i><?= formatDate($order['created_at']) ?>
                                </div>
                            </td>
                            <td>
                                <a href="<?= SITE_URL ?>/admin/orders/<?= $order['id'] ?>" class="btn btn-sm" style="background: #f1f5f9; color: #2563eb; border: none; padding: 0.5rem 1rem; border-radius: 0.5rem; font-weight: 600; transition: all 0.3s;">
                                    <i class="fas fa-eye me-1"></i> Xem
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
// Revenue Chart
const ctx = document.getElementById('revenueChart').getContext('2d');
const revenueData = <?= json_encode(array_reverse($revenueChart)) ?>;

const labels = revenueData.map(item => {
    const date = new Date(item.date);
    return date.getDate() + '/' + (date.getMonth() + 1);
});

const data = revenueData.map(item => item.revenue);

new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Doanh thu (VNĐ)',
            data: data,
            borderColor: '#2563eb',
            backgroundColor: function(context) {
                const chart = context.chart;
                const {ctx, chartArea} = chart;
                if (!chartArea) return null;
                const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                gradient.addColorStop(0, 'rgba(37, 99, 235, 0.3)');
                gradient.addColorStop(1, 'rgba(37, 99, 235, 0.01)');
                return gradient;
            },
            tension: 0.4,
            fill: true,
            borderWidth: 3,
            pointRadius: 6,
            pointHoverRadius: 8,
            pointBackgroundColor: '#fff',
            pointBorderColor: '#2563eb',
            pointBorderWidth: 3,
            pointHoverBackgroundColor: '#2563eb',
            pointHoverBorderColor: '#fff',
            pointHoverBorderWidth: 3
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        interaction: {
            intersect: false,
            mode: 'index'
        },
        plugins: {
            legend: {
                display: true,
                position: 'top',
                labels: {
                    usePointStyle: true,
                    padding: 20,
                    font: {
                        size: 13,
                        weight: '600'
                    }
                }
            },
            tooltip: {
                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                padding: 12,
                borderColor: '#2563eb',
                borderWidth: 2,
                titleFont: {
                    size: 14,
                    weight: 'bold'
                },
                bodyFont: {
                    size: 13
                },
                callbacks: {
                    label: function(context) {
                        return 'Doanh thu: ' + context.parsed.y.toLocaleString('vi-VN') + 'đ';
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(0, 0, 0, 0.05)',
                    drawBorder: false
                },
                ticks: {
                    padding: 10,
                    font: {
                        size: 12,
                        weight: '500'
                    },
                    callback: function(value) {
                        if (value >= 1000000) {
                            return (value / 1000000).toFixed(1) + 'M';
                        } else if (value >= 1000) {
                            return (value / 1000).toFixed(0) + 'K';
                        }
                        return value.toLocaleString('vi-VN') + 'đ';
                    }
                }
            },
            x: {
                grid: {
                    display: false,
                    drawBorder: false
                },
                ticks: {
                    padding: 10,
                    font: {
                        size: 12,
                        weight: '500'
                    }
                }
            }
        }
    }
});
</script>

<?php require_once __DIR__ . '/../layouts/admin_footer.php'; ?>
