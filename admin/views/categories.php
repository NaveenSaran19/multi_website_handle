<!DOCTYPE html>
<html lang="en">
<?php $page_title = 'Categories'; include __DIR__ . '/partials/head.php'; ?>
<body class="admin-panel">
    <?php include __DIR__ . '/partials/header.php'; ?>
    
    <div class="admin-container">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
        
        <main class="admin-content">
            <div class="page-header">
                <h1>📁 Categories</h1>
                <p>Manage categories for your websites</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h2>All Categories</h2>
                    <button class="btn btn-primary" onclick="document.getElementById('addModal').style.display='block'">+ Add Category</button>
                </div>
                <div class="card-body">
                    <!-- Filters Bar -->
                    <div class="filters-bar" style="display: flex; gap: 15px; margin-bottom: 20px; flex-wrap: wrap;">
                         <select id="filterWebsite" onchange="filterCategoriesTable()" style="padding: 8px; border-radius: 6px; border: 1px solid var(--dark-border); background: var(--dark-bg); color: var(--text-primary); min-width: 150px;">
                            <option value="">All Websites</option>
                            <?php foreach ($websites as $w): ?>
                                <option value="<?php echo htmlspecialchars($w['website_name']); ?>"><?php echo htmlspecialchars($w['website_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="text" id="filterSearch" onkeyup="filterCategoriesTable()" placeholder="Search categories..." style="padding: 8px; border-radius: 6px; border: 1px solid var(--dark-border); background: var(--dark-bg); color: var(--text-primary); flex-grow: 1;">
                    </div>

                    <div class="table-responsive">
                        <table class="data-table" id="categoriesTable">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Website</th>
                                    <th>Category Name</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categories as $cat): ?>
                                    <tr>
                                        <td>#<?php echo $cat['id']; ?></td>
                                        <td><?php echo htmlspecialchars($cat['website_name']); ?></td>
                                        <td><strong><?php echo htmlspecialchars($cat['category_name']); ?></strong></td>
                                        <td>
                                            <label class="switch">
                                                <input type="checkbox" onchange="toggleStatus(<?php echo $cat['id']; ?>, 'categories', this)" <?php echo $cat['status'] == 'active' ? 'checked' : ''; ?>>
                                                <span class="slider round"></span>
                                            </label>
                                            <span class="status-label"><?php echo ucfirst($cat['status']); ?></span>
                                        </td>
                                        <td>
                                            <button class="btn-icon btn-edit" onclick='editCategory(<?php echo json_encode($cat); ?>)' title="Edit">
                                                <i class="fas fa-pencil-alt"></i>
                                            </button>
                                            <button type="button" class="btn-icon btn-delete" title="Delete" onclick="deleteCategory(<?php echo $cat['id']; ?>, this)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div id="addModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle">Add Category</h2>
            <form method="POST" enctype="multipart/form-data" id="categoryForm">
                <input type="hidden" name="id" id="cat_id">
                <div class="form-group">
                    <label>Website *</label>
                    <select name="website_id" id="website_id" required>
                        <?php foreach ($websites as $w): ?>
                            <option value="<?php echo $w['id']; ?>"><?php echo htmlspecialchars($w['website_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Category Name *</label>
                    <input type="text" name="category_name" id="category_name" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" id="description" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" id="status" required>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <button type="submit" name="add_category" id="submitBtn" class="btn btn-primary">Add Category</button>
            </form>
        </div>
    </div>

    <script>
        function filterCategoriesTable() {
            const websiteFilter = document.getElementById('filterWebsite').value.toLowerCase();
            const searchText = document.getElementById('filterSearch').value.toLowerCase();
            
            const table = document.getElementById('categoriesTable');
            const rows = table.getElementsByTagName('tr');
            
            // Start from 1 to skip header
            for (let i = 1; i < rows.length; i++) {
                const row = rows[i];
                const cells = row.getElementsByTagName('td');
                if (cells.length < 3) continue;
                
                // Column Indices: Website=1, Category Name=2
                const website = cells[1].textContent.toLowerCase();
                const categoryName = cells[2].textContent.toLowerCase();
                
                const matchesWebsite = websiteFilter === '' || website.includes(websiteFilter);
                const matchesSearch = searchText === '' || categoryName.includes(searchText);
                
                if (matchesWebsite && matchesSearch) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        }

        function editCategory(cat) {
            document.getElementById('modalTitle').innerText = 'Edit Category';
            document.getElementById('cat_id').value = cat.id;
            document.getElementById('website_id').value = cat.website_id;
            document.getElementById('category_name').value = cat.category_name;
            document.getElementById('description').value = cat.description || '';
            document.getElementById('status').value = cat.status;
            
            const btn = document.getElementById('submitBtn');
            btn.name = 'update_category';
            btn.innerText = 'Update Category';
            
            document.getElementById('addModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('addModal').style.display = 'none';
            // Reset form for "Add" mode next time
            document.getElementById('categoryForm').reset();
            document.getElementById('cat_id').value = '';
            document.getElementById('modalTitle').innerText = 'Add Category';
            const btn = document.getElementById('submitBtn');
            btn.name = 'add_category';
            btn.innerText = 'Add Category';
        }
        
        window.onclick = function(event) {
            const modal = document.getElementById('addModal');
            if (event.target == modal) {
                closeModal();
            }
        }

        function deleteCategory(id, btn) {
            if (!confirm('Are you sure you want to delete this category?')) return;
            
            const row = btn.closest('tr');
            
            // Create FormData
            const formData = new FormData();
            formData.append('action', 'delete_category_ajax');
            formData.append('id', id);
            
            fetch('/multiple%20web/admin/controllers/categories.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    row.remove();
                    // Optional: Show success toast
                } else {
                    alert(data.message || 'Error deleting category');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Network error occurred');
            });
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
