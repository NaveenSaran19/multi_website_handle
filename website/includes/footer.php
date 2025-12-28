    </main>
    <!-- End Main Content -->
    
    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-content">
                <!-- About Section -->
                <div class="footer-section">
                    <h3 class="footer-title"><?php echo htmlspecialchars($website['website_name'] ?? ''); ?></h3>
                    <p class="footer-text"><?php echo htmlspecialchars($website['meta_description'] ?? ''); ?></p>
                </div>
                
                <!-- Quick Links -->
                <div class="footer-section">
                    <h3 class="footer-title">Quick Links</h3>
                    <div class="footer-links">
                        <a href="<?php echo base_url('?page=home'); ?>"><i class="fas fa-home"></i> Home</a>
                        <a href="<?php echo base_url('?page=about'); ?>"><i class="fas fa-info-circle"></i> About Us</a>
                        <a href="<?php echo base_url('?page=shop'); ?>"><i class="fas fa-shopping-bag"></i> Shop</a>
                        <a href="<?php echo base_url('?page=contact'); ?>"><i class="fas fa-envelope"></i> Contact</a>
                    </div>
                </div>
                
                <!-- Contact Info -->
                <div class="footer-section">
                    <h3 class="footer-title">Contact Us</h3>
                    <ul class="footer-contact" style="list-style: none; padding: 0;">
                        <?php if (!empty($website['phone'])): ?>
                        <li><i class="fas fa-phone"></i> <?php echo htmlspecialchars($website['phone']); ?></li>
                        <?php endif; ?>
                        <?php if (!empty($website['email'])): ?>
                        <li><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($website['email']); ?></li>
                        <?php endif; ?>
                        <?php if (!empty($website['address'])): ?>
                        <li><i class="fas fa-map-marker-alt"></i> <?php echo nl2br(htmlspecialchars($website['address'])); ?></li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                <!-- Social Media -->
                <div class="footer-section social-section">
                    <h3 class="footer-title">Follow Us</h3>
                    <div class="social-links">
                        <?php if (!empty($website['instagram_url'])): ?>
                        <a href="<?php echo htmlspecialchars($website['instagram_url']); ?>" target="_blank" class="social-link" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <?php endif; ?>
                        <?php if (!empty($website['facebook_url'])): ?>
                        <a href="<?php echo htmlspecialchars($website['facebook_url']); ?>" target="_blank" class="social-link" title="Facebook">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <?php endif; ?>
                        <?php if (!empty($website['youtube_url'])): ?>
                        <a href="<?php echo htmlspecialchars($website['youtube_url']); ?>" target="_blank" class="social-link" title="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <?php endif; ?>
                        <?php if (!empty($website['whatsapp_number'])): ?>
                        <?php
                            $wa_msg = $website['whatsapp_msg'] ?? '';
                            // Remove product specific placeholders for footer link
                            $wa_msg = str_replace('{order_number}', '', $wa_msg);
                            $wa_msg = str_replace('{product}', '', $wa_msg);
                            $wa_msg = str_replace('{category}', '', $wa_msg);
                            $wa_msg = str_replace('{price}', '', $wa_msg);
                            $wa_msg = str_replace('{website}', $website['website_name'], $wa_msg);
                            
                            // If empty after strip, use generic
                            if (empty(trim($wa_msg))) {
                                $wa_msg = "Hello! I would like to inquire about your services.";
                            }
                            
                            $wa_link = generate_whatsapp_url($website['whatsapp_number'], $wa_msg);
                        ?>
                        <a href="<?php echo $wa_link; ?>" target="_blank" class="social-link" title="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Footer Custom Content -->
            <?php if (isset($sections['footer'])): ?>
                <div class="footer-custom">
                    <?php foreach ($sections['footer'] as $s): ?>
                        <div class="footer-custom-item">
                            <?php if ($s['title']): ?>
                                <h4><?php echo htmlspecialchars($s['title']); ?></h4>
                            <?php endif; ?>
                            <div class="footer-custom-content">
                                <?php 
                                if (strpos($s['content'], '<') !== false && strpos($s['content'], '>') !== false) {
                                    echo $s['content']; 
                                } else {
                                    echo nl2br(htmlspecialchars($s['content'])); 
                                }
                                ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <!-- Copyright -->
            <div class="footer-bottom" style="display: flex; justify-content: center; align-items: center; text-align: center; padding: 1rem;">
                <p style="margin: 0; text-align: center; width: 100%;">&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($website['website_name']); ?>. All rights reserved.</p>
                <!-- Optional Footer Links could go here in Flex layout -->
            </div>
        </div>
    </footer>
    
    <!-- Cart System -->
    <?php include __DIR__ . '/cart.php'; ?>
    
    <!-- Scripts -->
    <script src="<?php echo base_url('website/assets/js/cart-system.js'); ?>"></script>
    <script src="<?php echo base_url('website/assets/js/custom.js'); ?>"></script>
    
    <script>
        // Mobile menu toggle
        function toggleMobileMenu() {
            const mobileNav = document.getElementById('mobileNav');
            mobileNav.classList.toggle('active');
        }
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            const mobileNav = document.getElementById('mobileNav');
            const menuToggle = document.querySelector('.mobile-menu-toggle');
            
            if (mobileNav && !mobileNav.contains(event.target) && menuToggle && !menuToggle.contains(event.target)) {
                mobileNav.classList.remove('active');
            }
        });
    </script>
    
    <?php if (!empty($website['custom_js'])): ?>
    <script><?php echo $website['custom_js']; ?></script>
    <?php endif; ?>
</body>
</html>
