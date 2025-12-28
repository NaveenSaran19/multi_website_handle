<?php
/**
 * Products Controller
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
    if (isset($_POST['add_product'])) {
        $website_id = intval($_POST['website_id']);
        $category_id = intval($_POST['category_id']);
        $product_name = clean_input($_POST['product_name']);
        $slug = generate_slug($product_name);
        $original_price = !empty($_POST['original_price']) ? floatval($_POST['original_price']) : null;
        $price = floatval($_POST['price']);
        $description = $_POST['description'];
        $short_description = ''; // Removed from form
        $stock_status = clean_input($_POST['stock_status']);
        $status = clean_input($_POST['status']);
        
        // Handle image upload
        $product_image = '';
        if (isset($_FILES['product_image']) && !empty($_FILES['product_image']['name'])) {
            if ($_FILES['product_image']['error'] === 0) {
                $upload_result = upload_file($_FILES['product_image'], 'uploads/products/');
                if ($upload_result !== false) {
                    $product_image = $upload_result;
                } else {
                    $error = 'Image upload failed. Check directory permissions.';
                }
            } else {
                 $error = 'Upload Error: Code ' . $_FILES['product_image']['error'];
            }
        }
        
        if (empty($error)) {
            $stmt = $db->prepare("INSERT INTO products (website_id, category_id, product_name, slug, original_price, price, product_image, description, short_description, stock_status, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iissdssssss", $website_id, $category_id, $product_name, $slug, $original_price, $price, $product_image, $description, $short_description, $stock_status, $status);
            
            if ($stmt->execute()) {
                $success = 'Product added successfully!';
                
                // Create notification
                create_notification($website_id, 'system', 'New Product Added', "Product '{$product_name}' has been added");
            } else {
                $error = 'Error adding product: ' . $stmt->error;
            }
            $stmt->close();
        }
    }

    if (isset($_POST['update_product'])) {
        $id = intval($_POST['id']);
        $website_id = intval($_POST['website_id']);
        $category_id = intval($_POST['category_id']);
        $product_name = clean_input($_POST['product_name']);
        $slug = generate_slug($product_name);
        $original_price = !empty($_POST['original_price']) ? floatval($_POST['original_price']) : null;
        $price = floatval($_POST['price']);
        $description = $_POST['description'];
        $short_description = ''; // Removed from form
        $stock_status = clean_input($_POST['stock_status']);
        $status = clean_input($_POST['status']);
        
        // Handle image upload
        $product_image_sql = "";
        $types = "iissdsssssi"; // types for bind_param (11 chars)
        $params = [$website_id, $category_id, $product_name, $slug, $original_price, $price, $description, $short_description, $stock_status, $status, $id];
        
        if (isset($_FILES['product_image']) && !empty($_FILES['product_image']['name'])) {
            if ($_FILES['product_image']['error'] === 0) {
                $upload_result = upload_file($_FILES['product_image'], 'uploads/products/');
                if ($upload_result !== false) {
                    $product_image_sql = ", product_image = ?";
                    // Insert product_image into params array at correct position (after price)
                    array_splice($params, 6, 0, $upload_result);
                    $types = "iissdssssssi"; // Update types string (12 chars)
                } else {
                    $error = 'Image upload failed. Check directory permissions.';
                }
            } else {
                 $error = 'Upload Error: Code ' . $_FILES['product_image']['error'];
            }
        }
        
        if (empty($error)) {
            $sql = "UPDATE products SET website_id=?, category_id=?, product_name=?, slug=?, original_price=?, price=? $product_image_sql, description=?, short_description=?, stock_status=?, status=? WHERE id=?";
            $stmt = $db->prepare($sql);
            
            // Dynamic binding
            $stmt->bind_param($types, ...$params);
            
            if ($stmt->execute()) {
                $success = 'Product updated successfully!';
            } else {
                $error = 'Error updating product: ' . $stmt->error;
            }
            $stmt->close();
        }
    }
    
    if (isset($_POST['delete_product'])) {
        $id = intval($_POST['id']);
        $stmt = $db->prepare("DELETE FROM products WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $success = 'Product deleted successfully!';
        } else {
            $error = 'Error deleting product: ' . $stmt->error;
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
            $allowed_tables = ['products'];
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
        $allowed_tables = ['products'];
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

// Get all products with website and category info
$products = array();
$result = $db->query("SELECT p.*, w.website_name, c.category_name FROM products p LEFT JOIN websites w ON p.website_id = w.id LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id ASC");
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

// Get websites for dropdown
$websites = array();
$result = $db->query("SELECT id, website_name FROM websites WHERE status = 'enabled' ORDER BY website_name");
while ($row = $result->fetch_assoc()) {
    $websites[] = $row;
}

// Get categories for dropdown
$categories = array();
$result = $db->query("SELECT id, website_id, category_name FROM categories WHERE status = 'active' ORDER BY category_name");
while ($row = $result->fetch_assoc()) {
    $categories[] = $row;
}

// Include products view
include __DIR__ . '/../views/products.php';
