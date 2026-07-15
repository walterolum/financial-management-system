<?php
$_pageTitle = 'Dashboard';
$_currentPage = 'dashboard';
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Welcome back! Here's your business overview.</p>
    </div>
    <div class="page-actions">
        <a href="<?= url('sales/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus"></i> New Sale
        </a>
    </div>
</div>

<!-- Stats Row 1 - Inventory -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-box"></i></div>
        <div class="stat-info">
            <span class="stat-label">Total Products</span>
            <span class="stat-value" data-stat="totalProducts"><?= htmlspecialchars((string)($totalProducts ?? 0)) ?></span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-exclamation-triangle"></i></div>
        <div class="stat-info">
            <span class="stat-label">Low Stock</span>
            <span class="stat-value" data-stat="lowStockCount"><?= htmlspecialchars((string)($lowStockCount ?? 0)) ?></span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-times-circle"></i></div>
        <div class="stat-info">
            <span class="stat-label">Out of Stock</span>
            <span class="stat-value" data-stat="outOfStockCount"><?= htmlspecialchars((string)($outOfStockCount ?? 0)) ?></span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-clock"></i></div>
        <div class="stat-info">
            <span class="stat-label">Near Expiry</span>
            <span class="stat-value" data-stat="nearExpiryCount"><?= htmlspecialchars((string)($nearExpiryCount ?? 0)) ?></span>
        </div>
    </div>
</div>

<!-- Stats Row 2 - Sales -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-shopping-cart"></i></div>
        <div class="stat-info">
            <span class="stat-label">Today's Sales</span>
            <span class="stat-value" data-stat="todaySales"><?= htmlspecialchars(Helper::formatMoney((float)($todaySales ?? 0))) ?></span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-calendar-week"></i></div>
        <div class="stat-info">
            <span class="stat-label">Weekly Sales</span>
            <span class="stat-value" data-stat="weeklySales"><?= htmlspecialchars(Helper::formatMoney((float)($weeklySales ?? 0))) ?></span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange"><i class="fas fa-calendar-alt"></i></div>
        <div class="stat-info">
            <span class="stat-label">Monthly Sales</span>
            <span class="stat-value" data-stat="monthlySales"><?= htmlspecialchars(Helper::formatMoney((float)($monthlySales ?? 0))) ?></span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-money-bill-wave"></i></div>
        <div class="stat-info">
            <span class="stat-label">Total Revenue</span>
            <span class="stat-value" data-stat="totalRevenue"><?= htmlspecialchars(Helper::formatMoney((float)($totalRevenue ?? 0))) ?></span>
        </div>
    </div>
</div>

<!-- Stats Row 3 - Financial -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-arrow-down"></i></div>
        <div class="stat-info">
            <span class="stat-label">Total Expenses</span>
            <span class="stat-value" data-stat="totalExpenses"><?= htmlspecialchars(Helper::formatMoney((float)($totalExpenses ?? 0))) ?></span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-chart-line"></i></div>
        <div class="stat-info">
            <span class="stat-label">Gross Profit</span>
            <span class="stat-value" data-stat="grossProfit"><?= htmlspecialchars(Helper::formatMoney((float)($grossProfit ?? 0))) ?></span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-balance-scale"></i></div>
        <div class="stat-info">
            <span class="stat-label">Net Profit</span>
            <span class="stat-value" data-stat="netProfit"><?= htmlspecialchars(Helper::formatMoney((float)($netProfit ?? 0))) ?></span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-wallet"></i></div>
        <div class="stat-info">
            <span class="stat-label">Cash in Hand</span>
            <span class="stat-value" data-stat="cashInHand"><?= htmlspecialchars(Helper::formatMoney((float)($cashInHand ?? 0))) ?></span>
        </div>
    </div>
</div>

<!-- Debt Overview -->
<div class="stats-grid" style="grid-template-columns: repeat(2, 1fr);">
    <div class="card">
        <div class="card-body d-flex align-center justify-between">
            <div>
                <span class="stat-label">Customers with Debt</span>
                <span class="stat-value text-danger" data-stat="outstandingDebts"><?= htmlspecialchars(Helper::formatMoney((float)($outstandingDebts ?? 0))) ?></span>
            </div>
            <a href="<?= url('customers?filter=debts') ?>" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-right"></i> View Debtors
            </a>
        </div>
    </div>
    <div class="card">
        <div class="card-body d-flex align-center justify-between">
            <div>
                <span class="stat-label">Outstanding Supplier Payments</span>
                <span class="stat-value text-warning" data-stat="outstandingSupplierPayments"><?= htmlspecialchars(Helper::formatMoney((float)($outstandingSupplierPayments ?? 0))) ?></span>
            </div>
            <a href="<?= url('suppliers?filter=credit') ?>" class="btn btn-sm btn-secondary">
                <i class="fas fa-arrow-right"></i> View Creditors
            </a>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="stats-grid" style="grid-template-columns: 2fr 1fr;">
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-chart-bar text-primary"></i> Sales Trend</h3>
        </div>
        <div class="card-body">
            <div class="chart-container" style="position:relative;height:280px;">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-chart-pie text-primary"></i> Expense Breakdown</h3>
        </div>
        <div class="card-body">
            <div class="chart-container" style="position:relative;height:280px;">
                <canvas id="expenseChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity Row -->
<div class="stats-grid" style="grid-template-columns: 1fr 1fr;">
    <!-- Recent Sales -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-receipt text-primary"></i> Recent Sales</h3>
            <a href="<?= url('sales') ?>" class="btn btn-sm btn-secondary">View All</a>
        </div>
        <div class="card-body no-padding">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Sale #</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($recentSales)): ?>
                            <?php foreach ($recentSales as $sale): ?>
                                <tr>
                                    <td>
                                        <a href="<?= url('sales/show/' . htmlspecialchars((string)($sale['id'] ?? ''), ENT_QUOTES, 'UTF-8')) ?>">
                                            <?= htmlspecialchars($sale['sale_number'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                        </a>
                                    </td>
                                    <td><?= htmlspecialchars($sale['customer_name'] ?? 'Walk-in', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="font-semibold"><?= htmlspecialchars(Helper::formatMoney((float)($sale['total'] ?? 0)), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><span class="badge badge-secondary"><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $sale['payment_method'] ?? '')), ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <td><?= htmlspecialchars(Helper::formatDate($sale['created_at'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>
                                        <?php
                                        $status = strtolower($sale['payment_status'] ?? 'paid');
                                        $badgeClass = 'badge-success';
                                        if ($status === 'partial') $badgeClass = 'badge-warning';
                                        elseif ($status === 'unpaid') $badgeClass = 'badge-danger';
                                        ?>
                                        <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars(ucfirst($status), ENT_QUOTES, 'UTF-8') ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted" style="padding:30px;">
                                    <i class="fas fa-receipt" style="font-size:32px;display:block;margin-bottom:8px;color:var(--border-color);"></i>
                                    No recent sales
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Expenses -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-money-bill text-primary"></i> Recent Expenses</h3>
            <a href="<?= url('expenses') ?>" class="btn btn-sm btn-secondary">View All</a>
        </div>
        <div class="card-body no-padding">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Entered By</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($recentExpenses)): ?>
                            <?php foreach ($recentExpenses as $expense): ?>
                                <tr>
                                    <td class="font-semibold"><?= htmlspecialchars($expense['name'] ?? $expense['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><span class="badge badge-secondary"><?= htmlspecialchars($expense['category'] ?? $expense['category_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <td class="font-semibold text-danger"><?= htmlspecialchars(Helper::formatMoney((float)($expense['amount'] ?? 0)), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars(Helper::formatDate($expense['created_at'] ?? $expense['expense_date'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($expense['recorded_by'] ?? $expense['user_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted" style="padding:30px;">
                                    <i class="fas fa-money-bill" style="font-size:32px;display:block;margin-bottom:8px;color:var(--border-color);"></i>
                                    No recent expenses
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Low Stock Alerts -->
<div class="card" style="margin-top:24px;">
    <div class="card-header">
        <h3><i class="fas fa-exclamation-triangle text-warning"></i> Low Stock Alerts</h3>
        <a href="<?= url('inventory/alerts') ?>" class="btn btn-sm btn-secondary">View All</a>
    </div>
    <div class="card-body no-padding">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($lowStockProducts)): ?>
                        <?php foreach ($lowStockProducts as $product): ?>
                            <?php
                            $qty = (int)($product['quantity'] ?? $product['quantity_in_stock'] ?? 0);
                            if ($qty === 0) {
                                $stockBadge = 'badge-danger';
                                $stockLabel = 'Out of Stock';
                            } elseif ($qty <= 5) {
                                $stockBadge = 'badge-danger';
                                $stockLabel = 'Critical';
                            } else {
                                $stockBadge = 'badge-warning';
                                $stockLabel = 'Low';
                            }
                            ?>
                            <tr>
                                <td class="font-semibold"><?= htmlspecialchars($product['name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><span class="badge badge-secondary"><?= htmlspecialchars($product['category_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td class="font-bold"><?= $qty ?></td>
                                <td><span class="badge <?= $stockBadge ?>"><?= $stockLabel ?></span></td>
                                <td>
                                    <a href="<?= url('products/' . htmlspecialchars((string)($product['id'] ?? ''), ENT_QUOTES, 'UTF-8')) ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted" style="padding:30px;">
                                <i class="fas fa-check-circle" style="font-size:32px;display:block;margin-bottom:8px;color:var(--success);"></i>
                                All products are well-stocked
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (typeof App !== 'undefined' && App.charts) {
        var salesData = <?= json_encode($dailySalesChart ?? ['labels' => [], 'data' => []]) ?>;
        var expenseData = <?= json_encode($expenseChart ?? ['labels' => [], 'data' => []]) ?>;

        if (salesData && salesData.labels && salesData.labels.length > 0) {
            App.charts.barChart('salesChart', {
                labels: salesData.labels,
                datasets: [{
                    label: 'Sales',
                    data: salesData.data,
                    color: '#2E7D32'
                }]
            }, { title: '' });
        } else {
            var canvas = document.getElementById('salesChart');
            if (canvas) {
                var ctx = canvas.getContext('2d');
                var container = canvas.parentElement;
                canvas.width = container ? container.clientWidth : 600;
                canvas.height = container ? container.clientHeight : 300;
                ctx.fillStyle = '#fafafa';
                ctx.fillRect(0, 0, canvas.width, canvas.height);
                ctx.fillStyle = '#9ca3af';
                ctx.font = '14px Inter, sans-serif';
                ctx.textAlign = 'center';
                ctx.fillText('No sales data available', canvas.width / 2, canvas.height / 2);
            }
        }

        if (expenseData && expenseData.labels && expenseData.labels.length > 0) {
            App.charts.doughnutChart('expenseChart', {
                labels: expenseData.labels,
                data: expenseData.data
            }, { title: '', donut: true });
        } else {
            var canvas2 = document.getElementById('expenseChart');
            if (canvas2) {
                var ctx2 = canvas2.getContext('2d');
                var container2 = canvas2.parentElement;
                canvas2.width = container2 ? container2.clientWidth : 400;
                canvas2.height = container2 ? container2.clientHeight : 300;
                ctx2.fillStyle = '#fafafa';
                ctx2.fillRect(0, 0, canvas2.width, canvas2.height);
                ctx2.fillStyle = '#9ca3af';
                ctx2.font = '14px Inter, sans-serif';
                ctx2.textAlign = 'center';
                ctx2.fillText('No expense data available', canvas2.width / 2, canvas2.height / 2);
            }
        }
    }
});
</script>
