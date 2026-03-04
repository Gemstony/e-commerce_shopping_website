<?php

include 'layouts/top_layout.php';

// Display session messages
if(isset($_SESSION['success'])) {
    echo '<div style="background: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 8px; text-align: center;">' . $_SESSION['success'] . '</div>';
    unset($_SESSION['success']);
}

if(isset($_SESSION['error'])) {
    echo '<div style="background: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border-radius: 8px; text-align: center;">' . $_SESSION['error'] . '</div>';
    unset($_SESSION['error']);
}

$orders_sql = "SELECT o.*, u.user_name, u.email, COUNT(oi.id) as item_count
                FROM orders o 
                LEFT JOIN users u ON o.user_id = u.id 
                LEFT JOIN order_items oi ON o.id = oi.order_id 
                GROUP BY o.id 
                ORDER BY o.created_at DESC";
$orders_result = $conn->query($orders_sql);

$orders = [];
if($orders_result->num_rows > 0) {
    while($row = $orders_result->fetch_assoc()) {
        $orders[] = $row;
    }
}
?>

<style>
.orders-overview {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    text-align: center;
}

.stat-number {
    font-size: 32px;
    font-weight: bold;
    color: #063970;
    margin-bottom: 8px;
}

.stat-label {
    font-size: 14px;
    color: #666;
    text-transform: uppercase;
}

.orders-table {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    overflow: hidden;
}

.table-header {
    background: #f8f9fa;
    padding: 20px 25px;
    border-bottom: 1px solid #e9ecef;
}

.table-title {
    font-size: 18px;
    font-weight: 600;
    color: #333;
    margin: 0;
}

.table-wrapper {
    overflow-x: auto;
}

.orders-table table {
    width: 100%;
    border-collapse: collapse;
}

.orders-table th {
    background: #063970;
    color: white;
    padding: 15px;
    text-align: left;
    font-weight: 500;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.orders-table td {
    padding: 15px;
    border-bottom: 1px solid #e9ecef;
    font-size: 14px;
}

.orders-table tr:hover {
    background: #f8f9fa;
}

.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-paid {
    background: #d4edda;
    color: #155724;
}

.status-cancelled {
    background: #f8d7da;
    color: #721c24;
}

.order-id {
    font-weight: 600;
    color: #063970;
}

.customer-info {
    font-size: 13px;
}

.customer-name {
    font-weight: 500;
    color: #333;
}

.customer-email {
    color: #666;
    font-size: 12px;
}

.amount {
    font-weight: 600;
    color: #063970;
}

.action-btns {
    display: flex;
    gap: 8px;
}

.btn-small {
    padding: 6px 12px;
    border: none;
    border-radius: 4px;
    font-size: 12px;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.btn-view {
    background: #063970;
    color: white;
}

.btn-view:hover {
    background: #045a6d;
}

.btn-update {
    background: #ffc107;
    color: #212529;
}

.btn-update:hover {
    background: #e0a800;
}

.btn-delete {
    background: #dc3545;
    color: white;
}

.btn-delete:hover {
    background: #c82333;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.empty-state h3 {
    color: #666;
    margin-bottom: 15px;
}

@media (max-width: 1024px) {
    .orders-overview {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .orders-overview {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .stat-card {
        padding: 20px 15px;
    }
    
    .stat-number {
        font-size: 28px;
    }
    
    .orders-table th,
    .orders-table td {
        padding: 10px 8px;
        font-size: 12px;
    }
    
    .orders-table th {
        font-size: 11px;
    }
    
    .customer-name {
        font-size: 12px;
    }
    
    .customer-email {
        font-size: 10px;
    }
    
    .action-btns {
        flex-direction: column;
        gap: 4px;
    }
    
    .btn-small {
        padding: 8px 10px;
        font-size: 11px;
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .orders-overview {
        grid-template-columns: 1fr;
        gap: 10px;
    }
    
    .stat-card {
        padding: 15px 10px;
    }
    
    .stat-number {
        font-size: 24px;
    }
    
    .stat-label {
        font-size: 12px;
    }
    
    .orders-table th,
    .orders-table td {
        padding: 8px 5px;
        font-size: 11px;
    }
    
    .orders-table th {
        font-size: 10px;
        padding: 6px 3px;
    }
    
    .table-header {
        padding: 15px 10px;
    }
    
    .table-title {
        font-size: 16px;
    }
    
    .order-id {
        font-size: 12px;
    }
    
    .amount {
        font-size: 12px;
    }
}
</style>

<section class="content">
<?php

// Display session messages
if(isset($_SESSION['success'])) {
    echo '<div style="background: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 8px; text-align: center;">' . $_SESSION['success'] . '</div>';
    // unset($_SESSION['success']);
}

if(isset($_SESSION['error'])) {
    echo '<div style="background: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border-radius: 8px; text-align: center;">' . $_SESSION['error'] . '</div>';
    unset($_SESSION['error']);
}


?>
<!-- Orders Overview -->
<div class="orders-overview">
    <div class="stat-card">
        <div class="stat-number"><?php echo count($orders); ?></div>
        <div class="stat-label">Total Orders</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">
            <?php 
            $pending_count = 0;
            foreach($orders as $order) {
                if($order['status'] == 'pending') $pending_count++;
            }
            echo $pending_count;
            ?>
        </div>
        <div class="stat-label">Pending Orders</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">
            <?php 
            $paid_count = 0;
            foreach($orders as $order) {
                if($order['status'] == 'paid') $paid_count++;
            }
            echo $paid_count;
            ?>
        </div>
        <div class="stat-label">Completed Orders</div>
    </div>
    <div class="stat-card">
        <div class="stat-number">
            <?php 
            $total_revenue = 0;
            foreach($orders as $order) {
                if($order['status'] == 'paid') $total_revenue += $order['total_amount'];
            }
            echo number_format($total_revenue, 0);
            ?>
        </div>
        <div class="stat-label">Total Revenue (TSH)</div>
    </div>
</div>

<!-- Orders Table -->
<div class="orders-table">
    <div class="table-header">
        <h2 class="table-title">Orders Management</h2>
    </div>
    
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Items</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(!empty($orders)): ?>
                    <?php foreach($orders as $order): ?>
                    <tr>
                        <td class="order-id">#<?php echo $order['id']; ?></td>
                        <td>
                            <div class="customer-info">
                                <div class="customer-name"><?php echo htmlspecialchars($order['username']); ?></div>
                                <div class="customer-email"><?php echo htmlspecialchars($order['email']); ?></div>
                            </div>
                        </td>
                        <td><?php echo $order['item_count']; ?> items</td>
                        <td class="amount">TSH <?php echo number_format($order['total_amount'], 2); ?></td>
                        <td>
                            <span class="status-badge status-<?php echo $order['status']; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                        <td>
                            <div class="action-btns">
                                <a href="view_order.php?id=<?php echo $order['id']; ?>" class="btn-small btn-view">
                                    <span>👁️</span> View
                                </a>
                                <?php if($order['status'] == 'pending'): ?>
                                <a href="update_order_status.php?id=<?php echo $order['id']; ?>" class="btn-small btn-update">
                                    <span>✓</span> Update
                                </a>
                                <?php endif; ?>
                                <!-- <a href="delete_order.php?id=<?php echo $order['id']; ?>" class="btn-small btn-delete" onclick="return confirm('Are you sure you want to delete this order? This action cannot be undone.')">
                                    <span>🗑️</span> Delete
                                </a> -->
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="empty-state">
                            <h3>No orders found</h3>
                            <p>When customers place orders, they will appear here.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</section>

<?php
include 'layouts/bottom_layout.php';
?>
