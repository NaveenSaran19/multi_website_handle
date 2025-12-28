<?php
// website/actions/place_order.php

// Define BASEPATH (adjust logic as needed if this is direct entry)
define('BASEPATH', true);

// Include dependencies
require_once __DIR__ . '/../../application/config/config.php';
require_once __DIR__ . '/../../application/config/database.php';
require_once __DIR__ . '/../../application/helpers/common_helper.php';

// Allow CORS if needed, or just standard headers
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$db = get_db_connection();
if ($db->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// Get raw JSON input if sent as JSON, or use $_POST
$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    $input = $_POST;
}

// Validate Inputs
$website_id = intval($input['website_id'] ?? 0);
$customer_name = clean_input($input['name'] ?? '');
$customer_phone = clean_input($input['phone'] ?? '');
$customer_address = clean_input($input['address'] ?? '');

$items = $input['items'] ?? [];
$single_product_id = intval($input['product_id'] ?? 0);

if (!$website_id || (empty($items) && !$single_product_id) || empty($customer_name) || empty($customer_phone)) {
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields (Name, Phone) and ensure cart is not empty.']);
    exit;
}

// Normalize items to array
if (empty($items) && $single_product_id) {
    // Fetch single product details to get price/name
    $stmt = $db->prepare("SELECT * FROM products WHERE id = ? AND website_id = ?");
    $stmt->bind_param("ii", $single_product_id, $website_id);
    $stmt->execute();
    $prod = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($prod) {
        $items = [[
            'product_id' => $prod['id'],
            'product_name' => $prod['product_name'],
            'price' => $prod['price'],
            'quantity' => 1
        ]];
    } else {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        exit;
    }
}

// Create Order UID
$order_uid = '#ORD' . date('YmdHis') . rand(100, 999);
$total_amount = 0;

// Calculate total first (or trust frontend? Better to re-fetch prices but for now trust if robust enough, or re-fetch)
// Let's re-fetch details for security if items passed just IDs, but cart system passes full object.
// We will iterate and insert.

// Insert Order (Initial total 0, update later)
$sqlOrder = "INSERT INTO orders (website_id, order_uid, customer_name, customer_phone, shipping_address, total_amount, order_status, created_at) VALUES (?, ?, ?, ?, ?, ?, 'pending', NOW())";
$stmt = $db->prepare($sqlOrder);
// We'll update total_amount after processing items
$initial_total = 0.00; 
$stmt->bind_param("issssd", $website_id, $order_uid, $customer_name, $customer_phone, $customer_address, $initial_total);

if ($stmt->execute()) {
    $order_id = $stmt->insert_id;
    $final_total = 0;
    
    $sqlItem = "INSERT INTO order_items (order_id, product_name, price, quantity, subtotal) VALUES (?, ?, ?, ?, ?)";
    $stmtItem = $db->prepare($sqlItem);

    $whatsapp_items_text = "";
    
    foreach ($items as $item) {
        // Ideally verify price from DB. For now assuming item has correct data or we fetch.
        // If simple cart, let's fetch by ID if possible.
        // Cart JS sends: id, product_name, price, quantity
        $p_id = intval($item['id'] ?? $item['product_id']);
        $qty = intval($item['quantity'] ?? 1);
        
        // Secure price fetch
        $pRes = $db->query("SELECT price, product_name FROM products WHERE id = $p_id");
        if($pRes && $pRow = $pRes->fetch_assoc()){
            $price = $pRow['price'];
            $p_name = $pRow['product_name'];
        } else {
            $price = floatval($item['price']); // Fallback
            $p_name = $item['product_name'];
        }

        $subtotal = $price * $qty;
        $final_total += $subtotal;
        
        $stmtItem->bind_param("isdid", $order_id, $p_name, $price, $qty, $subtotal);
        $stmtItem->execute();
        
        // Match user requested format
        $whatsapp_items_text .= "* $p_name (x$qty) - " . format_price($subtotal) . "\n";
    }
    $stmtItem->close();

    // Update Order Total
    $db->query("UPDATE orders SET total_amount = $final_total WHERE id = $order_id");

    // Create Notification
    try {
        $notif_title = "New Order: $order_uid";
        $notif_msg = "$customer_name placed an order for " . format_price($final_total);
        $stmtNotif = $db->prepare("INSERT INTO notifications (website_id, title, message, notification_type, related_id, is_read, created_at) VALUES (?, ?, ?, 'order', ?, 0, NOW())");
        if ($stmtNotif) {
            $stmtNotif->bind_param("issi", $website_id, $notif_title, $notif_msg, $order_id);
            $stmtNotif->execute();
            $stmtNotif->close();
        }
    } catch (Exception $e) {
        // Silently fail for notification to not block order
    }

    // Get WhatsApp Settings from WEBSITES table
    $waRes = $db->query("SELECT website_name, whatsapp_number, whatsapp_msg, enable_whatsapp FROM websites WHERE id = $website_id LIMIT 1");
    $siteSettings = $waRes->fetch_assoc();
    
    if ($siteSettings && $siteSettings['whatsapp_number'] && $siteSettings['enable_whatsapp']) {
        // Prepare Data for Placeholders
        $website_name = $siteSettings['website_name'];
        $product_names = array_column($items, 'product_name');
        $product_str = implode(", ", $product_names);
        
        // Try to get category of first product
        $first_prod_id = $items[0]['product_id'] ?? 0;
        $category_name = "General"; 
        if ($first_prod_id) {
             $catRes = $db->query("SELECT c.category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = $first_prod_id");
             if ($catRes && $catRow = $catRes->fetch_assoc()) {
                 $category_name = $catRow['category_name'];
             }
        }
        
        $price_str = format_price($final_total);

        // Check if custom template exists
        $template = $siteSettings['whatsapp_msg'];
        
        // Define placeholders
        $placeholders = [
            '{website}' => $website_name,
            '{category}' => $category_name,
            '{product}' => $product_str,
            '{price}' => $price_str,
            '{customer_name}' => $customer_name,
            '{order_ref}' => $order_uid,
            '{order_number}' => $order_uid,
            '{order_id}' => $order_id
        ];

        if (!empty($template)) {
            // Use Custom Template
            $message = $template;
            foreach ($placeholders as $key => $val) {
                $message = str_replace($key, $val, $message);
            }
            
            // Append address/details if not present in template (optional)
             // Cleaned up as requested
             $message .= "\n\nName: $customer_name\nAddress: $customer_address\nItems:\n" . $whatsapp_items_text;

        } else {
            // Default Fallback using User Requested Template Style
            // Default Fallback using User Requested Template Style (Clean Text)
            $message = "*" . mb_strtoupper($website_name) . "*\n";
            $message .= "* New Order Alert *\n";
            $message .= "━━━━━━━━━━━━━━━━━━━━\n\n";
            $message .= "Order ID: $order_uid\n\n";
            
            $message .= "Customer Info:\n";
            $message .= "Name: $customer_name\n";
            $message .= "Phone: $customer_phone\n";
            $message .= "Address: $customer_address\n\n";
            
            $message .= "━━━━━━━━━━━━━━━━━━━━\n\n";
            $message .= "Items:\n";
            $message .= $whatsapp_items_text . "\n";
            
            $message .= "━━━━━━━━━━━━━━━━━━━━\n";
            // Note: Delivery charge is not currently calculated in backend, so omitting fixed charge
            $message .= "Total Amount: $price_str\n";
            $message .= "Pay on Delivery\n\n";
            
            $message .= "Thank you for choosing $website_name!";
        }
        
        $whatsapp_url = generate_whatsapp_url($siteSettings['whatsapp_number'], $message);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Order placed successfully!',
            'whatsapp_url' => $whatsapp_url,
            'order_uid' => $order_uid
        ]);
    } else {
        // WhatsApp disabled or execution failure
         echo json_encode([
            'success' => true, 
             'message' => 'Order saved internally. WhatsApp integration is disabled.',
             'whatsapp_url' => '#'
         ]);
    }

} else {
    echo json_encode(['success' => false, 'message' => 'Error saving order: ' . $stmt->error]);
}
$stmt->close();
?>
