<?php

namespace App\Models;

use App\Core\Model;

class ActivityLog extends Model
{
    protected string $table = 'activity_logs';

    public function log(
        int $userId,
        string $action,
        string $model = '',
        ?int $modelId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?string $ip = null
    ): string {
        return $this->db->insert($this->table, [
            'user_id' => $userId,
            'action' => $action,
            'model' => $model,
            'model_id' => $modelId,
            'old_values' => $oldValues !== null ? json_encode($oldValues) : null,
            'new_values' => $newValues !== null ? json_encode($newValues) : null,
            'ip_address' => $ip,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function getRecent(int $limit = 20): array
    {
        return $this->db->fetchAll(
            "SELECT al.*, u.full_name as user_name
             FROM {$this->table} al
             LEFT JOIN users u ON al.user_id = u.id
             ORDER BY al.created_at DESC
             LIMIT ?",
            [$limit]
        );
    }

    public function getByUser(int $userId): array
    {
        return $this->db->fetchAll(
            "SELECT al.*, u.full_name as user_name
             FROM {$this->table} al
             LEFT JOIN users u ON al.user_id = u.id
             WHERE al.user_id = ?
             ORDER BY al.created_at DESC",
            [$userId]
        );
    }

    public function getByModel(string $model, ?int $modelId = null): array
    {
        if ($modelId !== null) {
            return $this->db->fetchAll(
                "SELECT al.*, u.full_name as user_name
                 FROM {$this->table} al
                 LEFT JOIN users u ON al.user_id = u.id
                 WHERE al.model = ? AND al.model_id = ?
                 ORDER BY al.created_at DESC",
                [$model, $modelId]
            );
        }

        return $this->db->fetchAll(
            "SELECT al.*, u.full_name as user_name
             FROM {$this->table} al
             LEFT JOIN users u ON al.user_id = u.id
             WHERE al.model = ?
             ORDER BY al.created_at DESC",
            [$model]
        );
    }

    public function countAll(): int
    {
        $row = $this->db->fetch("SELECT COUNT(*) as count FROM {$this->table}");
        return (int) ($row['count'] ?? 0);
    }

    public function getPaginated(int $page = 1, int $perPage = 20, string $search = ''): array
    {
        $sql = "SELECT al.*, u.full_name as user_name
                FROM {$this->table} al
                LEFT JOIN users u ON al.user_id = u.id";
        $countSql = "SELECT COUNT(*) as count FROM {$this->table} al";
        $params = [];
        $whereClauses = [];

        if ($search !== '') {
            $whereClauses[] = "(al.action LIKE ? OR al.model LIKE ?)";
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

        $sql .= " ORDER BY al.created_at DESC LIMIT {$perPage} OFFSET {$offset}";
        $data = $this->db->fetchAll($sql, $params);

        return [
            'data' => $data, 'total' => $total, 'page' => $page,
            'perPage' => $perPage, 'totalPages' => $totalPages,
        ];
    }
}
