<?php
include '../config/config.php';

// Check if order ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "Order ID not provided.";
    header("Location: orders.php");
    exit();
}

$order_id = intval($_GET['id']);

// Start transaction to ensure data integrity
$conn->begin_transaction();

try {
    // First, delete order items associated with the order
    $delete_order_items_sql = "DELETE FROM order_items WHERE order_id = ?";
    $stmt_items = $conn->prepare($delete_order_items_sql);
    $stmt_items->bind_param("i", $order_id);
    $stmt_items->execute();
    
    // Then, delete the order itself
    $delete_order_sql = "DELETE FROM orders WHERE id = ?";
    $stmt_order = $conn->prepare($delete_order_sql);
    $stmt_order->bind_param("i", $order_id);
    $stmt_order->execute();
    
    // Check if order was actually deleted
    if ($stmt_order->affected_rows > 0) {
        // Commit the transaction
        $conn->commit();
        $_SESSION['success'] = "Order #{$order_id} has been successfully deleted.";
    } else {
        // Rollback if no order was found/deleted
        $conn->rollback();
        $_SESSION['error'] = "Order not found or could not be deleted.";
    }
    
} catch (Exception $e) {
    // Rollback on any error
    $conn->rollback();
    $_SESSION['error'] = "Error deleting order: " . $e->getMessage();
}

// Redirect back to orders page
header("Location: orders.php");
exit();
?>
