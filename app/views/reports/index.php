<?php
$_pageTitle = 'Reports';
$_currentPage = 'reports';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold"><i class="fas fa-chart-bar text-success me-2"></i>Reports Dashboard</h4>
        <p class="text-muted mb-0">Access all available reports for your business</p>
    </div>
</div>

<div class="row g-4">
    <!-- Sales Report -->
    <div class="col-xl-4 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center p-4">
                <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px;">
                    <i class="fas fa-shopping-cart text-success fa-2x"></i>
                </div>
                <h5 class="fw-bold">Sales Report</h5>
                <p class="text-muted small mb-3">
                    View detailed sales data, daily breakdowns, trends and top performing days.
                </p>
                <a href="<?= url('/reports/sales') ?>" class="btn btn-success">
                    <i class="fas fa-arrow-right me-1"></i> View Report
                </a>
            </div>
        </div>
    </div>

    <!-- Inventory Report -->
    <div class="col-xl-4 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center p-4">
                <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px;">
                    <i class="fas fa-boxes-stacked text-primary fa-2x"></i>
                </div>
                <h5 class="fw-bold">Inventory Report</h5>
                <p class="text-muted small mb-3">
                    Monitor stock levels, low stock alerts and inventory valuation across categories.
                </p>
                <a href="<?= url('/reports/inventory') ?>" class="btn btn-success">
                    <i class="fas fa-arrow-right me-1"></i> View Report
                </a>
            </div>
        </div>
    </div>

    <!-- Financial Report -->
    <div class="col-xl-4 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center p-4">
                <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px;">
                    <i class="fas fa-chart-line text-info fa-2x"></i>
                </div>
                <h5 class="fw-bold">Financial Report</h5>
                <p class="text-muted small mb-3">
                    Comprehensive financial overview with revenue, expenses and profit analysis.
                </p>
                <a href="<?= url('/reports/financial') ?>" class="btn btn-success">
                    <i class="fas fa-arrow-right me-1"></i> View Report
                </a>
            </div>
        </div>
    </div>

    <!-- Customer Debt Report -->
    <div class="col-xl-4 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center p-4">
                <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px;">
                    <i class="fas fa-user-clock text-warning fa-2x"></i>
                </div>
                <h5 class="fw-bold">Customer Debt Report</h5>
                <p class="text-muted small mb-3">
                    Track customer outstanding balances, payment history and overdue accounts.
                </p>
                <a href="<?= url('/finance/debtors') ?>" class="btn btn-success">
                    <i class="fas fa-arrow-right me-1"></i> View Report
                </a>
            </div>
        </div>
    </div>

    <!-- Supplier Payment Report -->
    <div class="col-xl-4 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center p-4">
                <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px;">
                    <i class="fas fa-truck text-danger fa-2x"></i>
                </div>
                <h5 class="fw-bold">Supplier Payment Report</h5>
                <p class="text-muted small mb-3">
                    Monitor amounts owed to suppliers, payment status and supplier balances.
                </p>
                <a href="<?= url('/finance/creditors') ?>" class="btn btn-success">
                    <i class="fas fa-arrow-right me-1"></i> View Report
                </a>
            </div>
        </div>
    </div>

    <!-- Expense Report -->
    <div class="col-xl-4 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body text-center p-4">
                <div class="bg-secondary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:80px;height:80px;">
                    <i class="fas fa-receipt text-secondary fa-2x"></i>
                </div>
                <h5 class="fw-bold">Expense Report</h5>
                <p class="text-muted small mb-3">
                    Analyze business expenses by category, track spending patterns and trends.
                </p>
                <a href="<?= url('/reports/financial') ?>?section=expenses" class="btn btn-success">
                    <i class="fas fa-arrow-right me-1"></i> View Report
                </a>
            </div>
        </div>
    </div>
</div>


