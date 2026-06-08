<?php
require_once 'config.php';

if(isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - SRIRMS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>SRIRMS</h1>
        <h2>Sign In</h2>
        
        <?php if(isset($_GET['error'])): ?>
            <p style="color:red; text-align:center;">Invalid email or password!</p>
        <?php endif; ?>
        
        <?php if(isset($_GET['success'])): ?>
            <p style="color:green; text-align:center;">Registration successful! Please login.</p>
        <?php endif; ?>
        
        <form action="authenticate.php" method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p>Don't have an account? <a href="sign_up.php">Sign Up</a></p>
    </div>
</body>
</html>