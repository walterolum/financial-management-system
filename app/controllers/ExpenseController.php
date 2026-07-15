<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\FinancialTransaction;
use App\Core\Session;
use App\Core\Helper;

class ExpenseController extends Controller
{
    private $expenseModel;
    private $expenseCategoryModel;
    private $financialTransactionModel;

    public function __construct()
    {
        $this->expenseModel = new Expense();
        $this->expenseCategoryModel = new ExpenseCategory();
        $this->financialTransactionModel = new FinancialTransaction();
    }

    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;
        $dateFrom = $_GET['date_from'] ?? null;
        $dateTo = $_GET['date_to'] ?? null;
        $categoryId = !empty($_GET['category_id']) ? (int)$_GET['category_id'] : null;
        $search = trim($_GET['search'] ?? '');

        $result = $this->expenseModel->getPaginated($page, $perPage, $search, $dateFrom, $dateTo, $categoryId);

        $expenses = $result['data'];
        $totalExpenses = $result['total'];
        $totalPages = $result['totalPages'];
        $categories = $this->expenseCategoryModel->allActive();

        $totalAmount = $this->expenseModel->getTotalFiltered($search, $dateFrom, $dateTo, $categoryId);

        $data = [
            'expenses' => $expenses,
            'categories' => $categories,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalExpenses' => $totalExpenses,
            'totalAmount' => Helper::formatMoney($totalAmount),
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'categoryId' => $categoryId,
            'search' => $search,
        ];

        $this->view('expenses/index', $data);
    }

    public function create(): void
    {
        $categories = $this->expenseCategoryModel->allActive();
        $this->view('expenses/create', ['categories' => $categories]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = $this->getInput();

            $validation = $this->validate($input, [
                'amount' => 'required|numeric|min:0.01',
                'expense_category_id' => 'required|exists:expense_categories,id',
                'description' => 'required|min:2',
                'date' => 'required|date',
                'payment_method' => 'required|in:cash,mobile_money,bank_transfer',
            ]);

            if ($validation !== true) {
                Session::flash('error', implode(' ', $validation));
                $this->redirect('/expenses/create');
                return;
            }

            $reference = Helper::generateNumber('EXP');

            $expenseData = [
                'name' => trim($input['name'] ?? $input['description']),
                'expense_category_id' => (int)$input['expense_category_id'],
                'amount' => (float)$input['amount'],
                'expense_date' => $input['date'],
                'description' => trim($input['description']),
                'payment_method' => $input['payment_method'],
                'receipt_path' => trim($input['receipt_number'] ?? ''),
                'recorded_by' => $_SESSION['user_id'] ?? null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            if (isset($_FILES['receipt']) && $_FILES['receipt']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'uploads/receipts/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $ext = pathinfo($_FILES['receipt']['name'], PATHINFO_EXTENSION);
                $filename = 'receipt_' . time() . '_' . uniqid() . '.' . $ext;
                $filepath = $uploadDir . $filename;

                if (move_uploaded_file($_FILES['receipt']['tmp_name'], $filepath)) {
                    $expenseData['receipt_path'] = $filepath;
                }
            }

            $expenseId = $this->expenseModel->create($expenseData);

            if ($expenseId) {
                $category = $this->expenseCategoryModel->find($expenseData['expense_category_id']);

                $this->financialTransactionModel->recordTransaction(
                    'expense',
                    'expense',
                    'expense',
                    (int)$expenseId,
                    $expenseData['amount'],
                    'Expense: ' . $expenseData['description'] . ($category ? ' (' . $category['name'] . ')' : ''),
                    $_SESSION['user_id'] ?? 1
                );

                Helper::logActivity("Created expense: {$reference} - " . Helper::formatMoney($expenseData['amount']));
                Session::flash('success', 'Expense recorded successfully.');
                $this->redirect('/expenses');
            } else {
                Session::flash('error', 'Failed to record expense. Please try again.');
                $this->redirect('/expenses/create');
            }
        }
    }

    public function edit(int $id): void
    {
        $expense = $this->expenseModel->find($id);
        if (!$expense) {
            Session::flash('error', 'Expense not found.');
            $this->redirect('/expenses');
            return;
        }

        $categories = $this->expenseCategoryModel->allActive();

        $data = [
            'expense' => $expense,
            'categories' => $categories,
        ];

        $this->view('expenses/edit', $data);
    }

    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $expense = $this->expenseModel->find($id);
            if (!$expense) {
                Session::flash('error', 'Expense not found.');
                $this->redirect('/expenses');
                return;
            }

            $input = $this->getInput();

            $validation = $this->validate($input, [
                'amount' => 'required|numeric|min:0.01',
                'expense_category_id' => 'required|exists:expense_categories,id',
                'description' => 'required|min:2',
                'date' => 'required|date',
                'payment_method' => 'required|in:cash,mobile_money,bank_transfer',
            ]);

            if ($validation !== true) {
                Session::flash('error', implode(' ', $validation));
                $this->redirect('/expenses/edit/' . $id);
                return;
            }

            $expenseData = [
                'expense_category_id' => (int)$input['expense_category_id'],
                'amount' => (float)$input['amount'],
                'name' => trim($input['name'] ?? $input['description']),
                'description' => trim($input['description']),
                'expense_date' => $input['date'],
                'payment_method' => $input['payment_method'],
                'receipt_path' => trim($input['receipt_number'] ?? ''),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            if (isset($_FILES['receipt']) && $_FILES['receipt']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'uploads/receipts/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $ext = pathinfo($_FILES['receipt']['name'], PATHINFO_EXTENSION);
                $filename = 'receipt_' . time() . '_' . uniqid() . '.' . $ext;
                $filepath = $uploadDir . $filename;

                if (move_uploaded_file($_FILES['receipt']['tmp_name'], $filepath)) {
                    if (!empty($expense['receipt_path']) && file_exists($expense['receipt_path'])) {
                        unlink($expense['receipt_path']);
                    }
                    $expenseData['receipt_path'] = $filepath;
                }
            }

            $result = $this->expenseModel->update($id, $expenseData);

            if ($result) {
                $this->financialTransactionModel->updateByReference('expense', (int)$id, [
                    'amount' => $expenseData['amount'],
                    'description' => 'Expense: ' . $expenseData['description'],
                ]);

                Helper::logActivity('Updated expense: ' . $expense['reference']);
                Session::flash('success', 'Expense updated successfully.');
                $this->redirect('/expenses');
            } else {
                Session::flash('error', 'Failed to update expense.');
                $this->redirect('/expenses/edit/' . $id);
            }
        }
    }

    public function delete(int $id): void
    {
        $expense = $this->expenseModel->find($id);
        if (!$expense) {
            Session::flash('error', 'Expense not found.');
            $this->redirect('/expenses');
            return;
        }

        $this->financialTransactionModel->deleteByReference('expense', (int)$id);

        $result = $this->expenseModel->delete($id);

        if ($result) {
            Helper::logActivity('Deleted expense: ' . $expense['reference']);
            Session::flash('success', 'Expense deleted successfully.');
        } else {
            Session::flash('error', 'Failed to delete expense.');
        }

        $this->redirect('/expenses');
    }

    public function categories(): void
    {
        $categories = $this->expenseCategoryModel->all();
        $this->view('expenses/categories', ['categories' => $categories]);
    }

    public function storeCategory(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = $this->getInput();

            $validation = $this->validate($input, [
                'name' => 'required|min:2',
            ]);

            if ($validation !== true) {
                Session::flash('error', implode(' ', $validation));
                $this->redirect('/expenses/categories');
                return;
            }

            $categoryData = [
                'name' => trim($input['name']),
                'description' => trim($input['description'] ?? ''),
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $categoryId = $this->expenseCategoryModel->create($categoryData);

            if ($categoryId) {
                Helper::logActivity('Created expense category: ' . $categoryData['name']);
                Session::flash('success', 'Expense category created successfully.');
            } else {
                Session::flash('error', 'Failed to create expense category.');
            }

            $this->redirect('/expenses/categories');
        }
    }

    public function updateCategory(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $category = $this->expenseCategoryModel->find($id);
            if (!$category) {
                Session::flash('error', 'Expense category not found.');
                $this->redirect('/expenses/categories');
                return;
            }

            $input = $this->getInput();

            $validation = $this->validate($input, [
                'name' => 'required|min:2',
            ]);

            if ($validation !== true) {
                Session::flash('error', implode(' ', $validation));
                $this->redirect('/expenses/categories');
                return;
            }

            $categoryData = [
                'name' => trim($input['name']),
                'description' => trim($input['description'] ?? ''),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $result = $this->expenseCategoryModel->update($id, $categoryData);

            if ($result) {
                Helper::logActivity('Updated expense category: ' . $categoryData['name']);
                Session::flash('success', 'Expense category updated successfully.');
            } else {
                Session::flash('error', 'Failed to update expense category.');
            }

            $this->redirect('/expenses/categories');
        }
    }

    public function deleteCategory(int $id): void
    {
        $category = $this->expenseCategoryModel->find($id);
        if (!$category) {
            Session::flash('error', 'Expense category not found.');
            $this->redirect('/expenses/categories');
            return;
        }

        $expenseCount = $this->expenseModel->count(['expense_category_id' => $id]);

        if ($expenseCount > 0) {
            $result = $this->expenseCategoryModel->update($id, [
                'is_active' => 0,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            if ($result) {
                Helper::logActivity('Deactivated expense category: ' . $category['name'] . ' (has ' . $expenseCount . ' expenses)');
                Session::flash('success', 'Expense category deactivated.');
            } else {
                Session::flash('error', 'Failed to deactivate expense category.');
            }
        } else {
            $result = $this->expenseCategoryModel->delete($id);

            if ($result) {
                Helper::logActivity('Deleted expense category: ' . $category['name']);
                Session::flash('success', 'Expense category deleted successfully.');
            } else {
                Session::flash('error', 'Failed to delete expense category.');
            }
        }

        $this->redirect('/expenses/categories');
    }
}
