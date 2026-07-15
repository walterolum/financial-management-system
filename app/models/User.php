<?php

namespace App\Models;

use App\Core\Model;

class User extends Model
{
    protected string $table = 'users';

    public function all(): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} ORDER BY full_name ASC"
        );
    }

    public function findByUsername(string $username): ?array
    {
        return $this->db->fetch("SELECT * FROM {$this->table} WHERE username = ?", [$username]);
    }

    public function findByEmail(string $email): ?array
    {
        return $this->db->fetch("SELECT * FROM {$this->table} WHERE email = ?", [$email]);
    }

    public function findByUsernameOrEmail(string $identifier): ?array
    {
        return $this->db->fetch("SELECT * FROM {$this->table} WHERE username = ? OR email = ? LIMIT 1", [$identifier, $identifier]);
    }

    public function getActiveUsers(): array
    {
        return $this->db->fetchAll("SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY full_name");
    }

    public function updateLastLogin(int $id): int
    {
        return $this->db->update($this->table, [
            'last_login' => date('Y-m-d H:i:s'),
            'failed_attempts' => 0,
        ], 'id = ?', [$id]);
    }

    public function incrementFailedAttempts(int $id): int
    {
        return $this->db->query(
            "UPDATE {$this->table} SET failed_attempts = failed_attempts + 1 WHERE id = ?",
            [$id]
        )->rowCount();
    }

    public function lockAccount(int $id, int $minutes = 15): int
    {
        $lockedUntil = date('Y-m-d H:i:s', strtotime("+{$minutes} minutes"));
        return $this->db->update($this->table, [
            'locked_until' => $lockedUntil,
        ], 'id = ?', [$id]);
    }

    public function resetFailedAttempts(int $id): int
    {
        return $this->db->update($this->table, [
            'failed_attempts' => 0,
            'locked_until' => null,
        ], 'id = ?', [$id]);
    }

    public function getRoles(): array
    {
        return $this->db->fetchAll("SELECT DISTINCT role FROM {$this->table} ORDER BY role");
    }

    public function search(string $term): array
    {
        $like = "%{$term}%";
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE full_name LIKE ? OR email LIKE ? OR username LIKE ? ORDER BY full_name",
            [$like, $like, $like]
        );
    }

    public function getPaginated(int $page = 1, int $perPage = 20, string $search = ''): array
    {
        $sql = "SELECT * FROM {$this->table}";
        $countSql = "SELECT COUNT(*) as count FROM {$this->table}";
        $params = [];
        $whereClauses = [];

        if ($search !== '') {
            $whereClauses[] = "(full_name LIKE ? OR email LIKE ? OR username LIKE ?)";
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

        $sql .= " ORDER BY full_name ASC LIMIT {$perPage} OFFSET {$offset}";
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
            $whereClauses[] = "(full_name LIKE ? OR email LIKE ? OR username LIKE ?)";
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
