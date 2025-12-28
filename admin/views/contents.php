<!DOCTYPE html>
<html lang="en">
<?php $page_title = 'Section Builder'; include __DIR__ . '/partials/head.php'; ?>
<body class="admin-panel">
    <?php include __DIR__ . '/partials/header.php'; ?>
    
    <style>
        .section-tabs { display: flex; gap: 1rem; border-bottom: 2px solid #eee; margin-bottom: 2rem; padding-bottom: 1px; }
        .tab-btn { background: none; border: none; padding: 0.8rem 1.5rem; cursor: pointer; font-weight: 600; color: #6c757d; border-bottom: 2px solid transparent; transition: all 0.3s; }
        .tab-btn.active { color: #4f46e5; border-bottom-color: #4f46e5; }
        .tab-btn:hover { background: #f8f9fa; }
        
        .content-card { background: #fff; padding: 1.5rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); margin-bottom: 1rem; display: flex; align-items: start; gap: 1.5rem; border: 1px solid #eee; }
        .content-img { width: 80px; height: 80px; object-fit: cover; border-radius: 6px; background: #f1f1f1; }
        .content-actions { margin-left: auto; display: flex; gap: 0.5rem; }
        
        /* Modal */
        .modal { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; opacity: 0; visibility: hidden; transition: all 0.3s; z-index: 1000; }
        .modal.active { opacity: 1; visibility: visible; }
        .modal-box { background: #fff; width: 90%; max-width: 500px; border-radius: 12px; overflow: hidden; transform: translateY(20px); transition: transform 0.3s; }
        .modal.active .modal-box { transform: translateY(0); }
        .modal-header { padding: 1.5rem; border-bottom: 1px solid #eee; display: flex; justify-content: space-between; align-items: center; background: #f8f9fa; }
        .modal-body { padding: 1.5rem; }
        
        .loader { border: 3px solid #f3f3f3; border-top: 3px solid #4f46e5; border-radius: 50%; width: 24px; height: 24px; animation: spin 1s linear infinite; display: none; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>

    <div class="admin-container">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
        
        <main class="admin-content">
            <div class="page-header">
                <div>
                    <h1>🏗️ Section Builder</h1>
                    <p>Manage content sections for your websites (Text Only or HTML)</p>
                </div>
                
                <form method="GET" style="display: flex; gap: 10px; align-items: center;">
                    <select name="website_id" id="websiteSelector" class="form-control" onchange="this.form.submit()">
                        <?php foreach ($websites as $ws): ?>
                            <option value="<?php echo $ws['id']; ?>" <?php echo $ws['id'] == $selected_website_id ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($ws['website_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>

            <!-- Tabs -->
            <div class="section-tabs">
                <button class="tab-btn active" onclick="switchTab('home')">🏠 Home Page</button>
                <button class="tab-btn" onclick="switchTab('about')">ℹ️ About Page</button>
                <button class="tab-btn" onclick="switchTab('shop')">🛍️ Shop Page</button>
                <button class="tab-btn" onclick="switchTab('contact')">📞 Contact Page</button>
                <button class="tab-btn" onclick="switchTab('footer')">🦶 Footer</button>
            </div>

            <div style="text-align: right; margin-bottom: 1rem;">
                <button class="btn btn-secondary" onclick="openGuideModal()" style="margin-right: 10px; background-color: #3b82f6; color: white;">
                    <i class="fas fa-map"></i> Template Guide
                </button>
                <button class="btn btn-primary" onclick="openModal()">
                    <i class="fas fa-plus"></i> Add New Section
                </button>
            </div>

            <!-- Content Area -->
            <div id="contentList">
                <!-- Loaded via JS -->
                <div style="text-align: center; padding: 2rem; color: #999;">Loading sections...</div>
            </div>

        </main>
    </div>

    <!-- Modal -->
    <div id="sectionModal" class="modal">
        <div class="modal-box">
            <div class="modal-header">
                <h3 id="modalTitle">Add Section</h3>
                <span onclick="closeModal()" style="cursor: pointer; font-size: 1.5rem;">&times;</span>
            </div>
            <form id="sectionForm" onsubmit="saveSection(event)">
                <div class="modal-body">
                    <input type="hidden" name="form_action" value="save_content">
                    <input type="hidden" name="website_id" value="<?php echo $selected_website_id; ?>">
                    <input type="hidden" name="id" id="content_id">
                    <div class="form-group">
                        <label>Placement / Page</label>
                        <select name="section_name" id="section_placement" class="form-control">
                            <option value="home">Home Page</option>
                            <option value="about">About Page</option>
                            <option value="shop">Shop Page</option>
                            <option value="contact">Contact Page</option>
                            <option value="footer">Footer</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Section Heading</label>
                        <input type="text" name="title" id="title" class="form-control" required placeholder="e.g. Welcome Message">
                    </div>
                    
                    <div class="form-group">
                        <label>Content (Text or HTML)</label>
                        <textarea name="content" id="content" rows="6" class="form-control" 
                            required placeholder="Type your text here. The system will automatically style it.&#10;Or paste raw HTML code if you need custom layout."></textarea>
                    </div>
                    
                    <div class="form-group" style="display: flex; gap: 1rem;">
                        <div style="flex: 1;">
                            <label>Display Order</label>
                            <input type="number" name="display_order" id="display_order" class="form-control" value="0">
                        </div>
                        <div style="flex: 2;">
                            <label>Image (Optional)</label>
                            <input type="file" name="image" class="form-control">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <span id="btnText">Save Section</span>
                        <div class="loader" id="loader"></div>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Guide Modal -->
    <div id="guideModal" class="modal">
        <div class="modal-box" style="max-width: 800px;">
            <div class="modal-header">
                <h3>🗺️ Template Content Analysis</h3>
                <span onclick="closeGuideModal()" style="cursor: pointer; font-size: 1.5rem;">&times;</span>
            </div>
            <div class="modal-body" style="background: #f8fafc; overflow-y: auto; max-height: 80vh;">
                <div style="display: grid; gap: 20px;">
                    
                    <div style="border: 2px dashed #cbd5e1; padding: 15px; background: #fff; border-radius: 8px;">
                        <h4 style="color: #64748b; margin-top:0;">1. Header (Top Bar)</h4>
                        <p style="font-size: 0.9rem;">The topmost bar above the logo. Useful for announcements or social links.</p>
                        <span class="badge" style="background: #e2e8f0; color: #475569;">Tab: Home (Implicit)</span>
                    </div>

                    <div style="border: 2px solid #3b82f6; padding: 20px; background: #eff6ff; border-radius: 8px; text-align: center;">
                        <h4 style="color: #1d4ed8; margin-top:0;">2. Home Page Sections</h4>
                        <p>These appear vertically on the landing page.</p>
                        <div style="margin-top: 10px; display: flex; flex-direction: column; gap: 10px;">
                            <div style="background: #fff; padding: 10px; border: 1px solid #bfdbfe; border-radius: 4px;">Welcome Message</div>
                            <div style="background: #fff; padding: 10px; border: 1px solid #bfdbfe; border-radius: 4px;">Promotional Banner 1</div>
                            <div style="background: #fff; padding: 10px; border: 1px solid #bfdbfe; border-radius: 4px;">Why Choose Us?</div>
                        </div>
                    </div>

                    <div style="border: 2px dashed #cbd5e1; padding: 15px; background: #fff; border-radius: 8px;">
                        <h4 style="color: #64748b; margin-top:0;">3. About Page</h4>
                        <p style="font-size: 0.9rem;">Content appears purely on the <code>/about</code> page.</p>
                        <span class="badge" style="background: #e2e8f0; color: #475569;">Tab: About</span>
                    </div>

                    <div style="border: 2px dashed #cbd5e1; padding: 15px; background: #fff; border-radius: 8px;">
                        <h4 style="color: #64748b; margin-top:0;">4. Contact Page</h4>
                        <p style="font-size: 0.9rem;">Additional info below the address/map on <code>/contact</code>.</p>
                        <span class="badge" style="background: #e2e8f0; color: #475569;">Tab: Contact</span>
                    </div>

                    <div style="background: #1e293b; color: #fff; padding: 15px; border-radius: 8px; margin-top: 10px;">
                        <h4 style="color: #fff; margin-top:0;">5. Footer</h4>
                        <p style="font-size: 0.9rem; opacity: 0.8;">Columns at the very bottom of every page.</p>
                        <div style="display: flex; gap: 10px; margin-top: 10px;">
                            <div style="flex:1; background: rgba(255,255,255,0.1); padding: 8px; font-size: 0.8rem;">Col 1: Links</div>
                            <div style="flex:1; background: rgba(255,255,255,0.1); padding: 8px; font-size: 0.8rem;">Col 2: Text</div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="modal-footer" style="padding: 1.5rem; text-align: right; border-top: 1px solid #eee;">
                <button class="btn btn-primary" onclick="closeGuideModal()">Got it</button>
            </div>
        </div>
    </div>

    <script>
        const websiteId = <?php echo $selected_website_id; ?>;
        let currentTab = 'home';
        let allSections = [];

        // Load Data
        fetchData();

        async function fetchData() {
            const res = await fetch(`contents.php?fetch_data=1&website_id=${websiteId}&t=${Date.now()}`);
            const json = await res.json();
            allSections = json.data;
            renderList();
        }

        function switchTab(tab) {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelector(`button[onclick="switchTab('${tab}')"]`).classList.add('active');
            currentTab = tab;
            renderList();
        }

        function renderList() {
            const list = document.getElementById('contentList');
            const filtered = allSections.filter(s => s.section_name === currentTab);
            
            if (filtered.length === 0) {
                list.innerHTML = `<div style="text-align: center; padding: 4rem; background: #fff; border-radius: 8px; border: 1px dashed #ddd;">
                    <i class="fas fa-layer-group" style="font-size: 2rem; color: #ddd; margin-bottom: 1rem;"></i>
                    <p style="color: #999;">No sections found for ${currentTab}. Add one!</p>
                </div>`;
                return;
            }

            const escapeHtml = (unsafe) => {
                return unsafe
                    .replace(/&/g, "&amp;")
                    .replace(/</g, "&lt;")
                    .replace(/>/g, "&gt;")
                    .replace(/"/g, "&quot;")
                    .replace(/'/g, "&#039;");
            }

            let html = `
            <div class="table-responsive" style="background: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); padding: 10px;">
                <table class="data-table" style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8f9fa; border-bottom: 2px solid #eee; text-align: left;">
                            <th style="padding: 12px; width: 60px;">Image</th>
                            <th style="padding: 12px;">Title</th>
                            <th style="padding: 12px;">Content Preview</th>
                            <th style="padding: 12px; width: 80px;">Order</th>
                            <th style="padding: 12px; width: 120px; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
            `;

            html += filtered.map(item => {
                // Escape for preview
                const preview = escapeHtml(item.content.substring(0, 50)) + (item.content.length > 50 ? '...' : '');
                // Escape for attribute - Escape single and double quotes
                const itemJson = JSON.stringify(item).replace(/'/g, "&#39;").replace(/"/g, "&quot;");
                const imageUrl = item.image_url ? '../assets/uploads/content/'+item.image_url : 'https://via.placeholder.com/40';

                return `
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 10px;">
                        <img src="${imageUrl}" style="width: 40px; height: 40px; object-fit: cover; border-radius: 4px; background: #f1f1f1;">
                    </td>
                    <td style="padding: 10px; font-weight: 500;">${escapeHtml(item.title)}</td>
                    <td style="padding: 10px; color: #666; font-size: 0.9rem;">${preview}</td>
                    <td style="padding: 10px;">
                        <span class="badge" style="background: #eef2ff; color: #4f46e5;">${item.display_order}</span>
                    </td>
                    <td style="padding: 10px; text-align: right;">
                        <button class="btn-icon" onclick='editItem(${itemJson})' title="Edit" style="color: #3b82f6;"><i class="fas fa-pencil-alt"></i></button>
                        <button class="btn-icon delete" onclick="deleteItem(${item.id})" title="Delete" style="color: #ef4444; margin-left: 5px;"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>
                `;
            }).join('');

            html += `
                    </tbody>
                </table>
            </div>
            `;
            
            list.innerHTML = html;
        }

        function openModal() {
            document.getElementById('sectionForm').reset();
            document.getElementById('content_id').value = '';
            document.getElementById('section_placement').value = currentTab;
            document.getElementById('modalTitle').innerText = `Add Section to ${currentTab.charAt(0).toUpperCase() + currentTab.slice(1)}`;
            document.getElementById('sectionModal').classList.add('active');
        }

        function editItem(item) {
            openModal();
            document.getElementById('modalTitle').innerText = 'Edit Section';
            document.getElementById('content_id').value = item.id;
            document.getElementById('title').value = item.title;
            document.getElementById('content').value = item.content;
            document.getElementById('display_order').value = item.display_order;
            document.getElementById('section_placement').value = item.section_name;
        }
        
        // Modal functions for Guide
        function openGuideModal() {
            document.getElementById('guideModal').classList.add('active');
        }
        function closeGuideModal() {
            document.getElementById('guideModal').classList.remove('active');
        }

        function closeModal() {
            document.getElementById('sectionModal').classList.remove('active');
        }

        async function saveSection(e) {
            e.preventDefault();
            const btn = document.querySelector('#sectionForm button');
            const loader = document.getElementById('loader');
            const btnText = document.getElementById('btnText');
            
            btn.disabled = true;
            btnText.style.display = 'none';
            loader.style.display = 'inline-block';

            const formData = new FormData(e.target);
            
            try {
                const res = await fetch('contents.php', { method: 'POST', body: formData });
                const json = await res.json();
                
                if (json.status === 'success') {
                    closeModal();
                    fetchData(); // Reload list
                } else {
                    alert('Error: ' + json.message);
                }
            } catch (err) {
                alert('Request failed');
            }
            
            btn.disabled = false;
            btnText.style.display = 'inline';
            loader.style.display = 'none';
        }

        async function deleteItem(id) {
            if (!confirm('Are you sure you want to remove this section?')) return;
            
            const formData = new FormData();
            formData.append('form_action', 'delete_content');
            formData.append('id', id);
            
            await fetch('contents.php', { method: 'POST', body: formData });
            fetchData();
        }
    </script>
</body>
</html>
