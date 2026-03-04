<?php
session_start();
include '../config/config.php';

if(empty($_SESSION['user_id'])){
    header("Location: ../index.php");
    die;
}

$user_id = $_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = intval($_POST['order_id']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
    
    if(empty($order_id) || empty($payment_method)) {
        $_SESSION['error'] = "Payment method is required";
        header("Location: ../payments.php?order_id=" . $order_id);
        die;
    }
    
    $transaction_ref = '';
    $additional_info = '';
    
    if($payment_method == 'mobile_money') {
        $mobile_provider = mysqli_real_escape_string($conn, $_POST['mobile_provider']);
        $mobile_number = mysqli_real_escape_string($conn, $_POST['mobile_number']);
        $mobile_transaction_ref = mysqli_real_escape_string($conn, $_POST['mobile_transaction_ref']);
        
        if(empty($mobile_provider) || empty($mobile_number) || empty($mobile_transaction_ref)) {
            $_SESSION['error'] = "All mobile money fields are required";
            header("Location: ../payments.php?order_id=" . $order_id);
            die;
        }
        
        if(!preg_match('/^[0-9]{10}$/', $mobile_number)) {
            $_SESSION['error'] = "Invalid mobile number format";
            header("Location: ../payments.php?order_id=" . $order_id);
            die;
        }
        
        $transaction_ref = $mobile_transaction_ref;
        $additional_info = "Provider: $mobile_provider, Phone: $mobile_number";
        
    } elseif($payment_method == 'card') {
        $card_number = mysqli_real_escape_string($conn, $_POST['card_number']);
        $cardholder_name = mysqli_real_escape_string($conn, $_POST['cardholder_name']);
        $expiry_date = mysqli_real_escape_string($conn, $_POST['expiry_date']);
        $cvv = mysqli_real_escape_string($conn, $_POST['cvv']);
        
        if(empty($card_number) || empty($cardholder_name) || empty($expiry_date) || empty($cvv)) {
            $_SESSION['error'] = "All card fields are required";
            header("Location: ../payments.php?order_id=" . $order_id);
            die;
        }
        
        $card_number_clean = preg_replace('/\s/', '', $card_number);
        if(!preg_match('/^[0-9]{13,19}$/', $card_number_clean)) {
            $_SESSION['error'] = "Invalid card number";
            header("Location: ../payments.php?order_id=" . $order_id);
            die;
        }
        
        if(!preg_match('/^(0[1-9]|1[0-2])\/[0-9]{2}$/', $expiry_date)) {
            $_SESSION['error'] = "Invalid expiry date format";
            header("Location: ../payments.php?order_id=" . $order_id);
            die;
        }
        
        if(!preg_match('/^[0-9]{3,4}$/', $cvv)) {
            $_SESSION['error'] = "Invalid CVV";
            header("Location: ../payments.php?order_id=" . $order_id);
            die;
        }
        
        $transaction_ref = 'CARD_' . substr($card_number_clean, -4);
        $additional_info = "Card: **** **** **** " . substr($card_number_clean, -4) . ", Name: $cardholder_name, Expiry: $expiry_date";
        
    } else {
        $_SESSION['error'] = "Invalid payment method";
        header("Location: ../payments.php?order_id=" . $order_id);
        die;
    }
    
    if(empty($transaction_ref)) {
        $_SESSION['error'] = "Transaction reference is required";
        header("Location: ../payments.php?order_id=" . $order_id);
        die;
    }
    
    if(!in_array($payment_method, ['mobile_money', 'card'])) {
        $_SESSION['error'] = "Invalid payment method";
        header("Location: ../payments.php?order_id=" . $order_id);
        die;
    }
    
    $order_check_sql = "SELECT id, status FROM orders WHERE id = '$order_id' AND user_id = '$user_id'";
    $order_result = $conn->query($order_check_sql);
    
    if($order_result->num_rows == 0) {
        $_SESSION['error'] = "Order not found";
        header("Location: ../index.php");
        die;
    }
    
    $order = $order_result->fetch_assoc();
    
    if($order['status'] == 'paid') {
        $_SESSION['error'] = "This order has already been paid";
        header("Location: ../index.php");
        die;
    }
    
    $conn->begin_transaction();
    
    try {
        $payment_sql = "INSERT INTO payments (order_id, method, transaction_ref, status) 
                       VALUES ('$order_id', '$payment_method', '$transaction_ref', 'success')";
        
        if(!$conn->query($payment_sql)) {
            throw new Exception("Failed to process payment: " . $conn->error);
        }
        
        $update_order_sql = "UPDATE orders SET status = 'paid' WHERE id = '$order_id'";
        
        if(!$conn->query($update_order_sql)) {
            throw new Exception("Failed to update order status: " . $conn->error);
        }
        
        $conn->commit();
        
        $payment_method_display = ($payment_method == 'mobile_money') ? 'Mobile Money' : 'Credit/Debit Card';
        $_SESSION['success'] = "Payment completed successfully via $payment_method_display! Order #" . $order_id . " has been paid.";
        header("Location: ../payment_success.php");
        
    } catch(Exception $e) {
        $conn->rollback();
        $_SESSION['error'] = "Payment failed: " . $e->getMessage();
        header("Location: ../payments.php?order_id=" . $order_id);
    }
    
} else {
    header("Location: ../index.php");
}
?>
