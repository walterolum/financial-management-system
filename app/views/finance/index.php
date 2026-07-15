<?php
$_pageTitle = 'Finance';
$_currentPage = 'finance';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold"><i class="fas fa-chart-line text-success me-2"></i>Financial Management</h4>
        <p class="text-muted mb-0">Overview of your financial position</p>
    </div>
    <div>
        <a href="<?= url('/finance/profit-loss') ?>" class="btn btn-outline-success btn-sm">
            <i class="fas fa-file-invoice-dollar me-1"></i> P&L Statement
        </a>
        <a href="<?= url('/finance/cash-flow') ?>" class="btn btn-outline-success btn-sm">
            <i class="fas fa-money-bill-wave me-1"></i> Cash Flow
        </a>
    </div>
</div>

<!-- Stats Row 1 -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-success bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-arrow-trend-up text-success fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted mb-1 small">Total Revenue</p>
                        <h5 class="fw-bold mb-0">UGX <?= number_format($totalRevenue, 0) ?></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-danger bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-arrow-trend-down text-danger fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted mb-1 small">Total Expenses</p>
                        <h5 class="fw-bold mb-0">UGX <?= number_format($totalExpenses, 0) ?></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-coins text-primary fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted mb-1 small">Gross Profit</p>
                        <h5 class="fw-bold mb-0">UGX <?= number_format($grossProfit, 0) ?></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="<?= $netProfit >= 0 ? 'bg-success' : 'bg-danger' ?> bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-sack-dollar <?= $netProfit >= 0 ? 'text-success' : 'text-danger' ?> fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted mb-1 small">Net Profit</p>
                        <h5 class="fw-bold mb-0 <?= $netProfit >= 0 ? 'text-success' : 'text-danger' ?>">UGX <?= number_format($netProfit, 0) ?></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Row 2 -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-info bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-wallet text-info fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted mb-1 small">Cash in Hand</p>
                        <h5 class="fw-bold mb-0">UGX <?= number_format($cashInHand, 0) ?></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-user-clock text-warning fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted mb-1 small">Customer Outstanding Balances</p>
                        <h5 class="fw-bold mb-0">UGX <?= number_format($totalDebts, 0) ?></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-orange bg-opacity-10 rounded-3 p-3" style="background-color: rgba(255,140,0,0.1) !important;">
                            <i class="fas fa-handshake text-warning fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted mb-1 small">Supplier Owed</p>
                        <h5 class="fw-bold mb-0">UGX <?= number_format($totalCreditors, 0) ?></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <?php $netCash = $cashInHand - $totalDebts + $totalCreditors; ?>
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="<?= $netCash >= 0 ? 'bg-success' : 'bg-danger' ?> bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-balance-scale <?= $netCash >= 0 ? 'text-success' : 'text-danger' ?> fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted mb-1 small">Net Cash Position</p>
                        <h5 class="fw-bold mb-0 <?= $netCash >= 0 ? 'text-success' : 'text-danger' ?>">UGX <?= number_format($netCash, 0) ?></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Links -->
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body py-3">
                <h6 class="fw-bold mb-3"><i class="fas fa-bolt text-success me-2"></i>Quick Links</h6>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= url('/finance/profit-loss') ?>" class="btn btn-outline-success btn-sm">
                        <i class="fas fa-chart-pie me-1"></i> Profit & Loss
                    </a>
                    <a href="<?= url('/finance/cash-flow') ?>" class="btn btn-outline-success btn-sm">
                        <i class="fas fa-money-bill-transfer me-1"></i> Cash Flow
                    </a>
                    <a href="<?= url('/finance/debtors') ?>" class="btn btn-outline-success btn-sm">
                        <i class="fas fa-users me-1"></i> Debtors
                    </a>
                    <a href="<?= url('/finance/creditors') ?>" class="btn btn-outline-success btn-sm">
                        <i class="fas fa-truck me-1"></i> Creditors
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Transactions -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="fas fa-receipt text-success me-2"></i>Recent Transactions</h6>
        <a href="<?= url('/reports/sales') ?>" class="btn btn-sm btn-outline-success">View All</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Date</th>
                        <th>Description</th>
                        <th>Category</th>
                        <th class="text-end">Debit</th>
                        <th class="text-end">Credit</th>
                        <th class="text-end pe-3">Balance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($recentTransactions)): ?>
                        <?php foreach ($recentTransactions as $txn): ?>
                            <tr>
                                <td class="ps-3 text-muted small"><?= htmlspecialchars(date('d M Y', strtotime($txn['date'] ?? $txn['created_at'] ?? ''))) ?></td>
                                <td>
                                    <span class="fw-semibold"><?= htmlspecialchars($txn['description'] ?? '') ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-success bg-opacity-10 text-success">
                                        <?= htmlspecialchars($txn['category'] ?? '') ?>
                                    </span>
                                </td>
                                <td class="text-end text-danger">
                                    <?= ($txn['type'] ?? '') === 'expense' || ($txn['type'] ?? '') === 'debit' ? 'UGX ' . number_format($txn['amount'] ?? 0, 0) : '-' ?>
                                </td>
                                <td class="text-end text-success">
                                    <?= ($txn['type'] ?? '') === 'income' || ($txn['type'] ?? '') === 'credit' ? 'UGX ' . number_format($txn['amount'] ?? 0, 0) : '-' ?>
                                </td>
                                <td class="text-end pe-3 fw-semibold">UGX <?= number_format($txn['balance'] ?? 0, 0) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="fas fa-receipt fa-2x mb-2 d-block"></i>
                                No recent transactions found.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
