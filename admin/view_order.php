<?php
include 'layouts/top_layout.php';

// Check if admin is logged in
if(empty($_SESSION['admin_id']) && empty($_SESSION['user_id'])){
    header("Location: ../admin/login.php");
    die;
}

if(!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "Order ID is required";
    header("Location: orders.php");
    die;
}

$order_id = intval($_GET['id']);

// Get order details with customer and items information
$order_sql = "SELECT o.*, u.user_name, u.email
               FROM orders o 
               LEFT JOIN users u ON o.user_id = u.id 
               WHERE o.id = '$order_id'";
$order_result = $conn->query($order_sql);

if($order_result->num_rows == 0) {
    $_SESSION['error'] = "Order not found";
    header("Location: orders.php");
    die;
}

$order = $order_result->fetch_assoc();

// Get order items
$items_sql = "SELECT oi.*, p.product_name, p.product_image 
               FROM order_items oi 
               LEFT JOIN products p ON oi.product_id = p.id 
               WHERE oi.order_id = '$order_id'";
$items_result = $conn->query($items_sql);

$order_items = [];
if($items_result->num_rows > 0) {
    while($row = $items_result->fetch_assoc()) {
        $order_items[] = $row;
    }
}

// Get payment information
$payment_sql = "SELECT * FROM payments WHERE order_id = '$order_id' ORDER BY created_at DESC LIMIT 1";
$payment_result = $conn->query($payment_sql);
$payment = $payment_result->num_rows > 0 ? $payment_result->fetch_assoc() : null;

?>

<style>
.order-details {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 30px;
    overflow: hidden;
}

.detail-header {
    background: #063970;
    color: white;
    padding: 25px 30px;
}

.order-title {
    font-size: 24px;
    font-weight: 600;
    margin: 0 0 10px 0;
}

.order-meta {
    display: flex;
    gap: 20px;
    font-size: 14px;
    opacity: 0.9;
}

.status-badge {
    padding: 6px 16px;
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

.detail-content {
    padding: 30px;
}

.section {
    margin-bottom: 40px;
}

.section-title {
    font-size: 18px;
    font-weight: 600;
    color: #333;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-icon {
    font-size: 20px;
}

.info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.info-item {
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 4px solid #063970;
}

.info-label {
    font-size: 12px;
    color: #666;
    text-transform: uppercase;
    font-weight: 500;
    margin-bottom: 5px;
}

.info-value {
    font-size: 16px;
    color: #333;
    font-weight: 500;
}

.items-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.items-table th {
    background: #f8f9fa;
    padding: 12px;
    text-align: left;
    font-weight: 600;
    color: #333;
    border-bottom: 2px solid #063970;
}

.items-table td {
    padding: 15px 12px;
    border-bottom: 1px solid #e9ecef;
}

.item-row {
    display: flex;
    align-items: center;
    gap: 15px;
}

.item-image {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 6px;
}

.item-details {
    flex: 1;
}

.item-name {
    font-weight: 500;
    color: #333;
    margin-bottom: 5px;
}

.item-price {
    color: #666;
    font-size: 14px;
}

.item-quantity {
    color: #063970;
    font-weight: 600;
}

.payment-info {
    background: #e8f5e8;
    padding: 20px;
    border-radius: 8px;
    border-left: 4px solid #ffc107;
}

.action-buttons {
    display: flex;
    gap: 15px;
    margin-top: 30px;
}

.btn {
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s;
}

.btn-primary {
    background: #063970;
    color: white;
}

.btn-primary:hover {
    background: #045a6d;
}

.btn-success {
    background: #28a745;
    color: white;
}

.btn-success:hover {
    background: #218838;
}

.btn-warning {
    background: #ffc107;
    color: #212529;
}

.btn-warning:hover {
    background: #e0a800;
}

@media (max-width: 1024px) {
    .info-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .detail-header {
        padding: 20px 15px;
    }
    
    .order-title {
        font-size: 20px;
    }
    
    .order-meta {
        flex-direction: column;
        gap: 8px;
        font-size: 14px;
    }
    
    .detail-content {
        padding: 20px 15px;
    }
    
    .section-title {
        font-size: 16px;
        margin-bottom: 15px;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }
    
    .info-item {
        padding: 12px 10px;
    }
    
    .info-label {
        font-size: 11px;
    }
    
    .info-value {
        font-size: 14px;
    }
    
    .items-table th,
    .items-table td {
        padding: 10px 8px;
        font-size: 12px;
    }
    
    .item-image {
        width: 40px;
        height: 40px;
    }
    
    .item-name {
        font-size: 13px;
    }
    
    .item-price {
        font-size: 12px;
    }
    
    .action-buttons {
        flex-direction: column;
        gap: 10px;
    }
    
    .btn {
        width: 100%;
        padding: 12px 20px;
        font-size: 14px;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .detail-header {
        padding: 15px 10px;
    }
    
    .order-title {
        font-size: 18px;
    }
    
    .detail-content {
        padding: 15px 10px;
    }
    
    .section {
        margin-bottom: 25px;
    }
    
    .section-title {
        font-size: 15px;
        margin-bottom: 12px;
    }
    
    .info-item {
        padding: 10px 8px;
    }
    
    .info-value {
        font-size: 13px;
    }
    
    .items-table {
        margin-top: 15px;
    }
    
    .items-table th,
    .items-table td {
        padding: 8px 5px;
        font-size: 11px;
    }
    
    .items-table th {
        font-size: 10px;
        padding: 6px 3px;
    }
    
    .item-image {
        width: 35px;
        height: 35px;
    }
    
    .item-name {
        font-size: 12px;
    }
    
    .item-price {
        font-size: 11px;
    }
    
    .item-quantity {
        font-size: 11px;
    }
    
    .payment-info {
        padding: 15px 10px;
    }
}
</style>
<section class="content">

<div class="order-details">
    <div class="detail-header">
        <h1 class="order-title">Order #<?php echo $order['id']; ?></h1>
        <div class="order-meta">
            <span><?php echo date('F j, Y - g:i A', strtotime($order['created_at'])); ?></span>
            <span class="status-badge status-<?php echo $order['status']; ?>">
                <?php echo ucfirst($order['status']); ?>
            </span>
        </div>
    </div>
    
    <div class="detail-content">
        <!-- Customer Information -->
        <div class="section">
            <h2 class="section-title">
                <span class="section-icon">👤</span>
                Customer Information
            </h2>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Name</div>
                    <div class="info-value"><?php echo htmlspecialchars($order['user_name']); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Email</div>
                    <div class="info-value"><?php echo htmlspecialchars($order['email']); ?></div>
                </div>

                <div class="info-item">
                    <div class="info-label">Order Date</div>
                    <div class="info-value"><?php echo date('M j, Y', strtotime($order['created_at'])); ?></div>
                </div>
            </div>
        </div>
        
        <!-- Shipping Information -->
        <div class="section">
            <h2 class="section-title">
                <span class="section-icon">📍</span>
                Shipping Information
            </h2>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Shipping Address</div>
                    <div class="info-value"><?php echo htmlspecialchars($order['shipping_address']); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">City</div>
                    <div class="info-value"><?php echo htmlspecialchars($order['city']); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Postal Code</div>
                    <div class="info-value"><?php echo htmlspecialchars($order['postal_code']); ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">Total Amount</div>
                    <div class="info-value">TSH <?php echo number_format($order['total_amount'], 2); ?></div>
                </div>
            </div>
        </div>
        
        <!-- Order Items -->
        <div class="section">
            <h2 class="section-title">
                <span class="section-icon">📦</span>
                Order Items
            </h2>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($order_items as $item): ?>
                    <tr>
                        <td>
                            <div class="item-row">
                                <img src="../controller/<?php echo $item['product_image']; ?>" alt="<?php echo $item['product_name']; ?>" class="item-image">
                                <div class="item-details">
                                    <div class="item-name"><?php echo htmlspecialchars($item['product_name']); ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="item-price">TSH <?php echo number_format($item['price'], 2); ?></td>
                        <td class="item-quantity"><?php echo $item['quantity']; ?></td>
                        <td class="item-price">TSH <?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <!-- Payment Information -->
        <?php if($payment): ?>
        <div class="section">
            <h2 class="section-title">
                <span class="section-icon">💳</span>
                Payment Information
            </h2>
            <div class="payment-info">
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Payment Method</div>
                        <div class="info-value">
                            <?php 
                            if($payment['method'] == 'mobile_money') {
                                echo '📱 Mobile Money';
                            } else {
                                echo '💳 Credit/Debit Card';
                            }
                            ?>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Transaction Reference</div>
                        <div class="info-value"><?php echo htmlspecialchars($payment['transaction_ref']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Payment Status</div>
                        <div class="info-value">
                            <span class="status-badge status-<?php echo $payment['status']; ?>">
                                <?php echo ucfirst($payment['status']); ?>
                            </span>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Payment Date</div>
                        <div class="info-value"><?php echo date('M j, Y - g:i A', strtotime($payment['created_at'])); ?></div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Order Notes -->
        <?php if(!empty($order['notes'])): ?>
        <div class="section">
            <h2 class="section-title">
                <span class="section-icon">📝</span>
                Order Notes
            </h2>
            <div class="info-item">
                <div class="info-value"><?php echo htmlspecialchars($order['notes']); ?></div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="orders.php" class="btn btn-primary">
                <span>←</span> Back to Orders
            </a>
            <?php if($order['status'] == 'pending'): ?>
            <a href="update_order_status.php?id=<?php echo $order['id']; ?>" class="btn btn-success">
                <span>✓</span> Mark as Paid
            </a>
            <a href="update_order_status.php?id=<?php echo $order['id']; ?>&status=cancelled" class="btn btn-warning">
                <span>✕</span> Cancel Order
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>

</section>

<?php
include 'layouts/bottom_layout.php';
?>
