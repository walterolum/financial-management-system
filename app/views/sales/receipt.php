<?php
/**
 * Printable Receipt View
 * Rendered by SaleController::receipt()
 * Variables: $sale, $items, $customer, $businessName, $businessAddress, $businessPhone, $receiptFooter
 */
$_attendantName = 'N/A';
try {
    $_db = \App\Core\Database::getInstance();
    $_attendant = $_db->fetch("SELECT full_name FROM users WHERE id = ?", [$sale['created_by']]);
    if ($_attendant) $_attendantName = $_attendant['full_name'];
} catch (Exception $e) {}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt <?= htmlspecialchars($sale['sale_number']) ?> — <?= htmlspecialchars($businessName) ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            line-height: 1.4;
            color: #000;
            background: #fff;
            padding: 10px;
            width: 300px;
            margin: 0 auto;
        }
        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .large { font-size: 16px; }
        .divider { border-top: 1px dashed #000; margin: 8px 0; }
        .double-divider { border-top: 2px solid #000; margin: 8px 0; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 3px 0; text-align: left; vertical-align: top; }
        th { font-weight: bold; border-bottom: 1px solid #000; }
        .item-row td { padding: 4px 0; }
        .totals-row td { padding: 2px 0; }
        .grand-total td { font-size: 14px; font-weight: bold; border-top: 2px solid #000; padding-top: 4px; margin-top: 4px; }
        .footer-note { text-align: center; margin-top: 10px; font-size: 11px; }
        .receipt-info p { margin: 2px 0; }

        @media print {
            body { padding: 0; width: auto; }
            .no-print { display: none !important; }
        }

        .print-controls {
            text-align: center;
            padding: 20px;
            margin-bottom: 20px;
            background: #f5f5f5;
            border-radius: 8px;
        }
        .print-controls button {
            padding: 10px 24px;
            margin: 4px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
        }
        .print-controls .print-btn {
            background: #2e7d32;
            color: #fff;
        }
        .print-controls .close-btn {
            background: #666;
            color: #fff;
        }
        .print-controls button:hover { opacity: 0.9; }
    </style>
</head>
<body>

<div class="print-controls no-print">
    <button class="print-btn" onclick="window.print()">Print Receipt</button>
    <button class="close-btn" onclick="window.close()">Close</button>
</div>

<!-- Receipt Content -->
<div class="center">
    <p class="bold large"><?= htmlspecialchars($businessName) ?></p>
    <?php if (!empty($businessAddress)): ?>
        <p><?= htmlspecialchars($businessAddress) ?></p>
    <?php endif; ?>
    <?php if (!empty($businessPhone)): ?>
        <p>Tel: <?= htmlspecialchars($businessPhone) ?></p>
    <?php endif; ?>
</div>

<div class="divider"></div>

<div class="receipt-info">
    <p><span class="bold">Receipt:</span> <?= htmlspecialchars($sale['sale_number']) ?></p>
    <p><span class="bold">Date:</span> <?= date('d M Y', strtotime($sale['created_at'])) ?></p>
    <p><span class="bold">Time:</span> <?= date('H:i:s', strtotime($sale['created_at'])) ?></p>
    <p><span class="bold">Served by:</span> <?= htmlspecialchars($_attendantName) ?></p>
    <?php if ($customer): ?>
        <p><span class="bold">Customer:</span> <?= htmlspecialchars($customer['name']) ?></p>
    <?php endif; ?>
</div>

<div class="divider"></div>

<table>
    <thead>
        <tr>
            <th>Item</th>
            <th class="center">Qty</th>
            <th class="right">Price</th>
            <th class="right">Total</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($items as $item): ?>
        <tr class="item-row">
            <td><?= htmlspecialchars($item['product_name'] ?? '') ?></td>
            <td class="center"><?= $item['quantity'] ?></td>
            <td class="right"><?= Helper::formatMoney($item['unit_price']) ?></td>
            <td class="right"><?= Helper::formatMoney($item['total']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="double-divider"></div>

<table>
    <tr class="totals-row">
        <td>Subtotal:</td>
        <td class="right"><?= Helper::formatMoney($sale['subtotal']) ?></td>
    </tr>
    <?php if ((float)($sale['discount'] ?? 0) > 0): ?>
    <tr class="totals-row">
        <td>Discount:</td>
        <td class="right">-<?= Helper::formatMoney($sale['discount']) ?></td>
    </tr>
    <?php endif; ?>
    <?php if ((float)($sale['tax'] ?? 0) > 0): ?>
    <tr class="totals-row">
        <td>Tax:</td>
        <td class="right"><?= Helper::formatMoney($sale['tax']) ?></td>
    </tr>
    <?php endif; ?>
    <tr class="grand-total">
        <td>TOTAL:</td>
        <td class="right"><?= Helper::formatMoney($sale['total']) ?></td>
    </tr>
    <tr class="totals-row">
        <td>Paid (<?= ucfirst(str_replace('_', ' ', $sale['payment_method'])) ?>):</td>
        <td class="right"><?= Helper::formatMoney($sale['amount_paid']) ?></td>
    </tr>
    <?php
    $_due = (float)$sale['total'] - (float)$sale['amount_paid'];
    if ($_due > 0): ?>
    <tr class="totals-row bold">
        <td>Balance Due:</td>
        <td class="right"><?= Helper::formatMoney($_due) ?></td>
    </tr>
    <?php elseif ($_due < 0): ?>
    <tr class="totals-row">
        <td>Change:</td>
        <td class="right"><?= Helper::formatMoney(abs($_due)) ?></td>
    </tr>
    <?php endif; ?>
</table>

<div class="divider"></div>

<div class="footer-note">
    <p><?= htmlspecialchars($receiptFooter ?: 'Thank you for your purchase!') ?></p>
    <p style="margin-top: 8px; font-size: 10px;">Goods sold are not returnable</p>
</div>

<script>
    window.onload = function() {
        setTimeout(function() { window.print(); }, 300);
    };
</script>

</body>
</html>
