<?php

namespace App\Models;

use App\Core\Model;

class Expense extends Model
{
    protected string $table = 'expenses';

    public function getExpensesByDate(string $date): array
    {
        return $this->db->fetchAll(
            "SELECT e.*, ec.name as category_name, u.full_name as recorded_by_name
             FROM {$this->table} e
             LEFT JOIN expense_categories ec ON e.expense_category_id = ec.id
             LEFT JOIN users u ON e.recorded_by = u.id
             WHERE DATE(e.created_at) = ?
             ORDER BY e.created_at DESC",
            [$date]
        );
    }

    public function getExpensesByDateRange(string $start, string $end): array
    {
        return $this->db->fetchAll(
            "SELECT e.*, ec.name as category_name, u.full_name as recorded_by_name
             FROM {$this->table} e
             LEFT JOIN expense_categories ec ON e.expense_category_id = ec.id
             LEFT JOIN users u ON e.recorded_by = u.id
             WHERE DATE(e.created_at) BETWEEN ? AND ?
             ORDER BY e.created_at DESC",
            [$start, $end]
        );
    }

    public function getExpensesByCategory(int $categoryId): array
    {
        return $this->db->fetchAll(
            "SELECT e.*, ec.name as category_name, u.full_name as recorded_by_name
             FROM {$this->table} e
             LEFT JOIN expense_categories ec ON e.expense_category_id = ec.id
             LEFT JOIN users u ON e.recorded_by = u.id
             WHERE e.expense_category_id = ?
             ORDER BY e.created_at DESC",
            [$categoryId]
        );
    }

    public function getTotalExpenses(?string $startDate = null, ?string $endDate = null): array
    {
        $sql = "SELECT
            COUNT(*) as total_count,
            COALESCE(SUM(amount), 0) as total_amount
            FROM {$this->table}";
        $params = [];
        $conditions = [];

        if ($startDate !== null && $endDate !== null) {
            $conditions[] = "DATE(created_at) BETWEEN ? AND ?";
            $params[] = $startDate;
            $params[] = $endDate;
        }

        if ($conditions) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }

        $row = $this->db->fetch($sql, $params);
        return $row ?: ['total_count' => 0, 'total_amount' => 0];
    }

    public function getTotalByDate(string $date): float
    {
        $row = $this->db->fetch(
            "SELECT COALESCE(SUM(amount), 0) as total FROM {$this->table} WHERE DATE(created_at) = ?",
            [$date]
        );
        return (float) ($row['total'] ?? 0);
    }

    public function getTotalByDateRange(string $start, string $end): float
    {
        $row = $this->db->fetch(
            "SELECT COALESCE(SUM(amount), 0) as total FROM {$this->table} WHERE DATE(created_at) BETWEEN ? AND ?",
            [$start, $end]
        );
        return (float) ($row['total'] ?? 0);
    }

    public function getExpenseSummary(?string $startDate = null, ?string $endDate = null): array
    {
        $sql = "SELECT ec.id as category_id, ec.name as category_name,
                COUNT(e.id) as expense_count,
                COALESCE(SUM(e.amount), 0) as total_amount
             FROM expense_categories ec
             LEFT JOIN {$this->table} e ON ec.id = e.expense_category_id";
        $params = [];
        $conditions = [];

        if ($startDate !== null && $endDate !== null) {
            $conditions[] = "DATE(e.created_at) BETWEEN ? AND ?";
            $params[] = $startDate;
            $params[] = $endDate;
        }

        if ($conditions) {
            $sql .= " WHERE " . implode(' AND ', $conditions);
        }

        $sql .= " GROUP BY ec.id, ec.name ORDER BY total_amount DESC";

        return $this->db->fetchAll($sql, $params);
    }

    public function getBreakdownByCategory(?string $startDate = null, ?string $endDate = null): array
    {
        return $this->getExpenseSummary($startDate, $endDate);
    }

    public function getRecentExpenses(int $limit = 10): array
    {
        return $this->db->fetchAll(
            "SELECT e.*, ec.name as category_name, u.full_name as recorded_by_name
             FROM {$this->table} e
             LEFT JOIN expense_categories ec ON e.expense_category_id = ec.id
             LEFT JOIN users u ON e.recorded_by = u.id
             ORDER BY e.created_at DESC
             LIMIT ?",
            [$limit]
        );
    }

    public function search(string $term): array
    {
        $like = "%{$term}%";
        return $this->db->fetchAll(
            "SELECT e.*, ec.name as category_name, u.full_name as recorded_by_name
             FROM {$this->table} e
             LEFT JOIN expense_categories ec ON e.expense_category_id = ec.id
             LEFT JOIN users u ON e.recorded_by = u.id
             WHERE e.name LIKE ? OR e.description LIKE ? OR ec.name LIKE ?
             ORDER BY e.created_at DESC",
            [$like, $like, $like]
        );
    }

    public function getPaginated(int $page = 1, int $perPage = 20, string $search = '', ?string $dateFrom = null, ?string $dateTo = null, ?int $categoryId = null): array
    {
        $sql = "SELECT e.*, ec.name as category_name, u.full_name as recorded_by_name
                FROM {$this->table} e
                LEFT JOIN expense_categories ec ON e.expense_category_id = ec.id
                LEFT JOIN users u ON e.recorded_by = u.id";
        $countSql = "SELECT COUNT(*) as count FROM {$this->table} e";
        $params = [];
        $whereClauses = [];

        if ($search !== '') {
            $whereClauses[] = "(e.name LIKE ? OR e.description LIKE ? OR ec.name LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }
        if ($dateFrom !== null && $dateTo !== null) {
            $whereClauses[] = "DATE(e.created_at) BETWEEN ? AND ?";
            $params[] = $dateFrom;
            $params[] = $dateTo;
        }
        if ($categoryId !== null) {
            $whereClauses[] = "e.expense_category_id = ?";
            $params[] = $categoryId;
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

        $sql .= " ORDER BY e.created_at DESC LIMIT {$perPage} OFFSET {$offset}";
        $data = $this->db->fetchAll($sql, $params);

        return [
            'data' => $data, 'total' => $total, 'page' => $page,
            'perPage' => $perPage, 'totalPages' => $totalPages,
        ];
    }

    public function countFiltered(string $search = '', ?string $dateFrom = null, ?string $dateTo = null, ?int $categoryId = null): int
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} e
                LEFT JOIN expense_categories ec ON e.expense_category_id = ec.id";
        $params = [];
        $whereClauses = [];

        if ($search !== '') {
            $whereClauses[] = "(e.name LIKE ? OR e.description LIKE ? OR ec.name LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }
        if ($dateFrom !== null && $dateTo !== null) {
            $whereClauses[] = "DATE(e.created_at) BETWEEN ? AND ?";
            $params[] = $dateFrom;
            $params[] = $dateTo;
        }
        if ($categoryId !== null) {
            $whereClauses[] = "e.expense_category_id = ?";
            $params[] = $categoryId;
        }
        if (!empty($whereClauses)) {
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }

        $row = $this->db->fetch($sql, $params);
        return (int) ($row['count'] ?? 0);
    }

    public function getTotalFiltered(string $search = '', ?string $dateFrom = null, ?string $dateTo = null, ?int $categoryId = null): float
    {
        $sql = "SELECT COALESCE(SUM(e.amount), 0) as total FROM {$this->table} e
                LEFT JOIN expense_categories ec ON e.expense_category_id = ec.id";
        $params = [];
        $whereClauses = [];

        if ($search !== '') {
            $whereClauses[] = "(e.name LIKE ? OR e.description LIKE ? OR ec.name LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }
        if ($dateFrom !== null && $dateTo !== null) {
            $whereClauses[] = "DATE(e.created_at) BETWEEN ? AND ?";
            $params[] = $dateFrom;
            $params[] = $dateTo;
        }
        if ($categoryId !== null) {
            $whereClauses[] = "e.expense_category_id = ?";
            $params[] = $categoryId;
        }
        if (!empty($whereClauses)) {
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }

        $row = $this->db->fetch($sql, $params);
        return (float) ($row['total'] ?? 0);
    }

    public function countByCategory(): array
    {
        return $this->db->fetchAll(
            "SELECT ec.id as category_id, ec.name as category_name,
                    COUNT(e.id) as expense_count,
                    COALESCE(SUM(e.amount), 0) as total_amount
             FROM expense_categories ec
             LEFT JOIN {$this->table} e ON ec.id = e.expense_category_id
             GROUP BY ec.id, ec.name
             ORDER BY total_amount DESC"
        );
    }
}
