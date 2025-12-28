<!DOCTYPE html>
<html lang="en">
<?php $page_title = 'Notifications'; include __DIR__ . '/partials/head.php'; ?>
<body class="admin-panel">
    <?php include __DIR__ . '/partials/header.php'; ?>
    
    <div class="admin-container">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
        
        <main class="admin-content">
            <div class="page-header">
                <h1>🔔 Notifications</h1>
                <p>System notifications and alerts</p>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>All Notifications</h2>
                </div>
                <div class="card-body">
                    <?php if (empty($notifications)): ?>
                        <p class="empty-state">No notifications yet.</p>
                    <?php else: ?>
                        <div class="notifications-list">
                            <?php foreach ($notifications as $notif): ?>
                                <div class="notification-item <?php echo $notif['is_read'] ? 'read' : 'unread'; ?>">
                                    <div class="notification-icon">
                                        <?php
                                        $icons = ['order' => '🛒', 'enquiry' => '✉️', 'system' => '⚙️'];
                                        echo $icons[$notif['notification_type']] ?? '📢';
                                        ?>
                                    </div>
                                    <div class="notification-content">
                                        <h4><?php echo htmlspecialchars($notif['title']); ?></h4>
                                        <p><?php echo htmlspecialchars($notif['message']); ?></p>
                                        <small><?php echo time_ago($notif['created_at']); ?> • <?php echo htmlspecialchars($notif['website_name'] ?? 'System'); ?></small>
                                        
                                        <?php if (!empty($notif['order_customer_phone'])): ?>
                                            <div class="whatsapp-section">
                                                <?php
                                                // Prepare default msg
                                                $def_msg = "Hello " . ($notif['order_customer_name'] ?? 'Customer') . ", regarding order " . ($notif['order_uid'] ?? '') . ".";
                                                if(!empty($notif['whatsapp_msg'])) {
                                                    // Simple placeholders replacement for preview
                                                    $replacements = [
                                                        '{customer_name}' => $notif['order_customer_name'] ?? '',
                                                        '{order_ref}' => $notif['order_uid'] ?? '',
                                                        '{website}' => $notif['website_name'] ?? ''
                                                    ];
                                                    $def_msg = str_replace(array_keys($replacements), array_values($replacements), $notif['whatsapp_msg']);
                                                }
                                                ?>
                                                <textarea id="msg_<?php echo $notif['id']; ?>" class="whatsapp-input" rows="3"><?php echo htmlspecialchars($def_msg); ?></textarea>
                                                
                                                <div class="whatsapp-actions">
                                                    <span class="phone-badge">
                                                        <i class="fas fa-phone-alt"></i> <?php echo htmlspecialchars($notif['order_customer_phone']); ?>
                                                    </span>
                                                    <button onclick="sendWhatsApp(<?php echo $notif['id']; ?>, '<?php echo $notif['order_customer_phone']; ?>')" class="btn-whatsapp">
                                                        <i class="fab fa-whatsapp"></i> Send WhatsApp
                                                    </button>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="notification-actions">
                                        <?php if (!$notif['is_read']): ?>
                                            <a href="?mark_read=1&id=<?php echo $notif['id']; ?>" class="action-btn mark-read" title="Mark as Read"><i class="fas fa-check"></i></a>
                                        <?php endif; ?>
                                        <a href="?delete_id=<?php echo $notif['id']; ?>" class="action-btn delete" title="Delete Notification" onclick="return confirm('Are you sure you want to delete this notification?');"><i class="fas fa-trash"></i></a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <style>
        .notifications-list { display: flex; flex-direction: column; gap: 15px; }
        .notification-item { 
            display: flex; gap: 1rem; padding: 1.25rem; 
            background: var(--dark-bg); border-radius: var(--radius-md); 
            border-left: 4px solid var(--primary-color);
            position: relative; transition: all 0.3s ease;
        }
        .notification-item.read { opacity: 0.75; border-left-color: var(--dark-border); background: var(--dark-surface); }
        .notification-item:hover { transform: translateY(-2px); box-shadow: 0 4px 6px rgba(0,0,0,0.1); opacity: 1; }
        
        .notification-icon { font-size: 1.8rem; padding-top: 5px; opacity: 0.9; }
        .notification-content { flex: 1; padding-right: 80px; } /* Space for actions */
        
        .notification-content h4 { margin: 0 0 5px 0; color: var(--text-primary); font-size: 1.1rem; font-weight: 600; }
        .notification-content p { margin: 0 0 8px 0; color: var(--text-secondary); line-height: 1.5; }
        .notification-content small { display: block; margin-bottom: 12px; color: var(--text-muted); font-size: 0.85rem; }
        
        .whatsapp-section {
            background: rgba(37, 211, 102, 0.05);
            border: 1px solid rgba(37, 211, 102, 0.2);
            border-radius: 8px;
            padding: 12px;
            margin-top: 10px;
        }
        .whatsapp-input {
            width: 100%;
            background: var(--dark-surface);
            border: 1px solid var(--dark-border);
            color: var(--text-primary);
            padding: 8px;
            border-radius: 4px;
            margin-bottom: 10px;
            resize: vertical;
            font-family: inherit;
        }
        .whatsapp-input:focus { border-color: #25D366; outline: none; }
        
        .whatsapp-actions { display: flex; gap: 10px; align-items: center; justify-content: space-between; }
        .phone-badge {
            background: var(--bg-level-1);
            color: var(--text-secondary);
            border: 1px solid var(--border-color);
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-whatsapp {
            background: #25D366; color: white; border: none;
            padding: 6px 16px; border-radius: 6px;
            font-size: 0.9rem; font-weight: 500;
            cursor: pointer; display: inline-flex; align-items: center; gap: 6px;
            transition: background 0.2s;
        }
        .btn-whatsapp:hover { background: #1faa51; }
        
        .notification-actions {
            position: absolute;
            top: 15px;
            right: 15px;
            display: flex;
            gap: 8px;
        }
        .action-btn {
            width: 32px; height: 32px;
            display: flex; align-items: center; justify-content: center;
            border-radius: 50%;
            color: var(--text-muted);
            background: var(--dark-surface);
            border: 1px solid var(--dark-border);
            text-decoration: none;
            transition: all 0.2s;
        }
        .action-btn:hover { color: var(--text-primary); border-color: var(--text-secondary); }
        .action-btn.delete:hover { color: #ff4757; border-color: #ff4757; background: rgba(255, 71, 87, 0.1); }
        .action-btn.mark-read:hover { color: #2ed573; border-color: #2ed573; background: rgba(46, 213, 115, 0.1); }
    </style>

    <script>
    function sendWhatsApp(id, phone) {
        var msg = document.getElementById('msg_' + id).value;
        var cleanPhone = phone.replace(/[^0-9]/g, '');
        var url = "https://wa.me/" + cleanPhone + "?text=" + encodeURIComponent(msg);
        window.open(url, '_blank');
    }
    </script>

</body>
</html>
