<?php
/**
 * Content Management Controller - AJAX API
 */

if (!is_logged_in()) {
    header('HTTP/1.0 403 Forbidden');
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$db = get_db_connection();

// --- AUTO-MIGRATE DB (Temporary) ---
try {
    $db->query("ALTER TABLE contents ADD COLUMN display_order INT DEFAULT 0");
    $db->query("ALTER TABLE websites ADD COLUMN instagram_url VARCHAR(255) DEFAULT NULL");
    $db->query("ALTER TABLE websites ADD COLUMN facebook_url VARCHAR(255) DEFAULT NULL");
    $db->query("ALTER TABLE websites ADD COLUMN youtube_url VARCHAR(255) DEFAULT NULL");
    $db->query("ALTER TABLE websites ADD COLUMN whatsapp_number VARCHAR(20) DEFAULT NULL");
    $db->query("ALTER TABLE websites ADD COLUMN whatsapp_msg TEXT DEFAULT NULL");
} catch (Exception $e) {}
// -----------------------------------

// Header removed here, applied only on API responses

// Handle Requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $action = $_POST['form_action'] ?? '';
    
    // Add/Update Content
    if ($action === 'save_content') {
        $id = intval($_POST['id'] ?? 0);
        $website_id = intval($_POST['website_id']);
        $section_name = clean_input($_POST['section_name']); // Placement: home, about, etc.
        $title = clean_input($_POST['title']);
        $content = $_POST['content']; // ALLOW HTML/CODE
        $display_order = intval($_POST['display_order'] ?? 0);
        $status = 1;
        
        $image_sql_part = "";
        $params = [];
        $types = "";
        
        // Handle Image
        $image_url = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $uploaded = upload_file($_FILES['image'], 'content');
            if ($uploaded) {
                $image_url = $uploaded;
            }
        }

        if ($id > 0) {
            // Update
            $sql = "UPDATE contents SET website_id=?, section_name=?, title=?, content=?, display_order=?";
            $params = [$website_id, $section_name, $title, $content, $display_order];
            $types = "isssi";
            
            if ($image_url) {
                $sql .= ", image_url=?";
                $params[] = $image_url;
                $types .= "s";
            }
            
            $sql .= " WHERE id=?";
            $params[] = $id;
            $types .= "i";
            
            $stmt = $db->prepare($sql);
            $stmt->bind_param($types, ...$params);
            
            if ($stmt->execute()) {
                echo json_encode(['status' => 'success', 'message' => 'Section updated successfully']);
            } else {
                echo json_encode(['status' => 'error', 'message' => $stmt->error]);
            }
        } else {
            // Insert
            $stmt = $db->prepare("INSERT INTO contents (website_id, section_name, title, content, image_url, display_order, status) VALUES (?, ?, ?, ?, ?, ?, 1)");
            $img_val = $image_url ?? '';
            $stmt->bind_param("issssi", $website_id, $section_name, $title, $content, $img_val, $display_order);
            
            if ($stmt->execute()) {
                echo json_encode(['status' => 'success', 'message' => 'Section added successfully']);
            } else {
                echo json_encode(['status' => 'error', 'message' => $stmt->error]);
            }
        }
        exit;
    }
    
    // Delete Content
    if ($action === 'delete_content') {
        $id = intval($_POST['id']);
        $stmt = $db->prepare("DELETE FROM contents WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
             echo json_encode(['status' => 'success', 'message' => 'Deleted successfully']);
        } else {
             echo json_encode(['status' => 'error', 'message' => $stmt->error]);
        }
        exit;
    }
}

// GET Requests (Fetch Data for UI)
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['fetch_data'])) {
    header('Content-Type: application/json');
    $website_id = intval($_GET['website_id'] ?? 0);
    $data = [];
    
    if ($website_id > 0) {
        $stmt = $db->prepare("SELECT * FROM contents WHERE website_id = ? ORDER BY section_name, display_order ASC");
        $stmt->bind_param("i", $website_id);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    echo json_encode(['data' => $data]);
    exit;
}

// Default View Loader (if not AJAX)
// Fetch available websites
$websites = [];
$ws_result = $db->query("SELECT id, website_name FROM websites ORDER BY website_name ASC");
while ($row = $ws_result->fetch_assoc()) {
    $websites[] = $row;
}
$selected_website_id = isset($_GET['website_id']) ? intval($_GET['website_id']) : ($websites[0]['id'] ?? 0);

include __DIR__ . '/../views/contents.php';
?>
