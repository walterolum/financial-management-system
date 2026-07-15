<?php
$_pageTitle = 'Income Statement';
$_currentPage = 'finance';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold"><i class="fas fa-file-invoice text-success me-2"></i>Income Statement</h4>
        <p class="text-muted mb-0">Sales revenue minus costs and operating expenses</p>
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
        <form method="GET" action="<?= url('/finance/income-statement') ?>" class="row g-3 align-items-end">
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
                <a href="<?= url('/finance/income-statement') ?>" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Income Statement -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <!-- Header -->
        <div class="text-center mb-4 border-bottom pb-4">
            <h4 class="fw-bold text-success mb-1"><?= htmlspecialchars($settings['business_name'] ?? 'LOMAM-MOT Agro Inputs') ?></h4>
            <p class="text-muted mb-1"><?= htmlspecialchars($settings['address'] ?? '') ?></p>
            <h5 class="fw-bold mt-3">Income Statement</h5>
            <p class="text-muted">Period: <?= htmlspecialchars(date('d M Y', strtotime($dateFrom))) ?> - <?= htmlspecialchars(date('d M Y', strtotime($dateTo))) ?></p>
        </div>

        <!-- Revenue Breakdown -->
        <div class="mb-4">
            <h6 class="fw-bold text-success mb-3">
                <i class="fas fa-arrow-trend-up me-2"></i>Revenue
            </h6>
            <table class="table table-bordered mb-0">
                <tbody>
                    <?php $totalRevenue = 0; ?>
                    <?php if (!empty($revenue) && is_array($revenue)): ?>
                        <?php foreach ($revenue as $item): ?>
                            <?php $totalRevenue += ($item['amount'] ?? 0); ?>
                            <tr>
                                <td class="ps-3"><?= htmlspecialchars($item['description'] ?? $item['category'] ?? '') ?></td>
                                <td class="text-end pe-3">UGX <?= number_format($item['amount'] ?? 0, 0) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td class="ps-3">Sales Revenue</td>
                            <td class="text-end pe-3">UGX <?= number_format($revenue, 0) ?></td>
                        </tr>
                    <?php endif; ?>
                    <tr class="table-success bg-opacity-10">
                        <td class="ps-3 fw-bold">Total Revenue</td>
                        <td class="text-end pe-3 fw-bold">UGX <?= number_format($totalRevenue, 0) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Cost of Sales -->
        <div class="mb-4">
            <h6 class="fw-bold text-danger mb-3">
                <i class="fas fa-shopping-cart me-2"></i>Cost of Sales
            </h6>
            <table class="table table-bordered mb-0">
                <tbody>
                    <?php if (!empty($costOfSales) && is_array($costOfSales)): ?>
                        <?php $totalCost = 0; ?>
                        <?php foreach ($costOfSales as $item): ?>
                            <?php $totalCost += ($item['amount'] ?? 0); ?>
                            <tr>
                                <td class="ps-3"><?= htmlspecialchars($item['description'] ?? $item['category'] ?? '') ?></td>
                                <td class="text-end pe-3">(UGX <?= number_format($item['amount'] ?? 0, 0) ?>)</td>
                            </tr>
                        <?php endforeach; ?>
                        <tr class="table-danger bg-opacity-10">
                            <td class="ps-3 fw-bold">Total Cost of Sales</td>
                            <td class="text-end pe-3 fw-bold">(UGX <?= number_format($totalCost, 0) ?>)</td>
                        </tr>
                    <?php else: ?>
                        <tr>
                            <td class="ps-3">Cost of Goods Sold</td>
                            <td class="text-end pe-3">(UGX <?= number_format($costOfSales, 0) ?>)</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Gross Margin -->
        <div class="card bg-primary bg-opacity-10 border-0 mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-primary">
                        <i class="fas fa-calculator me-2"></i>Gross Margin
                    </h6>
                    <h5 class="fw-bold mb-0 text-primary">UGX <?= number_format($grossMargin, 0) ?></h5>
                </div>
            </div>
        </div>

        <!-- Operating Expenses -->
        <div class="mb-4">
            <h6 class="fw-bold text-danger mb-3">
                <i class="fas fa-receipt me-2"></i>Operating Expenses
            </h6>
            <table class="table table-bordered mb-0">
                <tbody>
                    <?php if (!empty($operatingExpenses) && is_array($operatingExpenses)): ?>
                        <?php foreach ($operatingExpenses as $item): ?>
                            <tr>
                                <td class="ps-3"><?= htmlspecialchars($item['description'] ?? $item['category'] ?? '') ?></td>
                                <td class="text-end pe-3">(UGX <?= number_format($item['amount'] ?? 0, 0) ?>)</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td class="ps-3">Operating Expenses</td>
                            <td class="text-end pe-3">(UGX <?= number_format((float)($operatingExpenses ?? 0), 0) ?>)</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Net Income -->
        <div class="card <?= $netIncome >= 0 ? 'bg-success' : 'bg-danger' ?> bg-opacity-10 border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 <?= $netIncome >= 0 ? 'text-success' : 'text-danger' ?>">
                        <i class="fas fa-sack-dollar me-2"></i>Net Income
                    </h5>
                    <h4 class="fw-bold mb-0 <?= $netIncome >= 0 ? 'text-success' : 'text-danger' ?>">
                        UGX <?= number_format($netIncome, 0) ?>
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


