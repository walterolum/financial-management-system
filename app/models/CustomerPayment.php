<?php

namespace App\Models;

use App\Core\Model;
use App\Core\Database;

class CustomerPayment extends Model
{
    protected string $table = 'customer_payments';

    public function getPaymentsByCustomer(int $customerId): array
    {
        return $this->db->fetchAll(
            "SELECT cp.*, u.full_name as received_by_name, s.sale_number
             FROM {$this->table} cp
             LEFT JOIN users u ON cp.received_by = u.id
             LEFT JOIN sales s ON cp.sale_id = s.id
             WHERE cp.customer_id = ?
             ORDER BY cp.created_at DESC",
            [$customerId]
        );
    }

    public function getByCustomer(int $customerId): array
    {
        return $this->getPaymentsByCustomer($customerId);
    }

    public function getBySale(int $saleId): array
    {
        return $this->db->fetchAll(
            "SELECT cp.*, u.full_name as received_by_name
             FROM {$this->table} cp
             LEFT JOIN users u ON cp.received_by = u.id
             WHERE cp.sale_id = ?
             ORDER BY cp.created_at DESC",
            [$saleId]
        );
    }

    public function getPaymentsByDate(string $date): array
    {
        return $this->db->fetchAll(
            "SELECT cp.*, c.name as customer_name, u.full_name as received_by_name
             FROM {$this->table} cp
             LEFT JOIN customers c ON cp.customer_id = c.id
             LEFT JOIN users u ON cp.received_by = u.id
             WHERE DATE(cp.created_at) = ?
             ORDER BY cp.created_at DESC",
            [$date]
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
            "SELECT COALESCE(SUM(outstanding_balance), 0) as total FROM customers WHERE is_active = 1 AND outstanding_balance > 0"
        );
        return (float) ($row['total'] ?? 0);
    }

    public function getTotalByCustomer(int $customerId): float
    {
        $row = $this->db->fetch(
            "SELECT COALESCE(SUM(amount), 0) as total FROM {$this->table} WHERE customer_id = ?",
            [$customerId]
        );
        return (float) ($row['total'] ?? 0);
    }

    public function recordPayment(
        int $customerId,
        float $amount,
        string $method,
        ?string $referenceNumber,
        string $notes,
        ?int $saleId,
        int $userId
    ): string {
        $this->db->beginTransaction();

        try {
            $paymentId = $this->db->insert($this->table, [
                'customer_id' => $customerId,
                'amount' => $amount,
                'payment_method' => $method,
                'reference_number' => $referenceNumber,
                'notes' => $notes,
                'sale_id' => $saleId,
                'received_by' => $userId,
                'created_at' => date('Y-m-d H:i:s'),
            ]);

            $this->db->query(
                "UPDATE customers SET outstanding_balance = outstanding_balance - ? WHERE id = ?",
                [$amount, $customerId]
            );

            $this->db->insert('financial_transactions', [
                'type' => 'income',
                'category' => 'customer_payment',
                'reference_type' => 'customer_payment',
                'reference_id' => $paymentId,
                'amount' => $amount,
                'description' => "Payment from customer #" . $customerId . ($referenceNumber ? " (Ref: {$referenceNumber})" : ''),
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

    public function search(string $term): array
    {
        $like = "%{$term}%";
        return $this->db->fetchAll(
            "SELECT cp.*, c.name as customer_name, u.full_name as received_by_name
             FROM {$this->table} cp
             LEFT JOIN customers c ON cp.customer_id = c.id
             LEFT JOIN users u ON cp.received_by = u.id
             WHERE cp.reference_number LIKE ? OR c.name LIKE ?
             ORDER BY cp.created_at DESC",
            [$like, $like]
        );
    }

    public function getPaginated(int $page = 1, int $perPage = 20, string $search = ''): array
    {
        $sql = "SELECT cp.*, c.name as customer_name, u.full_name as received_by_name
                FROM {$this->table} cp
                LEFT JOIN customers c ON cp.customer_id = c.id
                LEFT JOIN users u ON cp.received_by = u.id";
        $countSql = "SELECT COUNT(*) as count FROM {$this->table} cp
                     LEFT JOIN customers c ON cp.customer_id = c.id";
        $params = [];
        $whereClauses = [];

        if ($search !== '') {
            $whereClauses[] = "(cp.reference_number LIKE ? OR c.name LIKE ?)";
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

        $sql .= " ORDER BY cp.created_at DESC LIMIT {$perPage} OFFSET {$offset}";
        $data = $this->db->fetchAll($sql, $params);

        return [
            'data' => $data, 'total' => $total, 'page' => $page,
            'perPage' => $perPage, 'totalPages' => $totalPages,
        ];
    }

    public function countFiltered(string $search = ''): int
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} cp
                LEFT JOIN customers c ON cp.customer_id = c.id";
        $params = [];
        $whereClauses = [];

        if ($search !== '') {
            $whereClauses[] = "(cp.reference_number LIKE ? OR c.name LIKE ?)";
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
