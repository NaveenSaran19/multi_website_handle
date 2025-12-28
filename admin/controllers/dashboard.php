<?php
/**
 * Dashboard Controller
 */

if (!is_logged_in()) {
    redirect('/multiple%20web/admin/login');
}

$db = get_db_connection();

// Get statistics
$stats = array();

// Total websites
$result = $db->query("SELECT COUNT(*) as count FROM websites");
$stats['total_websites'] = $result->fetch_assoc()['count'];

// Enabled websites
$result = $db->query("SELECT COUNT(*) as count FROM websites WHERE status = 'enabled'");
$stats['enabled_websites'] = $result->fetch_assoc()['count'];

// Disabled websites
$result = $db->query("SELECT COUNT(*) as count FROM websites WHERE status = 'disabled'");
$stats['disabled_websites'] = $result->fetch_assoc()['count'];

// Total categories
$result = $db->query("SELECT COUNT(*) as count FROM categories");
$stats['total_categories'] = $result->fetch_assoc()['count'];

// Active categories
$result = $db->query("SELECT COUNT(*) as count FROM categories WHERE status = 'active'");
$stats['active_categories'] = $result->fetch_assoc()['count'];

// Inactive categories
$result = $db->query("SELECT COUNT(*) as count FROM categories WHERE status = 'inactive'");
$stats['inactive_categories'] = $result->fetch_assoc()['count'];

// Total products
$result = $db->query("SELECT COUNT(*) as count FROM products");
$stats['total_products'] = $result->fetch_assoc()['count'];

// Active products
$result = $db->query("SELECT COUNT(*) as count FROM products WHERE status = 'active'");
$stats['active_products'] = $result->fetch_assoc()['count'];

// Inactive products
$result = $db->query("SELECT COUNT(*) as count FROM products WHERE status = 'inactive'");
$stats['inactive_products'] = $result->fetch_assoc()['count'];

// Total orders (Pending)
$result = $db->query("SELECT COUNT(*) as count FROM orders WHERE order_status = 'pending'");
$stats['pending_orders'] = $result->fetch_assoc()['count'];

// Total orders (Paid/Completed)
$result = $db->query("SELECT COUNT(*) as count FROM orders WHERE order_status = 'completed'");
$stats['paid_orders'] = $result->fetch_assoc()['count'];

// Recent notifications
$notifications = array();
$result = $db->query("SELECT n.*, w.website_name FROM notifications n LEFT JOIN websites w ON n.website_id = w.id ORDER BY n.created_at DESC LIMIT 10");
while ($row = $result->fetch_assoc()) {
    $notifications[] = $row;
}

// Recent orders
$recent_orders = array();
$result = $db->query("SELECT o.*, w.website_name, p.product_name FROM orders o LEFT JOIN websites w ON o.website_id = w.id LEFT JOIN products p ON o.product_id = p.id ORDER BY o.created_at DESC LIMIT 10");
while ($row = $result->fetch_assoc()) {
    $recent_orders[] = $row;
}

// Per-Website Statistics
$website_stats = array();
$web_res = $db->query("SELECT * FROM websites ORDER BY id ASC");
while ($site = $web_res->fetch_assoc()) {
    $ws = [
        'id' => $site['id'],
        'name' => $site['website_name'],
        'logo' => $site['logo'],
        'url' => $site['primary_domain'] ?? '#'
    ];
    
    // Product Count
    $p_res = $db->query("SELECT COUNT(*) as c FROM products WHERE website_id = " . intval($site['id']));
    $ws['product_count'] = $p_res->fetch_assoc()['c'];

    $p_active = $db->query("SELECT COUNT(*) as c FROM products WHERE website_id = " . intval($site['id']) . " AND status = 'active'");
    $ws['product_active'] = $p_active->fetch_assoc()['c'];

    $p_inactive = $db->query("SELECT COUNT(*) as c FROM products WHERE website_id = " . intval($site['id']) . " AND status = 'inactive'");
    $ws['product_inactive'] = $p_inactive->fetch_assoc()['c'];
    
    // Category Count
    $c_res = $db->query("SELECT COUNT(*) as c FROM categories WHERE website_id = " . intval($site['id']));
    $ws['category_count'] = $c_res->fetch_assoc()['c'];

    $c_active = $db->query("SELECT COUNT(*) as c FROM categories WHERE website_id = " . intval($site['id']) . " AND status = 'active'");
    $ws['category_active'] = $c_active->fetch_assoc()['c'];

    $c_inactive = $db->query("SELECT COUNT(*) as c FROM categories WHERE website_id = " . intval($site['id']) . " AND status = 'inactive'");
    $ws['category_inactive'] = $c_inactive->fetch_assoc()['c'];
    
    // Order Counts (Split)
    $o_pending = $db->query("SELECT COUNT(*) as c FROM orders WHERE website_id = " . intval($site['id']) . " AND order_status = 'pending'");
    $ws['order_pending'] = $o_pending->fetch_assoc()['c'];
    
    $o_paid = $db->query("SELECT COUNT(*) as c FROM orders WHERE website_id = " . intval($site['id']) . " AND order_status = 'completed'");
    $ws['order_paid'] = $o_paid->fetch_assoc()['c'];
    
    $website_stats[] = $ws;
}

// Include dashboard view
include __DIR__ . '/../views/dashboard.php';
