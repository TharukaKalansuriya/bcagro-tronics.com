<?php
session_start();

require_once 'config/database.php';

$machine_id = $_GET['id'] ?? 0;
$machine = null;

if ($machine_id) {
    // Get machine details with category information
    $machine_sql = "
    SELECT m.*, c.name as category_name, c.slug as category_slug,
           (SELECT COUNT(*) FROM machine_images mi WHERE mi.machine_id = m.id) as image_count
    FROM machines m 
    LEFT JOIN categories c ON m.category_id = c.id 
    WHERE m.id = ? AND m.status = 'active'
    ";
    $machine = getSingleRecord($db, $machine_sql, [$machine_id]);
}

if (!$machine) {
    header('Location: machines.php');
    exit;
}

// Get machine images - moved after machine validation
$machine_images = [];
if ($machine) {
    $machine_images = getMultipleRecords($db, "
        SELECT id, image_name, is_primary, sort_order 
        FROM machine_images 
        WHERE machine_id = ? 
        ORDER BY is_primary DESC, sort_order ASC, id ASC
    ", [$machine_id]);
}

// Get machine features
$features = getMultipleRecords($db, "
    SELECT * FROM machine_features 
    WHERE machine_id = ? 
    ORDER BY sort_order, feature_name
", [$machine_id]);

// Get related machines (same category, excluding current)
$related_machines = getMultipleRecords($db, "
    SELECT m.*, c.name as category_name,
           (SELECT mi.id FROM machine_images mi WHERE mi.machine_id = m.id ORDER BY mi.is_primary DESC, mi.sort_order ASC LIMIT 1) as primary_image_id
    FROM machines m 
    LEFT JOIN categories c ON m.category_id = c.id 
    WHERE m.category_id = ? AND m.id != ? AND m.status = 'active' 
    ORDER BY m.is_featured DESC, m.sort_order, RAND() 
    LIMIT 3
", [$machine['category_id'], $machine_id]);

// Handle quote request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['action'] === 'request_quote') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if ($name && $email) {
        $inquiry_sql = "INSERT INTO inquiries (machine_id, name, email, phone, company, message, inquiry_type) 
                       VALUES (?, ?, ?, ?, ?, ?, 'quote')";
        if (insertRecord($db, $inquiry_sql, [$machine_id, $name, $email, $phone, $company, $message])) {
            $quote_success = true;
        } else {
            $quote_error = 'Error submitting request. Please try again.';
        }
    } else {
        $quote_error = 'Name and email are required.';
    }
}

include 'header.php';

// Debug information (remove in production)
if (isset($_GET['debug'])) {
    echo "<div style='background: #f0f0f0; padding: 10px; margin: 10px; border: 1px solid #ccc;'>";
    echo "<h4>Debug Info:</h4>";
    echo "Machine ID: " . $machine_id . "<br>";
    echo "Machine found: " . ($machine ? 'Yes' : 'No') . "<br>";
    echo "Images found: " . count($machine_images) . "<br>";
    if (!empty($machine_images)) {
        echo "Image IDs: ";
        foreach ($machine_images as $img) {
            echo $img['id'] . " ";
        }
        echo "<br>";
    }
    echo "Image handler URL test: <a href='image_handler.php?id=" . ($machine_images[0]['id'] ?? 'none') . "'>Test Image</a><br>";
    echo "</div>";
}
?>

<div class="product-container">
    <!-- Breadcrumb -->
    <nav class="breadcrumb">
        <a href="machines.php">Machines</a>
        <span>›</span>
        <a href="machines.php?category=<?php echo urlencode($machine['category_slug']); ?>">
            <?php echo htmlspecialchars($machine['category_name']); ?>
        </a>
        <span>›</span>
        <span><?php echo htmlspecialchars($machine['name']); ?></span>
    </nav>

    <div class="product-card">
        <div class="product-image-section">
            <div class="main-image">
                <?php if (!empty($machine_images)): ?>
                    <img src="image_handler.php?id=<?php echo $machine_images[0]['id']; ?>" 
                         alt="<?php echo htmlspecialchars($machine['name']); ?>"
                         id="mainImage"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="no-image-placeholder" style="display: none;">
                        <div class="no-image-text">Image Failed to Load</div>
                    </div>
                <?php else: ?>
                    <div class="no-image-placeholder">
                        <div class="no-image-text">No Image Available</div>
                    </div>
                <?php endif; ?>
                
                <?php if ($machine['is_featured']): ?>
                    <div class="featured-badge">Featured Product</div>
                <?php endif; ?>
            </div>

            <!-- Image gallery -->
            <?php if (count($machine_images) > 1): ?>
                <div class="image-gallery">
                    <?php foreach ($machine_images as $index => $image): ?>
                        <div class="gallery-thumbnail <?php echo $index === 0 ? 'active' : ''; ?>" 
                             onclick="changeImage('image_handler.php?id=<?php echo $image['id']; ?>', this)">
                            <img src="image_handler.php?id=<?php echo $image['id']; ?>" 
                                 alt="Image <?php echo $index + 1; ?>"
                                 onerror="this.style.display='none'; this.parentElement.style.background='#f0f0f0';">
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="product-info-section">
            <div class="product-header">
                <h1><?php echo htmlspecialchars($machine['name']); ?></h1>
                
                <div class="product-meta">
                    <?php if ($machine['model_number']): ?>
                        <div class="model-info">
                            <strong>Model:</strong> <?php echo htmlspecialchars($machine['model_number']); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="category-info">
                        <strong>Category:</strong> 
                        <a href="machines.php?category=<?php echo urlencode($machine['category_slug']); ?>">
                            <?php echo htmlspecialchars($machine['category_name']); ?>
                        </a>
                    </div>
                    
                    <?php if ($machine['brand']): ?>
                        <div class="brand-info">
                            <strong>Brand:</strong> <?php echo htmlspecialchars($machine['brand']); ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="price-section">
                    <div class="price"><?php echo htmlspecialchars($machine['price_display']); ?></div>
                    <?php if ($machine['price'] && $machine['price'] > 0): ?>
                        <div class="price-note">Base price - Contact for custom configurations</div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="product-description">
                <h3>Description</h3>
                <p><?php echo nl2br(htmlspecialchars($machine['description'])); ?></p>
            </div>
            
            <!-- Machine Features -->
            <?php if (!empty($features)): ?>
                <div class="product-features">
                    <h3>Key Features & Specifications</h3>
                    <div class="features-grid">
                        <?php foreach ($features as $feature): ?>
                            <div class="feature-item">
                                <strong><?php echo htmlspecialchars($feature['feature_name']); ?>:</strong>
                                <span><?php echo htmlspecialchars($feature['feature_value']); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Additional specifications (if stored as JSON) -->
            <?php if (!empty($machine['specifications'])): ?>
                <?php
                $specifications = json_decode($machine['specifications'], true);
                if ($specifications && is_array($specifications)):
                ?>
                    <div class="product-specifications">
                        <h3>Technical Specifications</h3>
                        <div class="specifications-table">
                            <?php foreach ($specifications as $spec_key => $spec_value): ?>
                                <div class="spec-row">
                                    <div class="spec-label"><?php echo htmlspecialchars($spec_key); ?></div>
                                    <div class="spec-value"><?php echo htmlspecialchars($spec_value); ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <div class="product-actions">
                <button class="btn-primary btn-large" onclick="showQuoteModal()">
                    Request Quote
                </button>
                <button class="btn-secondary btn-large" onclick="contactSales()">
                    Contact Sales
                </button>
                <button class="btn-info" onclick="sharePage()">
                    Share Product
                </button>
            </div>
        </div>
    </div>
    
    <!-- Navigation -->
    <div class="product-navigation">
        <a href="machines.php?category=<?php echo urlencode($machine['category_slug']); ?>" class="btn-back">
            ← Back to <?php echo htmlspecialchars($machine['category_name']); ?>
        </a>
        <a href="machines.php" class="btn-back">
            View All Machines
        </a>
    </div>
    
    <!-- Related Products -->
    <?php if (!empty($related_machines)): ?>
        <div class="related-products">
            <h3>Related Products in <?php echo htmlspecialchars($machine['category_name']); ?></h3>
            <div class="related-grid">
                <?php foreach ($related_machines as $related_machine): ?>
                    <div class="related-item">
                        <a href="productcard.php?id=<?php echo $related_machine['id']; ?>">
                            <div class="related-image">
                                <?php if ($related_machine['primary_image_id']): ?>
                                    <img src="image_handler.php?id=<?php echo $related_machine['primary_image_id']; ?>" 
                                         alt="<?php echo htmlspecialchars($related_machine['name']); ?>"
                                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                    <div class="no-image-placeholder-small" style="display: none;">No Image</div>
                                <?php else: ?>
                                    <div class="no-image-placeholder-small">No Image</div>
                                <?php endif; ?>
                                <?php if ($related_machine['is_featured']): ?>
                                    <div class="featured-mini-badge">Featured</div>
                                <?php endif; ?>
                            </div>
                            <div class="related-info">
                                <h4><?php echo htmlspecialchars($related_machine['name']); ?></h4>
                                <?php if ($related_machine['model_number']): ?>
                                    <p class="model"><?php echo htmlspecialchars($related_machine['model_number']); ?></p>
                                <?php endif; ?>
                                <p class="price"><?php echo htmlspecialchars($related_machine['price_display']); ?></p>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Quote Request Modal -->
<div id="quoteModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2>Request Quote</h2>
            <span class="close" onclick="hideQuoteModal()">&times;</span>
        </div>
        
        <?php if (isset($quote_success)): ?>
            <div class="alert alert-success">
                Thank you! Your quote request has been submitted. We'll contact you within 24 hours.
            </div>
        <?php elseif (isset($quote_error)): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($quote_error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" class="quote-form">
            <input type="hidden" name="action" value="request_quote">
            
            <div class="form-group">
                <label>Product:</label>
                <input type="text" value="<?php echo htmlspecialchars($machine['name']); ?>" readonly>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Name *</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Phone</label>
                    <input type="tel" name="phone">
                </div>
                <div class="form-group">
                    <label>Company</label>
                    <input type="text" name="company">
                </div>
            </div>
            
            <div class="form-group">
                <label>Message / Requirements</label>
                <textarea name="message" rows="4" placeholder="Please describe your requirements, quantity needed, timeline, etc."></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-primary">Submit Request</button>
                <button type="button" class="btn-secondary" onclick="hideQuoteModal()">Cancel</button>
            </div>
        </form>
    </div>
</div>

<style>
        /* Color Scheme Variables */
        :root {
            --dark-red: #8B1538;
            --light-red: #A91D3A;
            --accent-red: #C73659;
            --green: #2ECC71;
            --dark-green: #27AE60;
            --white: #FFFFFF;
            --light-gray: #F8F9FA;
            --medium-gray: #E9ECEF;
            --dark-gray: #495057;
            --text-primary: #2C3E50;
            --text-secondary: #6C757D;
            --border-color: #DEE2E6;
        }

        .product-container {
            max-width: 1400px;
            margin: 100px auto;
            padding: 20px;
            background: var(--light-gray);
        }

        .breadcrumb {
            margin-bottom: 30px;
            padding: 15px 20px;
            background: var(--white);
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            flex-wrap: wrap;
        }

        .breadcrumb a {
            color: var(--dark-red);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .breadcrumb a:hover {
            color: var(--accent-red);
        }

        .breadcrumb span {
            margin: 0 12px;
            color: var(--text-secondary);
        }

        .product-card {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            margin-bottom: 50px;
            background: var(--white);
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(139, 21, 56, 0.08);
        }

        .product-image-section {
            position: relative;
        }

        .main-image {
            position: relative;
            margin-bottom: 20px;
            border-radius: 12px;
            overflow: hidden;
            background: var(--light-gray);
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .main-image img {
            width: 100%;
            height: 450px;
            object-fit: cover;
            display: block;
        }

        .featured-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: linear-gradient(135deg, var(--green), var(--dark-green));
            color: var(--white);
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            box-shadow: 0 4px 12px rgba(46, 204, 113, 0.3);
        }

        .image-gallery {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .gallery-thumbnail {
            width: 90px;
            height: 70px;
            border: 3px solid var(--border-color);
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
            transition: all 0.3s ease;
            background: var(--light-gray);
        }

        .gallery-thumbnail:hover {
            border-color: var(--dark-red);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(139, 21, 56, 0.2);
        }

        .gallery-thumbnail.active {
            border-color: var(--dark-red);
            box-shadow: 0 0 0 2px rgba(139, 21, 56, 0.2);
        }

        .gallery-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-info-section {
            display: flex;
            flex-direction: column;
            gap: 25px;
        }

        .product-header h1 {
            color: var(--text-primary);
            margin-bottom: 20px;
            font-size: 2.5em;
            font-weight: 700;
            line-height: 1.2;
            letter-spacing: -0.5px;
        }

        .product-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            padding: 20px;
            background: var(--light-gray);
            border-radius: 10px;
            border-left: 4px solid var(--dark-red);
        }

        .product-meta > div {
            color: var(--text-secondary);
            font-size: 15px;
        }

        .product-meta strong {
            color: var(--text-primary);
            font-weight: 600;
            margin-right: 5px;
        }

        .product-meta a {
            color: var(--dark-red);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s;
        }

        .product-meta a:hover {
            color: var(--accent-red);
        }

        .contact-banner {
            background: linear-gradient(135deg, var(--dark-red), var(--accent-red));
            padding: 25px 30px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 6px 20px rgba(139, 21, 56, 0.25);
        }

        .contact-banner-text {
            color: var(--white);
        }

        .contact-banner-text h3 {
            margin: 0 0 5px 0;
            font-size: 1.3em;
            font-weight: 700;
        }

        .contact-banner-text p {
            margin: 0;
            opacity: 0.9;
            font-size: 14px;
        }

        .btn-contact-banner {
            background: var(--white);
            color: var(--dark-red);
            padding: 14px 28px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            font-size: 15px;
            transition: all 0.3s;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .btn-contact-banner:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.15);
        }

        .product-description {
            padding: 25px;
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 10px;
        }

        .product-description h3,
        .product-features h3,
        .product-specifications h3 {
            color: var(--text-primary);
            margin-bottom: 15px;
            padding-bottom: 12px;
            border-bottom: 3px solid var(--dark-red);
            font-size: 1.4em;
            font-weight: 700;
        }

        .product-description p {
            line-height: 1.8;
            color: var(--text-secondary);
            font-size: 15px;
        }

        .product-features {
            padding: 25px;
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 10px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }

        .feature-item {
            padding: 18px;
            background: var(--light-gray);
            border-radius: 8px;
            border-left: 4px solid var(--green);
            transition: all 0.3s;
        }

        .feature-item:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 12px rgba(46, 204, 113, 0.15);
        }

        .feature-item strong {
            display: block;
            color: var(--text-primary);
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 14px;
        }

        .feature-item span {
            color: var(--text-secondary);
            font-size: 15px;
        }

        .product-specifications {
            padding: 25px;
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: 10px;
        }

        .specifications-table {
            display: grid;
            gap: 12px;
        }

        .spec-row {
            display: grid;
            grid-template-columns: 220px 1fr;
            gap: 20px;
            padding: 15px;
            background: var(--light-gray);
            border-radius: 8px;
            transition: background 0.3s;
        }

        .spec-row:hover {
            background: var(--medium-gray);
        }

        .spec-label {
            font-weight: 600;
            color: var(--text-primary);
            font-size: 14px;
        }

        .spec-value {
            color: var(--text-secondary);
            font-size: 15px;
        }

        .product-actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            padding-top: 10px;
        }

        .btn-large {
            padding: 16px 32px;
            font-size: 16px;
            font-weight: 700;
        }

        .btn-primary, .btn-secondary, .btn-info, .btn-back {
            padding: 14px 24px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-block;
            text-align: center;
            font-weight: 600;
            font-size: 15px;
        }

        .btn-primary {
            background: var(--dark-red);
            color: var(--white);
            box-shadow: 0 4px 12px rgba(139, 21, 56, 0.3);
        }

        .btn-primary:hover {
            background: var(--light-red);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(139, 21, 56, 0.4);
        }

        .btn-secondary {
            background: var(--green);
            color: var(--white);
            box-shadow: 0 4px 12px rgba(46, 204, 113, 0.3);
        }

        .btn-secondary:hover {
            background: var(--dark-green);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(46, 204, 113, 0.4);
        }

        .btn-info {
            background: var(--white);
            color: var(--dark-red);
            border: 2px solid var(--dark-red);
        }

        .btn-info:hover {
            background: var(--dark-red);
            color: var(--white);
        }

        .btn-back {
            background: var(--white);
            color: var(--text-primary);
            border: 2px solid var(--border-color);
        }

        .btn-back:hover {
            border-color: var(--dark-red);
            color: var(--dark-red);
        }

        .product-navigation {
            display: flex;
            gap: 15px;
            margin-bottom: 50px;
            justify-content: space-between;
        }

        .related-products {
            border-top: 3px solid var(--dark-red);
            padding-top: 50px;
            background: var(--white);
            padding: 50px 40px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(139, 21, 56, 0.08);
        }

        .related-products h3 {
            margin-bottom: 30px;
            color: var(--text-primary);
            font-size: 1.8em;
            font-weight: 700;
        }

        .related-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .related-item {
            background: var(--white);
            border: 2px solid var(--border-color);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .related-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(139, 21, 56, 0.15);
            border-color: var(--dark-red);
        }

        .related-image {
            position: relative;
            height: 200px;
            background: var(--light-gray);
        }

        .related-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .featured-mini-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--green);
            color: var(--white);
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .related-info {
            padding: 20px;
        }

        .related-info h4 {
            margin-bottom: 10px;
            color: var(--text-primary);
            font-size: 1.2em;
            font-weight: 600;
        }

        .related-info .model {
            font-size: 0.9em;
            color: var(--text-secondary);
            margin-bottom: 10px;
        }

        .related-info .price {
            font-weight: 700;
            color: var(--green);
            font-size: 1.1em;
        }

        .related-item a {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(44, 62, 80, 0.7);
            backdrop-filter: blur(4px);
        }

        .modal-content {
            background-color: var(--white);
            margin: 5% auto;
            padding: 0;
            border-radius: 16px;
            width: 90%;
            max-width: 650px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .modal-header {
            padding: 30px;
            border-bottom: 2px solid var(--light-gray);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, var(--dark-red), var(--accent-red));
            color: var(--white);
            border-radius: 16px 16px 0 0;
        }

        .modal-header h2 {
            margin: 0;
            font-size: 1.8em;
            font-weight: 700;
        }

        .close {
            color: var(--white);
            font-size: 32px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s;
            line-height: 1;
        }

        .close:hover {
            transform: scale(1.2);
        }

        .quote-form {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-primary);
            font-size: 14px;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--dark-red);
            box-shadow: 0 0 0 4px rgba(139, 21, 56, 0.1);
        }

        .form-group input[readonly] {
            background: var(--light-gray);
            color: var(--text-secondary);
            cursor: not-allowed;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            border-top: 2px solid var(--light-gray);
            padding-top: 24px;
            margin-top: 24px;
        }

        .alert {
            padding: 18px 24px;
            margin: 20px 30px;
            border-radius: 10px;
            font-weight: 500;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 2px solid var(--green);
            border-left-width: 6px;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 2px solid var(--dark-red);
            border-left-width: 6px;
        }

        .no-image-placeholder {
            width: 100%;
            height: 450px;
            background: var(--light-gray);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            border: 3px dashed var(--border-color);
        }

        .no-image-text {
            color: var(--text-secondary);
            font-size: 16px;
            font-weight: 600;
        }

        .no-image-placeholder-small {
            width: 100%;
            height: 100%;
            background: var(--light-gray);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-secondary);
            font-size: 13px;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .product-container {
                margin: 60px auto;
                padding: 15px;
            }

            .product-card {
                grid-template-columns: 1fr;
                gap: 30px;
                padding: 25px;
            }

            .product-header h1 {
                font-size: 2em;
            }

            .contact-banner {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .product-actions {
                flex-direction: column;
            }

            .product-actions button,
            .product-actions .btn-primary,
            .product-actions .btn-secondary {
                width: 100%;
            }

            .product-navigation {
                flex-direction: column;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .spec-row {
                grid-template-columns: 1fr;
                gap: 8px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .related-grid {
                grid-template-columns: 1fr;
            }

            .main-image img {
                height: 300px;
            }

            .no-image-placeholder {
                height: 300px;
            }
        }
    </style>
<script>
function changeImage(imageSrc, clickedThumb) {
    document.getElementById('mainImage').src = imageSrc;
    
    // Update active thumbnail
    document.querySelectorAll('.gallery-thumbnail').forEach(thumb => {
        thumb.classList.remove('active');
    });
    clickedThumb.classList.add('active');
}

function showQuoteModal() {
    document.getElementById('quoteModal').style.display = 'block';
    document.body.style.overflow = 'hidden';
}

function hideQuoteModal() {
    document.getElementById('quoteModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

function contactSales() {
    // You can customize this based on your contact method
    window.location.href = 'mailto:sales@company.com?subject=Inquiry about <?php echo urlencode($machine['name']); ?>&body=I am interested in learning more about the <?php echo urlencode($machine['name']); ?> (Model: <?php echo urlencode($machine['model_number']); ?>).';
}

function sharePage() {
    if (navigator.share) {
        navigator.share({
            title: '<?php echo htmlspecialchars($machine['name']); ?>',
            text: '<?php echo htmlspecialchars(substr($machine['description'], 0, 100)); ?>',
            url: window.location.href
        });
    } else {
        // Fallback - copy URL to clipboard
        navigator.clipboard.writeText(window.location.href).then(() => {
            alert('Product URL copied to clipboard!');
        });
    }
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('quoteModal');
    if (event.target === modal) {
        hideQuoteModal();
    }
}

<?php if (isset($quote_success)): ?>
// Show modal if there was a form submission
document.addEventListener('DOMContentLoaded', function() {
    showQuoteModal();
    setTimeout(hideQuoteModal, 3000); // Auto-close success message
});
<?php elseif (isset($quote_error)): ?>
// Show modal if there was an error
document.addEventListener('DOMContentLoaded', function() {
    showQuoteModal();
});
<?php endif; ?>
</script>

<?php include 'footer.php'; ?>