<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\CustomerPayment;
use App\Models\FinancialTransaction;
use App\Core\Session;
use App\Core\Helper;

class CustomerController extends Controller
{
    private $customerModel;
    private $saleModel;
    private $customerPaymentModel;
    private $financialTransactionModel;

    public function __construct()
    {
        $this->customerModel = new Customer();
        $this->saleModel = new Sale();
        $this->customerPaymentModel = new CustomerPayment();
        $this->financialTransactionModel = new FinancialTransaction();
    }

    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;
        $search = trim($_GET['search'] ?? '');

        $result = $this->customerModel->getPaginated($page, $perPage, $search);

        $customers = $result['data'];
        $totalCustomers = $result['total'];
        $totalPages = $result['totalPages'];

        $data = [
            'customers' => $customers,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalCustomers' => $totalCustomers,
            'search' => $search,
        ];

        $this->view('customers/index', $data);
    }

    public function create(): void
    {
        $this->view('customers/create');
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = $this->getInput();

            $validation = $this->validate($input, [
                'name' => 'required|min:2',
                'phone' => 'required',
                'email' => 'email',
            ]);

            if ($validation !== true) {
                Session::flash('error', implode(' ', $validation));
                $this->redirect('/customers/create');
                return;
            }

            $customerData = [
                'name' => trim($input['name']),
                'phone' => trim($input['phone']),
                'email' => trim($input['email'] ?? ''),
                'address' => trim($input['address'] ?? ''),
                'outstanding_balance' => 0,
                'is_active' => 1,
                'notes' => trim($input['notes'] ?? ''),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $customerId = $this->customerModel->create($customerData);

            if ($customerId) {
                Helper::logActivity('Created customer: ' . $customerData['name']);
                Session::flash('success', 'Customer created successfully.');
                $this->redirect('/customers');
            } else {
                Session::flash('error', 'Failed to create customer. Please try again.');
                $this->redirect('/customers/create');
            }
        }
    }

    public function edit(int $id): void
    {
        $customer = $this->customerModel->find($id);
        if (!$customer) {
            Session::flash('error', 'Customer not found.');
            $this->redirect('/customers');
            return;
        }

        $this->view('customers/edit', ['customer' => $customer]);
    }

    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $customer = $this->customerModel->find($id);
            if (!$customer) {
                Session::flash('error', 'Customer not found.');
                $this->redirect('/customers');
                return;
            }

            $input = $this->getInput();

            $validation = $this->validate($input, [
                'name' => 'required|min:2',
                'phone' => 'required',
                'email' => 'email',
            ]);

            if ($validation !== true) {
                Session::flash('error', implode(' ', $validation));
                $this->redirect('/customers/edit/' . $id);
                return;
            }

            $customerData = [
                'name' => trim($input['name']),
                'phone' => trim($input['phone']),
                'email' => trim($input['email'] ?? ''),
                'address' => trim($input['address'] ?? ''),
                'notes' => trim($input['notes'] ?? ''),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $result = $this->customerModel->update($id, $customerData);

            if ($result) {
                Helper::logActivity('Updated customer: ' . $customerData['name']);
                Session::flash('success', 'Customer updated successfully.');
                $this->redirect('/customers');
            } else {
                Session::flash('error', 'Failed to update customer.');
                $this->redirect('/customers/edit/' . $id);
            }
        }
    }

    public function delete(int $id): void
    {
        $customer = $this->customerModel->find($id);
        if (!$customer) {
            Session::flash('error', 'Customer not found.');
            $this->redirect('/customers');
            return;
        }

        if ($customer['outstanding_balance'] > 0) {
            Session::flash('error', 'Cannot deactivate customer with outstanding balance of ' . Helper::formatMoney($customer['outstanding_balance']));
            $this->redirect('/customers');
            return;
        }

        $result = $this->customerModel->update($id, [
            'is_active' => 0,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        if ($result) {
            Helper::logActivity('Deactivated customer: ' . $customer['name']);
            Session::flash('success', 'Customer deactivated successfully.');
        } else {
            Session::flash('error', 'Failed to deactivate customer.');
        }

        $this->redirect('/customers');
    }

    public function show(int $id): void
    {
        $customer = $this->customerModel->find($id);
        if (!$customer) {
            Session::flash('error', 'Customer not found.');
            $this->redirect('/customers');
            return;
        }

        $sales = $this->saleModel->getByCustomer($id);
        $payments = $this->customerPaymentModel->getByCustomer($id);
        $totalPurchases = $this->saleModel->getTotalByCustomer($id);
        $totalPayments = $this->customerPaymentModel->getTotalByCustomer($id);

        $data = [
            'customer' => $customer,
            'sales' => $sales,
            'payments' => $payments,
            'totalPurchases' => Helper::formatMoney($totalPurchases),
            'totalPayments' => Helper::formatMoney($totalPayments),
        ];

        $this->view('customers/show', $data);
    }

    public function payments(int $id): void
    {
        $customer = $this->customerModel->find($id);
        if (!$customer) {
            Session::flash('error', 'Customer not found.');
            $this->redirect('/customers');
            return;
        }

        $payments = $this->customerPaymentModel->getByCustomer($id);

        $data = [
            'customer' => $customer,
            'payments' => $payments,
        ];

        $this->view('customers/payments', $data);
    }

    public function recordPayment(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $customer = $this->customerModel->find($id);
            if (!$customer) {
                Session::flash('error', 'Customer not found.');
                $this->redirect('/customers');
                return;
            }

            $input = $this->getInput();

            $validation = $this->validate($input, [
                'amount' => 'required|numeric|min:0.01',
                'payment_method' => 'required|in:cash,mobile_money,bank_transfer',
            ]);

            if ($validation !== true) {
                Session::flash('error', implode(' ', $validation));
                $this->redirect('/customers/' . $id);
                return;
            }

            $amount = (float)$input['amount'];
            if ($amount > $customer['outstanding_balance']) {
                Session::flash('error', 'Payment amount exceeds outstanding balance of ' . Helper::formatMoney($customer['outstanding_balance']));
                $this->redirect('/customers/' . $id);
                return;
            }

            $paymentReference = Helper::generateNumber('PAY');
            $saleId = !empty($input['sale_id']) ? (int)$input['sale_id'] : null;

            $paymentData = [
                'customer_id' => $id,
                'sale_id' => $saleId,
                'amount' => $amount,
                'payment_method' => $input['payment_method'],
                'reference_number' => $paymentReference,
                'notes' => trim($input['notes'] ?? ''),
                'received_by' => $_SESSION['user_id'] ?? null,
                'created_at' => date('Y-m-d H:i:s'),
            ];

            $paymentId = $this->customerPaymentModel->create($paymentData);

            if ($paymentId) {
                $newBalance = $customer['outstanding_balance'] - $amount;
                $this->customerModel->update($id, [
                    'outstanding_balance' => max(0, $newBalance),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

                $this->financialTransactionModel->recordTransaction(
                    'income',
                    'customer_payment',
                    'customer_payment',
                    (int)$paymentId,
                    $amount,
                    'Payment from customer: ' . $customer['name'],
                    $_SESSION['user_id'] ?? 1
                );

                Helper::logActivity("Recorded payment of " . Helper::formatMoney($amount) . " from customer: {$customer['name']}");
                Session::flash('success', 'Payment recorded successfully.');
            } else {
                Session::flash('error', 'Failed to record payment.');
            }

            $this->redirect('/customers/' . $id);
        }
    }

    public function debtors(): void
    {
        $debtors = $this->customerModel->getDebtors();

        $totalDebt = 0;
        foreach ($debtors as $debtor) {
            $totalDebt += $debtor['outstanding_balance'];
        }

        $data = [
            'debtors' => $debtors,
            'totalDebt' => Helper::formatMoney($totalDebt),
        ];

        $this->view('customers/debtors', $data);
    }
}
