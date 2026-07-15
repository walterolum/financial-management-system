<?php
$_pageTitle = 'Profit & Loss';
$_currentPage = 'finance';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold"><i class="fas fa-chart-pie text-success me-2"></i>Profit & Loss Statement</h4>
        <p class="text-muted mb-0">See how much money your business made or lost</p>
    </div>
    <div>
        <button onclick="window.print();" class="btn btn-outline-success btn-sm">
            <i class="fas fa-print me-1"></i> Print
        </button>
        <a href="<?= url('/finance/profit-loss') ?>?date_from=<?= htmlspecialchars($dateFrom) ?>&date_to=<?= htmlspecialchars($dateTo) ?>&export=pdf" class="btn btn-outline-danger btn-sm">
            <i class="fas fa-file-pdf me-1"></i> Export PDF
        </a>
    </div>
</div>

<!-- Date Filter -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="<?= url('/finance/profit-loss') ?>" class="row g-3 align-items-end">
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
                <a href="<?= url('/finance/profit-loss') ?>" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- P&L Statement -->
<div class="card border-0 shadow-sm" id="printArea">
    <div class="card-body p-4">
        <!-- Business Header -->
        <div class="text-center mb-4 border-bottom pb-4">
            <h4 class="fw-bold text-success mb-1"><?= htmlspecialchars($settings['business_name'] ?? 'LOMAM-MOT Agro Inputs') ?></h4>
            <p class="text-muted mb-1"><?= htmlspecialchars($settings['address'] ?? '') ?></p>
            <p class="text-muted mb-1">Tel: <?= htmlspecialchars($settings['phone'] ?? '') ?></p>
            <h5 class="fw-bold mt-3">Profit & Loss Statement</h5>
            <p class="text-muted">Period: <?= htmlspecialchars(date('d M Y', strtotime($dateFrom))) ?> - <?= htmlspecialchars(date('d M Y', strtotime($dateTo))) ?></p>
        </div>

        <!-- Income Section -->
        <div class="mb-4">
            <h6 class="fw-bold text-success mb-3">
                <i class="fas fa-arrow-trend-up me-2"></i>Income
            </h6>
            <table class="table table-bordered mb-0">
                <tbody>
                    <tr>
                        <td class="ps-3">Sales Revenue</td>
                        <td class="text-end pe-3 fw-bold">UGX <?= number_format($salesRevenue, 0) ?></td>
                    </tr>
                    <tr>
                        <td class="ps-3">Cost of Goods Sold</td>
                        <td class="text-end pe-3 text-danger">(UGX <?= number_format($costOfGoods, 0) ?>)</td>
                    </tr>
                    <tr class="table-success bg-opacity-10">
                        <td class="ps-3 fw-bold">Gross Profit</td>
                        <td class="text-end pe-3 fw-bold">UGX <?= number_format($grossProfit, 0) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Expenses Section -->
        <div class="mb-4">
            <h6 class="fw-bold text-danger mb-3">
                <i class="fas fa-arrow-trend-down me-2"></i>Expenses
            </h6>
            <table class="table table-bordered mb-0">
                <tbody>
                    <?php if (!empty($expenseBreakdown)): ?>
                        <?php foreach ($expenseBreakdown as $item): ?>
                            <tr>
                                <td class="ps-3"><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $item['category'] ?? $item['category_name'] ?? ''))) ?></td>
                                <td class="text-end pe-3">(UGX <?= number_format($item['amount'] ?? $item['total_amount'] ?? 0, 0) ?>)</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td class="ps-3">No expenses recorded</td>
                            <td class="text-end pe-3">(UGX 0)</td>
                        </tr>
                    <?php endif; ?>
                    <tr class="table-danger bg-opacity-10">
                        <td class="ps-3 fw-bold">Total Expenses</td>
                        <td class="text-end pe-3 fw-bold">(UGX <?= number_format($totalExpenses, 0) ?>)</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Net Profit -->
        <div class="card <?= $netProfit >= 0 ? 'bg-success' : 'bg-danger' ?> bg-opacity-10 border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 <?= $netProfit >= 0 ? 'text-success' : 'text-danger' ?>">
                        <i class="fas fa-sack-dollar me-2"></i>Net Profit / (Loss)
                    </h5>
                    <h4 class="fw-bold mb-0 <?= $netProfit >= 0 ? 'text-success' : 'text-danger' ?>">
                        UGX <?= number_format($netProfit, 0) ?>
                    </h4>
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


