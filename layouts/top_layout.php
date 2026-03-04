<?php
include_once 'config/config.php';

$number_of_carts = 0;
if(!empty($_SESSION['user_id'])){
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT user_id FROM cart WHERE user_id = '$user_id'";

    $query = $conn->prepare($sql);
    $query->execute();
    $query->store_result();

    if ($query->num_rows > 0){
        
        $number_of_carts = $query->num_rows;
    
    }

    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Products</title>
    <link rel="stylesheet" href="users/css/styles.css">
</head>
<body>

    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="logo">Shopping</div>
    <ul class="nav-links" id="navLinks">
        <li><a href="index.php">Home</a></li>
        <li><a href="my_orders.php">Orders</a></li>
        <li class="cart-item-badge">
            <a href="carts.php">
                Cart
                <span class="cart-badge" id="cartCount"><?php echo $number_of_carts; ?></span>
            </a>
        </li>

        <?php
        if(!isset($_SESSION['user_id'])){ ?>
        <li><a href="auth/login.php">Login</a>/<a href="auth/register.php">Register</a></li>
      <?php  }else {?>
        <li><a href="auth/logout.php">Logout</a></li>
       <?php } ?>
    </ul>

        <div class="menu-toggle" id="menuToggle">&#9776;</div>
    </nav>
