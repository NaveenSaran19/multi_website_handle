<?php
// Universal Template
$db = get_db_connection();

// 1. Fetch All Content Sections
$sections = [];
$c_res = $db->query("SELECT * FROM contents WHERE website_id = {$website['id']} AND status = 1 ORDER BY display_order ASC");
while ($row = $c_res->fetch_assoc()) {
    $sections[$row['section_name']][] = $row;
}

// 2. Determine Current Page
$req_uri = $_SERVER['REQUEST_URI'];
$path = str_replace(rtrim($config['base_url'] ?? '', '/'), '', $req_uri);
$segments = explode('/', trim($path, '/'));
$page = $segments[0] ?? 'home';
if ($page === '') $page = 'home';
if (isset($_GET['page'])) $page = $_GET['page']; // Fallback

// 3. Fetch Products (for Shop)
$categories = [];
$products = [];
if ($page === 'shop') {
    $cat_res = $db->query("SELECT * FROM categories WHERE website_id = {$website['id']} AND status = 'active' ORDER BY display_order");
    while ($row = $cat_res->fetch_assoc()) $categories[] = $row;
    
    $prod_res = $db->query("SELECT * FROM products WHERE website_id = {$website['id']} AND status = 'active' ORDER BY display_order");
    while ($row = $prod_res->fetch_assoc()) $products[] = $row;
}

// 4. WhatsApp Settings
$wa_num = $website['whatsapp_number'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($website['website_name']); ?> - <?php echo ucfirst($page); ?></title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Spline+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root {
            --primary: #2563eb;
            --text: #1e293b;
            --bg: #ffff;
            --light: #f8fafc;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Spline Sans', sans-serif; color: var(--text); line-height: 1.6; padding-bottom: 80px; }
        
        /* Layout */
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .section { padding: 4rem 0; }
        .grid { display: grid; gap: 2rem; }
        .grid-2 { grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); }
        .grid-4 { grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); }
        
        /* Header */
        header { background: #fff; border-bottom: 1px solid #e2e8f0; position: sticky; top: 0; z-index: 1000; padding: 1rem 0; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .nav-flex { display: flex; justify-content: space-between; align-items: center; }
        .logo { 
            font-size: 1.5rem; 
            font-weight: 700; 
            color: var(--primary); 
            text-decoration: none; 
            display: flex; 
            align-items: center; 
            gap: 10px; 
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .logo:hover { 
            opacity: 0.8; 
            transform: translateY(-2px);
        }
        .logo img { 
            height: 40px; 
            transition: transform 0.3s ease;
        }
        .logo:hover img {
            transform: scale(1.05);
        }
        .nav-links { display: flex; gap: 2rem; }
        .nav-links a { 
            text-decoration: none; 
            color: var(--text); 
            font-weight: 500; 
            transition: all 0.3s ease;
            position: relative;
        }
        .nav-links a:hover { 
            color: var(--primary); 
        }
        .nav-links a.active { 
            color: var(--primary); 
        }
        .nav-links a.active::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--primary);
        }
        
        /* Mobile Nav */
        @media (max-width: 768px) {
            .nav-links { position: fixed; bottom: 0; left: 0; width: 100%; background: #fff; border-top: 1px solid #eee; justify-content: space-around; padding: 1rem 0; box-shadow: 0 -4px 10px rgba(0,0,0,0.05); }
            .nav-links a { display: flex; flex-direction: column; align-items: center; font-size: 0.8rem; gap: 4px; }
            .section { padding: 2rem 0; }
        }

        /* Dynamic Sections */
        .content-block { margin-bottom: 3rem; }
        .content-block h2 { font-size: 2rem; margin-bottom: 1.5rem; color: #0f172a; font-weight: 700; letter-spacing: -0.5px; }
        .content-text { font-size: 1.125rem; color: #334155; line-height: 1.8; white-space: pre-line; max-width: 800px; }
        .content-img { width: 100%; max-height: 400px; object-fit: cover; border-radius: 12px; margin-bottom: 1.5rem; }
        
        /* Shop */
        .product-card { border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; transition: transform 0.2s; }
        .product-card:hover { transform: translateY(-4px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
        .p-img { height: 200px; width: 100%; object-fit: cover; }
        .p-body { padding: 1.5rem; }
        .p-title { font-size: 1.1rem; font-weight: 600; margin-bottom: 0.5rem; }
        .p-price { color: var(--primary); font-weight: 700; font-size: 1.2rem; }
        .btn-add { width: 100%; background: var(--primary); color: white; border: none; padding: 10px; border-radius: 6px; margin-top: 1rem; cursor: pointer; font-weight: 600; }
        
        /* Cart */
        .cart-float { 
            position: fixed; 
            bottom: 90px; 
            right: 20px; 
            background: linear-gradient(135deg, #10b981 0%, #059669 100%); 
            color: white; 
            padding: 15px 25px; 
            border-radius: 50px; 
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3); 
            cursor: pointer; 
            display: none; 
            z-index: 2000; 
            font-weight: bold;
            transition: all 0.3s ease;
            animation: pulse 2s infinite;
        }
        .cart-float:hover { 
            transform: translateY(-3px); 
            box-shadow: 0 15px 30px rgba(16, 185, 129, 0.4); 
        }
        @keyframes pulse {
            0%, 100% { box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3); }
            50% { box-shadow: 0 10px 30px rgba(16, 185, 129, 0.5); }
        }
        
        /* Cart Drawer */
        .cart-drawer {
            position: fixed;
            right: -100%;
            top: 0;
            width: 100%;
            max-width: 450px;
            height: 100vh;
            background: white;
            box-shadow: -5px 0 20px rgba(0,0,0,0.1);
            z-index: 3000;
            transition: right 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        .cart-drawer.open { right: 0; }
        .cart-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background: rgba(0,0,0,0.5);
            z-index: 2999;
            display: none;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .cart-overlay.show { display: block; opacity: 1; }
        .cart-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(135deg, var(--primary) 0%, #1d4ed8 100%);
            color: white;
        }
        .cart-header h2 { margin: 0; font-size: 1.5rem; }
        .cart-close { 
            background: none; 
            border: none; 
            color: white; 
            font-size: 1.5rem; 
            cursor: pointer; 
            padding: 5px 10px;
            transition: transform 0.2s;
        }
        .cart-close:hover { transform: rotate(90deg); }
        .cart-body {
            flex: 1;
            overflow-y: auto;
            padding: 1rem;
        }
        .cart-item {
            display: flex;
            gap: 1rem;
            padding: 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            margin-bottom: 1rem;
            background: #f8fafc;
            transition: all 0.2s;
        }
        .cart-item:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .cart-item-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 6px;
        }
        .cart-item-details { flex: 1; }
        .cart-item-name { font-weight: 600; margin-bottom: 0.5rem; color: #1e293b; }
        .cart-item-price { color: var(--primary); font-weight: 700; margin-bottom: 0.5rem; }
        .cart-qty-controls {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .qty-btn {
            width: 30px;
            height: 30px;
            border: 1px solid #e2e8f0;
            background: white;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.2s;
        }
        .qty-btn:hover { background: var(--primary); color: white; border-color: var(--primary); }
        .qty-display { 
            min-width: 40px; 
            text-align: center; 
            font-weight: 600;
            padding: 5px 10px;
            background: white;
            border-radius: 4px;
        }
        .remove-btn {
            background: #ef4444;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.85rem;
            transition: all 0.2s;
        }
        .remove-btn:hover { background: #dc2626; }
        .cart-footer {
            padding: 1.5rem;
            border-top: 2px solid #e2e8f0;
            background: #f8fafc;
        }
        .cart-total {
            display: flex;
            justify-content: space-between;
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #1e293b;
        }
        .checkout-btn {
            width: 100%;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            padding: 15px;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .checkout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
        }
        .empty-cart {
            text-align: center;
            padding: 3rem 1rem;
            color: #64748b;
        }
        .empty-cart i { font-size: 4rem; margin-bottom: 1rem; opacity: 0.3; }
        
        /* Footer */
        footer { background: #1e293b; color: white; padding: 3rem 0; margin-top: 4rem; }
        .social-icons a { color: white; margin-right: 15px; font-size: 1.2rem; }
    </style>
</head>
<body>

    <header>
        <div class="container nav-flex">
            <a href="<?php echo rtrim($config['base_url'], '/'); ?>/<?php echo strtolower(str_replace([' ', '-', '_'], '', $website['website_name'])); ?>/?page=home" class="logo" title="Go to Homepage">
                <?php if ($website['logo']): ?>
                    <img src="<?php echo asset_url($website['logo']); ?>" alt="<?php echo htmlspecialchars($website['website_name']); ?> Logo">
                <?php endif; ?>
                <span><?php echo htmlspecialchars($website['website_name']); ?></span>
            </a>
            <nav class="nav-links">
                <a href="?page=home" class="<?php echo $page=='home'?'active':''; ?>" title="Home"><i class="fas fa-home"></i> Home</a>
                <a href="?page=about" class="<?php echo $page=='about'?'active':''; ?>" title="About Us"><i class="fas fa-info-circle"></i> About</a>
                <a href="?page=shop" class="<?php echo $page=='shop'?'active':''; ?>" title="Shop Products"><i class="fas fa-shopping-bag"></i> Shop</a>
                <a href="?page=contact" class="<?php echo $page=='contact'?'active':''; ?>" title="Contact Us"><i class="fas fa-envelope"></i> Contact</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <!-- HOME PAGE -->
        <?php if ($page === 'home'): ?>
            <!-- Hero -->
            <div class="section" style="text-align: center; padding: 4rem 1rem;">
                <h1 style="font-size: 3rem; margin-bottom: 1rem;"><?php echo htmlspecialchars($website['hero_title'] ?? ''); ?></h1>
                <p style="font-size: 1.2rem; color: #64748b; max-width: 600px; margin: 0 auto;"><?php echo htmlspecialchars($website['hero_text'] ?? ''); ?></p>
            </div>
            
            <!-- Home Sections -->
            <?php if (isset($sections['home'])): foreach ($sections['home'] as $s): ?>
                <div class="section content-block">
                    <?php if ($s['image_url']): ?>
                        <img src="<?php echo asset_url('uploads/content/'.$s['image_url']); ?>" class="content-img">
                    <?php endif; ?>
                    <?php if ($s['title']): ?><h2><?php echo htmlspecialchars($s['title']); ?></h2><?php endif; ?>
                    <div class="content-text">
                        <?php 
                        // If content looks like HTML/Code (starts with < and ends with > roughly, or contains obvious tags), output raw
                        if (strpos($s['content'], '<') !== false && strpos($s['content'], '>') !== false) {
                            echo $s['content']; 
                        } else {
                            echo nl2br(htmlspecialchars($s['content'])); 
                        }
                        ?>
                    </div>
                </div>
            <?php endforeach; endif; ?>
        <?php endif; ?>

        <!-- ABOUT PAGE -->
        <?php if ($page === 'about'): ?>
            <div class="section">
                <h1>About Us</h1>
                <?php if (isset($sections['about'])): foreach ($sections['about'] as $s): ?>
                    <div class="content-block" style="margin-top: 2rem;">
                        <?php if ($s['image_url']): ?>
                            <img src="<?php echo asset_url('uploads/content/'.$s['image_url']); ?>" class="content-img">
                        <?php endif; ?>
                        <?php if ($s['title']): ?><h2><?php echo htmlspecialchars($s['title']); ?></h2><?php endif; ?>
                        <div class="content-text">
                            <?php 
                            if (strpos($s['content'], '<') !== false && strpos($s['content'], '>') !== false) {
                                echo $s['content']; 
                            } else {
                                echo nl2br(htmlspecialchars($s['content'])); 
                            }
                            ?>
                        </div>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        <?php endif; ?>

        <!-- SHOP PAGE -->
        <?php if ($page === 'shop'): ?>
            <div class="section">
                <h1>Shop</h1>
                <div class="grid grid-4" style="margin-top: 2rem;">
                    <?php foreach ($products as $p): ?>
                        <div class="product-card">
                            <img src="<?php echo $p['product_image'] ? asset_url($p['product_image']) : 'https://via.placeholder.com/300'; ?>" class="p-img">
                            <div class="p-body">
                                <div class="p-title"><?php echo htmlspecialchars($p['product_name']); ?></div>
                                <div class="p-price"><?php echo format_price($p['price']); ?></div>
                                <button class="btn-add" onclick='addToCart(<?php echo json_encode($p); ?>)'>Add to Cart</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- CONTACT PAGE -->
        <?php if ($page === 'contact'): ?>
            <div class="section grid grid-2">
                <div>
                    <h1>Contact Us</h1>
                    <div class="content-text" style="margin-top: 2rem;">
                        <p><strong><i class="fas fa-map-marker-alt"></i> Address:</strong><br><?php echo nl2br(htmlspecialchars($website['address'] ?? '')); ?></p>
                        <br>
                        <p><strong><i class="fas fa-phone"></i> Phone:</strong><br><?php echo htmlspecialchars($website['phone'] ?? ''); ?></p>
                        <br>
                        <p><strong><i class="fas fa-envelope"></i> Email:</strong><br><?php echo htmlspecialchars($website['email'] ?? ''); ?></p>
                    </div>
                    
                    <!-- Dynamic Contact Sections -->
                    <?php if (isset($sections['contact'])): foreach ($sections['contact'] as $s): ?>
                        <div class="content-block" style="margin-top: 2rem;">
                            <?php if ($s['title']): ?><h2><?php echo htmlspecialchars($s['title']); ?></h2><?php endif; ?>
                            <div class="content-text">
                                <?php 
                                if (strpos($s['content'], '<') !== false && strpos($s['content'], '>') !== false) {
                                    echo $s['content']; 
                                } else {
                                    echo nl2br(htmlspecialchars($s['content'])); 
                                }
                                ?>
                            </div>
                        </div>
                    <?php endforeach; endif; ?>
                </div>
                <!-- Map (Placeholder valid frame) -->
                <iframe width="100%" height="450" frameborder="0" style="border:0; border-radius: 12px; background: #eee;" 
                    src="https://maps.google.com/maps?q=<?php echo urlencode($website['address'] ?? ''); ?>&t=&z=13&ie=UTF8&iwloc=&output=embed">
                </iframe>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <div class="container">
            <div class="grid grid-2">
                <div>
                    <h3><?php echo htmlspecialchars($website['website_name'] ?? ''); ?></h3>
                    <p style="opacity: 0.7; margin-top: 10px;"><?php echo htmlspecialchars($website['meta_description'] ?? ''); ?></p>
                </div>
                <div>
                    <h4>Connect</h4>
                    <div class="social-icons" style="margin-top: 1rem;">
                        <?php if (!empty($website['instagram_url'])): ?>
                            <a href="<?php echo htmlspecialchars($website['instagram_url']); ?>"><i class="fab fa-instagram"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($website['facebook_url'])): ?>
                            <a href="<?php echo htmlspecialchars($website['facebook_url']); ?>"><i class="fab fa-facebook"></i></a>
                        <?php endif; ?>
                        <?php if (!empty($website['youtube_url'])): ?>
                            <a href="<?php echo htmlspecialchars($website['youtube_url']); ?>"><i class="fab fa-youtube"></i></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <?php if (isset($sections['footer'])): ?>
                <div style="margin-top: 2rem; border-top: 1px solid #334155; padding-top: 2rem;">
                    <?php foreach ($sections['footer'] as $s): ?>
                        <h5><?php echo htmlspecialchars($s['title']); ?></h5>
                        <div style="font-size: 0.9rem; opacity: 0.6;">
                            <?php 
                            if (strpos($s['content'], '<') !== false && strpos($s['content'], '>') !== false) {
                                echo $s['content']; 
                            } else {
                                echo nl2br(htmlspecialchars($s['content'])); 
                            }
                            ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <div style="text-align: center; margin-top: 2rem; opacity: 0.5; font-size: 0.8rem;">
                &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($website['website_name']); ?>. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Cart Overlay -->
    <div id="cartOverlay" class="cart-overlay" onclick="closeCart()"></div>
    
    <!-- Cart Drawer -->
    <div id="cartDrawer" class="cart-drawer">
        <div class="cart-header">
            <h2><i class="fas fa-shopping-cart"></i> My Cart</h2>
            <button class="cart-close" onclick="closeCart()"><i class="fas fa-times"></i></button>
        </div>
        <div class="cart-body" id="cartBody">
            <!-- Cart items will be inserted here -->
        </div>
        <div class="cart-footer">
            <div class="cart-total">
                <span>Total:</span>
                <span id="cartTotal">₹0.00</span>
            </div>
            <button class="checkout-btn" onclick="checkout()">
                <i class="fab fa-whatsapp"></i> Place Order via WhatsApp
            </button>
        </div>
    </div>

    <!-- Cart Float Button -->
    <div id="cartBtn" class="cart-float" onclick="openCart()">
        <i class="fas fa-shopping-cart"></i> <span id="cartCount">0</span> Items
    </div>

    <script>
        // Cart Management System
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        const waNumber = "<?php echo $wa_num; ?>";
        const storeName = "<?php echo htmlspecialchars($website['website_name'] ?? 'My Store'); ?>";

        // Initialize cart on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateCart();
        });

        // Add product to cart
        function addToCart(product) {
            console.log('Adding to cart:', product);
            
            // Validate product data
            if (!product) {
                console.error('Product data is missing');
                showNotification('⚠️ Error adding product to cart');
                return;
            }
            
            // Ensure product has an ID
            const productId = product.id || product.product_id;
            if (!productId) {
                console.error('Product ID is missing:', product);
                showNotification('⚠️ Product ID missing');
                return;
            }
            
            // Normalize product data
            const normalizedProduct = {
                id: productId,
                product_name: product.product_name || 'Unknown Product',
                price: product.price || '0',
                product_image: product.product_image || '',
                quantity: 1
            };
            
            // Check if product already exists in cart
            const existingIndex = cart.findIndex(item => item.id == productId);
            
            if (existingIndex > -1) {
                // Increase quantity if already in cart
                cart[existingIndex].quantity = (cart[existingIndex].quantity || 1) + 1;
                console.log('Increased quantity for product:', cart[existingIndex]);
            } else {
                // Add new item with quantity 1
                cart.push(normalizedProduct);
                console.log('Added new product to cart:', normalizedProduct);
            }
            
            saveCart();
            updateCart();
            
            // Show success feedback
            showNotification('✅ Added to cart!');
        }

        // Update quantity
        function updateQuantity(productId, change) {
            console.log('Updating quantity for product:', productId, 'change:', change);
            const index = cart.findIndex(item => item.id == productId);
            
            if (index > -1) {
                cart[index].quantity += change;
                console.log('New quantity:', cart[index].quantity);
                
                // Remove if quantity becomes 0
                if (cart[index].quantity <= 0) {
                    removeFromCart(productId);
                    return;
                }
                
                saveCart();
                updateCart();
            } else {
                console.error('Product not found in cart:', productId);
            }
        }

        // Remove item from cart
        function removeFromCart(productId) {
            console.log('Removing product from cart:', productId);
            const beforeLength = cart.length;
            cart = cart.filter(item => item.id != productId);
            const afterLength = cart.length;
            
            if (beforeLength === afterLength) {
                console.error('Product not found in cart:', productId);
            } else {
                console.log('Product removed successfully');
            }
            
            saveCart();
            updateCart();
            showNotification('🗑️ Item removed from cart');
        }

        // Save cart to localStorage
        function saveCart() {
            localStorage.setItem('cart', JSON.stringify(cart));
        }

        // Update cart UI
        function updateCart() {
            const cartCount = cart.reduce((sum, item) => sum + (item.quantity || 1), 0);
            const cartTotal = cart.reduce((sum, item) => sum + (parseFloat(item.price) * (item.quantity || 1)), 0);
            
            // Update cart button
            document.getElementById('cartCount').innerText = cartCount;
            document.getElementById('cartBtn').style.display = cart.length > 0 ? 'block' : 'none';
            
            // Update cart total
            document.getElementById('cartTotal').innerText = '₹' + cartTotal.toFixed(2);
            
            // Render cart items
            renderCartItems();
        }

        // Render cart items in drawer
        function renderCartItems() {
            const cartBody = document.getElementById('cartBody');
            
            if (!cartBody) {
                console.error('Cart body element not found');
                return;
            }
            
            if (cart.length === 0) {
                cartBody.innerHTML = `
                    <div class="empty-cart">
                        <i class="fas fa-shopping-cart"></i>
                        <h3>Your cart is empty</h3>
                        <p>Add some products to get started!</p>
                    </div>
                `;
                return;
            }
            
            cartBody.innerHTML = cart.map(item => {
                // Handle image URL - check if it's already a full URL or needs base path
                let imageUrl = item.product_image || 'https://via.placeholder.com/80';
                if (imageUrl && !imageUrl.startsWith('http')) {
                    // If it's a relative path, prepend base URL
                    const baseUrl = '<?php echo rtrim($config['base_url'], '/'); ?>';
                    imageUrl = baseUrl + '/' + imageUrl.replace(/^\/+/, '');
                }
                
                const itemTotal = (parseFloat(item.price) * (item.quantity || 1)).toFixed(2);
                const productName = (item.product_name || 'Unknown Product').replace(/'/g, "\\'");
                const productId = item.id || item.product_id || 0;
                
                return `
                    <div class="cart-item">
                        <img src="${imageUrl}" class="cart-item-img" alt="${productName}" onerror="this.src='https://via.placeholder.com/80'">
                        <div class="cart-item-details">
                            <div class="cart-item-name">${productName}</div>
                            <div class="cart-item-price">₹${parseFloat(item.price).toFixed(2)} each</div>
                            <div class="cart-qty-controls">
                                <button class="qty-btn" onclick="updateQuantity(${productId}, -1)">-</button>
                                <span class="qty-display">${item.quantity || 1}</span>
                                <button class="qty-btn" onclick="updateQuantity(${productId}, 1)">+</button>
                                <button class="remove-btn" onclick="removeFromCart(${productId})">
                                    <i class="fas fa-trash"></i> Remove
                                </button>
                            </div>
                            <div style="margin-top: 0.5rem; font-weight: 600; color: #059669;">
                                Subtotal: ₹${itemTotal}
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        // Open cart drawer
        function openCart() {
            document.getElementById('cartDrawer').classList.add('open');
            document.getElementById('cartOverlay').classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        // Close cart drawer
        function closeCart() {
            document.getElementById('cartDrawer').classList.remove('open');
            document.getElementById('cartOverlay').classList.remove('show');
            document.body.style.overflow = '';
        }

        // Checkout via WhatsApp
        function checkout() {
            if (cart.length === 0) {
                showNotification('Your cart is empty!');
                return;
            }
            
            const date = new Date().toLocaleString('en-IN', { 
                timeZone: 'Asia/Kolkata',
                dateStyle: 'medium',
                timeStyle: 'short'
            });
            
            let total = 0;
            let itemCount = 0;
            
            // Build WhatsApp message
            let msg = `*NEW ORDER REQUEST*\n`;
            msg += `━━━━━━━━━━━━━━━━━━━━\n`;
            msg += `*Store:* ${storeName}\n`;
            msg += `*Date:* ${date}\n`;
            msg += `*Order ID:* ##ORD${Date.now()}\n`;
            msg += `━━━━━━━━━━━━━━━━━━━━\n\n`;
            msg += `*ORDER DETAILS:*\n\n`;
            
            cart.forEach((item, index) => {
                const price = parseFloat(item.price);
                const qty = item.quantity || 1;
                const subtotal = price * qty;
                total += subtotal;
                itemCount += qty;
                
                msg += `${index + 1}. *${item.product_name}*\n`;
                msg += `   • Price: ₹${price.toFixed(2)}\n`;
                msg += `   • Quantity: ${qty}\n`;
                msg += `   • Subtotal: ₹${subtotal.toFixed(2)}\n\n`;
            });
            
            msg += `━━━━━━━━━━━━━━━━━━━━\n`;
            msg += `*ORDER SUMMARY:*\n`;
            msg += `   • Total Items: ${itemCount}\n`;
            msg += `   • Total Amount: *₹${total.toFixed(2)}*\n`;
            msg += `━━━━━━━━━━━━━━━━━━━━\n\n`;
            msg += `Please confirm this order and let me know:\n`;
            msg += `   1. Availability of items\n`;
            msg += `   2. Delivery timeframe\n`;
            msg += `   3. Payment method\n\n`;
            msg += `Thank you!`;
            
            // Open WhatsApp
            const url = `https://wa.me/${waNumber}?text=${encodeURIComponent(msg)}`;
            window.open(url, '_blank');
            
            // Optional: Clear cart after order
            // cart = [];
            // saveCart();
            // updateCart();
            // closeCart();
        }

        // Show notification
        function showNotification(message) {
            // Create notification element
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                color: white;
                padding: 15px 25px;
                border-radius: 8px;
                box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);
                z-index: 9999;
                animation: slideIn 0.3s ease;
                font-weight: 600;
            `;
            notification.innerHTML = `<i class="fas fa-check-circle"></i> ${message}`;
            
            document.body.appendChild(notification);
            
            // Remove after 3 seconds
            setTimeout(() => {
                notification.style.animation = 'slideOut 0.3s ease';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }

        // Add animation styles
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideIn {
                from { transform: translateX(400px); opacity: 0; }
                to { transform: translateX(0); opacity: 1; }
            }
            @keyframes slideOut {
                from { transform: translateX(0); opacity: 1; }
                to { transform: translateX(400px); opacity: 0; }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>
