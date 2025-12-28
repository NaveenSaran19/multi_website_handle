<?php
// Home Page
$page = 'home';

// Ensure headers are included (this loads the CSS)
include __DIR__ . '/../includes/header.php';
?>

<!-- Hero Section -->
<?php if (!empty($website['hero_title']) || !empty($website['hero_text'])): ?>
<section class="hero-section hero-herbal">
    <div class="container">
        <?php if (!empty($website['hero_title'])): ?>
            <h1><?php echo htmlspecialchars($website['hero_title']); ?></h1>
        <?php endif; ?>
        
        <?php if (!empty($website['hero_text'])): ?>
            <p><?php echo htmlspecialchars($website['hero_text']); ?></p>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

<div class="container">
    <!-- Categories -->
    <?php if (!empty($categories)): ?>
        <section class="section" style="margin-top: 2rem;">
            <h2 class="section-title">Shop by Category</h2>
            <div class="grid grid-4">
                <?php foreach ($categories as $category): ?>
                    <a href="?page=category&id=<?php echo $category['id']; ?>" class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h3><?php echo htmlspecialchars($category['category_name']); ?></h3>
                        <?php if (!empty($category['description'])): ?>
                            <p style="font-size: 0.9rem; color: #64748b; margin-top: 0.5rem;">
                                <?php echo htmlspecialchars($category['description']); ?>
                            </p>
                        <?php endif; ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Latest Products -->
    <?php if (!empty($products)): ?>
        <section class="section">
            <h2 class="section-title">Latest Products</h2>
            <div class="grid grid-4">
                <?php 
                // Show only first 8 products
                $count = 0;
                foreach ($products as $product): 
                    if ($count >= 8) break;
                    $count++;
                ?>
                    <div class="product-card">
                         <div class="product-img-wrapper">
                            <img src="<?php echo $product['product_image'] ? asset_url($product['product_image']) : 'data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%22300%22%20height%3D%22300%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%20300%20300%22%20preserveAspectRatio%3D%22none%22%3E%3Crect%20width%3D%22300%22%20height%3D%22300%22%20fill%3D%22%23f1f5f9%22%3E%3C%2Frect%3E%3Ctext%20x%3D%2250%25%22%20y%3D%2250%25%22%20dominant-baseline%3D%22middle%22%20text-anchor%3D%22middle%22%20fill%3D%22%2394a3b8%22%20font-family%3D%22sans-serif%22%20font-size%3D%2220%22%3ENo%20Image%3C%2Ftext%3E%3C%2Fsvg%3E'; ?>" 
                                 alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                                 class="product-img">
                             <?php if (isset($product['is_new']) && $product['is_new']): ?>
                                 <span class="product-badge">New</span>
                             <?php endif; ?>
                        </div>
                        
                        <div class="product-body">
                            <div class="product-category-label">Tech</div>
                            <h3 class="product-title">
                                <?php echo htmlspecialchars($product['product_name']); ?>
                            </h3>
                            
                            <div class="product-price">
                                <?php echo format_price($product['price']); ?>
                            </div>
                            
                            <button class="btn-add-cart add-to-cart-action" data-product='<?php echo htmlspecialchars(json_encode($product), ENT_QUOTES, 'UTF-8'); ?>'>
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <div style="text-align: center; margin-top: 3rem;">
                <a href="?page=shop" class="btn-primary" style="display: inline-block; background: var(--primary); color: white; padding: 12px 30px; border-radius: 50px; text-decoration: none; font-weight: 600;">View All Products</a>
            </div>
        </section>
    <?php endif; ?>
</div>

<?php 
include __DIR__ . '/../includes/footer.php'; 
?>
