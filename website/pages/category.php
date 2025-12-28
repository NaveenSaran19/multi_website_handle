<?php
/**
 * Category Page
 */

$db = get_db_connection();

// Get category by slug
$stmt = $db->prepare("SELECT * FROM categories WHERE website_id = ? AND slug = ? AND status = 'active' LIMIT 1");
$stmt->bind_param("is", $website['id'], $category_slug);
$stmt->execute();
$result = $stmt->get_result();
$category = $result->fetch_assoc();
$stmt->close();

if (!$category) {
    header("Location: /");
    exit;
}

// Get products in this category
$products = array();
if ($website['website_type'] === 'ecommerce') {
    $stmt = $db->prepare("SELECT * FROM products WHERE category_id = ? AND status = 'active' ORDER BY display_order, product_name");
    $stmt->bind_param("i", $category['id']);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    $stmt->close();
}

// Get WhatsApp settings
$stmt = $db->prepare("SELECT * FROM whatsapp_settings WHERE website_id = ? LIMIT 1");
$stmt->bind_param("i", $website['id']);
$stmt->execute();
$result = $stmt->get_result();
$whatsapp = $result->fetch_assoc();
$stmt->close();

$page_title = $category['category_name'] . ' - ' . $website['website_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($category['description'] ?? ''); ?>">
    <?php if ($website['favicon']): ?>
    <link rel="icon" href="<?php echo asset_url(htmlspecialchars($website['favicon'])); ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="<?php echo website_asset_url('css/style.css'); ?>">
    <link rel="stylesheet" href="<?php echo website_asset_url('css/responsive.css'); ?>">
</head>
<body>
    <!-- Header -->
    <header class="site-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="<?php echo base_url(); ?>">
                        <?php if ($website['logo']): ?>
                            <img src="/multiple%20web/assets/<?php echo htmlspecialchars($website['logo']); ?>" alt="<?php echo htmlspecialchars($website['website_name']); ?>">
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
                        <li><a href="<?php echo base_url(); ?>">Home</a></li>
                        <?php
                        $categories = array();
                        $cat_result = $db->query("SELECT * FROM categories WHERE website_id = {$website['id']} AND status = 'active' ORDER BY display_order, category_name");
                        while ($cat = $cat_result->fetch_assoc()) {
                            $active_class = ($cat['id'] == $category['id']) ? 'active' : '';
                            echo '<li><a href="' . base_url('category/' . htmlspecialchars($cat['slug'])) . '" class="' . $active_class . '">' . htmlspecialchars($cat['category_name']) . '</a></li>';
                        }
                        ?>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <!-- Category Header -->
    <section class="category-header">
        <div class="container">
            <div class="category-header-content">
                <?php if ($category['category_image']): ?>
                    <img src="<?php echo base_url('assets/' . htmlspecialchars($category['category_image'])); ?>" alt="<?php echo htmlspecialchars($category['category_name']); ?>" class="category-header-image">
                <?php endif; ?>
                <h1><?php echo htmlspecialchars($category['category_name']); ?></h1>
                <?php if ($category['description']): ?>
                    <p><?php echo htmlspecialchars($category['description']); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <?php if ($website['website_type'] === 'ecommerce' && !empty($products)): ?>
    <section class="products-section">
        <div class="container">
            <div class="products-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <?php if ($product['product_image']): ?>
                            <img src="<?php echo base_url('assets/' . htmlspecialchars($product['product_image'])); ?>" alt="<?php echo htmlspecialchars($product['product_name']); ?>">
                        <?php else: ?>
                            <div class="product-placeholder">📦</div>
                        <?php endif; ?>
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>
                            <?php if ($product['short_description']): ?>
                                <p><?php echo htmlspecialchars($product['short_description']); ?></p>
                            <?php endif; ?>
                            <div class="product-footer">
                                <span class="price"><?php echo format_price($product['price']); ?></span>
                                <?php if ($whatsapp && $whatsapp['enable_whatsapp']): 
                                    $message_template = $category['whatsapp_message_override'] ?: $whatsapp['default_message'];
                                    $message_data = array(
                                        'website' => $website['website_name'],
                                        'category' => $category['category_name'],
                                        'product' => $product['product_name'],
                                        'price' => format_price($product['price'])
                                    );
                                    $message = replace_message_placeholders($message_template, $message_data);
                                    $whatsapp_url = generate_whatsapp_url($whatsapp['whatsapp_number'], $message);
                                ?>
                                    <a href="<?php echo htmlspecialchars($whatsapp_url); ?>" target="_blank" class="btn btn-whatsapp">
                                        💬 Order Now
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php elseif (empty($products)): ?>
    <section class="empty-section">
        <div class="container">
            <div class="empty-state">
                <h2>No products available in this category yet</h2>
                <p>Check back soon for updates!</p>
                <a href="<?php echo base_url(); ?>" class="btn btn-primary">Back to Home</a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-info">
                    <h3><?php echo htmlspecialchars($website['website_name']); ?></h3>
                    <p><?php echo htmlspecialchars($website['meta_description'] ?? ''); ?></p>
                </div>
                <?php if ($whatsapp && $whatsapp['enable_whatsapp']): ?>
                <div class="footer-contact">
                    <h4>Contact Us</h4>
                    <a href="https://wa.me/<?php echo htmlspecialchars($whatsapp['whatsapp_number']); ?>" target="_blank" class="whatsapp-link">
                        💬 WhatsApp: <?php echo htmlspecialchars($whatsapp['whatsapp_number']); ?>
                    </a>
                </div>
                <?php endif; ?>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($website['website_name']); ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="<?php echo website_asset_url('js/custom.js'); ?>"></script>
</body>
</html>

<style>
.category-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 3rem 0;
    text-align: center;
}

.category-header-content h1 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 1rem;
}

.category-header-image {
    max-width: 200px;
    border-radius: 1rem;
    margin-bottom: 1.5rem;
}

.empty-section {
    padding: 4rem 0;
}

.empty-state {
    text-align: center;
    padding: 3rem;
    background: var(--gray-50);
    border-radius: 1rem;
}

.empty-state h2 {
    font-size: 2rem;
    margin-bottom: 1rem;
    color: var(--gray-700);
}

.empty-state p {
    color: var(--gray-600);
    margin-bottom: 2rem;
}

@media (max-width: 576px) {
    .category-header-content h1 {
        font-size: 1.75rem;
    }
}
</style>
