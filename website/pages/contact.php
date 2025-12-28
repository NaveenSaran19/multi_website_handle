<?php
// Contact Page
$page = 'contact';

// Include header
include __DIR__ . '/../includes/header.php';
?>

<div class="container">
    <!-- Page Header -->
    <section class="section">
        <h1 class="section-title">Contact Us</h1>
        <p class="section-subtitle">We'd love to hear from you!</p>
    </section>
    
    <!-- Contact Content -->
    <section class="section">
        <div class="grid grid-2">
            <!-- Contact Information -->
            <div>
                <h2 style="font-size: 1.75rem; margin-bottom: 1.5rem; color: #1e293b;">Get in Touch</h2>
                
                <div style="background: #f8fafc; padding: 2rem; border-radius: 12px; margin-bottom: 2rem;">
                    <?php if (!empty($website['phone'])): ?>
                        <div style="display: flex; align-items: flex-start; gap: 1rem; margin-bottom: 1.5rem;">
                            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; flex-shrink: 0;">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <h4 style="margin-bottom: 0.25rem; color: #1e293b;">Phone</h4>
                                <p style="color: #64748b;"><?php echo htmlspecialchars($website['phone']); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($website['email'])): ?>
                        <div style="display: flex; align-items: flex-start; gap: 1rem; margin-bottom: 1.5rem;">
                            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; flex-shrink: 0;">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h4 style="margin-bottom: 0.25rem; color: #1e293b;">Email</h4>
                                <p style="color: #64748b;"><?php echo htmlspecialchars($website['email']); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($website['address'])): ?>
                        <div style="display: flex; align-items: flex-start; gap: 1rem;">
                            <div style="width: 40px; height: 40px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; flex-shrink: 0;">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h4 style="margin-bottom: 0.25rem; color: #1e293b;">Address</h4>
                                <p style="color: #64748b;"><?php echo nl2br(htmlspecialchars($website['address'])); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- WhatsApp Contact -->
                <?php if (!empty($website['whatsapp_number'])): ?>
                    <a href="https://wa.me/<?php echo $website['whatsapp_number']; ?>" 
                       target="_blank"
                       style="display: flex; align-items: center; justify-content: center; gap: 10px; background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; padding: 15px 30px; border-radius: 50px; text-decoration: none; font-weight: 600; font-size: 1.125rem; transition: all 0.3s ease; box-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);">
                        <i class="fab fa-whatsapp" style="font-size: 1.5rem;"></i>
                        Chat on WhatsApp
                    </a>
                <?php endif; ?>
                
                <!-- Dynamic Contact Sections -->
                <?php if (isset($sections['contact'])): ?>
                    <div style="margin-top: 2rem;">
                        <?php foreach ($sections['contact'] as $section): ?>
                            <div style="margin-bottom: 2rem;">
                                <?php if ($section['title']): ?>
                                    <h3 style="font-size: 1.25rem; margin-bottom: 1rem; color: #1e293b;">
                                        <?php echo htmlspecialchars($section['title']); ?>
                                    </h3>
                                <?php endif; ?>
                                
                                <div style="color: #334155; line-height: 1.6;">
                                    <?php 
                                    if (strpos($section['content'], '<') !== false && strpos($section['content'], '>') !== false) {
                                        echo $section['content']; 
                                    } else {
                                        echo nl2br(htmlspecialchars($section['content'])); 
                                    }
                                    ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Map -->
            <div>
                <h2 style="font-size: 1.75rem; margin-bottom: 1.5rem; color: #1e293b;">Find Us</h2>
                <div style="border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                    <iframe 
                        width="100%" 
                        height="450" 
                        frameborder="0" 
                        style="border:0;" 
                        src="https://maps.google.com/maps?q=<?php echo urlencode($website['address'] ?? ''); ?>&t=&z=13&ie=UTF8&iwloc=&output=embed"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Social Media -->
    <?php if (!empty($website['instagram_url']) || !empty($website['facebook_url']) || !empty($website['youtube_url'])): ?>
        <section class="section feature-gradient-bg">
            <h2 class="section-title" style="color: white; margin-bottom: 1rem;">Follow Us on Social Media</h2>
            <p style="margin-bottom: 2rem; opacity: 0.9;">Stay connected and get the latest updates</p>
            
            <div style="display: flex; justify-content: center; gap: 1.5rem; flex-wrap: wrap;">
                <?php if (!empty($website['instagram_url'])): ?>
                    <a href="<?php echo htmlspecialchars($website['instagram_url']); ?>" 
                       target="_blank"
                       class="social-link" style="width: 60px; height: 60px; font-size: 1.75rem;">
                        <i class="fab fa-instagram"></i>
                    </a>
                <?php endif; ?>
                
                <?php if (!empty($website['facebook_url'])): ?>
                    <a href="<?php echo htmlspecialchars($website['facebook_url']); ?>" 
                       target="_blank"
                       class="social-link" style="width: 60px; height: 60px; font-size: 1.75rem;">
                        <i class="fab fa-facebook"></i>
                    </a>
                <?php endif; ?>
                
                <?php if (!empty($website['youtube_url'])): ?>
                    <a href="<?php echo htmlspecialchars($website['youtube_url']); ?>" 
                       target="_blank"
                       class="social-link" style="width: 60px; height: 60px; font-size: 1.75rem;">
                        <i class="fab fa-youtube"></i>
                    </a>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>
</div>

<?php
// Include footer
include __DIR__ . '/../includes/footer.php';
?>
