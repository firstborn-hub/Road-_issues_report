<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    
    $sql = "INSERT INTO users (name, email, password, phone, role) 
            VALUES ('$name', '$email', '$password', '$phone', '$role')";
    
    if ($conn->query($sql)) {
        header("Location: sign_in.php?success=1");
    } else {
        header("Location: sign_up.php?error=1");
    }
}
?>