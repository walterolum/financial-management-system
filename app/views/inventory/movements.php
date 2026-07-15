<?php
$_pageTitle = 'Inventory Movements';
$_currentPage = 'inventory';
?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Inventory Movement History</h1>
            <p class="page-subtitle">View all stock movement history</p>
        </div>
        <a href="<?= url('inventory') ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Inventory
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <form class="filters-form" method="GET" action="<?= url('inventory/movements') ?>">
            <div class="filter-group">
                <label>Date From</label>
                <input type="date" name="date_from" class="form-control" value="<?= htmlspecialchars($dateFrom) ?>">
            </div>
            <div class="filter-group">
                <label>Date To</label>
                <input type="date" name="date_to" class="form-control" value="<?= htmlspecialchars($dateTo) ?>">
            </div>
            <div class="filter-group">
                <label>Product</label>
                <select name="product" class="form-control">
                    <option value="">All Products</option>
                    <?php foreach ($products as $product): ?>
                        <option value="<?= htmlspecialchars($product['id']) ?>" <?= isset($_GET['product']) && $_GET['product'] == $product['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($product['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-group">
                <label>Type</label>
                <select name="type" class="form-control">
                    <option value="">All Types</option>
                    <option value="in" <?= $typeFilter == 'in' ? 'selected' : '' ?>>Stock In</option>
                    <option value="out" <?= $typeFilter == 'out' ? 'selected' : '' ?>>Stock Out</option>
                    <option value="adjustment" <?= $typeFilter == 'adjustment' ? 'selected' : '' ?>>Adjustment</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Search</label>
                <input type="text" name="search" class="form-control" placeholder="Search..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-filter"></i> Filter
            </button>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Product</th>
                        <th>Type</th>
                        <th>Quantity</th>
                        <th>Reference</th>
                        <th>Notes</th>
                        <th>Performed By</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($movements)): ?>
                        <tr>
                            <td colspan="7" class="text-center">No stock movements found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($movements as $movement): ?>
                            <?php
                            $typeClass = 'badge-info';
                            if ($movement['type'] === 'in') {
                                $typeClass = 'badge-success';
                            } elseif ($movement['type'] === 'out') {
                                $typeClass = 'badge-danger';
                            } elseif ($movement['type'] === 'adjustment') {
                                $typeClass = 'badge-warning';
                            }
                            
                            $qtyPrefix = '';
                            if ($movement['type'] === 'in') {
                                $qtyPrefix = '+';
                            } elseif ($movement['type'] === 'out') {
                                $qtyPrefix = '-';
                            }
                            ?>
                            <tr>
                                <td><?= date('M d, Y H:i', strtotime($movement['created_at'])) ?></td>
                                <td><?= htmlspecialchars($movement['product_name'] ?? 'N/A') ?></td>
                                <td>
                                    <span class="badge <?= $typeClass ?>">
                                        <?= ucfirst($movement['type']) ?>
                                    </span>
                                </td>
                                <td>
                                    <strong><?= $qtyPrefix ?><?= $movement['quantity'] ?></strong>
                                </td>
                                <td><?= htmlspecialchars($movement['reference'] ?? 'N/A') ?></td>
                                <td><?= htmlspecialchars($movement['notes'] ?? '') ?></td>
                                <td><?= htmlspecialchars($movement['performed_by'] ?? 'System') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                    <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&type=<?= urlencode($typeFilter) ?>&date_from=<?= urlencode($dateFrom) ?>&date_to=<?= urlencode($dateTo) ?>" 
                       class="page-link <?= $i == $pagination['current_page'] ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
</div>


