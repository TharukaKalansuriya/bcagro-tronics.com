<?php
session_start();

// Check if user is logged in and is super admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Only super admins can manage other admins
if ($_SESSION['admin_role'] !== 'super_admin') {
    die('<h1>Access Denied</h1><p>Only Super Admins can manage admin accounts.</p><a href="admin.php">Go Back to Dashboard</a>');
}

require_once 'config/database.php';

$success_message = '';
$error_message = '';

// Handle admin actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Create new admin
    if (isset($_POST['action']) && $_POST['action'] === 'create_admin') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $email = trim($_POST['email'] ?? '');
        $full_name = trim($_POST['full_name'] ?? '');
        $role = $_POST['role'] ?? 'admin';
        $status = $_POST['status'] ?? 'active';
        
        if ($username && $password) {
            try {
                // Check if username already exists
                $existing = getSingleRecord($db, "SELECT id FROM admins WHERE username = ?", [$username]);
                
                if ($existing) {
                    $error_message = "Username '$username' already exists!";
                } else {
                    // Hash the password
                    $password_hash = password_hash($password, PASSWORD_DEFAULT);
                    
                    // Insert new admin
                    $sql = "INSERT INTO admins (username, password_hash, email, full_name, role, status) VALUES (?, ?, ?, ?, ?, ?)";
                    $admin_id = insertRecord($db, $sql, [$username, $password_hash, $email, $full_name, $role, $status]);
                    
                    if ($admin_id) {
                        $success_message = "Admin user '$username' created successfully!";
                    } else {
                        $error_message = 'Error creating admin user!';
                    }
                }
            } catch (Exception $e) {
                $error_message = 'Error: ' . $e->getMessage();
            }
        } else {
            $error_message = 'Username and password are required!';
        }
    }
    
    // Update existing admin
    if (isset($_POST['action']) && $_POST['action'] === 'update_admin') {
        $admin_id = $_POST['admin_id'] ?? '';
        $username = trim($_POST['username'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $full_name = trim($_POST['full_name'] ?? '');
        $role = $_POST['role'] ?? 'admin';
        $status = $_POST['status'] ?? 'active';
        $new_password = $_POST['new_password'] ?? '';
        
        if ($admin_id && $username) {
            try {
                // Don't allow user to change their own role to non-super_admin
                if ($admin_id == $_SESSION['admin_id'] && $role !== 'super_admin') {
                    $error_message = 'You cannot remove super_admin role from your own account!';
                } else {
                    // Check if username exists for other users
                    $existing = getSingleRecord($db, "SELECT id FROM admins WHERE username = ? AND id != ?", [$username, $admin_id]);
                    
                    if ($existing) {
                        $error_message = "Username '$username' is already taken by another user!";
                    } else {
                        // Update admin (with or without password change)
                        if ($new_password) {
                            $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
                            $sql = "UPDATE admins SET username = ?, email = ?, full_name = ?, role = ?, status = ?, password_hash = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
                            $params = [$username, $email, $full_name, $role, $status, $password_hash, $admin_id];
                        } else {
                            $sql = "UPDATE admins SET username = ?, email = ?, full_name = ?, role = ?, status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
                            $params = [$username, $email, $full_name, $role, $status, $admin_id];
                        }
                        
                        if (executeQuery($db, $sql, $params)) {
                            $success_message = "Admin user updated successfully!";
                            
                            // Update session if user updated their own info
                            if ($admin_id == $_SESSION['admin_id']) {
                                $_SESSION['admin_username'] = $username;
                                $_SESSION['admin_name'] = $full_name;
                                $_SESSION['admin_role'] = $role;
                            }
                        } else {
                            $error_message = 'Error updating admin user!';
                        }
                    }
                }
            } catch (Exception $e) {
                $error_message = 'Error: ' . $e->getMessage();
            }
        } else {
            $error_message = 'Admin ID and username are required!';
        }
    }
}

// Handle delete admin
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $delete_id = $_GET['id'];
    
    // Don't allow user to delete their own account
    if ($delete_id == $_SESSION['admin_id']) {
        $error_message = 'You cannot delete your own account!';
    } else {
        try {
            $sql = "DELETE FROM admins WHERE id = ?";
            if (executeQuery($db, $sql, [$delete_id])) {
                $success_message = 'Admin user deleted successfully!';
            } else {
                $error_message = 'Error deleting admin user!';
            }
        } catch (Exception $e) {
            $error_message = 'Error: ' . $e->getMessage();
        }
    }
}

// Get admin for editing
$edit_admin = null;
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $edit_admin = getSingleRecord($db, "SELECT * FROM admins WHERE id = ?", [$edit_id]);
}

// Load all admins
$admins = getMultipleRecords($db, "SELECT id, username, email, full_name, role, status, created_at, updated_at FROM admins ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Admins - Machine Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 20px; background: #f8f9fa; }
        .container { max-width: 1400px; margin: 0 auto; }
        .header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 30px; 
            padding: 25px; 
            background: white; 
            border-radius: 12px; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.1); 
        }
        .section { 
            margin-bottom: 30px; 
            padding: 30px; 
            border: 1px solid #dee2e6; 
            background: white; 
            border-radius: 12px; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.05); 
        }
        .section h2 { margin-bottom: 20px; color: #495057; border-bottom: 2px solid #e9ecef; padding-bottom: 10px; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #495057; }
        .form-group input, .form-group select { 
            width: 100%; 
            padding: 12px 16px; 
            box-sizing: border-box; 
            border: 2px solid #e9ecef; 
            border-radius: 8px; 
            font-size: 14px;
            transition: border-color 0.3s ease;
        }
        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: #007cba;
            box-shadow: 0 0 0 3px rgba(0, 124, 186, 0.1);
        }
        .form-row { display: flex; gap: 20px; }
        .form-row .form-group { flex: 1; }
        .btn { 
            padding: 12px 20px; 
            margin: 5px; 
            text-decoration: none; 
            border: none; 
            cursor: pointer; 
            border-radius: 6px; 
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            display: inline-block;
        }
        .btn:hover { transform: translateY(-1px); }
        .btn-primary { background: #007cba; color: white; }
        .btn-primary:hover { background: #006ba1; }
        .btn-success { background: #28a745; color: white; }
        .btn-success:hover { background: #218838; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-danger:hover { background: #c82333; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn-secondary:hover { background: #5a6268; }
        .btn-warning { background: #ffc107; color: #212529; }
        .btn-warning:hover { background: #e0a800; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table th, .table td { 
            padding: 15px 12px; 
            border: 1px solid #dee2e6; 
            text-align: left; 
            vertical-align: middle;
        }
        .table th { 
            background: #f8f9fa; 
            font-weight: 600; 
            color: #495057; 
            border-bottom: 2px solid #dee2e6;
        }
        .table tbody tr:hover { background: #f8f9fa; }
        .alert { padding: 15px; margin-bottom: 25px; border-radius: 8px; font-weight: 500; }
        .alert-success { background: #d4edda; color: #155724; border: 2px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 2px solid #f5c6cb; }
        .status-badge { 
            padding: 4px 12px; 
            border-radius: 20px; 
            font-size: 12px; 
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-active { background: #d4edda; color: #155724; }
        .status-inactive { background: #f8d7da; color: #721c24; }
        .role-badge { 
            padding: 4px 12px; 
            border-radius: 20px; 
            font-size: 12px; 
            font-weight: 600;
        }
        .role-super_admin { background: #ffeaa7; color: #2d3436; }
        .role-admin { background: #74b9ff; color: white; }
        .current-user { background: #fff3cd !important; }
        @media (max-width: 768px) {
            .form-row { flex-direction: column; }
            .header { flex-direction: column; gap: 15px; text-align: center; }
            .container { margin: 10px; }
            body { margin: 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>Manage Admin Users</h1>
                <p>Add, edit, or remove admin accounts</p>
            </div>
            <div>
                <a href="admin.php" class="btn btn-primary">Back to Dashboard</a>
                <a href="admin.php?action=logout" class="btn btn-secondary">Logout</a>
            </div>
        </div>

        <?php if ($success_message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <!-- Add/Edit Admin Form -->
        <div class="section">
            <h2><?php echo $edit_admin ? 'Edit Admin User' : 'Add New Admin User'; ?></h2>
            
            <form method="POST">
                <input type="hidden" name="action" value="<?php echo $edit_admin ? 'update_admin' : 'create_admin'; ?>">
                <?php if ($edit_admin): ?>
                    <input type="hidden" name="admin_id" value="<?php echo $edit_admin['id']; ?>">
                <?php endif; ?>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Username *:</label>
                        <input type="text" name="username" 
                               value="<?php echo $edit_admin ? htmlspecialchars($edit_admin['username']) : ''; ?>" 
                               required maxlength="50">
                    </div>
                    
                    <div class="form-group">
                        <label>Email:</label>
                        <input type="email" name="email" 
                               value="<?php echo $edit_admin ? htmlspecialchars($edit_admin['email'] ?? '') : ''; ?>" 
                               maxlength="100">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Full Name:</label>
                        <input type="text" name="full_name" 
                               value="<?php echo $edit_admin ? htmlspecialchars($edit_admin['full_name'] ?? '') : ''; ?>" 
                               maxlength="100">
                    </div>
                    
                    <div class="form-group">
                        <label>Role:</label>
                        <select name="role" required>
                            <option value="admin" <?php echo ($edit_admin && $edit_admin['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
                            <option value="super_admin" <?php echo ($edit_admin && $edit_admin['role'] === 'super_admin') ? 'selected' : ''; ?>>Super Admin</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label><?php echo $edit_admin ? 'New Password (leave blank to keep current):' : 'Password *:'; ?></label>
                        <input type="password" name="<?php echo $edit_admin ? 'new_password' : 'password'; ?>" 
                               <?php echo $edit_admin ? '' : 'required'; ?> 
                               minlength="6" maxlength="255">
                    </div>
                    
                    <div class="form-group">
                        <label>Status:</label>
                        <select name="status" required>
                            <option value="active" <?php echo ($edit_admin && $edit_admin['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo ($edit_admin && $edit_admin['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                </div>
                
                <div>
                    <button type="submit" class="btn btn-success">
                        <?php echo $edit_admin ? 'Update Admin' : 'Create Admin'; ?>
                    </button>
                    <?php if ($edit_admin): ?>
                        <a href="edit_admin.php" class="btn btn-secondary">Cancel</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Admins List -->
        <div class="section">
            <h2>Admin Users (<?php echo count($admins); ?> total)</h2>
            
            <?php if (!empty($admins)): ?>
                <div style="overflow-x: auto;">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Full Name</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Last Updated</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($admins as $admin): ?>
                                <tr <?php echo ($admin['id'] == $_SESSION['admin_id']) ? 'class="current-user"' : ''; ?>>
                                    <td><?php echo $admin['id']; ?></td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($admin['username']); ?></strong>
                                        <?php if ($admin['id'] == $_SESSION['admin_id']): ?>
                                            <br><small style="color: #007cba; font-weight: 600;">(You)</small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($admin['email'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($admin['full_name'] ?? 'N/A'); ?></td>
                                    <td>
                                        <span class="role-badge role-<?php echo $admin['role']; ?>">
                                            <?php echo str_replace('_', ' ', ucfirst($admin['role'])); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status-badge status-<?php echo $admin['status']; ?>">
                                            <?php echo ucfirst($admin['status']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($admin['created_at'])); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($admin['updated_at'])); ?></td>
                                    <td>
                                        <a href="edit_admin.php?edit=<?php echo $admin['id']; ?>" 
                                           class="btn btn-warning" style="padding: 6px 12px; font-size: 12px;">Edit</a>
                                        
                                        <?php if ($admin['id'] != $_SESSION['admin_id']): ?>
                                            <a href="edit_admin.php?action=delete&id=<?php echo $admin['id']; ?>" 
                                               class="btn btn-danger" style="padding: 6px 12px; font-size: 12px;"
                                               onclick="return confirm('Are you sure you want to delete admin user: <?php echo htmlspecialchars($admin['username']); ?>?')">Delete</a>
                                        <?php else: ?>
                                            <span style="font-size: 12px; color: #6c757d; font-style: italic;">Current User</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 40px; color: #6c757d; font-style: italic;">
                    No admin users found.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Auto-focus username field when adding new admin
        <?php if (!$edit_admin): ?>
        document.querySelector('input[name="username"]').focus();
        <?php endif; ?>
        
        // Confirm before changing own role from super_admin
        document.querySelector('select[name="role"]').addEventListener('change', function() {
            <?php if ($edit_admin && $edit_admin['id'] == $_SESSION['admin_id']): ?>
            if (this.value !== 'super_admin') {
                if (!confirm('Warning: You are changing your own role from Super Admin. You will lose access to this admin management page after saving. Continue?')) {
                    this.value = 'super_admin';
                }
            }
            <?php endif; ?>
        });
    </script>
</body>
</html>