<?php
/**
 * Supplier Details View - LOMAM-MOT AIFMS
 *
 * Variables available:
 *   $supplier (array), $payments (array), $totalPayments (string - formatted)
 */

$pageTitle = 'Supplier Details';
$currentPage = 'suppliers';
$_supplier = $supplier ?? [];
$_payments = $payments ?? [];
$_totalPayments = $totalPayments ?? Helper::formatMoney(0);
$_balance = (float)($_supplier['balance'] ?? 0);
$_activeTab = $_GET['tab'] ?? 'payments';
?>

<div class="page-header">
    <div class="page-header-left">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?= url('dashboard') ?>" class="breadcrumb-item"><i class="fas fa-home"></i></a>
            <a href="<?= url('suppliers') ?>" class="breadcrumb-item">Suppliers</a>
            <span class="breadcrumb-item active">Supplier Details</span>
        </nav>
        <h2 class="page-title"><i class="fas fa-truck"></i> <?= htmlspecialchars($_supplier['name'] ?? '', ENT_QUOTES, 'UTF-8') ?></h2>
    </div>
    <div class="page-header-right">
        <a href="<?= url('suppliers') ?>" class="btn btn-light">
            <i class="fas fa-arrow-left"></i> Back
        </a>
        <a href="<?= url('suppliers/edit/' . (int)($_supplier['id'] ?? 0)) ?>" class="btn btn-primary">
            <i class="fas fa-edit"></i> Edit
        </a>
    </div>
</div>

<div class="detail-grid">
    <div class="detail-card">
        <div class="detail-card-header">
            <div class="detail-card-icon" style="background-color:#17a2b8;"><i class="fas fa-truck"></i></div>
            <div>
                <h3 class="detail-card-title"><?= htmlspecialchars($_supplier['name'] ?? '', ENT_QUOTES, 'UTF-8') ?></h3>
                <span class="badge <?= ($_supplier['is_active'] ?? 1) == 1 ? 'badge-success' : 'badge-secondary' ?>">
                    <?= ($_supplier['is_active'] ?? 1) == 1 ? 'Active' : 'Inactive' ?>
                </span>
            </div>
        </div>
        <div class="detail-card-body">
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-phone"></i> Phone</span>
                <span class="detail-value"><?= htmlspecialchars($_supplier['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-envelope"></i> Email</span>
                <span class="detail-value"><?= htmlspecialchars($_supplier['email'] ?? '-', ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-map-marker-alt"></i> Address</span>
                <span class="detail-value"><?= htmlspecialchars($_supplier['address'] ?? '-', ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-user-tie"></i> Contact Person</span>
                <span class="detail-value"><?= htmlspecialchars($_supplier['company'] ?? '-', ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-boxes"></i> Products Supplied</span>
                <span class="detail-value"><?= htmlspecialchars($_supplier['notes'] ?? '-', ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        </div>
    </div>

    <div class="detail-card">
        <div class="detail-card-header">
            <div class="detail-card-icon" style="background-color:<?= $_balance > 0 ? '#dc3545' : '#28a745' ?>;">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div>
                <h3 class="detail-card-title" style="font-size:1.8rem; color:<?= $_balance > 0 ? '#dc3545' : '#28a745' ?>;">
                    <?= htmlspecialchars(Helper::formatMoney($_balance), ENT_QUOTES, 'UTF-8') ?>
                </h3>
                <span class="detail-label">Outstanding Balance</span>
            </div>
        </div>
        <div class="detail-card-body">
            <div class="detail-row">
                <span class="detail-label"><i class="fas fa-hand-holding-usd"></i> Total Paid</span>
                <span class="detail-value font-semibold"><?= htmlspecialchars($_totalPayments, ENT_QUOTES, 'UTF-8') ?></span>
            </div>
        </div>
        <div class="detail-card-actions">
            <?php if ($_balance > 0): ?>
                <button type="button" class="btn btn-success btn-block" onclick="document.getElementById('paymentSection').scrollIntoView({behavior:'smooth'});">
                    <i class="fas fa-hand-holding-usd"></i> Record Payment
                </button>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="card" id="paymentSection" style="margin-top:1.5rem;">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-hand-holding-usd"></i> Record Payment</h3>
    </div>
    <div class="card-body">
        <?php if ($_balance <= 0): ?>
            <div class="empty-state-sm">
                <i class="fas fa-check-circle" style="color:#28a745;"></i>
                <p>No outstanding balance for this supplier.</p>
            </div>
        <?php else: ?>
            <div class="payment-info-row">
                <div class="payment-info-item">
                    <span class="payment-info-label">Supplier</span>
                    <span class="payment-info-value"><?= htmlspecialchars($_supplier['name'] ?? '', ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="payment-info-item">
                    <span class="payment-info-label">Outstanding Balance</span>
                    <span class="payment-info-value text-danger font-semibold">
                        <?= htmlspecialchars(Helper::formatMoney($_balance), ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </div>
            </div>

            <form action="<?= url('suppliers/payments/' . (int)($_supplier['id'] ?? 0)) ?>" method="POST" id="supplierPaymentForm" style="margin-top:1rem;">
                <?= csrf_field() ?>

                <div class="form-row">
                    <div class="form-group">
                        <label for="amount" class="form-label">Amount <span class="text-danger">*</span></label>
                        <div class="input-icon-wrapper">
                            <i class="fas fa-money-bill input-icon"></i>
                            <input type="number" id="amount" name="amount" class="form-control" placeholder="0.00" min="0.01" max="<?= (int)$_balance ?>" step="any" required>
                        </div>
                        <div class="input-hint">Maximum: <?= htmlspecialchars(Helper::formatMoney($_balance), ENT_QUOTES, 'UTF-8') ?></div>
                    </div>
                    <div class="form-group">
                        <label for="payment_method" class="form-label">Payment Method <span class="text-danger">*</span></label>
                        <select id="payment_method" name="payment_method" class="form-control" required>
                            <option value="">Select method...</option>
                            <option value="cash">Cash</option>
                            <option value="mobile_money">Mobile Money</option>
                            <option value="bank_transfer">Bank Transfer</option>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="reference" class="form-label">Reference Number <span class="text-muted">(optional)</span></label>
                        <input type="text" id="reference" name="reference" class="form-control" placeholder="e.g. Transaction ID">
                    </div>
                    <div class="form-group">
                        <label for="payment_date" class="form-label">Payment Date</label>
                        <input type="date" id="payment_date" name="payment_date" class="form-control" value="<?= htmlspecialchars(date('Y-m-d'), ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="payment_notes" class="form-label">Notes <span class="text-muted">(optional)</span></label>
                    <textarea id="payment_notes" name="notes" class="form-control" rows="2" placeholder="Additional notes about this payment..."></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-success" onclick="return confirm('Confirm payment of this amount?')">
                        <i class="fas fa-check-circle"></i> Submit Payment
                    </button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>

<div class="card" style="margin-top:1.5rem;">
    <div class="card-header">
        <ul class="nav-tabs">
            <li class="nav-tab active">
                <a href="<?= url('suppliers/' . (int)($_supplier['id'] ?? 0) . '?tab=payments') ?>">
                    <i class="fas fa-history"></i> Payment History
                    <span class="tab-count"><?= count($_payments) ?></span>
                </a>
            </li>
        </ul>
    </div>
    <div class="card-body">
        <?php if (empty($_payments)): ?>
            <div class="empty-state-sm">
                <i class="fas fa-hand-holding-usd"></i>
                <p>No payments recorded for this supplier.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Reference</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_payments as $_pay): ?>
                            <tr>
                                <td><?= htmlspecialchars(Helper::formatDateTime($_pay['created_at'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="text-danger font-semibold">
                                    <?= htmlspecialchars(Helper::formatMoney((float)($_pay['amount'] ?? 0)), ENT_QUOTES, 'UTF-8') ?>
                                </td>
                                <td><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $_pay['payment_method'] ?? '')), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($_pay['reference'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($_pay['notes'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
