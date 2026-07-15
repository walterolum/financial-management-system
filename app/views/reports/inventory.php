<?php
$_pageTitle = 'Inventory Report';
$_currentPage = 'reports';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold"><i class="fas fa-boxes-stacked text-success me-2"></i>Inventory Report</h4>
        <p class="text-muted mb-0">Current stock levels, low stock warnings, and inventory value by category</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= url('/reports/inventory') ?>?export=csv" class="btn btn-outline-success btn-sm">
            <i class="fas fa-file-csv me-1"></i> CSV
        </a>
        <button onclick="window.print();" class="btn btn-outline-success btn-sm">
            <i class="fas fa-print me-1"></i> Print
        </button>
    </div>
</div>

<!-- Tabs -->
<ul class="nav nav-pills mb-4" role="tablist">
    <li class="nav-item">
        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#stockReport" type="button">
            <i class="fas fa-box me-1"></i> Stock Report
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#lowStock" type="button">
            <i class="fas fa-exclamation-triangle text-warning me-1"></i> Low Stock
            <?php if (count($lowStock) > 0): ?>
                <span class="badge bg-danger rounded-pill ms-1"><?= count($lowStock) ?></span>
            <?php endif; ?>
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#valuation" type="button">
            <i class="fas fa-coins me-1"></i> Inventory Valuation
        </button>
    </li>
</ul>

<div class="tab-content">
    <!-- Stock Report Tab -->
    <div class="tab-pane fade show active" id="stockReport">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h6 class="fw-bold mb-0">Current Stock Levels</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">#</th>
                                <th>Product</th>
                                <th>Category</th>
                                <th class="text-end">Quantity</th>
                                <th>Unit</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-end pe-3">Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($products)): ?>
                                <?php foreach ($products as $index => $product): ?>
                                    <tr>
                                        <td class="ps-3 text-muted"><?= $index + 1 ?></td>
                                        <td class="fw-semibold"><?= htmlspecialchars($product['name'] ?? '') ?></td>
                                        <td>
                                            <span class="badge bg-success bg-opacity-10 text-success">
                                                <?= htmlspecialchars($product['category'] ?? '') ?>
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <?php
                                            $qty = $product['quantity'] ?? 0;
                                            $minStock = $product['minimum_stock'] ?? 10;
                                            ?>
                                            <span class="<?= $qty <= $minStock ? 'text-danger fw-bold' : '' ?>">
                                                <?= (int)$qty ?>
                                            </span>
                                        </td>
                                        <td class="text-muted"><?= htmlspecialchars($product['unit'] ?? 'pcs') ?></td>
                                        <td class="text-end">UGX <?= number_format($product['price'] ?? 0, 0) ?></td>
                                        <td class="text-end pe-3 fw-bold">UGX <?= number_format(($product['quantity'] ?? 0) * ($product['price'] ?? 0), 0) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        <i class="fas fa-box-open fa-2x mb-2 d-block"></i>
                                        No products found.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Low Stock Tab -->
    <div class="tab-pane fade" id="lowStock">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h6 class="fw-bold mb-0 text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Low Stock Items</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">#</th>
                                <th>Product</th>
                                <th>Category</th>
                                <th class="text-end">Current Stock</th>
                                <th class="text-end">Minimum Stock</th>
                                <th class="text-center">Status</th>
                                <th class="text-center pe-3">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($lowStock)): ?>
                                <?php foreach ($lowStock as $index => $product): ?>
                                    <?php
                                    $qty = $product['quantity'] ?? 0;
                                    $min = $product['minimum_stock'] ?? 10;
                                    ?>
                                    <tr>
                                        <td class="ps-3 text-muted"><?= $index + 1 ?></td>
                                        <td class="fw-semibold"><?= htmlspecialchars($product['name'] ?? '') ?></td>
                                        <td>
                                            <span class="badge bg-warning bg-opacity-10 text-warning">
                                                <?= htmlspecialchars($product['category'] ?? '') ?>
                                            </span>
                                        </td>
                                        <td class="text-end fw-bold text-danger"><?= (int)$qty ?></td>
                                        <td class="text-end"><?= (int)$min ?></td>
                                        <td class="text-center">
                                            <?php if ($qty == 0): ?>
                                                <span class="badge bg-danger">Out of Stock</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark">Low Stock</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center pe-3">
                                            <a href="<?= url('/purchases/create') ?>?product_id=<?= (int)($product['id'] ?? 0) ?>" class="btn btn-sm btn-success">
                                                <i class="fas fa-cart-plus me-1"></i> Restock
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        <i class="fas fa-check-circle fa-2x mb-2 d-block text-success"></i>
                                        All products are well-stocked!
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Inventory Valuation Tab -->
    <div class="tab-pane fade" id="valuation">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-success bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-coins text-success fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted mb-1 small">Total Inventory Value</p>
                        <h4 class="fw-bold mb-0 text-success">UGX <?= number_format($totalValue, 0) ?></h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom">
                <h6 class="fw-bold mb-0">Valuation by Category</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">#</th>
                                <th>Category</th>
                                <th class="text-end">Products</th>
                                <th class="text-end">Total Quantity</th>
                                <th class="text-end pe-3">Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($categoryBreakdown)): ?>
                                <?php foreach ($categoryBreakdown as $index => $cat): ?>
                                    <tr>
                                        <td class="ps-3 text-muted"><?= $index + 1 ?></td>
                                        <td class="fw-semibold"><?= htmlspecialchars($cat['category'] ?? '') ?></td>
                                        <td class="text-end"><?= (int)($cat['product_count'] ?? 0) ?></td>
                                        <td class="text-end"><?= (int)($cat['total_quantity'] ?? 0) ?></td>
                                        <td class="text-end pe-3 fw-bold">UGX <?= number_format($cat['value'] ?? 0, 0) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No category data available.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <?php if (!empty($categoryBreakdown)): ?>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="4" class="ps-3 fw-bold">Total</td>
                                    <td class="text-end pe-3 fw-bold">UGX <?= number_format($totalValue, 0) ?></td>
                                </tr>
                            </tfoot>
                        <?php endif; ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


