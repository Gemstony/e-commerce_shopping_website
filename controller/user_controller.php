<?php
session_start();
include '../config/config.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if($action == 'add') {
        $user_name = mysqli_real_escape_string($conn, $_POST['user_name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);
        $role = mysqli_real_escape_string($conn, $_POST['role']);
        
        if(empty($user_name) || empty($email) || empty($password) || empty($role)) {
            $_SESSION['error'] = "All fields are required";
            header("Location: ../admin/users.php");
            die;
        }
        
        // Validate email
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = "Invalid email address";
            header("Location: ../admin/users.php");
            die;
        }
        
        // Check if email already exists
        $check_email_sql = "SELECT id FROM users WHERE email = '$email'";
        $check_result = $conn->query($check_email_sql);
        
        if($check_result->num_rows > 0) {
            $_SESSION['error'] = "Email already exists";
            header("Location: ../admin/users.php");
            die;
        }
        
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert new user
        $insert_sql = "INSERT INTO users (user_name, email, password, role) VALUES ('$user_name', '$email', '$hashed_password', '$role')";
        
        if($conn->query($insert_sql)) {
            $_SESSION['success'] = "User added successfully!";
            header("Location: ../admin/users.php");
        } else {
            $_SESSION['error'] = "Failed to add user: " . $conn->error;
            header("Location: ../admin/users.php");
        }
        
    } elseif($action == 'edit') {
        $user_id = intval($_POST['user_id']);
        $user_name = mysqli_real_escape_string($conn, $_POST['user_name']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $role = mysqli_real_escape_string($conn, $_POST['role']);
        
        if(empty($user_id) || empty($user_name) || empty($email) || empty($role)) {
            $_SESSION['error'] = "All fields are required";
            header("Location: ../admin/users.php");
            die;
        }
        
        // Validate email
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = "Invalid email address";
            header("Location: ../admin/users.php");
            die;
        }
        
        // Check if email exists for other users
        $check_email_sql = "SELECT id FROM users WHERE email = '$email' AND id != '$user_id'";
        $check_result = $conn->query($check_email_sql);
        
        if($check_result->num_rows > 0) {
            $_SESSION['error'] = "Email already exists";
            header("Location: ../admin/users.php");
            die;
        }
        
        // Update user
        $update_sql = "UPDATE users SET user_name = '$user_name', email = '$email', role = '$role' WHERE id = '$user_id'";
        
        if($conn->query($update_sql)) {
            $_SESSION['success'] = "User updated successfully!";
            header("Location: ../admin/users.php");
        } else {
            $_SESSION['error'] = "Failed to update user: " . $conn->error;
            header("Location: ../admin/users.php");
        }
        
    } elseif($action == 'delete') {
        $user_id = intval($_POST['user_id']);
        
        if(empty($user_id)) {
            $_SESSION['error'] = "User ID is required";
            header("Location: ../admin/users.php");
            die;
        }
        
        // Get user details before deletion
        $check_user_sql = "SELECT role, user_name FROM users WHERE id = '$user_id'";
        $user_result = $conn->query($check_user_sql);
        
        if($user_result->num_rows == 0) {
            $_SESSION['error'] = "User not found";
            header("Location: ../admin/users.php");
            die;
        }
        
        $user_row = $user_result->fetch_assoc();
        
        // Prevent deletion of admin users
        if($user_row['role'] == 'admin') {
            $_SESSION['error'] = "Cannot delete admin users";
            header("Location: ../admin/users.php");
            die;
        }
        
        // Check if user has orders and handle them
        $orders_sql = "SELECT COUNT(*) as order_count FROM orders WHERE user_id = '$user_id'";
        $orders_result = $conn->query($orders_sql);
        $orders_row = $orders_result->fetch_assoc();
        $order_count = $orders_row['order_count'];
        
        // Start transaction for safe deletion
        $conn->begin_transaction();
        
        try {
            // If user has orders, update them to reference a 'deleted user' or NULL
            if($order_count > 0) {
                // Option 1: Set user_id to NULL (orders remain but no user reference)
                $update_orders_sql = "UPDATE orders SET user_id = NULL WHERE user_id = '$user_id'";
                if(!$conn->query($update_orders_sql)) {
                    throw new Exception("Failed to update user orders");
                }
            }
            
            // Delete the user
            $delete_sql = "DELETE FROM users WHERE id = '$user_id'";
            if(!$conn->query($delete_sql)) {
                throw new Exception("Failed to delete user: " . $conn->error);
            }
            
            // Commit transaction
            $conn->commit();
            
            $_SESSION['success'] = "User '{$user_row['user_name']}' deleted successfully!" . 
                                 ($order_count > 0 ? " ({$order_count} orders preserved)" : "");
            header("Location: ../admin/users.php");
            
        } catch (Exception $e) {
            // Rollback transaction on error
            $conn->rollback();
            $_SESSION['error'] = "Failed to delete user: " . $e->getMessage();
            header("Location: ../admin/users.php");
        }
        
    } else {
        $_SESSION['error'] = "Invalid action";
        header("Location: ../admin/users.php");
    }
    
} else {
    header("Location: ../admin/users.php");
}
?>
