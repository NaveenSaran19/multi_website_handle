document.addEventListener('DOMContentLoaded', function () {
    // Sidebar Toggle
    const sidebar = document.getElementById('adminSidebar');
    const toggleBtn = document.getElementById('sidebarToggle');
    const content = document.querySelector('.admin-content');

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', function () {
            sidebar.classList.toggle('active');
            if (content) content.classList.toggle('expanded');
        });
    }

    // Active Link Highlighting
    const currentPath = window.location.pathname;
    const navLinks = document.querySelectorAll('.nav-link');

    navLinks.forEach(link => {
        link.classList.remove('active');
        // Highlight active link logic
        try {
            const linkUrl = new URL(link.href, window.location.origin);
            const linkPath = decodeURIComponent(linkUrl.pathname);
            const currentPathDecoded = decodeURIComponent(window.location.pathname);

            if (linkPath === currentPathDecoded ||
                (linkPath !== '/multiple web/admin/' && currentPathDecoded.startsWith(linkPath))) {
                link.classList.add('active');
            }
        } catch (e) {
            console.error('Active link error:', e);
        }

        // Force navigation on click to solve "stay on url" issue
        link.addEventListener('click', function (e) {
            // Only interfere if it's a valid link and not a toggle
            const href = this.getAttribute('href');
            if (href && href !== '#' && !href.startsWith('javascript')) {
                // Allow default to proceed, but if it fails, we have this backup?
                // Actually, if preventing default is the issue, we should NOT prevent default.
                // But if something ELSE is preventing default, we can force it?
                // Let's just log and ensure no preventDefault is here.
                console.log('Navigating to:', href);
            }
        });
    });

    // Alert Dismissal Animation
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // Table Row Hover Effect (JS enhanced)
    const tableRows = document.querySelectorAll('.data-table tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', () => {
            row.style.transform = 'scale(1.01)';
            row.style.transition = 'transform 0.2s ease';
        });
        row.addEventListener('mouseleave', () => {
            row.style.transform = 'scale(1)';
        });
    });

    // Initialize Data Tables
    initDataTable();

    // Initialize Bulk Actions
    initBulkActions();

    function initDataTable() {
        const tables = document.querySelectorAll('.data-table');

        tables.forEach(table => {
            // Find the wrapper (table-responsive)
            const wrapper = table.closest('.table-responsive');
            if (!wrapper) return;

            // 1. Create Search Box
            const controls = document.createElement('div');
            controls.className = 'datatable-controls';

            const searchWrapper = document.createElement('div');
            searchWrapper.className = 'search-wrapper';

            const searchIcon = document.createElement('i');
            searchIcon.className = 'fas fa-search search-icon';

            const searchInput = document.createElement('input');
            searchInput.type = 'text';
            searchInput.className = 'datatable-search';
            searchInput.placeholder = 'Search...';

            searchWrapper.appendChild(searchIcon);
            searchWrapper.appendChild(searchInput);
            controls.appendChild(searchWrapper);

            // Insert controls before the table wrapper
            wrapper.parentNode.insertBefore(controls, wrapper);

            // 2. Create Info Text
            const infoText = document.createElement('div');
            infoText.className = 'datatable-info';
            // Insert info text after the table wrapper
            wrapper.parentNode.insertBefore(infoText, wrapper.nextSibling);

            // 3. Search Logic
            const tbody = table.querySelector('tbody');
            if (!tbody) return;
            const rows = tbody.querySelectorAll('tr');

            function updateInfo(visibleCount) {
                infoText.textContent = `Showing ${visibleCount} entries`;
            }

            // Initial count
            updateInfo(rows.length);

            searchInput.addEventListener('input', function () {
                const term = this.value.toLowerCase().trim();
                let visibleCount = 0;

                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    if (text.includes(term)) {
                        row.style.display = '';
                        visibleCount++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                updateInfo(visibleCount);
            });
        });
    }
});

// Toast Notification
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `alert alert-${type}`;
    toast.style.position = 'fixed';
    toast.style.bottom = '20px';
    toast.style.right = '20px';
    toast.style.zIndex = '9999';
    toast.style.padding = '15px 25px';
    toast.style.boxShadow = '0 5px 15px rgba(0,0,0,0.2)';
    toast.style.animation = 'slideInRight 0.3s ease-out';

    toast.innerHTML = type === 'success' ? `<span>✓</span> ${message}` : `<span>⚠️</span> ${message}`;

    document.body.appendChild(toast);

    setTimeout(() => {
        toast.style.transition = 'opacity 0.5s ease';
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 500);
    }, 3000);
}

// Toggle Status via AJAX
function toggleStatus(id, table, checkbox) {
    const isChecked = checkbox.checked;

    // Different tables use different status values
    let newStatus;
    if (table === 'pages') {
        newStatus = isChecked ? 'published' : 'draft';
    } else if (table === 'websites') {
        newStatus = isChecked ? 'enabled' : 'disabled';
    } else {
        // categories, products, orders use active/inactive
        newStatus = isChecked ? 'active' : 'inactive';
    }

    const originalStatus = !isChecked; // To revert if fails
    const statusLabel = checkbox.closest('td').querySelector('.status-label');

    // Disable during request
    checkbox.disabled = true;
    if (statusLabel) statusLabel.style.opacity = '0.5';

    // Prepare data
    const formData = new FormData();
    formData.append('action', 'update_status');
    formData.append('id', id);
    formData.append('table', table);
    formData.append('status', newStatus);

    // Send request
    fetch(window.location.href, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Status updated successfully');
                if (statusLabel) {
                    statusLabel.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
                }
            } else {
                showToast(data.message || 'Error updating status', 'error');
                checkbox.checked = originalStatus; // Revert
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Network error occurred', 'error');
            checkbox.checked = originalStatus; // Revert
        })
        .finally(() => {
            checkbox.disabled = false;
            if (statusLabel) statusLabel.style.opacity = '1';
        });
}

// Bulk Actions Logic
function initBulkActions() {
    // We bind events to document to handle dynamic content (e.g. if table re-renders)

    // Create Float Button if not exists
    let floatBtn = document.querySelector('.bulk-delete-btn');
    if (!floatBtn) {
        floatBtn = document.createElement('button');
        floatBtn.className = 'bulk-delete-btn';
        floatBtn.innerHTML = `
            <i class="fas fa-trash"></i> 
            Delete Selected 
            <span class="bulk-delete-count">0</span>
        `;
        document.body.appendChild(floatBtn);
    }

    const countSpan = floatBtn.querySelector('.bulk-delete-count');

    function updateState() {
        const checked = document.querySelectorAll('.row-checkbox:checked');
        const count = checked.length;

        if (countSpan) countSpan.textContent = count;

        if (count > 0) {
            floatBtn.classList.add('visible');
        } else {
            floatBtn.classList.remove('visible');
        }

        // Update Select All state based on whether all visible checkboxes are checked
        const selectAll = document.getElementById('selectAll');
        const allCheckboxes = document.querySelectorAll('.row-checkbox');
        if (selectAll && allCheckboxes.length > 0) {
            selectAll.checked = checked.length > 0 && checked.length === allCheckboxes.length;
            // Also indeterminate state could be nice but let's stick to simple checked
        }
    }

    // Event Delegation for Checkboxes
    document.addEventListener('change', function (e) {
        // Handle "Select All"
        if (e.target && e.target.id === 'selectAll') {
            const isChecked = e.target.checked;
            const checkboxes = document.querySelectorAll('.row-checkbox');
            checkboxes.forEach(cb => cb.checked = isChecked);
            updateState();
        }

        // Handle Row Checkboxes
        if (e.target && e.target.classList.contains('row-checkbox')) {
            updateState();
        }
    });

    // Bulk Delete Action
    floatBtn.addEventListener('click', function () {
        const checked = document.querySelectorAll('.row-checkbox:checked');
        const ids = Array.from(checked).map(cb => cb.value);

        if (ids.length === 0) return;

        if (!confirm(`Are you sure you want to delete ${ids.length} selected items? This cannot be undone.`)) {
            return;
        }

        // Determine table based on URL
        let table = '';
        const currentUrl = window.location.href;

        if (currentUrl.includes('websites')) table = 'websites';
        else if (currentUrl.includes('categories')) table = 'categories';
        else if (currentUrl.includes('products')) table = 'products';
        else if (currentUrl.includes('pages')) table = 'pages';
        else if (currentUrl.includes('orders')) table = 'orders';

        // Fallback: Check page title or hidden input if needed
        if (!table) {
            // Try to guess from search param ?page=xxx if using query strings
            const urlParams = new URLSearchParams(window.location.search);
            const pageParam = urlParams.get('page');
            if (pageParam) table = pageParam;
        }

        if (!table) {
            showToast('Could not determine table context', 'error');
            console.error('Could not determine table from URL:', currentUrl);
            return;
        }

        const floatBtnOriginal = floatBtn.innerHTML;
        floatBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Deleting...';
        floatBtn.disabled = true;

        const formData = new FormData();
        formData.append('action', 'bulk_delete');
        formData.append('table', table);
        ids.forEach(id => formData.append('ids[]', id));

        fetch(window.location.href, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast(`Deleted ${data.count} items successfully`);
                    // Remove rows from DOM
                    checked.forEach(cb => {
                        const row = cb.closest('tr');
                        if (row) {
                            row.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                            row.style.opacity = '0';
                            row.style.transform = 'translateX(20px)';
                            setTimeout(() => row.remove(), 500);
                        }
                    });
                    floatBtn.classList.remove('visible');
                    // Uncheck select all
                    const selectAll = document.getElementById('selectAll');
                    if (selectAll) selectAll.checked = false;
                } else {
                    showToast(data.message || 'Error deleting items', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Network error occurred', 'error');
            })
            .finally(() => {
                floatBtn.innerHTML = floatBtnOriginal;
                floatBtn.disabled = false;
                updateState();
            });
    });
}
