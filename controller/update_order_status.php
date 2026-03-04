<?php
session_start();
include '../config/config.php';

// Check if admin is logged in (you may need to adjust this based on your admin auth system)
if(empty($_SESSION['admin_id']) && empty($_SESSION['user_id'])){
    header("Location: ../admin/login.php");
    die;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = intval($_POST['order_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    if(empty($order_id) || empty($status)) {
        $_SESSION['error'] = "Order ID and status are required";
        header("Location: ../admin/orders.php");
        die;
    }
    
    if(!in_array($status, ['pending', 'paid', 'cancelled'])) {
        $_SESSION['error'] = "Invalid status";
        header("Location: ../admin/orders.php");
        die;
    }
    
    // Update order status
    $update_sql = "UPDATE orders SET status = '$status' WHERE id = '$order_id'";
    
    if($conn->query($update_sql)) {
        $_SESSION['success'] = "Order #{$order_id} status updated to " . ucfirst($status);
    } else {
        $_SESSION['error'] = "Failed to update order status: " . $conn->error;
    }
    
    header("Location: ../admin/orders.php");
    die;
}

// If not POST, redirect to orders page
header("Location: ../admin/orders.php");
?>
