<!DOCTYPE html>
<html lang="en">
<?php $page_title = 'Marketing'; include __DIR__ . '/partials/head.php'; ?>
<body class="admin-panel">
    <?php include __DIR__ . '/partials/header.php'; ?>
    
    <div class="admin-container">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
        
        <main class="admin-content">
            <div class="page-header">
                <h1>📢 Marketing</h1>
                <p>Send bulk offers to your customers via WhatsApp</p>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>Compose Message</h2>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="offer_message">Offer Message</label>
                        <textarea id="offer_message" class="form-control" rows="4" placeholder="Type your special offer here... e.g., 'Big Sale starts tomorrow! 50% OFF on all Sarees.'"></textarea>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                    <h2>Select Customers (<?php echo count($customers); ?>)</h2>
                    <div class="actions">
                        <label style="margin-right: 15px; cursor: pointer;">
                            <input type="checkbox" id="select_all" checked> Select All
                        </label>
                        <button onclick="shareList()" class="btn btn-outline" style="margin-right: 10px;">
                            <i class="fas fa-share-alt"></i> Share List
                        </button>
                        <button onclick="processQueue()" class="btn btn-primary">
                            <i class="fab fa-whatsapp"></i> Start Sending
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (empty($customers)): ?>
                        <p class="empty-state">No customers found in order history.</p>
                    <?php else: ?>
                        <div class="customer-list">
                            <?php foreach ($customers as $index => $cust): ?>
                                <div class="customer-item">
                                    <label class="customer-checkbox">
                                        <input type="checkbox" class="cust-check" value="<?php echo htmlspecialchars($cust['customer_phone']); ?>" data-name="<?php echo htmlspecialchars($cust['customer_name']); ?>" checked>
                                        <span class="checkmark"></span>
                                    </label>
                                    <div class="customer-info">
                                        <h4><?php echo htmlspecialchars($cust['customer_name']); ?></h4>
                                        <p><i class="fas fa-phone-alt"></i> <?php echo htmlspecialchars($cust['customer_phone']); ?></p>
                                    </div>
                                    <div class="customer-status" id="status_<?php echo $index; ?>">
                                        <span class="badge badge-pending">Waiting</span>
                                    </div>
                                    <div class="customer-action">
                                        <!-- Individual Send Button -->
                                        <button onclick="sendSingle(this, '<?php echo $cust['customer_phone']; ?>', <?php echo $index; ?>)" class="btn btn-sm btn-outline">Send Now</button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <style>
        .card { background: var(--dark-surface); border: 1px solid var(--dark-border); border-radius: var(--radius-lg); margin-bottom: var(--spacing-lg); }
        .card-header { padding: var(--spacing-md); border-bottom: 1px solid var(--dark-border); }
        .card-body { padding: var(--spacing-md); }
        
        .form-control {
            width: 100%; padding: 10px; background: var(--dark-bg); border: 1px solid var(--dark-border);
            color: var(--text-primary); border-radius: 4px; font-family: inherit;
        }
        .form-control:focus { outline: none; border-color: var(--primary-color); }
        
        .customer-list { display: flex; flex-direction: column; gap: 10px; max-height: 600px; overflow-y: auto; }
        .customer-item {
            display: flex; align-items: center; gap: 15px; padding: 12px;
            background: var(--dark-bg); border-radius: 6px; border: 1px solid var(--dark-border);
        }
        .customer-info { flex: 1; }
        .customer-info h4 { margin: 0 0 4px 0; color: var(--text-primary); font-size: 1rem; }
        .customer-info p { margin: 0; color: var(--text-secondary); font-size: 0.9rem; }
        
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: 600; }
        .badge-pending { background: var(--bg-level-1); color: var(--text-muted); }
        .badge-sent { background: #25D366; color: white; }
        
        .btn-outline { background: transparent; border: 1px solid var(--border-color); color: var(--text-primary); cursor: pointer; padding: 6px 12px; border-radius: 4px; }
        .btn-outline:hover { background: var(--border-color); }
        .btn-primary { background: var(--primary-color); border: none; color: white; cursor: pointer; padding: 8px 16px; border-radius: 4px; font-size: 0.9rem; }
        
        /* Custom Checkbox */
        .customer-checkbox input { display: none; }
        .customer-checkbox .checkmark {
            display: inline-block; width: 20px; height: 20px;
            background: var(--dark-surface); border: 2px solid var(--text-muted); border-radius: 4px;
            position: relative; cursor: pointer;
        }
        .customer-checkbox input:checked + .checkmark { background: var(--primary-color); border-color: var(--primary-color); }
        .customer-checkbox input:checked + .checkmark:after {
            content: ''; position: absolute; left: 6px; top: 2px; width: 5px; height: 10px;
            border: solid white; border-width: 0 2px 2px 0; transform: rotate(45deg);
        }
    </style>

    <script>
        // Select All Logic
        document.getElementById('select_all').addEventListener('change', function() {
            var checks = document.querySelectorAll('.cust-check');
            for(var i=0; i<checks.length; i++) {
                checks[i].checked = this.checked;
            }
        });

        function getMessage() {
            var msg = document.getElementById('offer_message').value.trim();
            if(!msg) {
                alert('Please enter an offer message first!');
                return null;
            }
            return encodeURIComponent(msg);
        }

        function shareList() {
            var checks = document.querySelectorAll('.cust-check:checked');
            if(checks.length === 0) {
                alert('Please select at least one customer.');
                return;
            }

            var destPhone = prompt("Enter the WhatsApp number to send this list to:");
            if(!destPhone) return;

            var cleanDestPhone = destPhone.replace(/[^0-9]/g, '');
            if(cleanDestPhone.length < 10) {
                alert('Please enter a valid phone number.');
                return;
            }

            var listText = "*Customer List (" + checks.length + ")*\n\n";
            checks.forEach(function(chk) {
                var phone = chk.value;
                var name = chk.dataset.name || "Customer";
                listText += "• " + name + ": " + phone + "\n";
            });

            var url = "https://wa.me/" + cleanDestPhone + "?text=" + encodeURIComponent(listText);
            window.open(url, '_blank');
        }

        function sendSingle(btn, phone, index) {
            var msg = getMessage();
            if(!msg) return;
            
            var cleanPhone = phone.replace(/[^0-9]/g, '');
            var url = "https://wa.me/" + cleanPhone + "?text=" + msg;
            
            // Mark as sent
            var statusDiv = document.getElementById('status_' + index);
            statusDiv.innerHTML = '<span class="badge badge-sent"><i class="fas fa-check"></i> Sent</span>';
            
            window.open(url, '_blank');
        }

        async function processQueue() {
            var msg = getMessage();
            if(!msg) return;

            var checks = document.querySelectorAll('.cust-check:checked');
            if(checks.length === 0) {
                alert('Please select at least one customer.');
                return;
            }

            if(!confirm('This will open ' + checks.length + ' WhatsApp windows/tabs sequentially. Are you sure?')) {
                return;
            }

            // Loop through checked items
            for(var i=0; i<checks.length; i++) {
                var phone = checks[i].value;
                // Find parent to get helper data if we used proper dataset, but here we traverse or just rely on IDs if we had them mapped better. 
                // Let's rely on finding the button within the same row to trigger it, essentially "clicking" the send button for them programmatically.
                
                var row = checks[i].closest('.customer-item');
                var btn = row.querySelector('.customer-action button');
                
                btn.click(); // Reuse logic

                // Wait a bit to prevent browser blocking or overwhelming
                await new Promise(r => setTimeout(r, 1000)); 
            }
        }
    </script>
</body>
</html>
