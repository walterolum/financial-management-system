<?php
$_pageTitle = 'Inventory';
$_currentPage = 'inventory';
?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Inventory Management</h1>
            <p class="page-subtitle">Manage your products and stock levels</p>
        </div>
        <a href="<?= url('inventory/add-stock') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Stock
        </a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon bg-primary">
            <i class="fas fa-boxes-stacked"></i>
        </div>
        <div class="stat-info">
            <h3><?= count($products) ?></h3>
            <p>Total Products</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-success">
            <i class="fas fa-coins"></i>
        </div>
        <div class="stat-info">
            <h3><?= number_format($totalValue, 2) ?></h3>
            <p>Total Inventory Value</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-warning">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div class="stat-info">
            <h3><?= $lowStockCount ?></h3>
            <p>Low Stock Items</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-danger">
            <i class="fas fa-times-circle"></i>
        </div>
        <div class="stat-info">
            <h3><?= $outOfStockCount ?></h3>
            <p>Out of Stock</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title">Products</h5>
        <form class="filters-form" method="GET" action="<?= url('inventory') ?>">
            <div class="filter-group">
                <select name="category" class="form-control">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= htmlspecialchars($category['id']) ?>" <?= $categoryFilter == $category['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="filter-group">
                <input type="text" name="search" class="form-control" placeholder="Search products..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Current Stock</th>
                        <th>Unit</th>
                        <th>Buying Price</th>
                        <th>Selling Price</th>
                        <th>Stock Value</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="9" class="text-center">No products found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <?php
                            $stockClass = 'badge-success';
                            $statusText = 'In Stock';
                            if ($product['current_stock'] <= 0) {
                                $stockClass = 'badge-danger';
                                $statusText = 'Out of Stock';
                            } elseif ($product['current_stock'] <= $product['minimum_stock']) {
                                $stockClass = 'badge-warning';
                                $statusText = 'Low Stock';
                            }
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($product['name']) ?></td>
                                <td><?= htmlspecialchars($product['category_name'] ?? 'N/A') ?></td>
                                <td>
                                    <span class="badge <?= $stockClass ?>">
                                        <?= $product['current_stock'] ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($product['unit']) ?></td>
                                <td><?= number_format($product['buying_price'], 2) ?></td>
                                <td><?= number_format($product['selling_price'], 2) ?></td>
                                <td><?= number_format($product['current_stock'] * $product['buying_price'], 2) ?></td>
                                <td>
                                    <span class="badge <?= $stockClass ?>"><?= $statusText ?></span>
                                </td>
                                <td>
                                    <a href="<?= url('inventory/adjust/' . $product['id']) ?>" class="btn btn-sm btn-outline-primary" title="Adjust Stock">
                                        <i class="fas fa-sliders-h"></i>
                                    </a>
                                    <a href="<?= url('inventory/history/' . $product['id']) ?>" class="btn btn-sm btn-outline-info" title="Stock History">
                                        <i class="fas fa-history"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (isset($pagination) && $pagination['total_pages'] > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                    <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&category=<?= urlencode($categoryFilter) ?>" 
                       class="page-link <?= $i == $pagination['current_page'] ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
</div>


