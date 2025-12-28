<!DOCTYPE html>
<html lang="en">
<?php $page_title = 'Settings'; include __DIR__ . '/partials/head.php'; ?>
<body class="admin-panel">
    <?php include __DIR__ . '/partials/header.php'; ?>
    
    <div class="admin-container">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
        
        <main class="admin-content">
            <div class="page-header">
                <h1>⚙️ Settings</h1>
                <p>Manage your account and system settings</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <h2>Account Information</h2>
                </div>
                <div class="card-body">
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Username</label>
                            <p><?php echo htmlspecialchars($admin_info['username']); ?></p>
                        </div>
                        <div class="info-item">
                            <label>Email</label>
                            <p><?php echo htmlspecialchars($admin_info['email']); ?></p>
                        </div>
                        <div class="info-item">
                            <label>Full Name</label>
                            <p><?php echo htmlspecialchars($admin_info['full_name']); ?></p>
                        </div>
                        <div class="info-item">
                            <label>Last Login</label>
                            <p><?php echo $admin_info['last_login'] ? date('M d, Y H:i', strtotime($admin_info['last_login'])) : 'Never'; ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>Website Content Manager</h2>
                </div>
                <div class="card-body">
                    <p class="text-muted" style="margin-bottom: 1rem;">Select a website to edit its details below.</p>
                    
                    <div class="form-group">
                        <label>Select Website</label>
                        <select id="websiteSelector" class="form-control" onchange="loadWebsiteData()" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #ccc;">
                            <option value="">-- Choose a Website --</option>
                            <?php foreach ($websites as $site): ?>
                                <option value="<?php echo $site['id']; ?>"><?php echo htmlspecialchars($site['website_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <form method="POST" enctype="multipart/form-data" id="contentForm" style="display:none; margin-top: 20px; border-top: 1px solid #eee; padding-top: 20px;">
                        <input type="hidden" name="website_id" id="website_id">
                        
                        <!-- Branding -->
                        <div style="background: rgba(0, 0, 0, 0.05); padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                            <h3 style="margin-top:0; font-size:1.1rem; color: #555;">Branding</h3>
                            <div class="form-group">
                                <label>Website Logo</label>
                                <input type="file" name="logo" id="logo" accept="image/*">
                                <div id="logo_preview" style="margin-top: 10px;">
                                    <!-- Preview logo will be loaded here -->
                                </div>
                            </div>
                        </div>

                        <!-- Contact Info -->
                        <div class="info-grid">
                            <div class="form-group">
                                <label>Email Address</label>
                                <input type="email" name="email" id="email">
                            </div>
                            <div class="form-group">
                                <label>Phone Number</label>
                                <input type="text" name="phone" id="phone">
                            </div>
                        </div>

                        <!-- ... (JS Portion) ... -->

                       
                        <div class="form-group">
                            <label>Address</label>
                            <textarea name="address" id="address" rows="2" style="width:100%; padding: 10px; border:1px solid var(--dark-border); border-radius: 8px; background: var(--dark-bg); color: var(--text-primary);"></textarea>
                        </div>
                        <div class="form-group">
                            <label>GST Number</label>
                            <input type="text" name="gst_number" id="gst_number" placeholder="Enter GST Number (e.g., 22AAAAA0000A1Z5)">
                        </div>
                        
                        <!-- SEO Meta -->
                         <div style="background: rgba(0, 0, 0, 0.05); padding: 15px; border-radius: 10px; margin: 20px 0;">
                            <h3 style="margin-top:0; font-size:1.1rem; color: #555;">SEO Settings</h3>
                            <div class="form-group">
                                <label>Meta Title</label>
                                <input type="text" name="meta_title" id="meta_title" placeholder="Tech Store - Electronics">
                            </div>
                            <div class="form-group">
                                <label>Meta Description</label>
                                <textarea name="meta_description" id="meta_description" rows="2" style="width:100%; padding: 10px; border:1px solid var(--dark-border); border-radius: 8px; background: var(--dark-bg); color: var(--text-primary);"></textarea>
                            </div>
                        </div>

                        <h3 style="font-size: 1rem; color: #10b981; margin: 15px 0 10px;">WhatsApp & Socials</h3>
                        <div class="info-grid">
                             <div class="form-group">
                                <label>WhatsApp Number</label>
                                <input type="text" name="whatsapp_number" id="whatsapp_number" placeholder="e.g. 919876543210 (with country code)">
                            </div>
                            <div class="form-group">
                                <label>Enable WhatsApp</label>
                                <div style="display: flex; align-items: center; gap: 10px; margin-top: 10px;">
                                    <label class="switch">
                                        <input type="checkbox" name="enable_whatsapp" id="enable_whatsapp_toggle">
                                        <span class="slider round"></span>
                                    </label>
                                    <span style="font-size: 0.9em; color: var(--text-muted);">Show WhatsApp Button</span>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Instagram URL</label>
                                <input type="text" name="instagram_url" id="instagram_url">
                            </div>
                            <div class="form-group">
                                <label>Facebook URL</label>
                                <input type="text" name="facebook_url" id="facebook_url">
                            </div>
                            <div class="form-group">
                                <label>YouTube URL</label>
                                <input type="text" name="youtube_url" id="youtube_url">
                            </div>
                        </div>
                        <div class="form-group">
                             <label>WhatsApp Default Message</label>
                             <textarea name="whatsapp_msg" id="whatsapp_msg" rows="5" placeholder="Leave empty to use the system default:
*STORE NAME*
New Order Alert
Order ID: #ORD...
..." style="width:100%; padding: 10px; border:1px solid var(--dark-border); border-radius: 8px; background: var(--dark-bg); color: var(--text-primary);"></textarea>
                             <small style="color: var(--text-muted); display: block; margin-top: 5px;">
                                 <strong>Available Placeholders:</strong> <code>{website}</code>, <code>{category}</code>, <code>{product}</code>, <code>{price}</code>, <code>{order_id}</code>, <code>{customer_name}</code>
                             </small>
                        </div>

                        <!-- Main Banner Section -->
                        <div style="background: rgba(46, 125, 50, 0.05); padding: 15px; border-radius: 10px; margin: 20px 0;">
                            <h3 style="margin-top:0; font-size:1.1rem; color: var(--primary-light);">Main Banner Area</h3>
                            <div class="form-group">
                                <label>Main Heading</label>
                                <input type="text" name="hero_title" id="hero_title" placeholder="Welcome to Tech Store">
                            </div>
                            <div class="form-group">
                                <label>Sub Heading / Description</label>
                                <textarea name="hero_text" id="hero_text" rows="2" style="width:100%; padding: 10px; border:1px solid var(--dark-border); border-radius: 8px; background: var(--dark-bg); color: var(--text-primary);"></textarea>
                            </div>


                        </div>
                        
                        <div class="card" style="background: rgba(0,0,0,0.2); border: 1px solid var(--dark-border); padding: 15px; margin-bottom: 20px;">
                            <h3 style="margin-top:0; font-size:1.1rem; color: var(--primary-light);">About Page Content</h3>
                            <div class="form-group">
                                <label>About Subtitle</label>
                                <input type="text" name="about_title" id="about_title" placeholder="Learn more about our story and mission">
                            </div>
                            <div class="form-group">
                                <label>About Image</label>
                                <input type="file" name="about_image" accept="image/*">
                                <div id="about_image_preview" style="margin-top: 10px;">
                                    <!-- Preview image will be loaded here -->
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Our Story (Text)</label>
                                <textarea name="about_text" id="about_text" rows="4" placeholder="Share your company story..."></textarea>
                            </div>
                        </div>

                        <div class="info-grid">
                            <div class="form-group">
                                <label>Status</label>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <label class="switch">
                                        <input type="checkbox" id="status_toggle" onchange="updateStatusValue()">
                                        <span class="slider round"></span>
                                    </label>
                                    <span id="status_label" style="font-weight: bold; color: var(--primary);">Enabled</span>
                                    <input type="hidden" name="status" id="status" value="enabled">
                                </div>
                            </div>
                        </div>

                        <button type="submit" name="update_website_content" class="btn btn-primary" style="width: 100%; margin-top: 10px;">
                            Save Changes
                        </button>
                    </form>
                </div>
            </div>

            <script>
                const websitesData = <?php echo json_encode($websites); ?>;
                
                function loadWebsiteData() {
                    const id = document.getElementById('websiteSelector').value;
                    const form = document.getElementById('contentForm');
                    
                    if (!id) {
                        form.style.display = 'none';
                        return;
                    }
                    
                    const site = websitesData.find(s => s.id == id);
                    if (site) {
                        document.getElementById('website_id').value = site.id;
                        
                        // Logo Preview
                        const logoPreview = document.getElementById('logo_preview');
                        if (site.logo) {
                            logoPreview.innerHTML = `<img src="<?php echo base_url('assets/uploads/logos/'); ?>${site.logo}" style="max-height: 80px; border-radius: 4px; border: 1px solid var(--dark-border);">`;
                        } else {
                            logoPreview.innerHTML = '<span style="color: var(--text-secondary); font-size: 0.9em;">No logo uploaded</span>';
                        }

                        document.getElementById('email').value = site.email || '';
                        document.getElementById('phone').value = site.phone || '';
                        document.getElementById('address').value = site.address || '';
                        document.getElementById('gst_number').value = site.gst_number || '';
                        document.getElementById('meta_title').value = site.meta_title || '';
                        document.getElementById('meta_description').value = site.meta_description || '';
                        document.getElementById('whatsapp_number').value = site.whatsapp_number || '';
                        document.getElementById('enable_whatsapp_toggle').checked = (site.enable_whatsapp == 1);
                        document.getElementById('whatsapp_msg').value = site.whatsapp_msg || '';
                        document.getElementById('instagram_url').value = site.instagram_url || '';
                        document.getElementById('facebook_url').value = site.facebook_url || '';
                        document.getElementById('youtube_url').value = site.youtube_url || '';
                        document.getElementById('hero_title').value = site.hero_title || '';
                        document.getElementById('hero_text').value = site.hero_text || '';
                        
                        // About Section Population
                        document.getElementById('about_title').value = site.about_title || '';
                        document.getElementById('about_text').value = site.about_text || '';
                        
                        // About Image Preview
                        const aboutPreview = document.getElementById('about_image_preview');
                        if (site.about_image && site.about_image !== "0") {
                            aboutPreview.innerHTML = `<img src="<?php echo base_url('assets/'); ?>${site.about_image}" style="max-height: 100px; border-radius: 8px; border: 1px solid var(--dark-border);">`;
                        } else {
                            aboutPreview.innerHTML = '<span style="color: var(--text-secondary); font-size: 0.9em;">No image uploaded</span>';
                        }
                        
                        document.getElementById('status').value = site.status || 'enabled';
                        document.getElementById('status_toggle').checked = (site.status === 'enabled');
                        updateStatusValue();
                        
                        form.style.display = 'block';
                    }
                }
            </script>

            <div class="card">
                <div class="card-header">
                    <h2>Change Password</h2>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="form-group">
                            <label>Current Password *</label>
                            <div class="password-wrapper">
                                <input type="password" name="current_password" id="current_password" required>
                                <span class="eye-icon" onclick="togglePasswordVisibility('current_password')">
                                    <i class="fas fa-eye" id="eye_current_password"></i>
                                </span>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>New Password *</label>
                            <div class="password-wrapper">
                                <input type="password" name="new_password" id="new_password" required minlength="6">
                                <span class="eye-icon" onclick="togglePasswordVisibility('new_password')">
                                    <i class="fas fa-eye" id="eye_new_password"></i>
                                </span>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Confirm New Password *</label>
                            <div class="password-wrapper">
                                <input type="password" name="confirm_password" id="confirm_password" required minlength="6">
                                <span class="eye-icon" onclick="togglePasswordVisibility('confirm_password')">
                                    <i class="fas fa-eye" id="eye_confirm_password"></i>
                                </span>
                            </div>
                        </div>
                        
                        <button type="submit" name="change_password" class="btn btn-primary">Change Password</button>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>System Information</h2>
                </div>
                <div class="card-body">
                    <div class="info-grid">
                        <div class="info-item">
                            <label>System Version</label>
                            <p>Multi-Website Manager v1.0</p>
                        </div>
                        <div class="info-item">
                            <label>PHP Version</label>
                            <p><?php echo phpversion(); ?></p>
                        </div>
                        <div class="info-item">
                            <label>Database</label>
                            <p>MySQL (multi_website_manager)</p>
                        </div>
                        <div class="info-item">
                            <label>Server Time</label>
                            <p><?php echo date('Y-m-d H:i:s'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <style>
        .card { background: var(--dark-surface); border: 1px solid var(--dark-border); border-radius: var(--radius-lg); margin-bottom: var(--spacing-lg); }
        .card-header { padding: var(--spacing-md); border-bottom: 1px solid var(--dark-border); }
        .card-body { padding: var(--spacing-md); }
        .info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; }
        .info-item label { display: block; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem; font-size: 0.875rem; }
        .info-item p { color: var(--text-primary); font-size: 1rem; }
        .form-group { margin-bottom: var(--spacing-md); }
        .form-group label { display: block; margin-bottom: var(--spacing-xs); color: var(--text-primary); font-weight: 500; }
        .form-group input { width: 100%; max-width: 400px; padding: 0.75rem; border: 1px solid var(--dark-border); border-radius: var(--radius-md); background: var(--dark-bg); color: var(--text-primary); }
        
        /* Toggle Switch */
        .switch { position: relative; display: inline-block; width: 50px; height: 26px; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .4s; border-radius: 34px; }
        .slider:before { position: absolute; content: ""; height: 18px; width: 18px; left: 4px; bottom: 4px; background-color: white; transition: .4s; border-radius: 50%; }
        input:checked + .slider { background-color: #2E7D32; }
        input:focus + .slider { box-shadow: 0 0 1px #2E7D32; }
        input:checked + .slider:before { transform: translateX(24px); }

        /* Password Wrapper for Eye Icon */
        .password-wrapper { position: relative; max-width: 400px; }
        .password-wrapper input { padding-right: 40px; }
        .eye-icon {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--text-muted);
            z-index: 10;
        }
        .eye-icon:hover { color: var(--primary); }
    </style>

    <script>
        function togglePasswordVisibility(fieldId) {
            const input = document.getElementById(fieldId);
            const icon = document.getElementById('eye_' + fieldId);
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
        function updateStatusValue() {
            const toggle = document.getElementById('status_toggle');
            const hiddenInput = document.getElementById('status');
            const label = document.getElementById('status_label');
            
            if (toggle.checked) {
                hiddenInput.value = 'enabled';
                label.textContent = 'Enabled';
                label.style.color = '#2E7D32';
            } else {
                hiddenInput.value = 'disabled';
                label.textContent = 'Disabled';
                label.style.color = '#d32f2f';
            }
        }
    </script>

</body>
</html>
