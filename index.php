<?php
/**
 * Root Index File - Router
 * Redirects requests to appropriate sections
 */

// Define base path constant
define('BASEPATH', __DIR__);

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Get the request URI
$request_uri = $_SERVER['REQUEST_URI'];

// Decode URL to handle spaces properly
$decoded_uri = urldecode($request_uri);

// Try to determine base path automatically or use fallback
$base_path = '/multiple web';
if (strpos($decoded_uri, '/multiple web') !== 0) {
    // If it starts with something else, try to find where it is
    // This is useful if the folder name is different or accessed differently
}

// Remove base path from URI (handle both encoded and decoded)
$path = str_replace(['/multiple web', '/multiple%20web'], '', $request_uri);
$path = trim($path, '/');

// Use decoded path for logic but keep segments clean
$decoded_path = urldecode($path);

// FIX: Parse only the path component, ignoring query strings (e.g., ?page=shop)
$decoded_path_parts = explode('?', $decoded_path);
$clean_path = $decoded_path_parts[0];

$segments = explode('/', $clean_path);
$first_segment = $segments[0] ?? '';

// Route to appropriate section
// Only show root selector if no specific page is requested via query param
if ((empty($first_segment) || $first_segment === 'index.php') && !isset($_GET['page'])) {
    // Root - show available websites
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Multiple Website System</title>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            body {
                font-family: 'Inter', sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }
            .container {
                background: white;
                border-radius: 20px;
                padding: 3rem;
                max-width: 600px;
                width: 100%;
                box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            }
            h1 {
                color: #1e293b;
                margin-bottom: 1rem;
                font-size: 2rem;
            }
            p {
                color: #64748b;
                margin-bottom: 2rem;
                line-height: 1.6;
            }
            .links {
                display: flex;
                flex-direction: column;
                gap: 1rem;
            }
            a {
                display: block;
                padding: 1.25rem 1.5rem;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                text-decoration: none;
                border-radius: 12px;
                font-weight: 600;
                transition: all 0.3s ease;
                text-align: center;
            }
            a:hover {
                transform: translateY(-3px);
                box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
            }
            .secondary {
                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            }
            .info {
                background: #f8fafc;
                padding: 1.5rem;
                border-radius: 12px;
                margin-top: 2rem;
                border-left: 4px solid #667eea;
            }
            .info h3 {
                color: #1e293b;
                margin-bottom: 0.5rem;
                font-size: 1.125rem;
            }
            .info ul {
                color: #64748b;
                margin-left: 1.5rem;
            }
            .info li {
                margin-bottom: 0.5rem;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>🌐 Multiple Website System</h1>
            <p>Welcome! This is a multi-website management system. Choose where you'd like to go:</p>
            
            <div class="links">
                <a href="<?php echo $base_path; ?>/admin/">
                    🔐 Admin Panel
                </a>
                
                <?php
                // Try to connect to database and show websites
                require_once __DIR__ . '/application/config/database.php';
                $db = get_db_connection();
                
                if ($db) {
                    $result = $db->query("SELECT id, website_name, base_url FROM websites WHERE status = 'enabled' ORDER BY id");
                    
                    if ($result && $result->num_rows > 0) {
                        while ($site = $result->fetch_assoc()) {
                            $site_slug = strtolower(str_replace([' ', '-', '_'], '', $site['website_name']));
                            echo '<a href="' . $base_path . '/' . $site_slug . '/" class="secondary">';
                            echo '🌐 ' . htmlspecialchars($site['website_name']);
                            echo '</a>';
                        }
                    }
                }
                ?>
            </div>
            
            <div class="info">
                <h3>📚 Quick Links:</h3>
                <ul>
                    <li><strong>Admin Panel:</strong> Manage websites, products, and content</li>
                    <li><strong>Websites:</strong> View your live websites</li>
                    <li><strong>Documentation:</strong> Check the guides in the project folder</li>
                </ul>
            </div>
        </div>
    </body>
    </html>
    <?php
} else {
    // Website request - load website with forced ID
    require_once __DIR__ . '/application/config/database.php';
    
    // Get database connection
    $db = get_db_connection();
    
    if ($db) {
        // Get website by slug
        $site_slug = $first_segment;
        
        // Skip if this is the admin folder
        if ($site_slug === 'admin') {
            // Include admin index directly to interpret request
            // We need to adjust $_SERVER['REQUEST_URI'] or just let admin/index.php handle it?
            // admin/index.php uses REQUEST_URI.
            // If we are here, we are effectively handing over control.
            chdir(__DIR__ . '/admin'); // Change CWD so relative paths in admin/index.php work
            require_once __DIR__ . '/admin/index.php';
            exit;
        }

        // Efficiently fetch all enabled websites
        $result = $db->query("SELECT id, website_name FROM websites WHERE status = 'enabled'");
        
        $website_id = null;
        if ($result && $result->num_rows > 0) {
            while ($site = $result->fetch_assoc()) {
                // Generate variations of slug to match against
                $name_lower = strtolower($site['website_name']);
                
                // 1. Strict stripped (current logic): "Tech Store" -> "techstore"
                $slug_stripped = str_replace([' ', '-', '_'], '', $name_lower);
                
                // 2. Standard dashed (expected): "Tech Store" -> "tech-store"
                $slug_dashed = str_replace([' ', '_'], '-', $name_lower);
                $slug_dashed = preg_replace('/-+/', '-', $slug_dashed); // multi-dash to single
                
                // Check match against requested segment
                // We normalize the requested segment too just in case
                $request_norm = strtolower($site_slug);
                
                if ($request_norm === $slug_stripped || $request_norm === $slug_dashed) {
                    $website_id = $site['id'];
                    break;
                }
            }
        }
        
        if ($website_id) {
            // Define the website ID for the website router
            define('FORCED_WEBSITE_ID', $website_id);
            
            // Load the website
            require_once __DIR__ . '/website/index.php';
            exit;
        } else {
             // Check for Reserved Routes / Direct Access (e.g. /product/..., /shop)
             // If the first segment is a known controller or page, default to Website ID 1
             $reserved_routes = ['shop', 'cart', 'checkout', 'my-account', 'login', 'register', 'product', 'category', 'home', 'about', 'contact', 'search'];
             
             if (in_array(strtolower($site_slug), $reserved_routes) || empty($site_slug)) {
                 define('FORCED_WEBSITE_ID', 1); // Default to Main Site
                 define('SKIP_SEGMENT_SHIFT', true); // Tell router NOT to shift the first segment
                 require_once __DIR__ . '/website/index.php';
                 exit;
             }

            // Website not found - show 404
            http_response_code(404);
            echo '<!DOCTYPE html>
            <html><head><title>Website Not Found</title>
            <style>
                body { font-family: Arial; text-align: center; padding: 50px; background: #f5f5f5; }
                h1 { color: #e74c3c; }
                p { color: #666; }
                a { color: #3498db; text-decoration: none; }
            </style></head><body>
            <h1>404 - Website Not Found</h1>
            <p>The website "' . htmlspecialchars($site_slug) . '" does not exist.</p>
            <p><a href="' . $base_path . '/">← Back to Home</a></p>
            </body></html>';
            exit;
        }
    }
}
?>
