<?php
/**
 * Edit Product Form
 * Variables: $product, $categories, $suppliers
 */
$_productName = $product['name'] ?? '';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Edit Product: <?= htmlspecialchars($_productName, ENT_QUOTES, 'UTF-8') ?></h1>
        <div class="breadcrumbs">
            <a href="<?= url('dashboard') ?>">Dashboard</a>
            <span class="separator"><i class="fas fa-chevron-right"></i></span>
            <a href="<?= url('products') ?>">Products</a>
            <span class="separator"><i class="fas fa-chevron-right"></i></span>
            <span class="current">Edit Product</span>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form action="<?= url('products/update/' . htmlspecialchars((string)($product['id'] ?? ''), ENT_QUOTES, 'UTF-8')) ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Product Name <span class="required">*</span></label>
                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required placeholder="Enter product name">
                </div>
                <div class="form-group">
                    <label class="form-label">SKU</label>
                    <input type="text" name="sku" class="form-control" value="<?= htmlspecialchars($product['sku'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="Stock keeping unit">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Category <span class="required">*</span></label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Select Category</option>
                        <?php if (!empty($categories)): ?>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= htmlspecialchars((string)($cat['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" <?= (string)($product['category_id'] ?? '') === (string)($cat['id'] ?? '') ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Unit</label>
                    <select name="unit" class="form-control">
                        <?php
                        $units = ['piece' => 'Piece', 'kg' => 'Kilogram (kg)', 'bag' => 'Bag', 'litre' => 'Litre', 'pack' => 'Pack', 'bunch' => 'Bunch'];
                        $currentUnit = $product['unit'] ?? 'piece';
                        ?>
                        <?php foreach ($units as $val => $label): ?>
                            <option value="<?= $val ?>" <?= $currentUnit === $val ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Buying Price <span class="required">*</span></label>
                    <div class="input-group">
                        <span class="input-group-prepend">UGX</span>
                        <input type="number" name="buying_price" class="form-control" value="<?= htmlspecialchars((string)($product['buying_price'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required min="0" step="any" placeholder="0">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Selling Price <span class="required">*</span></label>
                    <div class="input-group">
                        <span class="input-group-prepend">UGX</span>
                        <input type="number" name="selling_price" class="form-control" value="<?= htmlspecialchars((string)($product['selling_price'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required min="0" step="any" placeholder="0">
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Supplier</label>
                    <select name="supplier_id" class="form-control">
                        <option value="">Select Supplier</option>
                        <?php if (!empty($suppliers)): ?>
                            <?php foreach ($suppliers as $supplier): ?>
                                <option value="<?= htmlspecialchars((string)($supplier['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" <?= (string)($product['supplier_id'] ?? '') === (string)($supplier['id'] ?? '') ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($supplier['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Quantity in Stock</label>
                    <input type="number" name="quantity" class="form-control" value="<?= htmlspecialchars((string)($product['quantity'] ?? $product['stock_quantity'] ?? '0'), ENT_QUOTES, 'UTF-8') ?>" min="0" placeholder="0">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Expiry Date</label>
                    <input type="date" name="expiry_date" class="form-control" value="<?= htmlspecialchars($product['expiry_date'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    <small class="form-help">Leave blank if product doesn't expire</small>
                </div>
                <div class="form-group"></div>
            </div>

            <div class="form-group">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Product description..."><?= htmlspecialchars($product['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Product Image</label>
                <?php if (!empty($product['image'])): ?>
                    <div style="margin-bottom:12px;">
                        <img src="<?= url('uploads/' . htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8')) ?>" alt="Current image" style="width:100px;height:100px;object-fit:cover;border-radius:var(--radius);border:1px solid var(--border);">
                        <small class="form-help" style="display:block;margin-top:4px;">Current image. Upload new to replace.</small>
                    </div>
                <?php endif; ?>
                <input type="file" name="image" class="form-control" accept="image/*">
                <small class="form-help">Accepted formats: JPG, PNG, GIF. Max size: 2MB</small>
            </div>

            <div class="divider"></div>

            <div class="d-flex gap-3 justify-end">
                <a href="<?= url('products') ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Product
                </button>
            </div>
        </form>
    </div>
</div>
