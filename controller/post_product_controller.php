<?php

include '../config/config.php';

$product_name = $_POST['product_name'];
$price = $_POST['price']; 
$stock = $_POST['stock']; 
$product_category = $_POST['product_category'] ;
$description = $_POST['description'] ;
$product_image = $_FILES['product_image'];

if($product_name == "" || $price == "" || $stock == "" || $product_category == "" || $description == ""  || $product_image == ""){
    echo "All inputs are required";
    exit;
}

 $file = $_FILES['product_image'];

// Upload directory
$uploadDir = "uploads/";

// Create uploads folder if not exists
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Allowed image types
$allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

// Get file extension
$fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

if (!in_array($fileExt, $allowedTypes)) {
    die("Invalid file type. Only JPG, PNG, GIF allowed.");
}

// Limit file size (5MB)
if ($file['size'] > 5 * 1024 * 1024) {
    die("File too large. Maximum size is 5MB.");
}

// Generate unique file name
$newFileName = uniqid("product_", true) . "." . $fileExt;

// Destination path
$destination = $uploadDir . $newFileName;



$sql = "INSERT INTO products (product_name, price, stock, category, description, product_image)
        VALUES('$product_name', '$price', '$stock', '$product_category', '$description',  '$destination')
";

$query = $conn->prepare($sql);


if($query->execute()){

    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        header('Location: ../admin/post_product.php?success=product_added&filename=' . urlencode($newFileName));
    } else {
        header('Location: ../admin/post_product.php?error=image_upload_failed');
    }
   
}else{
    header('Location: ../admin/post_product.php?error=product_upload_failed');
}


?>