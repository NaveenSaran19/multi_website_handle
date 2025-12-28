<!DOCTYPE html>
<html lang="en">
<?php $page_title = 'Dashboard'; include __DIR__ . '/partials/head.php'; ?>
<body class="admin-panel">
    <?php include __DIR__ . '/partials/header.php'; ?>
    
    <div class="admin-container">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
        
        <main class="admin-content">
            <div class="page-header">
                <h1>📊 Dashboard</h1>
                <p>Welcome back, <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?>!</p>
            </div>
            
            <!-- Global Statistics -->
            <h2 style="font-size: 1.25rem; margin-bottom: 15px; color: var(--text-secondary);">Global Overview</h2>
            <div class="stats-grid" style="margin-bottom: 30px;">
                <div class="stat-card">
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div class="stat-icon">🌐</div>
                        <div class="stat-details">
                            <h3><?php echo $stats['total_websites']; ?></h3>
                            <p>Total Websites</p>
                        </div>
                    </div>
                    
                    <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid rgba(0,0,0,0.05); display: flex; gap: 20px;">
                        <div>
                            <span style="display: block; font-size: 1.5rem; font-weight: bold; color: var(--success-color);"><?php echo $stats['enabled_websites']; ?></span>
                            <span style="font-size: 0.8rem; color: var(--text-secondary);">Enabled</span>
                        </div>
                        <div style="border-right: 1px solid rgba(0,0,0,0.05);"></div>
                        <div>
                            <span style="display: block; font-size: 1.5rem; font-weight: bold; color: var(--text-muted);"><?php echo $stats['disabled_websites']; ?></span>
                            <span style="font-size: 0.8rem; color: var(--text-secondary);">Disabled</span>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div class="stat-icon">📁</div>
                        <div class="stat-details">
                            <h3><?php echo $stats['total_categories']; ?></h3>
                            <p>Total Categories</p>
                        </div>
                    </div>
                    
                    <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid rgba(0,0,0,0.05); display: flex; gap: 20px;">
                        <div>
                            <span style="display: block; font-size: 1.5rem; font-weight: bold; color: var(--success-color);"><?php echo $stats['active_categories']; ?></span>
                            <span style="font-size: 0.8rem; color: var(--text-secondary);">Active</span>
                        </div>
                        <div style="border-right: 1px solid rgba(0,0,0,0.05);"></div>
                        <div>
                            <span style="display: block; font-size: 1.5rem; font-weight: bold; color: var(--text-muted);"><?php echo $stats['inactive_categories']; ?></span>
                            <span style="font-size: 0.8rem; color: var(--text-secondary);">Inactive</span>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div style="display: flex; align-items: center; gap: 15px;">
                        <div class="stat-icon">📦</div>
                        <div class="stat-details">
                            <h3><?php echo $stats['total_products']; ?></h3>
                            <p>Total Products</p>
                        </div>
                    </div>
                    
                    <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid rgba(0,0,0,0.05); display: flex; gap: 20px;">
                        <div>
                            <span style="display: block; font-size: 1.5rem; font-weight: bold; color: var(--success-color);"><?php echo $stats['active_products']; ?></span>
                            <span style="font-size: 0.8rem; color: var(--text-secondary);">Active</span>
                        </div>
                        <div style="border-right: 1px solid rgba(0,0,0,0.05);"></div>
                        <div>
                            <span style="display: block; font-size: 1.5rem; font-weight: bold; color: var(--text-muted);"><?php echo $stats['inactive_products']; ?></span>
                            <span style="font-size: 0.8rem; color: var(--text-secondary);">Inactive</span>
                        </div>
                    </div>
                </div>
                
                <div class="stat-card stat-highlight" style="display: flex; flex-direction: column; justify-content: center;">
                    <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 5px;">
                        <div class="stat-icon" style="font-size: 1.5rem;">🛒</div>
                        <h4 style="margin: 0; font-size: 1.1rem;">Orders</h4>
                    </div>
                    <div class="stat-details" style="display: flex; gap: 15px; font-size: 0.9rem;">
                        <div style="text-align: center;">
                            <strong style="display: block; font-size: 1.5rem; color: #fff;"><?php echo $stats['paid_orders']; ?></strong>
                            <span style="opacity: 0.8;">Paid</span>
                        </div>
                        <div style="border-right: 1px solid rgba(255,255,255,0.3);"></div>
                        <div style="text-align: center;">
                            <strong style="display: block; font-size: 1.5rem; color: #fff;"><?php echo $stats['pending_orders']; ?></strong>
                            <span style="opacity: 0.8;">Pending</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Website Statistics Cards -->
            <h2 style="font-size: 1.25rem; margin-bottom: 15px; color: var(--text-secondary);">Website Overview</h2>
            <div class="stats-grid" style="grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));">
                <?php foreach ($website_stats as $site): ?>
                    <div class="stat-card" style="display: block; padding-bottom: 25px;">
                        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px solid #eee;">
                            <div class="stat-icon" style="font-size: 1.5rem; background: var(--bg-accent); width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                                <?php if (!empty($site['logo'])): ?>
                                    <img src="<?php echo base_url('assets/uploads/logos/' . $site['logo']); ?>" alt="Logo" style="max-width: 30px; max-height: 30px;">
                                <?php else: ?>
                                    🌐
                                <?php endif; ?>
                            </div>
                            <div>
                                <h3 style="margin: 0; font-size: 1.2rem;"><?php echo htmlspecialchars($site['name']); ?></h3>
                                <small style="color: var(--text-muted);">Website ID: #<?php echo $site['id']; ?></small>
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; text-align: center;">
                            <div style="background: var(--bg-surface-hover); padding: 20px; border-radius: 8px;">
                                <div style="display: flex; justify-content: center; gap: 10px; align-items: baseline;">
                                    <span style="color: var(--success-color); font-weight: bold; font-size: 1.8rem;"><?php echo $site['product_active']; ?></span>
                                    <span style="color: #ccc;">|</span>
                                    <span style="color: var(--text-muted); font-weight: bold; font-size: 1.8rem;"><?php echo $site['product_inactive']; ?></span>
                                </div>
                                <span style="font-size: 0.9rem; color: var(--text-secondary);">Products</span>
                                <small style="display:block; font-size: 0.75rem; color: #aaa; margin-top: 5px;">Active | Inactive</small>
                            </div>
                            <div style="background: var(--bg-surface-hover); padding: 20px; border-radius: 8px;">
                                <div style="display: flex; justify-content: center; gap: 10px; align-items: baseline;">
                                    <span style="color: var(--success-color); font-weight: bold; font-size: 1.8rem;"><?php echo $site['category_active']; ?></span>
                                    <span style="color: #ccc;">|</span>
                                    <span style="color: var(--text-muted); font-weight: bold; font-size: 1.8rem;"><?php echo $site['category_inactive']; ?></span>
                                </div>
                                <span style="font-size: 0.9rem; color: var(--text-secondary);">Categories</span>
                                <small style="display:block; font-size: 0.75rem; color: #aaa; margin-top: 5px;">Active | Inactive</small>
                            </div>
                            <div style="background: var(--bg-surface-hover); padding: 20px; border-radius: 8px;">
                                <div style="display: flex; justify-content: center; gap: 10px; align-items: baseline;">
                                    <span style="color: var(--success-color); font-weight: bold; font-size: 1.8rem;"><?php echo $site['order_paid']; ?></span>
                                    <span style="color: #ccc;">|</span>
                                    <span style="color: var(--warning-color); font-weight: bold; font-size: 1.8rem;"><?php echo $site['order_pending']; ?></span>
                                </div>
                                <span style="font-size: 0.9rem; color: var(--text-secondary);">Orders</span>
                                <small style="display:block; font-size: 0.75rem; color: #aaa; margin-top: 5px;">Paid | Pending</small>
                            </div>
                        </div>
                        
                        <a href="<?php echo base_url('admin/settings'); ?>" class="btn btn-sm" style="width: 100%; margin-top: 20px; text-align: center; background: transparent; border: 1px solid var(--border-color); color: var(--text-primary); padding: 8px;">Manage Details</a>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Recent Activity -->
            <div class="dashboard-grid">
                <!-- Recent Orders -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h2>📋 Recent Orders</h2>
                        <a href="/multiple%20web/admin/orders" class="btn btn-sm">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recent_orders)): ?>
                            <p class="empty-state">No orders yet</p>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Website</th>
                                            <th>Product</th>
                                            <th>Status</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_orders as $order): ?>
                                            <tr>
                                                <td>#<?php echo $order['id']; ?></td>
                                                <td><?php echo htmlspecialchars($order['website_name']); ?></td>
                                                <td><?php echo htmlspecialchars($order['product_name'] ?? 'N/A'); ?></td>
                                                <td><span class="badge badge-<?php echo $order['order_status']; ?>"><?php echo ucfirst($order['order_status']); ?></span></td>
                                                <td><?php echo time_ago($order['created_at']); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Recent Notifications -->
                <div class="dashboard-card">
                    <div class="card-header">
                        <h2>🔔 Recent Notifications</h2>
                        <a href="/multiple%20web/admin/notifications" class="btn btn-sm">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($notifications)): ?>
                            <p class="empty-state">No notifications</p>
                        <?php else: ?>
                            <div class="notification-list">
                                <?php foreach ($notifications as $notif): ?>
                                    <div class="notification-item <?php echo $notif['is_read'] ? 'read' : 'unread'; ?>">
                                        <div class="notification-icon">
                                            <?php echo $notif['notification_type'] === 'order' ? '🛒' : ($notif['notification_type'] === 'enquiry' ? '💬' : '🔔'); ?>
                                        </div>
                                        <div class="notification-content">
                                            <h4><?php echo htmlspecialchars($notif['title']); ?></h4>
                                            <p><?php echo htmlspecialchars($notif['message']); ?></p>
                                            <small><?php echo time_ago($notif['created_at']); ?></small>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
    

</body>
</html>
