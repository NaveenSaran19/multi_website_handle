<?php
// Shop Page
$page = 'shop';

// Include header
include __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <!-- Page Header -->
    <section class="section">
        <h1 class="section-title">Shop Our Products</h1>
        <p class="section-subtitle">Browse our amazing collection organized by category</p>
    </section>
    
    <?php if (!empty($categories)): ?>
        <?php 
        // Group products by category
        $products_by_category = [];
        foreach ($products as $product) {
            $cat_id = $product['category_id'];
            if (!isset($products_by_category[$cat_id])) {
                $products_by_category[$cat_id] = [];
            }
            $products_by_category[$cat_id][] = $product;
        }
        ?>
        
        <!-- Products by Category -->
        <?php foreach ($categories as $category): ?>
            <?php 
            $category_products = $products_by_category[$category['id']] ?? [];
            if (empty($category_products)) continue; // Skip empty categories
            ?>
            
            <section class="section" style="margin-bottom: 3rem;">
                <!-- Category Header -->
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 2px solid #e2e8f0;">
                    <div>
                        <h2 style="font-size: 1.75rem; color: #1e293b; margin-bottom: 0.5rem;">
                            <i class="fas fa-tag" style="color: var(--primary-color); margin-right: 0.5rem;"></i>
                            <?php echo htmlspecialchars($category['category_name']); ?>
                        </h2>
                        <?php if (!empty($category['description'])): ?>
                            <p style="color: #64748b; font-size: 0.95rem;">
                                <?php echo htmlspecialchars($category['description']); ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    <span style="background: var(--primary-color); color: white; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.875rem; font-weight: 600;">
                        <?php echo count($category_products); ?> Products
                    </span>
                </div>
                
                <!-- Category Products Grid -->
                <div class="grid grid-4">
                    <?php foreach ($category_products as $product): ?>
                        <div class="product-card">
                        <div class="product-img-wrapper">
                                <a href="<?php echo base_url('product/' . htmlspecialchars($product['slug'])); ?>">
                                    <img src="<?php echo $product['product_image'] ? asset_url($product['product_image']) : 'data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%22300%22%20height%3D%22300%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%20300%20300%22%20preserveAspectRatio%3D%22none%22%3E%3Crect%20width%3D%22300%22%20height%3D%22300%22%20fill%3D%22%23f1f5f9%22%3E%3C%2Frect%3E%3Ctext%20x%3D%2250%25%22%20y%3D%2250%25%22%20dominant-baseline%3D%22middle%22%20text-anchor%3D%22middle%22%20fill%3D%22%2394a3b8%22%20font-family%3D%22sans-serif%22%20font-size%3D%2220%22%3ENo%20Image%3C%2Ftext%3E%3C%2Fsvg%3E'; ?>" 
                                         alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                                         class="product-img">
                                </a>
                            </div>
                            
                            <div class="product-body">
                                <div class="product-category-label"><?php echo htmlspecialchars($category['category_name']); ?></div>
                                <h3 class="product-title">
                                    <?php echo htmlspecialchars($product['product_name']); ?>
                                </h3>
                                
                                <div class="product-price">
                                    <?php if (!empty($product['original_price']) && $product['original_price'] > $product['price']): ?>
                                        <span style="text-decoration: line-through; color: #94a3b8; font-size: 0.9em; margin-right: 5px;">
                                            <?php echo format_price($product['original_price']); ?>
                                        </span>
                                    <?php endif; ?>
                                    <?php echo format_price($product['price']); ?>
                                </div>
                                
                                <button class="btn-add-cart add-to-cart-action" data-product='<?php echo htmlspecialchars(json_encode($product), ENT_QUOTES, 'UTF-8'); ?>'>
                                    <i class="fas fa-shopping-cart"></i> Add to Cart
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
        
    <?php elseif (!empty($products)): ?>
        <!-- Fallback: Show all products if no categories -->
        <section class="section">
            <div class="grid grid-4">
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                         <div class="product-img-wrapper">
                            <a href="<?php echo base_url('product/' . htmlspecialchars($product['slug'])); ?>">
                                <img src="<?php echo $product['product_image'] ? asset_url($product['product_image']) : 'data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%22300%22%20height%3D%22300%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%20300%20300%22%20preserveAspectRatio%3D%22none%22%3E%3Crect%20width%3D%22300%22%20height%3D%22300%22%20fill%3D%22%23f1f5f9%22%3E%3C%2Frect%3E%3Ctext%20x%3D%2250%25%22%20y%3D%2250%25%22%20dominant-baseline%3D%22middle%22%20text-anchor%3D%22middle%22%20fill%3D%22%2394a3b8%22%20font-family%3D%22sans-serif%22%20font-size%3D%2220%22%3ENo%20Image%3C%2Ftext%3E%3C%2Fsvg%3E'; ?>" 
                                     alt="<?php echo htmlspecialchars($product['product_name']); ?>"
                                     class="product-img">
                            </a>
                        </div>
                        
                        <div class="product-body">
                            <div class="product-category-label"><?php echo htmlspecialchars($product['category_name'] ?? 'Product'); ?></div>
                            <h3 class="product-title">
                                <?php echo htmlspecialchars($product['product_name']); ?>
                            </h3>
                            
                                <div class="product-price">
                                    <?php if (!empty($product['original_price']) && $product['original_price'] > $product['price']): ?>
                                        <span style="text-decoration: line-through; color: #94a3b8; font-size: 0.9em; margin-right: 5px;">
                                            <?php echo format_price($product['original_price']); ?>
                                        </span>
                                    <?php endif; ?>
                                    <?php echo format_price($product['price']); ?>
                                </div>
                            
                            <button class="btn-add-cart add-to-cart-action" data-product='<?php echo htmlspecialchars(json_encode($product), ENT_QUOTES, 'UTF-8'); ?>'>
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php else: ?>
        <!-- No Products -->
        <section class="section">
            <div style="text-align: center; padding: 4rem 2rem; background: #f8fafc; border-radius: 12px;">
                <i class="fas fa-shopping-bag" style="font-size: 4rem; color: #cbd5e1; margin-bottom: 1rem;"></i>
                <h3 style="color: #64748b; margin-bottom: 0.5rem;">No Products Available</h3>
                <p style="color: #94a3b8;">Check back soon for new products!</p>
            </div>
        </section>
    <?php endif; ?>
</div>

<?php
// Include footer
include __DIR__ . '/../includes/footer.php';
?>
