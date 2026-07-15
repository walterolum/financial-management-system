<?php
$_pageTitle = 'Customer Outstanding Balances';
$_currentPage = 'finance';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold"><i class="fas fa-users text-success me-2"></i>Customer Outstanding Balances</h4>
        <p class="text-muted mb-0">Customers with outstanding balances</p>
    </div>
    <a href="<?= url('/customers') ?>" class="btn btn-outline-success btn-sm">
        <i class="fas fa-arrow-left me-1"></i> Back to Customers
    </a>
</div>

<!-- Summary Card -->
<div class="row g-3 mb-4">
    <div class="col-xl-4 col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-danger bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-user-clock text-danger fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted mb-1 small">Total Outstanding</p>
                        <h4 class="fw-bold mb-0 text-danger">UGX <?= number_format($totalDebtors, 0) ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-warning bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-users text-warning fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted mb-1 small">Customers with Debt</p>
                        <h4 class="fw-bold mb-0 text-warning"><?= count($debtors) ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6">
        <?php
        $avgDebt = count($debtors) > 0 ? $totalDebtors / count($debtors) : 0;
        ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-info bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-calculator text-info fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted mb-1 small">Average Debt</p>
                        <h4 class="fw-bold mb-0 text-info">UGX <?= number_format($avgDebt, 0) ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Debtors Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="fas fa-list text-success me-2"></i>Debtors List</h6>
        <a href="<?= url('/reports/debtors') ?>?export=csv" class="btn btn-sm btn-outline-success">
            <i class="fas fa-download me-1"></i> Export
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">#</th>
                        <th>Customer</th>
                        <th>Phone</th>
                        <th class="text-end">Total Purchases</th>
                        <th class="text-end">Total Paid</th>
                        <th class="text-end">Balance</th>
                        <th>Last Purchase</th>
                        <th class="text-center pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($debtors)): ?>
                        <?php foreach ($debtors as $index => $debtor): ?>
                            <tr>
                                <td class="ps-3 text-muted"><?= $index + 1 ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                                            <i class="fas fa-user text-success small"></i>
                                        </div>
                                        <span class="ms-2 fw-semibold"><?= htmlspecialchars($debtor['name'] ?? '') ?></span>
                                    </div>
                                </td>
                                <td class="text-muted"><?= htmlspecialchars($debtor['phone'] ?? '') ?></td>
                                <td class="text-end">UGX <?= number_format($debtor['total_purchases'] ?? 0, 0) ?></td>
                                <td class="text-end text-success">UGX <?= number_format($debtor['total_paid'] ?? 0, 0) ?></td>
                                <td class="text-end fw-bold text-danger">UGX <?= number_format($debtor['balance'] ?? 0, 0) ?></td>
                                <td class="text-muted small"><?= htmlspecialchars($debtor['last_purchase'] ?? 'N/A') ?></td>
                                <td class="text-center pe-3">
                                    <a href="<?= url('/customers/view/' . (int)($debtor['id'] ?? 0)) ?>" class="btn btn-sm btn-outline-success" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?= url('/sales/create') ?>?customer_id=<?= (int)($debtor['id'] ?? 0) ?>" class="btn btn-sm btn-outline-primary" title="New Sale">
                                        <i class="fas fa-cart-plus"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="fas fa-check-circle fa-2x mb-2 d-block text-success"></i>
                                No outstanding debts. All customers are up to date!
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <?php if (!empty($debtors)): ?>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="3" class="ps-3 fw-bold">Total</td>
                            <td class="text-end fw-bold">UGX <?= number_format(array_sum(array_column($debtors, 'total_purchases')), 0) ?></td>
                            <td class="text-end fw-bold text-success">UGX <?= number_format(array_sum(array_column($debtors, 'total_paid')), 0) ?></td>
                            <td class="text-end fw-bold text-danger">UGX <?= number_format($totalDebtors, 0) ?></td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>


