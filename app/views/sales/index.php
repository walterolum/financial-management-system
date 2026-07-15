<?php
$_pageTitle = 'Sales History';
$_currentPage = 'sales';

$monthSales = 0;
$monthStart = date('Y-m-01');
$monthEnd = date('Y-m-t');
$_saleModel = new \App\Models\Sale();
$monthSales = $_saleModel->getTotalByDateRange($monthStart, $monthEnd);
?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Sales History</h1>
            <p class="page-subtitle">Browse, filter, and review all completed sales</p>
        </div>
        <a href="<?= url('sales/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> New Sale
        </a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon bg-primary">
            <i class="fas fa-shopping-cart"></i>
        </div>
        <div class="stat-info">
            <h3><?= number_format($totalSales, 0) ?></h3>
            <p>Total Sales</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-success">
            <i class="fas fa-calendar-day"></i>
        </div>
        <div class="stat-info">
            <h3><?= number_format($todaySales, 2) ?></h3>
            <p>Today's Sales</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon bg-info">
            <i class="fas fa-calendar-alt"></i>
        </div>
        <div class="stat-info">
            <h3><?= number_format($monthSales, 2) ?></h3>
            <p>This Month</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title">Sales Transactions</h5>
        <form class="filters-form" method="GET" action="<?= url('sales') ?>">
            <div class="filter-group">
                <label>Date From</label>
                <input type="date" name="date_from" class="form-control" value="<?= htmlspecialchars($dateFrom) ?>">
            </div>
            <div class="filter-group">
                <label>Date To</label>
                <input type="date" name="date_to" class="form-control" value="<?= htmlspecialchars($dateTo) ?>">
            </div>
            <div class="filter-group">
                <label>Payment Method</label>
                <select name="payment" class="form-control">
                    <option value="">All Methods</option>
                    <option value="cash" <?= ($paymentFilter ?? '') == 'cash' ? 'selected' : '' ?>>Cash</option>
                    <option value="mobile_money" <?= ($paymentFilter ?? '') == 'mobile_money' ? 'selected' : '' ?>>Mobile Money</option>
                    <option value="bank" <?= ($paymentFilter ?? '') == 'bank' ? 'selected' : '' ?>>Bank</option>
                    <option value="credit" <?= ($paymentFilter ?? '') == 'credit' ? 'selected' : '' ?>>Credit</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Search</label>
                <input type="text" name="search" class="form-control" placeholder="Search sales..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-filter"></i> Filter
            </button>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Sale Number</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Amount Paid</th>
                        <th>Payment Method</th>
                        <th>Status</th>
                        <th>Attendant</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($sales)): ?>
                        <tr>
                            <td colspan="9" class="text-center">No sales found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($sales as $sale): ?>
                            <?php
                            $paymentClass = 'badge-info';
                            if ($sale['payment_method'] === 'cash') {
                                $paymentClass = 'badge-success';
                            } elseif ($sale['payment_method'] === 'credit') {
                                $paymentClass = 'badge-warning';
                            } elseif ($sale['payment_method'] === 'mobile_money') {
                                $paymentClass = 'badge-info';
                            } elseif ($sale['payment_method'] === 'bank') {
                                $paymentClass = 'badge-primary';
                            }
                            
                            $statusClass = 'badge-info';
                            $paymentStatus = $sale['payment_status'] ?? 'paid';
                            if ($paymentStatus === 'paid') {
                                $statusClass = 'badge-success';
                            } elseif ($paymentStatus === 'partial') {
                                $statusClass = 'badge-warning';
                            } elseif ($paymentStatus === 'unpaid' || $paymentStatus === 'cancelled') {
                                $statusClass = 'badge-danger';
                            }
                            ?>
                            <tr>
                                <td>
                                    <a href="<?= url('sales/show/' . $sale['id']) ?>">
                                        <?= htmlspecialchars($sale['sale_number']) ?>
                                    </a>
                                </td>
                                <td><?= date('M d, Y', strtotime($sale['created_at'])) ?></td>
                                <td><?= htmlspecialchars($sale['customer_name'] ?? 'Walk-in Customer') ?></td>
                                <td><strong><?= number_format($sale['total'], 2) ?></strong></td>
                                <td><?= number_format($sale['amount_paid'], 2) ?></td>
                                <td>
                                    <span class="badge <?= $paymentClass ?>">
                                        <?= ucfirst(str_replace('_', ' ', $sale['payment_method'])) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge <?= $statusClass ?>">
                                        <?= ucfirst($paymentStatus) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($sale['created_by_name'] ?? 'N/A') ?></td>
                                <td>
                                    <a href="<?= url('sales/show/' . $sale['id']) ?>" class="btn btn-sm btn-outline-primary" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?= url('sales/receipt/' . $sale['id']) ?>" class="btn btn-sm btn-outline-success" title="Print Receipt">
                                        <i class="fas fa-print"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (isset($totalPages) && $totalPages > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&date_from=<?= urlencode($dateFrom) ?>&date_to=<?= urlencode($dateTo) ?>&payment=<?= urlencode($paymentFilter ?? '') ?>" 
                       class="page-link <?= $i == ($currentPage ?? 1) ? 'active' : '' ?>">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
</div>
