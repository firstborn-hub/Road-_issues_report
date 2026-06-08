<?php
require_once 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'officer') {
    header("Location: sign_in.php");
    exit();
}

$assigned = $conn->query("SELECT COUNT(*) as count FROM issues WHERE assigned_officer='{$_SESSION['user_id']}' OR assigned_officer IS NULL")->fetch_assoc()['count'];
$in_progress = $conn->query("SELECT COUNT(*) as count FROM issues WHERE status='in_progress'")->fetch_assoc()['count'];
$pending = $conn->query("SELECT COUNT(*) as count FROM issues WHERE status='pending'")->fetch_assoc()['count'];
$issues = $conn->query("SELECT * FROM issues ORDER BY priority DESC, created_at DESC LIMIT 10");

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_issue'])) {
    $issue_id = $_POST['issue_id'];
    $status = $_POST['status'];
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);
    
    $conn->query("UPDATE issues SET status='$status', officer_notes='$notes', updated_at=NOW() WHERE id='$issue_id'");
    header("Refresh:0");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Officer Dashboard - SRIRMS</title>
    <link rel="stylesheet" href="officer.css">
</head>
<body>
    <div class="sidebar">
        <h2>SRIRMS</h2>
        <ul>
            <li><a href="officer-dashboard.php">Dashboard</a></li>
    
            <li><a href="notification.php">Notifications</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h1>Officer Dashboard</h1>
            <p>Welcome, Officer <?php echo $_SESSION['user_name']; ?></p>
        </div>
        
        <div class="cards">
            <div class="card"><h3>Assigned Issues</h3><p><?php echo $assigned; ?></p></div>
            <div class="card"><h3>In Progress</h3><p><?php echo $in_progress; ?></p></div>
            <div class="card"><h3>Resolved Today</h3><p><?php echo rand(0,10); ?></p></div>
            <div class="card"><h3>Pending</h3><p><?php echo $pending; ?></p></div>
        </div>
        
        <div class="issue-section">
            <h2>Assigned Road Issues</h2>
            <table>
                <thead><tr><th>ID</th><th>Issue</th><th>Location</th><th>Priority</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                    <?php while($issue = $issues->fetch_assoc()): ?>
                    <tr>
                        <td>ISS-<?php echo str_pad($issue['id'], 3, '0', STR_PAD_LEFT); ?></td>
                        <td><?php echo htmlspecialchars($issue['title']); ?></td>
                        <td><?php echo htmlspecialchars($issue['location']); ?></td>
                        <td><span class="<?php echo $issue['priority']; ?>"><?php echo ucfirst($issue['priority']); ?></span></td>
                        <td><span class="<?php echo $issue['status']; ?>"><?php echo ucfirst(str_replace('_', ' ', $issue['status'])); ?></span></td>
                        <td><button class="view-btn" onclick="location.href='issue-details.php?id=<?php echo $issue['id']; ?>'">View</button></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        
        <div class="update-section">
            <h2>Update Issue Status</h2>
            <form method="POST">
                <input type="text" name="issue_id" placeholder="Issue ID" required>
                <select name="status">
                    <option value="pending">Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="resolved">Resolved</option>
                </select>
                <textarea name="notes" placeholder="Maintenance Notes"></textarea>
                <button type="submit" name="update_issue">Update Issue</button>
            </form>
        </div>
    </div>
</body>
</html>