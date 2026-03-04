<?php    
include 'layouts/top_layout.php';

if(empty($_SESSION['user_id'])){
    header("Location: index.php");
    die;
}

$user_id = $_SESSION['user_id'];




$sql = "SELECT * FROM cart WHERE user_id = '$user_id'";
$result = $conn->query($sql);


$total_price = 0;

?>

<style>
.products {
    padding: 40px 20px;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    min-height: 60vh;
}

.cart-container {
    max-width: 1200px;
    margin: auto;
}

.cart-title {
    font-size: 36px;
    font-weight: 700;
    margin-bottom: 40px;
    color: #1e293b;
    text-align: center;
    position: relative;
}

.cart-title::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, #3b82f6, #8b5cf6);
    border-radius: 2px;
}

.cart-content {
    display: grid;
    grid-template-columns: 2fr 400px;
    gap: 40px;
    align-items: start;
}

/* Cart Items */
.cart-items {
    background: #ffffff;
    border-radius: 16px;
    padding: 30px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid #e2e8f0;
}

.cart-item {
    display: flex;
    align-items: center;
    gap: 20px;
    background: #ffffff;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 20px;
    border: 1px solid #f1f5f9;
    transition: all 0.3s ease;
    position: relative;
}

.cart-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
    border-color: #e2e8f0;
}

.cart-item img {
    width: 120px;
    height: 120px;
    border-radius: 12px;
    object-fit: cover;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.item-details h3 {
    margin-bottom: 8px;
    font-size: 18px;
    font-weight: 600;
    color: #1e293b;
    line-height: 1.2;
}

.item-category {
    font-size: 14px;
    color: #64748b;
    margin-bottom: 12px;
    padding: 4px 8px;
    background: #f1f5f9;
    border-radius: 6px;
    display: inline-block;
}

.item-price {
    font-size: 24px;
    font-weight: 700;
    color: #10b981;
    margin-bottom: 12px;
}

/* Quantity Control */
.quantity-control {
    display: flex;
    align-items: center;
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    overflow: hidden;
    margin-left: auto;
    background: #f8fafc;
}

.qty-btn {
    width: 40px;
    height: 40px;
    border: none;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
    font-size: 20px;
    text-decoration: none;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.qty-btn:hover {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    transform: scale(1.05);
}

.qty-number {
    width: 60px;
    text-align: center;
    font-size: 18px;
    font-weight: 600;
    color: #1e293b;
    background: transparent;
    border: none;
}

/* Remove */
.remove-item {
    background: none;
    border: none;
    font-size: 20px;
    color: #ef4444;
    cursor: pointer;
    margin-left: 15px;
    padding: 8px;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.remove-item:hover {
    color: #dc2626;
    background: #fef2f2;
    transform: scale(1.1);
}

/* Cart Summary */
.cart-summary {
    background: #ffffff;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    border: 1px solid #e2e8f0;
    height: fit-content;
    position: sticky;
    top: 20px;
    display: flex;
    flex-direction: column;
}

.summary-row,
.summary-total {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
    padding: 12px 0;
    border-bottom: 1px solid #f1f5f9;
}

.summary-total {
    font-size: 24px;
    font-weight: 700;
    color: #1e293b;
    border-bottom: 2px solid #3b82f6;
    padding-bottom: 8px;
    margin-bottom: 20px;
}

.summary-label {
    font-size: 16px;
    font-weight: 500;
    color: #64748b;
}

.summary-value {
    font-size: 18px;
    font-weight: 600;
    color: #1e293b;
}

.checkout-btn {
    width: 100%;
    padding: 20px;
    background: linear-gradient(135deg, #10b981, #059669);
    text-decoration: none;
    color: #fff;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    font-size: 18px;
    font-weight: 600;
    text-align: center;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
    margin-top: auto;
    order: 2;
}

.checkout-btn:hover {
    background: linear-gradient(135deg, #059669, #047857);
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
}

/* Empty Cart */
.empty-cart {
    text-align: center;
    padding: 80px 40px;
    background: #ffffff;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
}

.empty-cart-icon {
    font-size: 80px;
    margin-bottom: 20px;
    opacity: 0.6;
}

.empty-cart-title {
    font-size: 24px;
    font-weight: 600;
    color: #64748b;
    margin-bottom: 12px;
}

.empty-cart-message {
    font-size: 16px;
    color: #94a3b8;
    margin-bottom: 30px;
}

.continue-shopping-btn {
    display: inline-block;
    padding: 14px 28px;
    background: linear-gradient(135deg, #3b82f6, #2563eb);
    color: white;
    text-decoration: none;
    border-radius: 10px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.continue-shopping-btn:hover {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    transform: translateY(-2px);
}

/* Responsive Design */
@media (max-width: 1024px) {
    .cart-content {
        grid-template-columns: 1fr;
        gap: 30px;
    }
    
    .cart-summary {
        position: static;
        margin-top: 30px;
    }
}

@media (max-width: 768px) {
    .products {
        padding: 20px 15px;
    }
    
    .cart-title {
        font-size: 28px;
        margin-bottom: 30px;
    }
    
    .cart-item {
        flex-direction: column;
        text-align: center;
        gap: 15px;
        padding: 20px 15px;
    }
    
    .cart-item img {
        width: 100px;
        height: 100px;
    }
    
    .quantity-control {
        margin-left: 0;
        margin-top: 10px;
    }
    
    .remove-item {
        margin-left: 10px;
        margin-top: 10px;
    }
    
    .cart-summary {
        padding: 20px;
    }
}

@media (max-width: 480px) {
    .cart-items {
        padding: 20px;
    }
    
    .cart-item {
        padding: 15px 10px;
    }
    
    .cart-item img {
        width: 80px;
        height: 80px;
    }
    
    .item-details h3 {
        font-size: 16px;
    }
    
    .item-price {
        font-size: 20px;
    }
    
    .checkout-btn {
        padding: 16px;
        font-size: 16px;
    }
}
</style>

    <!-- Product Section -->
<section class="products">
    <div class="cart-container">
        <h1 class="cart-title">Shopping Cart</h1>

        <div class="cart-content">
            <!-- Cart Items -->
            <div class="cart-items">
                <?php
                if ($result->num_rows > 0){
                    while ($row = $result->fetch_assoc()){ 
                        $total_price = ($row['product_price'] * $row['quantity']) + $total_price;
                    ?> 
                    
                    <div class="cart-item">
                        <img src="controller/<?php echo $row['product_image']; ?>" alt="<?php echo $row['product_name']; ?>">

                        <div class="item-details">
                            <h3><?php echo $row['product_name']; ?></h3>
                            <div class="item-category"><?php echo $row['category']; ?></div>
                            <div class="item-price">TSH <?php echo number_format($row['product_price'], 2); ?></div>
                        </div>

                        <!-- Quantity Controls -->
                        <div class="quantity-control">
                            <form action="controller/cart_controller.php" method="post">
                                <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
                                <input type="hidden" name="sign" value="minus">
                                <input type="hidden" name="quantity_available" value="<?php echo $row['quantity']; ?>">
                                <button type="submit" class="qty-btn">−</button>
                            </form>
                            <span class="qty-number"><?php echo $row['quantity']; ?></span>
                            <form action="controller/cart_controller.php" method="post">
                                <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
                                <input type="hidden" name="quantity_available" value="<?php echo $row['quantity']; ?>">
                                <input type="hidden" name="sign" value="plus">
                                <button type="submit" class="qty-btn">+</button>
                            </form>
                        </div>

                        <form action="controller/cart_controller.php" method="post">
                            <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">
                            <input type="hidden" name="sign" value="delete">
                            <button type="submit" class="remove-item">🗑️</button>
                        </form>
                    </div>

                    <?php
                    }
                } else {
                    // Empty cart state
                    ?>
                    <div class="empty-cart">
                        <div class="empty-cart-icon">🛒</div>
                        <div class="empty-cart-title">Your cart is empty</div>
                        <div class="empty-cart-message">Looks like you haven't added any products to your cart yet.</div>
                        <a href="index.php" class="continue-shopping-btn">Continue Shopping</a>
                    </div>
                    <?php
                }
                ?>
            </div>

            <?php if ($result->num_rows > 0): ?>
            <!-- Cart Summary -->
            <div class="cart-summary">
                <h2>Order Summary</h2>

                <div class="summary-row">
                    <span class="summary-label">Subtotal</span>
                    <span class="summary-value">TSH <?php echo number_format($total_price, 2); ?></span>
                </div>

                <div class="summary-row">
                    <span class="summary-label">Shipping</span>
                    <span class="summary-value">Free</span>
                </div>

                <div class="summary-total">
                    <span class="summary-label">Total</span>
                    <span class="summary-value">TSH <?php echo number_format($total_price, 2); ?></span>
                </div>

                <a href="check_out.php" class="checkout-btn">Proceed to Checkout</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>





    <?php    
include 'layouts/bottom_layout.php'
?>
