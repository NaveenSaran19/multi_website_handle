<?php
/**
 * Marketing Controller
 */

if (!is_logged_in()) {
    redirect('/multiple%20web/admin/login');
}

$db = get_db_connection();

// Fetch unique customers from orders
$customers = array();
// Group by phone to avoid duplicates, take the most recent name
$query = "SELECT customer_name, customer_phone, MAX(created_at) as last_order 
          FROM orders 
          WHERE customer_phone IS NOT NULL AND customer_phone != '' 
          GROUP BY customer_phone 
          ORDER BY last_order DESC";

$result = $db->query($query);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $customers[] = $row;
    }
}

// Include view
include __DIR__ . '/../views/marketing.php';
?>
