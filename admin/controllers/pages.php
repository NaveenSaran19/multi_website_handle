<?php
/**
 * Pages Controller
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
$error = '';
$success = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_page'])) {
        $website_id = intval($_POST['website_id']);
        $page_title = clean_input($_POST['page_title']);
        $page_slug = generate_slug($page_title);
        $page_content = $_POST['page_content'];
        $is_index = isset($_POST['is_index']) ? 1 : 0;
        $status = clean_input($_POST['status']);
        
        $stmt = $db->prepare("INSERT INTO pages (website_id, page_title, page_slug, page_content, is_index, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssis", $website_id, $page_title, $page_slug, $page_content, $is_index, $status);
        
        if ($stmt->execute()) {
            $success = 'Page added successfully!';
        } else {
            $error = 'Error adding page: ' . $stmt->error;
        }
        $stmt->close();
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
            
            // Validate inputs
            if ($id <= 0) {
                echo json_encode(['success' => false, 'message' => 'Invalid ID']);
                exit;
            }
            
            // Whitelist allowed tables
            $allowed_tables = ['pages'];
            if (!in_array($table, $allowed_tables)) {
                echo json_encode(['success' => false, 'message' => 'Invalid table']);
                exit;
            }
            
            // Validate status - pages use 'published'/'draft' instead of 'active'/'inactive'
            if (!in_array($status, ['published', 'draft'])) {
                echo json_encode(['success' => false, 'message' => 'Invalid status']);
                exit;
            }
            
            // Check database connection
            if (!$db || $db->connect_error) {
                echo json_encode(['success' => false, 'message' => 'Database connection failed']);
                exit;
            }
            
            $stmt = $db->prepare("UPDATE $table SET status = ? WHERE id = ?");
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
        $allowed_tables = ['pages'];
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

// Get all pages
$pages = array();
$result = $db->query("SELECT p.*, w.website_name FROM pages p LEFT JOIN websites w ON p.website_id = w.id ORDER BY p.created_at DESC");
while ($row = $result->fetch_assoc()) {
    $pages[] = $row;
}

// Get websites for dropdown
$websites = array();
$result = $db->query("SELECT id, website_name FROM websites WHERE status = 'enabled' ORDER BY website_name");
while ($row = $result->fetch_assoc()) {
    $websites[] = $row;
}

// Include pages view
include __DIR__ . '/../views/pages.php';
