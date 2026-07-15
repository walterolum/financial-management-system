<?php

namespace App\Models;

use App\Core\Model;

class Customer extends Model
{
    protected string $table = 'customers';

    public function getActiveCustomers(): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY name ASC"
        );
    }

    public function allActive(): array
    {
        return $this->getActiveCustomers();
    }

    public function countActive(): int
    {
        $row = $this->db->fetch("SELECT COUNT(*) as count FROM {$this->table} WHERE is_active = 1");
        return (int) ($row['count'] ?? 0);
    }

    public function getCustomerWithSales(int $id): ?array
    {
        $customer = $this->db->fetch("SELECT * FROM {$this->table} WHERE id = ?", [$id]);
        if (!$customer) {
            return null;
        }

        $customer['sales'] = $this->db->fetchAll(
            "SELECT s.*, u.full_name as created_by_name
             FROM sales s
             LEFT JOIN users u ON s.created_by = u.id
             WHERE s.customer_id = ?
             ORDER BY s.created_at DESC",
            [$id]
        );

        $customer['payments'] = $this->db->fetchAll(
            "SELECT cp.*, u.full_name as received_by_name
             FROM customer_payments cp
             LEFT JOIN users u ON cp.received_by = u.id
             WHERE cp.customer_id = ?
             ORDER BY cp.created_at DESC",
            [$id]
        );

        return $customer;
    }

    public function updateBalance(int $customerId, float $amount): int
    {
        return $this->db->query(
            "UPDATE {$this->table} SET outstanding_balance = outstanding_balance + ? WHERE id = ?",
            [$amount, $customerId]
        )->rowCount();
    }

    public function getCustomerPayments(int $customerId): array
    {
        return $this->db->fetchAll(
            "SELECT cp.*, u.full_name as received_by_name
             FROM customer_payments cp
             LEFT JOIN users u ON cp.received_by = u.id
             WHERE cp.customer_id = ?
             ORDER BY cp.created_at DESC",
            [$customerId]
        );
    }

    public function getDebtors(): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table}
             WHERE outstanding_balance > 0 AND is_active = 1
             ORDER BY outstanding_balance DESC"
        );
    }

    public function search(string $term): array
    {
        $like = "%{$term}%";
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table}
             WHERE name LIKE ? OR phone LIKE ? OR email LIKE ? OR address LIKE ?
             ORDER BY name ASC",
            [$like, $like, $like, $like]
        );
    }

    public function getPaginated(int $page = 1, int $perPage = 20, string $search = ''): array
    {
        $sql = "SELECT * FROM {$this->table}";
        $countSql = "SELECT COUNT(*) as count FROM {$this->table}";
        $params = [];
        $whereClauses = [];

        if ($search !== '') {
            $whereClauses[] = "(name LIKE ? OR phone LIKE ? OR email LIKE ?)";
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

        $sql .= " ORDER BY name ASC LIMIT {$perPage} OFFSET {$offset}";
        $data = $this->db->fetchAll($sql, $params);

        return [
            'data' => $data, 'total' => $total, 'page' => $page,
            'perPage' => $perPage, 'totalPages' => $totalPages,
        ];
    }

    public function countFiltered(string $search = ''): int
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table}";
        $params = [];
        $whereClauses = [];

        if ($search !== '') {
            $whereClauses[] = "(name LIKE ? OR phone LIKE ? OR email LIKE ?)";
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
