<!DOCTYPE html>
<html lang="en">
<?php $page_title = 'Orders'; include __DIR__ . '/partials/head.php'; ?>
<body class="admin-panel">
    <?php include __DIR__ . '/partials/header.php'; ?>
    
    <div class="admin-container">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
        
        <main class="admin-content">
            <div class="page-header">
                <h1>🛒 Orders</h1>
                <p>View and manage customer orders</p>
            </div>

            <div class="card" style="margin-bottom: 2rem; border: none; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
                <div class="card-body" style="padding: 1.5rem;">
                    <div style="display: flex; gap: 1rem; align-items: flex-end; flex-wrap: wrap;">
                        <div style="flex: 1; min-width: 200px;">
                            <label style="font-weight: 500; margin-bottom: 0.5rem; display: block;">Website</label>
                            <select id="filterWebsite" onchange="filterOrdersTable()" class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 6px;">
                                <option value="">All Websites</option>
                                <?php foreach ($websites as $w): ?>
                                    <option value="<?php echo htmlspecialchars($w['website_name']); ?>">
                                        <?php echo htmlspecialchars($w['website_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div style="flex: 1; min-width: 200px;">
                            <label style="font-weight: 500; margin-bottom: 0.5rem; display: block;">Category</label>
                            <select id="filterCategory" onchange="filterOrdersTable()" class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 6px;">
                                <option value="">All Categories</option>
                                <?php foreach ($categories as $c): ?>
                                    <option value="<?php echo htmlspecialchars($c['category_name']); ?>">
                                        <?php echo htmlspecialchars($c['category_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div style="flex: 1; min-width: 200px;">
                            <label style="font-weight: 500; margin-bottom: 0.5rem; display: block;">Search</label>
                            <input type="text" id="filterSearch" onkeyup="filterOrdersTable()" placeholder="Search product, customer..." class="form-control" style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 6px;">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>All Orders</h2>
                </div>
                <div class="card-body">
                    <?php if (empty($orders)): ?>
                        <div class="empty-state" style="text-align: center; padding: 40px;">
                            <i class="fas fa-shopping-cart" style="font-size: 48px; color: var(--text-muted); margin-bottom: 20px;"></i>
                            <h3>No Orders Yet</h3>
                            <p style="color: var(--text-secondary);">Orders appearing from your websites will show up here.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="data-table" id="ordersTable">
                                <thead>
                                    <tr>
                                        <th>Order Ref</th>
                                        <th>Customer</th>
                                        <th>Website</th>
                                        <th>Category</th>
                                        <th>Product</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td style="font-family: monospace; font-weight: 500; color: var(--text-primary);"><?php echo $order['order_uid'] ?? '#' . $order['id']; ?></td>
                                            <td>
                                                <div style="font-weight: 500;"><?php echo htmlspecialchars($order['customer_name'] ?? 'Guest'); ?></div>
                                                <small style="color: var(--text-muted);"><?php echo htmlspecialchars($order['customer_phone'] ?? ''); ?></small>
                                            </td>
                                            <td>
                                                <div class="website-info">
                                                    <?php echo htmlspecialchars($order['website_name']); ?>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="category-info">
                                                    <?php echo htmlspecialchars($order['category_name'] ?? '-'); ?>
                                                </div>
                                            </td>
                                            <td>
                                                <?php echo (!empty($order['items_summary'])) ? $order['items_summary'] : htmlspecialchars($order['fallback_product_name'] ?? 'Multiple Items'); ?>
                                            </td>
                                            <td style="font-weight: bold; color: var(--primary-color);">₹<?php echo number_format($order['total_amount'] ?? 0, 2); ?></td>
                                            <td>
                                                <select class="status-select" data-id="<?php echo $order['id']; ?>" style="padding: 6px 10px; border-radius: 20px; border: 1px solid var(--border-color); font-size: 0.85rem; cursor: pointer; background: <?php echo $order['order_status'] == 'completed' ? 'var(--bg-accent)' : '#fff'; ?>; color: <?php echo $order['order_status'] == 'completed' ? 'var(--success-color)' : 'var(--text-primary)'; ?>; font-weight: 500;">
                                                    <option value="pending" <?php echo $order['order_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                    <option value="completed" <?php echo $order['order_status'] == 'completed' ? 'selected' : ''; ?>>Paid</option>
                                                    <option value="cancelled" <?php echo $order['order_status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                </select>
                                            </td>
                                            <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                            <td>
                                                <div class="action-buttons" style="display: flex; gap: 8px;">
                                                    <button type="button" class="btn-icon btn-view" 
                                                            data-order='<?php echo htmlspecialchars(json_encode($order), ENT_QUOTES, 'UTF-8'); ?>' 
                                                            title="View Invoice">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <button type="button" class="btn-icon btn-delete" onclick="deleteItem(<?php echo $order['id']; ?>, 'orders')" title="Delete">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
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

    <!-- Print Styles -->
    <style>
        @media print {
            #invoiceDelivery { display: none !important; }
            #invoiceDeliveryText { display: inline !important; }
            #invoiceGST { display: none !important; }
            #invoiceGSTText { display: inline !important; }
            .no-print { display: none !important; }
            .screen-only { display: block; }
        }
        @media screen {
            #invoiceDeliveryText { display: none; }
            #invoiceGSTText { display: none; }
        }
    </style>

    <!-- Invoice Modal -->
    <div id="invoiceModal" class="modal" style="display: none; position: fixed; z-index: 10000; left: 0; top: 0; width: 100%; height: 100%; overflow-y: auto; background-color: rgba(0,0,0,0.5); backdrop-filter: blur(2px);">
        <div class="modal-content" style="background-color: #fff; margin: 2rem auto; padding: 0; border: none; width: 90%; max-width: 800px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); animation: slideIn 0.3s ease;">
            <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); color: white; padding: 20px 30px; border-radius: 12px 12px 0 0; display: flex; justify-content: space-between; align-items: center;">
                <h2 style="margin: 0; font-size: 1.5rem; font-family: 'Poppins', sans-serif; color: white;"><i class="fas fa-file-invoice"></i> Invoice Details</h2>
                <span class="close-modal" style="color: rgba(255,255,255,0.8); font-size: 28px; line-height: 1; font-weight: bold; cursor: pointer; transition: 0.2s;">&times;</span>
            </div>
            <div class="modal-body" id="invoiceContent" style="padding: 40px; background: #fff;">
                <!-- Content populated by JS -->
            </div>
            <div class="modal-footer" style="padding: 20px 30px; background: #f8f9fa; border-top: 1px solid #eee; text-align: right; border-radius: 0 0 12px 12px;">
                <button class="btn" style="background: var(--text-secondary); color: white; padding: 8px 20px; border-radius: 6px; border: none; cursor: pointer; font-size: 0.9rem;" onclick="document.getElementById('invoiceModal').style.display='none'">Close</button>
                <button class="btn" style="background: var(--primary-color); color: white; padding: 8px 20px; border-radius: 6px; border: none; cursor: pointer; font-size: 0.9rem; margin-left: 10px;" onclick="printInvoice()"><i class="fas fa-print"></i> Print Invoice</button>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Status Change Handler via AJAX
        const statusSelects = document.querySelectorAll('.status-select');
        statusSelects.forEach(select => {
            select.addEventListener('change', function() {
                const id = this.getAttribute('data-id');
                const status = this.value;
                
                // Visual feedback
                this.disabled = true;
                this.style.opacity = '0.7';

                const formData = new FormData();
                formData.append('action', 'update_status');
                formData.append('id', id);
                formData.append('table', 'orders');
                formData.append('status', status);

                fetch(window.location.href, {
                    method: 'POST',
                    body: formData,
                    headers: {'X-Requested-With': 'XMLHttpRequest'}
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast('Order status updated successfully');
                        // Update styles
                        if (status === 'completed') {
                            this.style.background = 'var(--bg-accent)';
                            this.style.color = 'var(--success-color)';
                        } else if (status === 'cancelled') {
                             this.style.background = '#ffebee';
                             this.style.color = 'var(--danger-color)';
                        } else {
                            this.style.background = '#fff';
                            this.style.color = 'var(--text-primary)';
                        }
                    } else {
                        showToast(data.message || 'Error updating status', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Network error occurred', 'error');
                })
                .finally(() => {
                    this.disabled = false;
                    this.style.opacity = '1';
                });
            });
        });

        // Invoice Modal Handler
        const modal = document.getElementById('invoiceModal');
        const closeBtn = document.querySelector('.close-modal');
        const viewBtns = document.querySelectorAll('.btn-view');
        const invoiceContent = document.getElementById('invoiceContent');

        viewBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const order = JSON.parse(this.getAttribute('data-order'));
                
                // Construct Invoice HTML
                const html = `
                    <div class="invoice-container" style="font-family: 'Inter', sans-serif; color: #333;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 40px; border-bottom: 2px solid #f0f0f0; padding-bottom: 20px;">
                            <div class="company-info">
                                 <h2 style="margin: 0; font-size: 1.5rem; font-family: 'Poppins', sans-serif; color: var(--primary-color);"><i class="fas fa-file-invoice"></i> Invoice Details</h2>
                             </div>
                             <div class="invoice-meta" style="text-align: right;">
                                <h3 style="margin: 0 0 5px 0; font-size: 1.2rem;">${order.website_name || 'Multi-Website Manager'}</h3>
                                <p style="margin: 0; color: #666; font-size: 0.9rem;">${order.website_address || ''}</p>
                                <p style="margin: 0; color: #666; font-size: 0.9rem;">
                                     <input type="text" id="invoiceGST" value="${order.gst_number || ''}" placeholder="GST Number" style="border: none; border-bottom: 1px dashed #ccc; background: transparent; font-family: inherit; font-size: inherit; color: inherit; outline: none; width: 180px;">
                                     <span id="invoiceGSTText">${order.gst_number || ''}</span>
                                 </p>
                                <p style="margin: 0; color: #666;">Date: ${new Date(order.created_at).toLocaleDateString(undefined, {weekday: 'long', year: 'numeric', month: 'long', day: 'numeric'})}</p>
                            </div>
                        </div>

                        <div style="display: flex; justify-content: space-between; margin-bottom: 40px; gap: 40px;">
                            <div style="flex: 1;">
                                <h4 style="color: #888; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; margin-bottom: 10px;">Billed To</h4>
                                 <div style="font-size: 1.1rem; font-weight: 600; margin-bottom: 5px;">${order.customer_name || 'Guest Customer'}</div>
                                 ${order.customer_email ? `<div style="color: #555;">${order.customer_email}</div>` : ''}
                                 <div style="color: #555;">${order.customer_phone || 'No phone provided'}</div>
                                 <div style="color: #555; margin-top: 5px; font-style: italic;">${order.shipping_address || 'No address provided'}</div>
                             </div>
                            <div style="flex: 1; text-align: right;">
                                <h4 style="color: #888; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; margin-bottom: 10px;">Status</h4>
                                <div style="display: inline-block; padding: 6px 15px; border-radius: 50px; font-weight: 600; font-size: 0.9rem; background: ${order.order_status === 'completed' ? '#e8f5e9' : (order.order_status === 'cancelled' ? '#ffebee' : '#fff3cd')}; color: ${order.order_status === 'completed' ? '#2e7d32' : (order.order_status === 'cancelled' ? '#c62828' : '#f57f17')};">
                                    ${order.order_status.toUpperCase()}
                                </div>
                            </div>
                        </div>

                        <table style="width: 100%; border-collapse: collapse; margin-bottom: 30px;">
                            <thead style="background: #f8f9fa;">
                                <tr>
                                    <th style="padding: 15px; text-align: left; border-radius: 8px 0 0 8px; color: #555; font-weight: 600;">Item Description</th>
                                    <th style="padding: 15px; text-align: center; color: #555; font-weight: 600;">Qty</th>
                                    <th style="padding: 15px; text-align: right; color: #555; font-weight: 600;">Price</th>
                                    <th style="padding: 15px; text-align: right; border-radius: 0 8px 8px 0; color: #555; font-weight: 600;">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr style="border-bottom: 1px solid #f0f0f0;">
                                    <td style="padding: 20px 15px;">
                                        <div style="font-weight: 600; color: #333; font-size: 1.05rem;">${order.product_name || 'Product Item'}</div>
                                        <div style="color: #888; font-size: 0.9rem; margin-top: 5px;">Category: ${order.category_name || 'General'}</div>
                                    </td>
                                    <td style="padding: 20px 15px; text-align: center;">1</td>
                                    <td style="padding: 20px 15px; text-align: right;">₹${parseFloat(order.total_amount || 0).toFixed(2)}</td>
                                    <td style="padding: 20px 15px; text-align: right; font-weight: 600;">₹${parseFloat(order.total_amount || 0).toFixed(2)}</td>
                                </tr>
                            </tbody>
                        </table>

                        <div style="display: flex; justify-content: flex-end;">
                            <div style="width: 250px;">
                                <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f0f0f0; color: #666;">
                                    <span>Subtotal</span>
                                    <span>₹<span id="invoiceSubtotal">${parseFloat(order.total_amount || 0).toFixed(2)}</span></span>
                                </div>
                                <div id="deliveryRow" style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #f0f0f0; color: #666; align-items: center;">
                                    <span>Delivery Charge</span>
                                    <div style="display: flex; align-items: center;">
                                        <span style="margin-right: 5px;">₹</span>
                                        <input type="number" id="invoiceDelivery" value="0" min="0" step="0.01" style="width: 80px; padding: 5px 0; border: none; border-bottom: 1px dashed #ccc; background: transparent; text-align: right; font-family: inherit; font-size: inherit; color: inherit; outline: none;" oninput="updateInvoiceTotal()">
                                        <span id="invoiceDeliveryText">0.00</span>
                                    </div>
                                </div>
                                <div style="display: flex; justify-content: space-between; padding: 15px 0; font-weight: 700; font-size: 1.2rem; color: var(--primary-color);">
                                    <span>Total</span>
                                    <span>₹<span id="invoiceTotal">${parseFloat(order.total_amount || 0).toFixed(2)}</span></span>
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 60px; text-align: center; color: #999; font-size: 0.9rem; border-top: 1px solid #f0f0f0; padding-top: 30px;">
                            <p>Thank you for shopping with us!</p>
                            <p style="font-size: 0.8rem;">If you have any questions about this invoice, please contact support.</p>
                        </div>
                    </div>
                `;
                
                invoiceContent.innerHTML = html;
                modal.style.display = "block";
            });
        });

        // Add global function for calculation
        window.updateInvoiceTotal = function() {
            const subtotal = parseFloat(document.getElementById('invoiceSubtotal').innerText);
            const deliveryInput = document.getElementById('invoiceDelivery');
            const delivery = parseFloat(deliveryInput.value) || 0;
            const total = subtotal + delivery;
            
            document.getElementById('invoiceTotal').innerText = total.toFixed(2);
            document.getElementById('invoiceDeliveryText').innerText = delivery.toFixed(2);
        };

        closeBtn.addEventListener('click', () => modal.style.display = "none");
        window.addEventListener('click', (e) => {
            if (e.target == modal) modal.style.display = "none";
        });

        // Ensure text is updated before print
        window.addEventListener('beforeprint', function() {
            updateInvoiceTotal();
            // Sync GST number
            const gstInput = document.getElementById('invoiceGST');
            const gstText = document.getElementById('invoiceGSTText');
            if (gstInput && gstText) {
                gstText.innerText = gstInput.value;
            }
        });
    });

    function printInvoice() {
        const printContent = document.getElementById('invoiceContent').innerHTML;
        const win = window.open('', '', 'height=800,width=1000');
        win.document.write('<html><head><title>Invoice Print</title>');
        win.document.write('<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">');
        win.document.write('<style>body { font-family: "Inter", sans-serif; padding: 40px; background: white; } table { width: 100%; border-collapse: collapse; } th, td { padding: 8px; }</style>'); 
        win.document.write('</head><body>');
        win.document.write(printContent);
        win.document.write('</body></html>');
        win.document.close();
        
        setTimeout(() => {
            win.print();
        }, 500);
    }
    
    // Add deleteItem function if not exists widely
    if (typeof deleteItem === 'undefined') {
        window.deleteItem = function(id, table) {
            if(!confirm('Are you sure you want to delete this order?')) return;
            
            const formData = new FormData();
            formData.append('action', 'bulk_delete'); // Re-using bulk logic or specific? Check controller.
            // Controller supports bulk_delete with ids[]
            formData.append('table', table);
            formData.append('ids[]', id);
            
            fetch(window.location.href, {
                method: 'POST',
                body: formData,
                headers: {'X-Requested-With': 'XMLHttpRequest'}
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    showToast('Order deleted successfully');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast(data.message || 'Error', 'error');
                }
            })
            .catch(e => console.error(e));
        };
    }
    // Filter Function
    function filterOrdersTable() {
        const websiteFilter = document.getElementById('filterWebsite').value.toLowerCase();
        const categoryFilter = document.getElementById('filterCategory').value.toLowerCase();
        const searchText = document.getElementById('filterSearch').value.toLowerCase();
        
        const table = document.getElementById('ordersTable');
        const rows = table.getElementsByTagName('tr');
        
        // Start from 1 to skip header
        for (let i = 1; i < rows.length; i++) {
            const row = rows[i];
            const cells = row.getElementsByTagName('td');
            if (cells.length < 5) continue; // Skip if not data row
            
            // Indices based on table: 
            // 0: Order Ref, 1: Customer, 2: Website, 3: Category, 4: Product
            const orderRef = cells[0].textContent.toLowerCase();
            const customer = cells[1].textContent.toLowerCase();
            const website = cells[2].textContent.toLowerCase();
            const category = cells[3].textContent.toLowerCase();
            const product = cells[4].textContent.toLowerCase();
            
            const matchesWebsite = websiteFilter === '' || website.includes(websiteFilter);
            const matchesCategory = categoryFilter === '' || category.includes(categoryFilter);
            
            // Search in OrderRef, Customer, Product
            const matchesSearch = searchText === '' || 
                                orderRef.includes(searchText) || 
                                customer.includes(searchText) || 
                                product.includes(searchText);
            
            if (matchesWebsite && matchesCategory && matchesSearch) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        }
    }
    </script>
</body>
</html>
