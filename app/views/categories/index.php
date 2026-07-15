<?php
/**
 * Categories Management
 * Variables: $categories (array with nested subcategories)
 */
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Categories</h1>
        <div class="breadcrumbs">
            <a href="<?= url('dashboard') ?>">Dashboard</a>
            <span class="separator"><i class="fas fa-chevron-right"></i></span>
            <span class="current">Categories</span>
        </div>
    </div>
</div>

<div class="stats-grid" style="grid-template-columns: 2fr 1fr; gap: 24px;">
    <!-- Categories List -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-tags text-primary"></i> All Categories</h3>
        </div>
        <div class="card-body" style="padding:0;">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Products</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($categories)): ?>
                            <?php foreach ($categories as $cat): ?>
                                <?php
                                $subcategories = $cat['subcategories'] ?? $cat['children'] ?? [];
                                $catIsActive = ($cat['is_active'] ?? $cat['status'] ?? 'active') === 'active' || ($cat['is_active'] ?? 1) == 1;
                                ?>
                                <tr style="font-weight:600;">
                                    <td>
                                        <i class="fas fa-folder text-primary" style="margin-right:6px;"></i>
                                        <?= htmlspecialchars($cat['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </td>
                                    <td class="text-muted"><?= htmlspecialchars($cat['description'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><span class="badge badge-primary"><?= (int)($cat['product_count'] ?? $cat['products_count'] ?? 0) ?></span></td>
                                    <td>
                                        <?php if ($catIsActive): ?>
                                            <span class="badge badge-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge badge-secondary">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <button type="button" class="btn btn-sm btn-icon btn-secondary" title="Edit" onclick="document.getElementById('editCategoryName').value='<?= htmlspecialchars(($cat['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>';document.getElementById('editCategoryId').value='<?= htmlspecialchars((string)($cat['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>';document.getElementById('editCategoryDesc').value='<?= htmlspecialchars(($cat['description'] ?? ''), ENT_QUOTES, 'UTF-8') ?>';document.getElementById('editCategorySort').value='<?= htmlspecialchars((string)($cat['sort_order'] ?? '0'), ENT_QUOTES, 'UTF-8') ?>';document.getElementById('editCategoryActive').checked=<?= $catIsActive ? 'true' : 'false' ?>;">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="<?= url('categories/' . htmlspecialchars((string)($cat['id'] ?? ''), ENT_QUOTES, 'UTF-8') . '/delete') ?>" class="btn btn-sm btn-icon btn-danger" title="Delete" data-confirm-delete="Are you sure you want to delete this category? Products in this category will be unassigned.">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php if (!empty($subcategories)): ?>
                                    <?php foreach ($subcategories as $sub): ?>
                                        <?php $subIsActive = ($sub['is_active'] ?? $sub['status'] ?? 'active') === 'active' || ($sub['is_active'] ?? 1) == 1; ?>
                                        <tr>
                                            <td style="padding-left:36px;">
                                                <i class="fas fa-arrow-right text-muted" style="margin-right:6px;font-size:12px;"></i>
                                                <?= htmlspecialchars($sub['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                            </td>
                                            <td class="text-muted"><?= htmlspecialchars($sub['description'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                                            <td><span class="badge badge-secondary"><?= (int)($sub['product_count'] ?? $sub['products_count'] ?? 0) ?></span></td>
                                            <td>
                                                <?php if ($subIsActive): ?>
                                                    <span class="badge badge-success">Active</span>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="table-actions">
                                                    <button type="button" class="btn btn-sm btn-icon btn-secondary" title="Edit" onclick="document.getElementById('editCategoryName').value='<?= htmlspecialchars(($sub['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>';document.getElementById('editCategoryId').value='<?= htmlspecialchars((string)($sub['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>';document.getElementById('editCategoryDesc').value='<?= htmlspecialchars(($sub['description'] ?? ''), ENT_QUOTES, 'UTF-8') ?>';document.getElementById('editCategorySort').value='<?= htmlspecialchars((string)($sub['sort_order'] ?? '0'), ENT_QUOTES, 'UTF-8') ?>';document.getElementById('editCategoryActive').checked=<?= $subIsActive ? 'true' : 'false' ?>;">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <a href="<?= url('categories/' . htmlspecialchars((string)($sub['id'] ?? ''), ENT_QUOTES, 'UTF-8') . '/delete') ?>" class="btn btn-sm btn-icon btn-danger" title="Delete" data-confirm-delete="Are you sure you want to delete this subcategory?">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <span class="empty-icon"><i class="fas fa-tags"></i></span>
                                        <h3>No Categories</h3>
                                        <p>Create your first category using the form on the right.</p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add / Edit Category Sidebar -->
    <div>
        <!-- Add Category Form -->
        <div class="card" style="margin-bottom:20px;">
            <div class="card-header">
                <h3><i class="fas fa-plus text-primary"></i> Add Category</h3>
            </div>
            <div class="card-body">
                <form action="<?= url('categories/store') ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label class="form-label">Category Name <span class="required">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Category name">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Parent Category</label>
                        <select name="parent_id" class="form-control">
                            <option value="">None (Top Level)</option>
                            <?php if (!empty($categories)): ?>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= htmlspecialchars((string)($cat['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                                        <?= htmlspecialchars($cat['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Optional description..."></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control" value="0" min="0">
                    </div>

                    <div class="form-group">
                        <label class="form-check">
                            <input type="checkbox" name="is_active" value="1" checked>
                            <label>Active</label>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary w-full">
                        <i class="fas fa-save"></i> Save Category
                    </button>
                </form>
            </div>
        </div>

        <!-- Edit Category Form -->
        <div class="card">
            <div class="card-header">
                <h3><i class="fas fa-edit text-primary"></i> Edit Category</h3>
            </div>
            <div class="card-body">
                <form action="<?= url('categories/update') ?>" method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" id="editCategoryId" value="">

                    <div class="form-group">
                        <label class="form-label">Category Name <span class="required">*</span></label>
                        <input type="text" name="name" id="editCategoryName" class="form-control" required placeholder="Select a category to edit">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="editCategoryDesc" class="form-control" rows="3" placeholder="Description..."></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Sort Order</label>
                        <input type="number" name="sort_order" id="editCategorySort" class="form-control" value="0" min="0">
                    </div>

                    <div class="form-group">
                        <label class="form-check">
                            <input type="checkbox" name="is_active" id="editCategoryActive" value="1" checked>
                            <label>Active</label>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary w-full">
                        <i class="fas fa-save"></i> Update Category
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
