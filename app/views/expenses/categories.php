<?php
/**
 * Expense Categories View - LOMAM-MOT AIFMS
 *
 * Variables available:
 *   $categories (array - all categories)
 */

$pageTitle = 'Expense Categories';
$currentPage = 'expenses';
$_categories = $categories ?? [];
$_editCategory = null;
$_showForm = true;

// Check if editing a specific category via query string
if (!empty($_GET['edit'])) {
    $_editId = (int)$_GET['edit'];
    foreach ($_categories as $_cat) {
        if ((int)$_cat['id'] === $_editId) {
            $_editCategory = $_cat;
            break;
        }
    }
}
?>

<div class="page-header">
    <div class="page-header-left">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url('dashboard') ?>" class="breadcrumb-item"><i class="fas fa-home"></i></a>
            <a href="<?= url('expenses') ?>" class="breadcrumb-item">Expenses</a>
            <span class="breadcrumb-item active">Expense Categories</span>
        </nav>
        <h2 class="page-title"><i class="fas fa-tags"></i> Expense Categories</h2>
    </div>
    <div class="page-header-right">
        <a href="<?= url('expenses') ?>" class="btn btn-light">
            <i class="fas fa-arrow-left"></i> Back to Expenses
        </a>
    </div>
</div>

<div class="grid-2col">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-list"></i> Categories</h3>
        </div>
        <div class="card-body">
            <?php if (empty($_categories)): ?>
                <div class="empty-state-sm">
                    <i class="fas fa-tags"></i>
                    <p>No expense categories found. Create your first category.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_categories as $_cat): ?>
                                <tr class="<?= (($_editCategory['id'] ?? null) == $_cat['id']) ? 'table-active' : '' ?>">
                                    <td>
                                        <strong><?= htmlspecialchars($_cat['name'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong>
                                    </td>
                                    <td><?= htmlspecialchars($_cat['description'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>
                                        <?php if (($_cat['is_active'] ?? 1) == 1): ?>
                                            <span class="badge badge-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge badge-secondary">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="<?= url('expenses/categories?edit=' . (int)$_cat['id']) ?>" class="btn btn-sm btn-primary" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="<?= url('expenses/categories/delete/' . (int)$_cat['id']) ?>" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to <?= (($_cat['is_active'] ?? 1) == 1) ? 'deactivate' : 'delete' ?> this category?')">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-danger" title="<?= (($_cat['is_active'] ?? 1) == 1) ? 'Deactivate' : 'Delete' ?>">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas <?= $_editCategory ? 'fa-edit' : 'fa-plus-circle' ?>"></i>
                <?= $_editCategory ? 'Edit Category' : 'Add Category' ?>
            </h3>
        </div>
        <div class="card-body">
            <?php if ($_editCategory): ?>
                <form action="<?= url('expenses/categories/update/' . (int)$_editCategory['id']) ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label for="name" class="form-label">Category Name <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="e.g. Transport, Utilities, Salaries..." value="<?= htmlspecialchars($_editCategory['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>" required autofocus>
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">Description <span class="text-muted">(optional)</span></label>
                        <textarea id="description" name="description" class="form-control" rows="3" placeholder="Brief description of this category..."><?= htmlspecialchars($_editCategory['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>

                    <div class="form-actions">
                        <a href="<?= url('expenses/categories') ?>" class="btn btn-light">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Update Category
                        </button>
                    </div>
                </form>
            <?php else: ?>
                <form action="<?= url('expenses/categories/store') ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label for="name" class="form-label">Category Name <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" class="form-control" placeholder="e.g. Transport, Utilities, Salaries..." value="<?= htmlspecialchars(old('name'), ENT_QUOTES, 'UTF-8') ?>" required autofocus>
                    </div>

                    <div class="form-group">
                        <label for="description" class="form-label">Description <span class="text-muted">(optional)</span></label>
                        <textarea id="description" name="description" class="form-control" rows="3" placeholder="Brief description of this category..."><?= htmlspecialchars(old('description'), ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Save Category
                        </button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
