<?php
session_start();
include '../config/config.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if($action == 'edit') {
        $product_id = intval($_POST['product_id']);
        $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
        $price = floatval($_POST['price']);
        $category = mysqli_real_escape_string($conn, $_POST['category']);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        
        if(empty($product_id) || empty($product_name) || empty($price) || empty($category)) {
            $_SESSION['error'] = "All fields are required";
            header("Location: ../admin/edit_product.php?id=" . $product_id);
            die;
        }
        
        // Handle image upload
        $product_image = '';
        if(isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
            $target_dir = "../controller/";
            $file_name = time() . '_' . basename($_FILES['product_image']['name']);
            $target_file = $target_dir . $file_name;
            
            $imageFileType = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
            
            if(in_array($imageFileType, $allowedTypes)) {
                if(move_uploaded_file($_FILES['product_image']['tmp_name'], $target_file)) {
                    $product_image = $file_name;
                    
                    // Delete old image if exists
                    $old_image_sql = "SELECT product_image FROM products WHERE id = '$product_id'";
                    $old_result = $conn->query($old_image_sql);
                    if($old_result->num_rows > 0) {
                        $old_row = $old_result->fetch_assoc();
                        $old_file = $target_dir . $old_row['product_image'];
                        if(file_exists($old_file)) {
                            unlink($old_file);
                        }
                    }
                } else {
                    $_SESSION['error'] = "Failed to upload image";
                    header("Location: ../admin/edit_product.php?id=" . $product_id);
                    die;
                }
            } else {
                $_SESSION['error'] = "Invalid file type. Only JPG, JPEG, PNG & GIF allowed";
                header("Location: ../admin/edit_product.php?id=" . $product_id);
                die;
            }
        }
        
        // Update product in database
        if(!empty($product_image)) {
            $update_sql = "UPDATE products SET product_name = '$product_name', price = '$price', category = '$category', description = '$description', product_image = '$product_image' WHERE id = '$product_id'";
        } else {
            $update_sql = "UPDATE products SET product_name = '$product_name', price = '$price', category = '$category', description = '$description' WHERE id = '$product_id'";
        }
        
        if($conn->query($update_sql)) {
            $_SESSION['success'] = "Product updated successfully!";
            header("Location: ../admin/manage_products.php");
        } else {
            $_SESSION['error'] = "Failed to update product: " . $conn->error;
            header("Location: ../admin/edit_product.php?id=" . $product_id);
        }
        
    } else {
        $_SESSION['error'] = "Invalid action";
        header("Location: ../admin/manage_products.php");
    }
    
} else {
    header("Location: ../admin/manage_products.php");
}
?>
