<?php
$_pageTitle = 'My Sales History';
$_currentPage = 'sales';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold"><i class="fas fa-user-clock text-success me-2"></i>My Sales History</h4>
        <p class="text-muted mb-0">View your personal sales transactions</p>
    </div>
    <a href="<?= url('/sales/create') ?>" class="btn btn-success">
        <i class="fas fa-cash-register me-1"></i> Back to POS
    </a>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-success bg-opacity-10">
            <div class="card-body text-center">
                <h3 class="fw-bold text-success mb-0"><?= number_format($sessionCount) ?></h3>
                <p class="text-muted mb-0 small">Total Sales Made</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-primary bg-opacity-10">
            <div class="card-body text-center">
                <h3 class="fw-bold text-primary mb-0">UGX <?= number_format($sessionTotal, 0) ?></h3>
                <p class="text-muted mb-0 small">Total Revenue Generated</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-info bg-opacity-10">
            <div class="card-body text-center">
                <h3 class="fw-bold text-info mb-0"><?= number_format($totalSales) ?></h3>
                <p class="text-muted mb-0 small">Showing</p>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="<?= url('/sales/attendant-history') ?>" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Search</label>
                <input type="text" class="form-control" name="search" placeholder="Sale # or customer..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Date From</label>
                <input type="date" class="form-control" name="date_from" value="<?= htmlspecialchars($dateFrom) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Date To</label>
                <input type="date" class="form-control" name="date_to" value="<?= htmlspecialchars($dateTo) ?>">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-success"><i class="fas fa-filter me-1"></i> Filter</button>
                <a href="<?= url('/sales/attendant-history') ?>" class="btn btn-outline-secondary">Clear</a>
            </div>
        </form>
    </div>
</div>

<!-- Sales Table -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">#</th>
                        <th>Receipt #</th>
                        <th>Date &amp; Time</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Paid</th>
                        <th>Method</th>
                        <th>Status</th>
                        <th class="text-center pe-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($sales)): ?>
                        <?php foreach ($sales as $index => $sale): ?>
                            <?php
                            $methodClass = match($sale['payment_method'] ?? '') {
                                'cash' => 'bg-success',
                                'mobile_money' => 'bg-info',
                                'credit' => 'bg-warning',
                                'bank' => 'bg-primary',
                                default => 'bg-secondary'
                            };
                            $statusClass = match($sale['payment_status'] ?? '') {
                                'paid' => 'bg-success bg-opacity-10 text-success',
                                'partial' => 'bg-warning bg-opacity-10 text-warning',
                                'unpaid' => 'bg-danger bg-opacity-10 text-danger',
                                default => 'bg-secondary bg-opacity-10 text-secondary'
                            };
                            ?>
                            <tr>
                                <td class="ps-3 text-muted"><?= $index + 1 ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($sale['sale_number']) ?></td>
                                <td class="small"><?= date('d M Y H:i', strtotime($sale['created_at'])) ?></td>
                                <td><?= htmlspecialchars($sale['customer_name'] ?? 'Walk-in') ?></td>
                                <td><span class="badge bg-light text-dark"><?= $sale['items_count'] ?? '—' ?></span></td>
                                <td class="fw-bold text-success">UGX <?= number_format((float)$sale['total'], 0) ?></td>
                                <td>UGX <?= number_format((float)$sale['amount_paid'], 0) ?></td>
                                <td><span class="badge <?= $methodClass ?>"><?= ucfirst(str_replace('_', ' ', $sale['payment_method'])) ?></span></td>
                                <td><span class="badge <?= $statusClass ?>"><?= ucfirst($sale['payment_status']) ?></span></td>
                                <td class="text-center pe-3">
                                    <a href="<?= url('/sales/' . $sale['id']) ?>" class="btn btn-sm btn-outline-success" title="View Receipt">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?= url('/sales/' . $sale['id'] . '/invoice') ?>" class="btn btn-sm btn-outline-primary" title="Print Receipt" target="_blank">
                                        <i class="fas fa-print"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="10" class="text-center py-5 text-muted">
                                <i class="fas fa-receipt fa-3x mb-3 d-block opacity-25"></i>
                                <h5 class="fw-bold">No Sales Found</h5>
                                <p>You haven't made any sales yet, or no results match your filters.</p>
                                <a href="<?= url('/sales/create') ?>" class="btn btn-success mt-2"><i class="fas fa-cash-register me-1"></i> Start Selling</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if ($totalPages > 1): ?>
    <div class="card-footer bg-white border-top">
        <nav>
            <ul class="pagination pagination-sm mb-0 justify-content-center">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&date_from=<?= urlencode($dateFrom) ?>&date_to=<?= urlencode($dateTo) ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
</div>
