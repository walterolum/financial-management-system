<?php
$_pageTitle = 'Point of Sale';
$_csrfToken = csrf_token();
$_userName = Session::get('user_name', 'User');

$_todaySales = [];
$_todayTotal = 0;
$_todayCount = 0;
try {
    $_db = \App\Core\Database::getInstance();
    $_today = date('Y-m-d');
    $_todaySales = $_db->fetchAll(
        "SELECT s.*, c.name as customer_name, u.full_name as sales_person_name
         FROM sales s 
         LEFT JOIN customers c ON s.customer_id = c.id 
         LEFT JOIN users u ON s.created_by = u.id
         WHERE DATE(s.created_at) = ? AND s.payment_status != 'cancelled'
         ORDER BY s.created_at DESC 
         LIMIT 20",
        [$_today]
    );
    foreach ($_todaySales as $_ts) {
        $_todayTotal += (float)($_ts['total'] ?? 0);
        $_todayCount++;
    }
} catch (Exception $e) {}

$categoryMap = [];
foreach ($products as $_p) {
    if (!isset($categoryMap[$_p['category_id']])) {
        foreach ($categories as $_cat) {
            if ($_cat['id'] == $_p['category_id']) {
                $categoryMap[$_p['category_id']] = $_cat['name'];
                break;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Point of Sale - LOMAM-MOT AIFMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f5f6fa; overflow: hidden; height: 100vh; }
        
        .pos-topbar {
            background: linear-gradient(135deg, #2e7d32, #43a047);
            color: white;
            padding: 12px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 100;
        }
        
        .pos-topbar .back-btn {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .pos-topbar .back-btn:hover {
            background: rgba(255,255,255,0.2);
        }
        
        .pos-topbar h1 {
            font-size: 1.5rem;
            font-weight: 600;
        }
        
        .pos-topbar .user-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .pos-topbar .clock {
            font-size: 1.1rem;
            font-weight: 500;
        }
        
        .pos-topbar .user-name {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
        }

        .today-summary {
            display: flex;
            align-items: center;
            gap: 16px;
            background: rgba(255,255,255,0.15);
            padding: 6px 16px;
            border-radius: 8px;
            font-size: 0.9rem;
        }

        .today-summary .today-count {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .today-summary .today-total {
            font-weight: 700;
            font-size: 1rem;
        }

        .topbar-today-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s;
        }

        .topbar-today-btn:hover {
            background: rgba(255,255,255,0.3);
        }

        .pos-container {
            display: flex;
            height: calc(100vh - 60px);
        }
        
        .pos-main {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            background: #f5f6fa;
        }
        
        .pos-sidebar {
            width: 380px;
            background: white;
            border-left: 1px solid #e0e0e0;
            display: flex;
            flex-direction: column;
            box-shadow: -2px 0 10px rgba(0,0,0,0.05);
        }
        
        .pos-search {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
        }
        
        .pos-search input {
            flex: 1;
            padding: 14px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .pos-search input:focus {
            outline: none;
            border-color: #43a047;
            box-shadow: 0 0 0 3px rgba(67, 160, 71, 0.1);
        }
        
        .pos-categories {
            display: flex;
            gap: 8px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .pos-categories .cat-btn {
            padding: 10px 20px;
            border: 2px solid #e0e0e0;
            background: white;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .pos-categories .cat-btn:hover,
        .pos-categories .cat-btn.active {
            background: #43a047;
            color: white;
            border-color: #43a047;
        }
        
        .pos-products {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 16px;
            max-height: calc(100vh - 220px);
            overflow-y: auto;
            padding-right: 8px;
        }
        
        .product-card {
            background: white;
            border-radius: 12px;
            padding: 16px;
            cursor: pointer;
            transition: all 0.3s;
            border: 2px solid transparent;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            position: relative;
        }
        
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            border-color: #43a047;
        }
        
        .product-card.out-of-stock {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .product-card .product-img {
            width: 100%;
            height: 120px;
            background: #f5f6fa;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            overflow: hidden;
        }
        
        .product-card .product-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .product-card .product-img i {
            font-size: 2.5rem;
            color: #ccc;
        }
        
        .product-card .product-name {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .product-card .product-price {
            color: #43a047;
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 4px;
        }
        
        .product-card .product-stock {
            font-size: 0.8rem;
            color: #666;
        }
        
        .product-card .product-stock.low {
            color: #ff9800;
        }
        
        .product-card .product-stock.empty {
            color: #f44336;
        }

        .product-card .product-buying-price {
            font-size: 0.75rem;
            color: #999;
            margin-bottom: 2px;
        }

        .product-card .product-category-badge {
            position: absolute;
            top: 8px;
            right: 8px;
            background: rgba(46, 125, 50, 0.85);
            color: white;
            font-size: 0.65rem;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .cart-header {
            padding: 16px 20px;
            background: #f5f6fa;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .cart-header h3 {
            font-size: 1.1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .cart-header .item-count {
            background: #43a047;
            color: white;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
        }
        
        .cart-header .clear-btn {
            background: #f44336;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s;
        }
        
        .cart-header .clear-btn:hover {
            background: #d32f2f;
        }
        
        .cart-items {
            flex: 1;
            overflow-y: auto;
            padding: 12px;
        }
        
        .cart-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: #f5f6fa;
            border-radius: 10px;
            margin-bottom: 10px;
        }
        
        .cart-item .item-details {
            flex: 1;
        }
        
        .cart-item .item-name {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 4px;
        }
        
        .cart-item .item-price {
            color: #666;
            font-size: 0.85rem;
        }

        .cart-item .item-profit {
            font-size: 0.75rem;
            color: #999;
            margin-top: 2px;
        }
        
        .cart-item .qty-controls {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .cart-item .qty-btn {
            width: 28px;
            height: 28px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s;
        }
        
        .cart-item .qty-btn.minus {
            background: #ffcdd2;
            color: #f44336;
        }
        
        .cart-item .qty-btn.plus {
            background: #c8e6c9;
            color: #43a047;
        }
        
        .cart-item .qty-btn:hover {
            transform: scale(1.1);
        }
        
        .cart-item .item-qty {
            font-weight: 600;
            min-width: 30px;
            text-align: center;
        }
        
        .cart-item .item-total {
            font-weight: 700;
            color: #43a047;
            min-width: 80px;
            text-align: right;
        }
        
        .cart-item .remove-btn {
            background: none;
            border: none;
            color: #f44336;
            cursor: pointer;
            font-size: 1rem;
            padding: 4px;
        }
        
        .cart-summary {
            padding: 16px 20px;
            background: #f5f6fa;
            border-top: 1px solid #e0e0e0;
        }
        
        .cart-summary .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }
        
        .cart-summary .summary-row.total {
            font-size: 1.2rem;
            font-weight: 700;
            color: #2e7d32;
            border-top: 2px solid #e0e0e0;
            padding-top: 10px;
            margin-top: 10px;
        }
        
        .payment-section {
            padding: 20px;
            border-top: 1px solid #e0e0e0;
        }
        
        .payment-methods {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
            margin-bottom: 16px;
        }
        
        .payment-methods .method-btn {
            padding: 12px;
            border: 2px solid #e0e0e0;
            background: white;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 500;
            text-align: center;
            transition: all 0.3s;
        }
        
        .payment-methods .method-btn:hover,
        .payment-methods .method-btn.active {
            border-color: #43a047;
            background: #e8f5e9;
            color: #2e7d32;
        }
        
        .payment-methods .method-btn i {
            display: block;
            font-size: 1.2rem;
            margin-bottom: 4px;
        }
        
        .payment-input {
            margin-bottom: 12px;
        }
        
        .payment-input label {
            display: block;
            font-weight: 500;
            margin-bottom: 6px;
            font-size: 0.9rem;
        }
        
        .payment-input input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
        }
        
        .payment-input input:focus {
            outline: none;
            border-color: #43a047;
        }
        
        .balance-display {
            background: #e8f5e9;
            padding: 12px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 16px;
        }
        
        .balance-display.negative {
            background: #ffebee;
        }
        
        .balance-display .balance-label {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 4px;
        }
        
        .balance-display .balance-amount {
            font-size: 1.3rem;
            font-weight: 700;
            color: #2e7d32;
        }
        
        .balance-display.negative .balance-amount {
            color: #f44336;
        }
        
        .complete-sale-btn {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #2e7d32, #43a047);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .complete-sale-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(46, 125, 50, 0.4);
        }
        
        .complete-sale-btn:disabled {
            background: #ccc;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        
        .empty-cart {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }
        
        .empty-cart i {
            font-size: 4rem;
            margin-bottom: 16px;
            color: #ddd;
        }
        
        .empty-cart p {
            font-size: 1rem;
        }

        .discount-input-group {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .discount-input-group input {
            flex: 1;
            padding: 10px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 0.95rem;
        }

        .discount-input-group .input-group-text {
            background: #f5f6fa;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 0 12px;
            font-weight: 500;
        }

        .customer-select {
            width: 100%;
            padding: 10px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 0.9rem;
            margin-bottom: 12px;
        }

        .customer-select:focus {
            outline: none;
            border-color: #43a047;
        }

        .today-sales-panel {
            display: none;
            background: white;
            border-bottom: 3px solid #43a047;
            max-height: 300px;
            overflow-y: auto;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .today-sales-panel.open {
            display: block;
        }

        .today-sales-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 20px;
            background: #e8f5e9;
            border-bottom: 1px solid #c8e6c9;
            position: sticky;
            top: 0;
            z-index: 5;
        }

        .today-sales-header h3 {
            font-size: 1rem;
            font-weight: 600;
            color: #2e7d32;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .today-sales-header .close-panel-btn {
            background: none;
            border: none;
            color: #666;
            font-size: 1.2rem;
            cursor: pointer;
            padding: 4px 8px;
            border-radius: 4px;
            transition: all 0.2s;
        }

        .today-sales-header .close-panel-btn:hover {
            background: #c8e6c9;
            color: #2e7d32;
        }

        .today-sales-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
        }

        .today-sales-table th {
            background: #f5f6fa;
            padding: 10px 16px;
            text-align: left;
            font-weight: 600;
            color: #555;
            border-bottom: 1px solid #e0e0e0;
            position: sticky;
            top: 0;
        }

        .today-sales-table td {
            padding: 10px 16px;
            border-bottom: 1px solid #f0f0f0;
            color: #333;
        }

        .today-sales-table tr:hover td {
            background: #f5f6fa;
        }

        .today-sales-table .sale-total {
            font-weight: 700;
            color: #2e7d32;
        }

        .today-sales-table .sale-status {
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .today-sales-table .sale-status.paid {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .today-sales-table .sale-status.partial {
            background: #fff3e0;
            color: #e65100;
        }

        .today-sales-table .sale-status.credit {
            background: #e3f2fd;
            color: #1565c0;
        }

        .today-sales-empty {
            text-align: center;
            padding: 30px;
            color: #999;
        }

        .receipt-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.6);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }

        .receipt-overlay.show {
            display: flex;
        }

        .receipt-modal {
            background: white;
            border-radius: 16px;
            padding: 0;
            width: 400px;
            max-width: 90vw;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            animation: receiptSlideIn 0.3s ease-out;
        }

        @keyframes receiptSlideIn {
            from { transform: translateY(-30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .receipt-header {
            background: linear-gradient(135deg, #2e7d32, #43a047);
            color: white;
            padding: 24px;
            text-align: center;
        }

        .receipt-header .receipt-icon {
            font-size: 3rem;
            margin-bottom: 8px;
        }

        .receipt-header h2 {
            font-size: 1.3rem;
            margin-bottom: 4px;
        }

        .receipt-header p {
            font-size: 0.85rem;
            opacity: 0.9;
        }

        .receipt-body {
            padding: 24px;
        }

        .receipt-items {
            margin-bottom: 16px;
        }

        .receipt-item {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            font-size: 0.9rem;
            border-bottom: 1px dashed #eee;
        }

        .receipt-item:last-child {
            border-bottom: none;
        }

        .receipt-item .item-qty-label {
            color: #666;
        }

        .receipt-totals {
            border-top: 2px solid #e0e0e0;
            padding-top: 12px;
            margin-top: 8px;
        }

        .receipt-totals .total-row {
            display: flex;
            justify-content: space-between;
            padding: 4px 0;
            font-size: 0.9rem;
        }

        .receipt-totals .total-row.grand-total {
            font-size: 1.15rem;
            font-weight: 700;
            color: #2e7d32;
            border-top: 2px solid #43a047;
            padding-top: 8px;
            margin-top: 4px;
        }

        .receipt-info {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            color: #888;
            margin-top: 16px;
            padding-top: 12px;
            border-top: 1px solid #eee;
        }

        .receipt-footer {
            padding: 16px 24px;
            background: #f5f6fa;
            display: flex;
            gap: 12px;
        }

        .receipt-footer .continue-btn {
            flex: 1;
            padding: 12px;
            background: linear-gradient(135deg, #2e7d32, #43a047);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .receipt-footer .continue-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(46, 125, 50, 0.4);
        }

        .receipt-redirect-note {
            text-align: center;
            font-size: 0.8rem;
            color: #999;
            padding: 0 24px 16px;
        }

        .receipt-salesperson {
            text-align: center;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px dashed #ddd;
            font-size: 0.85rem;
            color: #666;
        }

        .pos-toast-container {
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 99999;
            display: flex;
            flex-direction: column;
            gap: 8px;
            pointer-events: none;
        }

        .pos-toast {
            color: #fff;
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            gap: 8px;
            pointer-events: auto;
            animation: posToastIn 0.3s ease-out;
            max-width: 360px;
        }

        .pos-toast.success { background: #2e7d32; }
        .pos-toast.error { background: #d32f2f; }
        .pos-toast.warning { background: #f57c00; }
        .pos-toast.info { background: #1565c0; }

        @keyframes posToastIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .search-loading {
            display: inline-block;
            width: 16px;
            height: 16px;
            border: 2px solid #ccc;
            border-top-color: #43a047;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
            margin-left: 8px;
            vertical-align: middle;
        }

        @keyframes spin { to { transform: rotate(360deg); } }

        .keyboard-hint {
            font-size: 0.7rem;
            color: #999;
            text-align: center;
            padding: 4px;
        }

        .keyboard-hint kbd {
            background: #f0f0f0;
            border: 1px solid #ccc;
            border-radius: 3px;
            padding: 1px 5px;
            font-size: 0.65rem;
            font-family: monospace;
        }

        /* ==================== RESPONSIVE ==================== */

        /* Tablet (768px - 1024px) */
        @media (max-width: 1024px) {
            .pos-sidebar {
                width: 320px;
            }
            .pos-products {
                grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
                gap: 12px;
            }
            .pos-topbar h1 {
                font-size: 1.2rem;
            }
            .today-summary {
                font-size: 0.8rem;
                gap: 10px;
            }
        }

        /* Mobile (< 768px) */
        @media (max-width: 768px) {
            body {
                overflow: auto;
                height: auto;
            }
            .pos-topbar {
                padding: 10px 16px;
                flex-wrap: wrap;
                gap: 8px;
            }
            .pos-topbar h1 {
                font-size: 1rem;
                order: 2;
                width: 100%;
                text-align: center;
            }
            .pos-topbar .back-btn {
                font-size: 0.85rem;
                padding: 6px 12px;
            }
            .pos-topbar .user-info {
                gap: 8px;
                flex-wrap: wrap;
                justify-content: center;
                order: 3;
                width: 100%;
            }
            .today-summary {
                font-size: 0.75rem;
                padding: 4px 10px;
                gap: 8px;
            }
            .topbar-today-btn {
                font-size: 0.8rem;
                padding: 6px 12px;
            }
            .pos-stats-bar {
                padding: 6px 16px;
                gap: 16px;
                font-size: 0.75rem;
                flex-wrap: wrap;
            }
            .pos-container {
                flex-direction: column;
                height: auto;
                min-height: calc(100vh - 120px);
            }
            .pos-main {
                order: 1;
                padding: 12px;
                overflow-y: auto;
                max-height: none;
            }
            .pos-sidebar {
                width: 100%;
                order: 2;
                border-left: none;
                border-top: 2px solid #43a047;
                max-height: 50vh;
                overflow-y: auto;
            }
            .pos-search input {
                padding: 12px 16px;
                font-size: 1rem;
            }
            .pos-categories {
                gap: 6px;
                margin-bottom: 12px;
            }
            .pos-categories .cat-btn {
                padding: 8px 14px;
                font-size: 0.8rem;
            }
            .pos-products {
                grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
                gap: 10px;
                max-height: none;
                overflow-y: visible;
            }
            .product-card {
                padding: 12px;
            }
            .product-card .product-img {
                height: 80px;
            }
            .product-card .product-name {
                font-size: 0.8rem;
            }
            .product-card .product-price {
                font-size: 0.95rem;
            }
            .payment-methods {
                grid-template-columns: repeat(2, 1fr);
            }
            .complete-sale-btn {
                padding: 14px;
                font-size: 1rem;
            }
            .receipt-modal {
                width: 95vw;
                max-width: 360px;
            }
        }

        /* Small mobile (< 480px) */
        @media (max-width: 480px) {
            .pos-products {
                grid-template-columns: repeat(2, 1fr);
                gap: 8px;
            }
            .product-card .product-img {
                height: 60px;
            }
            .product-card .product-name {
                font-size: 0.75rem;
            }
            .product-card .product-price {
                font-size: 0.85rem;
            }
            .product-card .product-buying-price,
            .product-card .product-category-badge {
                display: none;
            }
            .payment-methods {
                grid-template-columns: repeat(2, 1fr);
            }
            .cart-item {
                padding: 8px;
                gap: 8px;
            }
            .cart-item .item-name {
                font-size: 0.8rem;
            }
            .cart-item .item-profit {
                display: none;
            }
        }
    </style>
</head>
<body class="pos-page">
    <div class="pos-topbar">
        <a href="<?= url('dashboard') ?>" class="back-btn">
            <i class="fas fa-arrow-left"></i> Dashboard
        </a>
        <h1><i class="fas fa-cash-register"></i> Point of Sale</h1>
        <div class="user-info">
            <div class="today-summary">
                <span class="today-count" id="todaySalesCount"><i class="fas fa-receipt"></i> <?= $_todayCount ?> sales</span>
                <span class="today-total" id="todaySalesTotal">UGX <?= number_format($_todayTotal, 0) ?></span>
            </div>
            <button class="topbar-today-btn" onclick="toggleTodaySales()">
                <i class="fas fa-calendar-day"></i> Today's Sales
            </button>
            <div class="clock" id="clock"></div>
            <div class="user-name">
                <i class="fas fa-user-circle"></i>
                <span class="user-name-text"><?= htmlspecialchars($_userName) ?></span>
                <span class="user-role-badge" style="background:rgba(255,255,255,0.2); padding:2px 8px; border-radius:10px; font-size:0.7rem; font-weight:600;"><?= Session::get('user_role', 'attendant') === 'admin' ? 'Admin' : 'Sales Person' ?></span>
            </div>
        </div>
    </div>

    <div class="pos-stats-bar" style="background:#fff; border-bottom:1px solid #e0e0e0; padding:8px 24px; display:flex; gap:24px; font-size:0.8rem; color:#666; overflow-x:auto;">
        <div><i class="fas fa-shopping-cart text-success"></i> <strong id="posStatTransactions">0</strong> transactions</div>
        <div><i class="fas fa-coins text-primary"></i> Total: <strong id="posStatTotal">UGX 0</strong></div>
        <div><i class="fas fa-money-bill-wave text-success"></i> Cash: <strong id="posStatCash">UGX 0</strong></div>
        <div><i class="fas fa-mobile-alt text-info"></i> MoMo: <strong id="posStatMM">UGX 0</strong></div>
        <div><i class="fas fa-users text-warning"></i> <strong id="posStatCustomers">0</strong> customers</div>
        <div><i class="fas fa-star text-danger"></i> Top: <strong id="posStatBestSeller">N/A</strong></div>
    </div>

    <div class="today-sales-panel" id="todaySalesPanel">
        <div class="today-sales-header">
            <h3><i class="fas fa-calendar-day"></i> Today's Sales (<?= $_todayCount ?>)</h3>
            <button class="close-panel-btn" onclick="toggleTodaySales()"><i class="fas fa-times"></i></button>
        </div>
        <?php if (!empty($_todaySales)): ?>
        <table class="today-sales-table">
            <thead>
                <tr>
                    <th>Time</th>
                    <th>Sale #</th>
                    <th>Customer</th>
                    <th>Sales Person</th>
                    <th>Total</th>
                    <th>Paid</th>
                    <th>Method</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_todaySales as $_ts): ?>
                <tr>
                    <td><?= date('H:i', strtotime($_ts['created_at'])) ?></td>
                    <td>#<?= htmlspecialchars($_ts['id']) ?></td>
                    <td><?= htmlspecialchars($_ts['customer_name'] ?? 'Walk-in') ?></td>
                    <td><i class="fas fa-user-tie text-success me-1"></i><?= htmlspecialchars($_ts['sales_person_name'] ?? 'N/A') ?></td>
                    <td class="sale-total">UGX <?= number_format((float)($_ts['total'] ?? 0), 0) ?></td>
                    <td>UGX <?= number_format((float)($_ts['amount_paid'] ?? 0), 0) ?></td>
                    <td><i class="fas fa-<?= $_ts['payment_method'] === 'cash' ? 'money-bill-wave' : ($_ts['payment_method'] === 'mobile_money' ? 'mobile-alt' : ($_ts['payment_method'] === 'bank' ? 'university' : 'file-invoice')) ?>"></i> <?= ucfirst(str_replace('_', ' ', $_ts['payment_method'])) ?></td>
                    <td>
                        <?php
                        $_statusClass = 'paid';
                        $_statusLabel = 'Paid';
                        if (isset($_ts['payment_status'])) {
                            if ($_ts['payment_status'] === 'partial' || (float)($_ts['amount_paid'] ?? 0) < (float)($_ts['total'] ?? 0)) {
                                $_statusClass = 'partial';
                                $_statusLabel = 'Partial';
                            } elseif ($_ts['payment_method'] === 'credit' || $_ts['payment_status'] === 'credit') {
                                $_statusClass = 'credit';
                                $_statusLabel = 'Credit';
                            }
                        }
                        ?>
                        <span class="sale-status <?= $_statusClass ?>"><?= $_statusLabel ?></span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="today-sales-empty">
            <i class="fas fa-receipt" style="font-size: 2rem; margin-bottom: 8px; display: block; color: #ddd;"></i>
            No sales recorded today yet.
        </div>
        <?php endif; ?>
    </div>

    <div class="pos-container">
        <div class="pos-main">
            <div class="pos-search">
                <input type="text" id="productSearch" placeholder="Search products by name or SKU..." onkeyup="filterProducts()">
            </div>

            <div class="pos-categories">
                <button class="cat-btn active" onclick="filterByCategory('all', this)">All Products</button>
                <?php foreach ($categories as $category): ?>
                    <button class="cat-btn" onclick="filterByCategory('<?= htmlspecialchars($category['id']) ?>', this)">
                        <?= htmlspecialchars($category['name']) ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="pos-products" id="productsGrid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card <?= $product['quantity_in_stock'] <= 0 ? 'out-of-stock' : '' ?>" 
                         data-id="<?= $product['id'] ?>"
                         data-name="<?= htmlspecialchars($product['name']) ?>"
                         data-price="<?= $product['selling_price'] ?>"
                         data-stock="<?= $product['quantity_in_stock'] ?>"
                         data-category="<?= $product['category_id'] ?>"
                         data-unit="<?= htmlspecialchars($product['unit']) ?>"
                         data-buying-price="<?= $product['buying_price'] ?? 0 ?>"
                         onclick="addToCart(this)">
                        <?php if (isset($categoryMap[$product['category_id']])): ?>
                            <span class="product-category-badge"><?= htmlspecialchars($categoryMap[$product['category_id']]) ?></span>
                        <?php endif; ?>
                        <div class="product-img">
                            <?php if (!empty($product['image'])): ?>
                                <img src="<?= asset('uploads/products/' . $product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
                            <?php else: ?>
                                <i class="fas fa-box"></i>
                            <?php endif; ?>
                        </div>
                        <div class="product-name" title="<?= htmlspecialchars($product['name']) ?>"><?= htmlspecialchars($product['name']) ?></div>
                        <div class="product-buying-price">Cost: <?= number_format($product['buying_price'] ?? 0, 2) ?></div>
                        <div class="product-price"><?= number_format($product['selling_price'], 2) ?></div>
                        <div class="product-stock <?= $product['quantity_in_stock'] <= 0 ? 'empty' : ($product['quantity_in_stock'] <= ($product['minimum_stock'] ?? 10) ? 'low' : '') ?>">
                            <?= $product['quantity_in_stock'] ?> <?= htmlspecialchars($product['unit']) ?> in stock
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="pos-sidebar">
            <div class="cart-header">
                <h3>
                    <i class="fas fa-shopping-cart"></i> Cart
                    <span class="item-count" id="cartCount">0</span>
                </h3>
                <button class="clear-btn" onclick="clearCart()">
                    <i class="fas fa-trash"></i> Clear
                </button>
            </div>

            <div class="cart-items" id="cartItems">
                <div class="empty-cart" id="emptyCartMsg">
                    <i class="fas fa-shopping-basket"></i>
                    <p>Cart is empty</p>
                </div>
            </div>

            <div class="cart-summary" id="cartSummary" style="display: none;">
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span id="subtotal">0.00</span>
                </div>
                <div class="summary-row">
                    <span>Discount</span>
                    <div class="discount-input-group">
                        <input type="number" id="discountAmount" value="0" min="0" max="100" step="1" onchange="calculateTotal()" onkeyup="calculateTotal()">
                        <span class="input-group-text">%</span>
                        <span id="discountDisplay" style="min-width:60px; text-align:right; color:#f44336; font-weight:600;">0.00</span>
                    </div>
                </div>
                <div class="summary-row">
                    <span>Tax (<?= number_format((float)\App\Core\Helper::getSetting('tax_rate', 0), 0) ?>%)</span>
                    <span id="taxAmount">0.00</span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span id="totalAmount">0.00</span>
                </div>
            </div>

            <div class="payment-section" id="paymentSection" style="display: none;">
                <div class="form-group">
                    <label>Customer</label>
                    <select id="customerId" class="customer-select">
                        <option value="">Walk-in Customer</option>
                        <?php foreach ($customers as $customer): ?>
                            <option value="<?= $customer['id'] ?>"><?= htmlspecialchars($customer['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="payment-methods">
                    <button type="button" class="method-btn active" onclick="selectPaymentMethod('cash', this)">
                        <i class="fas fa-money-bill-wave"></i> Cash
                    </button>
                    <button type="button" class="method-btn" onclick="selectPaymentMethod('mobile_money', this)">
                        <i class="fas fa-mobile-alt"></i> Mobile Money
                    </button>
                    <button type="button" class="method-btn" onclick="selectPaymentMethod('bank', this)">
                        <i class="fas fa-university"></i> Bank
                    </button>
                    <button type="button" class="method-btn" onclick="selectPaymentMethod('credit', this)">
                        <i class="fas fa-file-invoice"></i> Credit
                    </button>
                </div>

                <div class="payment-input">
                    <label>Amount Paid</label>
                    <input type="number" id="amountPaid" step="0.01" min="0" onkeyup="calculateBalance()" onchange="calculateBalance()" placeholder="0.00">
                </div>

                <div class="balance-display" id="balanceDisplay">
                    <div class="balance-label">Balance</div>
                    <div class="balance-amount" id="balanceAmount">0.00</div>
                </div>

                <button class="complete-sale-btn" id="completeSaleBtn" onclick="completeSale()" disabled>
                    <i class="fas fa-check-circle"></i> Complete Sale
                </button>
            </div>
        </div>
    </div>

    <div class="receipt-overlay" id="receiptOverlay">
        <div class="receipt-modal">
            <div class="receipt-header">
                <div class="receipt-icon"><i class="fas fa-check-circle"></i></div>
                <h2>Sale Completed!</h2>
                <p style="font-size:0.9rem; font-weight:600; margin-top:4px;" id="receiptBusinessName"><?= htmlspecialchars($businessName ?? 'LOMAM-MOT General Enterprises') ?></p>
                <p id="receiptSaleInfo"></p>
            </div>
            <div class="receipt-body">
                <div class="receipt-items" id="receiptItems"></div>
                <div class="receipt-totals" id="receiptTotals"></div>
                <div class="receipt-info">
                    <span id="receiptPaymentMethod"></span>
                    <span id="receiptDate"></span>
                </div>
                <div class="receipt-salesperson">
                    <i class="fas fa-user-tie" style="color:#2e7d32;"></i> Served by: <strong style="color:#333;"><?= htmlspecialchars($_userName) ?></strong>
                </div>
            </div>
            <div class="receipt-redirect-note" id="receiptRedirectNote">Redirecting in <span id="receiptCountdown">5</span>s...</div>
            <div class="receipt-footer">
                <button class="continue-btn" onclick="dismissReceipt()" style="flex:1;"><i class="fas fa-arrow-right"></i> Continue</button>
                <button class="continue-btn" onclick="printReceiptFromModal()" style="flex:1; background:linear-gradient(135deg,#1565c0,#42a5f5);"><i class="fas fa-print"></i> Print Receipt</button>
            </div>
        </div>
    </div>

    <form id="saleForm" method="POST" action="<?= url('sales') ?>" style="display: none;">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_csrfToken) ?>">
        <input type="hidden" name="customer_id" id="formCustomerId">
        <input type="hidden" name="payment_method" id="formPaymentMethod" value="cash">
        <input type="hidden" name="amount_paid" id="formAmountPaid">
        <input type="hidden" name="discount_percent" id="formDiscount">
        <input type="hidden" name="items" id="formItems">
    </form>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script>
        /* ==================== STATE ==================== */
        let cart = [];
        let paymentMethod = 'cash';
        const TAX_RATE = <?= (float)(\App\Core\Helper::getSetting('tax_rate', 0)) / 100 ?>;
        let receiptCountdownInterval = null;
        const CSRF_TOKEN = '<?= htmlspecialchars($_csrfToken) ?>';
        const BASE_URL_POS = '<?= url('') ?>';
        const BUSINESS_NAME = <?= json_encode($businessName ?? 'LOMAM-MOT General Enterprises') ?>;
        const BUSINESS_ADDRESS = <?= json_encode($businessAddress ?? '') ?>;
        const BUSINESS_PHONE = <?= json_encode($businessPhone ?? '') ?>;
        const RECEIPT_FOOTER = <?= json_encode($receiptFooter ?? 'Thank you for your purchase!') ?>;
        const ATTENDANT_NAME = <?= json_encode($_userName) ?>;

        /* ==================== TOAST (Step 6) ==================== */
        function showToast(message, type = 'success', duration = 3000) {
            let container = document.getElementById('posToastContainer');
            if (!container) {
                container = document.createElement('div');
                container.id = 'posToastContainer';
                container.className = 'pos-toast-container';
                document.body.appendChild(container);
            }
            const icons = { success: 'fa-check-circle', error: 'fa-exclamation-circle', warning: 'fa-exclamation-triangle', info: 'fa-info-circle' };
            const toast = document.createElement('div');
            toast.className = 'pos-toast ' + type;
            toast.innerHTML = '<i class="fas ' + (icons[type] || icons.info) + '"></i> <span>' + escapeHtml(message) + '</span>';
            container.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(100%)';
                toast.style.transition = 'all 0.3s ease-in';
                setTimeout(() => toast.remove(), 300);
            }, duration);
        }

        function escapeHtml(str) {
            if (!str) return '';
            const d = document.createElement('div');
            d.textContent = str;
            return d.innerHTML;
        }

        /* ==================== CLOCK ==================== */
        function updateClock() {
            const now = new Date();
            document.getElementById('clock').textContent = now.toLocaleDateString('en-US', { weekday: 'short', hour: '2-digit', minute: '2-digit', second: '2-digit' });
        }
        setInterval(updateClock, 1000);
        updateClock();

        /* ==================== POS STATS ==================== */
        function loadPosStats() {
            fetch(BASE_URL_POS + '/api/sales/pos-stats')
                .then(r => r.json())
                .then(data => {
                    if (data.today) {
                        const t = data.today;
                        document.getElementById('posStatTransactions').textContent = t.transactions;
                        document.getElementById('posStatTotal').textContent = 'UGX ' + Number(t.total_sales).toLocaleString();
                        document.getElementById('posStatCash').textContent = 'UGX ' + Number(t.cash_sales).toLocaleString();
                        document.getElementById('posStatMM').textContent = 'UGX ' + Number(t.mm_sales).toLocaleString();
                        document.getElementById('posStatCustomers').textContent = t.customers_served;
                        document.getElementById('posStatBestSeller').textContent = t.best_seller;
                        document.getElementById('todaySalesCount').textContent = t.transactions + ' sales';
                        document.getElementById('todaySalesTotal').textContent = 'UGX ' + Number(t.total_sales).toLocaleString();
                    }
                })
                .catch(() => {});
        }
        loadPosStats();
        setInterval(loadPosStats, 30000);

        function toggleTodaySales() {
            document.getElementById('todaySalesPanel').classList.toggle('open');
        }

        /* ==================== PRODUCT FILTERING (Step 8: AJAX) ==================== */
        let searchTimeout = null;

        function filterProducts() {
            const search = document.getElementById('productSearch').value.toLowerCase();
            const cards = document.querySelectorAll('.product-card');
            const activeCat = document.querySelector('.pos-categories .cat-btn.active');
            const category = activeCat ? activeCat.getAttribute('onclick').match(/'([^']+)'/)[1] : 'all';

            cards.forEach(card => {
                const name = card.getAttribute('data-name').toLowerCase();
                const catId = card.getAttribute('data-category');
                const matchSearch = name.includes(search);
                const matchCategory = category === 'all' || catId === category;
                card.style.display = (matchSearch && matchCategory) ? '' : 'none';
            });

            /* AJAX search for large catalogs — fallback to client-side */
            if (search.length >= 2) {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    fetch(BASE_URL_POS + '/api/products/search?q=' + encodeURIComponent(search))
                        .then(r => r.json())
                        .then(data => {
                            if (data.products && data.products.length > 0) {
                                const grid = document.getElementById('productsGrid');
                                const existingIds = new Set();
                                grid.querySelectorAll('.product-card').forEach(c => existingIds.add(c.getAttribute('data-id')));

                                data.products.forEach(p => {
                                    if (!existingIds.has(String(p.id))) {
                                        const card = createProductCard(p);
                                        grid.insertAdjacentHTML('beforeend', card);
                                    }
                                });
                            }
                        })
                        .catch(() => {});
                }, 400);
            }
        }

        function createProductCard(p) {
            const outOfStock = parseInt(p.quantity_in_stock) <= 0;
            const catBadge = p.category_name ? '<span class="product-category-badge">' + escapeHtml(p.category_name) + '</span>' : '';
            return '<div class="product-card ' + (outOfStock ? 'out-of-stock' : '') + '" data-id="' + p.id + '" data-name="' + escapeHtml(p.name) + '" data-price="' + p.selling_price + '" data-stock="' + p.quantity_in_stock + '" data-category="" data-unit="' + escapeHtml(p.unit || 'piece') + '" data-buying-price="' + (p.buying_price || 0) + '" onclick="addToCart(this)">' +
                catBadge +
                '<div class="product-img"><i class="fas fa-box"></i></div>' +
                '<div class="product-name" title="' + escapeHtml(p.name) + '">' + escapeHtml(p.name) + '</div>' +
                '<div class="product-buying-price">Cost: ' + Number(p.buying_price || 0).toFixed(2) + '</div>' +
                '<div class="product-price">' + Number(p.selling_price).toFixed(2) + '</div>' +
                '<div class="product-stock ' + (outOfStock ? 'empty' : '') + '">' + p.quantity_in_stock + ' ' + escapeHtml(p.unit || 'piece') + ' in stock</div>' +
                '</div>';
        }

        function filterByCategory(category, btn) {
            document.querySelectorAll('.pos-categories .cat-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            filterProducts();
        }

        /* ==================== CART MANAGEMENT ==================== */
        function addToCart(el) {
            if (el.classList.contains('out-of-stock')) {
                showToast('This product is out of stock', 'warning');
                return;
            }

            const id = el.getAttribute('data-id');
            const name = el.getAttribute('data-name');
            const price = parseFloat(el.getAttribute('data-price'));
            const stock = parseInt(el.getAttribute('data-stock'));
            const unit = el.getAttribute('data-unit');
            const buyingPrice = parseFloat(el.getAttribute('data-buying-price')) || 0;

            const existing = cart.find(item => item.id === id);
            if (existing) {
                if (existing.qty < stock) {
                    existing.qty++;
                } else {
                    showToast('Maximum stock reached for ' + name, 'warning');
                    return;
                }
            } else {
                cart.push({ id, name, price, stock, unit, qty: 1, buyingPrice });
            }
            renderCart();
        }

        function updateQty(id, delta) {
            const item = cart.find(i => i.id === id);
            if (item) {
                item.qty += delta;
                if (item.qty <= 0) {
                    cart = cart.filter(i => i.id !== id);
                } else if (item.qty > item.stock) {
                    item.qty = item.stock;
                    showToast('Cannot exceed available stock', 'warning');
                }
            }
            renderCart();
        }

        function removeItem(id) {
            const item = cart.find(i => i.id === id);
            if (item) showToast(item.name + ' removed', 'info', 1500);
            cart = cart.filter(i => i.id !== id);
            renderCart();
        }

        function clearCart() {
            if (cart.length === 0) return;
            cart = [];
            renderCart();
            showToast('Cart cleared', 'info', 1500);
        }

        function renderCart() {
            const container = document.getElementById('cartItems');
            const countEl = document.getElementById('cartCount');
            const summaryEl = document.getElementById('cartSummary');
            const paymentEl = document.getElementById('paymentSection');

            countEl.textContent = cart.reduce((sum, i) => sum + i.qty, 0);

            if (cart.length === 0) {
                container.innerHTML = '<div class="empty-cart" id="emptyCartMsg"><i class="fas fa-shopping-basket"></i><p>Cart is empty</p></div>';
                summaryEl.style.display = 'none';
                paymentEl.style.display = 'none';
                return;
            }

            summaryEl.style.display = 'block';
            paymentEl.style.display = 'block';

            let html = '';
            cart.forEach(item => {
                const total = item.price * item.qty;
                const margin = ((item.price - item.buyingPrice) * item.qty).toFixed(2);
                const marginClass = parseFloat(margin) > 0 ? 'color: #2e7d32;' : (parseFloat(margin) < 0 ? 'color: #f44336;' : '');
                html += '<div class="cart-item">' +
                    '<div class="item-details">' +
                        '<div class="item-name">' + escapeHtml(item.name) + '</div>' +
                        '<div class="item-price">' + item.price.toFixed(2) + ' / ' + escapeHtml(item.unit) + '</div>' +
                        '<div class="item-profit" style="' + marginClass + '">Cost: ' + item.buyingPrice.toFixed(2) + ' | Margin: ' + margin + '</div>' +
                    '</div>' +
                    '<div class="qty-controls">' +
                        '<button class="qty-btn minus" onclick="updateQty(\'' + item.id + '\', -1)">-</button>' +
                        '<span class="item-qty">' + item.qty + '</span>' +
                        '<button class="qty-btn plus" onclick="updateQty(\'' + item.id + '\', 1)">+</button>' +
                    '</div>' +
                    '<div class="item-total">' + total.toFixed(2) + '</div>' +
                    '<button class="remove-btn" onclick="removeItem(\'' + item.id + '\')"><i class="fas fa-times-circle"></i></button>' +
                '</div>';
            });
            container.innerHTML = html;
            calculateTotal();
        }

        /* ==================== TOTALS (Step 13: Fix subtotal) ==================== */
        function calculateTotal() {
            const rawSubtotal = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            const discountPercent = parseFloat(document.getElementById('discountAmount').value) || 0;
            const discountAmount = rawSubtotal * (discountPercent / 100);
            const subtotalAfterDiscount = rawSubtotal - discountAmount;
            const tax = subtotalAfterDiscount * TAX_RATE;
            const total = subtotalAfterDiscount + tax;

            document.getElementById('subtotal').textContent = rawSubtotal.toFixed(2);
            document.getElementById('discountDisplay').textContent = discountAmount > 0 ? '-' + discountAmount.toFixed(2) : '0.00';
            document.getElementById('taxAmount').textContent = tax.toFixed(2);
            document.getElementById('totalAmount').textContent = total.toFixed(2);

            calculateBalance();
        }

        function calculateBalance() {
            const total = parseFloat(document.getElementById('totalAmount').textContent);
            const paid = parseFloat(document.getElementById('amountPaid').value) || 0;
            const balance = paid - total;

            const display = document.getElementById('balanceDisplay');
            const amount = document.getElementById('balanceAmount');

            if (balance < 0) {
                display.classList.add('negative');
                amount.textContent = balance.toFixed(2);
            } else {
                display.classList.remove('negative');
                amount.textContent = '+' + balance.toFixed(2);
            }

            if (paymentMethod === 'credit') {
                document.getElementById('completeSaleBtn').disabled = (cart.length === 0);
            } else {
                document.getElementById('completeSaleBtn').disabled = (paid < total || cart.length === 0);
            }
        }

        function selectPaymentMethod(method, btn) {
            paymentMethod = method;
            document.querySelectorAll('.method-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            document.getElementById('formPaymentMethod').value = method;

            if (method === 'credit') {
                document.getElementById('amountPaid').value = '0';
            } else {
                const total = parseFloat(document.getElementById('totalAmount').textContent);
                document.getElementById('amountPaid').value = total.toFixed(2);
            }
            calculateBalance();
        }

        /* ==================== COMPLETE SALE ==================== */
        function completeSale() {
            if (cart.length === 0) {
                showToast('Cart is empty', 'warning');
                return;
            }

            const total = parseFloat(document.getElementById('totalAmount').textContent);
            const paid = parseFloat(document.getElementById('amountPaid').value) || 0;

            if (paymentMethod !== 'credit' && paid < total) {
                showToast('Amount paid is less than total!', 'error');
                return;
            }

            if (paymentMethod === 'credit' && document.getElementById('customerId').value === '') {
                showToast('Please select a customer for credit sales', 'error');
                return;
            }

            const saleCart = [...cart];
            const saleCustomer = document.getElementById('customerId').options[document.getElementById('customerId').selectedIndex].text;
            const saleDiscount = parseFloat(document.getElementById('discountAmount').value) || 0;

            showReceipt(saleCart, total, paid, paymentMethod, saleCustomer, saleDiscount);

            document.getElementById('formCustomerId').value = document.getElementById('customerId').value;
            document.getElementById('formAmountPaid').value = paid;
            document.getElementById('formDiscount').value = document.getElementById('discountAmount').value || 0;
            document.getElementById('formItems').value = JSON.stringify(cart.map(item => ({
                product_id: item.id,
                quantity: item.qty,
                unit_price: item.price
            })));
        }

        /* ==================== RECEIPT (Step 7: Business-aware) ==================== */
        function showReceipt(items, total, paid, method, customer, discount) {
            const overlay = document.getElementById('receiptOverlay');
            const methodLabels = { cash: 'Cash', mobile_money: 'Mobile Money', bank: 'Bank Transfer', credit: 'Credit' };
            const now = new Date();

            document.getElementById('receiptSaleInfo').textContent = 'Sale #' + Math.floor(1000 + Math.random() * 9000);

            let itemsHtml = '';
            items.forEach(item => {
                itemsHtml += '<div class="receipt-item">' +
                    '<span>' + escapeHtml(item.name) + ' <span class="item-qty-label">x' + item.qty + '</span></span>' +
                    '<span>' + (item.price * item.qty).toFixed(2) + '</span>' +
                '</div>';
            });
            document.getElementById('receiptItems').innerHTML = itemsHtml;

            const discountAmount = total * discount / 100;
            let totalsHtml = '<div class="total-row"><span>Subtotal</span><span>' + cart.reduce((s, i) => s + i.price * i.qty, 0).toFixed(2) + '</span></div>';
            if (discount > 0) {
                totalsHtml += '<div class="total-row"><span>Discount (' + discount + '%)</span><span>-' + discountAmount.toFixed(2) + '</span></div>';
            }
            totalsHtml += '<div class="total-row"><span>Amount Paid</span><span>' + paid.toFixed(2) + '</span></div>';
            if (paid > total) {
                totalsHtml += '<div class="total-row"><span>Change</span><span>' + (paid - total).toFixed(2) + '</span></div>';
            }
            totalsHtml += '<div class="total-row grand-total"><span>Total</span><span>' + total.toFixed(2) + '</span></div>';
            document.getElementById('receiptTotals').innerHTML = totalsHtml;

            document.getElementById('receiptPaymentMethod').innerHTML = '<i class="fas fa-credit-card"></i> ' + (methodLabels[method] || method);
            document.getElementById('receiptDate').innerHTML = '<i class="fas fa-clock"></i> ' + now.toLocaleTimeString();
            document.getElementById('receiptBusinessName').textContent = BUSINESS_NAME;

            overlay.classList.add('show');

            let countdown = 5;
            document.getElementById('receiptCountdown').textContent = countdown;
            receiptCountdownInterval = setInterval(() => {
                countdown--;
                document.getElementById('receiptCountdown').textContent = countdown;
                if (countdown <= 0) {
                    clearInterval(receiptCountdownInterval);
                    document.getElementById('saleForm').submit();
                }
            }, 1000);
        }

        function dismissReceipt() {
            if (receiptCountdownInterval) clearInterval(receiptCountdownInterval);
            document.getElementById('receiptOverlay').classList.remove('show');
            document.getElementById('saleForm').submit();
        }

        /* Step 12: Print receipt from modal */
        function printReceiptFromModal() {
            if (receiptCountdownInterval) clearInterval(receiptCountdownInterval);

            let receiptHtml = '<div class="center"><p style="font-size:16px;font-weight:bold;">' + escapeHtml(BUSINESS_NAME) + '</p>';
            if (BUSINESS_ADDRESS) receiptHtml += '<p>' + escapeHtml(BUSINESS_ADDRESS) + '</p>';
            if (BUSINESS_PHONE) receiptHtml += '<p>Tel: ' + escapeHtml(BUSINESS_PHONE) + '</p>';
            receiptHtml += '</div>';
            receiptHtml += '<div class="divider"></div>';
            receiptHtml += '<p><b>Served by:</b> ' + escapeHtml(ATTENDANT_NAME) + '</p>';
            receiptHtml += '<p><b>Date:</b> ' + new Date().toLocaleDateString('en-UG') + '  <b>Time:</b> ' + new Date().toLocaleTimeString('en-UG') + '</p>';
            receiptHtml += '<div class="divider"></div>';
            receiptHtml += '<table><tr><th>Item</th><th style="text-align:center;">Qty</th><th style="text-align:right;">Total</th></tr>';
            cart.forEach(item => {
                receiptHtml += '<tr><td>' + escapeHtml(item.name) + '</td><td style="text-align:center;">' + item.qty + '</td><td style="text-align:right;">' + (item.price * item.qty).toFixed(2) + '</td></tr>';
            });
            receiptHtml += '</table>';
            receiptHtml += '<div class="double-divider"></div>';

            const rawSubtotal = cart.reduce((s, i) => s + i.price * i.qty, 0);
            const disc = parseFloat(document.getElementById('discountAmount').value) || 0;
            const discAmt = rawSubtotal * (disc / 100);
            const total = parseFloat(document.getElementById('totalAmount').textContent);
            const paid = parseFloat(document.getElementById('amountPaid').value) || 0;

            receiptHtml += '<p>Subtotal: ' + rawSubtotal.toFixed(2) + '</p>';
            if (discAmt > 0) receiptHtml += '<p>Discount: -' + discAmt.toFixed(2) + '</p>';
            receiptHtml += '<p style="font-size:14px;font-weight:bold;border-top:2px solid #000;padding-top:4px;">TOTAL: ' + total.toFixed(2) + '</p>';
            receiptHtml += '<p>Paid (' + (paymentMethod === 'mobile_money' ? 'Mobile Money' : paymentMethod.charAt(0).toUpperCase() + paymentMethod.slice(1)) + '): ' + paid.toFixed(2) + '</p>';
            if (paid > total) receiptHtml += '<p>Change: ' + (paid - total).toFixed(2) + '</p>';
            receiptHtml += '<div class="divider"></div>';
            receiptHtml += '<div class="footer-note"><p>' + escapeHtml(RECEIPT_FOOTER) + '</p></div>';

            const win = window.open('', '_blank', 'width=400,height=600');
            if (win) {
                win.document.write('<!DOCTYPE html><html><head><title>Receipt</title><style>body{font-family:"Courier New",monospace;font-size:12px;padding:10px;width:300px;margin:0 auto;}.center{text-align:center;}.right{text-align:right;}table{width:100%;border-collapse:collapse;}th,td{padding:3px 0;text-align:left;}.divider{border-top:1px dashed #000;margin:8px 0;}.double-divider{border-top:2px solid #000;margin:8px 0;}.footer-note{text-align:center;margin-top:10px;font-size:11px;}@media print{body{padding:0;}}</style></head><body>' + receiptHtml + '</body></html>');
                win.document.close();
                win.focus();
                setTimeout(() => { win.print(); }, 400);
            } else {
                showToast('Pop-up blocked. Allow pop-ups to print.', 'warning');
            }

            /* Submit form to continue */
            document.getElementById('saleForm').submit();
        }

        /* ==================== KEYBOARD SHORTCUTS (Step 11) ==================== */
        document.addEventListener('keydown', function(e) {
            const tag = e.target.tagName;
            const isInput = (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT');

            /* F2 = Focus search */
            if (e.key === 'F2') {
                e.preventDefault();
                document.getElementById('productSearch').focus();
            }

            /* F9 = Complete sale */
            if (e.key === 'F9') {
                e.preventDefault();
                completeSale();
            }

            /* Escape = Clear search or close receipt */
            if (e.key === 'Escape') {
                const overlay = document.getElementById('receiptOverlay');
                if (overlay.classList.contains('show')) {
                    dismissReceipt();
                } else if (isInput) {
                    document.getElementById('productSearch').value = '';
                    filterProducts();
                    document.getElementById('productSearch').blur();
                }
            }

            /* Delete (when not in input) = Remove last cart item */
            if (e.key === 'Delete' && !isInput && cart.length > 0) {
                e.preventDefault();
                removeItem(cart[cart.length - 1].id);
            }
        });
    </script>
    <div class="keyboard-hint no-print">
        <kbd>F2</kbd> Search &nbsp; <kbd>F9</kbd> Complete Sale &nbsp; <kbd>Esc</kbd> Clear/Close &nbsp; <kbd>Del</kbd> Remove Last Item
    </div>
</body>
</html>
