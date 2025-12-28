<!DOCTYPE html>
<html lang="en">
<?php $page_title = 'WhatsApp Settings'; include __DIR__ . '/partials/head.php'; ?>
<body class="admin-panel">
    <?php include __DIR__ . '/partials/header.php'; ?>
    
    <div class="admin-container">
        <?php include __DIR__ . '/partials/sidebar.php'; ?>
        
        <main class="admin-content">
            <div class="page-header">
                <h1>💬 WhatsApp Settings</h1>
                <p>Configure WhatsApp order system for each website</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <?php foreach ($whatsapp_settings as $setting): ?>
                <div class="card">
                    <div class="card-header">
                        <h2><?php echo htmlspecialchars($setting['website_name']); ?></h2>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <input type="hidden" name="website_id" value="<?php echo $setting['id']; ?>">
                            
                            <div class="form-group">
                                <label>WhatsApp Number (without +)</label>
                                <input type="text" name="whatsapp_number" value="<?php echo htmlspecialchars($setting['whatsapp_number'] ?? ''); ?>" placeholder="1234567890" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Default Message Template</label>
                                <textarea name="default_message" rows="6" required><?php echo htmlspecialchars($setting['default_message'] ?? 'Hello Admin,\nI want to order:\nWebsite: {website}\nCategory: {category}\nProduct: {product}\nPrice: {price}'); ?></textarea>
                                <small style="color: var(--text-muted);">Use placeholders: {website}, {category}, {product}, {price}</small>
                            </div>
                            
                            <div class="form-group">
                                <label>
                                    <input type="checkbox" name="enable_whatsapp" value="1" <?php echo ($setting['enable_whatsapp'] ?? 1) ? 'checked' : ''; ?>>
                                    Enable WhatsApp for this website
                                </label>
                            </div>
                            
                            <button type="submit" name="update_whatsapp" class="btn btn-primary">Save Settings</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </main>
    </div>

    <style>
        .form-group { margin-bottom: var(--spacing-md); }
        .form-group label { display: block; margin-bottom: var(--spacing-xs); color: var(--text-primary); font-weight: 500; }
        .form-group input[type="text"], .form-group textarea { width: 100%; padding: 0.75rem; border: 1px solid var(--dark-border); border-radius: var(--radius-md); background: var(--dark-bg); color: var(--text-primary); }
        .card { background: var(--dark-surface); border: 1px solid var(--dark-border); border-radius: var(--radius-lg); margin-bottom: var(--spacing-lg); }
        .card-header { padding: var(--spacing-md); border-bottom: 1px solid var(--dark-border); }
        .card-body { padding: var(--spacing-md); }
    </style>

</body>
</html>
