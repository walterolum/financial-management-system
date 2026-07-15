<?php
/**
 * Customer List View - LOMAM-MOT AIFMS
 *
 * Variables available:
 *   $customers (array), $currentPage (int), $totalPages (int),
 *   $totalCustomers (int), $search (string)
 */

$pageTitle = 'Customers';
$currentPage = 'customers';
$_search = $search ?? '';
$_totalCustomers = $totalCustomers ?? 0;
$_customers = $customers ?? [];

$_totalDebtors = 0;
$_totalOutstanding = 0;
foreach ($_customers as $_c) {
    if (($_c['balance'] ?? 0) > 0) {
        $_totalDebtors++;
        $_totalOutstanding += (float)($_c['balance'] ?? 0);
    }
}
?>

<div class="page-header">
    <div class="page-header-left">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url('dashboard') ?>" class="breadcrumb-item"><i class="fas fa-home"></i></a>
            <span class="breadcrumb-item active">Customers</span>
        </nav>
        <h2 class="page-title"><i class="fas fa-users"></i> Customers</h2>
    </div>
    <div class="page-header-right">
        <a href="<?= url('customers/create') ?>" class="btn btn-success">
            <i class="fas fa-plus"></i> Add Customer
        </a>
    </div>
</div>

<div class="stats-row">
    <div class="stat-card">
        <div class="stat-icon" style="background-color:#2d7a3a;"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= (int)$_totalCustomers ?></div>
            <div class="stat-label">Total Customers</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background-color:#dc3545;"><i class="fas fa-user-clock"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= (int)$_totalDebtors ?></div>
            <div class="stat-label">Customers with Debt</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background-color:#ffc107;"><i class="fas fa-money-bill-wave"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= htmlspecialchars(Helper::formatMoney($_totalOutstanding), ENT_QUOTES, 'UTF-8') ?></div>
            <div class="stat-label">Outstanding Balance</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-header-left">
            <h3 class="card-title">Customer List</h3>
        </div>
        <div class="card-header-right">
            <form action="<?= url('customers') ?>" method="GET" class="search-form-inline">
                <div class="input-icon-wrapper">
                    <i class="fas fa-search input-icon"></i>
                    <input type="text" name="search" class="form-control" placeholder="Search customers..." value="<?= htmlspecialchars($_search, ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <?php if ($_search): ?>
                    <a href="<?= url('customers') ?>" class="btn btn-sm btn-light"><i class="fas fa-times"></i> Clear</a>
                <?php endif; ?>
                <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-search"></i> Search</button>
            </form>
        </div>
    </div>
    <div class="card-body">
        <?php if (empty($_customers)): ?>
            <div class="empty-state">
                <i class="fas fa-users"></i>
                <h4>No customers found</h4>
                <p>Get started by adding your first customer.</p>
                <a href="<?= url('customers/create') ?>" class="btn btn-success">
                    <i class="fas fa-plus"></i> Add Customer
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Outstanding Balance</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_customers as $_cust): ?>
                            <?php $_balance = (float)($_cust['balance'] ?? 0); ?>
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div class="user-cell-avatar" style="background-color:#2d7a3a;">
                                            <?= htmlspecialchars(strtoupper(substr($_cust['name'] ?? 'C', 0, 1)), ENT_QUOTES, 'UTF-8') ?>
                                        </div>
                                        <a href="<?= url('customers/' . (int)$_cust['id']) ?>" class="user-cell-name">
                                            <?= htmlspecialchars($_cust['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                        </a>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($_cust['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($_cust['email'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?php if ($_balance > 0): ?>
                                        <span class="badge badge-danger">
                                            <?= htmlspecialchars(Helper::formatMoney($_balance), ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-success">
                                            <?= htmlspecialchars(Helper::formatMoney(0), ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (($_cust['is_active'] ?? 1) == 1): ?>
                                        <span class="badge badge-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge badge-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="<?= url('customers/' . (int)$_cust['id']) ?>" class="btn btn-sm btn-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?= url('customers/edit/' . (int)$_cust['id']) ?>" class="btn btn-sm btn-primary" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <?php if ($_balance <= 0): ?>
                                            <form action="<?= url('customers/delete/' . (int)$_cust['id']) ?>" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to deactivate this customer?')">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-danger" title="Deactivate">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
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
                        Showing page <?= (int)$currentPage ?> of <?= (int)$totalPages ?> (<?= (int)$totalCustomers ?> total)
                    </div>
                    <nav class="pagination" aria-label="Page navigation">
                        <?php if ($currentPage > 1): ?>
                            <a href="<?= url('customers?page=' . ($currentPage - 1) . ($_search ? '&search=' . urlencode($_search) : '')) ?>" class="page-link">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        <?php endif; ?>

                        <?php
                        $_startPage = max(1, $currentPage - 2);
                        $_endPage = min($totalPages, $currentPage + 2);
                        if ($_startPage > 1): ?>
                            <a href="<?= url('customers?page=1' . ($_search ? '&search=' . urlencode($_search) : '')) ?>" class="page-link">1</a>
                            <?php if ($_startPage > 2): ?>
                                <span class="page-link disabled">...</span>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php for ($_p = $_startPage; $_p <= $_endPage; $_p++): ?>
                            <a href="<?= url('customers?page=' . $_p . ($_search ? '&search=' . urlencode($_search) : '')) ?>" class="page-link <?= $_p === $currentPage ? 'active' : '' ?>">
                                <?= (int)$_p ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($_endPage < $totalPages): ?>
                            <?php if ($_endPage < $totalPages - 1): ?>
                                <span class="page-link disabled">...</span>
                            <?php endif; ?>
                            <a href="<?= url('customers?page=' . $totalPages . ($_search ? '&search=' . urlencode($_search) : '')) ?>" class="page-link"><?= (int)$totalPages ?></a>
                        <?php endif; ?>

                        <?php if ($currentPage < $totalPages): ?>
                            <a href="<?= url('customers?page=' . ($currentPage + 1) . ($_search ? '&search=' . urlencode($_search) : '')) ?>" class="page-link">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        <?php endif; ?>
                    </nav>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
