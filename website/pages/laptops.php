<?php include __DIR__ . '/../includes/header.php'; ?>

<style>
    .laptops-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 20px;
        font-family: 'Inter', sans-serif;
    }
    .controls-bar {
        background: white;
        padding: 15px 20px;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        margin-bottom: 20px;
        display: flex;
        gap: 20px;
        align-items: center;
        flex-wrap: wrap;
    }
    .control-group {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .data-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
    }
    .data-table th, .data-table td {
        padding: 15px;
        text-align: left;
        border-bottom: 1px solid #f0f0f0;
    }
    .data-table th {
        background: #f8fafc;
        font-weight: 600;
        color: #64748b;
    }
    .data-table tr:hover {
        background: #f8fafc;
    }
    .status-badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.85em;
        font-weight: 500;
    }
    .status-stock { background: #dcfce7; color: #166534; }
    .status-low { background: #fef9c3; color: #854d0e; }
</style>

<div class="laptops-container" id="laptopsApp">
    <div class="text-center mb-4">
        <h1 style="font-size: 2.5rem; color: var(--text-primary);">Laptops</h1>
        <p style="color: var(--text-secondary);">High-performance laptops for work and gaming on this also</p>
    </div>

    <!-- Controls -->
    <div class="controls-bar">
        <div class="control-group">
            <label>Header Color:</label>
            <input type="color" id="headerColor" value="#1e293b" onchange="updateStyles()">
        </div>
        <div class="control-group">
            <label>Font Family:</label>
            <select id="fontFamily" onchange="updateStyles()" style="padding: 5px; border-radius: 4px; border: 1px solid #ddd;">
                <option value="'Inter', sans-serif">Inter</option>
                <option value="'Roboto', sans-serif">Roboto</option>
                <option value="'Courier New', monospace">Monospace</option>
                <option value="'Times New Roman', serif">Serif</option>
            </select>
        </div>
    </div>

    <!-- Data Table -->
    <div style="overflow-x: auto;">
        <table class="data-table" id="laptopTable">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Model</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Get Laptops with Website Settings
                $laptops = [];
                $db = get_db_connection();
                if ($db) {
                    $sql = "SELECT p.*, w.website_name, w.whatsapp_number, w.whatsapp_msg, w.enable_whatsapp 
                            FROM products p 
                            JOIN categories c ON p.category_id = c.id 
                            LEFT JOIN websites w ON p.website_id = w.id
                            WHERE c.slug LIKE '%laptop%' OR c.category_name LIKE '%Laptop%' 
                            ORDER BY p.id DESC";
                    $result = $db->query($sql);
                    if ($result && $result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            $laptops[] = $row;
                        }
                    }
                }

                if (count($laptops) > 0):
                    foreach ($laptops as $laptop): 
                        $has_image = !empty($laptop['product_image']);
                        $image_path = $has_image ? asset_url('uploads/products/' . $laptop['product_image']) : '';
                        $is_in_stock = ($laptop['stock_status'] == 'in_stock');
                        $status_class = $is_in_stock ? 'status-stock' : 'status-low';
                        $status_text = $is_in_stock ? 'In Stock' : 'Out of Stock';
                        $price_display = format_price($laptop['price']);
                        if (!empty($laptop['original_price']) && $laptop['original_price'] > $laptop['price']) {
                            $price_display .= ' <small><del>' . format_price($laptop['original_price']) . '</del></small>';
                        }
                        
                        // WhatsApp Logic
                        $wa_url = '';
                        if ($laptop['enable_whatsapp'] && !empty($laptop['whatsapp_number'])) {
                            $msg_template = $laptop['whatsapp_msg'];
                             if (empty($msg_template)) {
                                $msg_template = "Hello Admin,\nI want to inquire about:\nWebsite: {website}\nCategory: Laptops\nProduct: {product}\nPrice: {price}";
                            }
                            $msg = str_replace('{website}', $laptop['website_name'], $msg_template);
                            $msg = str_replace('{category}', 'Laptops', $msg);
                            $msg = str_replace('{product}', $laptop['product_name'], $msg);
                            $msg = str_replace('{price}', format_price($laptop['price']), $msg);
                            // Replace other placeholders with empty string if not applicable in this view
                            $msg = str_replace('{order_number}', '', $msg);
                            
                            // Fallback: If template didn't use {product}, append details (essential for static templates)
                            if (strpos($msg_template, '{product}') === false) {
                                $msg .= "\n\nInquiry about:\nProduct: " . $laptop['product_name'] . "\nPrice: " . format_price($laptop['price']);
                            }
                            
                            $wa_url = generate_whatsapp_url($laptop['whatsapp_number'], $msg);
                        }
                ?>
                <tr>
                    <td>
                        <?php if ($has_image): ?>
                            <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($laptop['product_name']); ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                        <?php else: ?>
                            <div style="width: 50px; height: 50px; background: #eee; border-radius: 4px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">💻</div>
                        <?php endif; ?>
                    </td>
                    <td><strong><?php echo htmlspecialchars($laptop['product_name']); ?></strong></td>
                    <td><?php echo substr(strip_tags($laptop['description']), 0, 100) . '...'; ?></td>
                    <td><?php echo $price_display; ?></td>
                    <td><span class="status-badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span></td>
                    <td style="white-space: nowrap;">
                        <a href="<?php echo base_url('?page=product&slug=' . $laptop['slug']); ?>" class="btn-add-cart" style="padding: 5px 15px; font-size: 0.85rem; text-decoration: none; display: inline-block;">View</a>
                        <?php if ($wa_url): ?>
                        <a href="<?php echo $wa_url; ?>" target="_blank" class="btn-add-cart" style="padding: 5px 10px; font-size: 0.85rem; text-decoration: none; display: inline-block; background: var(--primary); margin-left: 5px;">
                            <i class="fab fa-whatsapp"></i> Buy
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; 
                else: ?>
                <tr>
                    <td colspan="6" style="text-align: center; padding: 30px; color: #64748b;">
                        No laptops found in the inventory. <br>
                        <small>Add products to the "Laptops" category in Admin Panel.</small>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    function updateStyles() {
        const color = document.getElementById('headerColor').value;
        const font = document.getElementById('fontFamily').value;
        
        // Update Table Header Color
        const ths = document.querySelectorAll('.data-table th');
        ths.forEach(th => th.style.color = color);
        
        // Update Font
        document.getElementById('laptopsApp').style.fontFamily = font;
    }
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
