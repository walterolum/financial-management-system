<?php
/**
 * Product Details
 * Variables: $product, $stockHistory (array of inventory movements)
 */
$_product = $product ?? [];
$_stockHistory = $stockHistory ?? [];
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Product Details</h1>
        <div class="breadcrumbs">
            <a href="<?= url('dashboard') ?>">Dashboard</a>
            <span class="separator"><i class="fas fa-chevron-right"></i></span>
            <a href="<?= url('products') ?>">Products</a>
            <span class="separator"><i class="fas fa-chevron-right"></i></span>
            <span class="current">Product Details</span>
        </div>
    </div>
    <div class="page-actions">
        <a href="<?= url('products/' . htmlspecialchars((string)($_product['id'] ?? ''), ENT_QUOTES, 'UTF-8') . '/edit') ?>" class="btn btn-primary">
            <i class="fas fa-edit"></i> Edit
        </a>
        <a href="<?= url('products/' . htmlspecialchars((string)($_product['id'] ?? ''), ENT_QUOTES, 'UTF-8') . '/stock/add') ?>" class="btn btn-success">
            <i class="fas fa-plus"></i> Add Stock
        </a>
        <a href="<?= url('products/' . htmlspecialchars((string)($_product['id'] ?? ''), ENT_QUOTES, 'UTF-8') . '/delete') ?>" class="btn btn-danger" data-confirm-delete="Are you sure you want to delete this product?">
            <i class="fas fa-trash"></i> Delete
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="stats-grid" style="grid-template-columns: 300px 1fr; gap: 32px;">
            <!-- Product Image -->
            <div>
                <?php if (!empty($_product['image'])): ?>
                    <img src="<?= url('uploads/' . htmlspecialchars($_product['image'], ENT_QUOTES, 'UTF-8')) ?>" alt="<?= htmlspecialchars($_product['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" style="width:100%;height:280px;object-fit:cover;border-radius:var(--radius-lg);border:1px solid var(--border);">
                <?php else: ?>
                    <div style="width:100%;height:280px;background:var(--primary-bg);border-radius:var(--radius-lg);display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:64px;border:1px solid var(--border);">
                        <i class="fas fa-box"></i>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Product Info -->
            <div>
                <h2 style="margin-bottom:4px;"><?= htmlspecialchars($_product['name'] ?? '', ENT_QUOTES, 'UTF-8') ?></h2>
                <?php
                $qty = (int)($_product['quantity'] ?? $_product['stock_quantity'] ?? 0);
                if ($qty === 0) {
                    $stockBadge = 'badge-danger';
                    $stockLabel = 'Out of Stock';
                } elseif ($qty < 10) {
                    $stockBadge = 'badge-warning';
                    $stockLabel = 'Low Stock';
                } else {
                    $stockBadge = 'badge-success';
                    $stockLabel = 'In Stock';
                }
                ?>
                <span class="badge <?= $stockBadge ?>"><?= $stockLabel ?></span>
                <?php
                $isActive = ($_product['is_active'] ?? $_product['status'] ?? 'active') === 'active' || ($_product['is_active'] ?? 1) == 1;
                if ($isActive) {
                    echo '<span class="badge badge-success">Active</span>';
                } else {
                    echo '<span class="badge badge-secondary">Inactive</span>';
                }
                ?>

                <div class="divider"></div>

                <div class="detail-grid">
                    <div class="detail-item">
                        <span class="detail-label">SKU</span>
                        <span class="detail-value"><?= htmlspecialchars($_product['sku'] ?? '-', ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Category</span>
                        <span class="detail-value"><?= htmlspecialchars($_product['category_name'] ?? '-', ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Unit</span>
                        <span class="detail-value"><?= htmlspecialchars($_product['unit'] ?? '-', ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Stock Quantity</span>
                        <span class="detail-value font-bold"><?= $qty ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Buying Price</span>
                        <span class="detail-value"><?= htmlspecialchars(Helper::formatMoney((float)($_product['buying_price'] ?? 0)), ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Selling Price</span>
                        <span class="detail-value font-bold text-primary"><?= htmlspecialchars(Helper::formatMoney((float)($_product['selling_price'] ?? 0)), ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Supplier</span>
                        <span class="detail-value">
                            <?php if (!empty($_product['supplier_name'])): ?>
                                <a href="<?= url('suppliers/' . htmlspecialchars((string)($_product['supplier_id'] ?? ''), ENT_QUOTES, 'UTF-8')) ?>">
                                    <?= htmlspecialchars($_product['supplier_name'], ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Expiry Date</span>
                        <span class="detail-value">
                            <?php if (!empty($_product['expiry_date'])): ?>
                                <?= htmlspecialchars(Helper::formatDate($_product['expiry_date']), ENT_QUOTES, 'UTF-8') ?>
                                <?php
                                $expiryDate = new DateTime($_product['expiry_date']);
                                $now = new DateTime();
                                if ($expiryDate < $now):
                                ?>
                                    <span class="badge badge-danger" style="margin-left:6px;">Expired</span>
                                <?php elseif ($expiryDate->diff($now)->days <= 30): ?>
                                    <span class="badge badge-warning" style="margin-left:6px;">Expiring Soon</span>
                                <?php endif; ?>
                            <?php else: ?>
                                -
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="detail-item" style="grid-column: span 2;">
                        <span class="detail-label">Description</span>
                        <span class="detail-value"><?= nl2br(htmlspecialchars($_product['description'] ?? '-', ENT_QUOTES, 'UTF-8')) ?></span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Date Added</span>
                        <span class="detail-value"><?= htmlspecialchars(Helper::formatDate($_product['created_at'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stock History -->
<div class="card" style="margin-top:24px;">
    <div class="card-header">
        <h3><i class="fas fa-history text-primary"></i> Stock History</h3>
    </div>
    <div class="card-body" style="padding:0;">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Reference</th>
                        <th>Notes</th>
                        <th>Entered By</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($_stockHistory)): ?>
                        <?php foreach ($_stockHistory as $entry): ?>
                            <?php
                            $type = strtolower($entry['type'] ?? $entry['movement_type'] ?? '');
                            $isIn = in_array($type, ['in', 'purchase', 'addition', 'return', 'stock_in']);
                            ?>
                            <tr>
                                <td><?= htmlspecialchars(Helper::formatDateTime($entry['created_at'] ?? $entry['date'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?php if ($isIn): ?>
                                        <span class="badge badge-success"><i class="fas fa-arrow-down"></i> <?= htmlspecialchars(ucfirst($type), ENT_QUOTES, 'UTF-8') ?></span>
                                    <?php else: ?>
                                        <span class="badge badge-danger"><i class="fas fa-arrow-up"></i> <?= htmlspecialchars(ucfirst($type), ENT_QUOTES, 'UTF-8') ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="font-bold"><?= $isIn ? '+' : '-' ?><?= htmlspecialchars((string)($entry['quantity'] ?? 0), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($entry['reference'] ?? $entry['reference_number'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($entry['notes'] ?? $entry['description'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($entry['recorded_by'] ?? $entry['user_name'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted" style="padding:30px;">
                                <i class="fas fa-history" style="font-size:32px;display:block;margin-bottom:8px;color:var(--border);"></i>
                                No stock history available
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
