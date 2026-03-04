<?php

include '../config/config.php';


$product_id= $_POST['product_id'];
$sign = $_POST['sign'] ;
$quantity_available = $_POST['quantity_available'] ;



if ($sign == "minus") {

    if ($quantity_available > 1) {
        $quantity_available--;
    }

    $sql = "UPDATE cart SET quantity = ? WHERE product_id = ?";
    $query = $conn->prepare($sql);
    $query->bind_param("ii", $quantity_available, $product_id);
    $query->execute();

    header("Location: ../carts.php");
    exit();
}

elseif ($sign == "plus") {

    $quantity_available++;

    $sql = "UPDATE cart SET quantity = ? WHERE product_id = ?";
    $query = $conn->prepare($sql);
    $query->bind_param("ii", $quantity_available, $product_id);
    $query->execute();

    header("Location: ../carts.php");
    exit();
}

elseif ($sign == "delete") {

    $sql = "DELETE FROM cart WHERE product_id = ?";
    $query = $conn->prepare($sql);
    $query->bind_param("i", $product_id);
    $query->execute();

    header("Location: ../carts.php");
    exit();
}
