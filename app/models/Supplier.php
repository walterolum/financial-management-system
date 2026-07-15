<?php

namespace App\Models;

use App\Core\Model;

class Supplier extends Model
{
    protected string $table = 'suppliers';

    public function getActiveSuppliers(): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY name ASC"
        );
    }

    public function allActive(): array
    {
        return $this->getActiveSuppliers();
    }

    public function countActive(): int
    {
        $row = $this->db->fetch("SELECT COUNT(*) as count FROM {$this->table} WHERE is_active = 1");
        return (int) ($row['count'] ?? 0);
    }

    public function getSupplierWithBalance(int $id): ?array
    {
        return $this->db->fetch(
            "SELECT s.*,
                COALESCE(s.outstanding_balance, 0) as outstanding_balance
             FROM {$this->table} s
             WHERE s.id = ?",
            [$id]
        );
    }

    public function updateBalance(int $supplierId, float $amount): int
    {
        return $this->db->query(
            "UPDATE {$this->table} SET outstanding_balance = outstanding_balance + ? WHERE id = ?",
            [$amount, $supplierId]
        )->rowCount();
    }

    public function getSupplierPayments(int $supplierId): array
    {
        return $this->db->fetchAll(
            "SELECT sp.*, u.full_name as recorded_by_name
             FROM supplier_payments sp
             LEFT JOIN users u ON sp.recorded_by = u.id
             WHERE sp.supplier_id = ?
             ORDER BY sp.created_at DESC",
            [$supplierId]
        );
    }

    public function getSupplierProducts(int $supplierId): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM products WHERE supplier_id = ? ORDER BY name ASC",
            [$supplierId]
        );
    }

    public function getCreditors(): array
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
             WHERE name LIKE ? OR phone LIKE ? OR email LIKE ? OR contact_person LIKE ?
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
            $whereClauses[] = "(name LIKE ? OR phone LIKE ? OR email LIKE ? OR contact_person LIKE ?)";
            $params[] = "%{$search}%";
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
            $whereClauses[] = "(name LIKE ? OR phone LIKE ? OR email LIKE ? OR contact_person LIKE ?)";
            $params[] = "%{$search}%";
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
