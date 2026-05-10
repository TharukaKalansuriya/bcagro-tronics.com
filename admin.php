<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

require_once 'config/database.php';

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header('Location: login.php');
    exit;
}

// Get current admin info
$admin_id = $_SESSION['admin_id'];
$admin_role = $_SESSION['admin_role'];

// Helper functions for image handling
function saveImageToDatabase($db, $machine_id, $file, $is_primary = false, $sort_order = 0) {
    if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return false;
    }
    
    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    $file_type = $file['type'];
    
    if (!in_array($file_type, $allowed_types)) {
        return false;
    }

    // Check file size (max 20MB)
    if ($file['size'] > 20 * 1024 * 1024) {
        return false;
    }
    
    $image_data = file_get_contents($file['tmp_name']);
    $image_name = $file['name'];
    
    // Convert boolean to integer for database
    $is_primary_int = $is_primary ? 1 : 0;
    
    $sql = "INSERT INTO machine_images (machine_id, image_data, image_type, image_name, is_primary, sort_order) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $db->prepare($sql);
    return $stmt->execute([$machine_id, $image_data, $file_type, $image_name, $is_primary_int, $sort_order]);
}

function getMachineImages($db, $machine_id) {
    $sql = "SELECT id, image_name, is_primary, sort_order FROM machine_images 
            WHERE machine_id = ? ORDER BY is_primary DESC, sort_order ASC";
    $stmt = $db->prepare($sql);
    $stmt->execute([$machine_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function deleteImage($db, $image_id) {
    $sql = "DELETE FROM machine_images WHERE id = ?";
    $stmt = $db->prepare($sql);
    return $stmt->execute([$image_id]);
}

// Load categories and machines
$categories = getMultipleRecords($db, "SELECT * FROM categories ORDER BY sort_order, name");
$machines = getMultipleRecords($db, "
    SELECT m.*, c.name as category_name,
           (SELECT COUNT(*) FROM machine_images mi WHERE mi.machine_id = m.id) as image_count
    FROM machines m 
    LEFT JOIN categories c ON m.category_id = c.id 
    ORDER BY m.created_at DESC
");

$success_message = '';
$error_message = '';

// Handle delete image
if (isset($_GET['action']) && $_GET['action'] === 'delete_image' && isset($_GET['image_id'])) {
    $image_id = (int)$_GET['image_id'];
    if (deleteImage($db, $image_id)) {
        $success_message = 'Image deleted successfully';
    } else {
        $error_message = 'Error deleting image';
    }
}

// Handle category actions
if (isset($_POST['action']) && $_POST['action'] === 'add_category') {
    $name = trim($_POST['category_name'] ?? '');
    $slug = strtolower(str_replace([' ', '_'], '-', preg_replace('/[^A-Za-z0-9\s\-_]/', '', $name)));
    
    if ($name) {
        $existing = getSingleRecord($db, "SELECT id FROM categories WHERE slug = ?", [$slug]);
        if (!$existing) {
            $sql = "INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)";
            if (insertRecord($db, $sql, [$name, $slug, ''])) {
                $success_message = 'Category added successfully';
                $categories = getMultipleRecords($db, "SELECT * FROM categories ORDER BY sort_order, name");
            } else {
                $error_message = 'Error adding category';
            }
        } else {
            $error_message = 'Category already exists';
        }
    }
}

// Handle category deletion
if (isset($_GET['action']) && $_GET['action'] === 'delete_category' && isset($_GET['id'])) {
    $category_id = $_GET['id'];
    
    $machine_count = getSingleRecord($db, "SELECT COUNT(*) as count FROM machines WHERE category_id = ?", [$category_id]);
    if ($machine_count && $machine_count['count'] > 0) {
        $error_message = 'Cannot delete category with existing machines';
    } else {
        $sql = "DELETE FROM categories WHERE id = ?";
        if (executeQuery($db, $sql, [$category_id])) {
            $success_message = 'Category deleted successfully';
            $categories = getMultipleRecords($db, "SELECT * FROM categories ORDER BY sort_order, name");
        } else {
            $error_message = 'Error deleting category';
        }
    }
}

// Handle machine actions
if (isset($_POST['action']) && $_POST['action'] === 'add_machine') {
    $name = trim($_POST['machine_name'] ?? '');
    $slug = strtolower(str_replace([' ', '_'], '-', preg_replace('/[^A-Za-z0-9\s\-_]/', '', $name)));
    $category_id = $_POST['machine_category'] ?? '';
    $description = $_POST['machine_description'] ?? '';
    $price_display = $_POST['machine_price'] ?? '';
    $model_number = $_POST['machine_model'] ?? '';
    
    if ($name && $category_id) {
        // Check if machine slug already exists
        $existing = getSingleRecord($db, "SELECT id FROM machines WHERE slug = ?", [$slug]);
        if ($existing) {
            $slug = $slug . '-' . time();
        }
        
        try {
            $db->beginTransaction();
            
            $sql = "INSERT INTO machines (name, slug, category_id, description, price_display, model_number, status) 
                    VALUES (?, ?, ?, ?, ?, ?, 'active')";
            $stmt = $db->prepare($sql);
            $stmt->execute([$name, $slug, $category_id, $description, $price_display, $model_number]);
            $machine_id = $db->lastInsertId();
            
            // Handle image uploads
            for ($i = 1; $i <= 4; $i++) {
                if (isset($_FILES["machine_image_$i"]) && $_FILES["machine_image_$i"]['error'] === UPLOAD_ERR_OK) {
                    $is_primary = ($i === 1); // First image is primary
                    saveImageToDatabase($db, $machine_id, $_FILES["machine_image_$i"], $is_primary, $i);
                }
            }
            
            $db->commit();
            $success_message = 'Machine added successfully';
            
            // Refresh machines
            $machines = getMultipleRecords($db, "
                SELECT m.*, c.name as category_name,
                       (SELECT COUNT(*) FROM machine_images mi WHERE mi.machine_id = m.id) as image_count
                FROM machines m 
                LEFT JOIN categories c ON m.category_id = c.id 
                ORDER BY m.created_at DESC
            ");
        } catch (Exception $e) {
            $db->rollback();
            $error_message = 'Error adding machine: ' . $e->getMessage();
        }
    } else {
        $error_message = 'Please fill in all required fields';
    }
}

// Handle machine deletion
if (isset($_GET['action']) && $_GET['action'] === 'delete_machine' && isset($_GET['id'])) {
    $machine_id = $_GET['id'];
    
    try {
        $db->beginTransaction();
        
        // Delete images first (foreign key constraint)
        $sql = "DELETE FROM machine_images WHERE machine_id = ?";
        executeQuery($db, $sql, [$machine_id]);
        
        // Delete machine
        $sql = "DELETE FROM machines WHERE id = ?";
        executeQuery($db, $sql, [$machine_id]);
        
        $db->commit();
        $success_message = 'Machine and its images deleted successfully';
        
        // Refresh machines
        $machines = getMultipleRecords($db, "
            SELECT m.*, c.name as category_name,
                   (SELECT COUNT(*) FROM machine_images mi WHERE mi.machine_id = m.id) as image_count
            FROM machines m 
            LEFT JOIN categories c ON m.category_id = c.id 
            ORDER BY m.created_at DESC
        ");
    } catch (Exception $e) {
        $db->rollback();
        $error_message = 'Error deleting machine: ' . $e->getMessage();
    }
}

// Handle machine editing
if (isset($_POST['action']) && $_POST['action'] === 'edit_machine') {
    $machine_id = $_POST['machine_id'] ?? '';
    $name = trim($_POST['machine_name'] ?? '');
    $category_id = $_POST['machine_category'] ?? '';
    $description = $_POST['machine_description'] ?? '';
    $price_display = $_POST['machine_price'] ?? '';
    $model_number = $_POST['machine_model'] ?? '';
    
    if ($name && $category_id && $machine_id) {
        try {
            $db->beginTransaction();
            
            $sql = "UPDATE machines SET 
                    name = ?, category_id = ?, description = ?, 
                    price_display = ?, model_number = ?, updated_at = CURRENT_TIMESTAMP 
                    WHERE id = ?";
            executeQuery($db, $sql, [$name, $category_id, $description, $price_display, $model_number, $machine_id]);
            
            // Handle new image uploads
            $existing_images = getMachineImages($db, $machine_id);
            $existing_count = count($existing_images);
            
            for ($i = 1; $i <= 4; $i++) {
                if (isset($_FILES["machine_image_$i"]) && $_FILES["machine_image_$i"]['error'] === UPLOAD_ERR_OK) {
                    if ($existing_count < 4) {
                        $is_primary = ($existing_count === 0 && $i === 1);
                        saveImageToDatabase($db, $machine_id, $_FILES["machine_image_$i"], $is_primary, $existing_count + $i);
                        $existing_count++;
                    }
                }
            }
            
            $db->commit();
            $success_message = 'Machine updated successfully';
            
            // Refresh machines
            $machines = getMultipleRecords($db, "
                SELECT m.*, c.name as category_name,
                       (SELECT COUNT(*) FROM machine_images mi WHERE mi.machine_id = m.id) as image_count
                FROM machines m 
                LEFT JOIN categories c ON m.category_id = c.id 
                ORDER BY m.created_at DESC
            ");
        } catch (Exception $e) {
            $db->rollback();
            $error_message = 'Error updating machine: ' . $e->getMessage();
        }
    } else {
        $error_message = 'Please fill in all required fields';
    }
}

// Get machine for editing
$edit_machine = null;
$edit_machine_images = [];
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $edit_machine = getSingleRecord($db, "SELECT * FROM machines WHERE id = ?", [$edit_id]);
    if ($edit_machine) {
        $edit_machine_images = getMachineImages($db, $edit_id);
    }
}

// Get recent inquiries
$recent_inquiries = [];
try {
    $recent_inquiries = getMultipleRecords($db, "
        SELECT i.*, m.name as machine_name 
        FROM inquiries i 
        LEFT JOIN machines m ON i.machine_id = m.id 
        ORDER BY i.created_at DESC 
        LIMIT 10
    ");
} catch (Exception $e) {
    $recent_inquiries = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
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
        .admin-info { display: flex; align-items: center; gap: 15px; color: #6c757d; }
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
        .form-group input, .form-group select, .form-group textarea { 
            width: 100%; 
            padding: 12px 16px; 
            box-sizing: border-box; 
            border: 2px solid #e9ecef; 
            border-radius: 8px; 
            font-size: 14px;
            transition: border-color 0.3s ease;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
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
        .btn-tertiary { background: #8b0404ff; color: white; }
        .btn-tertiary:hover { background: #f72b2bff; }
        .btn-success { background: #28a745; color: white; }
        .btn-success:hover { background: #218838; }
        .btn-danger { background: #dc3545; color: white; }
        .btn-danger:hover { background: #c82333; }
        .btn-secondary { background: #6c757d; color: white; }
        .btn-secondary:hover { background: #5a6268; }
        .machines-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .machines-table th, .machines-table td { 
            padding: 15px 12px; 
            border: 1px solid #dee2e6; 
            text-align: left; 
            vertical-align: middle;
        }
        .machines-table th { 
            background: #f8f9fa; 
            font-weight: 600; 
            color: #495057; 
            border-bottom: 2px solid #dee2e6;
        }
        .machines-table tbody tr:hover { background: #f8f9fa; }
        .machines-table img { width: 80px; height: 60px; object-fit: cover; border-radius: 6px; }
        .category-list { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 20px; }
        .category-item { 
            background: #f8f9fa; 
            padding: 10px 15px; 
            border-radius: 8px; 
            display: flex; 
            align-items: center; 
            gap: 12px; 
            border: 2px solid #e9ecef;
            transition: all 0.3s ease;
        }
        .category-item:hover { border-color: #007cba; }
        .alert { padding: 15px; margin-bottom: 25px; border-radius: 8px; font-weight: 500; }
        .alert-success { background: #d4edda; color: #155724; border: 2px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 2px solid #f5c6cb; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 25px; margin-bottom: 40px; }
        .stat-card { 
            background: white; 
            padding: 25px; 
            border-radius: 12px; 
            text-align: center; 
            box-shadow: 0 4px 6px rgba(0,0,0,0.1); 
            border: 1px solid #e9ecef;
            transition: transform 0.3s ease;
        }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-number { font-size: 2.5em; font-weight: bold; color: #007cba; margin-bottom: 5px; }
        .stat-label { color: #6c757d; font-weight: 500; }
        .status-badge { 
            padding: 4px 12px; 
            border-radius: 20px; 
            font-size: 12px; 
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-active { background: #d4edda; color: #155724; }
        .status-inactive { background: #f8d7da; color: #721c24; }
        .status-new { background: #fff3cd; color: #856404; }
        .empty-state { 
            text-align: center; 
            padding: 40px; 
            color: #6c757d; 
            font-style: italic;
        }
        .image-upload-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-top: 10px; }
        .image-upload-item { 
            border: 2px dashed #dee2e6; 
            border-radius: 8px; 
            padding: 20px; 
            text-align: center; 
            transition: border-color 0.3s ease;
        }
        .image-upload-item:hover { border-color: #007cba; }
        .image-upload-item input[type="file"] { 
            width: 100%; 
            padding: 10px; 
            border: 1px solid #dee2e6; 
            border-radius: 4px; 
        }
        .existing-images { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); 
            gap: 15px; 
            margin-top: 15px; 
        }
        .existing-image-item { 
            border: 1px solid #dee2e6; 
            border-radius: 8px; 
            padding: 10px; 
            text-align: center; 
        }
        .existing-image-item img { 
            width: 100%; 
            height: 80px; 
            object-fit: cover; 
            border-radius: 4px; 
            margin-bottom: 8px; 
        }
        @media (max-width: 768px) {
            .form-row { flex-direction: column; }
            .header { flex-direction: column; gap: 15px; text-align: center; }
            .stats-grid { grid-template-columns: 1fr 1fr; }
            .container { margin: 10px; }
            body { margin: 0; }
            .image-upload-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div>
                <h1>Admin Dashboard</h1>
                <div class="admin-info">
                    <span>Welcome, <?php echo htmlspecialchars($_SESSION['admin_name'] ?? $_SESSION['admin_username']); ?></span>
                    <span class="status-badge status-active">
                        <?php echo ucfirst($_SESSION['admin_role']); ?>
                    </span>
                </div>
            </div>
            <div>
                <a href="edit_admin.php" class="btn btn-tertiary">Edit Admins</a>
                <a href="machines.php" class="btn btn-primary">View Website</a>
                <a href="admin.php?action=logout" class="btn btn-secondary">Logout</a>
            </div>
        </div>

        <?php if ($success_message): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success_message); ?></div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($categories); ?></div>
                <div class="stat-label">Categories</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count($machines); ?></div>
                <div class="stat-label">Total Machines</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo count(array_filter($machines, function($m) { return ($m['status'] ?? 'active') === 'active'; })); ?></div>
                <div class="stat-label">Active Machines</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo array_sum(array_column($machines, 'image_count')); ?></div>
                <div class="stat-label">Total Images</div>
            </div>
        </div>

        <!-- Categories Management -->
        <div class="section">
            <h2>Manage Categories</h2>
            <form method="POST">
                <input type="hidden" name="action" value="add_category">
                <div class="form-row">
                    <div class="form-group" style="flex: 2;">
                        <input type="text" name="category_name" placeholder="Enter category name" required>
                    </div>
                    <div class="form-group" style="flex: 0; min-width: 120px;">
                        <button type="submit" class="btn btn-success" style="width: 100%; margin: 0;">Add Category</button>
                    </div>
                </div>
            </form>
            
            <?php if (!empty($categories)): ?>
                <div class="category-list">
                    <?php foreach ($categories as $category): ?>
                        <div class="category-item">
                            <span><strong><?php echo htmlspecialchars($category['name']); ?></strong></span>
                            <small style="color: #6c757d;">(<?php echo htmlspecialchars($category['slug']); ?>)</small>
                            <a href="admin.php?action=delete_category&id=<?php echo $category['id']; ?>" 
                               class="btn btn-danger" style="padding: 4px 8px; font-size: 12px; margin: 0;"
                               onclick="return confirm('Delete this category? Make sure no machines are using it.')">Delete</a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">No categories yet. Add your first category above.</div>
            <?php endif; ?>
        </div>

        <!-- Add/Edit Machine Form -->
        <div class="section">
            <h2><?php echo $edit_machine ? 'Edit Machine' : 'Add New Machine'; ?></h2>
            
            <?php if (empty($categories)): ?>
                <div class="alert alert-error">Please create at least one category before adding machines.</div>
            <?php else: ?>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="<?php echo $edit_machine ? 'edit_machine' : 'add_machine'; ?>">
                    <?php if ($edit_machine): ?>
                        <input type="hidden" name="machine_id" value="<?php echo $edit_machine['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Machine Name *:</label>
                            <input type="text" name="machine_name" 
                                   value="<?php echo $edit_machine ? htmlspecialchars($edit_machine['name']) : ''; ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Model Number:</label>
                            <input type="text" name="machine_model" 
                                   value="<?php echo $edit_machine ? htmlspecialchars($edit_machine['model_number'] ?? '') : ''; ?>">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Category *:</label>
                            <select name="machine_category" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?php echo $category['id']; ?>" 
                                            <?php echo ($edit_machine && $edit_machine['category_id'] == $category['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($category['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label>Price Display *:</label>
                            <input type="text" name="machine_price" 
                                   value="<?php echo $edit_machine ? htmlspecialchars($edit_machine['price_display'] ?? '') : ''; ?>" 
                                   placeholder="e.g. $15,000 or Contact for Price" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Description *:</label>
                        <textarea name="machine_description" rows="5" required placeholder="Enter machine description..."><?php echo $edit_machine ? htmlspecialchars($edit_machine['description'] ?? '') : ''; ?></textarea>
                    </div>

                    <!-- Existing Images (for edit mode) -->
                    <?php if ($edit_machine && !empty($edit_machine_images)): ?>
                        <div class="form-group">
                            <label>Current Images:</label>
                            <div class="existing-images">
                                <?php foreach ($edit_machine_images as $img): ?>
                                    <div class="existing-image-item">
                                        <img src="image_handler.php?id=<?php echo $img['id']; ?>" alt="Machine image">
                                        <div>
                                            <?php if ($img['is_primary']): ?>
                                                <span class="status-badge status-active" style="font-size: 10px;">Primary</span>
                                            <?php endif; ?>
                                            <br>
                                            <a href="admin.php?action=delete_image&image_id=<?php echo $img['id']; ?>&edit=<?php echo $edit_machine['id']; ?>" 
                                               class="btn btn-danger" style="padding: 4px 8px; font-size: 11px; margin-top: 5px;"
                                               onclick="return confirm('Delete this image?')">Delete</a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Image Upload Section -->
                    <div class="form-group">
                        <label>
                            <?php echo $edit_machine ? 'Add New Images:' : 'Machine Images:'; ?>
                            <small style="color: #6c757d; font-weight: normal;">
                                (Upload up to <?php echo $edit_machine ? (4 - count($edit_machine_images)) : 4; ?> images. Max 5MB each. JPG, PNG, GIF, WebP supported.)
                                <?php if (!$edit_machine): ?><br>First image will be set as primary image.<?php endif; ?>
                            </small>
                        </label>
                        <div class="image-upload-grid">
                            <?php 
                            $max_uploads = $edit_machine ? (4 - count($edit_machine_images)) : 4;
                            for ($i = 1; $i <= $max_uploads; $i++): 
                            ?>
                                <div class="image-upload-item">
                                    <label style="font-weight: normal; margin-bottom: 10px;">
                                        Image <?php echo $i; ?>
                                        <?php if (!$edit_machine && $i === 1): ?>
                                            <span style="color: #007cba;">(Primary)</span>
                                        <?php endif; ?>
                                    </label>
                                    <input type="file" name="machine_image_<?php echo $i; ?>" 
                                           accept="image/jpeg,image/jpg,image/png,image/gif,image/webp">
                                </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                    
                    <div>
                        <button type="submit" class="btn btn-primary">
                            <?php echo $edit_machine ? 'Update Machine' : 'Add Machine'; ?>
                        </button>
                        <?php if ($edit_machine): ?>
                            <a href="admin.php" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            <?php endif; ?>
        </div>

        <!-- Machines List -->
        <div class="section">
            <h2>Manage Machines (<?php echo count($machines); ?> total)</h2>
            
            <?php if (!empty($machines)): ?>
                <div style="overflow-x: auto;">
                    <table class="machines-table">
                        <thead>
                            <tr>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Model</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Images</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($machines as $machine): ?>
                                <tr>
                                    <td>
                                        <?php if ($machine['image_count'] > 0): ?>
                                            <img src="image_handler.php?machine_id=<?php echo $machine['id']; ?>" alt="Machine image">
                                        <?php else: ?>
                                            <div style="width: 80px; height: 60px; background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 11px; color: #6c757d;">No Image</div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($machine['name']); ?></strong>
                                        <br><small style="color: #6c757d;"><?php echo htmlspecialchars($machine['slug']); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($machine['model_number'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($machine['category_name'] ?? 'Uncategorized'); ?></td>
                                    <td><?php echo htmlspecialchars($machine['price_display'] ?? 'N/A'); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $machine['image_count'] > 0 ? 'active' : 'inactive'; ?>">
                                            <?php echo $machine['image_count']; ?> images
                                        </span>
                                    </td>
                                    <td>
                                        <span class="status-badge status-<?php echo $machine['status'] ?? 'active'; ?>">
                                            <?php echo ucfirst($machine['status'] ?? 'active'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="admin.php?edit=<?php echo $machine['id']; ?>" class="btn btn-primary" style="padding: 6px 12px; font-size: 12px;">Edit</a>
                                        <a href="admin.php?action=delete_machine&id=<?php echo $machine['id']; ?>" 
                                           class="btn btn-danger" style="padding: 6px 12px; font-size: 12px;"
                                           onclick="return confirm('Are you sure you want to delete this machine and all its images?')">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">No machines yet. Add your first machine above.</div>
            <?php endif; ?>
        </div>

        <!-- Recent Inquiries -->
        <?php if (!empty($recent_inquiries)): ?>
        <div class="section">
            <h2>Recent Inquiries</h2>
            <div style="overflow-x: auto;">
                <table class="machines-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Machine</th>
                            <th>Type</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_inquiries as $inquiry): ?>
                            <tr>
                                <td><?php echo date('M d, Y', strtotime($inquiry['created_at'])); ?></td>
                                <td><?php echo htmlspecialchars($inquiry['name']); ?></td>
                                <td><?php echo htmlspecialchars($inquiry['email']); ?></td>
                                <td><?php echo htmlspecialchars($inquiry['machine_name'] ?? 'General'); ?></td>
                                <td><?php echo ucfirst($inquiry['inquiry_type'] ?? 'inquiry'); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $inquiry['status'] ?? 'new'; ?>">
                                        <?php echo ucfirst($inquiry['status'] ?? 'new'); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <script>
        // Add some client-side validation for image uploads
        document.addEventListener('DOMContentLoaded', function() {
            const fileInputs = document.querySelectorAll('input[type="file"]');
            
            fileInputs.forEach(input => {
                input.addEventListener('change', function() {
                    const file = this.files[0];
                    if (file) {
                        // Check file size (5MB limit)
                        if (file.size > 5 * 1024 * 1024) {
                            alert('File size must be less than 5MB');
                            this.value = '';
                            return;
                        }
                        
                        // Check file type
                        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                        if (!allowedTypes.includes(file.type)) {
                            alert('Please select a valid image file (JPG, PNG, GIF, WebP)');
                            this.value = '';
                            return;
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>