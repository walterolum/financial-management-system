<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Sale;
use App\Models\Expense;
use App\Models\CustomerPayment;
use App\Models\SupplierPayment;
use App\Models\FinancialTransaction;
use App\Models\Customer;
use App\Models\Supplier;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Helper;

class FinanceController extends Controller
{
    private $saleModel;
    private $expenseModel;
    private $customerPaymentModel;
    private $supplierPaymentModel;
    private $financialTransactionModel;
    private $customerModel;
    private $supplierModel;

    public function __construct()
    {
        Auth::requireAdmin();

        $this->saleModel = new Sale();
        $this->expenseModel = new Expense();
        $this->customerPaymentModel = new CustomerPayment();
        $this->supplierPaymentModel = new SupplierPayment();
        $this->financialTransactionModel = new FinancialTransaction();
        $this->customerModel = new Customer();
        $this->supplierModel = new Supplier();
    }

    public function index(): void
    {
        $today = date('Y-m-d');
        $monthStart = date('Y-m-01');
        $monthEnd = date('Y-m-t');
        $yearStart = date('Y-01-01');

        $totalRevenue = $this->saleModel->getTotalRevenue();
        $monthlyRevenue = $this->saleModel->getTotalByDateRange($monthStart, $monthEnd);
        $totalExpensesResult = $this->expenseModel->getTotalExpenses();
        $totalExpenses = (float)($totalExpensesResult['total_amount'] ?? 0);
        $monthlyExpensesResult = $this->expenseModel->getTotalExpenses($monthStart, $monthEnd);
        $monthlyExpenses = (float)($monthlyExpensesResult['total_amount'] ?? 0);
        $grossProfit = $totalRevenue - $totalExpenses;
        $monthlyProfit = $monthlyRevenue - $monthlyExpenses;
        $cashInHand = $this->financialTransactionModel->getCashInHand();
        $customerDebts = $this->customerPaymentModel->getTotalOutstanding();
        $supplierDebts = $this->supplierPaymentModel->getTotalOutstanding();

        $recentTransactions = $this->financialTransactionModel->getRecent(15);

        $data = [
            'totalRevenue' => $totalRevenue,
            'monthlyRevenue' => $monthlyRevenue,
            'totalExpenses' => $totalExpenses,
            'monthlyExpenses' => $monthlyExpenses,
            'grossProfit' => $grossProfit,
            'netProfit' => $totalRevenue - $totalExpenses,
            'monthlyProfit' => $monthlyProfit,
            'cashInHand' => $cashInHand,
            'totalDebts' => (float)$customerDebts,
            'totalCreditors' => (float)$supplierDebts,
            'recentTransactions' => $recentTransactions,
        ];

        $this->view('finance/index', $data);
    }

    public function profitLoss(): void
    {
        $dateFrom = $_GET['date_from'] ?? date('Y-01-01');
        $dateTo = $_GET['date_to'] ?? date('Y-m-d');

        $totalRevenue = $this->saleModel->getTotalByDateRange($dateFrom, $dateTo);
        $totalExpenses = $this->expenseModel->getTotalByDateRange($dateFrom, $dateTo);
        $grossProfit = $totalRevenue - $totalExpenses;

        $expenseBreakdown = $this->expenseModel->getBreakdownByCategory($dateFrom, $dateTo);

        $dailyRevenue = [];
        $current = strtotime($dateFrom);
        $end = strtotime($dateTo);
        while ($current <= $end) {
            $day = date('Y-m-d', $current);
            $dailyRevenue[$day] = $this->saleModel->getTotalByDate($day);
            $current = strtotime('+1 day', $current);
        }

        $data = [
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'totalRevenue' => $totalRevenue,
            'salesRevenue' => $totalRevenue,
            'totalExpenses' => $totalExpenses,
            'costOfGoods' => 0,
            'grossProfit' => $grossProfit,
            'netProfit' => $totalRevenue - $totalExpenses,
            'expenseBreakdown' => $expenseBreakdown,
            'dailyRevenue' => $dailyRevenue,
            'rawRevenue' => $totalRevenue,
            'rawExpenses' => $totalExpenses,
        ];

        $this->view('finance/profit-loss', $data);
    }

    public function cashFlow(): void
    {
        $dateFrom = $_GET['date_from'] ?? date('Y-m-01');
        $dateTo = $_GET['date_to'] ?? date('Y-m-d');

        $inflows = $this->financialTransactionModel->getInflows($dateFrom, $dateTo);
        $outflows = $this->financialTransactionModel->getOutflows($dateFrom, $dateTo);
        $totalInflows = $this->financialTransactionModel->getTotalInflows($dateFrom, $dateTo);
        $totalOutflows = $this->financialTransactionModel->getTotalOutflows($dateFrom, $dateTo);
        $netCashFlow = $totalInflows - $totalOutflows;
        $cashInHand = $this->financialTransactionModel->getCashInHand();

        $data = [
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'inflows' => $inflows,
            'outflows' => $outflows,
            'totalInflows' => $totalInflows,
            'totalOutflows' => $totalOutflows,
            'netCashFlow' => $netCashFlow,
            'cashInHand' => $cashInHand,
            'openingBalance' => max(0, $cashInHand - $netCashFlow),
            'closingBalance' => $cashInHand,
        ];

        $this->view('finance/cash-flow', $data);
    }

    public function incomeStatement(): void
    {
        $dateFrom = $_GET['date_from'] ?? date('Y-01-01');
        $dateTo = $_GET['date_to'] ?? date('Y-m-d');

        $totalSales = $this->saleModel->getTotalByDateRange($dateFrom, $dateTo);
        $salesReturns = 0;
        $netSales = $totalSales - $salesReturns;

        $costOfGoods = $this->saleModel->getCostOfGoods($dateFrom, $dateTo);
        $grossProfit = $netSales - $costOfGoods;

        $operatingExpenses = $this->expenseModel->getTotalByDateRange($dateFrom, $dateTo);
        $netIncome = $grossProfit - $operatingExpenses;

        $expenseBreakdown = $this->expenseModel->getBreakdownByCategory($dateFrom, $dateTo);

        $data = [
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'totalSales' => $totalSales,
            'revenue' => $totalSales,
            'salesReturns' => $salesReturns,
            'netSales' => $netSales,
            'costOfGoods' => $costOfGoods,
            'costOfSales' => $costOfGoods,
            'grossProfit' => $grossProfit,
            'grossMargin' => $grossProfit,
            'operatingExpenses' => $expenseBreakdown,
            'netIncome' => $netIncome,
            'expenseBreakdown' => $expenseBreakdown,
        ];

        $this->view('finance/income-statement', $data);
    }

    public function debtorsReport(): void
    {
        $debtors = $this->customerModel->getDebtors();
        $totalDebt = 0;

        foreach ($debtors as &$debtor) {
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
        ];

        $this->view('finance/debtors', $data);
    }

    public function creditorsReport(): void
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

        $avgOwed = count($creditors) > 0 ? $totalDebt / count($creditors) : 0;

        $data = [
            'creditors' => $creditors,
            'totalDebt' => Helper::formatMoney($totalDebt),
            'totalCreditors' => $totalDebt,
            'avgOwed' => $avgOwed,
        ];

        $this->view('finance/creditors', $data);
    }

    public function transactions(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;
        $search = trim($_GET['search'] ?? '');

        $result = $this->financialTransactionModel->getPaginated($page, $perPage, $search);

        $data = [
            'transactions' => $result['data'] ?? $result['data'] ?? [],
            'currentPage' => $result['page'] ?? $page,
            'totalPages' => $result['totalPages'] ?? 1,
            'totalTransactions' => $result['total'] ?? 0,
            'search' => $search,
        ];

        $this->view('finance/transactions', $data);
    }

    public function storeTransaction(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = $this->getInput();

            $validation = $this->validate($input, [
                'type' => 'required|in:income,expense',
                'amount' => 'required|numeric|min:0.01',
                'description' => 'required|min:2',
            ]);

            if (!empty($validation)) {
                Session::flash('error', implode(' ', array_map(fn($e) => implode(' ', $e), $validation)));
                $this->redirect('/finance/transactions');
                return;
            }

            $this->financialTransactionModel->recordTransaction(
                $input['type'],
                trim($input['category'] ?? ''),
                trim($input['reference_type'] ?? ''),
                !empty($input['reference_id']) ? (int) $input['reference_id'] : null,
                (float) $input['amount'],
                trim($input['description']),
                $_SESSION['user_id'] ?? 1
            );

            Helper::logActivity('Recorded financial transaction: ' . $input['type'] . ' UGX ' . number_format((float) $input['amount']));
            Session::flash('success', 'Transaction recorded successfully.');
            $this->redirect('/finance/transactions');
        }
    }

    public function reports(): void
    {
        $this->redirect('/reports/financial');
    }

    public function budgets(): void
    {
        $this->view('finance/budgets', [
            'pageTitle' => 'Budgets',
            'budgets' => [],
        ]);
    }

    public function storeBudget(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Session::flash('success', 'Budget saved (stub).');
            $this->redirect('/finance/budgets');
        }
    }

    public function updateBudget(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'PUT') {
            Session::flash('success', 'Budget updated (stub).');
            $this->redirect('/finance/budgets');
        }
    }

    public function balances(): void
    {
        $cashInHand = $this->financialTransactionModel->getCashInHand();
        $customerDebts = $this->customerPaymentModel->getTotalOutstanding();
        $supplierDebts = $this->supplierPaymentModel->getTotalOutstanding();
        $netPosition = $cashInHand + $customerDebts - $supplierDebts;

        $bankBalance = $this->financialTransactionModel->getBankBalance();
        $mobileMoneyBalance = $this->financialTransactionModel->getMobileMoneyBalance();

        $data = [
            'cashInHand' => Helper::formatMoney($cashInHand),
            'bankBalance' => Helper::formatMoney($bankBalance),
            'mobileMoneyBalance' => Helper::formatMoney($mobileMoneyBalance),
            'customerDebts' => Helper::formatMoney($customerDebts),
            'supplierDebts' => Helper::formatMoney($supplierDebts),
            'netPosition' => Helper::formatMoney($netPosition),
        ];

        $this->view('finance/balances', $data);
    }
}
