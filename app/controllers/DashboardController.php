<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Session;
use App\Core\Helper;

class DashboardController extends Controller
{
    public function index(): void
    {
        if (!Session::isLoggedIn()) {
            $this->redirect('/login');
            return;
        }

        $db = Database::getInstance();
        $today = date('Y-m-d');
        $weekStart = date('Y-m-d', strtotime('-6 days'));
        $monthStart = date('Y-m-01');
        $monthEnd = date('Y-m-t');

        // Product stats
        $totalProducts = (int) ($db->fetch("SELECT COUNT(*) as c FROM products WHERE is_active = 1")['c'] ?? 0);
        $totalCategories = (int) ($db->fetch("SELECT COUNT(*) as c FROM categories WHERE is_active = 1")['c'] ?? 0);
        $lowStockCount = (int) ($db->fetch("SELECT COUNT(*) as c FROM products WHERE quantity_in_stock > 0 AND quantity_in_stock <= 10 AND is_active = 1")['c'] ?? 0);
        $outOfStockCount = (int) ($db->fetch("SELECT COUNT(*) as c FROM products WHERE quantity_in_stock = 0 AND is_active = 1")['c'] ?? 0);
        $nearExpiryCount = (int) ($db->fetch("SELECT COUNT(*) as c FROM products WHERE expiry_date IS NOT NULL AND expiry_date <= DATE_ADD(CURDATE(), INTERVAL 30 DAY) AND expiry_date >= CURDATE() AND is_active = 1")['c'] ?? 0);

        // Sales stats
        $todaySales = (float) ($db->fetch("SELECT COALESCE(SUM(total), 0) as t FROM sales WHERE DATE(created_at) = ?", [$today])['t'] ?? 0);
        $weeklySales = (float) ($db->fetch("SELECT COALESCE(SUM(total), 0) as t FROM sales WHERE DATE(created_at) BETWEEN ? AND ?", [$weekStart, $today])['t'] ?? 0);
        $monthlySales = (float) ($db->fetch("SELECT COALESCE(SUM(total), 0) as t FROM sales WHERE DATE(created_at) BETWEEN ? AND ?", [$monthStart, $monthEnd])['t'] ?? 0);
        $totalSalesRevenue = (float) ($db->fetch("SELECT COALESCE(SUM(total), 0) as t FROM sales")['t'] ?? 0);

        // Financial stats
        $totalRevenue = $totalSalesRevenue;
        $totalExpenses = (float) ($db->fetch("SELECT COALESCE(SUM(amount), 0) as t FROM expenses")['t'] ?? 0);
        $grossProfit = $totalRevenue - $totalExpenses;
        $netProfit = $grossProfit;
        $cashInHand = (float) ($db->fetch("SELECT COALESCE(SUM(CASE WHEN type='income' THEN amount ELSE -amount END), 0) as t FROM financial_transactions")['t'] ?? 0);

        // Debts
        $outstandingCustomerDebts = (float) ($db->fetch("SELECT COALESCE(SUM(outstanding_balance), 0) as t FROM customers WHERE outstanding_balance > 0")['t'] ?? 0);
        $outstandingSupplierPayments = (float) ($db->fetch("SELECT COALESCE(SUM(outstanding_balance), 0) as t FROM suppliers WHERE outstanding_balance > 0")['t'] ?? 0);

        // Recent transactions
        $recentTransactions = $db->fetchAll("SELECT * FROM financial_transactions ORDER BY created_at DESC LIMIT 10");
        $recentExpenses = $db->fetchAll(
            "SELECT e.*, ec.name as category_name, u.full_name as recorded_by_name
             FROM expenses e
             LEFT JOIN expense_categories ec ON e.expense_category_id = ec.id
             LEFT JOIN users u ON e.recorded_by = u.id
             ORDER BY e.created_at DESC LIMIT 10"
        );

        // Low stock alerts
        $lowStockAlerts = $db->fetchAll(
            "SELECT p.*, c.name as category_name
             FROM products p
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.quantity_in_stock <= 10 AND p.is_active = 1
             ORDER BY p.quantity_in_stock ASC LIMIT 10"
        );

        // Recent sales
        $recentSales = $db->fetchAll(
            "SELECT s.*, c.name as customer_name, u.full_name as attendant_name
             FROM sales s
             LEFT JOIN customers c ON s.customer_id = c.id
             LEFT JOIN users u ON s.created_by = u.id
             ORDER BY s.created_at DESC LIMIT 10"
        );

        $data = [
            'totalProducts' => $totalProducts,
            'totalCategories' => $totalCategories,
            'lowStockCount' => $lowStockCount,
            'outOfStockCount' => $outOfStockCount,
            'nearExpiryCount' => $nearExpiryCount,
            'todaySales' => $todaySales,
            'weeklySales' => $weeklySales,
            'monthlySales' => $monthlySales,
            'totalSalesRevenue' => $totalSalesRevenue,
            'totalRevenue' => $totalRevenue,
            'totalExpenses' => $totalExpenses,
            'grossProfit' => $grossProfit,
            'netProfit' => $netProfit,
            'cashInHand' => $cashInHand,
            'outstandingCustomerDebts' => $outstandingCustomerDebts,
            'outstandingSupplierPayments' => $outstandingSupplierPayments,
            'recentTransactions' => $recentTransactions,
            'recentExpenses' => $recentExpenses,
            'recentSales' => $recentSales,
            'lowStockAlerts' => $lowStockAlerts,
        ];

        $this->view('dashboard/index', $data);
    }
}
