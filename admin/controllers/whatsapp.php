<?php
/**
 * WhatsApp Settings Controller
 */

if (!is_logged_in()) {
    redirect('/multiple%20web/admin/login');
}

$db = get_db_connection();
$error = '';
$success = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_whatsapp'])) {
        $website_id = intval($_POST['website_id']);
        $whatsapp_number = clean_input($_POST['whatsapp_number']);
        $default_message = $_POST['default_message'];
        $enable_whatsapp = isset($_POST['enable_whatsapp']) ? 1 : 0;
        
        // Check if settings exist
        $check_stmt = $db->prepare("SELECT id FROM whatsapp_settings WHERE website_id = ?");
        $check_stmt->bind_param("i", $website_id);
        $check_stmt->execute();
        $result = $check_stmt->get_result();
        
        if ($result->num_rows > 0) {
            // Update existing
            $stmt = $db->prepare("UPDATE whatsapp_settings SET whatsapp_number = ?, default_message = ?, enable_whatsapp = ? WHERE website_id = ?");
            $stmt->bind_param("ssii", $whatsapp_number, $default_message, $enable_whatsapp, $website_id);
        } else {
            // Insert new
            $stmt = $db->prepare("INSERT INTO whatsapp_settings (website_id, whatsapp_number, default_message, enable_whatsapp) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("issi", $website_id, $whatsapp_number, $default_message, $enable_whatsapp);
        }
        
        if ($stmt->execute()) {
            $success = 'WhatsApp settings updated successfully!';
        } else {
            $error = 'Error updating settings: ' . $stmt->error;
        }
        $stmt->close();
        $check_stmt->close();
    }
}

// Get all websites with their WhatsApp settings
$whatsapp_settings = array();
$result = $db->query("SELECT w.*, ws.whatsapp_number, ws.default_message, ws.enable_whatsapp FROM websites w LEFT JOIN whatsapp_settings ws ON w.id = ws.website_id ORDER BY w.website_name");
while ($row = $result->fetch_assoc()) {
    $whatsapp_settings[] = $row;
}

// Include WhatsApp settings view
include __DIR__ . '/../views/whatsapp.php';
