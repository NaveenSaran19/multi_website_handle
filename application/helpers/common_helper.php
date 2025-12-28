<?php
/**
 * Core Helper Functions
 */

// Get base URL
function base_url($path = '') {
    global $config;
    $base = $config['base_url'] ?? '/multiple%20web/';
    
    // Dynamic host detection to fix localhost vs 127.0.0.1 issues
    if (isset($_SERVER['HTTP_HOST'])) {
        $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
        $current_base = $protocol . "://" . $_SERVER['HTTP_HOST'] . "/multiple%20web/";
        // If config base url contains localhost/127.0.0.1, override it with current host to match
        if (strpos($base, 'localhost') !== false || strpos($base, '127.0.0.1') !== false) {
             $base = $current_base;
        }
    }
    
    return rtrim($base, '/') . '/' . ltrim($path, '/');
}

// Get asset URL
function asset_url($path = '') {
    return base_url('assets/' . ltrim($path, '/'));
}

// Get website asset URL
function website_asset_url($path = '') {
    return base_url('website/assets/' . ltrim($path, '/'));
}

// Start session if not already started
function init_session() {
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
}

// Check if user is logged in
function is_logged_in() {
    init_session();
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

// Redirect helper
function redirect($url) {
    header("Location: " . $url);
    exit;
}

// Sanitize input
function clean_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Generate slug from string
function generate_slug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    $string = trim($string, '-');
    return $string;
}

// Format price
function format_price($price) {
    return '₹' . number_format($price, 2);
}

// Time ago function
function time_ago($datetime) {
    $timestamp = strtotime($datetime);
    $difference = time() - $timestamp;
    
    if ($difference < 60) {
        return $difference . ' seconds ago';
    } elseif ($difference < 3600) {
        return floor($difference / 60) . ' minutes ago';
    } elseif ($difference < 86400) {
        return floor($difference / 3600) . ' hours ago';
    } elseif ($difference < 604800) {
        return floor($difference / 86400) . ' days ago';
    } else {
        return date('M d, Y', $timestamp);
    }
}

// Generate WhatsApp URL
function generate_whatsapp_url($phone, $message) {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    // Decode any HTML entities (e.g. &amp; -> &) derived from clean_input
    $message = htmlspecialchars_decode($message, ENT_QUOTES);
    // Use rawurlencode (RFC 3986) to encode spaces as %20 instead of +, which is more compatible
    $encoded_message = rawurlencode($message);
    return "https://wa.me/{$phone}?text={$encoded_message}";
}

// Replace message placeholders
function replace_message_placeholders($message, $data) {
    foreach ($data as $key => $value) {
        $message = str_replace('{' . $key . '}', $value, $message);
    }
    return $message;
}

// Upload file helper
function upload_file($file, $upload_dir = 'uploads/') {
    // Ensure upload_dir ends with /
    $upload_dir = rtrim($upload_dir, '/') . '/';
    // Fix: Remove hardcoded 'uploads/' to prevent double nesting (assets/uploads/uploads/...)
    $target_dir = BASEPATH . "/assets/" . $upload_dir;
    
    // Create directory if it doesn't exist
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $new_filename = uniqid() . '_' . time() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    // Check file size (5MB max)
    if ($file["size"] > 5242880) {
        return false;
    }
    
    // Allow certain file formats
    $allowed_types = array('jpg', 'jpeg', 'png', 'gif', 'svg', 'webp');
    if (!in_array($file_extension, $allowed_types)) {
        return false;
    }
    
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        // Return relative path so asset_url() works correctly
        return $upload_dir . $new_filename;
    } else {
        return false;
    }
}

// Get website by host
function get_website_by_host($host) {
    $db = get_db_connection();
    $stmt = $db->prepare("SELECT * FROM websites WHERE base_url = ? AND status = 'enabled' LIMIT 1");
    $stmt->bind_param("s", $host);
    $stmt->execute();
    $result = $stmt->get_result();
    $website = $result->fetch_assoc();
    $stmt->close();
    return $website;
}
 
// Create notification
function create_notification($website_id, $type, $title, $message, $related_id = null) {
    $db = get_db_connection();
    $stmt = $db->prepare("INSERT INTO notifications (website_id, notification_type, title, message, related_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isssi", $website_id, $type, $title, $message, $related_id);
    $result = $stmt->execute();
    $stmt->close();
    return $result;
}

// Get unread notification count
function get_unread_notification_count() {
    $db = get_db_connection();
    $result = $db->query("SELECT COUNT(*) as count FROM notifications WHERE is_read = 0");
    $row = $result->fetch_assoc();
    return $row['count'];
}

// Password hash helper
function hash_password($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

// Password verify helper
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}
