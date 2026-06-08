<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - SRIRMS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>SRIRMS</h1>
        <h2>Create Account</h2>
        
        <?php if(isset($_GET['error'])): ?>
            <p style="color:red; text-align:center;">Registration failed! Email may already exist.</p>
        <?php endif; ?>
        
        <form action="register.php" method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="text" name="phone" placeholder="Phone Number">
            <select name="role">
                <option value="citizen">Citizen</option>
                <option value="officer">Officer</option>
                
            </select>
            <button type="submit">Register</button>
        </form>
        <p>Already have an account? <a href="sign_in.php">Sign In</a></p>
    </div>
</body>
</html>