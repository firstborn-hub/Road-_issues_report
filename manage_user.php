<?php
require_once 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: sign_in.php");
    exit();
}

if(isset($_GET['delete_user'])) {
    $conn->query("DELETE FROM users WHERE id=" . intval($_GET['delete_user']));
    header("Location: manage_user.php");
}

if(isset($_POST['update_role'])) {
    $conn->query("UPDATE users SET role='{$_POST['role']}' WHERE id={$_POST['user_id']}");
    header("Location: manage_user.php");
}

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$users = $conn->query("SELECT * FROM users WHERE name LIKE '%$search%' OR email LIKE '%$search%'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users - SRIRMS</title>
    <link rel="stylesheet" href="manage-users.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>User Management</h1>
            <form method="GET" style="display: flex; gap: 10px;">
                <input type="text" name="search" placeholder="Search User..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" style="padding: 12px; background: #00e5ff; border: none; border-radius: 10px;">Search</button>
            </form>
        </div>
        
        <table>
            <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                <?php while($user = $users->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $user['id']; ?></td>
                    <td><?php echo htmlspecialchars($user['name']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><span class="<?php echo $user['role']; ?>"><?php echo ucfirst($user['role']); ?></span></td>
                    <td><span class="active">Active</span></td>
                    <td>
                        <button class="edit" onclick="editUser(<?php echo $user['id']; ?>, '<?php echo $user['role']; ?>')">Edit</button>
                        <button class="delete" onclick="deleteUser(<?php echo $user['id']; ?>)">Delete</button>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    
    <script>
    function editUser(id, currentRole) {
        var newRole = prompt("Enter new role (admin/officer/citizen):", currentRole);
        if(newRole && ['admin','officer','citizen'].includes(newRole)) {
            var form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = '<input name="user_id" value="'+id+'"><input name="role" value="'+newRole+'"><input name="update_role" value="1">';
            document.body.appendChild(form);
            form.submit();
        }
    }
    
    function deleteUser(id) {
        if(confirm("Are you sure you want to delete this user?")) {
            window.location.href = 'manage_user.php?delete_user=' + id;
        }
    }
    </script>
</body>
</html>