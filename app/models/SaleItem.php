<?php

namespace App\Models;

use App\Core\Model;

class SaleItem extends Model
{
    protected string $table = 'sale_items';

    public function create(array $data): string
    {
        if (!isset($data['created_at'])) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }
        return $this->db->insert($this->table, $data);
    }

    public function update($id, array $data): int
    {
        return $this->db->update(
            $this->table,
            $data,
            "{$this->primaryKey} = ?",
            [$id]
        );
    }

    public function getItemsBySale(int $saleId): array
    {
        return $this->db->fetchAll(
            "SELECT si.*, p.name as product_name, p.sku, p.unit
             FROM {$this->table} si
             LEFT JOIN products p ON si.product_id = p.id
             WHERE si.sale_id = ?
             ORDER BY si.id ASC",
            [$saleId]
        );
    }

    public function getBySale(int $saleId): array
    {
        return $this->getItemsBySale($saleId);
    }

    public function getTopSellingProducts(int $limit = 10, ?string $startDate = null, ?string $endDate = null): array
    {
        $sql = "SELECT si.product_id, p.name as product_name, p.sku, p.unit,
                SUM(si.quantity) as total_quantity,
                SUM(si.total) as total_revenue,
                COUNT(DISTINCT si.sale_id) as total_transactions
             FROM {$this->table} si
             LEFT JOIN products p ON si.product_id = p.id
             LEFT JOIN sales s ON si.sale_id = s.id";
        $params = [];
        $conditions = [];

        if ($startDate !== null && $endDate !== null) {
            $conditions[] = "DATE(s.created_at) BETWEEN ? AND ?";
            $params[] = $startDate;
            $params[] = $endDate;
        }

        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }

        $sql .= " GROUP BY si.product_id, p.name, p.sku, p.unit
                  ORDER BY total_quantity DESC
                  LIMIT ?";
        $params[] = $limit;

        return $this->db->fetchAll($sql, $params);
    }

    public function getSalesByCategory(?string $startDate = null, ?string $endDate = null): array
    {
        $sql = "SELECT c.id as category_id, c.name as category_name,
                SUM(si.total) as total_revenue,
                SUM(si.quantity) as total_quantity,
                COUNT(DISTINCT si.sale_id) as total_transactions
             FROM {$this->table} si
             LEFT JOIN products p ON si.product_id = p.id
             LEFT JOIN categories c ON p.category_id = c.id
             LEFT JOIN sales s ON si.sale_id = s.id";
        $params = [];
        $conditions = [];

        if ($startDate !== null && $endDate !== null) {
            $conditions[] = "DATE(s.created_at) BETWEEN ? AND ?";
            $params[] = $startDate;
            $params[] = $endDate;
        }

        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }

        $sql .= " GROUP BY c.id, c.name ORDER BY total_revenue DESC";

        return $this->db->fetchAll($sql, $params);
    }

    public function getSalesReport(string $startDate, string $endDate): array
    {
        return $this->db->fetchAll(
            "SELECT si.*, p.name as product_name, p.sku,
                s.sale_number, s.created_at as sale_date
             FROM {$this->table} si
             LEFT JOIN products p ON si.product_id = p.id
             LEFT JOIN sales s ON si.sale_id = s.id
             WHERE DATE(s.created_at) BETWEEN ? AND ?
             ORDER BY s.created_at DESC, si.id ASC",
            [$startDate, $endDate]
        );
    }
}
