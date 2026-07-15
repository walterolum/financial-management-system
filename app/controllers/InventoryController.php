<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Inventory;
use App\Models\Category;
use App\Core\Session;
use App\Core\Helper;

class InventoryController extends Controller
{
    private $productModel;
    private $inventoryModel;
    private $categoryModel;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->inventoryModel = new Inventory();
        $this->categoryModel = new Category();
    }

    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;
        $search = trim($_GET['search'] ?? '');

        $products = $this->productModel->allActive();
        $totalProducts = count($products);
        $stockValue = $this->productModel->getTotalStockValue();
        $lowStockCount = $this->productModel->countLowStock(10);
        $outOfStockCount = $this->productModel->countOutOfStock();

        $data = [
            'products' => $products,
            'currentPage' => $page,
            'totalPages' => 1,
            'totalProducts' => $totalProducts,
            'search' => $search,
            'totalStockValue' => Helper::formatMoney($stockValue['cost_value'] ?? 0),
            'totalValue' => $stockValue['cost_value'] ?? 0,
            'lowStockCount' => $lowStockCount,
            'outOfStockCount' => $outOfStockCount,
            'categories' => $this->categoryModel->allActive(),
            'categoryFilter' => (int)($_GET['category'] ?? 0),
        ];

        $this->view('inventory/index', $data);
    }

    public function addStock(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processAddStock();
            return;
        }

        $productId = (int)($_GET['product_id'] ?? 0);
        $product = null;
        if ($productId) {
            $product = $this->productModel->find($productId);
        }

        $products = $this->productModel->allActive();

        $data = [
            'product' => $product,
            'products' => $products,
        ];

        $this->view('inventory/add_stock', $data);
    }

    public function processAddStock(): void
    {
        $input = $this->getInput();

        $productId = (int)($input['product_id'] ?? 0);
        $quantity = (int)($input['quantity'] ?? 0);
        $notes = trim($input['notes'] ?? trim($input['reference'] ?? ''));

        if ($productId <= 0 || $quantity <= 0) {
            Session::flash('error', 'Please select a product and enter a valid quantity.');
            $this->redirect('/inventory/add-stock');
            return;
        }

        $product = $this->productModel->find($productId);
        if (!$product) {
            Session::flash('error', 'Product not found.');
            $this->redirect('/inventory/add-stock');
            return;
        }

        $userId = $_SESSION['user_id'] ?? 1;
        $this->inventoryModel->addStock($productId, $quantity, $notes, $userId);

        Helper::logActivity("Added {$quantity} units to product: {$product['name']}");
        Session::flash('success', "Stock added successfully. New quantity: " . ($product['quantity_in_stock'] + $quantity));
        $this->redirect('/inventory');
    }

    public function reduceStock(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = $this->getInput();

            $productId = (int)($input['product_id'] ?? 0);
            $quantity = (int)($input['quantity'] ?? 0);
            $notes = trim($input['reason'] ?? trim($input['notes'] ?? ''));

            if ($productId <= 0 || $quantity <= 0) {
                Session::flash('error', 'Please select a product and enter a valid quantity.');
                $this->redirect('/inventory');
                return;
            }

            $product = $this->productModel->find($productId);
            if (!$product) {
                Session::flash('error', 'Product not found.');
                $this->redirect('/inventory');
                return;
            }

            if ($quantity > $product['quantity_in_stock']) {
                Session::flash('error', 'Insufficient stock. Available: ' . $product['quantity_in_stock']);
                $this->redirect('/inventory');
                return;
            }

            $userId = $_SESSION['user_id'] ?? 1;
            $this->inventoryModel->reduceStock($productId, $quantity, $notes, $userId);

            Helper::logActivity("Reduced {$quantity} units from product: {$product['name']}");
            Session::flash('success', "Stock reduced successfully. New quantity: " . ($product['quantity_in_stock'] - $quantity));
            $this->redirect('/inventory');
        }
    }

    public function movements(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;
        $search = trim($_GET['search'] ?? '');

        $result = $this->inventoryModel->getPaginated($page, $perPage, $search);
        $products = $this->productModel->allActive();

        $data = [
            'movements' => $result['data'],
            'products' => $products,
            'currentPage' => $result['page'],
            'totalPages' => $result['totalPages'],
            'totalMovements' => $result['total'],
            'search' => $search,
            'dateFrom' => $_GET['date_from'] ?? '',
            'dateTo' => $_GET['date_to'] ?? '',
            'typeFilter' => $_GET['type'] ?? '',
        ];

        $this->view('inventory/movements', $data);
    }

    public function alerts(): void
    {
        $lowStockProducts = $this->productModel->getLowStockProducts(10);
        $outOfStockProducts = $this->productModel->getOutOfStockProducts();
        $expiringProducts = $this->productModel->getExpiringProducts(30);

        $data = [
            'lowStockProducts' => $lowStockProducts,
            'outOfStockProducts' => $outOfStockProducts,
            'expiringProducts' => $expiringProducts,
        ];

        $this->view('inventory/alerts', $data);
    }

    public function adjustStock(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = $this->getInput();

            $productId = (int)($input['product_id'] ?? 0);
            $newQuantity = (int)($input['new_quantity'] ?? 0);
            $notes = trim($input['reason'] ?? '');

            if ($productId <= 0 || $newQuantity < 0) {
                Session::flash('error', 'Please select a product and enter a valid quantity.');
                $this->redirect('/inventory');
                return;
            }

            $product = $this->productModel->find($productId);
            if (!$product) {
                Session::flash('error', 'Product not found.');
                $this->redirect('/inventory');
                return;
            }

            $userId = $_SESSION['user_id'] ?? 1;
            $this->inventoryModel->adjustStock($productId, $newQuantity, $notes, $userId);

            Helper::logActivity("Adjusted stock for {$product['name']}: {$product['quantity_in_stock']} -> {$newQuantity}");
            Session::flash('success', 'Stock adjusted successfully.');
            $this->redirect('/inventory');
        }
    }
}
