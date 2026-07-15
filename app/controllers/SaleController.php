<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\Customer;
use App\Models\CustomerPayment;
use App\Models\FinancialTransaction;
use App\Models\Setting;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Helper;

class SaleController extends Controller
{
    private $saleModel;
    private $saleItemModel;
    private $productModel;
    private $customerModel;
    private $customerPaymentModel;
    private $financialTransactionModel;
    private $settingModel;

    public function __construct()
    {
        $this->saleModel = new Sale();
        $this->saleItemModel = new SaleItem();
        $this->productModel = new Product();
        $this->customerModel = new Customer();
        $this->customerPaymentModel = new CustomerPayment();
        $this->financialTransactionModel = new FinancialTransaction();
        $this->settingModel = new Setting();
    }

    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;
        $search = trim($_GET['search'] ?? '');
        $dateFrom = $_GET['date_from'] ?? null;
        $dateTo = $_GET['date_to'] ?? null;

        $result = $this->saleModel->getPaginated($page, $perPage, $search, $dateFrom, $dateTo);

        $data = [
            'sales' => $result['data'],
            'currentPage' => $result['page'],
            'totalPages' => $result['totalPages'],
            'totalSales' => $result['total'],
            'search' => $search,
            'dateFrom' => $dateFrom ?? '',
            'dateTo' => $dateTo ?? '',
            'todaySales' => $this->saleModel->getTotalByDate(date('Y-m-d')),
            'paymentFilter' => $_GET['payment'] ?? '',
        ];

        $this->view('sales/index', $data);
    }

    public function create(): void
    {
        $products = $this->productModel->searchWithStock('');
        $customers = $this->customerModel->allActive();
        $receiptNumber = Helper::generateNumber('SAL', 'sales', 'sale_number');

        $db = \App\Core\Database::getInstance();
        $categories = $db->fetchAll("SELECT id, name FROM categories WHERE is_active = 1 ORDER BY name");

        $data = [
            'products' => $products,
            'customers' => $customers,
            'categories' => $categories,
            'receiptNumber' => $receiptNumber,
            'businessName' => Helper::getSetting('business_name', 'LOMAM-MOT General Enterprises'),
            'businessAddress' => Helper::getSetting('business_address', ''),
            'businessPhone' => Helper::getSetting('business_phone', ''),
            'receiptFooter' => Helper::getSetting('receipt_footer', 'Thank you for your purchase!'),
            'layout' => null,
        ];

        $this->view('sales/create', $data);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/sales/create');
            return;
        }

        $input = $this->getInput();

        $itemsRaw = $input['items'] ?? '[]';
        if (is_string($itemsRaw)) {
            $items = json_decode($itemsRaw, true);
        } else {
            $items = $itemsRaw;
        }

        if (empty($items) || !is_array($items)) {
            Session::flash('error', 'Please add at least one item to the sale.');
            $this->redirect('/sales/create');
            return;
        }

        $subtotal = 0;
        $totalDiscount = 0;
        $validatedItems = [];

        foreach ($items as $item) {
            $product = $this->productModel->find((int)($item['product_id'] ?? 0));
            if (!$product) {
                Session::flash('error', 'Product not found.');
                $this->redirect('/sales/create');
                return;
            }

            $quantity = (int)($item['quantity'] ?? 0);
            if ($quantity <= 0) {
                Session::flash('error', 'Invalid quantity for product: ' . $product['name']);
                $this->redirect('/sales/create');
                return;
            }

            if ($quantity > $product['quantity_in_stock']) {
                Session::flash('error', 'Insufficient stock for ' . $product['name'] . '. Available: ' . $product['quantity_in_stock']);
                $this->redirect('/sales/create');
                return;
            }

            $unitPrice = (float)($item['unit_price'] ?? 0);
            $discount = (float)($item['discount'] ?? 0);
            $itemTotal = ($unitPrice * $quantity) - $discount;

            $validatedItems[] = [
                'product_id' => $product['id'],
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'buying_price' => $product['buying_price'],
                'total' => $itemTotal,
                'created_at' => date('Y-m-d H:i:s'),
            ];

            $subtotal += $unitPrice * $quantity;
            $totalDiscount += $discount;
        }

        $taxRate = (float)Helper::getSetting('tax_rate', 0);
        $taxAmount = ($subtotal - $totalDiscount) * ($taxRate / 100);
        $totalAmount = ($subtotal - $totalDiscount) + $taxAmount;

        $customerId = (int)($input['customer_id'] ?? 0);
        $paymentMethod = $input['payment_method'] ?? 'cash';
        $amountPaid = (float)($input['amount_paid'] ?? 0);

        $validMethods = ['cash', 'mobile_money', 'credit', 'bank'];
        if (!in_array($paymentMethod, $validMethods)) {
            $paymentMethod = 'cash';
        }

        $isCredit = ($paymentMethod === 'credit' || $amountPaid < $totalAmount);

        if ($isCredit) {
            $amountPaid = min($amountPaid, $totalAmount);
        } else {
            $amountPaid = $totalAmount;
        }

        $paymentStatus = 'paid';
        if ($isCredit && $amountPaid > 0) {
            $paymentStatus = 'partial';
        } elseif ($isCredit && $amountPaid == 0) {
            $paymentStatus = 'unpaid';
        }

        $saleNumber = Helper::generateNumber('SAL', 'sales', 'sale_number');
        $userId = $_SESSION['user_id'] ?? 1;

        $saleData = [
            'sale_number' => $saleNumber,
            'customer_id' => $customerId > 0 ? $customerId : null,
            'subtotal' => $subtotal,
            'discount' => $totalDiscount,
            'tax' => $taxAmount,
            'total' => $totalAmount,
            'amount_paid' => $amountPaid,
            'payment_method' => $paymentMethod,
            'payment_status' => $paymentStatus,
            'notes' => trim($input['notes'] ?? ''),
            'created_by' => $userId,
            'created_at' => date('Y-m-d H:i:s'),
            'items' => $validatedItems,
        ];

        try {
            $saleId = $this->saleModel->createSale($saleData);
        } catch (\Exception $e) {
            Session::flash('error', 'Failed to create sale: ' . $e->getMessage());
            $this->redirect('/sales/create');
            return;
        }

        if ($amountPaid > 0 && $customerId > 0) {
            try {
                $this->customerPaymentModel->recordPayment(
                    $customerId,
                    $amountPaid,
                    $paymentMethod,
                    $saleNumber,
                    'Payment for sale ' . $saleNumber,
                    (int)$saleId,
                    $userId
                );
            } catch (\Exception $e) {
                // Payment recording failed but sale was created
            }
        }

        Helper::logActivity("Created sale: {$saleNumber} - Total: " . Helper::formatMoney($totalAmount));
        Session::flash('success', 'Sale completed! ' . $saleNumber . ' — Total: ' . Helper::formatMoney($totalAmount));
        $this->redirect('/sales/create');
    }

    public function show(int $id): void
    {
        $sale = $this->saleModel->find($id);
        if (!$sale) {
            Session::flash('error', 'Sale not found.');
            $this->redirect('/sales');
            return;
        }

        $items = $this->saleItemModel->getBySale($id);
        $customer = $sale['customer_id'] ? $this->customerModel->find($sale['customer_id']) : null;
        $payments = $this->customerPaymentModel->getBySale($id);

        $db = \App\Core\Database::getInstance();
        $attendant = $db->fetch("SELECT id, full_name as name FROM users WHERE id = ?", [$sale['created_by']]);

        $data = [
            'sale' => $sale,
            'items' => $items,
            'customer' => $customer,
            'payments' => $payments,
            'attendant' => $attendant,
        ];

        $this->view('sales/show', $data);
    }

    public function receipt(int $id): void
    {
        $sale = $this->saleModel->find($id);
        if (!$sale) {
            Session::flash('error', 'Sale not found.');
            $this->redirect('/sales');
            return;
        }

        $items = $this->saleItemModel->getBySale($id);
        $customer = $sale['customer_id'] ? $this->customerModel->find($sale['customer_id']) : null;
        $businessName = Helper::getSetting('business_name', 'LOMAM-MOT Agro Inputs');
        $businessAddress = Helper::getSetting('business_address', '');
        $businessPhone = Helper::getSetting('business_phone', '');
        $receiptFooter = Helper::getSetting('receipt_footer', 'Thank you for your purchase!');

        $data = [
            'sale' => $sale,
            'items' => $items,
            'customer' => $customer,
            'businessName' => $businessName,
            'businessAddress' => $businessAddress,
            'businessPhone' => $businessPhone,
            'receiptFooter' => $receiptFooter,
        ];

        $this->view('sales/receipt', $data);
    }

    public function daily(): void
    {
        $date = $_GET['date'] ?? date('Y-m-d');
        $sales = $this->saleModel->getByDate($date);
        $totalAmount = $this->saleModel->getTotalByDate($date);
        $totalPaid = $this->saleModel->getTotalPaidByDate($date);
        $totalDue = $totalAmount - $totalPaid;

        $data = [
            'date' => $date,
            'sales' => $sales,
            'totalAmount' => Helper::formatMoney($totalAmount),
            'totalPaid' => Helper::formatMoney($totalPaid),
            'totalDue' => Helper::formatMoney($totalDue),
            'salesCount' => count($sales),
        ];

        $this->view('sales/daily', $data);
    }

    public function weekly(): void
    {
        $weekStart = $_GET['start'] ?? date('Y-m-d', strtotime('monday this week'));
        $weekEnd = $_GET['end'] ?? date('Y-m-d', strtotime('sunday this week'));

        $sales = $this->saleModel->getByDateRange($weekStart, $weekEnd);
        $totalAmount = $this->saleModel->getTotalByDateRange($weekStart, $weekEnd);

        $dailyBreakdown = [];
        $current = strtotime($weekStart);
        $end = strtotime($weekEnd);
        while ($current <= $end) {
            $day = date('Y-m-d', $current);
            $dailyBreakdown[$day] = [
                'total' => $this->saleModel->getTotalByDate($day),
                'count' => $this->saleModel->countByDate($day),
            ];
            $current = strtotime('+1 day', $current);
        }

        $data = [
            'weekStart' => $weekStart,
            'weekEnd' => $weekEnd,
            'sales' => $sales,
            'totalAmount' => Helper::formatMoney($totalAmount),
            'dailyBreakdown' => $dailyBreakdown,
        ];

        $this->view('sales/weekly', $data);
    }

    public function monthly(): void
    {
        $month = $_GET['month'] ?? date('Y-m');
        $monthStart = $month . '-01';
        $monthEnd = date('Y-m-t', strtotime($monthStart));

        $sales = $this->saleModel->getByDateRange($monthStart, $monthEnd);
        $totalAmount = $this->saleModel->getTotalByDateRange($monthStart, $monthEnd);

        $data = [
            'month' => $month,
            'monthStart' => $monthStart,
            'monthEnd' => $monthEnd,
            'sales' => $sales,
            'totalAmount' => Helper::formatMoney($totalAmount),
            'salesCount' => count($sales),
        ];

        $this->view('sales/monthly', $data);
    }

    public function printReceipt(int $id): void
    {
        $sale = $this->saleModel->find($id);
        if (!$sale) {
            $this->json(['error' => 'Sale not found'], 404);
            return;
        }

        $items = $this->saleItemModel->getBySale($id);
        $customer = $sale['customer_id'] ? $this->customerModel->find($sale['customer_id']) : null;
        $businessName = Helper::getSetting('business_name', 'LOMAM-MOT Agro Inputs');
        $businessAddress = Helper::getSetting('business_address', '');
        $businessPhone = Helper::getSetting('business_phone', '');
        $receiptFooter = Helper::getSetting('receipt_footer', 'Thank you for your purchase!');

        $html = '<!DOCTYPE html><html><head><title>Receipt - ' . htmlspecialchars($sale['sale_number']) . '</title>';
        $html .= '<style>';
        $html .= 'body{font-family:monospace;font-size:12px;margin:0;padding:20px;width:300px;margin:0 auto;}';
        $html .= '.center{text-align:center;}.right{text-align:right;}';
        $html .= 'table{width:100%;border-collapse:collapse;}';
        $html .= 'th,td{padding:4px 0;text-align:left;}';
        $html .= '.border-top{border-top:1px dashed #000;}';
        $html .= '.total{font-weight:bold;font-size:14px;}';
        $html .= '</style></head><body>';
        $html .= '<div class="center"><h2>' . htmlspecialchars($businessName) . '</h2>';
        if ($businessAddress) $html .= '<p>' . htmlspecialchars($businessAddress) . '</p>';
        if ($businessPhone) $html .= '<p>' . htmlspecialchars($businessPhone) . '</p>';
        $html .= '<p>Receipt: ' . htmlspecialchars($sale['sale_number']) . '</p>';
        $html .= '<p>Date: ' . date('d M Y H:i', strtotime($sale['created_at'])) . '</p></div>';
        $html .= '<div class="border-top"></div>';
        if ($customer) {
            $html .= '<p>Customer: ' . htmlspecialchars($customer['name']) . '</p>';
        }
        $html .= '<table><tr><th>Item</th><th>Qty</th><th>Price</th><th class="right">Total</th></tr>';
        foreach ($items as $item) {
            $html .= '<tr><td>' . htmlspecialchars($item['product_name'] ?? '') . '</td>';
            $html .= '<td>' . $item['quantity'] . '</td>';
            $html .= '<td>' . Helper::formatMoney($item['unit_price']) . '</td>';
            $html .= '<td class="right">' . Helper::formatMoney($item['total']) . '</td></tr>';
        }
        $html .= '</table>';
        $html .= '<div class="border-top"></div>';
        $html .= '<table><tr><td>Subtotal:</td><td class="right">' . Helper::formatMoney($sale['subtotal']) . '</td></tr>';
        if ($sale['discount'] > 0) {
            $html .= '<tr><td>Discount:</td><td class="right">-' . Helper::formatMoney($sale['discount']) . '</td></tr>';
        }
        if ($sale['tax'] > 0) {
            $html .= '<tr><td>Tax:</td><td class="right">' . Helper::formatMoney($sale['tax']) . '</td></tr>';
        }
        $html .= '<tr class="total"><td>TOTAL:</td><td class="right">' . Helper::formatMoney($sale['total']) . '</td></tr>';
        $html .= '<tr><td>Paid:</td><td class="right">' . Helper::formatMoney($sale['amount_paid']) . '</td></tr>';
        $dueAmount = $sale['total'] - $sale['amount_paid'];
        if ($dueAmount > 0) {
            $html .= '<tr><td>Due:</td><td class="right">' . Helper::formatMoney($dueAmount) . '</td></tr>';
        }
        $html .= '</table>';
        $html .= '<div class="border-top"></div>';
        $html .= '<div class="center"><p>' . htmlspecialchars($receiptFooter) . '</p></div>';
        $html .= '</body></html>';

        $this->json(['html' => $html], 200);
    }

    public function search(): void
    {
        $query = trim($_GET['q'] ?? '');

        if (strlen($query) < 2) {
            $this->json([], 200);
            return;
        }

        $products = $this->productModel->getProductsForPOS($query);
        $this->json($products, 200);
    }

    public function posStats(): void
    {
        $userId = Session::getUserId();
        $today = date('Y-m-d');
        $db = \App\Core\Database::getInstance();

        // Today's stats for this user
        $todayStats = $db->fetch(
            "SELECT COUNT(*) as total_transactions, 
                    SUM(CASE WHEN payment_method = 'cash' THEN total ELSE 0 END) as cash_sales,
                    SUM(CASE WHEN payment_method = 'mobile_money' THEN total ELSE 0 END) as mm_sales,
                    SUM(total) as total_sales,
                    SUM(subtotal) as total_items_approx
             FROM sales WHERE created_by = ? AND DATE(created_at) = ? AND payment_status != 'cancelled'",
            [$userId, $today]
        );

        // Total customers served today by this user
        $customersServed = $db->fetch(
            "SELECT COUNT(DISTINCT customer_id) as count FROM sales WHERE created_by = ? AND DATE(created_at) = ? AND payment_status != 'cancelled'",
            [$userId, $today]
        );

        // Best selling product today
        $bestSeller = $db->fetch(
            "SELECT p.name, SUM(si.quantity) as total_qty
             FROM sale_items si
             JOIN sales s ON si.sale_id = s.id
             JOIN products p ON si.product_id = p.id
             WHERE s.created_by = ? AND DATE(s.created_at) = ?
             GROUP BY si.product_id
             ORDER BY total_qty DESC
             LIMIT 1",
            [$userId, $today]
        );

        // All-system today stats (admin sees all)
        $allToday = $db->fetch(
            "SELECT COUNT(*) as total_transactions, 
                    SUM(total) as total_sales
             FROM sales WHERE DATE(created_at) = ? AND payment_status != 'cancelled'",
            [$today]
        );

        $this->json([
            'today' => [
                'transactions' => (int)($todayStats['total_transactions'] ?? 0),
                'total_sales' => (float)($todayStats['total_sales'] ?? 0),
                'cash_sales' => (float)($todayStats['cash_sales'] ?? 0),
                'mm_sales' => (float)($todayStats['mm_sales'] ?? 0),
                'customers_served' => (int)($customersServed['count'] ?? 0),
                'best_seller' => $bestSeller ? $bestSeller['name'] : 'N/A',
            ],
            'all_today' => [
                'transactions' => (int)($allToday['total_transactions'] ?? 0),
                'total_sales' => (float)($allToday['total_sales'] ?? 0),
            ],
        ]);
    }

    public function attendantHistory(): void
    {
        $userId = Session::getUserId();
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;
        $search = trim($_GET['search'] ?? '');
        $dateFrom = $_GET['date_from'] ?? null;
        $dateTo = $_GET['date_to'] ?? null;

        $db = \App\Core\Database::getInstance();
        
        $sql = "SELECT s.*, c.name as customer_name
                FROM sales s
                LEFT JOIN customers c ON s.customer_id = c.id
                WHERE s.created_by = ?";
        $countSql = "SELECT COUNT(*) as count FROM sales s WHERE s.created_by = ?";
        $params = [$userId];
        $countParams = [$userId];

        if ($search !== '') {
            $sql .= " AND (s.sale_number LIKE ? OR c.name LIKE ?)";
            $countSql .= " AND (s.sale_number LIKE ? OR c.name LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $countParams[] = "%{$search}%";
            $countParams[] = "%{$search}%";
        }
        if ($dateFrom && $dateTo) {
            $sql .= " AND DATE(s.created_at) BETWEEN ? AND ?";
            $countSql .= " AND DATE(s.created_at) BETWEEN ? AND ?";
            $params[] = $dateFrom;
            $params[] = $dateTo;
            $countParams[] = $dateFrom;
            $countParams[] = $dateTo;
        }

        $countRow = $db->fetch($countSql, $countParams);
        $total = (int)($countRow['count'] ?? 0);
        $totalPages = max(1, ceil($total / $perPage));
        $page = max(1, min($page, $totalPages));
        $offset = ($page - 1) * $perPage;

        $sql .= " ORDER BY s.created_at DESC LIMIT {$perPage} OFFSET {$offset}";
        $sales = $db->fetchAll($sql, $params);

        // Session totals
        $sessionTotals = $db->fetch(
            "SELECT COUNT(*) as count, SUM(total) as total_amount
             FROM sales WHERE created_by = ? AND payment_status != 'cancelled'",
            [$userId]
        );

        $data = [
            'sales' => $sales,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalSales' => $total,
            'search' => $search,
            'dateFrom' => $dateFrom ?? '',
            'dateTo' => $dateTo ?? '',
            'sessionCount' => (int)($sessionTotals['count'] ?? 0),
            'sessionTotal' => (float)($sessionTotals['total_amount'] ?? 0),
        ];

        $this->view('sales/attendant-history', $data);
    }

    public function performance(): void
    {
        Auth::requireAdmin();
        
        $db = \App\Core\Database::getInstance();
        $period = $_GET['period'] ?? 'today';
        $today = date('Y-m-d');
        
        switch ($period) {
            case 'week':
                $dateFilter = "DATE(s.created_at) >= DATE_SUB('{$today}', INTERVAL 7 DAY)";
                break;
            case 'month':
                $dateFilter = "DATE(s.created_at) >= DATE_SUB('{$today}', INTERVAL 30 DAY)";
                break;
            case 'year':
                $dateFilter = "DATE(s.created_at) >= DATE_SUB('{$today}', INTERVAL 365 DAY)";
                break;
            default:
                $dateFilter = "DATE(s.created_at) = '{$today}'";
        }
        
        // Sales by attendant
        $attendantStats = $db->fetchAll(
            "SELECT u.id, u.full_name, u.employee_number,
                    COUNT(s.id) as total_transactions,
                    SUM(s.total) as total_revenue,
                    SUM(s.amount_paid) as total_collected,
                    AVG(s.total) as avg_sale_value,
                    COUNT(DISTINCT s.customer_id) as unique_customers
             FROM users u
             LEFT JOIN sales s ON s.created_by = u.id AND s.payment_status != 'cancelled' AND {$dateFilter}
             WHERE u.role = 'attendant' AND u.is_active = 1
             GROUP BY u.id
             ORDER BY total_revenue DESC"
        );
        
        // Top products
        $topProducts = $db->fetchAll(
            "SELECT p.name, SUM(si.quantity) as total_qty, SUM(si.total) as total_revenue
             FROM sale_items si
             JOIN sales s ON si.sale_id = s.id
             JOIN products p ON si.product_id = p.id
             WHERE s.payment_status != 'cancelled' AND {$dateFilter}
             GROUP BY si.product_id
             ORDER BY total_qty DESC
             LIMIT 10"
        );
        
        // Summary stats
        $summary = $db->fetch(
            "SELECT COUNT(*) as total_transactions,
                    SUM(total) as total_revenue,
                    COUNT(DISTINCT created_by) as active_attendants
             FROM sales s
             WHERE payment_status != 'cancelled' AND {$dateFilter}"
        );
        
        $data = [
            'attendantStats' => $attendantStats,
            'topProducts' => $topProducts,
            'summary' => $summary,
            'period' => $period,
        ];
        
        $this->view('sales/performance', $data);
    }
}
