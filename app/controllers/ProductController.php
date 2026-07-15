<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\ActivityLog;
use App\Core\Auth;
use App\Core\Session;
use App\Core\Helper;

class ProductController extends Controller
{
    private $productModel;
    private $categoryModel;
    private $inventoryModel;
    private $activityLogModel;

    public function __construct()
    {
        $this->productModel = new Product();
        $this->categoryModel = new Category();
        $this->inventoryModel = new Inventory();
        $this->activityLogModel = new ActivityLog();
    }

    public function index(): void
    {
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 15;
        $offset = ($page - 1) * $perPage;
        $search = trim($_GET['search'] ?? '');
        $categoryId = (int)($_GET['category'] ?? 0);

        $filters = [];
        if ($search) {
            $filters['search'] = $search;
        }
        if ($categoryId) {
            $filters['category_id'] = $categoryId;
        }

        $products = $this->productModel->getPaginated($perPage, $offset, $filters);
        $totalProducts = $this->productModel->countFiltered($filters);
        $totalPages = max(1, ceil($totalProducts / $perPage));
        $categories = $this->categoryModel->allActive();

        $data = [
            'products' => $products,
            'categories' => $categories,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'totalProducts' => $totalProducts,
            'search' => $search,
            'selectedCategory' => $categoryId,
        ];

        $this->view('products/index', $data);
    }

    public function create(): void
    {
        $categories = $this->categoryModel->allActive();
        $this->view('products/create', ['categories' => $categories]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = $this->getInput();

            $validation = $this->validate($input, [
                'name' => 'required|min:2',
                'sku' => 'required|unique:products,sku',
                'category_id' => 'required|exists:categories,id',
                'cost_price' => 'required|numeric|min:0',
                'selling_price' => 'required|numeric|min:0',
                'quantity' => 'required|integer|min:0',
                'unit' => 'required',
            ]);

            if ($validation !== true) {
                Session::flash('error', implode(' ', $validation));
                $this->redirect('/products/create');
                return;
            }

            $productData = [
                'name' => trim($input['name']),
                'sku' => trim($input['sku']),
                'description' => trim($input['description'] ?? ''),
                'category_id' => (int)$input['category_id'],
                'cost_price' => (float)$input['cost_price'],
                'selling_price' => (float)$input['selling_price'],
                'quantity' => (int)$input['quantity'],
                'unit' => trim($input['unit']),
                'minimum_stock' => (int)($input['minimum_stock'] ?? 5),
                'expiry_date' => !empty($input['expiry_date']) ? $input['expiry_date'] : null,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'uploads/products/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = 'product_' . time() . '_' . uniqid() . '.' . $ext;
                $filepath = $uploadDir . $filename;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $filepath)) {
                    $productData['image'] = $filepath;
                }
            }

            $productId = $this->productModel->create($productData);

            if ($productId) {
                $this->inventoryModel->create([
                    'product_id' => $productId,
                    'type' => 'initial',
                    'quantity' => (int)$input['quantity'],
                    'reference' => 'Initial Stock',
                    'notes' => 'Initial stock added',
                    'created_at' => date('Y-m-d H:i:s'),
                ]);

                Helper::logActivity('Created product: ' . $productData['name']);
                Session::flash('success', 'Product created successfully.');
                $this->redirect('/products');
            } else {
                Session::flash('error', 'Failed to create product. Please try again.');
                $this->redirect('/products/create');
            }
        }
    }

    public function edit(int $id): void
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            Session::flash('error', 'Product not found.');
            $this->redirect('/products');
            return;
        }

        $categories = $this->categoryModel->allActive();
        $this->view('products/edit', ['product' => $product, 'categories' => $categories]);
    }

    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $product = $this->productModel->find($id);
            if (!$product) {
                Session::flash('error', 'Product not found.');
                $this->redirect('/products');
                return;
            }

            $input = $this->getInput();

            $validation = $this->validate($input, [
                'name' => 'required|min:2',
                'sku' => 'required|unique:products,sku,' . $id,
                'category_id' => 'required|exists:categories,id',
                'cost_price' => 'required|numeric|min:0',
                'selling_price' => 'required|numeric|min:0',
                'unit' => 'required',
            ]);

            if ($validation !== true) {
                Session::flash('error', implode(' ', $validation));
                $this->redirect('/products/edit/' . $id);
                return;
            }

            $productData = [
                'name' => trim($input['name']),
                'sku' => trim($input['sku']),
                'description' => trim($input['description'] ?? ''),
                'category_id' => (int)$input['category_id'],
                'cost_price' => (float)$input['cost_price'],
                'selling_price' => (float)$input['selling_price'],
                'minimum_stock' => (int)($input['minimum_stock'] ?? 5),
                'expiry_date' => !empty($input['expiry_date']) ? $input['expiry_date'] : null,
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'uploads/products/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $filename = 'product_' . time() . '_' . uniqid() . '.' . $ext;
                $filepath = $uploadDir . $filename;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $filepath)) {
                    if (!empty($product['image']) && file_exists($product['image'])) {
                        unlink($product['image']);
                    }
                    $productData['image'] = $filepath;
                }
            }

            $result = $this->productModel->update($id, $productData);

            if ($result) {
                Helper::logActivity('Updated product: ' . $productData['name']);
                Session::flash('success', 'Product updated successfully.');
                $this->redirect('/products');
            } else {
                Session::flash('error', 'Failed to update product. Please try again.');
                $this->redirect('/products/edit/' . $id);
            }
        }
    }

    public function delete(int $id): void
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            Session::flash('error', 'Product not found.');
            $this->redirect('/products');
            return;
        }

        $result = $this->productModel->update($id, ['is_active' => 0, 'updated_at' => date('Y-m-d H:i:s')]);

        if ($result) {
            Helper::logActivity('Deactivated product: ' . $product['name']);
            Session::flash('success', 'Product deactivated successfully.');
        } else {
            Session::flash('error', 'Failed to deactivate product.');
        }

        $this->redirect('/products');
    }

    public function show(int $id): void
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            Session::flash('error', 'Product not found.');
            $this->redirect('/products');
            return;
        }

        $category = $this->categoryModel->find($product['category_id']);
        $movements = $this->inventoryModel->getByProduct($id);

        $data = [
            'product' => $product,
            'category' => $category,
            'movements' => $movements,
        ];

        $this->view('products/show', $data);
    }

    public function search(): void
    {
        $query = trim($_GET['q'] ?? '');

        if (strlen($query) < 2) {
            $this->json([], 200);
            return;
        }

        $products = $this->productModel->search($query);
        $this->json($products, 200);
    }
}
