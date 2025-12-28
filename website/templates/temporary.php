<?php
// Initialize DB and settings
$db = get_db_connection();

// Get WhatsApp settings
$stmt = $db->prepare("SELECT * FROM whatsapp_settings WHERE website_id = ? LIMIT 1");
$stmt->bind_param("i", $website['id']);
$stmt->execute();
$result = $stmt->get_result();
$whatsapp = $result->fetch_assoc();
$stmt->close();

// Fetch content
$contents = [];
$content_result = $db->query("SELECT * FROM contents WHERE website_id = {$website['id']} AND status = 1");
if ($content_result) {
    while ($row = $content_result->fetch_assoc()) {
        $contents[$row['section_name']][] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($website['website_name'] ?? 'Temporary Site'); ?></title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --primary: #4f46e5;
            --secondary: #1e1b4b;
            --text: #374151;
            --bg: #f3f4f6;
        }
        
        body {
            font-family: 'Outfit', sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--bg);
            color: var(--text);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Background Pattern */
        .bg-pattern {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            opacity: 0.05;
            background-image: radial-gradient(#6366f1 1px, transparent 1px);
            background-size: 20px 20px;
        }

        /* Header */
        header {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .header-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--secondary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo img {
            height: 40px;
            width: auto;
        }

        /* Top Bar Custom */
        .top-bar-custom {
            width: 100%;
        }

        /* Main Content */
        main {
            flex: 1;
            padding: 3rem 0;
        }

        .section-card {
            background: white;
            border-radius: 16px;
            padding: 3rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: transform 0.2s ease;
        }
        
        .section-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .section-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--secondary);
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f0f0f0;
        }

        .section-content {
            font-size: 1.1rem;
            line-height: 1.7;
            color: #4b5563;
        }

        .section-image {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 2rem;
        }

        /* Footer */
        footer {
            background: var(--secondary);
            color: white;
            padding: 4rem 0 2rem;
            margin-top: auto;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 2rem;
            text-align: center;
            opacity: 0.7;
        }
    </style>
</head>
<body>
    <div class="bg-pattern"></div>

    <?php if (isset($contents['header_custom'])): ?>
        <?php foreach ($contents['header_custom'] as $item): ?>
            <div class="top-bar-custom">
                <!-- If the user pasted plain text, wrap it. If HTML, output directly. -->
                <?php echo $item['content']; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <header>
        <div class="container header-inner">
            <a href="/" class="logo">
                <?php if ($website['logo']): ?>
                    <img src="<?php echo asset_url($website['logo']); ?>" alt="Logo">
                <?php else: ?>
                    <i class="fas fa-cube"></i>
                <?php endif; ?>
                <?php echo htmlspecialchars($website['website_name']); ?>
            </a>
            
            <nav id="nav-custom">
               <!-- Can add nav items here if needed -->
            </nav>
        </div>
    </header>

    <main class="container">
        <!-- About / Home Section -->
        <?php if (isset($contents['home_about'])): ?>
            <?php foreach ($contents['home_about'] as $item): ?>
                <div class="section-card">
                    <?php if ($item['image_url']): ?>
                        <img src="<?php echo asset_url('uploads/content/' . htmlspecialchars($item['image_url'])); ?>" class="section-image" alt="Section Image">
                    <?php endif; ?>
                    
                    <h2 class="section-title"><?php echo htmlspecialchars($item['title']); ?></h2>
                    
                    <div class="section-content">
                        <?php echo $item['content']; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <!-- Default Placeholder if no content -->
            <div class="section-card" style="text-align: center; padding: 5rem 2rem;">
                <h2 style="color: #9ca3af; margin-bottom: 1rem;">No Content Added Yet</h2>
                <p style="color: #d1d5db;">Go to Admin > Content Manager and add a 'About Us' section.</p>
            </div>
        <?php endif; ?>

        <!-- Products Section (Dynamically Added) -->
        <?php
        // Fetch products simple logic
        $products = [];
        $p_result = $db->query("SELECT * FROM products WHERE website_id = {$website['id']} AND status = 'active' ORDER BY id DESC LIMIT 12");
        if ($p_result && $p_result->num_rows > 0) {
            echo '<div class="section-card" id="products-section">';
            echo '<h2 class="section-title">Our Products</h2>';
            echo '<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 2rem;">';
            while ($prod = $p_result->fetch_assoc()) {
                $img_src = $prod['product_image'] ? asset_url($prod['product_image']) : 'https://via.placeholder.com/300x300?text=No+Image';
                echo '<div style="border: 1px solid #eee; border-radius: 12px; overflow: hidden; transition: transform 0.2s;">';
                echo '  <div style="height: 200px; overflow: hidden;"><img src="'.$img_src.'" style="width: 100%; height: 100%; object-fit: cover;"></div>';
                echo '  <div style="padding: 1.5rem;">';
                echo '    <h3 style="margin: 0 0 0.5rem; font-size: 1.1rem;">'.htmlspecialchars($prod['product_name']).'</h3>';
                echo '    <p style="color: #6366f1; font-weight: 700; font-size: 1.2rem; margin: 0;">'.format_price($prod['price']).'</p>';
                echo '    <a href="/product/'.htmlspecialchars($prod['slug']).'" style="display: block; margin-top: 1rem; text-align: center; background: #4f46e5; color: white; padding: 0.5rem; border-radius: 6px; text-decoration: none;">View Details</a>';
                echo '  </div>';
                echo '</div>';
            }
            echo '</div>'; // End grid
            echo '</div>'; // End card
        }
        ?>

        <!-- Promo Section -->
        <?php if (isset($contents['product_promo'])): ?>
            <?php foreach ($contents['product_promo'] as $item): ?>
                <div class="section-card" style="background: white; border-top: 5px solid #6366f1;">
                    <div style="display:flex; flex-wrap:wrap; gap:2rem; align-items:center;">
                        <?php if ($item['image_url']): ?>
                            <div style="flex:1; min-width:300px;">
                                <img src="<?php echo asset_url('uploads/content/' . htmlspecialchars($item['image_url'])); ?>" class="section-image" alt="Promo" style="height:auto; min-height:250px; margin:0;">
                            </div>
                        <?php endif; ?>
                        <div style="flex:1; min-width:300px;">
                            <h2 class="section-title" style="margin-top:0;"><?php echo htmlspecialchars($item['title']); ?></h2>
                             <div class="section-content">
                                <?php echo $item['content']; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <!-- Contact / Info Section -->
        <?php if (isset($contents['contact_info'])): ?>
            <?php foreach ($contents['contact_info'] as $item): ?>
                <div class="section-card" style="background: linear-gradient(135deg, #6366f1 0%, #4338ca 100%); color: white;">
                    <h2 class="section-title" style="color: white; border-color: rgba(255,255,255,0.2);"><?php echo htmlspecialchars($item['title']); ?></h2>
                    <div class="section-content" style="color: rgba(255,255,255,0.9);">
                        <?php echo $item['content']; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <!-- Other Generic Sections (Dynamic) -->
        <?php 
        $defined_sections = ['header_custom', 'home_about', 'product_promo', 'contact_info', 'footer_custom'];
        foreach ($contents as $section_name => $items) {
            if (!in_array($section_name, $defined_sections)) {
                foreach ($items as $item) {
                     echo '<div class="section-card">';
                     if ($item['image_url']) {
                        echo '<img src="'.asset_url('uploads/content/' . htmlspecialchars($item['image_url'])).'" class="section-image" alt="'.htmlspecialchars($item['title']).'">';
                     }
                     echo '<h2 class="section-title">'.htmlspecialchars($item['title']).'</h2>';
                     echo '<div class="section-content">'.$item['content'].'</div>';
                     echo '</div>';
                }
            }
        }
        ?>
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div>
                    <h3 style="font-size: 1.5rem; margin-bottom: 1rem;"><?php echo htmlspecialchars($website['website_name']); ?></h3>
                    <p style="opacity: 0.8; line-height: 1.6;"><?php echo htmlspecialchars($website['meta_description']); ?></p>
                </div>
                
                <!-- Custom Footer Content -->
                <?php if (isset($contents['footer_custom'])): ?>
                    <?php foreach ($contents['footer_custom'] as $item): ?>
                        <div>
                            <h4 style="font-size: 1.2rem; margin-bottom: 1rem; color: #818cf8;"><?php echo htmlspecialchars($item['title']); ?></h4>
                            <div style="opacity: 0.8;">
                                <?php echo $item['content']; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($website['website_name']); ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
