<?php
$_pageTitle = 'Settings';
$_currentPage = 'settings';
$activeTab = $activeTab ?? 'businessInfo';
$tabMap = ['businessInfo', 'system', 'backup', 'activity'];

$_settings = $settings ?? [];
$_backups = $backups ?? [];
$_activities = $activities ?? [];

$_currency = $_settings['currency'] ?? 'UGX';
$_currencySymbol = $_settings['currency_symbol'] ?? 'UGX';
$_taxRate = (float)($_settings['tax_rate'] ?? 0);
$_subtotal = 15500;
$_taxAmount = $_subtotal * $_taxRate / 100;
$_total = $_subtotal + $_taxAmount;
?>

<div class="page-header">
    <div>
        <h1 class="page-title"><i class="fas fa-cog"></i> Settings</h1>
        <p class="page-subtitle">Configure your business information, system preferences, backups, and activity logs</p>
    </div>
</div>

<ul class="nav nav-pills mb-4" role="tablist">
    <li class="nav-item">
        <button class="nav-link<?= $activeTab === 'businessInfo' ? ' active' : '' ?>" data-tab="businessInfo" type="button">
            <i class="fas fa-building me-1"></i> Business Info
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link<?= $activeTab === 'system' ? ' active' : '' ?>" data-tab="system" type="button">
            <i class="fas fa-server me-1"></i> System
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link<?= $activeTab === 'backup' ? ' active' : '' ?>" data-tab="backup" type="button">
            <i class="fas fa-database me-1"></i> Backup & Restore
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link<?= $activeTab === 'activity' ? ' active' : '' ?>" data-tab="activity" type="button">
            <i class="fas fa-history me-1"></i> Activity Log
        </button>
    </li>
</ul>

<div class="tab-content">

    <!-- ==================== BUSINESS INFO TAB ==================== -->
    <div class="tab-pane<?= $activeTab === 'businessInfo' ? ' active' : '' ?>" id="businessInfo">
        <form method="POST" action="<?= url('/settings') ?>" enctype="multipart/form-data">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title"><i class="fas fa-building me-2"></i>Business Information</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Business Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="business_name" id="settingBusinessName" required
                                   value="<?= htmlspecialchars($_settings['business_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                   placeholder="Enter business name">
                            <small class="text-muted">This name appears on receipts and reports</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Business Logo</label>
                            <input type="file" class="form-control" name="logo" accept="image/jpeg,image/png,image/gif,image/webp" id="logoInput">
                            <?php if (!empty($_settings['business_logo'])): ?>
                                <div class="mt-2">
                                    <img src="<?= url(htmlspecialchars($_settings['business_logo'], ENT_QUOTES, 'UTF-8')) ?>" alt="Current Logo" style="max-height:40px;border-radius:var(--radius);">
                                    <small class="text-muted ms-2">Current logo</small>
                                </div>
                            <?php endif; ?>
                            <small class="text-muted">Max 5MB. Allowed: JPG, PNG, GIF, WEBP</small>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="business_address" id="settingAddress" rows="2"
                                      placeholder="Enter business address"><?= htmlspecialchars($_settings['business_address'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="tel" class="form-control" name="business_phone" id="settingPhone"
                                   value="<?= htmlspecialchars($_settings['business_phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                   placeholder="+256 700 000000">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="business_email" id="settingEmail"
                                   value="<?= htmlspecialchars($_settings['business_email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                   placeholder="business@example.com">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title"><i class="fas fa-sliders-h me-2"></i>Sales & Inventory Preferences</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Currency</label>
                            <select class="form-control" name="currency" id="settingCurrency">
                                <option value="UGX" <?= $_currency === 'UGX' ? 'selected' : '' ?>>UGX - Ugandan Shilling</option>
                                <option value="KES" <?= $_currency === 'KES' ? 'selected' : '' ?>>KES - Kenyan Shilling</option>
                                <option value="TZS" <?= $_currency === 'TZS' ? 'selected' : '' ?>>TZS - Tanzanian Shilling</option>
                                <option value="USD" <?= $_currency === 'USD' ? 'selected' : '' ?>>USD - US Dollar</option>
                                <option value="NGN" <?= $_currency === 'NGN' ? 'selected' : '' ?>>NGN - Nigerian Naira</option>
                                <option value="GHS" <?= $_currency === 'GHS' ? 'selected' : '' ?>>GHS - Ghanaian Cedi</option>
                                <option value="ZAR" <?= $_currency === 'ZAR' ? 'selected' : '' ?>>ZAR - South African Rand</option>
                                <option value="RWF" <?= $_currency === 'RWF' ? 'selected' : '' ?>>RWF - Rwandan Franc</option>
                                <option value="XAF" <?= $_currency === 'XAF' ? 'selected' : '' ?>>XAF - CFA Franc</option>
                                <option value="EUR" <?= $_currency === 'EUR' ? 'selected' : '' ?>>EUR - Euro</option>
                                <option value="GBP" <?= $_currency === 'GBP' ? 'selected' : '' ?>>GBP - British Pound</option>
                                <option value="CNY" <?= $_currency === 'CNY' ? 'selected' : '' ?>>CNY - Chinese Yuan</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Tax Rate (%)</label>
                            <input type="number" class="form-control" name="tax_rate" id="settingTaxRate"
                                   step="0.1" min="0" max="100"
                                   value="<?= htmlspecialchars((string)$_taxRate, ENT_QUOTES, 'UTF-8') ?>">
                            <small class="text-muted">Applied as a percentage on all sales</small>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Low Stock Threshold</label>
                            <input type="number" class="form-control" name="low_stock_threshold" id="settingLowStock"
                                   min="0" step="1"
                                   value="<?= htmlspecialchars($_settings['low_stock_threshold'] ?? '10', ENT_QUOTES, 'UTF-8') ?>">
                            <small class="text-muted">Alert when product stock falls below this number</small>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Currency Symbol</label>
                            <input type="text" class="form-control" name="currency_symbol" id="settingCurrencySymbol"
                                   value="<?= htmlspecialchars($_currencySymbol, ENT_QUOTES, 'UTF-8') ?>"
                                   placeholder="UGX" style="max-width:120px;">
                            <small class="text-muted">Symbol or code printed on receipts</small>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Receipt Footer Message</label>
                            <textarea class="form-control" name="receipt_footer" id="settingReceiptFooter" rows="2"
                                      placeholder="Thank you for your business!"><?= htmlspecialchars($_settings['receipt_footer'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                            <small class="text-muted">Message printed at the bottom of receipts</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Save Changes
                </button>
            </div>
        </form>

        <!-- Receipt Preview -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title"><i class="fas fa-receipt me-2"></i>Receipt Preview</h5>
            </div>
            <div class="card-body">
                <div class="border rounded p-3 bg-light" style="max-width:360px; font-family:monospace; font-size:13px; background:#f8f9fa !important;">
                    <div class="text-center mb-2">
                        <div style="font-size:16px; font-weight:700;" id="previewBusinessName"><?= htmlspecialchars($_settings['business_name'] ?? 'Your Business Name', ENT_QUOTES, 'UTF-8') ?></div>
                        <div class="text-muted" id="previewAddress"><?= htmlspecialchars($_settings['business_address'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
                        <div class="text-muted" id="previewPhone"><?= !empty($_settings['business_phone']) ? 'Tel: ' . htmlspecialchars($_settings['business_phone'], ENT_QUOTES, 'UTF-8') : '' ?></div>
                        <div class="text-muted" id="previewEmail"><?= !empty($_settings['business_email']) ? htmlspecialchars($_settings['business_email'], ENT_QUOTES, 'UTF-8') : '' ?></div>
                    </div>
                    <hr class="my-2">
                    <div style="border-bottom:1px dashed #ccc; padding-bottom:4px; margin-bottom:4px;">
                        <div class="d-flex justify-content-between">
                            <span>Date:</span>
                            <span><?= date('d M Y H:i') ?></span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Receipt #: </span>
                            <span>0001</span>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Maize (1kg)</span>
                        <span id="previewCurrencyTop"><?= htmlspecialchars($_currency, ENT_QUOTES, 'UTF-8') ?> 3,500</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Fertilizer (5kg)</span>
                        <span><?= htmlspecialchars($_currency, ENT_QUOTES, 'UTF-8') ?> 12,000</span>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between">
                        <span>Subtotal</span>
                        <span id="previewSubtotal"><?= htmlspecialchars($_currency, ENT_QUOTES, 'UTF-8') ?> <?= number_format($_subtotal) ?></span>
                    </div>
                    <div class="d-flex justify-content-between" id="previewTaxRow" style="<?= $_taxRate > 0 ? '' : 'display:none;' ?>">
                        <span>Tax (<span id="previewTaxRate"><?= htmlspecialchars((string)$_taxRate, ENT_QUOTES, 'UTF-8') ?></span>%)</span>
                        <span id="previewTaxAmount"><?= htmlspecialchars($_currency, ENT_QUOTES, 'UTF-8') ?> <?= number_format($_taxAmount) ?></span>
                    </div>
                    <div class="d-flex justify-content-between" style="font-weight:700; font-size:15px;">
                        <span>TOTAL</span>
                        <span id="previewTotal"><?= htmlspecialchars($_currency, ENT_QUOTES, 'UTF-8') ?> <?= number_format($_total) ?></span>
                    </div>
                    <hr class="my-2">
                    <div class="text-center text-muted small">
                        <span id="previewFooter"><?= htmlspecialchars($_settings['receipt_footer'] ?? 'Thank you for your business!', ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="text-center text-muted small mt-1" style="font-size:11px;">- end of receipt -</div>
                </div>
                <small class="text-muted d-block mt-2"><i class="fas fa-info-circle me-1"></i>This is a preview. Actual receipts may vary.</small>
            </div>
        </div>
    </div>

    <!-- ==================== SYSTEM TAB ==================== -->
    <div class="tab-pane<?= $activeTab === 'system' ? ' active' : '' ?>" id="system">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title"><i class="fas fa-heartbeat me-2"></i>System Health</h5>
            </div>
            <div class="card-body">
                <?php
                $phpOk = version_compare(phpversion(), '7.4', '>=');
                $dbLink = @mysqli_connect(DB_HOST ?? 'localhost', DB_USER ?? 'root', DB_PASS ?? '', DB_NAME ?? '');
                $dbOk = $dbLink !== false;
                if ($dbLink) { @mysqli_close($dbLink); }
                $uploadsOk = ini_get('file_uploads') == 1;
                $sessionOk = function_exists('session_start');
                $jsonOk = function_exists('json_encode');
                $gdOk = extension_loaded('gd');

                $healthChecks = [
                    ['label' => 'PHP Version',      'status' => $phpOk,     'detail' => 'v' . phpversion() . ($phpOk ? ' (OK)' : ' — recommended 7.4+')],
                    ['label' => 'Database Connection','status' => $dbOk,      'detail' => $dbOk ? 'Connected to MySQL' : 'Connection failed'],
                    ['label' => 'File Uploads',      'status' => $uploadsOk, 'detail' => $uploadsOk ? 'Enabled (' . ini_get('upload_max_filesize') . ' max)' : 'Disabled'],
                    ['label' => 'Session Support',   'status' => $sessionOk, 'detail' => $sessionOk ? 'Available' : 'Not available'],
                    ['label' => 'JSON Support',      'status' => $jsonOk,    'detail' => $jsonOk ? 'Available' : 'Not available'],
                    ['label' => 'GD Library',        'status' => $gdOk,      'detail' => $gdOk ? 'Installed' : 'Not installed (image processing unavailable)'],
                ];
                ?>
                <div class="row g-3">
                    <?php foreach ($healthChecks as $check): ?>
                        <div class="col-md-6">
                            <div class="d-flex align-items-start p-3 rounded border">
                                <span class="me-3 mt-1">
                                    <?php if ($check['status']): ?>
                                        <i class="fas fa-check-circle text-success fa-lg"></i>
                                    <?php else: ?>
                                        <i class="fas fa-times-circle text-danger fa-lg"></i>
                                    <?php endif; ?>
                                </span>
                                <div>
                                    <div class="fw-semibold"><?= htmlspecialchars($check['label'], ENT_QUOTES, 'UTF-8') ?></div>
                                    <small class="text-muted"><?= htmlspecialchars($check['detail'], ENT_QUOTES, 'UTF-8') ?></small>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title"><i class="fas fa-server me-2"></i>System Information</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <td class="fw-semibold" style="width:250px;">Application Name</td>
                                <td><?= htmlspecialchars(Helper::getSetting('business_name', 'LOMAM-MOT AIFMS'), ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Version</td>
                                <td>1.0.0</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">PHP Version</td>
                                <td><?= htmlspecialchars(phpversion(), ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">MySQL Version</td>
                                <td><?php
                                    $conn = @mysqli_connect(DB_HOST ?? 'localhost', DB_USER ?? 'root', DB_PASS ?? '', DB_NAME ?? '');
                                    echo htmlspecialchars($conn ? mysqli_get_server_info($conn) : 'N/A', ENT_QUOTES, 'UTF-8');
                                    if ($conn) { @mysqli_close($conn); }
                                ?></td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Server Software</td>
                                <td><?= htmlspecialchars($_SERVER['SERVER_SOFTWARE'] ?? 'N/A', ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Operating System</td>
                                <td><?= htmlspecialchars(php_uname('s') . ' ' . php_uname('r'), ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">File Upload Max</td>
                                <td><?= htmlspecialchars(ini_get('upload_max_filesize'), ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Memory Limit</td>
                                <td><?= htmlspecialchars(ini_get('memory_limit'), ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Post Max Size</td>
                                <td><?= htmlspecialchars(ini_get('post_max_size'), ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                            <tr>
                                <td class="fw-semibold">Max Execution Time</td>
                                <td><?= htmlspecialchars(ini_get('max_execution_time') . 's', ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== BACKUP & RESTORE TAB ==================== -->
    <div class="tab-pane<?= $activeTab === 'backup' ? ' active' : '' ?>" id="backup">
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-1"><i class="fas fa-database me-2"></i>Backup & Restore</h5>
                        <small class="text-muted">Create database backups to protect your data</small>
                    </div>
                    <form method="POST" action="<?= url('/settings/backup') ?>" class="d-inline" onsubmit="return confirm('Create a new database backup now?');">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-download me-1"></i> Create Backup
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Available Backups</h5>
            </div>
            <div class="card-body" style="padding:0;">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="padding-left:var(--spacing-lg);">#</th>
                                <th>File Name</th>
                                <th>Size</th>
                                <th>Created</th>
                                <th>Created By</th>
                                <th style="padding-right:var(--spacing-lg); text-align:right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($_backups)): ?>
                                <?php foreach ($_backups as $_i => $_backup): ?>
                                    <?php
                                    $_fileSize = $_backup['file_size'] ?? 0;
                                    if ($_fileSize >= 1073741824) {
                                        $_sizeStr = round($_fileSize / 1073741824, 2) . ' GB';
                                    } elseif ($_fileSize >= 1048576) {
                                        $_sizeStr = round($_fileSize / 1048576, 2) . ' MB';
                                    } elseif ($_fileSize >= 1024) {
                                        $_sizeStr = round($_fileSize / 1024, 1) . ' KB';
                                    } else {
                                        $_sizeStr = $_fileSize . ' B';
                                    }
                                    ?>
                                    <tr>
                                        <td style="padding-left:var(--spacing-lg); color:var(--text-muted);"><?= $_i + 1 ?></td>
                                        <td class="fw-semibold">
                                            <i class="fas fa-file-archive text-success me-2"></i>
                                            <?= htmlspecialchars($_backup['filename'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                        </td>
                                        <td class="text-muted"><?= htmlspecialchars($_sizeStr, ENT_QUOTES, 'UTF-8') ?></td>
                                        <td class="text-muted small"><?= htmlspecialchars($_backup['created_at'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><?= htmlspecialchars($_backup['created_by_name'] ?? 'System', ENT_QUOTES, 'UTF-8') ?></td>
                                        <td style="padding-right:var(--spacing-lg); text-align:right;">
                                            <form method="POST" action="<?= url('/settings/restore') ?>" class="d-inline" onsubmit="return confirm('Are you sure you want to restore this backup? This will overwrite the current database.');">
                                                <input type="hidden" name="backup_id" value="<?= (int)($_backup['id'] ?? 0) ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-success" title="Restore">
                                                    <i class="fas fa-undo"></i>
                                                </button>
                                            </form>
                                            <form method="POST" action="<?= url('/settings/delete-backup/' . (int)($_backup['id'] ?? 0)) ?>" class="d-inline" onsubmit="return confirm('Permanently delete this backup? This cannot be undone.');">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align:center; padding:48px 16px; color:var(--text-muted);">
                                        <i class="fas fa-database fa-2x mb-2 d-block" style="opacity:0.3;"></i>
                                        No backups found. Create your first backup above.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== ACTIVITY LOG TAB ==================== -->
    <div class="tab-pane<?= $activeTab === 'activity' ? ' active' : '' ?>" id="activity">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title"><i class="fas fa-history me-2"></i>Recent Activity</h5>
                <small class="text-muted"><?= number_format(count($_activities)) ?> records</small>
            </div>
            <div class="card-body" style="padding:0;">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="padding-left:var(--spacing-lg);">Time</th>
                                <th>User</th>
                                <th>Action</th>
                                <th>Model</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($_activities)): ?>
                                <?php foreach ($_activities as $_act): ?>
                                    <?php
                                    $_actAction = $_act['action'] ?? '';
                                    $_actLower = strtolower($_actAction);
                                    if (str_contains($_actLower, 'create') || str_contains($_actLower, 'add') || str_contains($_actLower, 'insert')) {
                                        $_badgeClass = 'badge-success';
                                    } elseif (str_contains($_actLower, 'update') || str_contains($_actLower, 'edit') || str_contains($_actLower, 'modify')) {
                                        $_badgeClass = 'badge-primary';
                                    } elseif (str_contains($_actLower, 'delete') || str_contains($_actLower, 'remove')) {
                                        $_badgeClass = 'badge-danger';
                                    } elseif (str_contains($_actLower, 'login') || str_contains($_actLower, 'sign')) {
                                        $_badgeClass = 'badge-info';
                                    } elseif (str_contains($_actLower, 'restore') || str_contains($_actLower, 'backup')) {
                                        $_badgeClass = 'badge-warning';
                                    } else {
                                        $_badgeClass = 'badge-secondary';
                                    }

                                    $_modelLabel = $_act['model'] ?? '';
                                    if (!empty($_act['model_id'])) {
                                        $_modelLabel .= ' #' . $_act['model_id'];
                                    }
                                    ?>
                                    <tr>
                                        <td style="padding-left:var(--spacing-lg);" class="text-muted small">
                                            <?= htmlspecialchars(date('d M Y H:i', strtotime($_act['created_at'] ?? 'now')), ENT_QUOTES, 'UTF-8') ?>
                                        </td>
                                        <td class="fw-semibold">
                                            <i class="fas fa-user-circle text-success me-1"></i>
                                            <?= htmlspecialchars($_act['user_name'] ?? 'System', ENT_QUOTES, 'UTF-8') ?>
                                        </td>
                                        <td>
                                            <span class="badge <?= $_badgeClass ?>"><?= htmlspecialchars(ucfirst($_actAction), ENT_QUOTES, 'UTF-8') ?></span>
                                        </td>
                                        <td class="text-muted small">
                                            <?= htmlspecialchars($_modelLabel, ENT_QUOTES, 'UTF-8') ?>
                                        </td>
                                        <td class="text-muted small">
                                            <?= htmlspecialchars($_act['ip_address'] ?? '-', ENT_QUOTES, 'UTF-8') ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" style="text-align:center; padding:48px 16px; color:var(--text-muted);">
                                        <i class="fas fa-history fa-2x mb-2 d-block" style="opacity:0.3;"></i>
                                        No recent activity.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
(function() {
    // --- Tab switching ---
    var tabButtons = document.querySelectorAll('[data-tab]');
    var tabPanes = document.querySelectorAll('.tab-pane');

    tabButtons.forEach(function(btn) {
        btn.addEventListener('click', function() {
            var target = this.getAttribute('data-tab');

            tabButtons.forEach(function(b) { b.classList.remove('active'); });
            tabPanes.forEach(function(p) { p.classList.remove('active'); });

            this.classList.add('active');
            var pane = document.getElementById(target);
            if (pane) { pane.classList.add('active'); }

            // Update URL hash without scrolling
            if (history.replaceState) {
                history.replaceState(null, null, '#tab-' + target);
            }
        });
    });

    // --- Active tab from URL hash or PHP ---
    var hash = window.location.hash;
    if (hash && hash.indexOf('#tab-') === 0) {
        var tabId = hash.substring(5);
        var matchBtn = document.querySelector('[data-tab="' + tabId + '"]');
        if (matchBtn) { matchBtn.click(); }
    }

    // --- Receipt preview live updates ---
    var subtotal = <?= $_subtotal ?>;
    var taxRateInput = document.getElementById('settingTaxRate');
    var currencySelect = document.getElementById('settingCurrency');
    var currencySymbolInput = document.getElementById('settingCurrencySymbol');
    var nameInput = document.getElementById('settingBusinessName');
    var addressInput = document.getElementById('settingAddress');
    var phoneInput = document.getElementById('settingPhone');
    var emailInput = document.getElementById('settingEmail');
    var footerInput = document.getElementById('settingReceiptFooter');

    var previewName = document.getElementById('previewBusinessName');
    var previewAddress = document.getElementById('previewAddress');
    var previewPhone = document.getElementById('previewPhone');
    var previewEmail = document.getElementById('previewEmail');
    var previewFooter = document.getElementById('previewFooter');
    var previewTaxRate = document.getElementById('previewTaxRate');
    var previewTaxRow = document.getElementById('previewTaxRow');
    var previewTaxAmount = document.getElementById('previewTaxAmount');
    var previewTotal = document.getElementById('previewTotal');
    var previewSubtotal = document.getElementById('previewSubtotal');
    var previewCurrencyTop = document.getElementById('previewCurrencyTop');

    function updatePreview() {
        var cur = currencySelect ? (currencySelect.value || 'UGX') : 'UGX';
        var rate = taxRateInput ? (parseFloat(taxRateInput.value) || 0) : 0;
        var taxAmt = Math.round(subtotal * rate / 100);
        var total = subtotal + taxAmt;

        if (nameInput && previewName) previewName.textContent = nameInput.value || 'Your Business Name';
        if (addressInput && previewAddress) previewAddress.textContent = addressInput.value || '';
        if (phoneInput && previewPhone) previewPhone.textContent = phoneInput.value ? 'Tel: ' + phoneInput.value : '';
        if (emailInput && previewEmail) previewEmail.textContent = emailInput.value || '';
        if (footerInput && previewFooter) previewFooter.textContent = footerInput.value || 'Thank you for your business!';

        if (previewSubtotal) previewSubtotal.textContent = cur + ' ' + subtotal.toLocaleString();
        if (previewCurrencyTop) previewCurrencyTop.textContent = cur + ' 3,500';

        if (rate > 0) {
            if (previewTaxRow) previewTaxRow.style.display = '';
            if (previewTaxRate) previewTaxRate.textContent = rate;
            if (previewTaxAmount) previewTaxAmount.textContent = cur + ' ' + taxAmt.toLocaleString();
        } else {
            if (previewTaxRow) previewTaxRow.style.display = 'none';
        }

        if (previewTotal) previewTotal.textContent = cur + ' ' + total.toLocaleString();
    }

    [taxRateInput, currencySelect, nameInput, addressInput, phoneInput, emailInput, footerInput].forEach(function(el) {
        if (el) el.addEventListener('input', updatePreview);
        if (el) el.addEventListener('change', updatePreview);
    });

    updatePreview();
})();
</script>
