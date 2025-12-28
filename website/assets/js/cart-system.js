/**
 * Shopping Cart System with WhatsApp Integration
 * Version: 2.1 - Website Specific (Window Config)
 * Author: Antigravity AI
 */

// Helper to get config values safely
const getConfig = (key, fallback) => {
    return (window.mwmConfig && window.mwmConfig[key]) ? window.mwmConfig[key] : fallback;
};

// Get website-specific cart key
const getCartKey = () => getConfig('cartKey', 'cart_website_0');

// Cart Management System - Website Specific
let cart = JSON.parse(localStorage.getItem(getCartKey())) || [];

console.log('🛒 Cart System Initialized. Key:', getCartKey());

// Initialize cart on page load
document.addEventListener('DOMContentLoaded', function () {
    updateCart();

    // Global Event Listener for Add to Cart buttons
    // This replaces inline onclick handlers for better robustness
    document.body.addEventListener('click', function (e) {
        // Find closest button with class add-to-cart-action
        const btn = e.target.closest('.add-to-cart-action');
        if (btn) {
            e.preventDefault();
            try {
                const productData = JSON.parse(btn.getAttribute('data-product'));
                addToCart(productData);
            } catch (err) {
                console.error('❌ Error parsing product data:', err);
                showNotification('⚠️ Error adding product');
            }
        }
    });
});

/**
 * Add product to cart
 * @param {Object} product - Product object with id, product_name, price, product_image
 */
function addToCart(product) {
    console.log('➕ Adding to cart:', product);

    if (!product) {
        console.error('❌ Product data is missing');
        showNotification('⚠️ Error adding product to cart');
        return;
    }

    const productId = product.id || product.product_id;
    if (!productId) {
        console.error('❌ Product ID is missing:', product);
        showNotification('⚠️ Product ID missing');
        return;
    }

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
        // Increase quantity
        cart[existingIndex].quantity = (cart[existingIndex].quantity || 1) + 1;
        console.log('Quantity increased:', cart[existingIndex]);
    } else {
        // Add new item
        cart.push(normalizedProduct);
        console.log('New item added:', normalizedProduct);
    }

    saveCart();
    updateCart();

    // Show success feedback
    showNotification('✅ Added to cart!');
}

/**
 * Update quantity of a product in cart
 * @param {number} productId - Product ID
 * @param {number} change - Change in quantity (+1 or -1)
 */
function updateQuantity(productId, change) {
    const index = cart.findIndex(item => item.id == productId);
    if (index > -1) {
        cart[index].quantity += change;

        // Remove if quantity becomes 0
        if (cart[index].quantity <= 0) {
            removeFromCart(productId);
            return;
        }

        saveCart();
        updateCart();
    }
}

/**
 * Remove item from cart
 * @param {number} productId - Product ID to remove
 */
function removeFromCart(productId) {
    cart = cart.filter(item => item.id != productId);
    saveCart();
    updateCart();
    showNotification('🗑️ Item removed from cart');
}

/**
 * Clear entire cart
 */
function clearCart() {
    if (confirm('Are you sure you want to clear your cart?')) {
        cart = [];
        saveCart();
        updateCart();
        showNotification('🧹 Cart cleared');
    }
}

/**
 * Save cart to localStorage
 */
function saveCart() {
    localStorage.setItem(getCartKey(), JSON.stringify(cart));
}

/**
 * Update cart UI (button, count, total)
 */
function updateCart() {
    const cartCount = cart.reduce((sum, item) => sum + (item.quantity || 1), 0);
    const cartTotal = cart.reduce((sum, item) => sum + (parseFloat(item.price) * (item.quantity || 1)), 0);

    // Update cart button
    const cartCountEl = document.getElementById('cartCount');
    const cartBtnEl = document.getElementById('cartBtn');

    if (cartCountEl) cartCountEl.innerText = cartCount;
    if (cartBtnEl) cartBtnEl.style.display = cart.length > 0 ? 'block' : 'none';

    // Update cart total
    const cartTotalEl = document.getElementById('cartTotal');
    if (cartTotalEl) cartTotalEl.innerText = '₹' + cartTotal.toFixed(2);

    // Render cart items
    renderCartItems();
}

/**
 * Render cart items in drawer
 */
function renderCartItems() {
    const cartBody = document.getElementById('cartBody');
    if (!cartBody) return;

    const baseUrl = getConfig('baseUrl', '');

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
        // Small placeholder for cart items
        const placeholder = 'data:image/svg+xml;charset=UTF-8,%3Csvg%20width%3D%2280%22%20height%3D%2280%22%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2080%2080%22%20preserveAspectRatio%3D%22none%22%3E%3Crect%20width%3D%2280%22%20height%3D%2280%22%20fill%3D%22%23f1f5f9%22%3E%3C%2Frect%3E%3Ctext%20x%3D%2250%25%22%20y%3D%2250%25%22%20dominant-baseline%3D%22middle%22%20text-anchor%3D%22middle%22%20fill%3D%22%2394a3b8%22%20font-family%3D%22sans-serif%22%20font-size%3D%2210%22%3EImg%3C%2Ftext%3E%3C%2Fsvg%3E';

        let imageUrl = item.product_image || placeholder;
        // Handle relative paths if baseUrl is available
        if (imageUrl && !imageUrl.startsWith('http') && !imageUrl.startsWith('//') && !imageUrl.startsWith('data:') && baseUrl) {
            // Remove leading slashes to prevent double slash and explicitly add 'assets/'
            // The DB stores 'uploads/products/foo.jpg', so we need 'assets/uploads/products/foo.jpg'
            imageUrl = baseUrl + '/assets/' + imageUrl.replace(/^\/+/, '');
        }

        const itemTotal = (parseFloat(item.price) * (item.quantity || 1)).toFixed(2);

        // Check if image is a placeholder icon logic (simplified)
        const isIcon = !item.product_image || (item.product_image.indexOf('.') === -1 && !item.product_image.startsWith('data:'));

        return `
            <div class="cart-item">
                ${isIcon ?
                `<div class="cart-item-img"><i class="fas fa-box"></i></div>` :
                `<img src="${imageUrl}" class="cart-item-img" alt="${item.product_name}" onerror="this.onerror=null;this.src='${placeholder}'">`
            }
                <div class="cart-item-details">
                    <div class="cart-item-name">${item.product_name}</div>
                    <div class="cart-item-price">₹${parseFloat(item.price).toFixed(2)} each</div>
                    <div class="cart-qty-controls">
                        <button class="qty-btn" onclick="updateQuantity('${item.id}', -1)">-</button>
                        <span class="qty-display">${item.quantity || 1}</span>
                        <button class="qty-btn" onclick="updateQuantity('${item.id}', 1)">+</button>
                        <button class="remove-btn" onclick="removeFromCart('${item.id}')">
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

/**
 * Open cart drawer
 */
function openCart() {
    const drawer = document.getElementById('cartDrawer');
    const overlay = document.getElementById('cartOverlay');

    if (drawer) drawer.classList.add('open');
    if (overlay) overlay.classList.add('show');
    document.body.style.overflow = 'hidden';
}

/**
 * Close cart drawer
 */
function closeCart() {
    const drawer = document.getElementById('cartDrawer');
    const overlay = document.getElementById('cartOverlay');

    if (drawer) drawer.classList.remove('open');
    if (overlay) overlay.classList.remove('show');
    document.body.style.overflow = '';
}

/**
 * Checkout via WhatsApp (Modified to use Order Modal)
 */
function checkout() {
    if (cart.length === 0) {
        showNotification('⚠️ Your cart is empty!');
        return;
    }

    const modal = document.getElementById('cartOrderModal');
    if (modal) {
        modal.style.display = 'block';
        // Close cart drawer to focus on modal
        closeCart();
    } else {
        console.error('Cart Order Modal not found!');
        showNotification('⚠️ Order form unavailable. Please try again.');
    }
}

// Modal Event Listeners (Initialize once)
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('cartOrderModal');
    const closeBtn = document.querySelector('.close-cart-order-modal');
    const form = document.getElementById('cartOrderForm');

    if (modal && closeBtn) {
        closeBtn.onclick = () => modal.style.display = 'none';
        window.onclick = (event) => {
            if (event.target == modal) modal.style.display = 'none';
        }
    }

    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const btn = document.getElementById('submitCartOrderBtn');
            const loading = document.getElementById('cartOrderLoading');
            const formData = new FormData(this);
            const data = {};
            formData.forEach((value, key) => data[key] = value);

            // Add Cart Items
            data.items = cart;

            // Open new tab info immediately to prevent popup blockers
            const waWindow = window.open('about:blank', '_blank');
            if (waWindow) {
                waWindow.document.write('<html><body style="font-family:sans-serif;text-align:center;padding:50px;">Processing your cart order... Please wait.</body></html>');
            }

            btn.disabled = true;
            btn.style.opacity = '0.7';
            loading.style.display = 'block';

            fetch('/multiple%20web/website/actions/place_order.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            })
                .then(response => response.json())
                .then(result => {
                    if (result.success) {
                        // Clear cart on success
                        cart = [];
                        saveCart();
                        updateCart();

                        modal.style.display = 'none';
                        showNotification('✅ Order Placed! Opening WhatsApp...');

                        if (waWindow) {
                            waWindow.location.href = result.whatsapp_url;
                        } else {
                            window.location.href = result.whatsapp_url;
                        }
                    } else {
                        if (waWindow) waWindow.close();
                        alert(result.message || 'Error occurred');
                        btn.disabled = false;
                        btn.style.opacity = '1';
                        loading.style.display = 'none';
                    }
                })
                .catch(error => {
                    if (waWindow) waWindow.close();
                    console.error('Error:', error);
                    alert('Network error. Please try again.');
                    btn.disabled = false;
                    btn.style.opacity = '1';
                    loading.style.display = 'none';
                });
        });
    }
});

/**
 * Show notification message
 * @param {string} message - Message to display
 */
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
    notification.innerHTML = message;

    document.body.appendChild(notification);

    // Remove after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

/**
 * Get cart summary
 * @returns {Object} Cart summary with count and total
 */
function getCartSummary() {
    return {
        itemCount: cart.reduce((sum, item) => sum + (item.quantity || 1), 0),
        total: cart.reduce((sum, item) => sum + (parseFloat(item.price) * (item.quantity || 1)), 0),
        items: cart.length
    };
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

// Export functions
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        addToCart,
        updateQuantity,
        removeFromCart,
        clearCart,
        openCart,
        closeCart,
        checkout,
        getCartSummary
    };
}
