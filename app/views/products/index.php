<?php
/**
 * Products List
 * Variables: $products (paginated), $categories, $currentCategory, $search, $totalProducts
 */
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Products</h1>
        <div class="breadcrumbs">
            <a href="<?= url('dashboard') ?>">Dashboard</a>
            <span class="separator"><i class="fas fa-chevron-right"></i></span>
            <span class="current">Products</span>
        </div>
    </div>
    <div class="page-actions">
        <a href="<?= url('products/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Product
        </a>
    </div>
</div>

<!-- Filters -->
<div class="filter-bar">
    <form action="<?= url('products') ?>" method="GET" style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;width:100%;">
        <select name="category" class="form-control" style="width:auto;min-width:160px;">
            <option value="">All Categories</option>
            <?php if (!empty($categories)): ?>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= htmlspecialchars((string)($cat['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" <?= ($currentCategory ?? '') == ($cat['id'] ?? '') ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
        <div style="flex:1;min-width:200px;">
            <input type="text" name="q" class="form-control" placeholder="Search products..." value="<?= htmlspecialchars($search ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-search"></i> Filter
        </button>
        <?php if (!empty($search) || !empty($currentCategory)): ?>
            <a href="<?= url('products') ?>" class="btn btn-secondary">
                <i class="fas fa-times"></i> Clear
            </a>
        <?php endif; ?>
    </form>
</div>

<!-- Products Table -->
<div class="table-container">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Unit</th>
                    <th>Stock Quantity</th>
                    <th>Buying Price</th>
                    <th>Selling Price</th>
                    <th>Supplier</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($products)): ?>
                    <?php foreach ($products as $product): ?>
                        <?php
                        $qty = (int)($product['quantity'] ?? $product['stock_quantity'] ?? 0);
                        if ($qty === 0) {
                            $stockClass = 'badge-danger';
                        } elseif ($qty < 10) {
                            $stockClass = 'badge-warning';
                        } else {
                            $stockClass = 'badge-success';
                        }
                        $isActive = ($product['is_active'] ?? $product['status'] ?? 'active') === 'active' || ($product['is_active'] ?? 1) == 1;
                        ?>
                        <tr>
                            <td>
                                <?php if (!empty($product['image'])): ?>
                                    <img src="<?= url('uploads/' . htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8')) ?>" alt="" style="width:40px;height:40px;object-fit:cover;border-radius:var(--radius);">
                                <?php else: ?>
                                    <div style="width:40px;height:40px;background:var(--primary-bg);border-radius:var(--radius);display:flex;align-items:center;justify-content:center;color:var(--primary);">
                                        <i class="fas fa-box"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="font-semibold">
                                <a href="<?= url('products/' . htmlspecialchars((string)($product['id'] ?? ''), ENT_QUOTES, 'UTF-8')) ?>">
                                    <?= htmlspecialchars($product['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </td>
                            <td><span class="badge badge-primary"><?= htmlspecialchars($product['category_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td><?= htmlspecialchars($product['unit'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="badge <?= $stockClass ?>"><?= $qty ?></span></td>
                            <td><?= htmlspecialchars(Helper::formatMoney((float)($product['buying_price'] ?? 0)), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="font-semibold"><?= htmlspecialchars(Helper::formatMoney((float)($product['selling_price'] ?? 0)), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($product['supplier_name'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <?php if ($isActive): ?>
                                    <span class="badge badge-success">Active</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a href="<?= url('products/' . htmlspecialchars((string)($product['id'] ?? ''), ENT_QUOTES, 'UTF-8') . '/edit') ?>" class="btn btn-sm btn-icon btn-secondary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?= url('products/' . htmlspecialchars((string)($product['id'] ?? ''), ENT_QUOTES, 'UTF-8') . '/delete') ?>" class="btn btn-sm btn-icon btn-danger" title="Delete" data-confirm-delete="Are you sure you want to delete this product?">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="10">
                            <div class="empty-state">
                                <span class="empty-icon"><i class="fas fa-box"></i></span>
                                <h3>No Products Found</h3>
                                <p>No products match your current filters. Try adjusting your search or add a new product.</p>
                                <a href="<?= url('products/create') ?>" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Add Product
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if (!empty($products)): ?>
        <div class="table-footer">
            <span class="pagination-info">Showing <?= count($products) ?> of <?= htmlspecialchars((string)($totalProducts ?? count($products)), ENT_QUOTES, 'UTF-8') ?> products</span>
            <?php if (isset($pagination) && $pagination): ?>
                <div class="pagination">
                    <?= $pagination ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
