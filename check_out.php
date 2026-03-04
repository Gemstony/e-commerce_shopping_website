<?php    
include 'layouts/top_layout.php';

if(empty($_SESSION['user_id'])){
    header("Location: index.php");
    die;
}

// Display session messages
if(isset($_SESSION['success'])) {
    echo '<div style="background: #d4edda; color: #155724; padding: 15px; margin-bottom: 20px; border-radius: 8px; text-align: center;">' . $_SESSION['success'] . '</div>';
    unset($_SESSION['success']);
}

if(isset($_SESSION['error'])) {
    echo '<div style="background: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border-radius: 8px; text-align: center;">' . $_SESSION['error'] . '</div>';
    unset($_SESSION['error']);
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM cart WHERE user_id = '$user_id'";
$result = $conn->query($sql);

$total_price = 0;
$cart_items = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $total_price += ($row['product_price'] * $row['quantity']);
        $cart_items[] = $row;
    }
}

if ($total_price == 0) {
    header("Location: carts.php");
    die;
}

?>

<style>
.checkout-container {
    max-width: 1200px;
    margin: 60px auto;
    padding: 0 20px;
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 40px;
}

.checkout-form {
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.section-title {
    font-size: 24px;
    margin-bottom: 20px;
    color: #333;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #555;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 16px;
    transition: border-color 0.3s;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #ff6600;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.order-summary {
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    height: fit-content;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.summary-item:last-child {
    border-bottom: none;
    margin-bottom: 20px;
}

.summary-total {
    display: flex;
    justify-content: space-between;
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 25px;
}

.proceed-btn {
    width: 100%;
    padding: 15px;
    background-color: #ff6600;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s;
}

.proceed-btn:hover {
    background-color: #e65c00;
}

.product-item {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 15px;
}

.product-item img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 6px;
}

.product-details {
    flex: 1;
}

.product-details h4 {
    margin: 0 0 5px 0;
    font-size: 14px;
    color: #333;
}

.product-details p {
    margin: 0;
    font-size: 14px;
    color: #777;
}

.product-quantity {
    font-size: 14px;
    color: #555;
}

.error-message {
    color: #e74c3c;
    font-size: 14px;
    margin-top: 5px;
}

@media (max-width: 768px) {
    .checkout-container {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="checkout-container">
    <!-- Checkout Form -->
    <div class="checkout-form">
        <h2 class="section-title">Shipping Information</h2>
        
        <form action="controller/checkout_controller.php" method="post">
            <div class="form-row">
                <div class="form-group">
                    <label for="shipping_address">Street Address</label>
                    <input type="text" id="shipping_address" name="shipping_address" required>
                </div>
                <div class="form-group">
                    <label for="city">City</label>
                    <input type="text" id="city" name="city" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="postal_code">Postal Code</label>
                    <input type="text" id="postal_code" name="postal_code" required>
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="notes">Order Notes (Optional)</label>
                <textarea id="notes" name="notes" rows="3" placeholder="Special instructions for delivery..."></textarea>
            </div>
            
            <button type="submit" class="proceed-btn">Proceed with Payment</button>
        </form>
    </div>
    
    <!-- Order Summary -->
    <div class="order-summary">
        <h2 class="section-title">Order Summary</h2>
        
        <?php foreach ($cart_items as $item): ?>
        <div class="product-item">
            <img src="controller/<?php echo $item['product_image']; ?>" alt="<?php echo $item['product_name']; ?>">
            <div class="product-details">
                <h4><?php echo $item['product_name']; ?></h4>
                <p>TSH <?php echo number_format($item['product_price'], 2); ?></p>
            </div>
            <div class="product-quantity">
                ×<?php echo $item['quantity']; ?>
            </div>
        </div>
        <?php endforeach; ?>
        
        <div class="summary-item">
            <span>Subtotal</span>
            <span>TSH <?php echo number_format($total_price, 2); ?></span>
        </div>
        
        <div class="summary-item">
            <span>Shipping</span>
            <span>Free</span>
        </div>
        
        <div class="summary-total">
            <span>Total</span>
            <span>TSH <?php echo number_format($total_price, 2); ?></span>
        </div>
    </div>
</div>





    <?php    
include 'layouts/bottom_layout.php'
?>
