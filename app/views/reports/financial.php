<?php
$_pageTitle = 'Financial Report';
$_currentPage = 'reports';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold"><i class="fas fa-chart-line text-success me-2"></i>Financial Report</h4>
        <p class="text-muted mb-0">Revenue, expenses, and profit analysis</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= url('/reports/financial') ?>?date_from=<?= htmlspecialchars($dateFrom) ?>&date_to=<?= htmlspecialchars($dateTo) ?>&export=csv" class="btn btn-outline-success btn-sm">
            <i class="fas fa-file-csv me-1"></i> CSV
        </a>
        <button onclick="window.print();" class="btn btn-outline-success btn-sm">
            <i class="fas fa-print me-1"></i> Print
        </button>
    </div>
</div>

<!-- Date Filter -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="<?= url('/reports/financial') ?>" class="row g-3 align-items-end">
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
                <a href="<?= url('/reports/financial') ?>" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-xl-4 col-md-6">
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
                        <h4 class="fw-bold mb-0 text-success">UGX <?= number_format($revenue, 0) ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6">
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
                        <h4 class="fw-bold mb-0 text-danger">UGX <?= number_format($expenses, 0) ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="<?= $profit >= 0 ? 'bg-success' : 'bg-danger' ?> bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-sack-dollar <?= $profit >= 0 ? 'text-success' : 'text-danger' ?> fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted mb-1 small">Net Profit</p>
                        <h4 class="fw-bold mb-0 <?= $profit >= 0 ? 'text-success' : 'text-danger' ?>">UGX <?= number_format($profit, 0) ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Expense Breakdown Chart -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-bottom">
        <h6 class="fw-bold mb-0"><i class="fas fa-chart-pie text-success me-2"></i>Expense Breakdown</h6>
    </div>
    <div class="card-body">
        <canvas id="expenseChart" height="300"></canvas>
    </div>
</div>

<!-- Expense Details Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h6 class="fw-bold mb-0"><i class="fas fa-list text-success me-2"></i>Expense Details</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">#</th>
                        <th>Category</th>
                        <th class="text-end">Amount</th>
                        <th class="text-end">% of Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($expenseBreakdown)): ?>
                        <?php foreach ($expenseBreakdown as $index => $item): ?>
                            <?php $pct = $expenses > 0 ? (($item['amount'] ?? 0) / $expenses) * 100 : 0; ?>
                            <tr>
                                <td class="ps-3 text-muted"><?= $index + 1 ?></td>
                                <td class="fw-semibold">
                                    <?= htmlspecialchars(ucfirst(str_replace('_', ' ', $item['category'] ?? ''))) ?>
                                </td>
                                <td class="text-end">UGX <?= number_format($item['amount'] ?? 0, 0) ?></td>
                                <td class="text-end">
                                    <div class="d-flex align-items-center justify-content-end gap-2">
                                        <div class="progress flex-grow-1" style="max-width:100px;height:6px;">
                                            <div class="progress-bar bg-success" style="width:<?= number_format($pct, 0) ?>%"></div>
                                        </div>
                                        <span class="small"><?= number_format($pct, 1) ?>%</span>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">
                                <i class="fas fa-receipt fa-2x mb-2 d-block"></i>
                                No expense data available for the selected period.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
                <?php if (!empty($expenseBreakdown)): ?>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="2" class="ps-3 fw-bold">Total Expenses</td>
                            <td class="text-end fw-bold">UGX <?= number_format($expenses, 0) ?></td>
                            <td class="text-end fw-bold">100%</td>
                        </tr>
                    </tfoot>
                <?php endif; ?>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('expenseChart');
    if (ctx) {
        const labels = <?= json_encode(array_map(function($e) { return ucfirst(str_replace('_', ' ', $e['category'] ?? '')); }, $expenseBreakdown)) ?>;
        const data = <?= json_encode(array_map('intval', array_column($expenseBreakdown, 'amount'))) ?>;
        const colors = ['#198754', '#0d6efd', '#ffc107', '#dc3545', '#6f42c1', '#fd7e14', '#20c997', '#6c757d'];

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: colors.slice(0, data.length),
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { padding: 20 }
                    }
                }
            }
        });
    }
});
</script>


