<?php

namespace App\Core;

class Model
{
    protected Database $db;
    protected string $table = '';
    protected string $primaryKey = 'id';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function find($id): ?array
    {
        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = ?";
        return $this->db->fetch($sql, [$id]);
    }

    public function findAll(array $conditions = [], string $orderBy = '', ?int $limit = null): array
    {
        $sql = "SELECT * FROM {$this->table}";
        $params = [];

        if (!empty($conditions)) {
            $clauses = [];
            foreach ($conditions as $column => $value) {
                if (is_array($value)) {
                    $operator = $value[0] ?? '=';
                    $val = $value[1] ?? null;
                    $clauses[] = "{$column} {$operator} ?";
                    $params[] = $val;
                } else {
                    $clauses[] = "{$column} = ?";
                    $params[] = $value;
                }
            }
            $sql .= " WHERE " . implode(' AND ', $clauses);
        }

        if ($orderBy !== '') {
            $sql .= " ORDER BY {$orderBy}";
        }

        if ($limit !== null) {
            $sql .= " LIMIT " . (int) $limit;
        }

        return $this->db->fetchAll($sql, $params);
    }

    public function create(array $data): string
    {
        if (!isset($data['created_at'])) {
            $data['created_at'] = date('Y-m-d H:i:s');
        }
        if (!isset($data['updated_at'])) {
            $data['updated_at'] = date('Y-m-d H:i:s');
        }

        return $this->db->insert($this->table, $data);
    }

    public function update($id, array $data): int
    {
        $data['updated_at'] = date('Y-m-d H:i:s');

        return $this->db->update(
            $this->table,
            $data,
            "{$this->primaryKey} = ?",
            [$id]
        );
    }

    public function delete($id): int
    {
        return $this->db->delete(
            $this->table,
            "{$this->primaryKey} = ?",
            [$id]
        );
    }

    public function count(array $conditions = []): int
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table}";
        $params = [];

        if (!empty($conditions)) {
            $clauses = [];
            foreach ($conditions as $column => $value) {
                if (is_array($value)) {
                    $operator = $value[0] ?? '=';
                    $val = $value[1] ?? null;
                    $clauses[] = "{$column} {$operator} ?";
                    $params[] = $val;
                } else {
                    $clauses[] = "{$column} = ?";
                    $params[] = $value;
                }
            }
            $sql .= " WHERE " . implode(' AND ', $clauses);
        }

        $row = $this->db->fetch($sql, $params);
        return (int) ($row['count'] ?? 0);
    }

    public function paginate(
        int $page = 1,
        int $perPage = 20,
        array $conditions = [],
        string $search = '',
        array $searchColumns = []
    ): array {
        $sql = "SELECT * FROM {$this->table}";
        $countSql = "SELECT COUNT(*) as count FROM {$this->table}";
        $params = [];
        $whereClauses = [];

        foreach ($conditions as $column => $value) {
            if (is_array($value)) {
                $operator = $value[0] ?? '=';
                $val = $value[1] ?? null;
                $whereClauses[] = "{$column} {$operator} ?";
                $params[] = $val;
            } else {
                $whereClauses[] = "{$column} = ?";
                $params[] = $value;
            }
        }

        if ($search !== '' && !empty($searchColumns)) {
            $searchClauses = [];
            foreach ($searchColumns as $col) {
                $searchClauses[] = "{$col} LIKE ?";
            }
            $whereClauses[] = "(" . implode(' OR ', $searchClauses) . ")";
            $searchTerm = "%{$search}%";
            foreach ($searchColumns as $_) {
                $params[] = $searchTerm;
            }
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

        $sql .= " ORDER BY {$this->primaryKey} DESC";
        $sql .= " LIMIT {$perPage} OFFSET {$offset}";

        $data = $this->db->fetchAll($sql, $params);

        return [
            'data'       => $data,
            'total'      => $total,
            'page'       => $page,
            'perPage'    => $perPage,
            'totalPages' => $totalPages,
        ];
    }
}
