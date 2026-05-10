<?php
session_start();

// Check if user is logged in and has super admin privileges
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

if ($_SESSION['admin_role'] !== 'super_admin') {
    header('Location: admin.php');
    exit;
}

require_once 'config/database.php';

$success_message = '';
$error_message = '';

// Handle user actions
if ($_POST['action'] === 'add_user') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $email = trim($_POST['email']);
    $full_name = trim($_POST['full_name']);
    $role = $_POST['role'];
    
    if ($username && $password && $email) {
        // Check if username already exists
        $existing = getSingleRecord($db, "SELECT id FROM admins WHERE username = ?", [$username]);
        if (!$existing) {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO admins (username, password_hash, email, full_name, role) VALUES (?, ?, ?, ?, ?)";
            if (insertRecord($db, $sql, [$username, $password_hash, $email, $full_name, $role])) {
                $success_message = 'Admin user created successfully';
            } else {
                $error_message = 'Error creating user';
            }
        } else {
            $error_message = 'Username already exists';
        }
    } else {
        $error_message = 'Username, password, and email are required';
    }
}

if ($_POST['action'] === 'update_user') {
    $user_id = $_POST['user_id'];
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $full_name = trim($_POST['full_name']);
    $role = $_POST['role'];
    $status = $_POST['status'];
    
    if ($username && $email) {
        $sql = "UPDATE admins SET username = ?, email = ?, full_name = ?, role = ?, status = ? WHERE id = ?";
        if (executeQuery($db, $sql, [$username, $email, $full_name, $role, $status, $user_id])) {
            $success_message = 'User updated successfully';
        } else {
            $error_message = 'Error updating user';
        }
    }
}

if ($_POST['action'] === 'change_password') {
    $user_id = $_POST['user_id'];
    $new_password = $_POST['new_password'];
    
    if ($new_password && strlen($new_password) >= 6) {
        $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
        $sql = "UPDATE admins SET password_hash = ? WHERE id = ?";
        if (executeQuery($db, $sql, [$password_hash, $user_id])) {
            $success_message = 'Password updated successfully';
        } else {
            $error_message = 'Error updating password';
        }
    } else {
        $error_message = 'Password must be at least 6 characters';
    }
}

if ($_GET['action'] === 'delete_user' && $_GET['id'] != $_SESSION['admin_id']) {
    $user_id = $_GET['id'];
    $sql = "DELETE FROM admins WHERE id = ?";
    if (executeQuery($db, $sql, [$user_id])) {
        $success_message = 'User deleted successfully';
    } else {
        $error_message = 'Error deleting user';
    }
}

// Get all admin users
$users = getMultipleRecords($db, "SELECT * FROM admins ORDER BY created_at DESC");

// Get user for editing
$edit_user = null;
if ($_GET['edit']) {
    $edit_id = $_GET['edit'];
    $edit_user = getSingleRecord($db, "SELECT * FROM admins WHERE id = ?", [$edit_id]);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin User Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 30px; 
            padding: 20px; 
            background: white; 
            border-radius: 8px; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.1); 
        }
        .section { 
            margin-bottom: 30px; 
            padding: 25px; 
            border: 1px solid #ddd; 
            background: white; 
            border-radius: 8px; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.05); 
        }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select { 
            width: 100%; padding: 10px; box-sizing: border-box; border: 1px solid #ddd; border-radius: 4px; 
        }
        .form-row { display: flex; gap: 15px; }
        .form-row .form-group { flex: 1; }
        .btn { padding: 10px 15px; margin: 5px; text-decoration: none; border: none; cursor: pointer; border-radius: 4px; }
        .btn-primary { background: #007cba; color: white; }
        .btn-success { background: #28a745; color: white; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn-warning { background: #ffc107; color: #333; }
        .users-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .users-table th, .users-table td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        .users-table th { background: #f8f9fa; font-weight: bold; }
        .alert { padding: 12px; margin-bottom: 20px; border-radius: 4px; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .status-badge { padding: 3px 8px; border-radius: 12px; font-size: 12px; }
        .status-active { background: #28a745; color: white; }
        .status-inactive { background: #dc3545; color: white; }
        .role-badge { padding: 3px 8px; border-radius: 12px; font-size: 12px; }
        .role-super_admin { background: #ffc107; color: #333; }
        .role-admin { background: #007cba; color: white; }
        .password-section { border-top: 1px solid #eee; padding-top: 20px; margin-top: 20px; }
        @media (max-width: 768px) {
            .form-row { flex-direction: column; }
            .header { flex-direction: column; gap: 15px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>Admin User Management</h1>
                <p>Manage administrator accounts and permissions</p>
            </div>
            <div>
                <a href="admin.php" class="btn btn-primary">Back to Dashboard</a>
                <a href="admin.php?action=logout" class="btn btn-secondary">Logout</a>
            </div>
        </div>

        <?php if ($success_message): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="alert alert-error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <!-- Add/Edit User Form -->
        <div class="section">
            <h2><?php echo $edit_user ? 'Edit Admin User' : 'Add New Admin User'; ?></h2>
            <form method="POST">
                <input type="hidden" name="action" value="<?php echo $edit_user ? 'update_user' : 'add_user'; ?>">
                <?php if ($edit_user): ?>
                    <input type="hidden" name="user_id" value="<?php echo $edit_user['id']; ?>">
                <?php endif; ?>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Username:</label>
                        <input type="text" name="username" 
                               value="<?php echo $edit_user ? htmlspecialchars($edit_user['username']) : ''; ?>" 
                               required <?php echo $edit_user ? 'readonly' : ''; ?>>
                        <?php if ($edit_user): ?>
                            <small style="color: #666;">Username cannot be changed</small>
                        <?php endif; ?>
                    </div>
                    
                    <div class="form-group">
                        <label>Full Name:</label>
                        <input type="text" name="full_name" 
                               value="<?php echo $edit_user ? htmlspecialchars($edit_user['full_name']) : ''; ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Email:</label>
                        <input type="email" name="email" 
                               value="<?php echo $edit_user ? htmlspecialchars($edit_user['email']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label>Role:</label>
                        <select name="role" required>
                            <option value="admin" <?php echo ($edit_user && $edit_user['role'] === 'admin') ? 'selected' : ''; ?>>
                                Admin
                            </option>
                            <option value="super_admin" <?php echo ($edit_user && $edit_user['role'] === 'super_admin') ? 'selected' : ''; ?>>
                                Super Admin
                            </option>
                        </select>
                    </div>
                </div>
                
                <?php if ($edit_user): ?>
                    <div class="form-group">
                        <label>Status:</label>
                        <select name="status" required>
                            <option value="active" <?php echo $edit_user['status'] === 'active' ? 'selected' : ''; ?>>
                                Active
                            </option>
                            <option value="inactive" <?php echo $edit_user['status'] === 'inactive' ? 'selected' : ''; ?>>
                                Inactive
                            </option>
                        </select>
                    </div>
                <?php else: ?>
                    <div class="form-group">
                        <label>Password:</label>
                        <input type="password" name="password" required minlength="6">
                        <small style="color: #666;">Minimum 6 characters</small>
                    </div>
                <?php endif; ?>
                
                <div>
                    <button type="submit" class="btn btn-primary">
                        <?php echo $edit_user ? 'Update User' : 'Create User'; ?>
                    </button>
                    <?php if ($edit_user): ?>
                        <a href="admin_users.php" class="btn btn-secondary">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
            
            <!-- Change Password Section (only when editing) -->
            <?php if ($edit_user): ?>
                <div class="password-section">
                    <h3>Change Password</h3>
                    <form method="POST">
                        <input type="hidden" name="action" value="change_password">
                        <input type="hidden" name="user_id" value="<?php echo $edit_user['id']; ?>">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>New Password:</label>
                                <input type="password" name="new_password" required minlength="6">
                            </div>
                            <div class="form-group" style="display: flex; align-items: end;">
                                <button type="submit" class="btn btn-warning">Change Password</button>
                            </div>
                        </div>
                    </form>
                </div>
            <?php endif; ?>
        </div>

        <!-- Users List -->
        <div class="section">
            <h2>Admin Users (<?php echo count($users); ?> total)</h2>
            <div style="overflow-x: auto;">
                <table class="users-table">
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Last Updated</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr <?php echo $user['id'] == $_SESSION['admin_id'] ? 'style="background: #f0f8ff;"' : ''; ?>>
                                <td>
                                    <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                                    <?php if ($user['id'] == $_SESSION['admin_id']): ?>
                                        <small style="color: #007cba;">(You)</small>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td>
                                    <span class="role-badge role-<?php echo $user['role']; ?>">
                                        <?php echo ucwords(str_replace('_', ' ', $user['role'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge status-<?php echo $user['status']; ?>">
                                        <?php echo ucfirst($user['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                                <td><?php echo date('M d, Y H:i', strtotime($user['updated_at'])); ?></td>
                                <td>
                                    <a href="admin_users.php?edit=<?php echo $user['id']; ?>" 
                                       class="btn btn-primary" style="padding: 5px 8px; font-size: 12px;">
                                        Edit
                                    </a>
                                    
                                    <?php if ($user['id'] != $_SESSION['admin_id']): ?>
                                        <a href="admin_users.php?action=delete_user&id=<?php echo $user['id']; ?>" 
                                           class="btn btn-danger" style="padding: 5px 8px; font-size: 12px;"
                                           onclick="return confirm('Are you sure you want to delete this user?')">
                                            Delete
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- User Statistics -->
        <div class="section">
            <h2>User Statistics</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; text-align: center;">
                    <div style="font-size: 2em; font-weight: bold; color: #007cba;">
                        <?php echo count(array_filter($users, function($u) { return $u['status'] === 'active'; })); ?>
                    </div>
                    <div style="color: #666;">Active Users</div>
                </div>
                
                <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; text-align: center;">
                    <div style="font-size: 2em; font-weight: bold; color: #ffc107;">
                        <?php echo count(array_filter($users, function($u) { return $u['role'] === 'super_admin'; })); ?>
                    </div>
                    <div style="color: #666;">Super Admins</div>
                </div>
                
                <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; text-align: center;">
                    <div style="font-size: 2em; font-weight: bold; color: #28a745;">
                        <?php echo count(array_filter($users, function($u) { return $u['role'] === 'admin'; })); ?>
                    </div>
                    <div style="color: #666;">Regular Admins</div>
                </div>
                
                <div style="background: #f8f9fa; padding: 20px; border-radius: 8px; text-align: center;">
                    <div style="font-size: 2em; font-weight: bold; color: #dc3545;">
                        <?php echo count(array_filter($users, function($u) { return $u['status'] === 'inactive'; })); ?>
                    </div>
                    <div style="color: #666;">Inactive Users</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>