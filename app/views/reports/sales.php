<?php
$_pageTitle = 'Sales Report';
$_currentPage = 'reports';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold"><i class="fas fa-shopping-cart text-success me-2"></i>Sales Report</h4>
        <p class="text-muted mb-0">Daily sales breakdown, trends, and top performing days</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= url('/reports/sales') ?>?date_from=<?= htmlspecialchars($dateFrom) ?>&date_to=<?= htmlspecialchars($dateTo) ?>&export=csv" class="btn btn-outline-success btn-sm">
            <i class="fas fa-file-csv me-1"></i> CSV
        </a>
        <a href="<?= url('/reports/sales') ?>?date_from=<?= htmlspecialchars($dateFrom) ?>&date_to=<?= htmlspecialchars($dateTo) ?>&export=pdf" class="btn btn-outline-danger btn-sm">
            <i class="fas fa-file-pdf me-1"></i> PDF
        </a>
    </div>
</div>

<!-- Date Filter -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="<?= url('/reports/sales') ?>" class="row g-3 align-items-end">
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
                <a href="<?= url('/reports/sales') ?>" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-success bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-coins text-success fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted mb-1 small">Total Sales</p>
                        <h5 class="fw-bold mb-0"><?= $totalAmount ?></h5>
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
                            <i class="fas fa-calculator text-primary fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted mb-1 small">Average Sale</p>
                        <h5 class="fw-bold mb-0"><?= $averageSale ?></h5>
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
                        <div class="bg-info bg-opacity-10 rounded-3 p-3">
                            <i class="fas fa-receipt text-info fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted mb-1 small">Transactions</p>
                        <h5 class="fw-bold mb-0"><?= number_format($salesCount ?? 0) ?></h5>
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
                            <i class="fas fa-trophy text-warning fa-lg"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <p class="text-muted mb-1 small">Top Day</p>
                        <h5 class="fw-bold mb-0 small"><?php
                            $topDay = 'N/A';
                            if (!empty($dailySales)) {
                                $maxSales = 0;
                                foreach ($dailySales as $day => $dayData) {
                                    $dayTotal = is_array($dayData) ? ($dayData['total'] ?? 0) : $dayData;
                                    if ($dayTotal > $maxSales) {
                                        $maxSales = $dayTotal;
                                        $topDay = $day;
                                    }
                                }
                            }
                            echo htmlspecialchars($topDay);
                        ?></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-bottom">
        <h6 class="fw-bold mb-0"><i class="fas fa-chart-area text-success me-2"></i>Sales Trend</h6>
    </div>
    <div class="card-body">
        <canvas id="salesChart" height="300"></canvas>
    </div>
</div>

<!-- Daily Sales Table -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h6 class="fw-bold mb-0"><i class="fas fa-calendar text-success me-2"></i>Daily Sales</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Date</th>
                        <th>Transactions</th>
                        <th class="text-end">Cash Sales</th>
                        <th class="text-end">Credit Sales</th>
                        <th class="text-end">Total Sales</th>
                        <th class="text-end pe-3">Avg. Sale</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($dailySales)): ?>
                        <?php foreach ($dailySales as $date => $day): ?>
                            <?php
                            $dayTotal = is_array($day) ? ($day['total'] ?? 0) : $day;
                            $dayCount = is_array($day) ? ($day['count'] ?? 0) : 0;
                            $dayAvg = $dayCount > 0 ? $dayTotal / $dayCount : 0;
                            ?>
                            <tr>
                                <td class="ps-3 fw-semibold"><?= htmlspecialchars($date) ?></td>
                                <td><?= (int)$dayCount ?></td>
                                <td class="text-end text-muted">-</td>
                                <td class="text-end text-muted">-</td>
                                <td class="text-end fw-bold">UGX <?= number_format($dayTotal, 0) ?></td>
                                <td class="text-end pe-3 text-muted">UGX <?= number_format($dayAvg, 0) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="fas fa-chart-bar fa-2x mb-2 d-block"></i>
                                No sales data available for the selected period.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('salesChart');
    if (ctx) {
        const dailySales = <?= json_encode($dailySales) ?>;
        const labels = Object.keys(dailySales);
        const values = labels.map(function(d) {
            const day = dailySales[d];
            return typeof day === 'object' ? (day.total || 0) : day;
        });

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Daily Sales (UGX)',
                    data: values,
                    borderColor: '#198754',
                    backgroundColor: 'rgba(25, 135, 84, 0.1)',
                    fill: true,
                    tension: 0.3,
                    pointBackgroundColor: '#198754'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'UGX ' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>


