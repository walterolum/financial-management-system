<?php
$_pageTitle = 'Sale Details - ' . htmlspecialchars($sale['sale_number']);
$_currentPage = 'sales';
?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Sale Details</h1>
            <p class="page-subtitle">Items sold, payment info, and receipt</p>
        </div>
        <div>
            <button onclick="printReceipt()" class="btn btn-success">
                <i class="fas fa-print"></i> Print Receipt
            </button>
            <a href="<?= url('sales') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Back to Sales
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="fas fa-file-invoice"></i> Sale Information
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="info-group">
                            <label>Sale Number</label>
                            <p class="info-value"><?= htmlspecialchars($sale['sale_number']) ?></p>
                        </div>
                        <div class="info-group">
                            <label>Date & Time</label>
                            <p class="info-value"><?= date('M d, Y h:i A', strtotime($sale['created_at'])) ?></p>
                        </div>
                        <div class="info-group">
                            <label>Attendant</label>
                            <p class="info-value"><?= htmlspecialchars($attendant['name'] ?? 'N/A') ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-group">
                            <label>Payment Status</label>
                            <p class="info-value">
                                <?php
                                $statusClass = 'badge-info';
                                $paymentStatus = $sale['payment_status'] ?? 'paid';
                                if ($paymentStatus === 'paid') {
                                    $statusClass = 'badge-success';
                                } elseif ($paymentStatus === 'partial') {
                                    $statusClass = 'badge-warning';
                                } elseif ($paymentStatus === 'unpaid') {
                                    $statusClass = 'badge-danger';
                                } elseif ($paymentStatus === 'cancelled') {
                                    $statusClass = 'badge-danger';
                                }
                                ?>
                                <span class="badge <?= $statusClass ?>"><?= ucfirst($paymentStatus) ?></span>
                            </p>
                        </div>
                        <?php if ($customer): ?>
                            <div class="info-group">
                                <label>Customer</label>
                                <p class="info-value"><?= htmlspecialchars($customer['name']) ?></p>
                            </div>
                            <div class="info-group">
                                <label>Contact</label>
                                <p class="info-value"><?= htmlspecialchars($customer['phone'] ?? 'N/A') ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <h6 class="mb-3"><i class="fas fa-box"></i> Items Purchased</h6>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>Unit Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($items)): ?>
                                <tr>
                                    <td colspan="5" class="text-center">No items found</td>
                                </tr>
                            <?php else: ?>
                                <?php $counter = 1; ?>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td><?= $counter++ ?></td>
                                        <td><?= htmlspecialchars($item['product_name'] ?? 'N/A') ?></td>
                                        <td><?= number_format($item['unit_price'], 2) ?></td>
                                        <td><?= $item['quantity'] ?></td>
                                        <td><strong><?= number_format($item['total'], 2) ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="fas fa-calculator"></i> Totals
                </h5>
            </div>
            <div class="card-body">
                <div class="totals-section">
                    <div class="total-row">
                        <span>Subtotal</span>
                        <span><?= number_format($sale['subtotal'], 2) ?></span>
                    </div>
                    <?php if (($sale['discount'] ?? 0) > 0): ?>
                        <div class="total-row">
                            <span>Discount</span>
                            <span class="text-danger">-<?= number_format($sale['discount'], 2) ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if (($sale['tax'] ?? 0) > 0): ?>
                        <div class="total-row">
                            <span>Tax</span>
                            <span><?= number_format($sale['tax'], 2) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="total-row total-final">
                        <span><strong>Total</strong></span>
                        <span><strong><?= number_format($sale['total'], 2) ?></strong></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    <i class="fas fa-credit-card"></i> Payment
                </h5>
            </div>
            <div class="card-body">
                <div class="payment-info">
                    <div class="info-group">
                        <label>Payment Method</label>
                        <p class="info-value">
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
                            ?>
                            <span class="badge <?= $paymentClass ?>">
                                <?= ucfirst(str_replace('_', ' ', $sale['payment_method'])) ?>
                            </span>
                        </p>
                    </div>
                    <div class="info-group">
                        <label>Amount Paid</label>
                        <p class="info-value"><strong><?= number_format($sale['amount_paid'], 2) ?></strong></p>
                    </div>
                    <?php if ($sale['amount_paid'] >= $sale['total']): ?>
                        <div class="info-group">
                            <label>Change</label>
                            <p class="info-value text-success">
                                <strong><?= number_format($sale['amount_paid'] - $sale['total'], 2) ?></strong>
                            </p>
                        </div>
                    <?php else: ?>
                        <div class="info-group">
                            <label>Balance Due</label>
                            <p class="info-value text-danger">
                                <strong><?= number_format($sale['total'] - $sale['amount_paid'], 2) ?></strong>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if (($sale['payment_status'] ?? '') === 'paid'): ?>
            <div class="card">
                <div class="card-body text-center">
                    <div class="print-section">
                        <i class="fas fa-check-circle text-success" style="font-size: 3rem; margin-bottom: 16px;"></i>
                        <h5>Sale Completed</h5>
                        <p class="text-muted">This sale has been completed successfully.</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="card d-none" id="printableReceipt">
    <div class="card-body">
        <div class="receipt" style="max-width: 300px; margin: 0 auto; font-family: monospace;">
            <div class="text-center mb-3">
                <h4>LOMAM-MOT</h4>
                <p>Agro Inputs & Financial Management</p>
                <p>--------------------</p>
            </div>
            <div class="mb-2">
                <p><strong>Sale:</strong> <?= htmlspecialchars($sale['sale_number']) ?></p>
                <p><strong>Date:</strong> <?= date('M d, Y h:i A', strtotime($sale['created_at'])) ?></p>
                <p><strong>Attendant:</strong> <?= htmlspecialchars($attendant['name'] ?? 'N/A') ?></p>
                <?php if ($customer): ?>
                    <p><strong>Customer:</strong> <?= htmlspecialchars($customer['name']) ?></p>
                <?php endif; ?>
            </div>
            <p>--------------------</p>
            <div class="mb-2">
                <?php foreach ($items as $item): ?>
                    <p><?= htmlspecialchars($item['product_name'] ?? 'N/A') ?></p>
                    <p><?= $item['quantity'] ?> x <?= number_format($item['unit_price'], 2) ?> = <?= number_format($item['total'], 2) ?></p>
                <?php endforeach; ?>
            </div>
            <p>--------------------</p>
            <div class="mb-2">
                <p><strong>Total: <?= number_format($sale['total'], 2) ?></strong></p>
                <p>Paid: <?= number_format($sale['amount_paid'], 2) ?></p>
                <?php if ($sale['amount_paid'] > $sale['total']): ?>
                    <p>Change: <?= number_format($sale['amount_paid'] - $sale['total'], 2) ?></p>
                <?php endif; ?>
            </div>
            <p>--------------------</p>
            <div class="text-center">
                <p>Thank you for your purchase!</p>
                <p>Powered by LOMAM-MOT AIFMS</p>
            </div>
        </div>
    </div>
</div>

<style>
    .info-group {
        margin-bottom: 16px;
    }
    
    .info-group label {
        display: block;
        font-size: 0.85rem;
        color: #666;
        margin-bottom: 4px;
        font-weight: 500;
    }
    
    .info-group .info-value {
        font-size: 1rem;
        font-weight: 500;
        margin: 0;
    }
    
    .totals-section .total-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #eee;
    }
    
    .totals-section .total-final {
        border-bottom: none;
        font-size: 1.2rem;
        color: #2e7d32;
        padding-top: 15px;
        margin-top: 5px;
        border-top: 2px solid #2e7d32;
    }
    
    @media print {
        .no-print { display: none !important; }
        .print-section { display: block !important; }
        #printableReceipt { display: block !important; }
    }
</style>

<script>
function printReceipt() {
    const receiptContent = document.getElementById('printableReceipt').innerHTML;
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Receipt - <?= htmlspecialchars($sale['sale_number']) ?></title>
            <style>
                body { font-family: monospace; padding: 20px; }
                .text-center { text-align: center; }
                .mb-2 { margin-bottom: 16px; }
                .mb-3 { margin-bottom: 24px; }
            </style>
        </head>
        <body>
            ${receiptContent}
        </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.print();
}
</script>
