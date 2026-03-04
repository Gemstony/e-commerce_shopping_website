<?php
session_start();
include '../config/config.php';

if(empty($_SESSION['user_id'])){
    header("Location: ../index.php");
    die;
}

$user_id = $_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $shipping_address = mysqli_real_escape_string($conn, $_POST['shipping_address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $postal_code = mysqli_real_escape_string($conn, $_POST['postal_code']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);
    
    if(empty($shipping_address) || empty($city) || empty($postal_code)) {
        $_SESSION['error'] = "Please fill in all required fields";
        header("Location: ../check_out.php");
        die;
    }
    
    $conn->begin_transaction();
    
    try {
        // Use prepared statement for better security
        $sql = "SELECT * FROM cart WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if($result->num_rows == 0) {
            throw new Exception("Your cart is empty");
        }
        
        $total_amount = 0;
        $cart_items = [];
        
        while($row = $result->fetch_assoc()) {
            $total_amount += ($row['product_price'] * $row['quantity']);
            $cart_items[] = $row;
        }
        
        // Use prepared statement for order creation
        $order_sql = "INSERT INTO orders (user_id, total_amount, shipping_address, city, postal_code, notes, status) 
                      VALUES (?, ?, ?, ?, ?, ?, 'pending')";
        $order_stmt = $conn->prepare($order_sql);
        $order_stmt->bind_param("idssss", $user_id, $total_amount, $shipping_address, $city, $postal_code, $notes);
        
        if(!$order_stmt->execute()) {
            throw new Exception("Failed to create order: " . $conn->error);
        }
        
        $order_id = $conn->insert_id;
        
        foreach($cart_items as $item) {
            // First, verify that the product exists
            $product_check_sql = "SELECT id FROM products WHERE id = ?";
            $product_check_stmt = $conn->prepare($product_check_sql);
            $product_check_stmt->bind_param("i", $item['product_id']);
            $product_check_stmt->execute();
            $product_check_result = $product_check_stmt->get_result();
            
            if($product_check_result->num_rows == 0) {
                throw new Exception("Product with ID {$item['product_id']} no longer exists. Please remove it from your cart and try again.");
            }
            
            // Use prepared statement for order item insertion
            $order_item_sql = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                              VALUES (?, ?, ?, ?)";
            $order_item_stmt = $conn->prepare($order_item_sql);
            $order_item_stmt->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['product_price']);
            
            if(!$order_item_stmt->execute()) {
                throw new Exception("Failed to add order item: " . $conn->error);
            }
        }
        
        // Use prepared statement for cart clearing
        $clear_cart_sql = "DELETE FROM cart WHERE user_id = ?";
        $clear_cart_stmt = $conn->prepare($clear_cart_sql);
        $clear_cart_stmt->bind_param("i", $user_id);
        if(!$clear_cart_stmt->execute()) {
            throw new Exception("Failed to clear cart: " . $conn->error);
        }
        
        $conn->commit();
        
        $_SESSION['success'] = "Order placed successfully! Your order ID is: #" . $order_id;
        header("Location: ../payments.php?order_id=" . $order_id);
        
    } catch(Exception $e) {
        $conn->rollback();
        $_SESSION['error'] = $e->getMessage();
        header("Location: ../check_out.php");
    }
    
} else {
    header("Location: ../check_out.php");
}
?>
