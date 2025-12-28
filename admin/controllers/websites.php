<?php
/**
 * Websites Controller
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
    if (isset($_POST['add_website'])) {
        $website_name = clean_input($_POST['website_name']);
        $base_url = clean_input($_POST['base_url']);
        $website_type = clean_input($_POST['website_type']);
        if ($website_type === 'custom' && !empty($_POST['custom_website_type'])) {
            $website_type = clean_input($_POST['custom_website_type']);
        }
        $meta_title = clean_input($_POST['meta_title']);
        $meta_description = clean_input($_POST['meta_description']);
        $email = clean_input($_POST['email'] ?? '');
        $phone = clean_input($_POST['phone'] ?? '');
        $phone = clean_input($_POST['phone'] ?? '');
        $address = clean_input($_POST['address'] ?? '');
        $gst_number = clean_input($_POST['gst_number'] ?? '');
        // Do NOT use clean_input for CSS/JS as it strips tags/quotes needed for code.
        // Use standard POST but be careful about XSS if displaying in admin (frontend is trusted admin usage).
        // Since this is for admin to put code on THEIR site, we allow it.
        $custom_css = $_POST['custom_css'] ?? '';
        $custom_js = $_POST['custom_js'] ?? '';
        $font_family = clean_input($_POST['font_family'] ?? 'Inter');
        $hero_title = clean_input($_POST['hero_title'] ?? '');
        $hero_text = clean_input($_POST['hero_text'] ?? '');
        $hero_btn_text = clean_input($_POST['hero_btn_text'] ?? '');
        $hero_btn_url = clean_input($_POST['hero_btn_url'] ?? '');
        $status = clean_input($_POST['status']);
        

        // New Fields
        $instagram_url = clean_input($_POST['instagram_url'] ?? '');
        $facebook_url = clean_input($_POST['facebook_url'] ?? '');
        $youtube_url = clean_input($_POST['youtube_url'] ?? '');
        $whatsapp_number = clean_input($_POST['whatsapp_number'] ?? '');
        $whatsapp_msg = clean_input($_POST['whatsapp_msg'] ?? '');

        // Handle Hero Image Upload
        $hero_image = '';
        if (isset($_FILES['hero_image']) && $_FILES['hero_image']['error'] == 0) {
            $uploaded = upload_file($_FILES['hero_image'], 'hero');
            if ($uploaded) {
                $hero_image = $uploaded;
            }
        }
        
        // Handle Logo Upload
        $logo = '';
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
            $uploaded_logo = upload_file($_FILES['logo'], 'uploads/logos');
            if ($uploaded_logo) {
                $logo = basename($uploaded_logo);
            }
        }

        $stmt = $db->prepare("INSERT INTO websites (website_name, base_url, website_type, meta_title, meta_description, email, phone, address, gst_number, custom_css, custom_js, font_family, hero_title, hero_text, hero_btn_text, hero_btn_url, hero_image, logo, instagram_url, facebook_url, youtube_url, whatsapp_number, whatsapp_msg, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssssssssssssssssssss", $website_name, $base_url, $website_type, $meta_title, $meta_description, $email, $phone, $address, $gst_number, $custom_css, $custom_js, $font_family, $hero_title, $hero_text, $hero_btn_text, $hero_btn_url, $hero_image, $logo, $instagram_url, $facebook_url, $youtube_url, $whatsapp_number, $whatsapp_msg, $status);
        
        if ($stmt->execute()) {
            $website_id = $stmt->insert_id;
            
            // Create default WhatsApp settings (Legacy support)
            $default_message = $whatsapp_msg ?: "Hello Admin,\nI want to inquire about:\nWebsite: {website}\nCategory: {category}";
            $whatsapp_num_legacy = $whatsapp_number ?: '0000000000';
            $whatsapp_stmt = $db->prepare("INSERT INTO whatsapp_settings (website_id, whatsapp_number, default_message) VALUES (?, ?, ?)");
            $whatsapp_stmt->bind_param("iss", $website_id, $whatsapp_num_legacy, $default_message);
            $whatsapp_stmt->execute();
            $whatsapp_stmt->close();
            
            $success = 'Website added successfully!';
        } else {
            $error = 'Error adding website: ' . $stmt->error;
        }
        $stmt->close();
    }
    
    if (isset($_POST['update_website'])) {
        $id = intval($_POST['id']);
        $website_name = clean_input($_POST['website_name']);
        $base_url = clean_input($_POST['base_url']);
        $website_type = clean_input($_POST['website_type']);
        if ($website_type === 'custom' && !empty($_POST['custom_website_type'])) {
            $website_type = clean_input($_POST['custom_website_type']);
        }
        $meta_title = clean_input($_POST['meta_title']);
        $meta_description = clean_input($_POST['meta_description']);
        $email = clean_input($_POST['email'] ?? '');
        $phone = clean_input($_POST['phone'] ?? '');
        $phone = clean_input($_POST['phone'] ?? '');
        $address = clean_input($_POST['address'] ?? '');
        $gst_number = clean_input($_POST['gst_number'] ?? '');
        $custom_css = $_POST['custom_css'] ?? '';
        $custom_js = $_POST['custom_js'] ?? '';
        $font_family = clean_input($_POST['font_family'] ?? 'Inter');
        $hero_title = clean_input($_POST['hero_title'] ?? '');
        $hero_text = clean_input($_POST['hero_text'] ?? '');
        $hero_btn_text = clean_input($_POST['hero_btn_text'] ?? '');
        $hero_btn_url = clean_input($_POST['hero_btn_url'] ?? '');
        $status = clean_input($_POST['status']);
        
        $instagram_url = clean_input($_POST['instagram_url'] ?? '');
        $facebook_url = clean_input($_POST['facebook_url'] ?? '');
        $youtube_url = clean_input($_POST['youtube_url'] ?? '');
        $whatsapp_number = clean_input($_POST['whatsapp_number'] ?? '');
        $whatsapp_msg = clean_input($_POST['whatsapp_msg'] ?? '');
        
        // Handle Hero Image Upload (Update)
        $hero_image_sql = "";
        $params = [$website_name, $base_url, $website_type, $meta_title, $meta_description, $email, $phone, $address, $gst_number, $custom_css, $custom_js, $font_family, $hero_title, $hero_text, $hero_btn_text, $hero_btn_url, $instagram_url, $facebook_url, $youtube_url, $whatsapp_number, $whatsapp_msg, $status, $id];
        $types = "ssssssssssssssssssssssi";
        
        if (isset($_FILES['hero_image']) && $_FILES['hero_image']['error'] == 0) {
            $uploaded = upload_file($_FILES['hero_image'], 'hero');
            if ($uploaded) {
                $hero_image_sql = ", hero_image = ?";
                array_splice($params, 21, 0, $uploaded); // Insert before status
                $types = "sssssssssssssssssssssssi";
            }
        }
        
        // Handle Logo Upload (Update)
        $logo_sql = "";
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
            $uploaded_logo = upload_file($_FILES['logo'], 'uploads/logos');
            if ($uploaded_logo) {
                $logo_val = basename($uploaded_logo);
                $logo_sql = ", logo = ?";
                // Insert before status (which is at index 20 initially, but if hero added, might be 21)
                // Let's find index of status in params (it's always the 2nd to last item, before ID)
                // Safer: Just array_splice relative to end. -2 is before status, -1 is before ID.
                // Status is at params[count-2], ID is params[count-1].
                // We want to insert BEFORE status.
                array_splice($params, count($params)-2, 0, $logo_val);
                $types = substr($types, 0, -1) . "si"; // Add string type
            }
        }
        
        $sql = "UPDATE websites SET website_name = ?, base_url = ?, website_type = ?, meta_title = ?, meta_description = ?, email = ?, phone = ?, address = ?, gst_number = ?, custom_css = ?, custom_js = ?, font_family = ?, hero_title = ?, hero_text = ?, hero_btn_text = ?, hero_btn_url = ?, instagram_url=?, facebook_url=?, youtube_url=?, whatsapp_number=?, whatsapp_msg=?" . $hero_image_sql . $logo_sql . ", status = ? WHERE id = ?";
        
        $stmt = $db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        
        if ($stmt->execute()) {
            $success = 'Website updated successfully!';
        } else {
            $error = 'Error updating website: ' . $stmt->error;
        }
        $stmt->close();
    }
    
    if (isset($_POST['delete_website'])) {
        $id = intval($_POST['id']);
        $stmt = $db->prepare("DELETE FROM websites WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $success = 'Website deleted successfully!';
        } else {
            $error = 'Error deleting website: ' . $stmt->error;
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
            
            // Whitelist allowed tables for security
            $allowed_tables = ['websites', 'categories', 'products', 'pages'];
            if (!in_array($table, $allowed_tables)) {
                echo json_encode(['success' => false, 'message' => 'Invalid table']);
                exit;
            }
            
            // Validate status - websites use 'enabled'/'disabled'
            if (!in_array($status, ['enabled', 'disabled'])) {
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
        $allowed_tables = ['websites', 'categories', 'products', 'pages', 'orders'];
        if (!in_array($table, $allowed_tables)) {
            echo json_encode(['success' => false, 'message' => 'Invalid table']);
            exit;
        }
        
        if (empty($ids)) {
            echo json_encode(['success' => false, 'message' => 'No items selected']);
            exit;
        }
        
        // Sanitize IDs
        $ids = array_map('intval', $ids);
        $ids_string = implode(',', $ids);
        
        // Delete query
        $sql = "DELETE FROM $table WHERE id IN ($ids_string)";
        
        if ($db->query($sql)) {
            echo json_encode(['success' => true, 'count' => count($ids)]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $db->error]);
        }
        exit;
    }
}

// Get all websites
$websites = array();
$result = $db->query("SELECT * FROM websites ORDER BY id ASC");
while ($row = $result->fetch_assoc()) {
    $websites[] = $row;
}

// Include websites view
include __DIR__ . '/../views/websites.php';
