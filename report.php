<?php
require_once 'config.php';

if(!isset($_SESSION['user_id'])) {
    header("Location: sign_in.php");
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $latitude = mysqli_real_escape_string($conn, $_POST['latitude']);
    $longitude = mysqli_real_escape_string($conn, $_POST['longitude']);
    $user_id = $_SESSION['user_id'];
    
    // Handle image upload
    $image_path = "";
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        if(!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image_path = $target_dir . time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $image_path);
    }
    
    $sql = "INSERT INTO issues (title, category, location, description, latitude, longitude, image_path, user_id, status, priority) 
            VALUES ('$title', '$category', '$location', '$description', '$latitude', '$longitude', '$image_path', '$user_id', 'pending', 'medium')";
    
    if($conn->query($sql)) {
        $success = "Issue reported successfully!";
    } else {
        $error = "Error reporting issue: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report Issue - SRIRMS</title>
    <link rel="stylesheet" href="report.css">
</head>
<body>
    <div class="container">
        <h1>Report Road Issue</h1>
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
        
        <?php if(isset($success)): ?>
            <div class="success">✅ <?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if(isset($error)): ?>
            <div class="error">❌ <?php echo $error; ?></div>
        <?php endif; ?>
        
        <form action="" method="POST" enctype="multipart/form-data">
            <input type="text" name="title" placeholder="Issue Title" required>
            <select name="category" required>
                <option value="pothole">Pothole</option>
                <option value="streetlight">Streetlight</option>
                <option value="drainage">Drainage</option>
                <option value="road_sign">Road Sign</option>
                <option value="other">Other</option>
            </select>
            <input type="text" name="location" placeholder="Location" required>
            <textarea name="description" placeholder="Description" rows="5" required></textarea>
            <input type="text" name="latitude" placeholder="Latitude (e.g., -6.7924)">
            <input type="text" name="longitude" placeholder="Longitude (e.g., 39.2083)">
            <input type="file" name="image" accept="image/*">
            <button type="submit">Submit Report</button>
        </form>
    </div>
</body>
</html>