<?php
/**
 * Orders Controller
 */

// Include dependencies if not already included
if (!defined('BASEPATH')) {
    require_once __DIR__ . '/../../application/config/config.php';
    require_once __DIR__ . '/../../application/helpers/common_helper.php';
}

if (!is_logged_in()) {
    redirect('/multiple%20web/admin/login');
}

// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$db = get_db_connection();

// Failsafe: Ensure gst_number column exists in websites table
$check_col = $db->query("SHOW COLUMNS FROM websites LIKE 'gst_number'");
if ($check_col && $check_col->num_rows == 0) {
    // Add column if missing
    $db->query("ALTER TABLE websites ADD COLUMN gst_number VARCHAR(50) AFTER address");
}

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle AJAX Status Update
    if (isset($_POST['action']) && $_POST['action'] === 'update_status') {
        // Start fresh output buffer and disable error display for clean JSON
        while (ob_get_level()) ob_end_clean();
        ob_start();
        
        ini_set('display_errors', 0);
        error_reporting(0);
        
        header('Content-Type: application/json');
        
        try {
            $id = intval($_POST['id'] ?? 0);
            $table = isset($_POST['table']) ? clean_input($_POST['table']) : '';
            $status = isset($_POST['status']) ? clean_input($_POST['status']) : '';
            
            // Validate inputs
            if ($id <= 0) {
                echo json_encode(['success' => false, 'message' => 'Invalid ID']);
                exit;
            }
            
            // Whitelist allowed tables
            $allowed_tables = ['orders'];
            if (!in_array($table, $allowed_tables)) {
                echo json_encode(['success' => false, 'message' => 'Invalid table']);
                exit;
            }
            
            // Validate status - orders might have different statuses like 'pending', 'completed', etc.
            // For now, allow active/inactive but this might need adjustment based on actual schema
            if (!in_array($status, ['active', 'inactive', 'pending', 'processing', 'completed', 'cancelled'])) {
                echo json_encode(['success' => false, 'message' => 'Invalid status']);
                exit;
            }
            
            // Check database connection
            if (!$db || $db->connect_error) {
                echo json_encode(['success' => false, 'message' => 'Database connection failed']);
                exit;
            }
            
            $stmt = $db->prepare("UPDATE $table SET order_status = ? WHERE id = ?");
            if (!$stmt) {
                echo json_encode(['success' => false, 'message' => 'Prepare failed: ' . $db->error]);
                exit;
            }
            
            $stmt->bind_param("si", $status, $id);
            
            if ($stmt->execute()) {
                echo json_encode(['success' => true, 'affected_rows' => $stmt->affected_rows]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Database error: ' . $stmt->error]);
            }
            $stmt->close();
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
        }
        
        ob_end_flush();
        exit;
    }

    // Handle AJAX Bulk Delete
    if (isset($_POST['action']) && $_POST['action'] === 'bulk_delete') {
        header('Content-Type: application/json');
        
        $table = clean_input($_POST['table']);
        $ids = $_POST['ids'] ?? [];
        
        // Whitelist allowed tables
        $allowed_tables = ['orders'];
        if (!in_array($table, $allowed_tables)) {
            echo json_encode(['success' => false, 'message' => 'Invalid table']);
            exit;
        }
        
        if (empty($ids)) {
            echo json_encode(['success' => false, 'message' => 'No items selected']);
            exit;
        }
        
        $ids = array_map('intval', $ids);
        $ids_string = implode(',', $ids);
        
        $sql = "DELETE FROM $table WHERE id IN ($ids_string)";
        
        if ($db->query($sql)) {
            echo json_encode(['success' => true, 'count' => count($ids)]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $db->error]);
        }
        exit;
    }
}

// Get filter data
$websites = [];
$r = $db->query("SELECT id, website_name FROM websites WHERE status = 'enabled' ORDER BY website_name");
while ($row = $r->fetch_assoc()) $websites[] = $row;

$categories = [];
$r = $db->query("SELECT id, category_name FROM categories WHERE status = 'active' ORDER BY category_name");
while ($row = $r->fetch_assoc()) $categories[] = $row;

$products = [];
$r = $db->query("SELECT id, product_name FROM products WHERE status = 'active' ORDER BY product_name");
while ($row = $r->fetch_assoc()) $products[] = $row;

// Build Filter Query
$where_clauses = [];
if (!empty($_GET['website_id'])) {
    $where_clauses[] = "o.website_id = " . intval($_GET['website_id']);
}
if (!empty($_GET['category_id'])) {
    $cat_id = intval($_GET['category_id']);
    // Filter/Subquery to find orders that contain products from this category
    // Using COLLATE to fix potential mismatches (utf8mb4_unicode_ci vs general_ci)
    $where_clauses[] = "o.id IN (
        SELECT DISTINCT oi2.order_id 
        FROM order_items oi2 
        JOIN products p2 ON oi2.product_name COLLATE utf8mb4_general_ci = p2.product_name COLLATE utf8mb4_general_ci
        WHERE p2.category_id = $cat_id
    )";
}
if (!empty($_GET['product_id'])) {
    $prod_id = intval($_GET['product_id']);
    // Filter/Subquery to find orders that contain this product
    // Joining on name as product_id might be missing in order_items
    $where_clauses[] = "o.id IN (
        SELECT DISTINCT oi3.order_id 
        FROM order_items oi3 
        JOIN products p3 ON oi3.product_name COLLATE utf8mb4_general_ci = p3.product_name COLLATE utf8mb4_general_ci 
        WHERE p3.id = $prod_id
    )";
}

$where_sql = "";
if (!empty($where_clauses)) {
    $where_sql = "WHERE " . implode(' AND ', $where_clauses);
}

// Get all orders with filters
$orders = array();
$sql = "SELECT o.*, w.website_name, w.address AS website_address, w.gst_number, 
        GROUP_CONCAT(DISTINCT c.category_name SEPARATOR ', ') as category_name,
        GROUP_CONCAT(CONCAT(oi.product_name, ' <span class=\'text-muted\'>(x', oi.quantity, ')</span>') SEPARATOR '<br>') as items_summary, 
        p.product_name as fallback_product_name 
        FROM orders o 
        LEFT JOIN websites w ON o.website_id = w.id 
        LEFT JOIN order_items oi ON o.id = oi.order_id 
        LEFT JOIN products p ON oi.product_name COLLATE utf8mb4_general_ci = p.product_name COLLATE utf8mb4_general_ci 
        LEFT JOIN categories c ON p.category_id = c.id
        $where_sql
        GROUP BY o.id 
        ORDER BY o.id DESC"; // Changed to DESC to show newest first

$result = $db->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
}

// Include orders view
include __DIR__ . '/../views/orders.php';
