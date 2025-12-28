<?php
/**
 * Application Configuration
 */

// Base URL configuration
global $config;
$config = [];

// Dynamic Base URL
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$config['base_url'] = $protocol . '://' . $host . '/multiple%20web/';

// Session configuration
$config['sess_driver'] = 'files';
$config['sess_cookie_name'] = 'mwm_session';
$config['sess_expiration'] = 7200;
$config['sess_save_path'] = sys_get_temp_dir();
$config['sess_match_ip'] = FALSE;
$config['sess_time_to_update'] = 300;
$config['sess_regenerate_destroy'] = FALSE;

// Cookie configuration
$config['cookie_prefix'] = 'mwm_';
$config['cookie_domain'] = '';
$config['cookie_path'] = '/';
$config['cookie_secure'] = FALSE;
$config['cookie_httponly'] = TRUE;

// Security
$config['csrf_protection'] = TRUE;
$config['csrf_token_name'] = 'csrf_token';
$config['csrf_cookie_name'] = 'csrf_cookie';
$config['csrf_expire'] = 7200;

// Encryption key
$config['encryption_key'] = 'your-secret-encryption-key-change-this';

// Upload settings
$config['upload_path'] = BASEPATH . '/assets/uploads/';
$config['allowed_types'] = 'gif|jpg|jpeg|png|svg|webp';
$config['max_size'] = 5120; // 5MB

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
