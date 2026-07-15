<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class Sale extends Model
{
    protected string $table = 'sales';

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

    public function findBySaleNumber(string $saleNumber): ?array
    {
        $sale = $this->db->fetch(
            "SELECT s.*, c.name as customer_name, c.phone as customer_phone,
                    u.full_name as created_by_name
             FROM {$this->table} s
             LEFT JOIN customers c ON s.customer_id = c.id
             LEFT JOIN users u ON s.created_by = u.id
             WHERE s.sale_number = ?",
            [$saleNumber]
        );

        if ($sale) {
            $sale['items'] = $this->db->fetchAll(
                "SELECT si.*, p.name as product_name, p.sku
                 FROM sale_items si
                 LEFT JOIN products p ON si.product_id = p.id
                 WHERE si.sale_id = ?",
                [$sale['id']]
            );
        }

        return $sale;
    }

    public function getSalesByDate(string $date): array
    {
        return $this->db->fetchAll(
            "SELECT s.*, c.name as customer_name, u.full_name as created_by_name
             FROM {$this->table} s
             LEFT JOIN customers c ON s.customer_id = c.id
             LEFT JOIN users u ON s.created_by = u.id
             WHERE DATE(s.created_at) = ?
             ORDER BY s.created_at DESC",
            [$date]
        );
    }

    public function getByDate(string $date): array
    {
        return $this->getSalesByDate($date);
    }

    public function getSalesByDateRange(string $startDate, string $endDate): array
    {
        return $this->db->fetchAll(
            "SELECT s.*, c.name as customer_name, u.full_name as created_by_name
             FROM {$this->table} s
             LEFT JOIN customers c ON s.customer_id = c.id
             LEFT JOIN users u ON s.created_by = u.id
             WHERE DATE(s.created_at) BETWEEN ? AND ?
             ORDER BY s.created_at DESC",
            [$startDate, $endDate]
        );
    }

    public function getByDateRange(string $startDate, string $endDate): array
    {
        return $this->getSalesByDateRange($startDate, $endDate);
    }

    public function getDailySales(string $date): array
    {
        $row = $this->db->fetch(
            "SELECT
                COUNT(*) as total_transactions,
                COALESCE(SUM(total), 0) as total_revenue,
                COALESCE(SUM(total - discount + tax), 0) as net_sales,
                COALESCE(SUM(discount), 0) as total_discounts,
                COALESCE(SUM(tax), 0) as total_tax
             FROM {$this->table}
             WHERE DATE(created_at) = ? AND payment_status != 'cancelled'",
            [$date]
        );
        return $row ?: [];
    }

    public function getWeeklySales(): array
    {
        return $this->db->fetchAll(
            "SELECT DATE(created_at) as date,
                COUNT(*) as total_transactions,
                COALESCE(SUM(total), 0) as total_revenue
             FROM {$this->table}
             WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
               AND payment_status != 'cancelled'
             GROUP BY DATE(created_at)
             ORDER BY date DESC"
        );
    }

    public function getMonthlySales(string $month, string $year): array
    {
        return $this->db->fetchAll(
            "SELECT DATE(created_at) as date,
                COUNT(*) as total_transactions,
                COALESCE(SUM(total), 0) as total_revenue
             FROM {$this->table}
             WHERE MONTH(created_at) = ? AND YEAR(created_at) = ?
               AND payment_status != 'cancelled'
             GROUP BY DATE(created_at)
             ORDER BY date ASC",
            [$month, $year]
        );
    }

    public function getYearlySales(string $year): array
    {
        return $this->db->fetchAll(
            "SELECT MONTH(created_at) as month,
                COUNT(*) as total_transactions,
                COALESCE(SUM(total), 0) as total_revenue
             FROM {$this->table}
             WHERE YEAR(created_at) = ?
               AND payment_status != 'cancelled'
             GROUP BY MONTH(created_at)
             ORDER BY month ASC",
            [$year]
        );
    }

    public function getSalesByAttendant(int $userId): array
    {
        return $this->db->fetchAll(
            "SELECT s.*, c.name as customer_name
             FROM {$this->table} s
             LEFT JOIN customers c ON s.customer_id = c.id
             WHERE s.created_by = ?
             ORDER BY s.created_at DESC",
            [$userId]
        );
    }

    public function getRecentSales(int $limit = 10): array
    {
        return $this->db->fetchAll(
            "SELECT s.*, c.name as customer_name, u.full_name as created_by_name
             FROM {$this->table} s
             LEFT JOIN customers c ON s.customer_id = c.id
             LEFT JOIN users u ON s.created_by = u.id
             ORDER BY s.created_at DESC
             LIMIT ?",
            [$limit]
        );
    }

    public function getTotalSales(?string $startDate = null, ?string $endDate = null): array
    {
        $sql = "SELECT
            COUNT(*) as total_transactions,
            COALESCE(SUM(total), 0) as total_revenue,
            COALESCE(SUM(total - discount + tax), 0) as net_sales,
            COALESCE(SUM(discount), 0) as total_discounts,
            COALESCE(SUM(tax), 0) as total_tax
            FROM {$this->table}
            WHERE payment_status != 'cancelled'";
        $params = [];

        if ($startDate !== null && $endDate !== null) {
            $sql .= " AND DATE(created_at) BETWEEN ? AND ?";
            $params[] = $startDate;
            $params[] = $endDate;
        }

        $row = $this->db->fetch($sql, $params);
        return $row ?: [];
    }

    public function getTotalRevenue(?string $startDate = null, ?string $endDate = null): float
    {
        $sql = "SELECT COALESCE(SUM(total), 0) as total FROM {$this->table} WHERE payment_status != 'cancelled'";
        $params = [];
        $conditions = [];

        if ($startDate !== null && $endDate !== null) {
            $conditions[] = "DATE(created_at) BETWEEN ? AND ?";
            $params[] = $startDate;
            $params[] = $endDate;
        }
        if ($conditions) {
            $sql .= " AND " . implode(' AND ', $conditions);
        }

        $row = $this->db->fetch($sql, $params);
        return (float) ($row['total'] ?? 0);
    }

    public function getTotalByDate(string $date): float
    {
        $row = $this->db->fetch(
            "SELECT COALESCE(SUM(total), 0) as total FROM {$this->table} WHERE DATE(created_at) = ? AND payment_status != 'cancelled'",
            [$date]
        );
        return (float) ($row['total'] ?? 0);
    }

    public function getTotalByDateRange(string $start, string $end): float
    {
        $row = $this->db->fetch(
            "SELECT COALESCE(SUM(total), 0) as total FROM {$this->table} WHERE DATE(created_at) BETWEEN ? AND ? AND payment_status != 'cancelled'",
            [$start, $end]
        );
        return (float) ($row['total'] ?? 0);
    }

    public function getTotalPaidByDate(string $date): float
    {
        $row = $this->db->fetch(
            "SELECT COALESCE(SUM(amount_paid), 0) as total FROM {$this->table} WHERE DATE(created_at) = ?",
            [$date]
        );
        return (float) ($row['total'] ?? 0);
    }

    public function getTotalPaidByDateRange(string $start, string $end): float
    {
        $row = $this->db->fetch(
            "SELECT COALESCE(SUM(amount_paid), 0) as total FROM {$this->table} WHERE DATE(created_at) BETWEEN ? AND ?",
            [$start, $end]
        );
        return (float) ($row['total'] ?? 0);
    }

    public function countByDate(string $date): int
    {
        $row = $this->db->fetch(
            "SELECT COUNT(*) as count FROM {$this->table} WHERE DATE(created_at) = ?",
            [$date]
        );
        return (int) ($row['count'] ?? 0);
    }

    public function countByDateRange(string $start, string $end): int
    {
        $row = $this->db->fetch(
            "SELECT COUNT(*) as count FROM {$this->table} WHERE DATE(created_at) BETWEEN ? AND ?",
            [$start, $end]
        );
        return (int) ($row['count'] ?? 0);
    }

    public function getSalesStats(): array
    {
        $today = date('Y-m-d');
        $monthStart = date('Y-m-01');
        $monthEnd = date('Y-m-t');
        $yearStart = date('Y-01-01');
        $yearEnd = date('Y-12-31');

        return [
            'today' => $this->getDailySales($today),
            'this_month' => $this->getTotalSales($monthStart, $monthEnd),
            'this_year' => $this->getTotalSales($yearStart, $yearEnd),
            'all_time' => $this->getTotalSales(),
        ];
    }

    public function getSalesByCustomer(int $customerId): array
    {
        return $this->db->fetchAll(
            "SELECT s.*, c.name as customer_name
             FROM {$this->table} s
             LEFT JOIN customers c ON s.customer_id = c.id
             WHERE s.customer_id = ?
             ORDER BY s.created_at DESC",
            [$customerId]
        );
    }

    public function getByCustomer(int $customerId): array
    {
        return $this->getSalesByCustomer($customerId);
    }

    public function getTotalByCustomer(int $customerId): float
    {
        $row = $this->db->fetch(
            "SELECT COALESCE(SUM(total), 0) as total FROM {$this->table} WHERE customer_id = ?",
            [$customerId]
        );
        return (float) ($row['total'] ?? 0);
    }

    public function getOutstandingByCustomer(int $customerId): float
    {
        $row = $this->db->fetch(
            "SELECT COALESCE(SUM(total - amount_paid), 0) as outstanding FROM {$this->table}
             WHERE customer_id = ? AND payment_status IN ('partial', 'unpaid')",
            [$customerId]
        );
        return (float) ($row['outstanding'] ?? 0);
    }

    public function getCostOfGoods(?string $startDate = null, ?string $endDate = null): float
    {
        $sql = "SELECT COALESCE(SUM(si.buying_price * si.quantity), 0) as total
                FROM sale_items si
                JOIN {$this->table} s ON si.sale_id = s.id";
        $params = [];
        $conditions = [];

        if ($startDate !== null && $endDate !== null) {
            $conditions[] = "DATE(s.created_at) BETWEEN ? AND ?";
            $params[] = $startDate;
            $params[] = $endDate;
        }
        if ($conditions) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }

        $row = $this->db->fetch($sql, $params);
        return (float) ($row['total'] ?? 0);
    }

    public function createSale(array $saleData): string
    {
        $this->db->beginTransaction();

        try {
            $saleItems = $saleData['items'] ?? [];
            unset($saleData['items']);

            $saleId = $this->db->insert($this->table, $saleData);

            foreach ($saleItems as $item) {
                $item['sale_id'] = $saleId;
                $this->db->insert('sale_items', $item);

                $qtyChange = -(int) ($item['quantity'] ?? 0);
                $this->db->query(
                    "UPDATE products SET quantity_in_stock = quantity_in_stock + ? WHERE id = ?",
                    [$qtyChange, $item['product_id']]
                );

                $this->db->insert('inventory', [
                    'product_id' => $item['product_id'],
                    'quantity_change' => $qtyChange,
                    'type' => 'out',
                    'reference_type' => 'sale',
                    'reference_id' => $saleId,
                    'notes' => "Sale #{$saleData['sale_number']}",
                    'performed_by' => $saleData['created_by'] ?? null,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }

            if (!empty($saleData['customer_id']) && ($saleData['payment_method'] ?? '') === 'credit') {
                $this->db->query(
                    "UPDATE customers SET outstanding_balance = outstanding_balance + ? WHERE id = ?",
                    [$saleData['total'], $saleData['customer_id']]
                );
            }

            $transactionType = 'income';
            $amount = $saleData['amount_paid'] ?? 0;

            if ($amount > 0) {
                $this->db->insert('financial_transactions', [
                    'type' => $transactionType,
                    'category' => 'sales',
                    'reference_type' => 'sale',
                    'reference_id' => $saleId,
                    'amount' => $amount,
                    'description' => "Sale #{$saleData['sale_number']}",
                    'created_by' => $saleData['created_by'] ?? null,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }

            $this->db->commit();
            return $saleId;
        } catch (\Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function search(string $term): array
    {
        $like = "%{$term}%";
        return $this->db->fetchAll(
            "SELECT s.*, c.name as customer_name, u.full_name as created_by_name
             FROM {$this->table} s
             LEFT JOIN customers c ON s.customer_id = c.id
             LEFT JOIN users u ON s.created_by = u.id
             WHERE s.sale_number LIKE ? OR c.name LIKE ?
             ORDER BY s.created_at DESC",
            [$like, $like]
        );
    }

    public function getPaginated(int $page = 1, int $perPage = 20, string $search = '', ?string $dateFrom = null, ?string $dateTo = null): array
    {
        $sql = "SELECT s.*, c.name as customer_name, u.full_name as created_by_name
                FROM {$this->table} s
                LEFT JOIN customers c ON s.customer_id = c.id
                LEFT JOIN users u ON s.created_by = u.id";
        $countSql = "SELECT COUNT(*) as count FROM {$this->table} s";
        $params = [];
        $whereClauses = [];

        if ($search !== '') {
            $whereClauses[] = "(s.sale_number LIKE ? OR c.name LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }
        if ($dateFrom !== null && $dateTo !== null) {
            $whereClauses[] = "DATE(s.created_at) BETWEEN ? AND ?";
            $params[] = $dateFrom;
            $params[] = $dateTo;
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

        $sql .= " ORDER BY s.created_at DESC LIMIT {$perPage} OFFSET {$offset}";
        $data = $this->db->fetchAll($sql, $params);

        return [
            'data' => $data, 'total' => $total, 'page' => $page,
            'perPage' => $perPage, 'totalPages' => $totalPages,
        ];
    }

    public function countFiltered(string $search = '', ?string $dateFrom = null, ?string $dateTo = null): int
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} s
                LEFT JOIN customers c ON s.customer_id = c.id";
        $params = [];
        $whereClauses = [];

        if ($search !== '') {
            $whereClauses[] = "(s.sale_number LIKE ? OR c.name LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }
        if ($dateFrom !== null && $dateTo !== null) {
            $whereClauses[] = "DATE(s.created_at) BETWEEN ? AND ?";
            $params[] = $dateFrom;
            $params[] = $dateTo;
        }
        if (!empty($whereClauses)) {
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }

        $row = $this->db->fetch($sql, $params);
        return (int) ($row['count'] ?? 0);
    }
}
