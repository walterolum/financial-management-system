<?php

namespace App\Models;

use App\Core\Model;

class FinancialTransaction extends Model
{
    protected string $table = 'financial_transactions';

    public function getByType(string $type): array
    {
        return $this->db->fetchAll(
            "SELECT ft.*, u.full_name as created_by_name
             FROM {$this->table} ft
             LEFT JOIN users u ON ft.created_by = u.id
             WHERE ft.type = ?
             ORDER BY ft.created_at DESC",
            [$type]
        );
    }

    public function getByDateRange(string $start, string $end): array
    {
        return $this->db->fetchAll(
            "SELECT ft.*, u.full_name as created_by_name
             FROM {$this->table} ft
             LEFT JOIN users u ON ft.created_by = u.id
             WHERE DATE(ft.created_at) BETWEEN ? AND ?
             ORDER BY ft.created_at DESC",
            [$start, $end]
        );
    }

    public function getBalance(): array
    {
        $income = $this->db->fetch(
            "SELECT COALESCE(SUM(amount), 0) as total FROM {$this->table} WHERE type = 'income'"
        );
        $expense = $this->db->fetch(
            "SELECT COALESCE(SUM(amount), 0) as total FROM {$this->table} WHERE type = 'expense'"
        );

        $totalIncome = (float) ($income['total'] ?? 0);
        $totalExpense = (float) ($expense['total'] ?? 0);

        return [
            'total_income' => $totalIncome,
            'total_expense' => $totalExpense,
            'balance' => $totalIncome - $totalExpense,
        ];
    }

    public function getCashInHand(): float
    {
        $row = $this->db->fetch(
            "SELECT COALESCE(SUM(CASE WHEN category = 'sales' OR category = 'customer_payment' THEN amount ELSE 0 END), 0) -
                    COALESCE(SUM(CASE WHEN category = 'expense' OR category = 'supplier_payment' THEN amount ELSE 0 END), 0) as cash
             FROM {$this->table}"
        );
        return (float) ($row['cash'] ?? 0);
    }

    public function getRecent(int $limit = 10): array
    {
        return $this->db->fetchAll(
            "SELECT ft.*, u.full_name as created_by_name
             FROM {$this->table} ft
             LEFT JOIN users u ON ft.created_by = u.id
             ORDER BY ft.created_at DESC
             LIMIT ?",
            [$limit]
        );
    }

    public function getTransactionsByCategory(string $category): array
    {
        return $this->db->fetchAll(
            "SELECT ft.*, u.full_name as created_by_name
             FROM {$this->table} ft
             LEFT JOIN users u ON ft.created_by = u.id
             WHERE ft.category = ?
             ORDER BY ft.created_at DESC",
            [$category]
        );
    }

    public function recordTransaction(
        string $type,
        string $category,
        ?string $referenceType,
        ?int $referenceId,
        float $amount,
        string $description,
        int $userId
    ): string {
        return $this->db->insert($this->table, [
            'type' => $type,
            'category' => $category,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'amount' => $amount,
            'description' => $description,
            'created_by' => $userId,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function getIncomeTotal(?string $start = null, ?string $end = null): array
    {
        $sql = "SELECT COALESCE(SUM(amount), 0) as total FROM {$this->table} WHERE type = 'income'";
        $params = [];

        if ($start !== null && $end !== null) {
            $sql .= " AND DATE(created_at) BETWEEN ? AND ?";
            $params[] = $start;
            $params[] = $end;
        }

        $row = $this->db->fetch($sql, $params);
        return ['total' => (float) ($row['total'] ?? 0)];
    }

    public function getExpenseTotal(?string $start = null, ?string $end = null): array
    {
        $sql = "SELECT COALESCE(SUM(amount), 0) as total FROM {$this->table} WHERE type = 'expense'";
        $params = [];

        if ($start !== null && $end !== null) {
            $sql .= " AND DATE(created_at) BETWEEN ? AND ?";
            $params[] = $start;
            $params[] = $end;
        }

        $row = $this->db->fetch($sql, $params);
        return ['total' => (float) ($row['total'] ?? 0)];
    }

    public function getCashFlow(?string $start = null, ?string $end = null): array
    {
        $income = $this->getIncomeTotal($start, $end);
        $expense = $this->getExpenseTotal($start, $end);

        return [
            'income' => $income['total'],
            'expense' => $expense['total'],
            'net' => $income['total'] - $expense['total'],
        ];
    }

    public function getInflows(?string $start = null, ?string $end = null): float
    {
        $row = $this->getIncomeTotal($start, $end);
        return $row['total'];
    }

    public function getOutflows(?string $start = null, ?string $end = null): float
    {
        $row = $this->getExpenseTotal($start, $end);
        return $row['total'];
    }

    public function getTotalInflows(?string $start = null, ?string $end = null): float
    {
        return $this->getInflows($start, $end);
    }

    public function getTotalOutflows(?string $start = null, ?string $end = null): float
    {
        return $this->getOutflows($start, $end);
    }

    public function getBankBalance(): float
    {
        $row = $this->db->fetch(
            "SELECT COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) -
                    COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) as balance
             FROM {$this->table} WHERE category = 'bank'"
        );
        return (float) ($row['balance'] ?? 0);
    }

    public function getMobileMoneyBalance(): float
    {
        $row = $this->db->fetch(
            "SELECT COALESCE(SUM(CASE WHEN type = 'income' THEN amount ELSE 0 END), 0) -
                    COALESCE(SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END), 0) as balance
             FROM {$this->table} WHERE category = 'mobile_money'"
        );
        return (float) ($row['balance'] ?? 0);
    }

    public function updateByReference(string $referenceType, int $referenceId, array $data): int
    {
        return $this->db->update($this->table, $data,
            'reference_type = ? AND reference_id = ?',
            [$referenceType, $referenceId]
        );
    }

    public function deleteByReference(string $referenceType, int $referenceId): int
    {
        return $this->db->delete($this->table,
            'reference_type = ? AND reference_id = ?',
            [$referenceType, $referenceId]
        );
    }

    public function search(string $term): array
    {
        $like = "%{$term}%";
        return $this->db->fetchAll(
            "SELECT ft.*, u.full_name as created_by_name
             FROM {$this->table} ft
             LEFT JOIN users u ON ft.created_by = u.id
             WHERE ft.description LIKE ? OR ft.category LIKE ?
             ORDER BY ft.created_at DESC",
            [$like, $like]
        );
    }

    public function getPaginated(int $page = 1, int $perPage = 20, string $search = ''): array
    {
        $sql = "SELECT ft.*, u.full_name as created_by_name
                FROM {$this->table} ft
                LEFT JOIN users u ON ft.created_by = u.id";
        $countSql = "SELECT COUNT(*) as count FROM {$this->table} ft";
        $params = [];
        $whereClauses = [];

        if ($search !== '') {
            $like = "%{$search}%";
            $whereClauses[] = "(ft.description LIKE ? OR ft.category LIKE ? OR ft.type LIKE ?)";
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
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

        $sql .= " ORDER BY ft.created_at DESC LIMIT {$perPage} OFFSET {$offset}";
        $data = $this->db->fetchAll($sql, $params);

        return [
            'data' => $data, 'total' => $total, 'page' => $page,
            'perPage' => $perPage, 'totalPages' => $totalPages,
        ];
    }
}
