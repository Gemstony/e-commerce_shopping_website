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
?>


<?php
$sql = "SELECT id, product_name, price, category, description, product_image FROM products";
$result = $conn->query($sql);
?>
        <!-- Page Content -->
<section class="content">
    <div class="heading">
        <h3 class="h3">Manage Products Page</h3>
        
    </div>

    <div class="heading-table">
        <h3 class="h3">PRODUCTS TABLE</h3>
    </div>
    <div class="table-wrapper">
        <table class="responsive-table">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                    <?php 


                    if ($result->num_rows > 0){
                        while ($row = $result->fetch_assoc()){ ?>


                            <tr>
                                <td data-label="product_name">
                                    <?php echo $row['product_name'] ; ?>
                                </td>
                                <td data-label="Email">
                                    <?php echo $row['price'] ; ?>
                                </td>
                                <td data-label="Role">
                                    <?php echo $row['description'] ; ?>
                                </td>
                                <td data-label="Status">
                                    <?php echo $row['category'] ; ?>
                                </td>
                                <td data-label="Status">
                                    <img src="../controller/<?php echo $row['product_image'] ; ?>" alt="product-image" height="50px" width="50px">
                                </td> 
                                <td>
                                    <a class="edit-btn" href="edit_product.php?id=<?php echo $row['id'] ; ?>">Edit</a>
                                    <a class="delete-btn" href="delete_product.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this product? This action cannot be undone.')">Delete</a>
                                </td>
                            </tr>


                       <?php }

                    }else{
                        echo "no any data found";
                    } 
                    
                
                    ?>
                

            </tbody>
        </table>
    </div>
</section>



<?php
include 'layouts/bottom_layout.php';
?>