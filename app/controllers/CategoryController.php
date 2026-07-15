<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Core\Session;
use App\Core\Helper;

class CategoryController extends Controller
{
    private $categoryModel;
    private $productModel;

    public function __construct()
    {
        $this->categoryModel = new Category();
        $this->productModel = new Product();
    }

    public function index(): void
    {
        $categories = $this->categoryModel->allWithChildren();
        $this->view('categories/index', ['categories' => $categories]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = $this->getInput();

            $validation = $this->validate($input, [
                'name' => 'required|min:2',
            ]);

            if ($validation !== true) {
                Session::flash('error', implode(' ', $validation));
                $this->redirect('/categories');
                return;
            }

            $categoryData = [
                'name' => trim($input['name']),
                'description' => trim($input['description'] ?? ''),
                'parent_id' => !empty($input['parent_id']) ? (int)$input['parent_id'] : null,
                'is_active' => 1,
                'sort_order' => (int)($input['sort_order'] ?? 0),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $categoryId = $this->categoryModel->create($categoryData);

            if ($categoryId) {
                Helper::logActivity('Created category: ' . $categoryData['name']);
                Session::flash('success', 'Category created successfully.');
            } else {
                Session::flash('error', 'Failed to create category. Please try again.');
            }

            $this->redirect('/categories');
        }
    }

    public function update(int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $category = $this->categoryModel->find($id);
            if (!$category) {
                Session::flash('error', 'Category not found.');
                $this->redirect('/categories');
                return;
            }

            $input = $this->getInput();

            $validation = $this->validate($input, [
                'name' => 'required|min:2',
            ]);

            if ($validation !== true) {
                Session::flash('error', implode(' ', $validation));
                $this->redirect('/categories');
                return;
            }

            $categoryData = [
                'name' => trim($input['name']),
                'description' => trim($input['description'] ?? ''),
                'parent_id' => !empty($input['parent_id']) ? (int)$input['parent_id'] : null,
                'sort_order' => (int)($input['sort_order'] ?? 0),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            if ((int)$input['parent_id'] === $id) {
                $categoryData['parent_id'] = null;
            }

            $result = $this->categoryModel->update($id, $categoryData);

            if ($result) {
                Helper::logActivity('Updated category: ' . $categoryData['name']);
                Session::flash('success', 'Category updated successfully.');
            } else {
                Session::flash('error', 'Failed to update category.');
            }

            $this->redirect('/categories');
        }
    }

    public function delete(int $id): void
    {
        $category = $this->categoryModel->find($id);
        if (!$category) {
            Session::flash('error', 'Category not found.');
            $this->redirect('/categories');
            return;
        }

        $productCount = $this->productModel->countByCategory($id);

        if ($productCount > 0) {
            $result = $this->categoryModel->update($id, [
                'is_active' => 0,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            if ($result) {
                Helper::logActivity('Deactivated category: ' . $category['name'] . ' (has ' . $productCount . ' products)');
                Session::flash('success', 'Category deactivated. It has ' . $productCount . ' associated products.');
            } else {
                Session::flash('error', 'Failed to deactivate category.');
            }
        } else {
            $children = $this->categoryModel->getChildren($id);
            foreach ($children as $child) {
                $this->categoryModel->update($child['id'], [
                    'parent_id' => $category['parent_id'],
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }

            $result = $this->categoryModel->delete($id);

            if ($result) {
                Helper::logActivity('Deleted category: ' . $category['name']);
                Session::flash('success', 'Category deleted successfully.');
            } else {
                Session::flash('error', 'Failed to delete category.');
            }
        }

        $this->redirect('/categories');
    }

    public function reorder(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = $this->getInput();
            $orders = $input['orders'] ?? [];

            if (!empty($orders)) {
                foreach ($orders as $item) {
                    $categoryId = (int)$item['id'];
                    $sortOrder = (int)$item['sort_order'];
                    $this->categoryModel->update($categoryId, [
                        'sort_order' => $sortOrder,
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
                }

                Helper::logActivity('Reordered categories');
                $this->json(['success' => true, 'message' => 'Categories reordered successfully.'], 200);
            } else {
                $this->json(['success' => false, 'message' => 'No ordering data provided.'], 400);
            }
        } else {
            $this->json(['success' => false, 'message' => 'Invalid request method.'], 405);
        }
    }
}
