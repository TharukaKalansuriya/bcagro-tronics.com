

<?php
require_once 'config/database.php';

// CHANGE THESE VALUES TO YOUR DESIRED ADMIN CREDENTIALS
$admin_data = [
    'username' => 'admin',
    'password' => 'admin123',  // This will be hashed
    'email' => 'admin@example.com',
    'full_name' => 'System Administrator',
    'role' => 'super_admin'
];

try {
    // Check if admin already exists
    $check_sql = "SELECT COUNT(*) as count FROM admins WHERE username = ?";
    $result = getSingleRecord($db, $check_sql, [$admin_data['username']]);
    
    if ($result && $result['count'] > 0) {
        echo "Admin user '" . $admin_data['username'] . "' already exists!";
    } else {
        // Hash the password
        $password_hash = password_hash($admin_data['password'], PASSWORD_DEFAULT);
        
        // Insert admin user
        $sql = "INSERT INTO admins (username, password_hash, email, full_name, role, status) 
                VALUES (?, ?, ?, ?, ?, 'active')";
        
        $admin_id = insertRecord($db, $sql, [
            $admin_data['username'],
            $password_hash,
            $admin_data['email'],
            $admin_data['full_name'],
            $admin_data['role']
        ]);
        
        if ($admin_id) {
            echo "<h2>Admin Created Successfully!</h2>";
            echo "<p><strong>Username:</strong> " . $admin_data['username'] . "</p>";
            echo "<p><strong>Password:</strong> " . $admin_data['password'] . "</p>";
            echo "<p><strong>Role:</strong> " . $admin_data['role'] . "</p>";
            echo "<p><strong>Admin ID:</strong> " . $admin_id . "</p>";
            echo "<hr>";
            echo "<p style='color: red;'><strong>IMPORTANT:</strong> Delete this create_admin.php file after use for security!</p>";
            echo "<p><a href='login.php'>Go to Login Page</a></p>";
        } else {
            echo "Error creating admin user!";
        }
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
*/


// ==========================================
// 3. PASSWORD RESET UTILITY (Optional)
// ==========================================
/*
If you need to reset a password, create reset_password.php:

<?php
require_once 'config/database.php';

// CHANGE THESE VALUES
$username = 'admin';  // Username to reset
$new_password = 'newpassword123';  // New password

try {
    $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
    
    $sql = "UPDATE admins SET password_hash = ?, updated_at = CURRENT_TIMESTAMP WHERE username = ?";
    $result = executeQuery($db, $sql, [$password_hash, $username]);
    
    if ($result) {
        echo "Password updated successfully for user: " . $username;
        echo "<br>New password: " . $new_password;
        echo "<br><a href='login.php'>Go to Login</a>";
    } else {
        echo "Error updating password or user not found!";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
*/
?>