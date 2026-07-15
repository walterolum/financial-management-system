<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Customer;
use App\Models\CustomerPayment;
use App\Models\SupplierPayment;
use App\Models\FinancialTransaction;
use App\Models\Notification;
use App\Models\Category;
use App\Core\Session;
use App\Core\Helper;

class ApiController extends Controller
{
    private $productModel;
    private $saleModel;
    private $saleItemModel;
    private $expenseModel;
    private $expenseCategoryModel;
    private $customerModel;
    private $customerPaymentModel;
    private $supplierPaymentModel;
    private $financialTransactionModel;
    private $notificationModel;
    private $categoryModel;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->saleModel = new Sale();
        $this->saleItemModel = new SaleItem();
        $this->expenseModel = new Expense();
        $this->expenseCategoryModel = new ExpenseCategory();
        $this->customerModel = new Customer();
        $this->customerPaymentModel = new CustomerPayment();
        $this->supplierPaymentModel = new SupplierPayment();
        $this->financialTransactionModel = new FinancialTransaction();
        $this->notificationModel = new Notification();
        $this->categoryModel = new Category();
    }

    public function dashboardStats(): void
    {
        $today = date('Y-m-d');
        $weekStart = date('Y-m-d', strtotime('-6 days'));
        $monthStart = date('Y-m-01');
        $monthEnd = date('Y-m-t');

        $stats = [
            'total_products' => $this->productModel->countActive(),
            'low_stock_count' => $this->productModel->countLowStock(10),
            'out_of_stock_count' => $this->productModel->countOutOfStock(),
            'near_expiry_count' => $this->productModel->countNearExpiry(30),
            'today_sales' => Helper::formatMoney($this->saleModel->getTotalByDate($today)),
            'weekly_sales' => Helper::formatMoney($this->saleModel->getTotalByDateRange($weekStart, $today)),
            'monthly_sales' => Helper::formatMoney($this->saleModel->getTotalByDateRange($monthStart, $monthEnd)),
            'total_revenue' => Helper::formatMoney($this->saleModel->getTotalRevenue()),
            'total_expenses' => Helper::formatMoney((float)($this->expenseModel->getTotalExpenses()['total_amount'] ?? 0)),
            'cash_in_hand' => Helper::formatMoney($this->financialTransactionModel->getCashInHand()),
            'customer_debts' => Helper::formatMoney($this->customerPaymentModel->getTotalOutstanding()),
            'supplier_debts' => Helper::formatMoney($this->supplierPaymentModel->getTotalOutstanding()),
        ];

        $revenue = (float)$this->saleModel->getTotalRevenue();
        $expenses = (float)($this->expenseModel->getTotalExpenses()['total_amount'] ?? 0);
        $stats['net_profit'] = Helper::formatMoney($revenue - $expenses);

        $this->json(['success' => true, 'data' => $stats], 200);
    }

    public function searchProducts(string $query): void
    {
        $query = trim($query);

        if (strlen($query) < 2) {
            $this->json(['products' => []], 200);
            return;
        }

        $products = $this->productModel->searchWithStock($query);

        $results = [];
        foreach ($products as $product) {
            $results[] = [
                'id' => $product['id'],
                'name' => $product['name'],
                'sku' => $product['sku'],
                'selling_price' => (float)$product['selling_price'],
                'buying_price' => (float)$product['buying_price'],
                'quantity_in_stock' => (int)$product['quantity_in_stock'],
                'unit' => $product['unit'],
                'category' => $product['category_name'] ?? '',
            ];
        }

        $this->json(['success' => true, 'products' => $results], 200);
    }

    public function calculateSale(): void
    {
        $input = $this->getInput();
        $items = $input['items'] ?? [];
        $taxRate = (float)Helper::getSetting('tax_rate', 0);

        $subtotal = 0;
        $totalDiscount = 0;
        $validatedItems = [];
        $errors = [];

        foreach ($items as $index => $item) {
            $productId = (int)($item['product_id'] ?? 0);
            $quantity = (int)($item['quantity'] ?? 0);

            if ($productId <= 0 || $quantity <= 0) {
                $errors[] = "Invalid item at position " . ($index + 1);
                continue;
            }

            $product = $this->productModel->find($productId);
            if (!$product) {
                $errors[] = "Product not found: ID {$productId}";
                continue;
            }

            if ($quantity > $product['quantity_in_stock']) {
                $errors[] = "Insufficient stock for {$product['name']}. Available: {$product['quantity_in_stock']}";
                continue;
            }

            $unitPrice = (float)$item['unit_price'];
            $discount = (float)($item['discount'] ?? 0);
            $itemTotal = ($unitPrice * $quantity) - $discount;

            $validatedItems[] = [
                'product_id' => $product['id'],
                'product_name' => $product['name'],
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'discount' => $discount,
                'total' => $itemTotal,
            ];

            $subtotal += $unitPrice * $quantity;
            $totalDiscount += $discount;
        }

        $taxAmount = ($subtotal - $totalDiscount) * ($taxRate / 100);
        $totalAmount = ($subtotal - $totalDiscount) + $taxAmount;

        $result = [
            'items' => $validatedItems,
            'subtotal' => round($subtotal, 2),
            'total_discount' => round($totalDiscount, 2),
            'tax_rate' => $taxRate,
            'tax_amount' => round($taxAmount, 2),
            'total_amount' => round($totalAmount, 2),
            'errors' => $errors,
        ];

        $this->json(['success' => true, 'data' => $result], 200);
    }

    public function chartData(string $type): void
    {
        $period = $_GET['period'] ?? 'monthly';
        $data = [];

        switch ($type) {
            case 'daily_sales':
                $days = (int)($_GET['days'] ?? 7);
                $labels = [];
                $values = [];
                for ($i = $days - 1; $i >= 0; $i--) {
                    $date = date('Y-m-d', strtotime("-{$i} days"));
                    $labels[] = date('D, M j', strtotime($date));
                    $values[] = (float)$this->saleModel->getTotalByDate($date);
                }
                $data = ['labels' => $labels, 'values' => $values];
                break;

            case 'monthly_sales':
                $months = (int)($_GET['months'] ?? 12);
                $labels = [];
                $values = [];
                for ($i = $months - 1; $i >= 0; $i--) {
                    $month = date('Y-m', strtotime("-{$i} months"));
                    $monthStart = $month . '-01';
                    $monthEnd = date('Y-m-t', strtotime($monthStart));
                    $labels[] = date('M Y', strtotime($monthStart));
                    $values[] = (float)$this->saleModel->getTotalByDateRange($monthStart, $monthEnd);
                }
                $data = ['labels' => $labels, 'values' => $values];
                break;

            case 'expense_breakdown':
                $dateFrom = $_GET['date_from'] ?? date('Y-m-01');
                $dateTo = $_GET['date_to'] ?? date('Y-m-d');
                $breakdown = $this->expenseModel->getBreakdownByCategory($dateFrom, $dateTo);
                $labels = [];
                $values = [];
                foreach ($breakdown as $item) {
                    $labels[] = $item['category_name'];
                    $values[] = (float)$item['total_amount'];
                }
                $data = ['labels' => $labels, 'values' => $values];
                break;

            case 'revenue_vs_expenses':
                $months = (int)($_GET['months'] ?? 6);
                $labels = [];
                $revenue = [];
                $expenses = [];
                for ($i = $months - 1; $i >= 0; $i--) {
                    $month = date('Y-m', strtotime("-{$i} months"));
                    $monthStart = $month . '-01';
                    $monthEnd = date('Y-m-t', strtotime($monthStart));
                    $labels[] = date('M Y', strtotime($monthStart));
                    $revenue[] = (float)$this->saleModel->getTotalByDateRange($monthStart, $monthEnd);
                    $expenses[] = (float)$this->expenseModel->getTotalByDateRange($monthStart, $monthEnd);
                }
                $data = [
                    'labels' => $labels,
                    'revenue' => $revenue,
                    'expenses' => $expenses,
                ];
                break;

            case 'category_sales':
                $dateFrom = $_GET['date_from'] ?? date('Y-m-01');
                $dateTo = $_GET['date_to'] ?? date('Y-m-d');
                $categorySales = $this->saleItemModel->getSalesByCategory($dateFrom, $dateTo);
                $labels = [];
                $values = [];
                foreach ($categorySales as $item) {
                    $labels[] = $item['category_name'];
                    $values[] = (float)$item['total'];
                }
                $data = ['labels' => $labels, 'values' => $values];
                break;

            case 'top_products':
                $dateFrom = $_GET['date_from'] ?? date('Y-m-01');
                $dateTo = $_GET['date_to'] ?? date('Y-m-d');
                $limit = (int)($_GET['limit'] ?? 10);
                $topProducts = $this->saleItemModel->getTopSellingProducts($limit, $dateFrom, $dateTo);
                $labels = [];
                $values = [];
                foreach ($topProducts as $item) {
                    $labels[] = $item['product_name'];
                    $values[] = (int)$item['total_quantity'];
                }
                $data = ['labels' => $labels, 'values' => $values];
                break;

            case 'profit_trend':
                $months = (int)($_GET['months'] ?? 6);
                $labels = [];
                $values = [];
                for ($i = $months - 1; $i >= 0; $i--) {
                    $month = date('Y-m', strtotime("-{$i} months"));
                    $monthStart = $month . '-01';
                    $monthEnd = date('Y-m-t', strtotime($monthStart));
                    $revenue = (float)$this->saleModel->getTotalByDateRange($monthStart, $monthEnd);
                    $expenseTotal = (float)$this->expenseModel->getTotalByDateRange($monthStart, $monthEnd);
                    $labels[] = date('M Y', strtotime($monthStart));
                    $values[] = $revenue - $expenseTotal;
                }
                $data = ['labels' => $labels, 'values' => $values];
                break;

            default:
                $this->json(['error' => 'Invalid chart type'], 400);
                return;
        }

        $this->json(['success' => true, 'data' => $data], 200);
    }

    public function searchProductsApi(): void
    {
        $query = trim($_GET['q'] ?? $_GET['search'] ?? '');
        $this->searchProducts($query);
    }

    public function lowStockApi(): void
    {
        $threshold = (int)($_GET['threshold'] ?? 10);
        $products = $this->productModel->getLowStock($threshold);
        $this->json(['success' => true, 'products' => $products], 200);
    }

    public function financeSummary(): void
    {
        $today = date('Y-m-d');
        $monthStart = date('Y-m-01');
        $monthEnd = date('Y-m-t');

        $summary = [
            'cash_in_hand' => Helper::formatMoney($this->financialTransactionModel->getCashInHand()),
            'bank_balance' => Helper::formatMoney($this->financialTransactionModel->getBankBalance()),
            'mobile_money' => Helper::formatMoney($this->financialTransactionModel->getMobileMoneyBalance()),
            'today_revenue' => Helper::formatMoney($this->saleModel->getTotalByDate($today)),
            'month_revenue' => Helper::formatMoney($this->saleModel->getTotalByDateRange($monthStart, $monthEnd)),
            'total_outstanding' => Helper::formatMoney($this->customerPaymentModel->getTotalOutstanding()),
        ];

        $this->json(['success' => true, 'data' => $summary], 200);
    }

    public function notifications(): void
    {
        $userId = $_SESSION['user_id'] ?? 0;

        $notifications = $this->notificationModel->getByUser($userId, 10);
        $unreadCount = $this->notificationModel->countUnread($userId);

        $this->json([
            'success' => true,
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
        ], 200);
    }
}
