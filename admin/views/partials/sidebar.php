<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-header" style="padding-bottom: 20px; text-align: center; border-bottom: 1px solid var(--border-color); margin-bottom: 15px;">
        <h2 style="font-size: 1.2rem; color: var(--primary-color); display: flex; align-items: center; justify-content: center; gap: 10px;">
            <i class="fas fa-shield-alt"></i> <span>Admin Panel</span>
        </h2>
    </div>
    <nav class="sidebar-nav">
        <ul class="nav-list">
            <li class="nav-item">
                <a href="<?php echo base_url('admin/'); ?>" class="nav-link active">
                    <span class="nav-icon"><i class="fas fa-tachometer-alt"></i></span>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>
            
            <li class="nav-item">
                <a href="<?php echo base_url('admin/websites'); ?>" class="nav-link">
                    <span class="nav-icon"><i class="fas fa-globe"></i></span>
                    <span class="nav-text">Websites</span>
                </a>
            </li>

            
            <li class="nav-item">
                <a href="<?php echo base_url('admin/categories'); ?>" class="nav-link">
                    <span class="nav-icon"><i class="fas fa-folder"></i></span>
                    <span class="nav-text">Categories</span>
                </a>
            </li>
             <li class="nav-item">
                <a href="<?php echo base_url('admin/products'); ?>" class="nav-link">
                    <span class="nav-icon"><i class="fas fa-box"></i></span>
                    <span class="nav-text">Products</span>
                </a>
            </li>
            

            
           
            
            <li class="nav-item">
                <a href="<?php echo base_url('admin/orders'); ?>" class="nav-link">
                    <span class="nav-icon"><i class="fas fa-shopping-cart"></i></span>
                    <span class="nav-text">Orders</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="<?php echo base_url('admin/marketing'); ?>" class="nav-link">
                    <span class="nav-icon"><i class="fas fa-bullhorn"></i></span>
                    <span class="nav-text">Marketing</span>
                </a>
            </li>
            

            
            <li class="nav-item">
                <a href="<?php echo base_url('admin/notifications'); ?>" class="nav-link">
                    <span class="nav-icon"><i class="fas fa-bell"></i></span>
                    <span class="nav-text">Notifications</span>
                </a>
            </li>
            
            <li class="nav-item">
                <a href="<?php echo base_url('admin/settings'); ?>" class="nav-link">
                    <span class="nav-icon"><i class="fas fa-cog"></i></span>
                    <span class="nav-text">Settings</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>
