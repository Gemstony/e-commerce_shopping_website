<?php    
include 'layouts/top_layout.php';


$product_id = $_GET['id'];

if(empty($product_id)){
    header("Location: index.php");
}

$sql = "SELECT id, product_name, price, category, description, product_image FROM products WHERE id = '$product_id' LIMIT 1";
$result = $conn->query($sql);
$row = $result->fetch_assoc()

?>

<style>

.products {
    width: 100%;
    padding: 60px 8%;
    background-color: #f9f9f9;
    box-sizing: border-box;
}

.product-page {
    display: flex;
    align-items: flex-start;
    gap: 60px;
    max-width: 1200px;
    margin: auto;
}

.product-image {
    flex: 1;
}

.product-image img {
    width: 100%;
    max-width: 500px;
    border-radius: 10px;
    object-fit: cover;
    background-color: #fff;
}

.product-info {
    flex: 1;
}

.product-title {
    font-size: 34px;
    font-weight: 600;
    margin-bottom: 10px;
}

.product-category {
    font-size: 14px;
    color: #777;
    margin-bottom: 15px;
}

.product-price {
    font-size: 28px;
    font-weight: bold;
    color: #2ecc71;
    margin-bottom: 20px;
}

.product-description {
    font-size: 16px;
    line-height: 1.8;
    color: #444;
    margin-bottom: 30px;
}

.add-to-cart {
    padding: 15px 40px;
    font-size: 16px;
    font-weight: 500;
    background-color: #ff6600;
    color: #ffffff;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.3s ease;
}

.add-to-cart:hover {
    background-color: #e65c00;
}

</style>
    <!-- Product Section -->
<section class="products">
    <div class="product-page">
        <div class="product-image">
            <img src="controller/<?php echo $row['product_image']; ?>" alt="Product Image">
        </div>

        <div class="product-info">
            <h1 class="product-title"><?php echo $row['product_name']; ?></h1>

            <p class="product-category"><?php echo $row['category']; ?></p>

            <p class="product-price">Tzs <?php echo $row['price']; ?></p>

            <p class="product-description"><?php echo $row['description']; ?>

            </p>

            <form action="controller/add_to_cart_controller.php" method="post">
                <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                <input type="hidden" name="product_name" value="<?php echo $row['product_name']; ?>">
                <input type="hidden" name="product_price" value="<?php echo $row['price']; ?>">
                <input type="hidden" name="product_image" value="<?php echo $row['product_image']; ?>">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="add-to-cart">Add To Cart</button>
            </form>

        </div>
    </div>
</section>



    <?php    
include 'layouts/bottom_layout.php'
?>
