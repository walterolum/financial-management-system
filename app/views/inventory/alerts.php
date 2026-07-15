<?php
$_pageTitle = 'Stock Alerts';
$_currentPage = 'inventory';
?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Stock Alerts</h1>
            <p class="page-subtitle">Monitor low stock, out of stock, and expiring products</p>
        </div>
        <a href="<?= url('inventory') ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back to Inventory
        </a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon bg-warning">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="stat-info">
            <h3><?= count($lowStockProducts) ?></h3>
            <p>Low Stock Items</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-danger">
            <i class="fas fa-times-circle"></i>
        </div>
        <div class="stat-info">
            <h3><?= count($outOfStockProducts) ?></h3>
            <p>Out of Stock</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-info">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-info">
            <h3><?= count($expiringProducts) ?></h3>
            <p>Expiring Soon</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <ul class="nav nav-tabs card-header-tabs">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#low-stock">
                    <i class="fas fa-exclamation-triangle"></i> Low Stock
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#out-of-stock">
                    <i class="fas fa-times-circle"></i> Out of Stock
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#expiring">
                    <i class="fas fa-clock"></i> Expiring Soon
                </a>
            </li>
        </ul>
    </div>
    <div class="card-body">
        <div class="tab-content">
            <div class="tab-pane fade show active" id="low-stock">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Current Stock</th>
                                <th>Minimum Stock</th>
                                <th>Unit</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($lowStockProducts)): ?>
                                <tr>
                                    <td colspan="7" class="text-center">No low stock products</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($lowStockProducts as $product): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($product['name']) ?></td>
                                        <td><?= htmlspecialchars($product['category_name'] ?? 'N/A') ?></td>
                                        <td>
                                            <span class="badge badge-warning"><?= $product['current_stock'] ?></span>
                                        </td>
                                        <td><?= $product['minimum_stock'] ?></td>
                                        <td><?= htmlspecialchars($product['unit']) ?></td>
                                        <td>
                                            <span class="badge badge-warning">Low Stock</span>
                                        </td>
                                        <td>
                                            <a href="<?= url('inventory/add-stock') ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-plus"></i> Add Stock
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade" id="out-of-stock">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Minimum Stock</th>
                                <th>Unit</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($outOfStockProducts)): ?>
                                <tr>
                                    <td colspan="6" class="text-center">No out of stock products</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($outOfStockProducts as $product): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($product['name']) ?></td>
                                        <td><?= htmlspecialchars($product['category_name'] ?? 'N/A') ?></td>
                                        <td><?= $product['minimum_stock'] ?></td>
                                        <td><?= htmlspecialchars($product['unit']) ?></td>
                                        <td>
                                            <span class="badge badge-danger">Out of Stock</span>
                                        </td>
                                        <td>
                                            <a href="<?= url('inventory/add-stock') ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-plus"></i> Add Stock
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade" id="expiring">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>Batch Number</th>
                                <th>Expiry Date</th>
                                <th>Quantity</th>
                                <th>Status</th>
                                <th>Days Until Expiry</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($expiringProducts)): ?>
                                <tr>
                                    <td colspan="7" class="text-center">No expiring products</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($expiringProducts as $product): ?>
                                    <?php
                                    $expiryDate = new DateTime($product['expiry_date']);
                                    $today = new DateTime();
                                    $daysUntil = $today->diff($expiryDate)->days;
                                    ?>
                                    <tr>
                                        <td><?= htmlspecialchars($product['name']) ?></td>
                                        <td><?= htmlspecialchars($product['category_name'] ?? 'N/A') ?></td>
                                        <td><?= htmlspecialchars($product['batch_number'] ?? 'N/A') ?></td>
                                        <td><?= date('M d, Y', strtotime($product['expiry_date'])) ?></td>
                                        <td><?= $product['quantity'] ?></td>
                                        <td>
                                            <span class="badge badge-info">Expiring Soon</span>
                                        </td>
                                        <td>
                                            <span class="text-danger"><?= $daysUntil ?> days</span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


