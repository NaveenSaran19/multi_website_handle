<header class="admin-header">
    <div class="header-left" style="display: flex; align-items: center;">
        <button class="sidebar-toggle" id="sidebarToggle">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <h2 style="margin: 0 0 0 15px; font-size: 1.25rem; color: var(--text-primary);"><i class="fas fa-globe"></i> Multi-Web</h2>
    </div>
    
    <div class="header-right">
        <div class="header-notifications">
            <a href="/multiple%20web/admin/notifications" class="notification-bell">
                <i class="fas fa-bell"></i>
                <?php 
                $unread_count = get_unread_notification_count();
                if ($unread_count > 0): 
                ?>
                    <span class="notification-badge"><?php echo $unread_count; ?></span>
                <?php endif; ?>
            </a>
        </div>
        
        <div class="header-user">
            <div class="user-dropdown">
                <button class="user-btn">
                    <span class="user-avatar"><i class="fas fa-user-circle"></i></span>
                    <span class="user-name"><?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></span>
                    <span class="dropdown-arrow"><i class="fas fa-chevron-down"></i></span>
                </button>
                <div class="dropdown-menu">
                    <a href="/multiple%20web/admin/settings"><i class="fas fa-cog"></i> Settings</a>
                    <a href="/multiple%20web/admin/logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
        </div>
    </div>
</header>
