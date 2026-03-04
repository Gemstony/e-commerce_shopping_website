<?php
include '../config/config.php';
include 'layouts/top_layout.php';

$product_id = intval($_GET['id']);

if(empty($product_id)){
    $_SESSION['error'] = "Product ID is required";
    header("Location: manage_products.php");
    die;
}

$sql = "SELECT id, product_name, price, category, description, product_image FROM products WHERE id = '$product_id' LIMIT 1";
$result = $conn->query($sql);

if($result->num_rows == 0) {
    $_SESSION['error'] = "Product not found";
    header("Location: manage_products.php");
    die;
}

$row = $result->fetch_assoc()

?>



        <!-- Page Content -->
        <section class="content">
            <form class="product-form" action="../controller/edit_product_controller.php" method="POST" enctype="multipart/form-data"
>
                <h2 style="color: green;">Edit Product Product</h2>

                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" placeholder="Enter product name" name="product_name" required value="<?php echo $row['product_name']; ?> ">
                </div>

                <div class="form-group">
                    <label>Price</label>
                    <input type="number" name="price" placeholder="Enter price" required value="<?php echo $row['price']; ?>">
                </div>

                <div class="form-group">
                    <label>Category</label>
                    <select name="category" required>
                        <option value="clothes" <?php echo ($row['category'] == 'clothes') ? 'selected' : ''; ?>>Clothes</option>
                        <option value="shoes" <?php echo ($row['category'] == 'shoes') ? 'selected' : ''; ?>>Shoes</option>
                        <option value="electronics" <?php echo ($row['category'] == 'electronics') ? 'selected' : ''; ?>>Electronics</option>
                        <option value="accessories" <?php echo ($row['category'] == 'accessories') ? 'selected' : ''; ?>>Accessories</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea rows="4" placeholder="Product description" name="description" required><?php echo htmlspecialchars($row['description']); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Current Image</label>
                    <img src="../controller/<?php echo $row['product_image']; ?>" alt="<?php echo $row['product_name']; ?>" style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px; margin-bottom: 10px;">
                </div>

                <div class="form-group">
                    <label>Product Image (Leave empty to keep current)</label>
                    <input type="file" name="product_image" accept="image/*">
                </div>

                <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                <input type="hidden" name="action" value="edit">

                <button type="submit" class="btn btn-edit">Update Product</button>
            </form>
        </section>


<?php
include 'layouts/bottom_layout.php';
?>