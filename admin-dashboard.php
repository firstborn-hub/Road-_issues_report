<?php
require_once 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: sign_in.php");
    exit();
}

// Handle delete
if(isset($_GET['delete'])) {
    $conn->query("DELETE FROM issues WHERE id=" . intval($_GET['delete']));
    header("Location: admin-dashboard.php");
}

// Handle update status
if(isset($_POST['update_status'])) {
    $conn->query("UPDATE issues SET status='{$_POST['status']}' WHERE id={$_POST['issue_id']}");
    header("Location: admin-dashboard.php");
}

$total_reports = $conn->query("SELECT COUNT(*) as count FROM issues")->fetch_assoc()['count'];
$pending = $conn->query("SELECT COUNT(*) as count FROM issues WHERE status='pending'")->fetch_assoc()['count'];
$resolved = $conn->query("SELECT COUNT(*) as count FROM issues WHERE status='resolved'")->fetch_assoc()['count'];
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$issues = $conn->query("SELECT * FROM issues ORDER BY created_at DESC LIMIT 20");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - SRIRMS</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <div class="sidebar">
        <h2>SRIRMS Admin</h2>
        <ul>
            <li><a href="admin-dashboard.php">Dashboard</a></li>
            <li><a href="manage_reports.php">Manage Reports</a></li>
            <li><a href="manage_user.php">Manage Users</a></li>
            <li><a href="analytics.php">Analytics</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>
    
    <div class="main-content">
        <div class="header">
            <h1>Administrator Dashboard</h1>
            <p>Welcome, Admin <?php echo $_SESSION['user_name']; ?></p>
        </div>
        
        <div class="cards">
            <div class="card"><h3>Total Reports</h3><p><?php echo $total_reports; ?></p></div>
            <div class="card"><h3>Pending Issues</h3><p><?php echo $pending; ?></p></div>
            <div class="card"><h3>Resolved Issues</h3><p><?php echo $resolved; ?></p></div>
            <div class="card"><h3>Registered Users</h3><p><?php echo $total_users; ?></p></div>
        </div>
        
        <div class="table-section">
            <h2>Reported Issues</h2>
            <table>
                <thead><tr><th>ID</th><th>Issue</th><th>Location</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                    <?php while($issue = $issues->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $issue['id']; ?></td>
                        <td><?php echo htmlspecialchars($issue['title']); ?></td>
                        <td><?php echo htmlspecialchars($issue['location']); ?></td>
                        <td><span class="<?php echo $issue['status']; ?>"><?php echo ucfirst($issue['status']); ?></span></td>
                        <td>
                            <button class="update" onclick="updateStatus(<?php echo $issue['id']; ?>)">Update</button>
                            <button class="delete" onclick="deleteIssue(<?php echo $issue['id']; ?>)">Delete</button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
    function updateStatus(id) {
        var status = prompt("Enter new status (pending/in_progress/resolved):");
        if(status) {
            var form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = '<input name="issue_id" value="'+id+'"><input name="status" value="'+status+'"><input name="update_status" value="1">';
            document.body.appendChild(form);
            form.submit();
        }
    }
    
    function deleteIssue(id) {
        if(confirm("Are you sure you want to delete this issue?")) {
            window.location.href = 'admin-dashboard.php?delete=' + id;
        }
    }
    </script>
</body>
</html>