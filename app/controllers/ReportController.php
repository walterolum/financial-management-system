<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\Category;
use App\Models\Expense;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\CustomerPayment;
use App\Models\SupplierPayment;
use App\Models\FinancialTransaction;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Helper;

class ReportController extends Controller
{
    private $saleModel;
    private $saleItemModel;
    private $productModel;
    private $categoryModel;
    private $expenseModel;
    private $customerModel;
    private $supplierModel;
    private $customerPaymentModel;
    private $supplierPaymentModel;
    private $financialTransactionModel;

    public function __construct()
    {
        Auth::requireAdmin();

        $this->saleModel = new Sale();
        $this->saleItemModel = new SaleItem();
        $this->productModel = new Product();
        $this->categoryModel = new Category();
        $this->expenseModel = new Expense();
        $this->customerModel = new Customer();
        $this->supplierModel = new Supplier();
        $this->customerPaymentModel = new CustomerPayment();
        $this->supplierPaymentModel = new SupplierPayment();
        $this->financialTransactionModel = new FinancialTransaction();
    }

    public function index(): void
    {
        $totalExpensesResult = $this->expenseModel->getTotalExpenses();
        $data = [
            'totalSales' => Helper::formatMoney($this->saleModel->getTotalRevenue()),
            'totalExpenses' => Helper::formatMoney((float)($totalExpensesResult['total_amount'] ?? 0)),
            'totalProducts' => $this->productModel->countActive(),
            'totalCustomers' => $this->customerModel->countActive(),
            'totalSuppliers' => $this->supplierModel->countActive(),
        ];

        $this->view('reports/index', $data);
    }

    public function salesReport(): void
    {
        $dateFrom = $_GET['date_from'] ?? date('Y-m-01');
        $dateTo = $_GET['date_to'] ?? date('Y-m-d');

        $sales = $this->saleModel->getByDateRange($dateFrom, $dateTo);
        $totalAmount = $this->saleModel->getTotalByDateRange($dateFrom, $dateTo);
        $totalPaid = $this->saleModel->getTotalPaidByDateRange($dateFrom, $dateTo);
        $totalDue = $totalAmount - $totalPaid;
        $salesCount = count($sales);

        $topProducts = $this->saleItemModel->getTopSellingProducts(10, $dateFrom, $dateTo);

        $dailySales = [];
        $current = strtotime($dateFrom);
        $end = strtotime($dateTo);
        while ($current <= $end) {
            $day = date('Y-m-d', $current);
            $dailySales[$day] = [
                'total' => $this->saleModel->getTotalByDate($day),
                'count' => $this->saleModel->countByDate($day),
            ];
            $current = strtotime('+1 day', $current);
        }

        $data = [
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'sales' => $sales,
            'totalAmount' => Helper::formatMoney($totalAmount),
            'totalPaid' => Helper::formatMoney($totalPaid),
            'totalDue' => Helper::formatMoney($totalDue),
            'salesCount' => $salesCount,
            'topProducts' => $topProducts,
            'dailySales' => $dailySales,
            'averageSale' => $salesCount > 0 ? Helper::formatMoney($totalAmount / $salesCount) : Helper::formatMoney(0),
        ];

        $this->view('reports/sales', $data);
    }

    public function inventoryReport(): void
    {
        $products = $this->productModel->allActive();
        $totalProducts = count($products);
        $totalStockValue = $this->productModel->getTotalStockValue();
        $lowStockProducts = $this->productModel->getLowStockProducts(10);
        $outOfStockProducts = $this->productModel->getOutOfStockProducts();
        $expiringProducts = $this->productModel->getExpiringProducts(30);

        $categoryBreakdown = $this->categoryModel->getStockBreakdown();

        $data = [
            'products' => $products,
            'totalProducts' => $totalProducts,
            'totalStockValue' => Helper::formatMoney($totalStockValue['cost_value'] ?? 0),
            'totalValue' => $totalStockValue['cost_value'] ?? 0,
            'lowStock' => $lowStockProducts,
            'outOfStock' => $outOfStockProducts,
            'expiring' => $expiringProducts,
            'lowStockCount' => count($lowStockProducts),
            'outOfStockCount' => count($outOfStockProducts),
            'expiringCount' => count($expiringProducts),
            'categoryBreakdown' => $categoryBreakdown,
        ];

        $this->view('reports/inventory', $data);
    }

    public function financialReport(): void
    {
        $dateFrom = $_GET['date_from'] ?? date('Y-01-01');
        $dateTo = $_GET['date_to'] ?? date('Y-m-d');

        $totalRevenue = $this->saleModel->getTotalByDateRange($dateFrom, $dateTo);
        $totalExpenses = $this->expenseModel->getTotalByDateRange($dateFrom, $dateTo);
        $grossProfit = $totalRevenue - $totalExpenses;
        $expenseBreakdown = $this->expenseModel->getBreakdownByCategory($dateFrom, $dateTo);
        $cashInHand = $this->financialTransactionModel->getCashInHand();

        $monthlyData = [];
        $current = strtotime($dateFrom);
        $end = strtotime($dateTo);
        while ($current <= $end) {
            $month = date('Y-m', $current);
            if (!isset($monthlyData[$month])) {
                $monthlyData[$month] = ['revenue' => 0, 'expenses' => 0];
            }
            $day = date('Y-m-d', $current);
            $monthlyData[$month]['revenue'] += $this->saleModel->getTotalByDate($day);
            $monthlyData[$month]['expenses'] += $this->expenseModel->getTotalByDate($day);
            $current = strtotime('+1 day', $current);
        }

        $data = [
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'totalRevenue' => Helper::formatMoney($totalRevenue),
            'totalExpenses' => Helper::formatMoney($totalExpenses),
            'grossProfit' => Helper::formatMoney($grossProfit),
            'revenue' => $totalRevenue,
            'expenses' => $totalExpenses,
            'profit' => $grossProfit,
            'expenseBreakdown' => $expenseBreakdown,
            'cashInHand' => Helper::formatMoney($cashInHand),
            'monthlyData' => $monthlyData,
        ];

        $this->view('reports/financial', $data);
    }

    public function customerDebtReport(): void
    {
        $debtors = $this->customerModel->getDebtors();
        $totalDebt = 0;

        foreach ($debtors as &$debtor) {
            $debtor['sales'] = $this->saleModel->getOutstandingByCustomer($debtor['id']);
            $debtor['total_purchases'] = Helper::formatMoney(
                $this->saleModel->getTotalByCustomer($debtor['id'])
            );
            $debtor['total_payments'] = Helper::formatMoney(
                $this->customerPaymentModel->getTotalByCustomer($debtor['id'])
            );
            $debtor['balance_formatted'] = Helper::formatMoney($debtor['outstanding_balance']);
            $totalDebt += $debtor['outstanding_balance'];
        }

        $avgDebt = count($debtors) > 0 ? $totalDebt / count($debtors) : 0;

        $data = [
            'debtors' => $debtors,
            'totalDebt' => Helper::formatMoney($totalDebt),
            'totalDebtors' => $totalDebt,
            'avgDebt' => $avgDebt,
            'debtorCount' => count($debtors),
        ];

        $this->view('finance/debtors', $data);
    }

    public function supplierPaymentReport(): void
    {
        $creditors = $this->supplierModel->getCreditors();
        $totalDebt = 0;

        foreach ($creditors as &$creditor) {
            $creditor['total_payments'] = Helper::formatMoney(
                $this->supplierPaymentModel->getTotalBySupplier($creditor['id'])
            );
            $creditor['balance_formatted'] = Helper::formatMoney($creditor['outstanding_balance']);
            $totalDebt += $creditor['outstanding_balance'];
        }

        $data = [
            'creditors' => $creditors,
            'totalDebt' => Helper::formatMoney($totalDebt),
            'creditorCount' => count($creditors),
        ];

        $this->view('reports/supplier_payment', $data);
    }

    public function export(string $type, string $reportType): void
    {
        $dateFrom = $_GET['date_from'] ?? date('Y-01-01');
        $dateTo = $_GET['date_to'] ?? date('Y-m-d');

        $filename = $reportType . '_report_' . $dateFrom . '_to_' . $dateTo . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        switch ($reportType) {
            case 'sales':
                $this->exportSalesReport($output, $dateFrom, $dateTo);
                break;
            case 'inventory':
                $this->exportInventoryReport($output);
                break;
            case 'financial':
                $this->exportFinancialReport($output, $dateFrom, $dateTo);
                break;
            case 'customer_debt':
                $this->exportCustomerDebtReport($output);
                break;
            case 'supplier_payment':
                $this->exportSupplierPaymentReport($output);
                break;
            default:
                fclose($output);
                $this->redirect('/reports');
                return;
        }

        fclose($output);
        exit;
    }

    private function exportSalesReport($output, string $dateFrom, string $dateTo): void
    {
        fputcsv($output, ['Sales Report', '', '', '']);
        fputcsv($output, ['Date From', $dateFrom, 'Date To', $dateTo]);
        fputcsv($output, []);

        fputcsv($output, ['Receipt #', 'Customer', 'Date', 'Subtotal', 'Discount', 'Tax', 'Total', 'Paid', 'Due', 'Status']);

        $sales = $this->saleModel->getByDateRange($dateFrom, $dateTo);
        foreach ($sales as $sale) {
            $dueAmount = $sale['total'] - $sale['amount_paid'];
            fputcsv($output, [
                $sale['sale_number'],
                $sale['customer_name'] ?? 'Walk-in',
                $sale['created_at'],
                $sale['subtotal'],
                $sale['discount'],
                $sale['tax'],
                $sale['total'],
                $sale['amount_paid'],
                $dueAmount,
                $sale['payment_status'],
            ]);
        }

        $totalAmount = $this->saleModel->getTotalByDateRange($dateFrom, $dateTo);
        fputcsv($output, []);
        fputcsv($output, ['', '', '', '', '', '', 'Total', $totalAmount, '', '']);
    }

    private function exportInventoryReport($output): void
    {
        fputcsv($output, ['Inventory Report']);
        fputcsv($output, []);

        fputcsv($output, ['Product', 'SKU', 'Category', 'Quantity', 'Unit', 'Cost Price', 'Selling Price', 'Stock Value', 'Status']);

        $products = $this->productModel->allActive();
        foreach ($products as $product) {
            $status = 'OK';
            if ($product['quantity_in_stock'] <= 0) {
                $status = 'Out of Stock';
            } elseif ($product['quantity_in_stock'] <= 10) {
                $status = 'Low Stock';
            }

            fputcsv($output, [
                $product['name'],
                $product['sku'],
                $product['category_name'] ?? '',
                $product['quantity_in_stock'],
                $product['unit'],
                $product['buying_price'],
                $product['selling_price'],
                $product['quantity_in_stock'] * $product['buying_price'],
                $status,
            ]);
        }
    }

    private function exportFinancialReport($output, string $dateFrom, string $dateTo): void
    {
        fputcsv($output, ['Financial Report']);
        fputcsv($output, ['Date From', $dateFrom, 'Date To', $dateTo]);
        fputcsv($output, []);

        $totalRevenue = $this->saleModel->getTotalByDateRange($dateFrom, $dateTo);
        $totalExpenses = $this->expenseModel->getTotalByDateRange($dateFrom, $dateTo);

        fputcsv($output, ['Revenue', $totalRevenue]);
        fputcsv($output, ['Expenses', $totalExpenses]);
        fputcsv($output, ['Net Profit', $totalRevenue - $totalExpenses]);
        fputcsv($output, []);
        fputcsv($output, []);

        fputcsv($output, ['Expense Breakdown']);
        fputcsv($output, ['Category', 'Amount']);
        $expenseBreakdown = $this->expenseModel->getBreakdownByCategory($dateFrom, $dateTo);
        foreach ($expenseBreakdown as $item) {
            fputcsv($output, [$item['category_name'], $item['total_amount']]);
        }
    }

    private function exportCustomerDebtReport($output): void
    {
        fputcsv($output, ['Customer Debt Report']);
        fputcsv($output, []);

        fputcsv($output, ['Customer', 'Phone', 'Email', 'Outstanding Balance']);

        $debtors = $this->customerModel->getDebtors();
        $totalDebt = 0;
        foreach ($debtors as $debtor) {
            fputcsv($output, [
                $debtor['name'],
                $debtor['phone'],
                $debtor['email'],
                $debtor['outstanding_balance'],
            ]);
            $totalDebt += $debtor['outstanding_balance'];
        }

        fputcsv($output, []);
        fputcsv($output, ['', '', 'Total Debt', $totalDebt]);
    }

    private function exportSupplierPaymentReport($output): void
    {
        fputcsv($output, ['Supplier Payment Report']);
        fputcsv($output, []);

        fputcsv($output, ['Supplier', 'Phone', 'Email', 'Outstanding Balance']);

        $creditors = $this->supplierModel->getCreditors();
        $totalDebt = 0;
        foreach ($creditors as $creditor) {
            fputcsv($output, [
                $creditor['name'],
                $creditor['phone'],
                $creditor['email'],
                $creditor['outstanding_balance'],
            ]);
            $totalDebt += $creditor['outstanding_balance'];
        }

        fputcsv($output, []);
        fputcsv($output, ['', '', 'Total Debt', $totalDebt]);
    }

    public function generateReport(): void
    {
        $input = $this->getInput();
        $reportType = $input['report_type'] ?? '';
        $dateFrom = $input['date_from'] ?? date('Y-01-01');
        $dateTo = $input['date_to'] ?? date('Y-m-d');

        $data = [];

        switch ($reportType) {
            case 'sales':
                $data = [
                    'total_sales' => Helper::formatMoney($this->saleModel->getTotalByDateRange($dateFrom, $dateTo)),
                    'sales_count' => $this->saleModel->countByDateRange($dateFrom, $dateTo),
                    'total_paid' => Helper::formatMoney($this->saleModel->getTotalPaidByDateRange($dateFrom, $dateTo)),
                    'total_due' => Helper::formatMoney(
                        $this->saleModel->getTotalByDateRange($dateFrom, $dateTo) - $this->saleModel->getTotalPaidByDateRange($dateFrom, $dateTo)
                    ),
                ];
                break;

            case 'inventory':
                $stockValue = $this->productModel->getTotalStockValue();
                $data = [
                    'total_products' => $this->productModel->countActive(),
                    'total_stock_value' => Helper::formatMoney($stockValue['cost_value'] ?? 0),
                    'low_stock_count' => $this->productModel->countLowStock(10),
                    'out_of_stock_count' => $this->productModel->countOutOfStock(),
                ];
                break;

            case 'financial':
                $revenue = $this->saleModel->getTotalByDateRange($dateFrom, $dateTo);
                $expenses = $this->expenseModel->getTotalByDateRange($dateFrom, $dateTo);
                $data = [
                    'revenue' => Helper::formatMoney($revenue),
                    'expenses' => Helper::formatMoney($expenses),
                    'profit' => Helper::formatMoney($revenue - $expenses),
                    'cash_in_hand' => Helper::formatMoney($this->financialTransactionModel->getCashInHand()),
                ];
                break;

            default:
                $this->json(['error' => 'Invalid report type'], 400);
                return;
        }

        $this->json(['success' => true, 'data' => $data, 'date_from' => $dateFrom, 'date_to' => $dateTo], 200);
    }
}
