<?php
/**
 * Website Frontend Router
 */

// Load configuration
require_once __DIR__ . '/../application/config/config.php';
require_once __DIR__ . '/../application/config/database.php';

// Load helpers
require_once __DIR__ . '/../application/helpers/common_helper.php';

// Get database connection
$db = get_db_connection();

// Get current host
$current_host = $_SERVER['HTTP_HOST'];

// Get website info
if (defined('FORCED_WEBSITE_ID')) {
    // We are routing via subdirectory e.g. /techstore
    $stmt = $db->prepare("SELECT * FROM websites WHERE id = ?");
    $id = FORCED_WEBSITE_ID;
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $website = $result->fetch_assoc();
    $stmt->close();
} else {
    // Normal domain-based routing
    $website = get_website_by_host($current_host);
}

// IF NO HOST MATCH, FORCE TECH STORE (ID 1 OR NAME)
if (!$website) {
    // Try to find Tech Store by name first, then fallback to ID 1 often used for main site
    $stmt = $db->prepare("SELECT * FROM websites WHERE website_name LIKE ? OR id = 1 LIMIT 1");
    $tech_name = "%Tech Store%";
    $stmt->bind_param("s", $tech_name);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $website = $result->fetch_assoc();
    }
    $stmt->close();
}

if (!$website || $website['status'] !== 'enabled') {
    // Show default template even if website not found
    if (!$website) {
        $website = [
            'website_name' => 'Welcome',
            'base_url' => $current_host,
            'meta_description' => 'Your website is being set up. Please configure it from the admin panel.',
            'website_type' => 'normal'
        ];
    }
}

// Get URL segments correctly (handling subdirectories)
// Get URL segments correctly
global $config;
$base_path = parse_url($config['base_url'] ?? '', PHP_URL_PATH) ?: '/';
$request_uri = $_SERVER['REQUEST_URI'];
$relative_uri = str_replace(rtrim($base_path, '/'), '', $request_uri);
$segments = explode('/', trim($relative_uri, '/'));

// If we are routing via subdirectory (e.g. /techstore/product/1), 
// logic in index.php has already "consumed" the first segment.
// We need to shift everything left.
if (defined('FORCED_WEBSITE_ID') && !empty($segments) && !defined('SKIP_SEGMENT_SHIFT')) {
    // If the first segment matches the current site name/slug (which it should), remove it
    // Note: index.php logic is rough, so we just remove the first segment to be safe
    array_shift($segments); 
}

// Check if accessing a specific page
if (isset($segments[0]) && !empty($segments[0])) {
    $page_slug = clean_input($segments[0]);
    
    // Check for category page
    if ($page_slug === 'category' && isset($segments[1])) {
        $category_slug = clean_input($segments[1]);
        require_once __DIR__ . '/pages/category.php';
        exit;
    }
    
    // Check for product page
    if ($page_slug === 'product' && isset($segments[1])) {
        $product_slug = clean_input($segments[1]);
        require_once __DIR__ . '/pages/product.php';
        exit;
    }
}

// Determine default page
$default_page = 'home';
if (isset($website['website_name']) && stripos($website['website_name'], 'Tech Store') !== false) {
    $default_page = 'shop';
}

// Get page from query parameter
$page = $_GET['page'] ?? $default_page;
$allowed_pages = ['home', 'about', 'shop', 'contact'];

// Validate page
if (!in_array($page, $allowed_pages)) {
    $page = 'home';
}

// Get WhatsApp number
$wa_num = $website['whatsapp_number'] ?? '';

// Get content sections
$sections = [];
$content_result = $db->query("SELECT * FROM contents WHERE website_id = {$website['id']} AND status = 'active' ORDER BY display_order");
if ($content_result) {
    while ($row = $content_result->fetch_assoc()) {
        $sections[$row['section_name']][] = $row;
    }
}

// Get categories
$categories = [];
$cat_result = $db->query("SELECT * FROM categories WHERE website_id = {$website['id']} AND status = 'active' ORDER BY display_order");
if ($cat_result) {
    while ($row = $cat_result->fetch_assoc()) {
        $categories[] = $row;
    }
}

// Get products
$products = [];
$prod_result = $db->query("SELECT * FROM products WHERE website_id = {$website['id']} AND status = 'active' ORDER BY display_order");
if ($prod_result) {
    while ($row = $prod_result->fetch_assoc()) {
        $products[] = $row;
    }
}

// Check if new modular page exists
$new_page_file = __DIR__ . '/pages/' . $page . '_new.php';
$old_page_file = __DIR__ . '/pages/' . $page . '.php';

if (file_exists($new_page_file)) {
    // Use new modular page
    require_once $new_page_file;
} elseif (file_exists($old_page_file)) {
    // Use old page
    require_once $old_page_file;
} else {
    // Fallback to universal template
    require_once __DIR__ . '/templates/universal.php';
}
