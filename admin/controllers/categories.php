<?php
/**
 * Categories Controller
 */

// Include dependencies if not already included
if (!defined('BASEPATH')) {
    require_once __DIR__ . '/../../application/config/config.php';
    require_once __DIR__ . '/../../application/helpers/common_helper.php';
}

if (!is_logged_in()) {
    redirect('/multiple%20web/admin/login');
}

$db = get_db_connection();

// DEBUG LOGGING
$logFile = '/tmp/mwm_debug_log.txt';
@file_put_contents($logFile, "Win: Entered categories.php\n", FILE_APPEND);
@file_put_contents($logFile, "BASEPATH defined: " . (defined('BASEPATH') ? 'YES' : 'NO') . "\n", FILE_APPEND);
@file_put_contents($logFile, "DB Connection: " . ($db ? 'OK' : 'FAIL') . "\n", FILE_APPEND);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    @file_put_contents($logFile, "POST Action: " . ($_POST['action'] ?? 'NONE') . "\n", FILE_APPEND);
}
$error = '';
$success = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_category'])) {
        $website_id = intval($_POST['website_id']);
        $category_name = clean_input($_POST['category_name']);
        $slug = generate_slug($category_name);
        $description = clean_input($_POST['description']);
        $whatsapp_message_override = ''; // Removed from form
        $status = clean_input($_POST['status']);
        
        // Handle image upload - Removed as per request
        $category_image = '';
        
        $stmt = $db->prepare("INSERT INTO categories (website_id, category_name, slug, category_image, description, whatsapp_message_override, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssss", $website_id, $category_name, $slug, $category_image, $description, $whatsapp_message_override, $status);
        
        if ($stmt->execute()) {
            $success = 'Category added successfully!';
        } else {
            $error = 'Error adding category: ' . $stmt->error;
        }
        $stmt->close();
    }
    

    if (isset($_POST['update_category'])) {
        $id = intval($_POST['id']);
        $website_id = intval($_POST['website_id']);
        $category_name = clean_input($_POST['category_name']);
        $slug = generate_slug($category_name);
        $description = clean_input($_POST['description']);
        $status = clean_input($_POST['status']);
        
        // Update query without image and whatsapp override
        $stmt = $db->prepare("UPDATE categories SET website_id = ?, category_name = ?, slug = ?, description = ?, status = ? WHERE id = ?");
        $stmt->bind_param("issssi", $website_id, $category_name, $slug, $description, $status, $id);
        
        if ($stmt->execute()) {
            $success = 'Category updated successfully!';
        } else {
            $error = 'Error updating category: ' . $stmt->error;
        }
        $stmt->close();
    }

    // Handle AJAX Delete
    if (isset($_POST['action']) && $_POST['action'] === 'delete_category_ajax') {
        header('Content-Type: application/json');
        
        $id = intval($_POST['id']);
        
        $stmt = $db->prepare("DELETE FROM categories WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error deleting category: ' . $stmt->error]);
        }
        $stmt->close();
        exit;
    }
    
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
            
            @file_put_contents($logFile, "Received - ID: $id, Table: $table, Status: $status\n", FILE_APPEND);
            
            // Validate inputs
            if ($id <= 0) {
                echo json_encode(['success' => false, 'message' => 'Invalid ID']);
                exit;
            }
            
            // Whitelist allowed tables
            $allowed_tables = ['categories'];
            if (!in_array($table, $allowed_tables)) {
                echo json_encode(['success' => false, 'message' => 'Invalid table']);
                exit;
            }
            
            // Validate status
            if (!in_array($status, ['active', 'inactive'])) {
                echo json_encode(['success' => false, 'message' => 'Invalid status']);
                exit;
            }
            
            // Check database connection
            if (!$db || $db->connect_error) {
                @file_put_contents($logFile, "DB Connection Error: " . ($db ? $db->connect_error : 'No DB object') . "\n", FILE_APPEND);
                echo json_encode(['success' => false, 'message' => 'Database connection failed']);
                exit;
            }
            
            // Sanitize for direct query
            $safe_status = $db->real_escape_string($status);
            $safe_id = intval($id);
            
            $sql = "UPDATE $table SET status = '$safe_status' WHERE id = $safe_id";
            @file_put_contents($logFile, "Executing SQL: $sql\n", FILE_APPEND);
            
            $result = $db->query($sql);
            
            if ($result) {
                @file_put_contents($logFile, "Query Success - Affected rows: " . $db->affected_rows . "\n", FILE_APPEND);
                echo json_encode(['success' => true, 'affected_rows' => $db->affected_rows]);
            } else {
                $error = $db->error;
                @file_put_contents($logFile, "Query Failed: $error\n", FILE_APPEND);
                echo json_encode(['success' => false, 'message' => 'Database error: ' . $error]);
            }
        } catch (Exception $e) {
            @file_put_contents($logFile, "Exception: " . $e->getMessage() . "\n", FILE_APPEND);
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
        $allowed_tables = ['categories'];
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

// Get all categories with website info
$categories = array();
$result = $db->query("SELECT c.*, w.website_name FROM categories c LEFT JOIN websites w ON c.website_id = w.id ORDER BY c.id ASC");
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}

// Get websites for dropdown
$websites = array();
$result = $db->query("SELECT id, website_name FROM websites WHERE status = 'enabled' ORDER BY website_name");
while ($row = $result->fetch_assoc()) {
    $websites[] = $row;
}

// Include categories view
include __DIR__ . '/../views/categories.php';
