<!DOCTYPE html>
<html lang="en">
<?php $page_title = 'Websites'; include __DIR__ . '/partials/head.php'; ?>
<body class="admin-panel">
    <?php include __DIR__ . '/partials/header.php'; ?>
    
    <div class="admin-container">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
        
        <main class="admin-content">
            <div class="page-header">
                <h1>🌐 Websites</h1>
                <p>Manage all your websites from one place</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <span>⚠️</span> <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <span>✓</span> <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h2>All Websites</h2>
                    <button class="btn btn-primary" onclick="openAddModal()">
                        + Add New Website
                    </button>
                </div>
                <div class="card-body">
                    <?php if (empty($websites)): ?>
                        <p class="empty-state">No websites yet. Create your first website!</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Logo</th>
                                        <th>Website Name</th>
                                        <th>Base URL</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($websites as $website): ?>
                                        <tr>
                                            <td>#<?php echo $website['id']; ?></td>
                                            <td>
                                                <?php if (!empty($website['logo'])): ?>
                                                    <img src="<?php echo base_url('assets/uploads/logos/' . $website['logo']); ?>" alt="Logo" style="width: 40px; height: 40px; object-fit: contain; border-radius: 4px; border: 1px solid #eee;">
                                                <?php else: ?>
                                                    <span style="font-size: 0.8rem; color: #ccc;">No Logo</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><strong><?php echo htmlspecialchars($website['website_name']); ?></strong></td>
                                            <td><code><?php echo htmlspecialchars($website['base_url']); ?></code></td>
                                            <td><span class="badge badge-<?php echo $website['website_type']; ?>"><?php echo ucfirst($website['website_type']); ?></span></td>
                                            <td>
                                                <label class="switch">
                                                    <input type="checkbox" onchange="toggleStatus(<?php echo $website['id']; ?>, 'websites', this)" <?php echo $website['status'] == 'enabled' ? 'checked' : ''; ?>>
                                                    <span class="slider round"></span>
                                                </label>
                                                <span class="status-label"><?php echo ucfirst($website['status']); ?></span>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($website['created_at'])); ?></td>
                                            <td>
                                                <?php 
                                                    // Generate a clean slug for the URL based on website name
                                                    $site_slug = strtolower(str_replace([' ', '-', '_'], '', $website['website_name'])); 
                                                ?>
                                                <a href="<?php echo base_url($site_slug); ?>" target="_blank" class="btn-icon btn-view" title="Preview Website">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <button class="btn-icon btn-edit" onclick='editWebsite(<?php echo htmlspecialchars(json_encode($website), ENT_QUOTES, 'UTF-8'); ?>)' title="Edit">
                                                    <i class="fas fa-pencil-alt"></i>
                                                </button>
                                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this website and all its data?');">
                                                    <input type="hidden" name="id" value="<?php echo $website['id']; ?>">
                                                    <button type="submit" name="delete_website" class="btn-icon btn-delete" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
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

    <!-- Add/Edit Website Modal -->
    <div id="websiteModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle">Add New Website</h2>
            <form method="POST" id="websiteForm" enctype="multipart/form-data">
                <input type="hidden" name="id" id="website_id">
                
                <div class="form-group">
                    <label>Website Name *</label>
                    <input type="text" name="website_name" id="website_name" required onkeyup="generateURL()">
                    <small style="color: var(--text-muted);">This will be used to generate the URL automatically</small>
                </div>
                
                <div class="form-group">
                    <label>Base URL *</label>
                    <input type="text" name="base_url" id="base_url" placeholder="mywebsite.local" required>
                    <small style="color: var(--text-muted);">Auto-generated from website name. You can edit it.</small>
                </div>
                
                <div class="form-group">
                    <label>Website Type *</label>
                    <div style="display: flex; gap: 10px;">
                        <select name="website_type" id="website_type" required onchange="toggleCustomType(this)" style="flex-grow: 1;">
                            <option value="normal">Normal Website</option>
                            <option value="ecommerce">E-Commerce Website</option>
                            <option value="tech_gadgets">Technology & Gadgets Store</option>
                            <option value="business">Business / Corporate Website</option>
                            <option value="service">Service-Based Website</option>
                            <option value="portfolio">Portfolio Website</option>
                            <option value="blog">Blog / Content Website</option>
                            <option value="landing_page">Landing Page Website</option>
                            <option value="startup">Startup Website</option>
                            <option value="educational">Educational Website</option>
                            <option value="custom">Custom Website</option>
                        </select>
                        <input type="text" name="custom_website_type" id="custom_website_type" placeholder="Enter Custom Type" style="display: none; flex-grow: 1; border: 1px solid var(--primary-color);">
                    </div>
                </div>

                <!-- Hidden Content Fields (Edited via Settings Page) -->
                <div style="display:none;">
                    <input type="text" name="meta_title" id="meta_title">
                    <textarea name="meta_description" id="meta_description"></textarea>
                    <input type="email" name="email" id="email">
                    <input type="text" name="phone" id="phone">
                    <input type="text" name="phone" id="phone">
                    <textarea name="address" id="address"></textarea>
                    <input type="text" name="gst_number" id="gst_number">
                    
                    <!-- Socials -->
                    <input type="text" name="whatsapp_number" id="whatsapp_number">
                    <textarea name="whatsapp_msg" id="whatsapp_msg"></textarea>
                    <input type="text" name="instagram_url" id="instagram_url">
                    <input type="text" name="facebook_url" id="facebook_url">
                    <input type="text" name="youtube_url" id="youtube_url">
                    
                    <!-- Tech/Design -->
                    <textarea name="custom_css" id="custom_css"></textarea>
                    <textarea name="custom_js" id="custom_js"></textarea>
                    <select name="font_family" id="font_family"><option value="Inter">Inter</option><option value="Poppins">Poppins</option><option value="Roboto">Roboto</option><option value="Outfit">Outfit</option><option value="Open Sans">Open Sans</option><option value="Lato">Lato</option><option value="Montserrat">Montserrat</option></select>
                    
                    <!-- Hero -->
                    <input type="text" name="hero_title" id="hero_title">
                    <textarea name="hero_text" id="hero_text"></textarea>
                    <input type="text" name="hero_btn_text" id="hero_btn_text">
                    <input type="text" name="hero_btn_url" id="hero_btn_url">
                    <input type="file" name="hero_image" id="hero_image">
                </div>
                
                <div class="alert alert-info" style="background: #e3f2fd; color: #0d47a1; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem;">
                    <i class="fas fa-info-circle"></i> To edit website content (Text, Images, Contact, SEO), please go to <a href="<?php echo base_url('admin/settings'); ?>" style="color: #0d47a1; text-decoration: underline; font-weight: bold;">Settings > Website Content</a>.
                </div>
                
                <div class="form-group">
                    <label>Website Logo</label>
                    <input type="file" name="logo" id="logo" accept="image/*">
                    <div id="modal_logo_preview" style="margin-top: 10px;"></div>
                </div>

                <div class="form-group">
                    <label>Status *</label>
                    <select name="status" id="status" required>
                        <option value="enabled">Enabled</option>
                        <option value="disabled">Disabled</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <button type="submit" name="add_website" id="submitBtn" class="btn btn-primary">Create Website</button>
                    <button type="button" onclick="closeModal()" class="btn btn-secondary">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .modal {
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(46, 125, 50, 0.15);
            backdrop-filter: blur(8px);
            overflow: auto;
            animation: fadeIn 0.3s;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .modal-content {
            background: #FFFFFF;
            margin: 3% auto;
            padding: 40px;
            border-radius: 20px;
            width: 90%;
            max-width: 650px;
            box-shadow: 0 20px 60px rgba(46, 125, 50, 0.2);
            border: 1px solid #E0E0E0;
            border-top: 4px solid #2E7D32;
            animation: slideDown 0.3s;
        }
        @keyframes slideDown {
            from { transform: translateY(-50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .modal-content h2 {
            margin: 0 0 30px 0;
            color: #2E7D32;
            font-size: 1.75rem;
            font-weight: 700;
            padding-bottom: 15px;
            border-bottom: 3px solid #2E7D32;
        }
        .close {
            color: var(--text-secondary);
            float: right;
            font-size: 32px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
        }
        .close:hover {
            color: var(--primary-color);
            transform: rotate(90deg);
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text-primary);
            font-weight: 600;
            font-size: 0.95rem;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #E0E0E0;
            border-radius: 10px;
            background: #FFFFFF;
            color: #1C1C1C;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #2E7D32;
            box-shadow: 0 0 0 4px rgba(46, 125, 50, 0.1);
        }
        .form-group small {
            display: block;
            margin-top: 0.5rem;
            font-size: 0.85rem;
        }
        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }
        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }
        .btn-info {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            text-decoration: none;
            display: inline-block;
        }
        .btn-info:hover {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }
        .btn-secondary {
            background: #FFFFFF;
            color: #616161;
            border: 2px solid #E0E0E0;
        }
        .btn-secondary:hover {
            background: #F0F9F1;
            border-color: #2E7D32;
            color: #2E7D32;
        }
        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            margin-right: 0.5rem;
            border-radius: 8px;
            transition: all 0.3s;
        }
        .card {
            background: var(--dark-surface);
            border: 1px solid var(--dark-border);
            border-radius: var(--radius-lg);
            margin-bottom: var(--spacing-lg);
        }
        .card-header {
            padding: var(--spacing-md);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .card-body {
            padding: var(--spacing-md);
        }
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: var(--text-muted);
        }
    </style>

    <script>
        // Custom Type Toggle
        function toggleCustomType(select) {
            const customInput = document.getElementById('custom_website_type');
            if (select.value === 'custom') {
                customInput.style.display = 'block';
                customInput.required = true;
                select.style.flexGrow = '0';
                select.style.width = '200px';
            } else {
                customInput.style.display = 'none';
                customInput.required = false;
                select.style.flexGrow = '1';
                select.style.width = 'auto'; // Reset width
            }
        }
    </script>

    <script>
        // Website Data for JS
        const websitesData = <?php echo json_encode($websites); ?>;

        // Check URL for edit_id
        window.addEventListener('DOMContentLoaded', (event) => {
            const urlParams = new URLSearchParams(window.location.search);
            const editId = urlParams.get('edit_id');
            
            if (editId && websitesData) {
                const site = websitesData.find(s => s.id == editId);
                if (site) {
                    editWebsite(site);
                    // Remove query param to clean URL
                    window.history.replaceState({}, document.title, window.location.pathname);
                }
            }
        });

        // Generate URL from website name
        function generateURL() {
            const name = document.getElementById('website_name').value;
            const url = name.toLowerCase()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '')
                .replace(/-+/g, '-')
                .trim();
            document.getElementById('base_url').value = url ? url + '.local' : '';
        }

        // Open add modal
        function openAddModal() {
            document.getElementById('modalTitle').textContent = 'Add New Website';
            document.getElementById('websiteForm').reset();
            document.getElementById('website_id').value = '';
            document.getElementById('submitBtn').name = 'add_website';
            document.getElementById('submitBtn').textContent = 'Create Website';
            document.getElementById('websiteModal').style.display = 'block';
        }

        // Edit website
        function editWebsite(website) {
            document.getElementById('modalTitle').textContent = 'Edit Website';
            document.getElementById('website_id').value = website.id;
            document.getElementById('website_name').value = website.website_name;
            document.getElementById('base_url').value = website.base_url;
            
            // Handle Custom Type Logic
            const typeSelect = document.getElementById('website_type');
            const customInput = document.getElementById('custom_website_type');
            let optionExists = Array.from(typeSelect.options).some(option => option.value === website.website_type);
            
            if (optionExists) {
                typeSelect.value = website.website_type;
                customInput.value = '';
            } else {
                typeSelect.value = 'custom';
                customInput.value = website.website_type;
            }
            toggleCustomType(typeSelect);

            // Logo Preview
            const logoPreview = document.getElementById('modal_logo_preview');
            if (website.logo) {
                logoPreview.innerHTML = `<img src="<?php echo base_url('assets/uploads/logos/'); ?>${website.logo}" style="max-height: 60px; border-radius: 4px; border: 1px solid #ddd;">`;
            } else {
                logoPreview.innerHTML = '';
            }

            document.getElementById('meta_title').value = website.meta_title || '';
            document.getElementById('meta_title').value = website.meta_title || '';
            document.getElementById('meta_description').value = website.meta_description || '';
            document.getElementById('email').value = website.email || '';
            document.getElementById('phone').value = website.phone || '';
            document.getElementById('phone').value = website.phone || '';
            document.getElementById('address').value = website.address || '';
            document.getElementById('gst_number').value = website.gst_number || '';
            document.getElementById('whatsapp_number').value = website.whatsapp_number || '';
            document.getElementById('whatsapp_msg').value = website.whatsapp_msg || '';
            document.getElementById('instagram_url').value = website.instagram_url || '';
            document.getElementById('facebook_url').value = website.facebook_url || '';
            document.getElementById('youtube_url').value = website.youtube_url || '';
            document.getElementById('custom_css').value = website.custom_css || '';
            document.getElementById('custom_js').value = website.custom_js || '';
            document.getElementById('font_family').value = website.font_family || 'Inter';
            document.getElementById('hero_title').value = website.hero_title || '';
            document.getElementById('hero_text').value = website.hero_text || '';
            document.getElementById('hero_btn_text').value = website.hero_btn_text || '';
            document.getElementById('hero_btn_url').value = website.hero_btn_url || '';
            document.getElementById('status').value = website.status;
            document.getElementById('submitBtn').name = 'update_website';
            document.getElementById('submitBtn').textContent = 'Update Website';
            document.getElementById('websiteModal').style.display = 'block';
        }

        // Close modal
        function closeModal() {
            document.getElementById('websiteModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('websiteModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>

</body>
</html>
