<?php
include 'layouts/top_layout.php';

// Get dashboard statistics
$stats = [];

// Total Products
$products_sql = "SELECT COUNT(*) as total FROM products";
$products_result = $conn->query($products_sql);
$stats['total_products'] = $products_result->fetch_assoc()['total'];

// Total Users
$users_sql = "SELECT COUNT(*) as total FROM users";
$users_result = $conn->query($users_sql);
$stats['total_users'] = $users_result->fetch_assoc()['total'];

// Total Orders
$orders_sql = "SELECT COUNT(*) as total FROM orders";
$orders_result = $conn->query($orders_sql);
$stats['total_orders'] = $orders_result->fetch_assoc()['total'];

// Total Revenue
$revenue_sql = "SELECT SUM(total_amount) as total FROM orders WHERE status = 'paid'";
$revenue_result = $conn->query($revenue_sql);
$stats['total_revenue'] = $revenue_result->fetch_assoc()['total'] ?? 0;

// Pending Orders
$pending_sql = "SELECT COUNT(*) as total FROM orders WHERE status = 'pending'";
$pending_result = $conn->query($pending_sql);
$stats['pending_orders'] = $pending_result->fetch_assoc()['total'];

// New Users Today
$today_sql = "SELECT COUNT(*) as total FROM users WHERE DATE(created_at) = CURDATE()";
$today_result = $conn->query($today_sql);
$stats['new_users_today'] = $today_result->fetch_assoc()['total'];

// Recent Orders
$recent_orders_sql = "SELECT o.*, u.user_name, u.email, COUNT(oi.id) as item_count
                       FROM orders o 
                       LEFT JOIN users u ON o.user_id = u.id 
                       LEFT JOIN order_items oi ON o.id = oi.order_id 
                       GROUP BY o.id 
                       ORDER BY o.created_at DESC 
                       LIMIT 5";
$recent_orders_result = $conn->query($recent_orders_sql);
$recent_orders = [];
if($recent_orders_result->num_rows > 0) {
    while($row = $recent_orders_result->fetch_assoc()) {
        $recent_orders[] = $row;
    }
}

// Top Products
$top_products_sql = "SELECT p.product_name, p.price, SUM(oi.quantity) as total_sold, SUM(oi.quantity * oi.price) as revenue
                     FROM order_items oi
                     JOIN products p ON oi.product_id = p.id
                     JOIN orders o ON oi.order_id = o.id
                     WHERE o.status = 'paid'
                     GROUP BY p.id
                     ORDER BY total_sold DESC
                     LIMIT 5";
$top_products_result = $conn->query($top_products_sql);
$top_products = [];
if($top_products_result->num_rows > 0) {
    while($row = $top_products_result->fetch_assoc()) {
        $top_products[] = $row;
    }
}
?>

<style>
.dashboard-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 0 20px;
}

.dashboard-header {
    margin-bottom: 30px;
}

.dashboard-title {
    font-size: 28px;
    font-weight: 700;
    color: #1e3a8a;
    margin-bottom: 8px;
}

.dashboard-subtitle {
    color: #64748b;
    font-size: 16px;
}

.quick-actions {
    display: flex;
    gap: 15px;
    margin-bottom: 40px;
    flex-wrap: wrap;
}

.action-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 20px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 500;
    font-size: 14px;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    border: 1px solid transparent;
}

.action-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
}

.action-btn.primary {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
}

.action-btn.primary:hover {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
}

.action-btn.secondary {
    background: white;
    color: #374151;
    border-color: #e5e7eb;
}

.action-btn.secondary:hover {
    background: #f9fafb;
    border-color: #d1d5db;
}

.btn-icon {
    font-size: 16px;
}

.btn-text {
    white-space: nowrap;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 40px;
}

.stat-card {
    background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
    padding: 25px;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid #e2e8f0;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #3b82f6, #8b5cf6, #ec4899);
}

.stat-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
}

.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    margin-bottom: 15px;
}

.stat-icon.products {
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
}

.stat-icon.users {
    background: linear-gradient(135deg, #10b981, #059669);
    color: white;
}

.stat-icon.orders {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: white;
}

.stat-icon.revenue {
    background: linear-gradient(135deg, #8b5cf6, #7c3aed);
    color: white;
}

.stat-icon.pending {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
}

.stat-icon.new-users {
    background: linear-gradient(135deg, #06b6d4, #0891b2);
    color: white;
}

.stat-number {
    font-size: 32px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 8px;
    line-height: 1;
}

.stat-label {
    font-size: 14px;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
}

.dashboard-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-bottom: 30px;
}

.dashboard-card {
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid #e2e8f0;
    overflow: hidden;
}

.card-header {
    background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
    padding: 20px 25px;
    border-bottom: 1px solid #e2e8f0;
}

.card-title {
    font-size: 18px;
    font-weight: 600;
    color: #1e293b;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.card-content {
    padding: 0;
}

.table-wrapper {
    overflow-x: auto;
}

.dashboard-table {
    width: 100%;
    border-collapse: collapse;
}

.dashboard-table th {
    background: #f8fafc;
    padding: 12px 16px;
    text-align: left;
    font-weight: 600;
    font-size: 12px;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    border-bottom: 1px solid #e2e8f0;
}

.dashboard-table td {
    padding: 16px;
    border-bottom: 1px solid #f1f5f9;
    font-size: 14px;
    color: #1e293b;
}

.dashboard-table tr:hover {
    background: #f8fafc;
}

.dashboard-table tr:last-child td {
    border-bottom: none;
}

.order-id {
    font-weight: 600;
    color: #3b82f6;
}

.customer-name {
    font-weight: 500;
    color: #1e293b;
}

.customer-email {
    color: #64748b;
    font-size: 12px;
}

.amount {
    font-weight: 600;
    color: #10b981;
}

.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
}

.status-pending {
    background: #fef3c7;
    color: #92400e;
}

.status-paid {
    background: #d1fae5;
    color: #065f46;
}

.status-cancelled {
    background: #fee2e2;
    color: #991b1b;
}

.product-name {
    font-weight: 500;
    color: #1e293b;
}

.product-stats {
    display: flex;
    gap: 15px;
    font-size: 12px;
    color: #64748b;
}

.stat-item {
    display: flex;
    align-items: center;
    gap: 4px;
}

.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #64748b;
}

.empty-state-icon {
    font-size: 48px;
    margin-bottom: 15px;
    opacity: 0.5;
}

@media (max-width: 1024px) {
    .dashboard-grid {
        grid-template-columns: 1fr;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .stats-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .stat-card {
        padding: 20px;
    }
    
    .stat-number {
        font-size: 28px;
    }
    
    .dashboard-title {
        font-size: 24px;
    }
    
    .dashboard-table th,
    .dashboard-table td {
        padding: 12px 8px;
        font-size: 12px;
    }
    
    .quick-actions {
        gap: 10px;
        margin-bottom: 30px;
    }
    
    .action-btn {
        padding: 10px 16px;
        font-size: 13px;
        flex: 1;
        min-width: 140px;
        justify-content: center;
    }
    
    .btn-icon {
        font-size: 14px;
    }
}

@media (max-width: 480px) {
    .dashboard-container {
        padding: 0 10px;
    }
    
    .stat-card {
        padding: 15px;
    }
    
    .stat-number {
        font-size: 24px;
    }
    
    .card-header {
        padding: 15px;
    }
    
    .card-title {
        font-size: 16px;
    }
    
    .dashboard-table th,
    .dashboard-table td {
        padding: 10px 6px;
        font-size: 11px;
    }
}
</style>

<div class="dashboard-container">
    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <h1 class="dashboard-title">Admin Dashboard</h1>
        <p class="dashboard-subtitle">Welcome back! Here's what's happening with your store today.</p>
    </div>

    <!-- Quick Actions -->
    <div class="quick-actions">
        <a href="../index.php" class="action-btn primary">
            <span class="btn-icon">🛍️</span>
            <span class="btn-text">Continue Shopping</span>
        </a>
        <a href="post_product.php" class="action-btn secondary">
            <span class="btn-icon">➕</span>
            <span class="btn-text">Add Product</span>
        </a>
        <a href="manage_products.php" class="action-btn secondary">
            <span class="btn-icon">📦</span>
            <span class="btn-text">Manage Products</span>
        </a>
        <a href="orders.php" class="action-btn secondary">
            <span class="btn-icon">📋</span>
            <span class="btn-text">View Orders</span>
        </a>
        <a href="users.php" class="action-btn secondary">
            <span class="btn-icon">👥</span>
            <span class="btn-text">Manage Users</span>
        </a>
    </div>

    <!-- Statistics Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon products">📦</div>
            <div class="stat-number"><?php echo number_format($stats['total_products']); ?></div>
            <div class="stat-label">Total Products</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon users">👥</div>
            <div class="stat-number"><?php echo number_format($stats['total_users']); ?></div>
            <div class="stat-label">Total Users</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon orders">🛒</div>
            <div class="stat-number"><?php echo number_format($stats['total_orders']); ?></div>
            <div class="stat-label">Total Orders</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon revenue">💰</div>
            <div class="stat-number"><?php echo number_format($stats['total_revenue'], 0); ?></div>
            <div class="stat-label">Total Revenue (TSH)</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon pending">⏰</div>
            <div class="stat-number"><?php echo number_format($stats['pending_orders']); ?></div>
            <div class="stat-label">Pending Orders</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon new-users">🆕</div>
            <div class="stat-number"><?php echo number_format($stats['new_users_today']); ?></div>
            <div class="stat-label">New Users Today</div>
        </div>
    </div>

    <!-- Dashboard Grid -->
    <div class="dashboard-grid">
        <!-- Recent Orders -->
        <div class="dashboard-card">
            <div class="card-header">
                <h2 class="card-title">
                    <span>📋</span>
                    Recent Orders
                </h2>
            </div>
            <div class="card-content">
                <div class="table-wrapper">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($recent_orders)): ?>
                                <?php foreach($recent_orders as $order): ?>
                                <tr>
                                    <td class="order-id">#<?php echo $order['id']; ?></td>
                                    <td>
                                        <div class="customer-name"><?php echo htmlspecialchars($order['user_name']); ?></div>
                                        <div class="customer-email"><?php echo htmlspecialchars($order['email']); ?></div>
                                    </td>
                                    <td class="amount">TSH <?php echo number_format($order['total_amount'], 2); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $order['status']; ?>">
                                            <?php echo ucfirst($order['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="empty-state">
                                        <div class="empty-state-icon">📦</div>
                                        <div>No orders yet</div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Top Products -->
        <div class="dashboard-card">
            <div class="card-header">
                <h2 class="card-title">
                    <span>🏆</span>
                    Top Selling Products
                </h2>
            </div>
            <div class="card-content">
                <div class="table-wrapper">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Sold</th>
                                <th>Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($top_products)): ?>
                                <?php foreach($top_products as $product): ?>
                                <tr>
                                    <td class="product-name"><?php echo htmlspecialchars($product['product_name']); ?></td>
                                    <td>
                                        <div class="product-stats">
                                            <span class="stat-item">
                                                <span>📊</span>
                                                <?php echo $product['total_sold']; ?> units
                                            </span>
                                        </div>
                                    </td>
                                    <td class="amount">TSH <?php echo number_format($product['revenue'], 2); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="empty-state">
                                        <div class="empty-state-icon">📈</div>
                                        <div>No sales data yet</div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include 'layouts/bottom_layout.php';
?>