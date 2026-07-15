<?php
/**
 * Expense List View - LOMAM-MOT AIFMS
 *
 * Variables available:
 *   $expenses (array), $categories (array), $currentPage (int),
 *   $totalPages (int), $totalExpenses (int), $totalAmount (string - formatted),
 *   $dateFrom (string), $dateTo (string), $categoryId (int), $search (string)
 */

$pageTitle = 'Expense Management';
$currentPage = 'expenses';
$_search = $search ?? '';
$_dateFrom = $dateFrom ?? '';
$_dateTo = $dateTo ?? '';
$_categoryId = $categoryId ?? 0;
$_categories = $categories ?? [];
$_expenses = $expenses ?? [];
$_totalExpenses = $totalExpenses ?? 0;
$_totalAmount = $totalAmount ?? Helper::formatMoney(0);

$_monthStart = date('Y-m-01');
$_monthEnd = date('Y-m-t');
$_monthAmount = 0;
$_avgMonthly = 0;
// Calculate current month total from all expenses
foreach ($_expenses as $_exp) {
    $_expDate = substr($_exp['created_at'] ?? $_exp['date'] ?? '', 0, 10);
    if ($_expDate >= $_monthStart && $_expDate <= $_monthEnd) {
        $_monthAmount += (float)($_exp['amount'] ?? 0);
    }
}
$_avgMonthlyFormatted = $_totalExpenses > 0
    ? Helper::formatMoney((float)preg_replace('/[^0-9.]/', '', $_totalAmount) / max(1, (int)ceil((time() - strtotime('-12 months')) / (30 * 86400))))
    : Helper::formatMoney(0);
?>

<div class="page-header">
    <div class="page-header-left">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url('dashboard') ?>" class="breadcrumb-item"><i class="fas fa-home"></i></a>
            <span class="breadcrumb-item active">Expense Management</span>
        </nav>
        <h2 class="page-title"><i class="fas fa-money-bill"></i> Expense Management</h2>
    </div>
    <div class="page-header-right">
        <a href="<?= url('expenses/categories') ?>" class="btn btn-light">
            <i class="fas fa-cog"></i> Manage Categories
        </a>
        <a href="<?= url('expenses/create') ?>" class="btn btn-success">
            <i class="fas fa-plus"></i> Add Expense
        </a>
    </div>
</div>

<div class="stats-row">
    <div class="stat-card">
        <div class="stat-icon" style="background-color:#dc3545;"><i class="fas fa-money-bill"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= htmlspecialchars($_totalAmount, ENT_QUOTES, 'UTF-8') ?></div>
            <div class="stat-label">Total Expenses</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background-color:#ffc107;"><i class="fas fa-calendar-month"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= htmlspecialchars(Helper::formatMoney($_monthAmount), ENT_QUOTES, 'UTF-8') ?></div>
            <div class="stat-label">This Month</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background-color:#6c757d;"><i class="fas fa-chart-line"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= htmlspecialchars($_avgMonthlyFormatted, ENT_QUOTES, 'UTF-8') ?></div>
            <div class="stat-label">Average Monthly</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-header-left">
            <h3 class="card-title">Expenses</h3>
        </div>
        <div class="card-header-right">
            <form action="<?= url('expenses') ?>" method="GET" class="filter-form-inline">
                <select name="category_id" class="form-control form-control-sm">
                    <option value="">All Categories</option>
                    <?php foreach ($_categories as $_cat): ?>
                        <option value="<?= (int)$_cat['id'] ?>" <?= $_categoryId == (int)$_cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($_cat['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="date" name="date_from" class="form-control form-control-sm" placeholder="From" value="<?= htmlspecialchars($_dateFrom, ENT_QUOTES, 'UTF-8') ?>">
                <input type="date" name="date_to" class="form-control form-control-sm" placeholder="To" value="<?= htmlspecialchars($_dateTo, ENT_QUOTES, 'UTF-8') ?>">
                <div class="input-icon-wrapper input-icon-wrapper-sm">
                    <i class="fas fa-search input-icon"></i>
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Search..." value="<?= htmlspecialchars($_search, ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <?php if ($_search || $_dateFrom || $_dateTo || $_categoryId): ?>
                    <a href="<?= url('expenses') ?>" class="btn btn-sm btn-light"><i class="fas fa-times"></i></a>
                <?php endif; ?>
                <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-filter"></i> Filter</button>
            </form>
        </div>
    </div>
    <div class="card-body">
        <?php if (empty($_expenses)): ?>
            <div class="empty-state">
                <i class="fas fa-money-bill"></i>
                <h4>No expenses found</h4>
                <p>Start recording your business expenses.</p>
                <a href="<?= url('expenses/create') ?>" class="btn btn-success">
                    <i class="fas fa-plus"></i> Add Expense
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Payment Method</th>
                            <th>Entered By</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_expenses as $_exp): ?>
                            <tr>
                                <td>
                                    <div class="expense-name">
                                        <strong><?= htmlspecialchars($_exp['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></strong>
                                        <?php if (!empty($_exp['reference'])): ?>
                                            <small class="text-muted">#<?= htmlspecialchars($_exp['reference'], ENT_QUOTES, 'UTF-8') ?></small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-info">
                                        <?= htmlspecialchars($_exp['category_name'] ?? 'Uncategorized', ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                                <td class="font-semibold">
                                    <?= htmlspecialchars(Helper::formatMoney((float)($_exp['amount'] ?? 0)), ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td><?= htmlspecialchars(Helper::formatDate($_exp['date'] ?? $_exp['created_at'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $_exp['payment_method'] ?? '')), ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?php
                                    $_author = trim(($_exp['first_name'] ?? '') . ' ' . ($_exp['last_name'] ?? ''));
                                    echo htmlspecialchars($_author !== '' ? $_author : '-', ENT_QUOTES, 'UTF-8');
                                    ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="<?= url('expenses/edit/' . (int)$_exp['id']) ?>" class="btn btn-sm btn-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="<?= url('expenses/delete/' . (int)$_exp['id']) ?>" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this expense?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-sm btn-danger" title="Delete">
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

            <?php if ($totalPages > 1): ?>
                <div class="pagination-wrapper">
                    <div class="pagination-info">
                        Showing page <?= (int)$currentPage ?> of <?= (int)$totalPages ?> (<?= (int)$_totalExpenses ?> total)
                    </div>
                    <nav class="pagination" aria-label="Page navigation">
                        <?php
                        $_queryString = '';
                        if ($_search) $_queryString .= '&search=' . urlencode($_search);
                        if ($_dateFrom) $_queryString .= '&date_from=' . urlencode($_dateFrom);
                        if ($_dateTo) $_queryString .= '&date_to=' . urlencode($_dateTo);
                        if ($_categoryId) $_queryString .= '&category_id=' . (int)$_categoryId;
                        ?>

                        <?php if ($currentPage > 1): ?>
                            <a href="<?= url('expenses?page=' . ($currentPage - 1) . $_queryString) ?>" class="page-link">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        <?php endif; ?>

                        <?php
                        $_startPage = max(1, $currentPage - 2);
                        $_endPage = min($totalPages, $currentPage + 2);
                        if ($_startPage > 1): ?>
                            <a href="<?= url('expenses?page=1' . $_queryString) ?>" class="page-link">1</a>
                            <?php if ($_startPage > 2): ?>
                                <span class="page-link disabled">...</span>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php for ($_p = $_startPage; $_p <= $_endPage; $_p++): ?>
                            <a href="<?= url('expenses?page=' . $_p . $_queryString) ?>" class="page-link <?= $_p === $currentPage ? 'active' : '' ?>">
                                <?= (int)$_p ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($_endPage < $totalPages): ?>
                            <?php if ($_endPage < $totalPages - 1): ?>
                                <span class="page-link disabled">...</span>
                            <?php endif; ?>
                            <a href="<?= url('expenses?page=' . $totalPages . $_queryString) ?>" class="page-link"><?= (int)$totalPages ?></a>
                        <?php endif; ?>

                        <?php if ($currentPage < $totalPages): ?>
                            <a href="<?= url('expenses?page=' . ($currentPage + 1) . $_queryString) ?>" class="page-link">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        <?php endif; ?>
                    </nav>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
