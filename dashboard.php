<?php
require_once 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] == 'admin') {
    header("Location: sign_in.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$total_reports = $conn->query("SELECT COUNT(*) as count FROM issues WHERE user_id='$user_id'")->fetch_assoc()['count'];
$pending = $conn->query("SELECT COUNT(*) as count FROM issues WHERE user_id='$user_id' AND status='pending'")->fetch_assoc()['count'];
$resolved = $conn->query("SELECT COUNT(*) as count FROM issues WHERE user_id='$user_id' AND status='resolved'")->fetch_assoc()['count'];
$recent_reports = $conn->query("SELECT * FROM issues WHERE user_id='$user_id' ORDER BY created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SRIRMS Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
    <div class="sidebar">
        <h2>SRIRMS</h2>
        <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="report.php">Report Issue</a></li>
            <li><a href="issue-details.php">Issue Details</a></li>
            <li><a href="tracking.php">Track Issues</a></li>
            <li><a href="notification.php">Notification</a></li>
            <li><a href="profile.php">Profile</a></li>
            <li><a href="map.php">Map</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
    
    <div class="main">
        <div class="header">
            <h1>Welcome, <?php echo $_SESSION['user_name']; ?></h1>
            <p>Smart Road Issue Reporting and Management System</p>
        </div>
        
        <div class="cards">
            <div class="card"><h3>Total Reports</h3><p><?php echo $total_reports; ?></p></div>
            <div class="card"><h3>Pending Issues</h3><p><?php echo $pending; ?></p></div>
            <div class="card"><h3>Resolved Issues</h3><p><?php echo $resolved; ?></p></div>
        </div>
        
        <div class="table-section">
            <h2>Recent Reports</h2>
            <table>
                <thead><tr><th>ID</th><th>Issue</th><th>Status</th></tr></thead>
                <tbody>
                    <?php while($row = $recent_reports->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo ucfirst($row['status']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>