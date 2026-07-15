<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Inventory extends Model
{
    protected string $table = 'inventory';

    public function getStockMovements(int $productId, int $limit = 50): array
    {
        return $this->db->fetchAll(
            "SELECT i.*, u.full_name as performed_by_name, p.name as product_name
             FROM {$this->table} i
             LEFT JOIN users u ON i.performed_by = u.id
             LEFT JOIN products p ON i.product_id = p.id
             WHERE i.product_id = ?
             ORDER BY i.created_at DESC
             LIMIT ?",
            [$productId, $limit]
        );
    }

    public function getByProduct(int $productId, int $limit = 50): array
    {
        return $this->getStockMovements($productId, $limit);
    }

    public function addStock(int $productId, int $quantity, string $notes, int $userId): string
    {
        $inventoryId = $this->db->insert($this->table, [
            'product_id' => $productId,
            'quantity_change' => $quantity,
            'type' => 'in',
            'notes' => $notes,
            'performed_by' => $userId,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $this->db->query(
            "UPDATE products SET quantity_in_stock = quantity_in_stock + ? WHERE id = ?",
            [$quantity, $productId]
        );

        return $inventoryId;
    }

    public function reduceStock(int $productId, int $quantity, string $notes, int $userId): string
    {
        $inventoryId = $this->db->insert($this->table, [
            'product_id' => $productId,
            'quantity_change' => -$quantity,
            'type' => 'out',
            'notes' => $notes,
            'performed_by' => $userId,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $this->db->query(
            "UPDATE products SET quantity_in_stock = quantity_in_stock - ? WHERE id = ?",
            [$quantity, $productId]
        );

        return $inventoryId;
    }

    public function adjustStock(int $productId, int $newQuantity, string $notes, int $userId): string
    {
        $current = $this->db->fetch(
            "SELECT quantity_in_stock FROM products WHERE id = ?",
            [$productId]
        );
        $currentQty = (int) ($current['quantity_in_stock'] ?? 0);
        $change = $newQuantity - $currentQty;

        $inventoryId = $this->db->insert($this->table, [
            'product_id' => $productId,
            'quantity_change' => $change,
            'type' => 'adjustment',
            'notes' => $notes,
            'performed_by' => $userId,
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        $this->db->update('products', [
            'quantity_in_stock' => $newQuantity,
        ], 'id = ?', [$productId]);

        return $inventoryId;
    }

    public function getRecentMovements(int $limit = 20): array
    {
        return $this->db->fetchAll(
            "SELECT i.*, u.full_name as performed_by_name, p.name as product_name, p.sku
             FROM {$this->table} i
             LEFT JOIN users u ON i.performed_by = u.id
             LEFT JOIN products p ON i.product_id = p.id
             ORDER BY i.created_at DESC
             LIMIT ?",
            [$limit]
        );
    }

    public function getStockByProduct(int $productId): ?array
    {
        return $this->db->fetch(
            "SELECT p.id, p.name, p.sku, p.quantity_in_stock, p.unit, c.name as category_name
             FROM products p
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE p.id = ?",
            [$productId]
        );
    }

    public function getTotalInventoryValue(): array
    {
        $row = $this->db->fetch(
            "SELECT
                SUM(quantity_in_stock * buying_price) as cost_value,
                SUM(quantity_in_stock * selling_price) as retail_value
             FROM products
             WHERE is_active = 1"
        );
        return $row ?: ['cost_value' => 0, 'retail_value' => 0];
    }

    public function getPaginated(int $page = 1, int $perPage = 20, string $search = '', ?int $type = null): array
    {
        $sql = "SELECT i.*, u.full_name as performed_by_name, p.name as product_name, p.sku
                FROM {$this->table} i
                LEFT JOIN users u ON i.performed_by = u.id
                LEFT JOIN products p ON i.product_id = p.id";
        $countSql = "SELECT COUNT(*) as count FROM {$this->table} i";
        $params = [];
        $whereClauses = [];

        if ($search !== '') {
            $whereClauses[] = "(p.name LIKE ? OR p.sku LIKE ? OR i.notes LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }

        if (!empty($whereClauses)) {
            $where = " WHERE " . implode(' AND ', $whereClauses);
            $sql .= $where;
            $countSql .= $where;
        }

        $countRow = $this->db->fetch($countSql, $params);
        $total = (int) ($countRow['count'] ?? 0);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = max(1, min($page, $totalPages));
        $offset = ($page - 1) * $perPage;

        $sql .= " ORDER BY i.created_at DESC LIMIT {$perPage} OFFSET {$offset}";
        $data = $this->db->fetchAll($sql, $params);

        return [
            'data' => $data, 'total' => $total, 'page' => $page,
            'perPage' => $perPage, 'totalPages' => $totalPages,
        ];
    }

    public function countFiltered(string $search = ''): int
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} i
                LEFT JOIN products p ON i.product_id = p.id";
        $params = [];
        $whereClauses = [];

        if ($search !== '') {
            $whereClauses[] = "(p.name LIKE ? OR p.sku LIKE ? OR i.notes LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }
        if (!empty($whereClauses)) {
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }

        $row = $this->db->fetch($sql, $params);
        return (int) ($row['count'] ?? 0);
    }
}
