<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($website['meta_title'] ?? $website['website_name']); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($website['meta_description'] ?? ''); ?>">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Merriweather:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- CSS - Using root relative path for maximum compatibility -->
    <link rel="stylesheet" href="/multiple%20web/website/assets/css/style.css?v=<?php echo time(); ?>">
    
    <style>
        :root {
            --font-primary: 'Poppins', sans-serif;
        }
        <?php echo $website['custom_css'] ?? ''; ?>
    </style>
</head>
<body>
    <!-- Header -->
    <?php
    // Calculate correct base URL for navigation (preserving website slug if present)
    $nav_base_url = base_url();
    if (isset($site_slug) && !empty($site_slug) && $site_slug !== 'index.php') {
        $nav_base_url = rtrim(base_url($site_slug), '/');
    }
    ?>
    <header class="site-header">
        <div class="container">
            <div class="header-content">
                <!-- Logo -->
                <a href="<?php echo $nav_base_url . '/?page=shop'; ?>" class="logo">
                    <?php if (!empty($website['logo'])): ?>
                        <img src="<?php echo asset_url('uploads/logos/' . $website['logo']); ?>" alt="Logo" class="logo-img">
                    <?php else: ?>
                        <i class="fas fa-leaf" style="color: var(--primary); font-size: 1.5rem;"></i>
                    <?php endif; ?>
                    <span class="logo-text"><?php echo htmlspecialchars($website['website_name']); ?></span>
                </a>
                
                <!-- Desktop Nav -->
                <nav class="desktop-nav">
                    <a href="<?php echo $nav_base_url . '/?page=home'; ?>" class="nav-link <?php echo ($page === 'home') ? 'active' : ''; ?>">
                        <i class="fas fa-home"></i> Home
                    </a>
                    <a href="<?php echo $nav_base_url . '/?page=shop'; ?>" class="nav-link <?php echo ($page === 'shop') ? 'active' : ''; ?>">
                        <i class="fas fa-shopping-bag"></i> Shop
                    </a>
                    <a href="<?php echo $nav_base_url . '/?page=about'; ?>" class="nav-link <?php echo ($page === 'about') ? 'active' : ''; ?>">
                        <i class="fas fa-info-circle"></i> About
                    </a>
                    <a href="<?php echo $nav_base_url . '/?page=contact'; ?>" class="nav-link <?php echo ($page === 'contact') ? 'active' : ''; ?>">
                        <i class="fas fa-envelope"></i> Contact
                    </a>
                </nav>
                
                <!-- Mobile Toggle -->
                <button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </header>
    
    <!-- Mobile Nav -->
    <nav class="mobile-nav" id="mobileNav">
        <a href="<?php echo $nav_base_url . '/?page=home'; ?>" class="nav-link <?php echo ($page === 'home') ? 'active' : ''; ?>">
            <i class="fas fa-home"></i> <span>Home</span>
        </a>
        <a href="<?php echo $nav_base_url . '/?page=shop'; ?>" class="nav-link <?php echo ($page === 'shop') ? 'active' : ''; ?>">
            <i class="fas fa-shopping-bag"></i> <span>Shop</span>
        </a>
        <a href="<?php echo $nav_base_url . '/?page=about'; ?>" class="nav-link <?php echo ($page === 'about') ? 'active' : ''; ?>">
            <i class="fas fa-info-circle"></i> <span>About</span>
        </a>
        <a href="<?php echo $nav_base_url . '/?page=contact'; ?>" class="nav-link <?php echo ($page === 'contact') ? 'active' : ''; ?>">
            <i class="fas fa-envelope"></i> <span>Contact</span>
        </a>
    </nav>

    <!-- Main Content Start -->
    <main class="main-content">
