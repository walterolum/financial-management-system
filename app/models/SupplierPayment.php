<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class SupplierPayment extends Model
{
    protected string $table = 'supplier_payments';

    public function getPaymentsBySupplier(int $supplierId): array
    {
        return $this->db->fetchAll(
            "SELECT sp.*, u.full_name as recorded_by_name, s.name as supplier_name
             FROM {$this->table} sp
             LEFT JOIN users u ON sp.recorded_by = u.id
             LEFT JOIN suppliers s ON sp.supplier_id = s.id
             WHERE sp.supplier_id = ?
             ORDER BY sp.created_at DESC",
            [$supplierId]
        );
    }

    public function getBySupplier(int $supplierId): array
    {
        return $this->getPaymentsBySupplier($supplierId);
    }

    public function getPaymentsByDateRange(string $start, string $end): array
    {
        return $this->db->fetchAll(
            "SELECT sp.*, s.name as supplier_name, u.full_name as recorded_by_name
             FROM {$this->table} sp
             LEFT JOIN suppliers s ON sp.supplier_id = s.id
             LEFT JOIN users u ON sp.recorded_by = u.id
             WHERE DATE(sp.created_at) BETWEEN ? AND ?
             ORDER BY sp.created_at DESC",
            [$start, $end]
        );
    }

    public function getTotalPayments(?string $startDate = null, ?string $endDate = null): array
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

    public function getTotalOutstanding(): float
    {
        $row = $this->db->fetch(
            "SELECT COALESCE(SUM(outstanding_balance), 0) as total FROM suppliers WHERE is_active = 1 AND outstanding_balance > 0"
        );
        return (float) ($row['total'] ?? 0);
    }

    public function getTotalBySupplier(int $supplierId): float
    {
        $row = $this->db->fetch(
            "SELECT COALESCE(SUM(amount), 0) as total FROM {$this->table} WHERE supplier_id = ?",
            [$supplierId]
        );
        return (float) ($row['total'] ?? 0);
    }

    public function recordPayment(
        int $supplierId,
        float $amount,
        string $method,
        ?string $referenceNumber,
        string $notes,
        ?string $date,
        int $userId
    ): string {
        $this->db->beginTransaction();

        try {
            $paymentId = $this->db->insert($this->table, [
                'supplier_id' => $supplierId,
                'amount' => $amount,
                'payment_method' => $method,
                'reference_number' => $referenceNumber,
                'notes' => $notes,
                'payment_date' => $date ?? date('Y-m-d'),
                'recorded_by' => $userId,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            $this->db->query(
                "UPDATE suppliers SET outstanding_balance = outstanding_balance - ? WHERE id = ?",
                [$amount, $supplierId]
            );

            $this->db->insert('financial_transactions', [
                'type' => 'expense',
                'category' => 'supplier_payment',
                'reference_type' => 'supplier_payment',
                'reference_id' => $paymentId,
                'amount' => $amount,
                'description' => "Payment to supplier #" . $supplierId . ($referenceNumber ? " (Ref: {$referenceNumber})" : ''),
                'created_by' => $userId,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            $this->db->commit();
            return $paymentId;
        } catch (\Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function getPaginated(int $page = 1, int $perPage = 20, string $search = ''): array
    {
        $sql = "SELECT sp.*, s.name as supplier_name, u.full_name as recorded_by_name
                FROM {$this->table} sp
                LEFT JOIN suppliers s ON sp.supplier_id = s.id
                LEFT JOIN users u ON sp.recorded_by = u.id";
        $countSql = "SELECT COUNT(*) as count FROM {$this->table} sp";
        $params = [];
        $whereClauses = [];

        if ($search !== '') {
            $whereClauses[] = "(sp.reference_number LIKE ? OR s.name LIKE ?)";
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

        $sql .= " ORDER BY sp.created_at DESC LIMIT {$perPage} OFFSET {$offset}";
        $data = $this->db->fetchAll($sql, $params);

        return [
            'data' => $data, 'total' => $total, 'page' => $page,
            'perPage' => $perPage, 'totalPages' => $totalPages,
        ];
    }

    public function countFiltered(string $search = ''): int
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} sp
                LEFT JOIN suppliers s ON sp.supplier_id = s.id";
        $params = [];
        $whereClauses = [];

        if ($search !== '') {
            $whereClauses[] = "(sp.reference_number LIKE ? OR s.name LIKE ?)";
            $params[] = "%{$search}%";
            $params[] = "%{$search}%";
        }
        if (!empty($whereClauses)) {
            $sql .= " WHERE " . implode(' AND ', $whereClauses);
        }

        $row = $this->db->fetch($sql, $params);
        return (int) ($row['count'] ?? 0);
    }

    public function search(string $term): array
    {
        $like = "%{$term}%";
        return $this->db->fetchAll(
            "SELECT sp.*, s.name as supplier_name, u.full_name as recorded_by_name
             FROM {$this->table} sp
             LEFT JOIN suppliers s ON sp.supplier_id = s.id
             LEFT JOIN users u ON sp.recorded_by = u.id
             WHERE sp.reference_number LIKE ? OR s.name LIKE ?
             ORDER BY sp.created_at DESC",
            [$like, $like]
        );
    }
}
