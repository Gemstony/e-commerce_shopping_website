<?php

include '../config/config.php';


$email = $_POST['email'];
$password = $_POST['password'] ;


$sql = "SELECT id, email, password, role, user_name FROM users WHERE email = '$email' AND password = '$password' LIMIT 1";

$query = $conn->prepare($sql);
$query->execute();
$query->store_result();

if ($query->num_rows === 0){
    echo "wrong email or password"; 
    exit;
     
}else{

    $query->bind_result($user_id, $email, $password, $role, $user_name);
    $query->fetch();

    $_SESSION['user_id'] = $user_id;
    $_SESSION['email'] = $email;
    $_SESSION['role'] = $role;
    $_SESSION['user_name'] = $user_name;

    if($_SESSION['role'] == "admin"){
        header('Location: ../admin/admin_dashboard.php');
    }else if ($_SESSION['role'] == "customer"){
        header('Location: ../index.php');
    }else{
        header('Location: ../auth/register.php');
    }
    
}



?>