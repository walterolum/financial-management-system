<?php
$_pageTitle = 'Sales Performance';
$_currentPage = 'sales-performance';
$_period = $period ?? 'today';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold"><i class="fas fa-trophy text-success me-2"></i>Sales Performance</h4>
        <p class="text-muted mb-0">Monitor attendant performance and sales metrics</p>
    </div>
    <div class="d-flex gap-2">
        <a href="?period=today" class="btn btn-sm <?= $_period === 'today' ? 'btn-success' : 'btn-outline-success' ?>">Today</a>
        <a href="?period=week" class="btn btn-sm <?= $_period === 'week' ? 'btn-success' : 'btn-outline-success' ?>">This Week</a>
        <a href="?period=month" class="btn btn-sm <?= $_period === 'month' ? 'btn-success' : 'btn-outline-success' ?>">This Month</a>
        <a href="?period=year" class="btn btn-sm <?= $_period === 'year' ? 'btn-success' : 'btn-outline-success' ?>">This Year</a>
    </div>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-success bg-opacity-10">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="fw-bold text-success mb-0"><?= number_format($summary['total_transactions'] ?? 0) ?></h3>
                        <p class="text-muted mb-0 small">Total Transactions</p>
                    </div>
                    <div class="bg-success bg-opacity-25 rounded-circle p-3">
                        <i class="fas fa-receipt text-success fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-primary bg-opacity-10">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="fw-bold text-primary mb-0">UGX <?= number_format((float)($summary['total_revenue'] ?? 0), 0) ?></h3>
                        <p class="text-muted mb-0 small">Total Revenue</p>
                    </div>
                    <div class="bg-primary bg-opacity-25 rounded-circle p-3">
                        <i class="fas fa-coins text-primary fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-info bg-opacity-10">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="fw-bold text-info mb-0"><?= number_format($summary['active_attendants'] ?? 0) ?></h3>
                        <p class="text-muted mb-0 small">Active Attendants</p>
                    </div>
                    <div class="bg-info bg-opacity-25 rounded-circle p-3">
                        <i class="fas fa-user-tie text-info fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Attendant Performance Table -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-bottom">
        <h6 class="fw-bold mb-0"><i class="fas fa-user-tie text-success me-2"></i>Performance by Attendant</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">#</th>
                        <th>Attendant</th>
                        <th>Emp. #</th>
                        <th>Transactions</th>
                        <th>Revenue</th>
                        <th>Collected</th>
                        <th>Avg. Sale</th>
                        <th>Customers</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($attendantStats)): ?>
                        <?php foreach ($attendantStats as $index => $att): ?>
                            <tr>
                                <td class="ps-3 text-muted"><?= $index + 1 ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2" style="width:35px;height:35px;">
                                            <i class="fas fa-user text-success"></i>
                                        </div>
                                        <span class="fw-semibold"><?= htmlspecialchars($att['full_name']) ?></span>
                                    </div>
                                </td>
                                <td class="text-muted small"><?= htmlspecialchars($att['employee_number'] ?? '—') ?></td>
                                <td><span class="badge bg-light text-dark"><?= number_format($att['total_transactions']) ?></span></td>
                                <td class="fw-bold text-success">UGX <?= number_format((float)$att['total_revenue'], 0) ?></td>
                                <td>UGX <?= number_format((float)$att['total_collected'], 0) ?></td>
                                <td>UGX <?= number_format((float)$att['avg_sale_value'], 0) ?></td>
                                <td><?= number_format($att['unique_customers']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="fas fa-user-tie fa-2x mb-2 d-block opacity-25"></i>
                                No attendant data for this period.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Top Products -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-bottom">
        <h6 class="fw-bold mb-0"><i class="fas fa-star text-warning me-2"></i>Top Selling Products</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">#</th>
                        <th>Product</th>
                        <th>Quantity Sold</th>
                        <th class="pe-3">Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($topProducts)): ?>
                        <?php foreach ($topProducts as $index => $prod): ?>
                            <tr>
                                <td class="ps-3 text-muted"><?= $index + 1 ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($prod['name']) ?></td>
                                <td><span class="badge bg-success"><?= number_format($prod['total_qty']) ?></span></td>
                                <td class="fw-bold text-success pe-3">UGX <?= number_format((float)$prod['total_revenue'], 0) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">No product data for this period.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
