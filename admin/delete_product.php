<?php
include '../config/config.php';

// Check if product ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "Product ID not provided.";
    header("Location: manage_products.php");
    exit();
}

$product_id = intval($_GET['id']);

// Start transaction to ensure data integrity
$conn->begin_transaction();

try {
    // First, get the product image path to delete the file
    $get_image_sql = "SELECT product_image FROM products WHERE id = ?";
    $stmt_image = $conn->prepare($get_image_sql);
    $stmt_image->bind_param("i", $product_id);
    $stmt_image->execute();
    $image_result = $stmt_image->get_result();
    
    if ($image_result->num_rows > 0) {
        $product = $image_result->fetch_assoc();
        $image_path = $product['product_image'];
        
        // Delete order items associated with this product
        $delete_order_items_sql = "DELETE oi FROM order_items oi 
                                 JOIN orders o ON oi.order_id = o.id 
                                 WHERE oi.product_id = ?";
        $stmt_items = $conn->prepare($delete_order_items_sql);
        $stmt_items->bind_param("i", $product_id);
        $stmt_items->execute();
        
        // Delete the product
        $delete_product_sql = "DELETE FROM products WHERE id = ?";
        $stmt_product = $conn->prepare($delete_product_sql);
        $stmt_product->bind_param("i", $product_id);
        $stmt_product->execute();
        
        // Check if product was actually deleted
        if ($stmt_product->affected_rows > 0) {
            // Try to delete the product image file if it exists
            if (!empty($image_path)) {
                $full_image_path = '../controller/' . $image_path;
                if (file_exists($full_image_path)) {
                    unlink($full_image_path);
                }
            }
            
            // Commit the transaction
            $conn->commit();
            $_SESSION['success'] = "Product has been successfully deleted.";
        } else {
            // Rollback if no product was found/deleted
            $conn->rollback();
            $_SESSION['error'] = "Product not found or could not be deleted.";
        }
    } else {
        $conn->rollback();
        $_SESSION['error'] = "Product not found.";
    }
    
} catch (Exception $e) {
    // Rollback on any error
    $conn->rollback();
    $_SESSION['error'] = "Error deleting product: " . $e->getMessage();
}

// Redirect back to manage products page
header("Location: manage_products.php");
exit();
?>
