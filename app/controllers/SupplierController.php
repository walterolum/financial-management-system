<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Supplier;
use App\Models\SupplierPayment;
use App\Models\FinancialTransaction;
use App\Core\Session;
use App\Core\Helper;

class SupplierController extends Controller
{
    private $supplierModel;
    private $supplierPaymentModel;
    private $financialTransactionModel;

    public function __construct()
    {
        $this->supplierModel = new Supplier();
        $this->supplierPaymentModel = new SupplierPayment();
        $this->financialTransactionModel = new FinancialTransaction();
    }

    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;
        $search = trim($_GET['search'] ?? '');

        $result = $this->supplierModel->getPaginated($page, $perPage, $search);

        $suppliers = $result['data'];
        $totalSuppliers = $result['total'];
        $totalPages = $result['totalPages'];

        $data = [
            'suppliers' => $suppliers,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalSuppliers' => $totalSuppliers,
            'search' => $search,
        ];

        $this->view('suppliers/index', $data);
    }

    public function create(): void
    {
        $this->view('suppliers/create');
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
                $this->redirect('/suppliers/create');
                return;
            }

            $supplierData = [
                'name' => trim($input['name']),
                'phone' => trim($input['phone']),
                'email' => trim($input['email'] ?? ''),
                'address' => trim($input['address'] ?? ''),
                'contact_person' => trim($input['contact_person'] ?? ''),
                'outstanding_balance' => 0,
                'is_active' => 1,
                'notes' => trim($input['notes'] ?? ''),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $supplierId = $this->supplierModel->create($supplierData);

            if ($supplierId) {
                Helper::logActivity('Created supplier: ' . $supplierData['name']);
                Session::flash('success', 'Supplier created successfully.');
                $this->redirect('/suppliers');
            } else {
                Session::flash('error', 'Failed to create supplier. Please try again.');
                $this->redirect('/suppliers/create');
            }
        }
    }

    public function edit(int $id): void
    {
        $supplier = $this->supplierModel->find($id);
        if (!$supplier) {
            Session::flash('error', 'Supplier not found.');
            $this->redirect('/suppliers');
            return;
        }

        $this->view('suppliers/edit', ['supplier' => $supplier]);
    }

    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $supplier = $this->supplierModel->find($id);
            if (!$supplier) {
                Session::flash('error', 'Supplier not found.');
                $this->redirect('/suppliers');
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
                $this->redirect('/suppliers/edit/' . $id);
                return;
            }

            $supplierData = [
                'name' => trim($input['name']),
                'phone' => trim($input['phone']),
                'email' => trim($input['email'] ?? ''),
                'address' => trim($input['address'] ?? ''),
                'contact_person' => trim($input['contact_person'] ?? ''),
                'notes' => trim($input['notes'] ?? ''),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $result = $this->supplierModel->update($id, $supplierData);

            if ($result) {
                Helper::logActivity('Updated supplier: ' . $supplierData['name']);
                Session::flash('success', 'Supplier updated successfully.');
                $this->redirect('/suppliers');
            } else {
                Session::flash('error', 'Failed to update supplier.');
                $this->redirect('/suppliers/edit/' . $id);
            }
        }
    }

    public function delete(int $id): void
    {
        $supplier = $this->supplierModel->find($id);
        if (!$supplier) {
            Session::flash('error', 'Supplier not found.');
            $this->redirect('/suppliers');
            return;
        }

        if ($supplier['outstanding_balance'] > 0) {
            Session::flash('error', 'Cannot deactivate supplier with outstanding balance of ' . Helper::formatMoney($supplier['outstanding_balance']));
            $this->redirect('/suppliers');
            return;
        }

        $result = $this->supplierModel->update($id, [
            'is_active' => 0,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        if ($result) {
            Helper::logActivity('Deactivated supplier: ' . $supplier['name']);
            Session::flash('success', 'Supplier deactivated successfully.');
        } else {
            Session::flash('error', 'Failed to deactivate supplier.');
        }

        $this->redirect('/suppliers');
    }

    public function show(int $id): void
    {
        $supplier = $this->supplierModel->find($id);
        if (!$supplier) {
            Session::flash('error', 'Supplier not found.');
            $this->redirect('/suppliers');
            return;
        }

        $payments = $this->supplierPaymentModel->getBySupplier($id);
        $totalPayments = $this->supplierPaymentModel->getTotalBySupplier($id);

        $data = [
            'supplier' => $supplier,
            'payments' => $payments,
            'totalPayments' => Helper::formatMoney($totalPayments),
        ];

        $this->view('suppliers/show', $data);
    }

    public function recordPayment(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $supplier = $this->supplierModel->find($id);
            if (!$supplier) {
                Session::flash('error', 'Supplier not found.');
                $this->redirect('/suppliers');
                return;
            }

            $input = $this->getInput();

            $validation = $this->validate($input, [
                'amount' => 'required|numeric|min:0.01',
                'payment_method' => 'required|in:cash,mobile_money,bank_transfer',
            ]);

            if ($validation !== true) {
                Session::flash('error', implode(' ', $validation));
                $this->redirect('/suppliers/' . $id);
                return;
            }

            $amount = (float)$input['amount'];
            if ($amount > $supplier['outstanding_balance']) {
                Session::flash('error', 'Payment amount exceeds outstanding balance of ' . Helper::formatMoney($supplier['outstanding_balance']));
                $this->redirect('/suppliers/' . $id);
                return;
            }

            $paymentReference = Helper::generateNumber('SUP');

            $paymentData = [
                'supplier_id' => $id,
                'amount' => $amount,
                'payment_method' => $input['payment_method'],
                'reference_number' => $paymentReference,
                'notes' => trim($input['notes'] ?? ''),
                'payment_date' => date('Y-m-d'),
                'recorded_by' => $_SESSION['user_id'] ?? null,
                'created_at' => date('Y-m-d H:i:s'),
            ];

            $paymentId = $this->supplierPaymentModel->create($paymentData);

            if ($paymentId) {
                $newBalance = $supplier['outstanding_balance'] - $amount;
                $this->supplierModel->update($id, [
                    'outstanding_balance' => max(0, $newBalance),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

                $this->financialTransactionModel->recordTransaction(
                    'expense',
                    'supplier_payment',
                    'supplier_payment',
                    (int)$paymentId,
                    $amount,
                    'Payment to supplier: ' . $supplier['name'],
                    $_SESSION['user_id'] ?? 1
                );

                Helper::logActivity("Recorded payment of " . Helper::formatMoney($amount) . " to supplier: {$supplier['name']}");
                Session::flash('success', 'Payment recorded successfully.');
            } else {
                Session::flash('error', 'Failed to record payment.');
            }

            $this->redirect('/suppliers/' . $id);
        }
    }

    public function payments(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;
        $search = trim($_GET['search'] ?? '');

        $result = $this->supplierPaymentModel->getPaginated($page, $perPage, $search);

        $payments = $result['data'];
        $totalPayments = $result['total'];
        $totalPages = $result['totalPages'];
        $suppliers = $this->supplierModel->allActive();

        $data = [
            'payments' => $payments,
            'suppliers' => $suppliers,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalPayments' => $totalPayments,
            'supplierId' => $supplierId,
        ];

        $this->view('suppliers/payments', $data);
    }
}
