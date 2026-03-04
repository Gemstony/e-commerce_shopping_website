<?php    
session_start();
include 'layouts/top_layout.php';

// Handle message display from URL parameters
$message = '';
$message_type = '';
$auto_hide = '';

if (isset($_GET['success']) && $_GET['success'] === 'cart_added') {
    $message = 'Product added to cart successfully.';
    $message_type = 'success';
    $auto_hide = 'auto-hide-alert';
} elseif (isset($_GET['error']) && $_GET['error'] === 'cart_failed') {
    $message = 'Product failed to add to cart.';
    $message_type = 'error';
    $auto_hide = 'auto-hide-alert';
} elseif (isset($_GET['info']) && $_GET['info'] === 'already_added') {
    $message = 'Product already added to cart.';
    $message_type = 'info';
    $auto_hide = 'auto-hide-alert';
} elseif (isset($_GET['info']) && $_GET['info'] === 'login_required') {
    $message = 'Please login first to add an item to cart.';
    $message_type = 'info';
    $auto_hide = 'auto-hide-alert';
}

$sql = "SELECT id, product_name, price, category, description, product_image FROM products";
$result = $conn->query($sql);
?>

<style>
.alert {
    padding: 15px 20px;
    margin: 20px auto;
    width: 60%;
    border-radius: 6px;
    font-size: 16px;
    font-weight: 500;
}

.alert-success {
    background-color: #d1e7dd;
    color: #0f5132;
    border-left: 5px solid #198754;
}

.alert-danger {
    background-color: #f8d7da;
    color: #842029;
    border-left: 5px solid #dc3545;
}

.alert-info {
    background-color: #cff4fc;
    color: #055160;
    border-left: 5px solid #0dcaf0;
}


</style>
    <!-- Hero Section -->
    <section class="hero">
        <h1>Discover Our Latest Products</h1>
        <p>Quality products at best prices</p>
    </section>
    
<?php if (!empty($message)): ?>
    <div class="alert alert-<?php echo $message_type; ?> text-center <?php echo $auto_hide; ?>">
        <strong><?php echo ucfirst($message_type); ?>!</strong> <?php echo $message; ?>
    </div>
<?php endif; ?>



    <!-- Product Section -->
    <section class="products">
        <?php
            if ($result->num_rows > 0){
                while ($row = $result->fetch_assoc()){ ?> 
                        
                <div class="product-card">
                    <img src="controller/<?php echo $row['product_image']; ?>" alt="Product 1">
                    <h3><?php echo $row['product_name']; ?></h3>
                    <p class="price">Tsh <?php echo $row['price']; ?></p>
                    
                    <div class="btns">
                        <a class="view-btn" href="product_view.php?id=<?php echo $row['id']; ?>">View Product</a>

                        <form action="controller/add_to_cart_controller.php" method="post">
                            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                            <input type="hidden" name="product_name" value="<?php echo $row['product_name']; ?>">
                            <input type="hidden" name="product_price" value="<?php echo $row['price']; ?>">
                            <input type="hidden" name="product_image" value="<?php echo $row['product_image']; ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="cart-btn">Add To Cart</button>
                        </form>
                    </div>
                    
                </div>

        <?php }} ?>
    </section>

<script>
    setTimeout(function () {
    
        const alerts = document.querySelectorAll('.auto-hide-alert');
        alerts.forEach(alert => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 3000);
</script>

    <?php    
include 'layouts/bottom_layout.php'
?>
