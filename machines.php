<?php
session_start();
$current_page = 'machines.php'; 

require_once 'config/database.php';

// Get filter parameters
$selected_category = $_GET['category'] ?? '';
$search_query = trim($_GET['search'] ?? '');
$page = max(1, intval($_GET['page'] ?? 1));
$per_page = 12;
$offset = ($page - 1) * $per_page;

// Load active categories
$categories = getMultipleRecords($db, "SELECT * FROM categories WHERE status = 'active' ORDER BY sort_order, name");

// Build base query for machines
$where_conditions = ["m.status = 'active'"];
$params = [];

// Add category filter
if ($selected_category) {
    $category_info = getSingleRecord($db, "SELECT * FROM categories WHERE slug = ? AND status = 'active'", [$selected_category]);
    if ($category_info) {
        $where_conditions[] = "m.category_id = ?";
        $params[] = $category_info['id'];
    }
}

// Add search filter
if ($search_query) {
    $where_conditions[] = "(m.name LIKE ? OR m.description LIKE ? OR m.model_number LIKE ?)";
    $search_param = '%' . $search_query . '%';
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
}

$where_clause = implode(' AND ', $where_conditions);

// Get total count for pagination
$count_sql = "SELECT COUNT(*) as total FROM machines m WHERE $where_clause";
$count_result = getSingleRecord($db, $count_sql, $params);
$total_machines = $count_result['total'];
$total_pages = ceil($total_machines / $per_page);

// Get machines for current page with image information
$machines_sql = "
    SELECT m.*, c.name as category_name, c.slug as category_slug,
           (SELECT COUNT(*) FROM machine_images mi WHERE mi.machine_id = m.id) as image_count,
           (SELECT mi.id FROM machine_images mi WHERE mi.machine_id = m.id ORDER BY mi.is_primary DESC, mi.sort_order ASC, mi.id ASC LIMIT 1) as primary_image_id
    FROM machines m 
    LEFT JOIN categories c ON m.category_id = c.id 
    WHERE $where_clause 
    ORDER BY m.is_featured DESC, m.sort_order, m.created_at DESC 
    LIMIT $per_page OFFSET $offset
";

$machines = getMultipleRecords($db, $machines_sql, $params);

include 'header.php';
?>

<div class="machines-container mt-20">
    <div class="machines-header">
        <h1>Our Machines</h1>
        <p>Discover our comprehensive range of industrial machinery solutions</p>
    </div>
    
    <!-- Filter Section -->
    <div class="filter-section">
        <!-- Category Buttons -->
        <div class="category-buttons">
            <a href="machines.php<?php echo $search_query ? '?search=' . urlencode($search_query) : ''; ?>" 
               class="category-btn <?php echo empty($selected_category) ? 'active' : ''; ?>">
                All <span class="count">(<?php echo $total_machines; ?>)</span>
            </a>
            <?php foreach ($categories as $category): ?>
                <?php
                // Get count for this category
                $cat_count_sql = "SELECT COUNT(*) as count FROM machines WHERE category_id = ? AND status = 'active'";
                $cat_count = getSingleRecord($db, $cat_count_sql, [$category['id']]);
                ?>
                <a href="machines.php?category=<?php echo urlencode($category['slug']); ?><?php echo $search_query ? '&search=' . urlencode($search_query) : ''; ?>" 
                   class="category-btn <?php echo $selected_category === $category['slug'] ? 'active' : ''; ?>">
                    <?php echo htmlspecialchars($category['name']); ?>
                    <span class="count">(<?php echo $cat_count['count']; ?>)</span>
                </a>
            <?php endforeach; ?>
        </div>
        
        <!-- Search Bar -->
        <div class="search-container">
            <form method="GET" class="search-form">
                <?php if ($selected_category): ?>
                    <input type="hidden" name="category" value="<?php echo htmlspecialchars($selected_category); ?>">
                <?php endif; ?>
                <div class="search-input-group">
                    <input type="text" 
                           name="search" 
                           placeholder="Search machines by name, description, or model..." 
                           value="<?php echo htmlspecialchars($search_query); ?>"
                           class="search-input">
                    <button type="submit" class="search-btn">Search</button>
                    <?php if ($search_query): ?>
                        <a href="machines.php<?php echo $selected_category ? '?category=' . urlencode($selected_category) : ''; ?>" 
                           class="clear-search">Clear</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
        
        <!-- Results Info -->
        <div class="results-info">
            <?php if ($search_query || $selected_category): ?>
                <p>
                    Showing <?php echo count($machines); ?> of <?php echo $total_machines; ?> machines
                    <?php if ($search_query): ?>
                        for "<strong><?php echo htmlspecialchars($search_query); ?></strong>"
                    <?php endif; ?>
                    <?php if ($selected_category): ?>
                        in "<strong><?php echo htmlspecialchars($category_info['name'] ?? ''); ?></strong>"
                    <?php endif; ?>
                </p>
            <?php else: ?>
                <p>Showing all <?php echo $total_machines; ?> machines</p>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Machines Grid -->
    <div class="machines-grid">
        <?php if (empty($machines)): ?>
            <div class="no-results">
                <h3>No machines found</h3>
                <p>
                    <?php if ($search_query || $selected_category): ?>
                        Try adjusting your search criteria or <a href="machines.php">browse all machines</a>.
                    <?php else: ?>
                        Please check back later for new additions to our inventory.
                    <?php endif; ?>
                </p>
            </div>
        <?php else: ?>
            <?php foreach ($machines as $machine): ?>
                <div class="machine-item <?php echo $machine['is_featured'] ? 'featured' : ''; ?>">
                    <?php if ($machine['is_featured']): ?>
                        <div class="featured-badge">Featured</div>
                    <?php endif; ?>
                    
                    <?php if ($machine['image_count'] > 1): ?>
                        <div class="image-count-badge">
                            +<?php echo $machine['image_count'] - 1; ?> more
                        </div>
                    <?php endif; ?>
                    
                    <a href="productcard.php?id=<?php echo $machine['id']; ?>" class="machine-link">
                        <div class="machine-image">
                            <?php if ($machine['primary_image_id']): ?>
                                <img src="image_handler.php?id=<?php echo $machine['primary_image_id']; ?>" 
                                     alt="<?php echo htmlspecialchars($machine['name']); ?>"
                                     loading="lazy">
                            <?php else: ?>
                                <div class="no-image-placeholder">
                                    <div class="no-image-icon">📷</div>
                                    <div class="no-image-text">No Image</div>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="machine-info">
                            <h3><?php echo htmlspecialchars($machine['name']); ?></h3>
                            
                            <?php if ($machine['model_number']): ?>
                                <p class="model-number">Model: <?php echo htmlspecialchars($machine['model_number']); ?></p>
                            <?php endif; ?>
                            
                            <p class="category">
                                <a href="machines.php?category=<?php echo urlencode($machine['category_slug']); ?>">
                                    <?php echo htmlspecialchars($machine['category_name']); ?>
                                </a>
                            </p>
                            
                            <p class="description">
                                <?php echo htmlspecialchars(substr($machine['description'], 0, 100)) . (strlen($machine['description']) > 100 ? '...' : ''); ?>
                            </p>
                            
                            <div class="price">
                                <?php echo htmlspecialchars($machine['price_display']); ?>
                            </div>
                        </div>
                    </a>
                    
                    <div class="machine-actions">
                        <a href="productcard.php?id=<?php echo $machine['id']; ?>" class="btn-primary">View Details</a>
                        <button class="btn-secondary" onclick="requestQuote(<?php echo $machine['id']; ?>, '<?php echo htmlspecialchars($machine['name'], ENT_QUOTES); ?>')">
                            Request Quote
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php
            $base_url = 'machines.php?';
            $params_array = [];
            if ($selected_category) $params_array[] = 'category=' . urlencode($selected_category);
            if ($search_query) $params_array[] = 'search=' . urlencode($search_query);
            $base_url .= implode('&', $params_array);
            $base_url .= empty($params_array) ? '' : '&';
            ?>
            
            <?php if ($page > 1): ?>
                <a href="<?php echo $base_url; ?>page=<?php echo $page - 1; ?>" class="page-link">« Previous</a>
            <?php endif; ?>
            
            <?php
            $start_page = max(1, $page - 2);
            $end_page = min($total_pages, $page + 2);
            
            if ($start_page > 1): ?>
                <a href="<?php echo $base_url; ?>page=1" class="page-link">1</a>
                <?php if ($start_page > 2): ?>
                    <span class="page-ellipsis">...</span>
                <?php endif; ?>
            <?php endif; ?>
            
            <?php for ($i = $start_page; $i <= $end_page; $i++): ?>
                <a href="<?php echo $base_url; ?>page=<?php echo $i; ?>" 
                   class="page-link <?php echo $i === $page ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
            
            <?php if ($end_page < $total_pages): ?>
                <?php if ($end_page < $total_pages - 1): ?>
                    <span class="page-ellipsis">...</span>
                <?php endif; ?>
                <a href="<?php echo $base_url; ?>page=<?php echo $total_pages; ?>" class="page-link"><?php echo $total_pages; ?></a>
            <?php endif; ?>
            
            <?php if ($page < $total_pages): ?>
                <a href="<?php echo $base_url; ?>page=<?php echo $page + 1; ?>" class="page-link">Next »</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<style>
    .machines-container {
        padding: 2rem;
        max-width: 1400px;
        margin: 100px auto;
        background: white;
    }

    .machines-header {
        text-align: center;
        margin-bottom: 3rem;
    }

    .machines-header h1 {
        font-size: 2.8rem;
        font-weight: 800;
        color: #1a1a1a;
        position: relative;
        display: inline-block;
        margin-bottom: 1.5rem;
    }

    .machines-header h1::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, #DC2626, #34D399);
        border-radius: 2px;
    }

    .machines-header p {
        color: #4B5563;
        font-size: 1.2rem;
    }

    .filter-section {
        background: #fff;
        padding: 2rem;
        border-radius: 1rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        margin-bottom: 3rem;
        border: 1px solid #E5E7EB;
    }

    .category-buttons { 
        margin-bottom: 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }

    .category-btn { 
        padding: 0.75rem 1.5rem;
        background: white;
        border: 2px solid #DC2626;
        color: #DC2626;
        font-weight: 600;
        border-radius: 0.5rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .category-btn:hover {
        background: linear-gradient(45deg, #DC2626, #B91C1C);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.15);
    }

    .category-btn.active {
        background: linear-gradient(45deg, #DC2626, #B91C1C);
        color: white;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.15);
    }

    .search-container { 
        margin-bottom: 20px; 
    }

    .search-form {
        max-width: 500px;
    }

    .search-input-group {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .search-input { 
        border: 2px solid #E5E7EB;
        border-radius: 0.5rem;
        padding: 0.75rem 1rem;
        font-size: 1rem;
        transition: all 0.3s ease;
    }

    .search-input:focus {
        border-color: #DC2626;
        outline: none;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
    }

    .search-btn { 
        background: linear-gradient(45deg, #059669, #34D399);
        color: white;
        padding: 0.75rem 2rem;
        border-radius: 0.5rem;
        font-weight: 600;
        box-shadow: 0 2px 4px rgba(5, 150, 105, 0.15);
    }

    .search-btn:hover {
        background: linear-gradient(45deg, #047857, #059669);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.2);
    }

    .results-info {
        color: #666;
        font-style: italic;
    }

    .machines-grid { 
        display: grid; 
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); 
        gap: 25px; 
        margin-bottom: 40px;
    }

    .machine-item { 
        background: white;
        border-radius: 1rem;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid #e5e7eb;
    }

    .machine-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        border-color: #DC2626;
    }

    .machine-item.featured {
        border: 2px solid #DC2626;
    }

    .featured-badge {
        background: linear-gradient(45deg, #DC2626, #B91C1C);
        color: white;
        font-weight: 600;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        box-shadow: 0 2px 4px rgba(220, 38, 38, 0.2);
    }

    .image-count-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        z-index: 2;
    }

    .machine-link {
        text-decoration: none;
        color: inherit;
        display: block;
    }

    .machine-image {
        height: 200px;
        overflow: hidden;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .machine-image img { 
        width: 100%; 
        height: 100%; 
        object-fit: cover; 
        transition: transform 0.3s;
    }

    .machine-item:hover .machine-image img {
        transform: scale(1.05);
    }

    .no-image-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        color: #6c757d;
        background: #f8f9fa;
    }

    .no-image-icon {
        font-size: 2em;
        margin-bottom: 8px;
        opacity: 0.5;
    }

    .no-image-text {
        font-size: 14px;
        font-weight: 500;
    }

    .machine-info {
        padding: 20px;
    }

    .machine-info h3 {
        color: #1a1a1a;
        font-size: 1.25rem;
        font-weight: 700;
        font-family: 'Space Grotesk', sans-serif;
        margin-bottom: 0.75rem;
    }

    .model-number {
        font-size: 0.9em;
        color: #666;
        margin-bottom: 8px;
    }

    .category {
        margin-bottom: 10px;
    }

    .category a {
        color: #007cba;
        text-decoration: none;
        font-size: 0.9em;
        transition: color 0.3s;
    }

    .category a:hover {
        color: #006ba1;
    }

    .description {
        color: #666;
        line-height: 1.5;
        margin-bottom: 15px;
        font-size: 0.95em;
    }

    .price {
        font-size: 1.25rem;
        font-weight: 700;
        color: #059669;
        font-family: 'Space Grotesk', sans-serif;
    }

    .machine-actions {
        padding: 15px 20px;
        border-top: 1px solid #eee;
        display: flex;
        gap: 10px;
    }

    .btn-primary, .btn-secondary {
        flex: 1;
        padding: 10px 12px;
        border: none;
        border-radius: 5px;
        text-decoration: none;
        text-align: center;
        cursor: pointer;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s;
    }

    .btn-primary {
        background: linear-gradient(45deg, #DC2626, #B91C1C);
        color: white;
        font-weight: 600;
        box-shadow: 0 2px 4px rgba(220, 38, 38, 0.15);
    }

    .btn-primary:hover {
        background: linear-gradient(45deg, #B91C1C, #991B1B);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.2);
    }

    .btn-secondary {
        background: linear-gradient(45deg, #059669, #34D399);
        color: white;
        font-weight: 600;
        box-shadow: 0 2px 4px rgba(5, 150, 105, 0.15);
    }

    .btn-secondary:hover {
        background: linear-gradient(45deg, #047857, #059669);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.2);
    }

    .pagination {
        display: flex;
        justify-content: center;
        gap: 5px;
        margin-top: 40px;
        flex-wrap: wrap;
    }

    .pagination .page-link {
        color: #DC2626;
        border: 2px solid #DC2626;
        font-weight: 600;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .pagination .page-link.active,
    .pagination .page-link:hover {
        background: linear-gradient(45deg, #DC2626, #B91C1C);
        color: white;
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.15);
    }

    @media (max-width: 768px) {
        .machines-header h1 {
            font-size: 2rem;
        }

        .machines-container {
            padding: 1rem;
        }
        
        .filter-section {
            padding: 1rem;
        }
        
        .category-btn {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
        }
    }
</style>

<script>
function requestQuote(machineId, machineName) {
    // You can implement a quote request modal or redirect to a quote page
    alert('Quote request for: ' + machineName + '\nMachine ID: ' + machineId);
    // Example: window.location.href = 'quote.php?machine_id=' + machineId;
}

// Add image loading animation
document.addEventListener('DOMContentLoaded', function() {
    const images = document.querySelectorAll('.machine-image img');
    images.forEach(img => {
        img.addEventListener('load', function() {
            this.classList.add('loaded');
        });
        
        // If image is already cached, trigger load event
        if (img.complete) {
            img.classList.add('loaded');
        }
    });
});
</script>

<?php include 'footer.php'; ?>