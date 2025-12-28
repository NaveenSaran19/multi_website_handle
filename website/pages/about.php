<?php
// About Page
$page = 'about';

// Include header
include __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <!-- Page Header -->
    <section class="section">
        <h1 class="section-title">About Us</h1>
        <p class="section-subtitle"><?php echo htmlspecialchars(!empty($website['about_title']) ? $website['about_title'] : 'Learn more about our story and mission'); ?></p>
    </section>
    
    <!-- About Content Sections -->
    <?php if (isset($sections['about']) && !empty($sections['about'])): ?>
        <?php foreach ($sections['about'] as $section): ?>
            <!-- ... existing section loop ... -->
            <section class="content-section" style="margin-bottom: 4rem;">
                <?php if ($section['image_url']): ?>
                    <div style="margin-bottom: 2rem;">
                        <img src="<?php echo asset_url('uploads/content/'.$section['image_url']); ?>" 
                             alt="<?php echo htmlspecialchars($section['title']); ?>"
                             style="width: 100%; max-height: 400px; object-fit: cover; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    </div>
                <?php endif; ?>
                
                <?php if ($section['title']): ?>
                    <h2 style="font-size: 2rem; margin-bottom: 1rem; color: #1e293b; font-weight: 700;">
                        <?php echo htmlspecialchars($section['title']); ?>
                    </h2>
                <?php endif; ?>
                
                <div class="content-text" style="font-size: 1.125rem; color: #334155; line-height: 1.8;">
                    <?php 
                    if (strpos($section['content'], '<') !== false && strpos($section['content'], '>') !== false) {
                        echo $section['content']; 
                    } else {
                        echo nl2br(htmlspecialchars($section['content'])); 
                    }
                    ?>
                </div>
            </section>
        <?php endforeach; ?>
    <?php else: ?>
        <!-- Dynamic About Content from Settings -->
        <section class="section">
            <div style="display: flex; flex-direction: column; gap: 3rem; align-items: center;">
                <div style="width: 100%; max-width: 1500px; background: white; padding: 2rem; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border: 1px solid rgba(0,0,0,0.05);">
                    <h2 class="section-title" style="font-size: 2rem; margin-bottom: 1rem; text-align: center;">Our Story</h2>
                    
                    <div style="font-size: 1.125rem; color: #334155; line-height: 1.8; margin-bottom: 2rem; text-align: center;">
                        <?php 
                        if (!empty($website['about_text'])) {
                            echo nl2br(htmlspecialchars($website['about_text']));
                        } else {
                            echo "Welcome to " . htmlspecialchars($website['website_name']);
                        }
                        ?>
                    </div>

                     <?php if (!empty($website['about_image']) && $website['about_image'] !== '0'): ?>
                        <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                            <img src="<?php echo base_url('assets/' . $website['about_image']); ?>" alt="About Us" style="width: 100%; height: 400px; object-fit: cover; display: block;">
                        </div>
                     <?php endif; ?>
                </div>
                
                <div class="feature-gradient-bg" style="width: 100%; max-width: 1500px;">
                    <i class="fas fa-award" style="font-size: 4rem; margin-bottom: 1rem; color: var(--accent);"></i>
                    <h3 style="font-size: 1.5rem; margin-bottom: 0.5rem;">Quality Guaranteed</h3>
                    <p style="opacity: 0.9;">We stand behind every product we sell. <?php echo htmlspecialchars($website['website_name']); ?> is your trusted destination for excellence.</p>
                </div>
            </div>
        </section>
        
        <!-- Features -->
        <section class="section" style="margin-top: 4rem;">
            <h2 class="section-title">Why Choose Us</h2>
            <div class="grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem;">
                <div class="feature-card-simple">
                    <i class="fas fa-users" style="font-size: 3rem; color: var(--primary); margin-bottom: 1rem;"></i>
                    <h3 style="margin-bottom: 0.5rem; color: var(--text);">Customer First</h3>
                    <p style="color: var(--text-light);">Your satisfaction is our priority</p>
                </div>
                <div class="feature-card-simple">
                    <i class="fas fa-star" style="font-size: 3rem; color: var(--accent); margin-bottom: 1rem;"></i>
                    <h3 style="margin-bottom: 0.5rem; color: var(--text);">Top Quality</h3>
                    <p style="color: var(--text-light);">Only the best products</p>
                </div>
                <div class="feature-card-simple">
                    <i class="fas fa-shipping-fast" style="font-size: 3rem; color: #f59e0b; margin-bottom: 1rem;"></i>
                    <h3 style="margin-bottom: 0.5rem; color: var(--text);">Fast Delivery</h3>
                    <p style="color: var(--text-light);">Swift and secure shipping</p>
                </div>
                <div class="feature-card-simple">
                    <i class="fas fa-heart" style="font-size: 3rem; color: var(--danger); margin-bottom: 1rem;"></i>
                    <h3 style="margin-bottom: 0.5rem; color: var(--text);">Made with Love</h3>
                    <p style="color: var(--text-light);">Passion in everything we do</p>
                </div>
            </div>
        </section>
    <?php endif; ?>
</div>

<?php
// Include footer
include __DIR__ . '/../includes/footer.php';
?>
