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

// Fetch Categories
$categories = [];
$cat_result = $db->query("SELECT * FROM categories WHERE website_id = {$website['id']} AND status = 'active' ORDER BY display_order, category_name LIMIT 6");
while ($row = $cat_result->fetch_assoc()) {
    $categories[] = $row;
}

// Fetch Featured Products (or recent if no featured)
$products = [];
if ($website['website_type'] === 'ecommerce') {
    // Try featured first, if empty, get recent
    // We assume columns exist now
    $prod_sql = "SELECT * FROM products WHERE website_id = {$website['id']} AND status = 'active' AND is_featured = 1 ORDER BY display_order, id DESC LIMIT 8";
    $prod_result = get_db_connection()->query($prod_sql); // Use new connection or reuse $db if valid
    // Note: $db is valid.
    
    if ($prod_result && $prod_result->num_rows > 0) {
        while ($row = $prod_result->fetch_assoc()) {
            $products[] = $row;
        }
    } else {
        // Fallback to recent products
        $prod_result = $db->query("SELECT * FROM products WHERE website_id = {$website['id']} AND status = 'active' ORDER BY id DESC LIMIT 8");
        while ($row = $prod_result->fetch_assoc()) {
            $products[] = $row;
        }
    }
}
// Fetch Custom Content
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
    <title><?php echo htmlspecialchars($website['website_name'] ?? 'Welcome'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($website['meta_description'] ?? ''); ?>">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php
    $font = $website['font_family'] ?? 'Inter';
    $font_url = 'https://fonts.googleapis.com/css2?family=' . urlencode($font) . ':wght@300;400;500;600;700;800;900&display=swap';
    
    // Add additional fonts if needed, or always include Outfit for headings if not selected as main
    if ($font !== 'Outfit') {
        $font_url .= '&family=Outfit:wght@400;500;600;700;800';
    }
    $font_url .= '&display=swap';
    ?>
    <link href="<?php echo $font_url; ?>" rel="stylesheet">
    
    <style>
        :root {
            --font-primary: '<?php echo $font; ?>', sans-serif;
        }
        body {
            font-family: var(--font-primary);
        }
    </style>
    
    <?php if ($website['favicon']): ?>
    <link rel="icon" href="<?php echo asset_url(htmlspecialchars($website['favicon'])); ?>">
    <?php endif; ?>

    <link rel="stylesheet" href="<?php echo website_asset_url('css/style.css'); ?>">
    <link rel="stylesheet" href="<?php echo website_asset_url('css/responsive.css'); ?>">
    
    <?php if (!empty($website['custom_css'])): ?>
    <style>
        <?php echo $website['custom_css']; ?>
    </style>
    <?php endif; ?>
</head>
<body>
    <!-- Custom Header Content (Top Bar) -->
    <?php if (isset($contents['header_custom'])): ?>
        <?php foreach ($contents['header_custom'] as $item): ?>
            <div class="top-bar" style="background: var(--primary-color); color: white; padding: 10px 0;">
                <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
                    <span style="font-weight: 600; font-size: 0.9rem;"><?php echo htmlspecialchars($item['title']); ?></span>
                    <div style="font-size: 0.85rem;">
                       <?php echo $item['content']; // Allow HTML like phone numbers/social icons ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Header -->
    <header class="site-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="<?php echo base_url(); ?>">
                        <?php if ($website['logo']): ?>
                            <img src="<?php echo asset_url(htmlspecialchars($website['logo'])); ?>" alt="<?php echo htmlspecialchars($website['website_name']); ?>">
                        <?php else: ?>
                            <h1><?php echo htmlspecialchars($website['website_name']); ?></h1>
                        <?php endif; ?>
                    </a>
                </div>
                
                <nav class="main-nav">
                    <button class="nav-toggle" id="navToggle">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                    <ul class="nav-menu" id="navMenu">
                        <li><a href="<?php echo base_url(); ?>" class="active">Home</a></li>
                        <?php foreach ($categories as $cat): ?>
                            <li><a href="<?php echo base_url('category/' . htmlspecialchars($cat['slug'])); ?>"><?php echo htmlspecialchars($cat['category_name']); ?></a></li>
                        <?php endforeach; ?>
                        <?php if (count($categories) > 0): ?>
                            <li><a href="#contact">Contact</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <!-- Hero Section -->
    <section class="hero" id="home" style="margin: 20px; border-radius: 20px; overflow: hidden; <?php if (!empty($website['hero_image'])) echo 'background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.7)), url(\'' . asset_url('uploads/hero/' . htmlspecialchars($website['hero_image'])) . '\'); background-size: cover; background-position: center;'; ?>">
        <div class="container">
            <div class="hero-content">
                <h1><?php echo htmlspecialchars($website['hero_title'] ?: ($website['website_name'] ?? 'Your Website')); ?></h1>
                <p><?php echo htmlspecialchars($website['hero_text'] ?: ($website['meta_description'] ?? 'Your amazing website is ready! Start customizing it now.')); ?></p>
                <div class="cta-buttons">
                    <a href="<?php echo htmlspecialchars($website['hero_btn_url'] ?: '#products'); ?>" class="btn btn-primary">
                        <i class="fas fa-rocket"></i> <?php echo htmlspecialchars($website['hero_btn_text'] ?: 'Explore Now'); ?>
                    </a>
                    <?php if ($whatsapp && $whatsapp['enable_whatsapp']): ?>
                        <a href="https://wa.me/<?php echo htmlspecialchars($whatsapp['whatsapp_number']); ?>" target="_blank" class="btn btn-whatsapp">
                            <i class="fab fa-whatsapp"></i> Chat on WhatsApp
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Home (About) Content -->
    <?php if (isset($contents['home_about'])): ?>
        <?php foreach ($contents['home_about'] as $item): ?>
            <section class="section">
                <div class="container">
                    <div class="section-title">
                        <h2><?php echo htmlspecialchars($item['title']); ?></h2>
                    </div>
                    <div class="<?php echo $item['image_url'] ? 'content-grid' : 'content-single'; ?>" style="display: flex; gap: 2rem; align-items: center; flex-wrap: wrap;">
                         <?php if ($item['image_url']): ?>
                            <div style="flex: 1; min-width: 300px;">
                                <img src="<?php echo asset_url('uploads/content/' . htmlspecialchars($item['image_url'])); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>" style="width: 100%; border-radius: 8px;">
                            </div>
                         <?php endif; ?>
                         <div style="flex: 1; min-width: 300px;">
                            <?php echo $item['content']; // Allow HTML ?>
                         </div>
                    </div>
                </div>
            </section>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Categories Section -->
    <?php if (!empty($categories)): ?>
    <section class="categories-section" id="categories">
        <div class="container">
            <div class="section-title">
                <h2>Browse Categories</h2>
                <p>Find exactly what you're looking for</p>
            </div>
            <div class="categories-grid">
                <?php foreach ($categories as $cat): ?>
                    <a href="/category/<?php echo htmlspecialchars($cat['slug']); ?>" class="category-card">
                        <?php if ($cat['category_image']): ?>
                            <img src="<?php echo base_url('assets/' . htmlspecialchars($cat['category_image'])); ?>" alt="<?php echo htmlspecialchars($cat['category_name']); ?>">
                        <?php else: ?>
                            <div class="category-icon">
                                <i class="fas fa-folder"></i>
                            </div>
                        <?php endif; ?>
                        <h3><?php echo htmlspecialchars($cat['category_name']); ?></h3>
                        <?php if ($cat['description']): ?>
                            <p><?php echo substr(htmlspecialchars($cat['description']), 0, 50) . '...'; ?></p>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>


    <!-- Product Content (Promo) -->
    <?php if (isset($contents['product_promo'])): ?>
        <?php foreach ($contents['product_promo'] as $item): ?>
            <section class="section" style="background-color: #f8f9fa;">
                <div class="container">
                     <div class="section-title">
                        <h2><?php echo htmlspecialchars($item['title']); ?></h2>
                    </div>
                     <div style="text-align: center; max-width: 800px; margin: 0 auto;">
                        <?php if ($item['image_url']): ?>
                            <img src="<?php echo asset_url('uploads/content/' . htmlspecialchars($item['image_url'])); ?>" style="max-width: 100%; border-radius: 8px; margin-bottom: 20px;">
                        <?php endif; ?>
                        <div><?php echo $item['content']; ?></div>
                     </div>
                </div>
            </section>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Products Section -->
    <?php if (!empty($products)): ?>
    <section class="products-section" id="products">
        <div class="container">
            <div class="section-title">
                <h2>Featured Products</h2>
                <p>Our top picks for you</p>
            </div>
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <a href="/product/<?php echo htmlspecialchars($product['slug']); ?>">
                            <?php if ($product['product_image']): ?>
                                <img src="<?php echo asset_url(htmlspecialchars($product['product_image'])); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                            <?php else: ?>
                                <div class="product-placeholder">📦</div>
                            <?php endif; ?>
                        </a>
                        <div class="product-info">
                            <h3><a href="/product/<?php echo htmlspecialchars($product['slug']); ?>" style="text-decoration:none; color:inherit;"><?php echo htmlspecialchars($product['product_name']); ?></a></h3>
                            <?php if ($product['short_description']): ?>
                                <p><?php echo htmlspecialchars($product['short_description']); ?></p>
                            <?php endif; ?>
                            <div class="product-footer">
                                <span class="price"><?php echo format_price($product['price']); ?></span>
                                <?php if ($whatsapp && $whatsapp['enable_whatsapp']): 
                                    $message_template = $whatsapp['default_message'];
                                    $message_data = array(
                                        'website' => $website['website_name'],
                                        'category' => 'Featured',
                                        'product' => $product['product_name'],
                                        'price' => format_price($product['price'])
                                    );
                                    $message = replace_message_placeholders($message_template, $message_data);
                                    $whatsapp_url = generate_whatsapp_url($whatsapp['whatsapp_number'], $message);
                                ?>
                                    <a href="javascript:void(0)" onclick="openOrderModal(<?php echo $product['id']; ?>)" class="btn-whatsapp">
                                        <i class="fab fa-whatsapp"></i> Buy
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Contact Content -->
    <?php if (isset($contents['contact_info'])): ?>
        <?php foreach ($contents['contact_info'] as $item): ?>
            <section class="section" id="contact-info">
                <div class="container">
                     <div class="section-title">
                        <h2><?php echo htmlspecialchars($item['title']); ?></h2>
                    </div>
                     <div style="display: flex; gap: 2rem; flex-wrap: wrap;">
                        <div style="flex: 1;">
                            <?php echo $item['content']; ?>
                        </div>
                        <?php if ($item['image_url']): ?>
                            <div style="flex: 1;">
                                <img src="<?php echo asset_url('uploads/content/' . htmlspecialchars($item['image_url'])); ?>" style="width: 100%; border-radius: 8px;">
                            </div>
                        <?php endif; ?>
                     </div>
                </div>
            </section>
        <?php endforeach; ?>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="site-footer" id="contact">
        <div class="container">
            <div class="footer-content">
                <div class="footer-info">
                    <h3><?php echo htmlspecialchars($website['website_name']); ?></h3>
                    <p><?php echo htmlspecialchars($website['meta_description'] ?? ''); ?></p>
                    
                    <!-- Custom Footer Text -->
                    <?php if (isset($contents['footer_custom'])): ?>
                        <?php foreach ($contents['footer_custom'] as $item): ?>
                            <div style="margin: 1rem 0; font-size: 0.9em; opacity: 0.9;">
                                <strong><?php echo htmlspecialchars($item['title']); ?></strong>
                                <div><?php echo $item['content']; ?></div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    <div class="social-links" style="margin-top: 1rem;">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                
                <div class="footer-contact">
                    <h4>Contact Us</h4>
                    <ul class="footer-links">
                        <?php if (!empty($website['email'])): ?>
                            <li><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($website['email']); ?></li>
                        <?php endif; ?>
                        <?php if (!empty($website['phone'])): ?>
                            <li><i class="fas fa-phone"></i> <?php echo htmlspecialchars($website['phone']); ?></li>
                        <?php endif; ?>
                        <?php if (!empty($website['address'])): ?>
                            <li><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($website['address']); ?></li>
                        <?php endif; ?>
                        <?php if ($whatsapp && $whatsapp['enable_whatsapp']): ?>
                            <li>
                                <a href="https://wa.me/<?php echo htmlspecialchars($whatsapp['whatsapp_number']); ?>" target="_blank" class="whatsapp-link">
                                    <i class="fab fa-whatsapp"></i> <?php echo htmlspecialchars($whatsapp['whatsapp_number']); ?>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($website['website_name']); ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Order Modal -->
    <div id="orderModal" class="modal" style="display:none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5); backdrop-filter: blur(4px);">
        <div class="modal-content" style="background-color: #fefefe; margin: 10% auto; padding: 0; border: none; width: 90%; max-width: 500px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.2); animation: fadeIn 0.3s;">
            <div class="modal-header" style="background:  color: white; padding: 15px 20px; border-radius: 12px 12px 0 0; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0; font-size: 1.3rem; font-weight: 700;">Order Details</h3>
                <span class="close-order-modal" style="color: white; float: right; font-size: 24px; cursor: pointer; padding: 5px;"><i class="fas fa-times"></i></span>
            </div>
            <div class="modal-body" style="padding: 20px;">
                <form id="orderForm">
                    <input type="hidden" id="modal_website_id" name="website_id" value="<?php echo $website['id']; ?>">
                    <input type="hidden" id="modal_product_id" name="product_id" value="">
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600;">Full Name <span style="color:red">*</span></label>
                        <input type="text" name="name" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-family: inherit;">
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600;">Mobile Number <span style="color:red">*</span></label>
                        <input type="tel" name="phone" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-family: inherit;">
                    </div>
                    
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 600;">Delivery Address</label>
                        <textarea name="address" rows="3" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-family: inherit; resize: vertical;" placeholder="House No, Street, City, Pincode"></textarea>
                    </div>
                    
                    <button type="submit" id="submitOrderBtn" style="width: 100%; background: var(--primary); color: white; border: none; padding: 12px; font-size: 1.1rem; font-weight: 600; border-radius: 6px; cursor: pointer; transition: background 0.3s;">
                        <i class="fab fa-whatsapp"></i> Place Order on WhatsApp
                    </button>
                    <div id="orderLoading" style="display:none; text-align: center; margin-top: 10px; color: var(--text-muted);">Please wait...</div>
                </form>
            </div>
        </div>
    </div>

    <script src="<?php echo website_asset_url('js/custom.js'); ?>"></script>
    <script>
        // Order Modal Logic
        const orderModal = document.getElementById('orderModal');
        const closeOrderModal = document.querySelector('.close-order-modal');

        function openOrderModal(productId) {
            document.getElementById('modal_product_id').value = productId;
            orderModal.style.display = "block";
        }

        if(closeOrderModal) {
            closeOrderModal.onclick = function() {
                orderModal.style.display = "none";
            }
        }

        window.onclick = function(event) {
            if (event.target == orderModal) {
                orderModal.style.display = "none";
            }
        }

        // Handle Form Submission
        const orderForm = document.getElementById('orderForm');
        if(orderForm){
            orderForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const btn = document.getElementById('submitOrderBtn');
                const loading = document.getElementById('orderLoading');
                const formData = new FormData(this);
                
                // Convert FormData to object
                const data = {};
                formData.forEach((value, key) => data[key] = value);
                
                btn.disabled = true;
                btn.style.opacity = '0.7';
                loading.style.display = 'block';
                
                fetch('/multiple%20web/website/actions/place_order.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(data)
                })
                .then(response => response.json())
                .then(result => {
                    if(result.success) {
                        window.location.href = result.whatsapp_url;
                    } else {
                        alert(result.message || 'Error occurred');
                        btn.disabled = false;
                        btn.style.opacity = '1';
                        loading.style.display = 'none';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Network error. Please try again.');
                    btn.disabled = false;
                    btn.style.opacity = '1';
                    loading.style.display = 'none';
                });
            });
        }
    </script>
    <?php if (!empty($website['custom_js'])): ?>
    <script>
        <?php echo $website['custom_js']; ?>
    </script>
    <?php endif; ?>
</body>
</html>

