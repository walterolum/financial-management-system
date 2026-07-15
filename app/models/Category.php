<?php

namespace App\Models;

use App\Core\Model;

class Category extends Model
{
    protected string $table = 'categories';

    public function getTree(): array
    {
        $all = $this->db->fetchAll(
            "SELECT * FROM {$this->table} ORDER BY sort_order ASC, name ASC"
        );

        $grouped = [];
        foreach ($all as $cat) {
            $cat['children'] = [];
            $grouped[$cat['parent_id'] ?? 0][] = $cat;
        }

        $tree = $grouped[0] ?? [];
        $this->buildChildren($tree, $grouped);

        return $tree;
    }

    public function allWithChildren(): array
    {
        return $this->getTree();
    }

    private function buildChildren(array &$items, array $grouped): void
    {
        foreach ($items as &$item) {
            $children = $grouped[$item['id']] ?? [];
            if ($children) {
                $item['children'] = $children;
                $this->buildChildren($item['children'], $grouped);
            }
        }
    }

    public function getActiveCategories(): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY sort_order ASC, name ASC"
        );
    }

    public function allActive(): array
    {
        return $this->getActiveCategories();
    }

    public function countActive(): int
    {
        $row = $this->db->fetch("SELECT COUNT(*) as count FROM {$this->table} WHERE is_active = 1");
        return (int) ($row['count'] ?? 0);
    }

    public function getSubcategories(int $parentId): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE parent_id = ? ORDER BY sort_order ASC, name ASC",
            [$parentId]
        );
    }

    public function getChildren(int $parentId): array
    {
        return $this->getSubcategories($parentId);
    }

    public function getCategoryProductCount(int $categoryId): int
    {
        $row = $this->db->fetch(
            "SELECT COUNT(*) as count FROM products WHERE category_id = ?",
            [$categoryId]
        );
        return (int) ($row['count'] ?? 0);
    }

    public function getStockBreakdown(): array
    {
        return $this->db->fetchAll(
            "SELECT c.id, c.name,
                    COUNT(p.id) as product_count,
                    COALESCE(SUM(p.quantity_in_stock), 0) as total_stock
             FROM {$this->table} c
             LEFT JOIN products p ON c.id = p.category_id AND p.is_active = 1
             WHERE c.is_active = 1
             GROUP BY c.id, c.name
             ORDER BY c.sort_order ASC, c.name ASC"
        );
    }

    public function reorder(int $id, int $newOrder): int
    {
        return $this->db->update($this->table, [
            'sort_order' => $newOrder,
        ], 'id = ?', [$id]);
    }

    public function search(string $term): array
    {
        $like = "%{$term}%";
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE name LIKE ? OR description LIKE ? ORDER BY sort_order ASC, name ASC",
            [$like, $like]
        );
    }
}
