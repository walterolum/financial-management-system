<?php

namespace App\Models;

use App\Core\Model;

class ExpenseCategory extends Model
{
    protected string $table = 'expense_categories';

    public function getActiveCategories(): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE is_active = 1 ORDER BY name ASC"
        );
    }

    public function allActive(): array
    {
        return $this->getActiveCategories();
    }

    public function all(): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} ORDER BY name ASC"
        );
    }

    public function countActive(): int
    {
        $row = $this->db->fetch("SELECT COUNT(*) as count FROM {$this->table} WHERE is_active = 1");
        return (int) ($row['count'] ?? 0);
    }
}
