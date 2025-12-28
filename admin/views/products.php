<!DOCTYPE html>
<html lang="en">
<?php $page_title = 'Products'; include __DIR__ . '/partials/head.php'; ?>
<body class="admin-panel">
    <?php include __DIR__ . '/partials/header.php'; ?>
    
    <div class="admin-container">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
        
        <main class="admin-content">
            <div class="page-header">
                <h1>📦 Products</h1>
                <p>Manage your e-commerce products</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h2>All Products</h2>
                    <button class="btn btn-primary" onclick="openAddModal()">+ Add Product</button>
                </div>
                <div class="card-body">
                    <!-- Filters Bar -->
                    <div class="filters-bar" style="display: flex; gap: 15px; margin-bottom: 20px; flex-wrap: wrap;">
                        <select id="filterWebsite" onchange="filterProductsTable()" style="padding: 8px; border-radius: 6px; border: 1px solid var(--dark-border); background: var(--dark-bg); color: var(--text-primary); min-width: 150px;">
                            <option value="">All Websites</option>
                            <?php foreach ($websites as $w): ?>
                                <option value="<?php echo htmlspecialchars($w['website_name']); ?>"><?php echo htmlspecialchars($w['website_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                         <select id="filterCategory" onchange="filterProductsTable()" style="padding: 8px; border-radius: 6px; border: 1px solid var(--dark-border); background: var(--dark-bg); color: var(--text-primary); min-width: 150px;">
                            <option value="">All Categories</option>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?php echo htmlspecialchars($c['category_name']); ?>"><?php echo htmlspecialchars($c['category_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="text" id="filterSearch" onkeyup="filterProductsTable()" placeholder="Search products..." style="padding: 8px; border-radius: 6px; border: 1px solid var(--dark-border); background: var(--dark-bg); color: var(--text-primary); flex-grow: 1;">
                    </div>

                    <?php if (empty($products)): ?>
                        <div class="empty-state" style="text-align: center; padding: 40px;">
                            <i class="fas fa-box-open" style="font-size: 48px; color: var(--text-muted); margin-bottom: 20px;"></i>
                            <h3>No Products Found</h3>
                            <p style="color: var(--text-secondary);">Start by adding your first product.</p>
                            <button class="btn btn-primary" onclick="openAddModal()" style="margin-top: 15px;">+ Add Product</button>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="data-table" id="productsTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Image</th>
                                        <th>Website</th>
                                        <th>Category</th>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($products as $prod): ?>
                                        <tr>
                                            <td style="font-family: monospace; color: var(--text-muted);">#<?php echo $prod['id']; ?></td>
                                            <td>
                                                <?php if($prod['product_image']): ?>
                                                    <img src="<?php echo asset_url($prod['product_image']); ?>" alt="Img" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px;">
                                                <?php else: ?>
                                                    <div style="width: 40px; height: 40px; background: var(--bg-level-1); border-radius: 4px; display: flex; align-items: center; justify-content: center; color: var(--text-muted);"><i class="fas fa-image"></i></div>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <span class="badge" style="background: var(--bg-level-1); color: var(--text-secondary); padding: 2px 8px; border-radius: 4px; font-size: 0.85em;"><?php echo htmlspecialchars($prod['website_name']); ?></span>
                                            </td>
                                            <td><?php echo htmlspecialchars($prod['category_name']); ?></td>
                                            <td><strong style="color: var(--text-primary); font-size: 1.05em;"><?php echo htmlspecialchars($prod['product_name']); ?></strong></td>
                                            <td style="font-weight: bold; color: var(--primary-color);"><?php echo format_price($prod['price']); ?></td>
                                            <td>
                                                <label class="switch">
                                                    <input type="checkbox" onchange="toggleStatus(<?php echo $prod['id']; ?>, 'products', this)" <?php echo $prod['status'] == 'active' ? 'checked' : ''; ?>>
                                                    <span class="slider round"></span>
                                                </label>
                                            </td>
                                            <td>
                                                <div class="action-buttons" style="display: flex; gap: 5px;">
                                                    <button class="btn-icon btn-edit" onclick='editProduct(<?php echo json_encode($prod, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>)' title="Edit">
                                                        <i class="fas fa-pencil-alt"></i>
                                                    </button>
                                                    <form method="POST" style="display:inline;">
                                                        <input type="hidden" name="id" value="<?php echo $prod['id']; ?>">
                                                        <button type="submit" name="delete_product" class="btn-icon btn-delete" title="Delete" onclick="return confirm('Delete?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <div id="addModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle">Add Product</h2>
            <form method="POST" enctype="multipart/form-data" id="productForm">
                <input type="hidden" name="id" id="prod_id">
                <div class="form-group">
                    <label>Website *</label>
                    <select name="website_id" id="website_id" required>
                        <?php foreach ($websites as $w): ?>
                            <option value="<?php echo $w['id']; ?>"><?php echo htmlspecialchars($w['website_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Category *</label>
                    <select name="category_id" id="category_id" required>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?php echo $c['id']; ?>" data-website-id="<?php echo $c['website_id']; ?>"><?php echo htmlspecialchars($c['category_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Product Name *</label>
                    <input type="text" name="product_name" id="product_name" required>
                </div>
                <div class="form-group">
                    <label>Original Price (MRP)</label>
                    <input type="number" name="original_price" id="original_price" step="0.01">
                </div>
                <div class="form-group">
                    <label>Price * (Selling Price)</label>
                    <input type="number" name="price" id="price" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" id="description" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>Product Image</label>
                    <input type="file" name="product_image" accept="image/*">
                </div>
                <div class="form-group">
                    <label>Stock Status *</label>
                    <select name="stock_status" id="stock_status" required>
                        <option value="in_stock">In Stock</option>
                        <option value="out_of_stock">Out of Stock</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" id="status" required>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <button type="submit" name="add_product" id="submitBtn" class="btn btn-primary">Add Product</button>
            </form>
        </div>
    </div>

    <script>
        function filterProductsTable() {
            const websiteFilter = document.getElementById('filterWebsite').value.toLowerCase();
            const categoryFilter = document.getElementById('filterCategory').value.toLowerCase();
            const searchText = document.getElementById('filterSearch').value.toLowerCase();
            
            const table = document.getElementById('productsTable');
            const rows = table.getElementsByTagName('tr');
            
            // Start from 1 to skip header
            for (let i = 1; i < rows.length; i++) {
                const row = rows[i];
                const cells = row.getElementsByTagName('td');
                if (cells.length < 5) continue; // Skip if not data row
                
                // Column Indices: Website=2, Category=3, Product Name=4
                const website = cells[2].textContent.toLowerCase();
                const category = cells[3].textContent.toLowerCase();
                const productName = cells[4].textContent.toLowerCase();
                
                const matchesWebsite = websiteFilter === '' || website.includes(websiteFilter);
                const matchesCategory = categoryFilter === '' || category.includes(categoryFilter);
                const matchesSearch = searchText === '' || productName.includes(searchText);
                
                if (matchesWebsite && matchesCategory && matchesSearch) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        }

        document.getElementById('website_id').addEventListener('change', function() {
            filterCategories(this.value);
        });

        function filterCategories(websiteId) {
            const categorySelect = document.getElementById('category_id');
            const options = categorySelect.options;
            let firstVisible = null;
            
            for (let i = 0; i < options.length; i++) {
                const opt = options[i];
                if (opt.getAttribute('data-website-id') == websiteId) {
                    opt.style.display = 'block'; // Or 'option' for older browsers, but display work usually
                    opt.hidden = false;
                    if (!firstVisible) firstVisible = opt;
                } else {
                    opt.style.display = 'none';
                    opt.hidden = true;
                }
            }
            
            // Auto-select first valid option
            if (firstVisible) {
                categorySelect.value = firstVisible.value;
            } else {
                categorySelect.value = '';
            }
        }

        function editProduct(prod) {
            document.getElementById('modalTitle').innerText = 'Edit Product';
            document.getElementById('prod_id').value = prod.id;
            document.getElementById('website_id').value = prod.website_id;
            
            // Trigger filter immediately
            filterCategories(prod.website_id);
            
            document.getElementById('category_id').value = prod.category_id; // Set value AFTER filtering
            
            document.getElementById('product_name').value = prod.product_name;
            document.getElementById('original_price').value = prod.original_price || '';
            document.getElementById('price').value = prod.price;
            document.getElementById('description').value = prod.description || '';
            document.getElementById('stock_status').value = prod.stock_status;
            document.getElementById('status').value = prod.status;
            
            const btn = document.getElementById('submitBtn');
            btn.name = 'update_product';
            btn.innerText = 'Update Product';
            
            document.getElementById('addModal').style.display = 'block';
        }
        
        // Also trigger on Add Modal open (default selection)
        function openAddModal() {
             document.getElementById('addModal').style.display='block';
             const websiteId = document.getElementById('website_id').value;
             filterCategories(websiteId);
        }

        function closeModal() {
            document.getElementById('addModal').style.display = 'none';
            document.getElementById('productForm').reset();
            document.getElementById('prod_id').value = '';
            document.getElementById('modalTitle').innerText = 'Add Product';
            const btn = document.getElementById('submitBtn');
            btn.name = 'add_product';
            btn.innerText = 'Add Product';
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('addModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>

    <style>
        .modal { position: fixed; z-index: 9999; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); overflow: auto; }
        .modal-content { background-color: var(--dark-surface); margin: 5% auto; padding: 30px; border-radius: var(--radius-lg); width: 90%; max-width: 600px; }
        .close { color: var(--text-secondary); float: right; font-size: 28px; font-weight: bold; cursor: pointer; }
        .close:hover { color: var(--text-primary); }
        .form-group { margin-bottom: var(--spacing-md); }
        .form-group label { display: block; margin-bottom: var(--spacing-xs); color: var(--text-primary); font-weight: 500; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 0.75rem; border: 1px solid var(--dark-border); border-radius: var(--radius-md); background: var(--dark-bg); color: var(--text-primary); }
        .btn-danger { background: var(--danger-color); color: white; }
        .card { background: var(--dark-surface); border: 1px solid var(--dark-border); border-radius: var(--radius-lg); margin-bottom: var(--spacing-lg); }
        .card-header { padding: var(--spacing-md); border-bottom: 1px solid var(--dark-border); display: flex; justify-content: space-between; align-items: center; }
        .card-body { padding: var(--spacing-md); }
    </style>

</body>
</html>
