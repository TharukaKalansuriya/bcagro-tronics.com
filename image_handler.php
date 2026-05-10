<?php
// image_handler.php
require_once 'config/database.php';

// Get image by ID
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $image_id = (int)$_GET['id'];
    
    $sql = "SELECT image_data, image_type FROM machine_images WHERE id = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$image_id]);
    $image = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($image) {
        header('Content-Type: ' . $image['image_type']);
        header('Content-Length: ' . strlen($image['image_data']));
        header('Cache-Control: public, max-age=86400'); // Cache for 1 day
        echo $image['image_data'];
    } else {
        // Return placeholder image
        header('Content-Type: image/svg+xml');
        echo '<svg xmlns="http://www.w3.org/2000/svg" width="200" height="150"><rect width="100%" height="100%" fill="#f8f9fa"/><text x="50%" y="50%" text-anchor="middle" dy=".3em" fill="#6c757d">No Image</text></svg>';
    }
    exit;
}

// Get primary image for machine
if (isset($_GET['machine_id']) && is_numeric($_GET['machine_id'])) {
    $machine_id = (int)$_GET['machine_id'];
    
    $sql = "SELECT image_data, image_type FROM machine_images 
            WHERE machine_id = ? 
            ORDER BY is_primary DESC, sort_order ASC, id ASC 
            LIMIT 1";
    $stmt = $db->prepare($sql);
    $stmt->execute([$machine_id]);
    $image = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($image) {
        header('Content-Type: ' . $image['image_type']);
        header('Content-Length: ' . strlen($image['image_data']));
        header('Cache-Control: public, max-age=86400'); // Cache for 1 day
        echo $image['image_data'];
    } else {
        // Return placeholder image
        header('Content-Type: image/svg+xml');
        echo '<svg xmlns="http://www.w3.org/2000/svg" width="200" height="150"><rect width="100%" height="100%" fill="#f8f9fa"/><text x="50%" y="50%" text-anchor="middle" dy=".3em" fill="#6c757d">No Image</text></svg>';
    }
    exit;
}

// Invalid request
http_response_code(404);
echo 'Image not found';
?>