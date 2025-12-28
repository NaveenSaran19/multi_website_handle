<?php
/**
 * Product Detail Page
 */

$db = get_db_connection();

// Get product by slug
$stmt = $db->prepare("SELECT p.*, c.category_name, c.slug as category_slug FROM products p JOIN categories c ON p.category_id = c.id WHERE p.website_id = ? AND p.slug = ? AND p.status = 'active' LIMIT 1");
$stmt->bind_param("is", $website['id'], $product_slug);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();
$stmt->close();

if (!$product) {
    header("Location: /");
    exit;
}

// Get WhatsApp settings from websites table
$stmt = $db->prepare("SELECT website_name, whatsapp_number, whatsapp_msg, enable_whatsapp FROM websites WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $website['id']);
$stmt->execute();
$result = $stmt->get_result();
$whatsapp = $result->fetch_assoc();
$stmt->close();

// Prepare WhatsApp Message for direct inquiry (if used without modal)
// Note: The modal uses place_order.php, but this block prepares a direct link if we choose to use it.
$whatsapp_url = '#';
if ($whatsapp && $whatsapp['enable_whatsapp']) {
    $message_template = $whatsapp['whatsapp_msg'];
    // Default template if empty
    if (empty($message_template)) {
        $message_template = "Hello Admin,\nI want to inquire about:\nWebsite: {website}\nCategory: {category}\nProduct: {product}\nPrice: {price}";
    }
    
    $message_data = array(
        'website' => $website['website_name'],
        'category' => $product['category_name'],
        'product' => $product['product_name'],
        'price' => format_price($product['price'])
    );
    $message = $message_template;
    $message = str_replace('{website}', $message_data['website'], $message);
    $message = str_replace('{category}', $message_data['category'], $message);
    $message = str_replace('{product}', $message_data['product'], $message);
    $message = str_replace('{price}', $message_data['price'], $message);
    
    // Fallback: If template didn't use {product}, append details
    if (strpos($message_template, '{product}') === false) {
         $message .= "\n\nInquiry about:\nProduct: " . $message_data['product'] . "\nPrice: " . $message_data['price'];
    }
    
    $whatsapp_url = generate_whatsapp_url($whatsapp['whatsapp_number'], $message);
}

// Set page info for header
// Fix: Decode special characters in title (e.g., &quot; -> ")
$page_title = htmlspecialchars_decode($product['product_name']) . ' - ' . $website['website_name'];
$meta_description = $product['short_description'] ?? '';

// Include header
include __DIR__ . '/../includes/header.php';
?>

<!-- Product Detail -->
<section class="section product-detail-section">
    <div class="container">
        <div class="grid grid-2" style="align-items: start;">
            <!-- Image -->
            <div class="product-card" style="cursor: default; padding: 0;">
                <div class="product-img-wrapper" style="padding-top: 100%; border-radius: var(--radius-lg);">
                    <?php if ($product['product_image']): ?>
                        <img src="<?php echo base_url('assets/' . htmlspecialchars($product['product_image'])); ?>" class="product-img" alt="<?php echo htmlspecialchars($product['product_name']); ?>" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: contain;">
                    <?php else: ?>
                        <div style="font-size: 5rem; display: flex; align-items: center; justify-content: center; height: 100%; color: #ccc;">📦</div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Info -->
            <div class="product-info-container">
                <div class="product-meta" style="justify-content: flex-start; gap: 1rem; margin-bottom: 1rem;">
                    <a href="<?php echo base_url('category/' . $product['category_slug']); ?>" class="product-category" style="background: var(--bg-accent); padding: 5px 15px; border-radius: 50px; text-decoration: none; font-weight: 600;">
                        <?php echo htmlspecialchars($product['category_name']); ?>
                    </a>
                    <span class="stock-status <?php echo $product['stock_status'] == 'in_stock' ? 'stock-in' : 'stock-out'; ?>" style="font-size: 0.85rem; font-weight: 600; color: <?php echo $product['stock_status'] == 'in_stock' ? 'var(--primary-dark)' : 'var(--danger)'; ?>;">
                        <?php echo $product['stock_status'] == 'in_stock' ? 'In Stock' : 'Out of Stock'; ?>
                    </span>
                </div>
                
                <h1 style="font-family: 'Merriweather', serif; font-size: 2.5rem; margin-bottom: 1rem; color: var(--text); line-height: 1.2;">
                    <?php echo htmlspecialchars_decode($product['product_name']); ?>
                </h1>
                
                <div class="product-price" style="font-size: 2.5rem; margin-bottom: 1.5rem;">
                    <?php if (!empty($product['original_price']) && $product['original_price'] > $product['price']): ?>
                        <span style="text-decoration: line-through; color: var(--text-light); font-size: 0.6em; margin-right: 15px;">
                            <?php echo format_price($product['original_price']); ?>
                        </span>
                    <?php endif; ?>
                    <?php echo format_price($product['price']); ?>
                </div>
                
                <?php if ($product['description']): ?>
                    <div class="product-description" style="font-size: 1.1rem; line-height: 1.8; color: var(--text-light); margin-bottom: 2.5rem;">
                        <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                    </div>
                <?php elseif ($product['short_description']): ?>
                    <div class="product-description" style="font-size: 1.1rem; line-height: 1.8; color: var(--text-light); margin-bottom: 2.5rem;">
                        <?php echo nl2br(htmlspecialchars($product['short_description'])); ?>
                    </div>
                <?php endif; ?>
                
                <div class="action-buttons">
                    <?php if ($whatsapp && $whatsapp['enable_whatsapp']): ?>
                        <button onclick="openOrderModal(<?php echo $product['id']; ?>)" class="btn-add-cart" style="background: var(--primary); color: white; border: none; font-size: 1.1rem; padding: 15px 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                            <i class="fab fa-whatsapp" style="font-size: 1.3rem;"></i> Buy via WhatsApp
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Reviews Section -->
        <div style="margin-top: 5rem;">
            <h3 class="section-title" style="text-align: left; margin-bottom: 2rem;">Customer Reviews</h3>
            
            <div class="grid grid-2" style="background: white; padding: 2rem; border-radius: var(--radius-lg); box-shadow: var(--shadow);">
                <div style="text-align: center; display: flex; flex-direction: column; justify-content: center; align-items: center; border-right: 1px solid var(--border);">
                    <div style="font-size: 4rem; font-weight: 800; color: var(--text); line-height: 1;">4.8</div>
                    <div style="color: var(--accent); font-size: 1.5rem; margin: 0.5rem 0;">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                    </div>
                    <div style="color: var(--text-light); font-size: 1rem;">Based on 12 reviews</div>
                </div>
                
                <div style="padding-left: 2rem;">
                    <!-- Review Item -->
                    <div style="margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px solid var(--border);">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                            <strong style="color: var(--text); font-size: 1.1rem;">Sarah J.</strong>
                            <span style="color: var(--text-light); font-size: 0.9rem;">2 days ago</span>
                        </div>
                        <div style="color: var(--accent); font-size: 0.9rem; margin-bottom: 0.8rem;">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p style="color: var(--text-light); margin: 0; font-style: italic;">"Absolutely love this product! The quality is amazing and it arrived so quickly. Will definitely order again."</p>
                    </div>
                    
                    <!-- Review Item -->
                    <div style="margin-bottom: 1.5rem;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                            <strong style="color: var(--text); font-size: 1.1rem;">Rahul M.</strong>
                            <span style="color: var(--text-light); font-size: 0.9rem;">1 week ago</span>
                        </div>
                        <div style="color: var(--accent); font-size: 0.9rem; margin-bottom: 0.8rem;">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i>
                        </div>
                        <p style="color: var(--text-light); margin: 0; font-style: italic;">"Great value for money. The fabric is soft and comfortable. Just wish there were more color options."</p>
                    </div>
                    
                            <button onclick="toggleReviewForm()" style="background: transparent; border: 2px solid var(--border); padding: 10px 20px; border-radius: 50px; color: var(--text); cursor: pointer; font-weight: 600; transition: var(--transition); margin-top: 1rem;">
                                Write a Review
                            </button>
                            
                            <!-- Hidden Review Form -->
                            <div id="reviewFormContainer" style="display: none; margin-top: 2rem; padding-top: 2rem; border-top: 1px dashed var(--border); animation: fadeIn 0.3s;">
                                <h4 style="margin-bottom: 1rem;">Write Your Review</h4>
                                <form>
                                    <div style="margin-bottom: 15px;">
                                        <label style="display: block; font-weight: 600; margin-bottom: 5px;">Rating</label>
                                        <select style="width: 100%; padding: 10px; border: 1px solid var(--border); border-radius: var(--radius);">
                                            <option value="5">⭐⭐⭐⭐⭐ (Excellent)</option>
                                            <option value="4">⭐⭐⭐⭐ (Good)</option>
                                            <option value="3">⭐⭐⭐ (Average)</option>
                                            <option value="2">⭐⭐ (Poor)</option>
                                            <option value="1">⭐ (Terrible)</option>
                                        </select>
                                    </div>
                                    <div style="margin-bottom: 15px;">
                                        <label style="display: block; font-weight: 600; margin-bottom: 5px;">Your Review</label>
                                        <textarea rows="4" style="width: 100%; padding: 10px; border: 1px solid var(--border); border-radius: var(--radius); resize: vertical;" placeholder="Write your experience here..."></textarea>
                                    </div>
                                    <button type="button" class="btn-add-cart" style="width: auto; padding: 10px 30px;">Submit Review</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <script>
            function toggleReviewForm() {
                var form = document.getElementById('reviewFormContainer');
                if (form.style.display === 'none') {
                    form.style.display = 'block';
                } else {
                    form.style.display = 'none';
                }
            }
        </script>
    </div>
</section>

<?php if ($whatsapp && $whatsapp['enable_whatsapp']): ?>
<!-- Order Modal -->
<div id="orderModal" class="modal" style="display:none; position: fixed; z-index: 10000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5); backdrop-filter: blur(5px);">
    <div class="modal-content" style="background-color: #fff; margin: 5% auto; padding: 0; border: none; width: 90%; max-width: 500px; border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); animation: fadeIn 0.3s; overflow: hidden; font-family: 'Poppins', 'Inter', sans-serif;">
        <div class="modal-header" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); color: white; padding: 20px; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; font-size: 1.3rem; font-weight: 700; color: white;">Order Details</h3>
            <span class="close-order-modal" style="color: #ffffff; font-size: 24px; cursor: pointer; padding: 5px;"><i class="fas fa-times"></i></span>
        </div>
        <div class="modal-body" style="padding: 30px;">
            <form id="orderForm">
                <input type="hidden" id="modal_website_id" name="website_id" value="<?php echo $website['id']; ?>">
                <input type="hidden" id="modal_product_id" name="product_id" value="<?php echo $product['id']; ?>">
                
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text); font-size: 0.95rem;">Full Name <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="name" required style="width: 100%; padding: 12px 15px; border: 1px solid var(--border); border-radius: var(--radius); font-family: inherit; font-size: 1rem; color: var(--text); background: var(--bg-light); transition: var(--transition); outline: none;" placeholder="John Doe">
                </div>
                
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text); font-size: 0.95rem;">Mobile Number <span style="color:var(--danger)">*</span></label>
                    <input type="tel" name="phone" required style="width: 100%; padding: 12px 15px; border: 1px solid var(--border); border-radius: var(--radius); font-family: inherit; font-size: 1rem; color: var(--text); background: var(--bg-light); transition: var(--transition); outline: none;" placeholder="+91 98765 43210">
                </div>
                
                <div style="margin-bottom: 25px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: var(--text); font-size: 0.95rem;">Delivery Address</label>
                    <textarea name="address" rows="3" style="width: 100%; padding: 12px 15px; border: 1px solid var(--border); border-radius: var(--radius); font-family: inherit; font-size: 1rem; color: var(--text); background: var(--bg-light); transition: var(--transition); outline: none; resize: vertical;" placeholder="House No, Street, City, Pincode"></textarea>
                </div>
                
                <button type="submit" id="submitOrderBtn" class="btn-add-cart" style="background: var(--primary); color: white; border: none; width: 100%; padding: 15px; font-size: 1.1rem; box-shadow: 0 5px 15px rgba(0,0,0,0.2); border-radius: 50px;">
                    <i class="fab fa-whatsapp" style="font-size: 1.2rem;"></i> <span style="font-weight: 700;">Place Order on WhatsApp</span>
                </button>
                <div id="orderLoading" style="display:none; text-align: center; margin-top: 15px; color: var(--text-light); font-weight: 500;">
                    <i class="fas fa-spinner fa-spin"></i> Processing your order...
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
    // Order Modal Logic
    const orderModal = document.getElementById('orderModal');
    const closeOrderModal = document.querySelector('.close-order-modal');

    function openOrderModal(productId) {
        if(productId) document.getElementById('modal_product_id').value = productId;
        orderModal.style.display = "block";
        document.body.style.overflow = "hidden"; // Prevent background scrolling
    }

    if (closeOrderModal) {
        closeOrderModal.onclick = function() {
            orderModal.style.display = "none";
            document.body.style.overflow = "auto";
        }
    }

    window.onclick = function(event) {
        if (event.target == orderModal) {
            orderModal.style.display = "none";
            document.body.style.overflow = "auto";
        }
    }

    // Handle Form Submission
    const orderForm = document.getElementById('orderForm');
    if (orderForm) {
        orderForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const btn = document.getElementById('submitOrderBtn');
            const loading = document.getElementById('orderLoading');
            const formData = new FormData(this);
            
            // Convert FormData to object
            const data = {};
            formData.forEach((value, key) => data[key] = value);
            
            // Open new tab info immediately to prevent popup blockers
            const waWindow = window.open('about:blank', '_blank');
            if (waWindow) {
                waWindow.document.write('<html><body style="font-family:sans-serif;text-align:center;padding:50px;">Processing your order... Please wait.</body></html>');
            }
            
            const originalBtnText = btn.innerHTML;
            btn.disabled = true;
            btn.style.opacity = '0.7';
            btn.innerHTML = 'Sending...';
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
                    // Redirect new tab to WhatsApp
                    if (waWindow) {
                        waWindow.location.href = result.whatsapp_url;
                    } else {
                        // Fallback if popup blocked
                        window.location.href = result.whatsapp_url;
                    }
                    
                    // Close modal and reset form
                    orderModal.style.display = "none";
                    orderForm.reset();
                    
                    btn.disabled = false;
                    btn.style.opacity = '1';
                    btn.innerHTML = originalBtnText;
                    loading.style.display = 'none';
                } else {
                    if (waWindow) waWindow.close();
                    alert(result.message || 'Error occurred');
                    btn.disabled = false;
                    btn.style.opacity = '1';
                    btn.innerHTML = originalBtnText;
                    loading.style.display = 'none';
                }
            })
            .catch(error => {
                if (waWindow) waWindow.close();
                console.error('Error:', error);
                alert('Network error. Please try again.');
                btn.disabled = false;
                btn.style.opacity = '1';
                btn.innerHTML = originalBtnText;
                loading.style.display = 'none';
            });
        });
    }
</script>

<?php
// Include footer
include __DIR__ . '/../includes/footer.php';
?>