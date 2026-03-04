<?php    
include 'layouts/top_layout.php';

if(empty($_SESSION['user_id'])){
    header("Location: index.php");
    die;
}

$user_id = $_SESSION['user_id'];

$orders_sql = "SELECT o.*, COUNT(oi.id) as item_count 
               FROM orders o 
               LEFT JOIN order_items oi ON o.id = oi.order_id 
               WHERE o.user_id = '$user_id' 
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
.orders-container {
    max-width: 1200px;
    margin: 60px auto;
    padding: 0 20px;
}

.page-title {
    font-size: 32px;
    margin-bottom: 30px;
    color: #333;
    text-align: center;
}

.orders-grid {
    display: grid;
    gap: 20px;
}

.order-card {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    padding: 25px;
    transition: transform 0.2s, box-shadow 0.2s;
}

.order-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.order-id {
    font-size: 18px;
    font-weight: 600;
    color: #333;
}

.order-date {
    font-size: 14px;
    color: #666;
}

.order-status {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
}

.status-pending {
    background-color: #fff3cd;
    color: #856404;
}

.status-paid {
    background-color: #d4edda;
    color: #155724;
}

.status-cancelled {
    background-color: #f8d7da;
    color: #721c24;
}

.order-details {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin-bottom: 20px;
}

.detail-item {
    display: flex;
    flex-direction: column;
}

.detail-label {
    font-size: 12px;
    color: #666;
    margin-bottom: 4px;
    text-transform: uppercase;
    font-weight: 500;
}

.detail-value {
    font-size: 14px;
    color: #333;
    font-weight: 500;
}

.order-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 15px;
    border-top: 1px solid #eee;
}

.order-total {
    font-size: 18px;
    font-weight: 600;
    color: #333;
}

.order-actions {
    display: flex;
    gap: 10px;
}

.btn {
    padding: 8px 16px;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.btn-pay {
    background-color: #28a745;
    color: #fff;
}

.btn-pay:hover {
    background-color: #218838;
}

.btn-view {
    background-color: #6c757d;
    color: #fff;
}

.btn-view:hover {
    background-color: #5a6268;
}

.empty-orders {
    text-align: center;
    padding: 60px 20px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.empty-orders h3 {
    font-size: 24px;
    color: #333;
    margin-bottom: 15px;
}

.empty-orders p {
    color: #666;
    margin-bottom: 25px;
}

.btn-shop {
    background-color: #ff6600;
    color: #fff;
    padding: 12px 24px;
}

.btn-shop:hover {
    background-color: #e65c00;
}

@media (max-width: 768px) {
    .order-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    .order-details {
        grid-template-columns: 1fr;
    }
    
    .order-footer {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    
    .order-actions {
        width: 100%;
        justify-content: flex-end;
    }
}
</style>

<div class="orders-container">
    <h1 class="page-title">My Orders</h1>
    
    <?php if(empty($orders)): ?>
    <div class="empty-orders">
        <h3>No Orders Yet</h3>
        <p>You haven't placed any orders yet. Start shopping to see your orders here.</p>
        <a href="index.php" class="btn btn-shop">Start Shopping</a>
    </div>
    <?php else: ?>
    <div class="orders-grid">
        <?php foreach($orders as $order): ?>
        <div class="order-card">
            <div class="order-header">
                <div>
                    <div class="order-id">Order #<?php echo $order['id']; ?></div>
                    <div class="order-date"><?php echo date('M j, Y', strtotime($order['created_at'])); ?></div>
                </div>
                <div class="order-status status-<?php echo $order['status']; ?>">
                    <?php echo ucfirst($order['status']); ?>
                </div>
            </div>
            
            <div class="order-details">
                <div class="detail-item">
                    <span class="detail-label">Items</span>
                    <span class="detail-value"><?php echo $order['item_count']; ?> products</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Total Amount</span>
                    <span class="detail-value">TSH <?php echo number_format($order['total_amount'], 2); ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Shipping Address</span>
                    <span class="detail-value"><?php echo $order['shipping_address']; ?></span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">City</span>
                    <span class="detail-value"><?php echo $order['city']; ?></span>
                </div>
            </div>
            
            <div class="order-footer">
                <div class="order-total">
                    TSH <?php echo number_format($order['total_amount'], 2); ?>
                </div>
                <div class="order-actions">
                    <!-- <a href="#" class="btn btn-view" onclick="viewOrderDetails(<?php echo $order['id']; ?>)">
                        <span>👁️</span> View Details
                    </a> -->
                    <?php if($order['status'] == 'pending'): ?>
                    <a href="payments.php?order_id=<?php echo $order['id']; ?>" class="btn btn-pay">
                        <span>💳</span> Pay Now
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<script>
function viewOrderDetails(orderId) {
    // You can implement a modal or redirect to a detailed order view page
    alert('Order details functionality can be implemented here. Order ID: ' + orderId);
}
</script>





    <?php    
include 'layouts/bottom_layout.php'
?>
