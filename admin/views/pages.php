<!DOCTYPE html>
<html lang="en">
<?php $page_title = 'Pages'; include __DIR__ . '/partials/head.php'; ?>
<body class="admin-panel">
    <?php include __DIR__ . '/partials/header.php'; ?>
    
    <div class="admin-container">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
        
        <main class="admin-content">
            <div class="page-header">
                <h1>📄 Pages</h1>
                <p>Manage CMS pages for your websites</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h2>All Pages</h2>
                    <button class="btn btn-primary" onclick="document.getElementById('addModal').style.display='block'">+ Add Page</button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Website</th>
                                    <th>Page Title</th>
                                    <th>Slug</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pages as $page): ?>
                                    <tr>
                                        <td>#<?php echo $page['id']; ?></td>
                                        <td><?php echo htmlspecialchars($page['website_name']); ?></td>
                                        <td><strong><?php echo htmlspecialchars($page['page_title']); ?></strong></td>
                                        <td><code><?php echo htmlspecialchars($page['page_slug']); ?></code></td>
                                        <td>
                                            <label class="switch">
                                                <input type="checkbox" onchange="toggleStatus(<?php echo $page['id']; ?>, 'pages', this)" <?php echo $page['status'] == 'published' ? 'checked' : ''; ?>>
                                                <span class="slider round"></span>
                                            </label>
                                            <span class="status-label"><?php echo ucfirst($page['status']); ?></span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($page['created_at'])); ?></td>
                                        <td>
                                            <button class="btn-icon btn-edit" onclick='editPage(<?php echo json_encode($page); ?>)' title="Edit">
                                                <i class="fas fa-pencil-alt"></i>
                                            </button>
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="id" value="<?php echo $page['id']; ?>">
                                                <button type="submit" name="delete_page" class="btn-icon btn-delete" title="Delete" onclick="return confirm('Delete?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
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
            <h2 id="modalTitle">Add Page</h2>
            <form method="POST" id="pageForm">
                <input type="hidden" name="id" id="page_id">
                <div class="form-group">
                    <label>Website *</label>
                    <select name="website_id" id="website_id" required>
                        <?php foreach ($websites as $w): ?>
                            <option value="<?php echo $w['id']; ?>"><?php echo htmlspecialchars($w['website_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Page Title *</label>
                    <input type="text" name="page_title" id="page_title" required>
                </div>
                <div class="form-group">
                    <label>Page Content</label>
                    <textarea name="page_content" id="page_content" rows="10"></textarea>
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_index" id="is_index" value="1">
                        Set as homepage
                    </label>
                </div>
                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" id="status" required>
                        <option value="published">Published</option>
                        <option value="draft">Draft</option>
                    </select>
                </div>
                <button type="submit" name="add_page" id="submitBtn" class="btn btn-primary">Add Page</button>
            </form>
        </div>
    </div>

    <script>
        function editPage(page) {
            document.getElementById('modalTitle').innerText = 'Edit Page';
            document.getElementById('page_id').value = page.id;
            document.getElementById('website_id').value = page.website_id;
            document.getElementById('page_title').value = page.page_title;
            document.getElementById('page_content').value = page.page_content || '';
            document.getElementById('is_index').checked = page.is_index == 1;
            document.getElementById('status').value = page.status;
            
            const btn = document.getElementById('submitBtn');
            btn.name = 'update_page';
            btn.innerText = 'Update Page';
            
            document.getElementById('addModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('addModal').style.display = 'none';
            document.getElementById('pageForm').reset();
            document.getElementById('page_id').value = '';
            document.getElementById('modalTitle').innerText = 'Add Page';
            const btn = document.getElementById('submitBtn');
            btn.name = 'add_page';
            btn.innerText = 'Add Page';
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
        .card { background: var(--dark-surface); border: 1px solid var(--dark-border); border-radius: var(--radius-lg); margin-bottom: var(--spacing-lg); }
        .card-header { padding: var(--spacing-md); border-bottom: 1px solid var(--dark-border); display: flex; justify-content: space-between; align-items: center; }
        .card-body { padding: var(--spacing-md); }
    </style>

</body>
</html>
