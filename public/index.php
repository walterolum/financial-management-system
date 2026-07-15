<?php

if (!defined('PROJECT_ROOT')) {
    define('PROJECT_ROOT', dirname(__DIR__));
}

require_once PROJECT_ROOT . '/config/database.php';

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = PROJECT_ROOT . '/app/';

    if (str_starts_with($class, $prefix)) {
        $relativeClass = substr($class, strlen($prefix));
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

        if (file_exists($file)) {
            require $file;
        }
    }
});

require_once PROJECT_ROOT . '/helpers/functions.php';

\App\Core\Session::start();

$router = new \App\Core\Router();

$router->get('/', 'DashboardController', 'index');

$router->get('/login', 'AuthController', 'login');
$router->post('/login', 'AuthController', 'login');
$router->get('/logout', 'AuthController', 'logout');
$router->post('/register', 'AuthController', 'register');

$router->get('/dashboard', 'DashboardController', 'index');

$router->get('/products', 'ProductController', 'index');
$router->get('/products/create', 'ProductController', 'create');
$router->post('/products', 'ProductController', 'store');
$router->get('/products/{id}', 'ProductController', 'show');
$router->get('/products/{id}/edit', 'ProductController', 'edit');
$router->put('/products/{id}', 'ProductController', 'update');
$router->delete('/products/{id}', 'ProductController', 'destroy');

$router->get('/categories', 'CategoryController', 'index');
$router->get('/categories/create', 'CategoryController', 'create');
$router->post('/categories', 'CategoryController', 'store');
$router->get('/categories/{id}', 'CategoryController', 'show');
$router->get('/categories/{id}/edit', 'CategoryController', 'edit');
$router->put('/categories/{id}', 'CategoryController', 'update');
$router->delete('/categories/{id}', 'CategoryController', 'destroy');

$router->get('/inventory', 'InventoryController', 'index');
$router->get('/inventory/add-stock', 'InventoryController', 'addStock');
$router->post('/inventory/add-stock', 'InventoryController', 'addStock');
$router->post('/inventory/reduce-stock', 'InventoryController', 'reduceStock');
$router->post('/inventory/adjust', 'InventoryController', 'adjustStock');
$router->get('/inventory/movements', 'InventoryController', 'movements');
$router->get('/inventory/alerts', 'InventoryController', 'alerts');

$router->get('/sales', 'SaleController', 'index');
$router->get('/sales/create', 'SaleController', 'create');
$router->post('/sales', 'SaleController', 'store');
$router->get('/sales/{id}', 'SaleController', 'show');
$router->get('/sales/{id}/invoice', 'SaleController', 'invoice');
$router->post('/sales/{id}/payment', 'SaleController', 'addPayment');
$router->get('/sales/attendant-history', 'SaleController', 'attendantHistory');
$router->get('/api/sales/pos-stats', 'SaleController', 'posStats');
$router->get('/sales/performance', 'SaleController', 'performance');
$router->delete('/sales/{id}', 'SaleController', 'destroy');

$router->get('/customers', 'CustomerController', 'index');
$router->get('/customers/create', 'CustomerController', 'create');
$router->post('/customers', 'CustomerController', 'store');
$router->get('/customers/{id}', 'CustomerController', 'show');
$router->get('/customers/{id}/edit', 'CustomerController', 'edit');
$router->put('/customers/{id}', 'CustomerController', 'update');
$router->delete('/customers/{id}', 'CustomerController', 'destroy');

$router->get('/suppliers', 'SupplierController', 'index');
$router->get('/suppliers/create', 'SupplierController', 'create');
$router->post('/suppliers', 'SupplierController', 'store');
$router->get('/suppliers/{id}', 'SupplierController', 'show');
$router->get('/suppliers/{id}/edit', 'SupplierController', 'edit');
$router->put('/suppliers/{id}', 'SupplierController', 'update');
$router->delete('/suppliers/{id}', 'SupplierController', 'destroy');

$router->get('/expenses', 'ExpenseController', 'index');
$router->get('/expenses/create', 'ExpenseController', 'create');
$router->post('/expenses', 'ExpenseController', 'store');
$router->get('/expenses/{id}', 'ExpenseController', 'show');
$router->get('/expenses/{id}/edit', 'ExpenseController', 'edit');
$router->put('/expenses/{id}', 'ExpenseController', 'update');
$router->delete('/expenses/{id}', 'ExpenseController', 'destroy');

$router->get('/finance', 'FinanceController', 'index');
$router->get('/finance/profit-loss', 'FinanceController', 'profitLoss');
$router->get('/finance/cash-flow', 'FinanceController', 'cashFlow');
$router->get('/finance/income-statement', 'FinanceController', 'incomeStatement');
$router->get('/finance/debtors', 'FinanceController', 'debtorsReport');
$router->get('/finance/creditors', 'FinanceController', 'creditorsReport');
$router->get('/finance/balances', 'FinanceController', 'balances');
$router->get('/finance/transactions', 'FinanceController', 'transactions');
$router->post('/finance/transactions', 'FinanceController', 'storeTransaction');
$router->get('/finance/reports', 'FinanceController', 'reports');
$router->get('/finance/budgets', 'FinanceController', 'budgets');
$router->post('/finance/budgets', 'FinanceController', 'storeBudget');
$router->put('/finance/budgets/{id}', 'FinanceController', 'updateBudget');

$router->get('/reports', 'ReportController', 'index');
$router->get('/reports/sales', 'ReportController', 'salesReport');
$router->get('/reports/inventory', 'ReportController', 'inventoryReport');
$router->get('/reports/financial', 'ReportController', 'financialReport');
$router->get('/reports/customers', 'ReportController', 'customerDebtReport');
$router->get('/reports/export', 'ReportController', 'export');

$router->get('/users', 'UserController', 'index');
$router->get('/users/create', 'UserController', 'create');
$router->post('/users', 'UserController', 'store');
$router->get('/users/{id}', 'UserController', 'show');
$router->get('/users/{id}/edit', 'UserController', 'edit');
$router->put('/users/{id}', 'UserController', 'update');
$router->delete('/users/{id}', 'UserController', 'destroy');

$router->get('/profile', 'UserController', 'profile');
$router->post('/profile', 'UserController', 'updateProfile');
$router->post('/users/{id}/toggle-status', 'UserController', 'toggleStatus');
$router->post('/users/{id}/reset-password', 'UserController', 'resetPassword');

$router->get('/settings', 'SettingController', 'index');
$router->get('/settings/activity-log', 'SettingController', 'activityLog');
$router->post('/settings', 'SettingController', 'update');
$router->post('/settings/backup', 'SettingController', 'backup');
$router->post('/settings/restore', 'SettingController', 'restore');
$router->post('/settings/delete-backup/{id}', 'SettingController', 'deleteBackup');

$router->get('/notifications', 'NotificationController', 'index');
$router->post('/notifications/{id}/read', 'NotificationController', 'markRead');
$router->post('/notifications/read-all', 'NotificationController', 'markAllRead');

$router->get('/api/dashboard/stats', 'ApiController', 'dashboardStats');
$router->get('/api/products/search', 'ApiController', 'searchProductsApi');
$router->post('/api/sales/calculate', 'ApiController', 'calculateSale');
$router->get('/api/inventory/low-stock', 'ApiController', 'lowStockApi');
$router->get('/api/finance/summary', 'ApiController', 'financeSummary');
$router->get('/api/reports/chart-data', 'ApiController', 'chartData');

$method = $_SERVER['REQUEST_METHOD'];
$url = $_SERVER['REQUEST_URI'];

$router->dispatch($method, $url);
