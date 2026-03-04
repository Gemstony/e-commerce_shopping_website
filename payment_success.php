<?php    
include 'layouts/top_layout.php';

if(empty($_SESSION['user_id'])){
    header("Location: index.php");
    die;
}

// Get the most recent successful payment for this user
$user_id = $_SESSION['user_id'];

$recent_payment_sql = "SELECT p.*, o.total_amount, o.created_at as order_date, o.shipping_address, o.city, o.postal_code
                      FROM payments p 
                      JOIN orders o ON p.order_id = o.id 
                      WHERE o.user_id = '$user_id' AND p.status = 'success' 
                      ORDER BY p.created_at DESC 
                      LIMIT 1";
$payment_result = $conn->query($recent_payment_sql);

if($payment_result->num_rows == 0) {
    $_SESSION['error'] = "No recent payment found";
    header("Location: index.php");
    die;
}

$payment = $payment_result->fetch_assoc();

// Get order items for this order
$order_items_sql = "SELECT oi.*, p.product_name, p.product_image 
                   FROM order_items oi 
                   JOIN products p ON oi.product_id = p.id 
                   WHERE oi.order_id = '{$payment['order_id']}'";
$items_result = $conn->query($order_items_sql);

$order_items = [];
if($items_result->num_rows > 0) {
    while($row = $items_result->fetch_assoc()) {
        $order_items[] = $row;
    }
}

?>

<style>
.success-container {
    max-width: 800px;
    margin: 60px auto;
    padding: 0 20px;
}

.success-card {
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    overflow: hidden;
    margin-bottom: 30px;
}

.success-header {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
    color: white;
    padding: 40px 30px;
    text-align: center;
    position: relative;
}

.success-icon {
    font-size: 64px;
    margin-bottom: 20px;
    animation: checkmark 0.6s ease-in-out;
}

.success-title {
    font-size: 28px;
    font-weight: 600;
    margin-bottom: 10px;
}

.success-subtitle {
    font-size: 16px;
    opacity: 0.9;
}

.order-number {
    background: rgba(255,255,255,0.2);
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 500;
    display: inline-block;
    margin-top: 15px;
}

.payment-details {
    padding: 30px;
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

.detail-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 30px;
}

.detail-item {
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 4px solid #28a745;
}

.detail-label {
    font-size: 12px;
    color: #666;
    text-transform: uppercase;
    font-weight: 500;
    margin-bottom: 5px;
}

.detail-value {
    font-size: 16px;
    color: #333;
    font-weight: 600;
}

.payment-method-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    background: #e3f2fd;
    color: #1976d2;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 500;
}

.order-items {
    margin-top: 30px;
}

.item-list {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 20px;
}

.order-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px 0;
    border-bottom: 1px solid #e9ecef;
}

.order-item:last-child {
    border-bottom: none;
}

.item-image {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
}

.item-details {
    flex: 1;
}

.item-name {
    font-weight: 600;
    color: #333;
    margin-bottom: 5px;
}

.item-price {
    color: #666;
    font-size: 14px;
}

.item-quantity {
    color: #666;
    font-size: 14px;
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
    background-color: #ff6600;
    color: white;
}

.btn-primary:hover {
    background-color: #e65c00;
}

.btn-secondary {
    background-color: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background-color: #5a6268;
}

@keyframes checkmark {
    0% {
        transform: scale(0) rotate(45deg);
    }
    50% {
        transform: scale(1.2) rotate(45deg);
    }
    100% {
        transform: scale(1) rotate(45deg);
    }
}

@media (max-width: 768px) {
    .success-header {
        padding: 30px 20px;
    }
    
    .success-title {
        font-size: 24px;
    }
    
    .detail-grid {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

<div class="success-container">
    <div class="success-card">
        <div class="success-header">
            <div class="success-icon">✓</div>
            <h1 class="success-title">Payment Successful!</h1>
            <p class="success-subtitle">Your order has been confirmed</p>
            <div class="order-number">Order #<?php echo $payment['order_id']; ?></div>
        </div>
        
        <div class="payment-details">
            <h2 class="section-title">
                <span class="section-icon">💳</span>
                Payment Information
            </h2>
            
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-label">Payment Method</div>
                    <div class="detail-value">
                        <span class="payment-method-badge">
                            <?php 
                            if($payment['method'] == 'mobile_money') {
                                echo '📱 Mobile Money';
                            } else {
                                echo '💳 Credit/Debit Card';
                            }
                            ?>
                        </span>
                    </div>
                </div>
                
                <div class="detail-item">
                    <div class="detail-label">Transaction Reference</div>
                    <div class="detail-value"><?php echo htmlspecialchars($payment['transaction_ref']); ?></div>
                </div>
                
                <div class="detail-item">
                    <div class="detail-label">Amount Paid</div>
                    <div class="detail-value">TSH <?php echo number_format($payment['total_amount'], 2); ?></div>
                </div>
                
                <div class="detail-item">
                    <div class="detail-label">Payment Date</div>
                    <div class="detail-value"><?php echo date('M j, Y - g:i A', strtotime($payment['created_at'])); ?></div>
                </div>
            </div>
            
            <h2 class="section-title">
                <span class="section-icon">📦</span>
                Order Details
            </h2>
            
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-label">Shipping Address</div>
                    <div class="detail-value"><?php echo htmlspecialchars($payment['shipping_address']); ?></div>
                </div>
                
                <div class="detail-item">
                    <div class="detail-label">City</div>
                    <div class="detail-value"><?php echo htmlspecialchars($payment['city']); ?></div>
                </div>
                
                <div class="detail-item">
                    <div class="detail-label">Postal Code</div>
                    <div class="detail-value"><?php echo htmlspecialchars($payment['postal_code']); ?></div>
                </div>
                
                <div class="detail-item">
                    <div class="detail-label">Order Date</div>
                    <div class="detail-value"><?php echo date('M j, Y', strtotime($payment['order_date'])); ?></div>
                </div>
            </div>
            
            <div class="order-items">
                <h2 class="section-title">
                    <span class="section-icon">🛍️</span>
                    Ordered Items
                </h2>
                
                <div class="item-list">
                    <?php foreach($order_items as $item): ?>
                    <div class="order-item">
                        <img src="controller/<?php echo $item['product_image']; ?>" alt="<?php echo $item['product_name']; ?>" class="item-image">
                        <div class="item-details">
                            <div class="item-name"><?php echo htmlspecialchars($item['product_name']); ?></div>
                            <div class="item-price">TSH <?php echo number_format($item['price'], 2); ?></div>
                        </div>
                        <div class="item-quantity">×<?php echo $item['quantity']; ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="action-buttons">
                <a href="my_orders.php" class="btn btn-primary">
                    <span>📋</span>
                    View My Orders
                </a>
                <a href="index.php" class="btn btn-secondary">
                    <span>🛍️</span>
                    Continue Shopping
                </a>
            </div>
        </div>
    </div>
</div>

<?php    
include 'layouts/bottom_layout.php'
?>