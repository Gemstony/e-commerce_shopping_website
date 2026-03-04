<?php

include '../config/config.php';

if(!isset($_SESSION['user_id'])){
    header('Location: ../index.php?info=login_required');
    die;
}

$user_id = $_SESSION['user_id'];

$product_id = $_POST['product_id'];
$product_name = $_POST['product_name'];
$product_price = $_POST['product_price'];
$product_image = $_POST['product_image'];
$quantity = $_POST['quantity'];


$sql = "SELECT user_id, product_id FROM cart WHERE user_id= '$user_id' AND product_id = '$product_id'";

$query = $conn->prepare($sql);
$query->execute();
$query->store_result();

if ($query->num_rows > 0){
    header('Location: ../index.php?info=already_added');
    exit;
     
}



$sql = "INSERT INTO cart (user_id, product_id, product_name, product_price, product_image, quantity)
        VALUES('$user_id', '$product_id', '$product_name', '$product_price', '$product_image', '$quantity')
";

$query = $conn->prepare($sql);


if($query->execute()){

    header('Location: ../index.php?success=cart_added');

}else{
    header('Location: ../index.php?error=cart_failed');
}




?>