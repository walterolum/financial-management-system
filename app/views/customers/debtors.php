<?php
/**
 * Customer Debtors View - LOMAM-MOT AIFMS
 *
 * Variables available:
 *   $debtors (array), $totalDebt (string - formatted)
 */

$pageTitle = 'Customer Outstanding Balances';
$currentPage = 'customers';
$_debtors = $debtors ?? [];
$_totalDebt = $totalDebt ?? Helper::formatMoney(0);
?>

<div class="page-header">
    <div class="page-header-left">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url('dashboard') ?>" class="breadcrumb-item"><i class="fas fa-home"></i></a>
            <a href="<?= url('customers') ?>" class="breadcrumb-item">Customers</a>
            <span class="breadcrumb-item active">Customer Outstanding Balances</span>
        </nav>
        <h2 class="page-title"><i class="fas fa-user-clock"></i> Customer Outstanding Balances</h2>
    </div>
    <div class="page-header-right">
        <a href="<?= url('customers') ?>" class="btn btn-light">
            <i class="fas fa-arrow-left"></i> Back to Customers
        </a>
    </div>
</div>

<div class="stats-row">
    <div class="stat-card stat-card-wide">
        <div class="stat-icon" style="background-color:#dc3545;"><i class="fas fa-exclamation-triangle"></i></div>
        <div class="stat-info">
            <div class="stat-value" style="color:#dc3545;"><?= htmlspecialchars($_totalDebt, ENT_QUOTES, 'UTF-8') ?></div>
            <div class="stat-label">Total Outstanding</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background-color:#ffc107;"><i class="fas fa-users"></i></div>
        <div class="stat-info">
            <div class="stat-value"><?= count($_debtors) ?></div>
            <div class="stat-label">Debtors Count</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-user-clock"></i> Debtors List</h3>
    </div>
    <div class="card-body">
        <?php if (empty($_debtors)): ?>
            <div class="empty-state">
                <i class="fas fa-check-circle" style="color:#28a745;"></i>
                <h4>No outstanding debts</h4>
                <p>All customers have cleared their balances. Well done!</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Customer Name</th>
                            <th>Phone</th>
                            <th>Total Purchases</th>
                            <th>Total Paid</th>
                            <th>Outstanding Balance</th>
                            <th>Last Purchase</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_debtors as $_debtor): ?>
                            <?php $_balance = (float)($_debtor['balance'] ?? 0); ?>
                            <tr>
                                <td>
                                    <div class="user-cell">
                                        <div class="user-cell-avatar" style="background-color:#dc3545;">
                                            <?= htmlspecialchars(strtoupper(substr($_debtor['name'] ?? 'C', 0, 1)), ENT_QUOTES, 'UTF-8') ?>
                                        </div>
                                        <a href="<?= url('customers/' . (int)$_debtor['id']) ?>" class="user-cell-name">
                                            <?= htmlspecialchars($_debtor['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                        </a>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($_debtor['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars(Helper::formatMoney((float)($_debtor['total_purchases'] ?? 0)), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars(Helper::formatMoney((float)($_debtor['total_paid'] ?? 0)), ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <span class="badge badge-danger">
                                        <?= htmlspecialchars(Helper::formatMoney($_balance), ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                                <td>
                                    <?= htmlspecialchars(
                                        !empty($_debtor['last_purchase_date']) ? Helper::formatDate($_debtor['last_purchase_date']) : '-',
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="<?= url('customers/' . (int)$_debtor['id']) ?>" class="btn btn-sm btn-success" title="Record Payment">
                                            <i class="fas fa-hand-holding-usd"></i> Pay
                                        </a>
                                        <a href="<?= url('customers/' . (int)$_debtor['id']) ?>" class="btn btn-sm btn-info" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
