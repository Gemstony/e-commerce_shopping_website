<?php

include '../config/config.php';

$user_name = $_POST['user_name'];
$email = $_POST['email'];
$password = $_POST['password'] ;
$confirm_password = $_POST['confirm_password'] ;
$role = "customer";

if($user_name == "" || $email == "" || $password == "" || $confirm_password == ""){
    echo "All inputs are required";
    exit;
}

if ($password != $confirm_password){
    echo "Confirm password and password do not match";
    exit;
}


$sql = "INSERT INTO users (user_name, email, password, role)
        VALUES('$user_name', '$email', '$password', '$role')
";

$query = $conn->prepare($sql);


if($query->execute()){
    $_SESSION['email'] = $email;
    $_SESSION['role'] = $role;
    $_SESSION['user_name'] = $user_name;

    header('Location: ../auth/login.php?registration=success');
}else{
    echo "Sorry ".$username." Server failed to register new user"; 
}




?>