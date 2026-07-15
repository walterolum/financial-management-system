<?php

namespace App\Models;

use App\Core\Model;

class Product extends Model
{
    protected string $table = 'products';

    public function findBySku(string $sku): ?array
    {
        return $this->db->fetch("SELECT * FROM {$this->table} WHERE sku = ?", [$sku]);
    }

    public function getLowStock(int $threshold = 10): array
    {
        return $this->db->fetchAll(
            "SELECT p.*, c.name as category_name, s.name as supplier_name
             FROM {$this->table} p
             LEFT JOIN categories c ON p.category_id = c.id
             LEFT JOIN suppliers s ON p.supplier_id = s.id
             WHERE p.quantity_in_stock <= ? AND p.is_active = 1
             ORDER BY p.quantity_in_stock ASC",
            [$threshold]
        );
    }

    public function getOutOfStock(): array
    {
        return $this->db->fetchAll(
            "SELECT p.*, c.name as category_name, s.name as supplier_name
             FROM {$this->table} p
             LEFT JOIN categories c ON p.category_id = c.id
             LEFT JOIN suppliers s ON p.supplier_id = s.id
             WHERE p.quantity_in_stock = 0 AND p.is_active = 1
             ORDER BY p.name ASC"
        );
    }

    public function getExpiringSoon(int $days = 30): array
    {
        $futureDate = date('Y-m-d', strtotime("+{$days} days"));
        return $this->db->fetchAll(
            "SELECT p.*, c.name as category_name, s.name as supplier_name
             FROM {$this->table} p
             LEFT JOIN categories c ON p.category_id = c.id
             LEFT JOIN suppliers s ON p.supplier_id = s.id
             WHERE p.expiry_date IS NOT NULL
               AND p.expiry_date <= ?
               AND p.expiry_date >= CURDATE()
               AND p.is_active = 1
             ORDER BY p.expiry_date ASC",
            [$futureDate]
        );
    }

    public function getProductsByCategory(int $categoryId): array
    {
        return $this->db->fetchAll(
            "SELECT p.*, c.name as category_name, s.name as supplier_name
             FROM {$this->table} p
             LEFT JOIN categories c ON p.category_id = c.id
             LEFT JOIN suppliers s ON p.supplier_id = s.id
             WHERE p.category_id = ? AND p.is_active = 1
             ORDER BY p.name ASC",
            [$categoryId]
        );
    }

    public function getProductWithDetails(int $id): ?array
    {
        return $this->db->fetch(
            "SELECT p.*, c.name as category_name, s.name as supplier_name, s.phone as supplier_phone
             FROM {$this->table} p
             LEFT JOIN categories c ON p.category_id = c.id
             LEFT JOIN suppliers s ON p.supplier_id = s.id
             WHERE p.id = ?",
            [$id]
        );
    }

    public function updateStock(int $id, int $quantityChange): int
    {
        return $this->db->query(
            "UPDATE {$this->table} SET quantity_in_stock = quantity_in_stock + ? WHERE id = ?",
            [$quantityChange, $id]
        )->rowCount();
    }

    public function getInventoryValue(): array
    {
        $row = $this->db->fetch(
            "SELECT
                COUNT(*) as total_products,
                SUM(quantity_in_stock) as total_units,
                SUM(quantity_in_stock * buying_price) as total_cost_value,
                SUM(quantity_in_stock * selling_price) as total_retail_value
             FROM {$this->table}
             WHERE is_active = 1"
        );
        return $row ?: [
            'total_products' => 0,
            'total_units' => 0,
            'total_cost_value' => 0,
            'total_retail_value' => 0,
        ];
    }

    public function search(string $term): array
    {
        $like = "%{$term}%";
        return $this->db->fetchAll(
            "SELECT p.*, c.name as category_name, s.name as supplier_name
             FROM {$this->table} p
             LEFT JOIN categories c ON p.category_id = c.id
             LEFT JOIN suppliers s ON p.supplier_id = s.id
             WHERE (p.name LIKE ? OR p.sku LIKE ?) AND p.is_active = 1
             ORDER BY p.name ASC",
            [$like, $like]
        );
    }

    public function countActive(): int
    {
        return (int) ($this->db->fetch("SELECT COUNT(*) as c FROM {$this->table} WHERE is_active = 1")['c'] ?? 0);
    }

    public function countLowStock(int $threshold = 10): int
    {
        return (int) ($this->db->fetch("SELECT COUNT(*) as c FROM {$this->table} WHERE quantity_in_stock > 0 AND quantity_in_stock <= ? AND is_active = 1", [$threshold])['c'] ?? 0);
    }

    public function countOutOfStock(): int
    {
        return (int) ($this->db->fetch("SELECT COUNT(*) as c FROM {$this->table} WHERE quantity_in_stock = 0 AND is_active = 1")['c'] ?? 0);
    }

    public function countNearExpiry(int $days = 30): int
    {
        return (int) ($this->db->fetch("SELECT COUNT(*) as c FROM {$this->table} WHERE expiry_date IS NOT NULL AND expiry_date <= DATE_ADD(CURDATE(), INTERVAL ? DAY) AND expiry_date >= CURDATE() AND is_active = 1", [$days])['c'] ?? 0);
    }

    public function getLowStockProducts(int $threshold = 10): array
    {
        return $this->getLowStock($threshold);
    }

    public function countByCategory(int $categoryId): int
    {
        return (int) ($this->db->fetch("SELECT COUNT(*) as c FROM {$this->table} WHERE category_id = ? AND is_active = 1", [$categoryId])['c'] ?? 0);
    }

    public function searchWithStock(string $term): array
    {
        return $this->search($term);
    }

    public function allActive(): array
    {
        return $this->db->fetchAll(
            "SELECT p.*, c.name as category_name, s.name as supplier_name
             FROM {$this->table} p
             LEFT JOIN categories c ON p.category_id = c.id
             LEFT JOIN suppliers s ON p.supplier_id = s.id
             WHERE p.is_active = 1
             ORDER BY p.name ASC"
        );
    }

    public function getTotalStockValue(): array
    {
        return $this->getInventoryValue();
    }

    public function getOutOfStockProducts(): array
    {
        return $this->getOutOfStock();
    }

    public function getExpiringProducts(int $days = 30): array
    {
        return $this->getExpiringSoon($days);
    }

    public function getProductsForPOS(string $search): array
    {
        $like = "%{$search}%";
        return $this->db->fetchAll(
            "SELECT p.id, p.name, p.sku, p.selling_price, p.quantity_in_stock, p.unit, c.name as category_name
             FROM {$this->table} p
             LEFT JOIN categories c ON p.category_id = c.id
             WHERE (p.name LIKE ? OR p.sku LIKE ? OR c.name LIKE ?)
               AND p.is_active = 1
               AND p.quantity_in_stock > 0
             ORDER BY p.name ASC
             LIMIT 50",
            [$like, $like, $like]
        );
    }

    public function getPaginated(int $perPage = 20, int $offset = 0, array $filters = []): array
    {
        $sql = "SELECT p.*, c.name as category_name, s.name as supplier_name
                FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN suppliers s ON p.supplier_id = s.id";
        $params = [];
        $whereClauses = [];

        if (!empty($filters['search'])) {
            $like = "%{$filters['search']}%";
            $whereClauses[] = "(p.name LIKE ? OR p.sku LIKE ? OR c.name LIKE ?)";
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
        if (!empty($filters['category_id'])) {
            $whereClauses[] = "p.category_id = ?";
            $params[] = (int) $filters['category_id'];
        }

        if (!empty($whereClauses)) {
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }

        $sql .= " ORDER BY p.name ASC LIMIT {$perPage} OFFSET {$offset}";
        return $this->db->fetchAll($sql, $params);
    }

    public function countFiltered(array $filters = []): int
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} p
                LEFT JOIN categories c ON p.category_id = c.id";
        $params = [];
        $whereClauses = [];

        if (!empty($filters['search'])) {
            $like = "%{$filters['search']}%";
            $whereClauses[] = "(p.name LIKE ? OR p.sku LIKE ? OR c.name LIKE ?)";
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
        if (!empty($filters['category_id'])) {
            $whereClauses[] = "p.category_id = ?";
            $params[] = (int) $filters['category_id'];
        }

        if (!empty($whereClauses)) {
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }

        $row = $this->db->fetch($sql, $params);
        return (int) ($row['count'] ?? 0);
    }
}
