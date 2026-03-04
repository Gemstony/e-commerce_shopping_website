<?php
include 'layouts/top_layout.php';

// Handle message display from URL parameters
$message = '';
$message_type = '';
$auto_hide = '';

if (isset($_GET['success']) && $_GET['success'] === 'product_added') {
    $message = 'Product added successfully!';
    $message_type = 'success';
    $auto_hide = 'auto-hide-alert';
} elseif (isset($_GET['error']) && $_GET['error'] === 'product_upload_failed') {
    $message = 'Failed to add product. Please try again.';
    $message_type = 'error';
    $auto_hide = 'auto-hide-alert';
} elseif (isset($_GET['error']) && $_GET['error'] === 'image_upload_failed') {
    $message = 'Product added but image upload failed.';
    $message_type = 'error';
    $auto_hide = 'auto-hide-alert';
}
?>

<style>
.alert {
    padding: 15px 20px;
    margin: 20px auto;
    width: 60%;
    border-radius: 6px;
    font-size: 16px;
    font-weight: 500;
    text-align: center;
}

.alert-success {
    background-color: #d1e7dd;
    color: #0f5132;
    border-left: 5px solid #198754;
}

.alert-error {
    background-color: #f8d7da;
    color: #842029;
    border-left: 5px solid #dc3545;
}

.auto-hide-alert {
    animation: fadeOut 3s forwards;
}

@keyframes fadeOut {
    0% { opacity: 1; }
    70% { opacity: 1; }
    100% { opacity: 0; visibility: hidden; }
}
</style>

        <!-- Page Content -->
        <section class="content">
            <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $message_type; ?> <?php echo $auto_hide; ?>">
                <strong><?php echo ucfirst($message_type); ?>!</strong> <?php echo $message; ?>
            </div>
            <?php endif; ?>
            
            <form class="product-form" action="../controller/post_product_controller.php" method="POST" enctype="multipart/form-data"
>
                <h2>Add New Product</h2>

                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" placeholder="Enter product name" name="product_name" required>
                </div>

                <div class="form-group">
                    <label>Price</label>
                    <input type="number" name="price" placeholder="Enter price" required>
                </div>

                <div class="form-group">
                    <label>Stock</label>
                    <input type="number" name="stock" placeholder="Enter stock" required>
                </div>

                <div class="form-group">
                    <label>Category</label>
                    <select name="product_category">
                        <option value="" disabled selected>Select category</option>
                        <option value="clothes">Clothes</option>
                        <option value="shoes">Shoes</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea rows="4" placeholder="Product description" name="description"></textarea>
                </div>

                <div class="form-group">
                    <label>Product Image</label>
                    <input type="file" name="product_image" required>
                </div>

                <button type="submit" class="btn">Save Product</button>
            </form>
        </section>


<?php
include 'layouts/bottom_layout.php';
?>