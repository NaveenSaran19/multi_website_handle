<?php
/**
 * Settings Controller
 */

if (!is_logged_in()) {
    redirect('/multiple%20web/admin/login');
}

$db = get_db_connection();
$error = '';
$success = '';

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if ($new_password !== $confirm_password) {
        $error = 'New passwords do not match';
    } else {
        $admin_id = $_SESSION['admin_id'];
        $stmt = $db->prepare("SELECT password FROM admins WHERE id = ?");
        $stmt->bind_param("i", $admin_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        
        if (verify_password($current_password, $admin['password'])) {
            $new_hash = hash_password($new_password);
            $update_stmt = $db->prepare("UPDATE admins SET password = ? WHERE id = ?");
            $update_stmt->bind_param("si", $new_hash, $admin_id);
            
            if ($update_stmt->execute()) {
                $success = 'Password changed successfully!';
            } else {
                $error = 'Error changing password';
            }
            $update_stmt->close();
        } else {
            $error = 'Current password is incorrect';
        }
        $stmt->close();
    }
}

// Handle Website Content Update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_website_content'])) {
    $id = intval($_POST['website_id']);
    // Fields: Email, Phone, Address, Socials, Hero, CSS/JS, Meta
    
    $email = clean_input($_POST['email'] ?? '');
    $phone = clean_input($_POST['phone'] ?? '');
    $address = clean_input($_POST['address'] ?? '');
    $custom_css = $_POST['custom_css'] ?? '';
    $custom_js = $_POST['custom_js'] ?? '';
    $hero_title = clean_input($_POST['hero_title'] ?? '');
    $hero_text = clean_input($_POST['hero_text'] ?? '');
    $hero_btn_text = clean_input($_POST['hero_btn_text'] ?? '');
    $hero_btn_url = clean_input($_POST['hero_btn_url'] ?? '');
    $meta_title = clean_input($_POST['meta_title'] ?? '');
    $meta_description = clean_input($_POST['meta_description'] ?? '');
    $about_title = clean_input($_POST['about_title'] ?? '');
    $about_text = clean_input($_POST['about_text'] ?? ''); // Our Story
    $font_family = clean_input($_POST['font_family'] ?? 'Inter');
    $status = clean_input($_POST['status'] ?? 'enabled');
    
    $instagram_url = clean_input($_POST['instagram_url'] ?? '');
    $facebook_url = clean_input($_POST['facebook_url'] ?? '');
    $youtube_url = clean_input($_POST['youtube_url'] ?? '');
    $whatsapp_number = clean_input($_POST['whatsapp_number'] ?? '');
    $whatsapp_msg = clean_input($_POST['whatsapp_msg'] ?? '');
    $enable_whatsapp = isset($_POST['enable_whatsapp']) ? 1 : 0;
    
    // Handle Hero Image
    $hero_image_sql = "";
    // Params: ..., whatsapp_msg, enable_whatsapp, id
    $params = [$email, $phone, $address, $custom_css, $custom_js, $hero_title, $hero_text, $hero_btn_text, $hero_btn_url, $meta_title, $meta_description, $about_title, $about_text, $font_family, $status, $instagram_url, $facebook_url, $youtube_url, $whatsapp_number, $whatsapp_msg, $enable_whatsapp, $id];
    $types = "ssssssssssssssssssssii"; // Added 'i' for enable_whatsapp

    if (isset($_FILES['hero_image']) && $_FILES['hero_image']['error'] == 0) {
        $uploaded = upload_file($_FILES['hero_image'], 'hero');
        if ($uploaded) {
            $hero_image_sql = ", hero_image = ?";
            // Insert uploaded filename before ID (last param)
            array_splice($params, 20, 0, $uploaded);
            $types = "sssssssssssssssssssssi";
        }
    }

    // Handle About Image
    $about_image_sql = "";
    if (isset($_FILES['about_image']) && $_FILES['about_image']['error'] == 0) {
        $uploaded_about = upload_file($_FILES['about_image'], 'about');
        if ($uploaded_about) {
            $about_image_sql = ", about_image = ?";
            // Insert uploaded filename before ID (last param)
            // Note: If hero image was uploaded, params length increased.
            // But we can just push it before ID or append to SET clause logic carefully.
            // Safer strategy: Bind it dynamically.
            
            // Let's simple append to params BEFORE the ID (last element)
            array_splice($params, count($params)-1, 0, $uploaded_about);
            // Fix: Insert 's' before the last character (which is 'i' for ID)
            $types = substr($types, 0, -1) . "si";
        }
    }
    
    // Handle Logo
    $logo_sql = "";
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] == 0) {
        // Upload to assets/uploads/logos/
        // Note: helper uploads to assets/{dir}, so pass 'uploads/logos'
        $uploaded_logo = upload_file($_FILES['logo'], 'uploads/logos');
        // helper returns 'uploads/logos/filename.jpg'
        
        // But header.php does: asset_url('uploads/logos/' . $website['logo'])
        // This means database should ONLY store the filename, NOT the path.
        // Let's check upload_file again.
        // upload_file returns "$upload_dir . $new_filename".
        // So db gets "uploads/logos/file.jpg".
        // Header expects just "file.jpg".
        // Use basename() to store just filename.
        
        if ($uploaded_logo) {
            $logo_filename = basename($uploaded_logo);
            $logo_sql = ", logo = ?";
            
            // Insert into params before ID
            array_splice($params, count($params)-1, 0, $logo_filename);
            
            // Update types: insert 's' before 'i'
            $types = substr($types, 0, -1) . "si";
        }
    }

    $sql = "UPDATE websites SET email=?, phone=?, address=?, custom_css=?, custom_js=?, hero_title=?, hero_text=?, hero_btn_text=?, hero_btn_url=?, meta_title=?, meta_description=?, about_title=?, about_text=?, font_family=?, status=?, instagram_url=?, facebook_url=?, youtube_url=?, whatsapp_number=?, whatsapp_msg=?, enable_whatsapp=? $hero_image_sql $about_image_sql $logo_sql WHERE id=?";
    
    $stmt = $db->prepare($sql);
    $stmt->bind_param($types, ...$params);
    
    if ($stmt->execute()) {
        $success = 'Website content updated successfully!';
    } else {
        $error = 'Error updating website: ' . $stmt->error;
    }
    $stmt->close();
}

// Get admin info
$admin_info = array();
$stmt = $db->prepare("SELECT * FROM admins WHERE id = ?");
$stmt->bind_param("i", $_SESSION['admin_id']);
$stmt->execute();
$result = $stmt->get_result();
$admin_info = $result->fetch_assoc();
$stmt->close();

// Get ALL website data for the JS to populate the form
$websites = array();
$web_res = $db->query("SELECT * FROM websites WHERE status = 'enabled' ORDER BY website_name");
while ($row = $web_res->fetch_assoc()) {
    $websites[] = $row;
}

// Include settings view
include __DIR__ . '/../views/settings.php';
