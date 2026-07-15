<?php
$_pageTitle = 'Cash Flow';
$_currentPage = 'finance';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold"><i class="fas fa-money-bill-wave text-success me-2"></i>Cash Flow Statement</h4>
        <p class="text-muted mb-0">Money received and spent during the period</p>
    </div>
    <div>
        <button onclick="window.print();" class="btn btn-outline-success btn-sm">
            <i class="fas fa-print me-1"></i> Print
        </button>
    </div>
</div>

<!-- Date Filter -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="<?= url('/finance/cash-flow') ?>" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Date From</label>
                <input type="date" name="date_from" class="form-control" value="<?= htmlspecialchars($dateFrom) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Date To</label>
                <input type="date" name="date_to" class="form-control" value="<?= htmlspecialchars($dateTo) ?>">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-filter me-1"></i> Filter
                </button>
                <a href="<?= url('/finance/cash-flow') ?>" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Cash Flow Statement -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <!-- Header -->
        <div class="text-center mb-4 border-bottom pb-4">
            <h4 class="fw-bold text-success mb-1"><?= htmlspecialchars($settings['business_name'] ?? 'LOMAM-MOT Agro Inputs') ?></h4>
            <h5 class="fw-bold mt-3">Cash Flow Statement</h5>
            <p class="text-muted">Period: <?= htmlspecialchars(date('d M Y', strtotime($dateFrom))) ?> - <?= htmlspecialchars(date('d M Y', strtotime($dateTo))) ?></p>
        </div>

        <!-- Opening Balance -->
        <div class="card bg-success bg-opacity-10 border-0 mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-success">
                        <i class="fas fa-door-open me-2"></i>Opening Balance
                    </h6>
                    <h5 class="fw-bold mb-0 text-success">UGX <?= number_format($openingBalance, 0) ?></h5>
                </div>
            </div>
        </div>

        <!-- Cash Inflows -->
        <div class="mb-4">
            <h6 class="fw-bold text-success mb-3">
                <i class="fas fa-arrow-down me-2"></i>Cash Inflows
            </h6>
            <table class="table table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Source</th>
                        <th>Date</th>
                        <th class="text-end pe-3">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $totalInflow = 0; ?>
                    <?php if (!empty($inflows)): ?>
                        <?php foreach ($inflows as $inflow): ?>
                            <?php $totalInflow += ($inflow['amount'] ?? 0); ?>
                            <tr>
                                <td class="ps-3"><?= htmlspecialchars($inflow['description'] ?? $inflow['source'] ?? '') ?></td>
                                <td class="text-muted small"><?= htmlspecialchars(date('d M Y', strtotime($inflow['date'] ?? ''))) ?></td>
                                <td class="text-end pe-3 fw-bold text-success">+UGX <?= number_format($inflow['amount'] ?? 0, 0) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted py-3">No cash inflows recorded</td>
                        </tr>
                    <?php endif; ?>
                    <tr class="table-success bg-opacity-10">
                        <td colspan="2" class="ps-3 fw-bold">Total Cash Inflows</td>
                        <td class="text-end pe-3 fw-bold text-success">UGX <?= number_format($totalInflow, 0) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Cash Outflows -->
        <div class="mb-4">
            <h6 class="fw-bold text-danger mb-3">
                <i class="fas fa-arrow-up me-2"></i>Cash Outflows
            </h6>
            <table class="table table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Purpose</th>
                        <th>Date</th>
                        <th class="text-end pe-3">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $totalOutflow = 0; ?>
                    <?php if (!empty($outflows)): ?>
                        <?php foreach ($outflows as $outflow): ?>
                            <?php $totalOutflow += ($outflow['amount'] ?? 0); ?>
                            <tr>
                                <td class="ps-3"><?= htmlspecialchars($outflow['description'] ?? $outflow['purpose'] ?? '') ?></td>
                                <td class="text-muted small"><?= htmlspecialchars(date('d M Y', strtotime($outflow['date'] ?? ''))) ?></td>
                                <td class="text-end pe-3 fw-bold text-danger">-UGX <?= number_format($outflow['amount'] ?? 0, 0) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted py-3">No cash outflows recorded</td>
                        </tr>
                    <?php endif; ?>
                    <tr class="table-danger bg-opacity-10">
                        <td colspan="2" class="ps-3 fw-bold">Total Cash Outflows</td>
                        <td class="text-end pe-3 fw-bold text-danger">UGX <?= number_format($totalOutflow, 0) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Net Cash Flow -->
        <?php $netCashFlow = $totalInflow - $totalOutflow; ?>
        <div class="card <?= $netCashFlow >= 0 ? 'bg-primary' : 'bg-warning' ?> bg-opacity-10 border-0 mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0">
                        <i class="fas fa-calculator me-2"></i>Net Cash Flow
                    </h6>
                    <h5 class="fw-bold mb-0 <?= $netCashFlow >= 0 ? 'text-primary' : 'text-danger' ?>">
                        UGX <?= number_format($netCashFlow, 0) ?>
                    </h5>
                </div>
            </div>
        </div>

        <!-- Closing Balance -->
        <div class="card <?= $closingBalance >= 0 ? 'bg-success' : 'bg-danger' ?> bg-opacity-10 border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-success">
                        <i class="fas fa-door-closed me-2"></i>Closing Balance
                    </h6>
                    <h5 class="fw-bold mb-0 <?= $closingBalance >= 0 ? 'text-success' : 'text-danger' ?>">
                        UGX <?= number_format($closingBalance, 0) ?>
                    </h5>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .no-print { display: none !important; }
        .card { border: none !important; box-shadow: none !important; }
        body { background: white !important; }
    }
</style>


