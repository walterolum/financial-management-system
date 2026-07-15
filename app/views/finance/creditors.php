<?php
$_pageTitle = 'Supplier Outstanding Balances';
$_currentPage = 'finance';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold"><i class="fas fa-truck text-success me-2"></i>Supplier Outstanding Balances</h4>
        <p class="text-muted mb-0">Suppliers with outstanding balances</p>
    </div>
    <a href="<?= url('/suppliers') ?>" class="btn btn-outline-success btn-sm">
        <i class="fas fa-arrow-left me-1"></i> Back to Suppliers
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
                            <i class="fas fa-handshake text-danger fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted mb-1 small">Total Owed to Suppliers</p>
                        <h4 class="fw-bold mb-0 text-danger">UGX <?= number_format($totalCreditors, 0) ?></h4>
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
                            <i class="fas fa-truck text-warning fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted mb-1 small">Total Creditors</p>
                        <h4 class="fw-bold mb-0 text-warning"><?= count($creditors) ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6">
        <?php
        $avgOwed = count($creditors) > 0 ? $totalCreditors / count($creditors) : 0;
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
                        <p class="text-muted mb-1 small">Average Owed</p>
                        <h4 class="fw-bold mb-0 text-info">UGX <?= number_format($avgOwed, 0) ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Creditors Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="fas fa-list text-success me-2"></i>Creditors List</h6>
        <a href="<?= url('/reports/creditors') ?>?export=csv" class="btn btn-sm btn-outline-success">
            <i class="fas fa-download me-1"></i> Export
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">#</th>
                        <th>Supplier</th>
                        <th>Phone</th>
                        <th>Products</th>
                        <th class="text-end">Total Purchases</th>
                        <th class="text-end">Total Paid</th>
                        <th class="text-end">Balance</th>
                        <th class="text-center pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($creditors)): ?>
                        <?php foreach ($creditors as $index => $creditor): ?>
                            <tr>
                                <td class="ps-3 text-muted"><?= $index + 1 ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                                            <i class="fas fa-building text-warning small"></i>
                                        </div>
                                        <span class="ms-2 fw-semibold"><?= htmlspecialchars($creditor['name'] ?? '') ?></span>
                                    </div>
                                </td>
                                <td class="text-muted"><?= htmlspecialchars($creditor['phone'] ?? '') ?></td>
                                <td>
                                    <?php
                                    $products = $creditor['products'] ?? '';
                                    if (is_array($products)) {
                                        $products = implode(', ', $products);
                                    }
                                    ?>
                                    <span class="text-muted small"><?= htmlspecialchars($products) ?></span>
                                </td>
                                <td class="text-end">UGX <?= number_format($creditor['total_purchases'] ?? 0, 0) ?></td>
                                <td class="text-end text-success">UGX <?= number_format($creditor['total_paid'] ?? 0, 0) ?></td>
                                <td class="text-end fw-bold text-danger">UGX <?= number_format($creditor['balance'] ?? 0, 0) ?></td>
                                <td class="text-center pe-3">
                                    <a href="<?= url('/suppliers/view/' . (int)($creditor['id'] ?? 0)) ?>" class="btn btn-sm btn-outline-success" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?= url('/purchases/create') ?>?supplier_id=<?= (int)($creditor['id'] ?? 0) ?>" class="btn btn-sm btn-outline-primary" title="New Purchase">
                                        <i class="fas fa-cart-plus"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="fas fa-check-circle fa-2x mb-2 d-block text-success"></i>
                                No outstanding balances. All suppliers are up to date!
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <?php if (!empty($creditors)): ?>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="4" class="ps-3 fw-bold">Total</td>
                            <td class="text-end fw-bold">UGX <?= number_format(array_sum(array_column($creditors, 'total_purchases')), 0) ?></td>
                            <td class="text-end fw-bold text-success">UGX <?= number_format(array_sum(array_column($creditors, 'total_paid')), 0) ?></td>
                            <td class="text-end fw-bold text-danger">UGX <?= number_format($totalCreditors, 0) ?></td>
                            <td></td>
                        </tr>
                    </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>


