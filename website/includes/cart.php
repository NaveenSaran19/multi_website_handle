<!-- Cart Overlay -->
<div id="cartOverlay" class="cart-overlay" onclick="closeCart()"></div>

<!-- Cart Drawer -->
<div id="cartDrawer" class="cart-drawer">
    <div class="cart-header">
        <h2><i class="fas fa-shopping-cart"></i> My Cart</h2>
        <button class="cart-close" onclick="closeCart()"><i class="fas fa-times"></i></button>
    </div>
    <div class="cart-body" id="cartBody">
        <!-- Cart items will be inserted here by JavaScript -->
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

<!-- Cart Order Modal -->
<div id="cartOrderModal" class="modal" style="display:none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5); backdrop-filter: blur(4px);">
    <div class="modal-content" style="background-color: #fefefe; margin: 10% auto; padding: 0; border: none; width: 90%; max-width: 500px; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.2); animation: fadeIn 0.3s;">
        <div class="modal-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); color: white; padding: 15px 20px; border-radius: 12px 12px 0 0; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; font-size: 1.3rem; font-weight: 700;">Order Details</h3>
            <span class="close-cart-order-modal" style="color: white; float: right; font-size: 24px; cursor: pointer; padding: 5px;"><i class="fas fa-times"></i></span>
        </div>
        <div class="modal-body" style="padding: 20px;">
            <form id="cartOrderForm">
                <input type="hidden" id="cart_modal_website_id" name="website_id" value="<?php echo $website['id']; ?>">
                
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
                
                <button type="submit" id="submitCartOrderBtn" style="width: 100%; background: var(--primary); color: white; border: none; padding: 12px; font-size: 1.1rem; font-weight: 600; border-radius: 6px; cursor: pointer; transition: background 0.3s;">
                    <i class="fab fa-whatsapp"></i> Place Order on WhatsApp
                </button>
                <div id="cartOrderLoading" style="display:none; text-align: center; margin-top: 10px; color: var(--text-muted);">Please wait...</div>
            </form>
        </div>
    </div>
</div>

<!-- Cart JavaScript -->
<script>
    // Cart Configuration - Injected from PHP
    // Attached to window to avoid global scope pollution and redeclaration errors
    window.mwmConfig = {
        websiteId: "<?php echo $website['id'] ?? '0'; ?>",
        cartKey: `cart_website_<?php echo $website['id'] ?? '0'; ?>`,
        waNumber: "<?php echo $wa_num ?? ''; ?>",
        storeName: "<?php echo htmlspecialchars($website['website_name'] ?? 'My Store'); ?>",
        baseUrl: "<?php echo rtrim($config['base_url'], '/'); ?>"
    };
    
    console.log('✅ Cart Configuration Loaded:', window.mwmConfig);
</script>
