<?php
/**
 * Database Configuration
 */

$db_config = array(
    'hostname' => 'localhost',
    'username' => 'root',
    'password' => 'password',
    'database' => 'multi_website_manager',
    'port' => 3306,
    'socket' => '/opt/lampp/var/mysql/mysql.sock',
    'dbdriver' => 'mysqli',
    'char_set' => 'utf8mb4',
    'dbcollat' => 'utf8mb4_unicode_ci',
    'swap_pre' => '',
    'encrypt' => FALSE,
    'compress' => FALSE,
    'stricton' => FALSE,
    'failover' => array(),
    'save_queries' => TRUE
);

// Create database connection
function get_db_connection() {
    global $db_config;
    
    // Try to connect with socket first (XAMPP/LAMP)
    $conn = @new mysqli(
        $db_config['hostname'],
        $db_config['username'],
        $db_config['password'],
        $db_config['database'],
        $db_config['port'],
        $db_config['socket']
    );
    
    // If socket connection fails, try without socket
    if ($conn->connect_error) {
        $conn = @new mysqli(
            $db_config['hostname'],
            $db_config['username'],
            $db_config['password'],
            $db_config['database'],
            $db_config['port']
        );
    }
    
    // If still failing, try 127.0.0.1 instead of localhost
    if ($conn->connect_error) {
        $conn = new mysqli(
            '127.0.0.1',
            $db_config['username'],
            $db_config['password'],
            $db_config['database'],
            $db_config['port']
        );
    }
    
    if ($conn->connect_error) {
        die("
        <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; background: #fee; border: 2px solid #c33; border-radius: 8px;'>
            <h2 style='color: #c33;'>⚠️ Database Connection Failed</h2>
            <p><strong>Error:</strong> " . $conn->connect_error . "</p>
            <h3>Troubleshooting Steps:</h3>
            <ol>
                <li>Make sure XAMPP/LAMP is running</li>
                <li>Check if MySQL is started: <code>sudo /opt/lampp/lampp status</code></li>
                <li>Start MySQL if needed: <code>sudo /opt/lampp/lampp startmysql</code></li>
                <li>Verify database exists: <code>mysql -u root -p -e 'SHOW DATABASES;'</code></li>
                <li>Import database if needed: <code>mysql -u root -p &lt; database.sql</code></li>
            </ol>
            <p><strong>Current Settings:</strong></p>
            <ul>
                <li>Host: " . $db_config['hostname'] . "</li>
                <li>User: " . $db_config['username'] . "</li>
                <li>Database: " . $db_config['database'] . "</li>
                <li>Port: " . $db_config['port'] . "</li>
            </ul>
        </div>
        ");
    }
    
    $conn->set_charset($db_config['char_set']);
    
    return $conn;
}
