<?php
/**
 * Notifications Controller
 */

if (!is_logged_in()) {
    redirect('/multiple%20web/admin/login');
}

$db = get_db_connection();

// Mark notification as read
if (isset($_GET['mark_read']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $db->prepare("UPDATE notifications SET is_read = 1 WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    redirect('notifications');
}

// Delete notification
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $stmt = $db->prepare("DELETE FROM notifications WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    redirect('notifications');
}

// Get all notifications
$notifications = array();
$result = $db->query("SELECT n.*, w.website_name, w.whatsapp_msg,
                      o.customer_phone AS order_customer_phone, o.customer_name AS order_customer_name, o.order_uid 
                      FROM notifications n 
                      LEFT JOIN websites w ON n.website_id = w.id 
                      LEFT JOIN orders o ON (n.notification_type = 'order' AND n.related_id = o.id) 
                      ORDER BY n.is_read ASC, n.created_at DESC");
while ($row = $result->fetch_assoc()) {
    $notifications[] = $row;
}

// Include notifications view
include __DIR__ . '/../views/notifications.php';
