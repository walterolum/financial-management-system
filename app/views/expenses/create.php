<?php
/**
 * Add Expense View - LOMAM-MOT AIFMS
 *
 * Variables available:
 *   $categories (array - expense categories)
 */

$pageTitle = 'Add Expense';
$currentPage = 'expenses';
$_categories = $categories ?? [];
?>

<div class="page-header">
    <div class="page-header-left">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url('dashboard') ?>" class="breadcrumb-item"><i class="fas fa-home"></i></a>
            <a href="<?= url('expenses') ?>" class="breadcrumb-item">Expenses</a>
            <span class="breadcrumb-item active">Add Expense</span>
        </nav>
        <h2 class="page-title"><i class="fas fa-plus-circle"></i> Add Expense</h2>
    </div>
    <div class="page-header-right">
        <a href="<?= url('expenses') ?>" class="btn btn-light">
            <i class="fas fa-arrow-left"></i> Back to Expenses
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-money-bill"></i> New Expense</h3>
    </div>
    <div class="card-body">
        <form action="<?= url('expenses/store') ?>" method="POST" id="expenseForm" enctype="multipart/form-data" novalidate>
            <?= csrf_field() ?>

            <div class="form-row">
                <div class="form-group">
                    <label for="description" class="form-label">Expense Name <span class="text-danger">*</span></label>
                    <input type="text" id="description" name="description" class="form-control" placeholder="e.g. Office supplies, Fuel, Rent..." value="<?= htmlspecialchars(old('description'), ENT_QUOTES, 'UTF-8') ?>" required autofocus>
                </div>
                <div class="form-group">
                    <label for="expense_category_id" class="form-label">Category <span class="text-danger">*</span></label>
                    <select id="expense_category_id" name="expense_category_id" class="form-control" required>
                        <option value="">Select category...</option>
                        <?php foreach ($_categories as $_cat): ?>
                            <?php if (($_cat['is_active'] ?? 1) == 1): ?>
                                <option value="<?= (int)$_cat['id'] ?>" <?= old('expense_category_id') == (int)$_cat['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($_cat['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="amount" class="form-label">Amount (UGX) <span class="text-danger">*</span></label>
                    <div class="input-icon-wrapper">
                        <i class="fas fa-money-bill input-icon"></i>
                        <input type="number" id="amount" name="amount" class="form-control" placeholder="0.00" min="0.01" step="any" value="<?= htmlspecialchars(old('amount'), ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="date" class="form-label">Date <span class="text-danger">*</span></label>
                    <div class="input-icon-wrapper">
                        <i class="fas fa-calendar input-icon"></i>
                        <input type="date" id="date" name="date" class="form-control" value="<?= htmlspecialchars(old('date', date('Y-m-d')), ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="payment_method" class="form-label">Payment Method</label>
                    <select id="payment_method" name="payment_method" class="form-control">
                        <option value="cash" <?= old('payment_method') === 'cash' ? 'selected' : '' ?>>Cash</option>
                        <option value="mobile_money" <?= old('payment_method') === 'mobile_money' ? 'selected' : '' ?>>Mobile Money</option>
                        <option value="bank_transfer" <?= old('payment_method') === 'bank_transfer' ? 'selected' : '' ?>>Bank Transfer</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="receipt" class="form-label">Receipt <span class="text-muted">(optional)</span></label>
                    <input type="file" id="receipt" name="receipt" class="form-control" accept="image/*,.pdf">
                    <div class="input-hint">Upload receipt image or PDF</div>
                </div>
            </div>

            <div class="form-group">
                <label for="receipt_number" class="form-label">Receipt Number <span class="text-muted">(optional)</span></label>
                <input type="text" id="receipt_number" name="receipt_number" class="form-control" placeholder="External receipt reference number" value="<?= htmlspecialchars(old('receipt_number'), ENT_QUOTES, 'UTF-8') ?>">
            </div>

            <div class="form-group">
                <label for="notes" class="form-label">Description / Notes <span class="text-muted">(optional)</span></label>
                <textarea id="notes" name="notes" class="form-control" rows="3" placeholder="Additional details about this expense..."><?= htmlspecialchars(old('notes'), ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div class="form-actions">
                <a href="<?= url('expenses') ?>" class="btn btn-light">
                    <i class="fas fa-times"></i> Cancel
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Save Expense
                </button>
            </div>
        </form>
    </div>
</div>
