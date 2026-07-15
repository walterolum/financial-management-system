<?php

namespace App\Models;

use App\Core\Model;

class Setting extends Model
{
    protected string $table = 'settings';

    public function get(string $key, string $default = ''): string
    {
        $row = $this->db->fetch(
            "SELECT setting_value FROM {$this->table} WHERE setting_key = ?",
            [$key]
        );
        return $row ? $row['setting_value'] : $default;
    }

    public function set(string $key, string $value): bool
    {
        $existing = $this->db->fetch(
            "SELECT id FROM {$this->table} WHERE setting_key = ?",
            [$key]
        );

        if ($existing) {
            $this->db->update($this->table, [
                'setting_value' => $value,
                'updated_at' => date('Y-m-d H:i:s'),
            ], 'setting_key = ?', [$key]);
        } else {
            $this->db->insert($this->table, [
                'setting_key' => $key,
                'setting_value' => $value,
                'setting_group' => 'general',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }

        return true;
    }

    public function getAll(): array
    {
        $rows = $this->db->fetchAll("SELECT * FROM {$this->table} ORDER BY setting_key ASC");
        $settings = [];
        foreach ($rows as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    }

    public function getByGroup(string $group): array
    {
        $rows = $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE setting_group = ? ORDER BY setting_key ASC",
            [$group]
        );
        $settings = [];
        foreach ($rows as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
        return $settings;
    }

    public function bulkUpdate(array $settings): bool
    {
        $this->db->beginTransaction();

        try {
            foreach ($settings as $key => $value) {
                $this->set($key, $value);
            }

            $this->db->commit();
            return true;
        } catch (\Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function getBusinessInfo(): array
    {
        $keys = [
            'business_name',
            'business_address',
            'business_phone',
            'business_email',
            'business_logo',
            'currency',
            'tax_rate',
        ];

        $placeholders = implode(',', array_fill(0, count($keys), '?'));
        $rows = $this->db->fetchAll(
            "SELECT setting_key, setting_value FROM {$this->table} WHERE setting_key IN ({$placeholders})",
            $keys
        );

        $info = [];
        foreach ($rows as $row) {
            $info[$row['setting_key']] = $row['setting_value'];
        }

        return $info;
    }
}
