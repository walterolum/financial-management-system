<?php

namespace App\Models;

use App\Core\Model;

class Notification extends Model
{
    protected string $table = 'notifications';

    public function getForUser(int $userId, bool $unreadOnly = false): array
    {
        $sql = "SELECT * FROM {$this->table} WHERE user_id = ?";
        $params = [$userId];

        if ($unreadOnly) {
            $sql .= " AND is_read = 0";
        }

        $sql .= " ORDER BY created_at DESC";

        return $this->db->fetchAll($sql, $params);
    }

    public function getByUser(int $userId, int $limit = 20, int $offset = 0): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} WHERE user_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?",
            [$userId, $limit, $offset]
        );
    }

    public function markAsRead(int $id): int
    {
        return $this->db->update($this->table, [
            'is_read' => 1,
        ], 'id = ?', [$id]);
    }

    public function markAllAsRead(int $userId): int
    {
        return $this->db->update($this->table, [
            'is_read' => 1,
        ], 'user_id = ? AND is_read = 0', [$userId]);
    }

    public function getUnreadCount(int $userId): int
    {
        $row = $this->db->fetch(
            "SELECT COUNT(*) as count FROM {$this->table} WHERE user_id = ? AND is_read = 0",
            [$userId]
        );
        return (int) ($row['count'] ?? 0);
    }

    public function countUnread(?int $userId = null): int
    {
        if ($userId !== null) {
            return $this->getUnreadCount($userId);
        }
        $row = $this->db->fetch(
            "SELECT COUNT(*) as count FROM {$this->table} WHERE is_read = 0"
        );
        return (int) ($row['count'] ?? 0);
    }

    public function countByUser(int $userId): int
    {
        $row = $this->db->fetch(
            "SELECT COUNT(*) as count FROM {$this->table} WHERE user_id = ?",
            [$userId]
        );
        return (int) ($row['count'] ?? 0);
    }

    public function getRecent(int $limit = 10): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM {$this->table} ORDER BY created_at DESC LIMIT ?",
            [$limit]
        );
    }

    public function create(array $data): string
    {
        $data['created_at'] = $data['created_at'] ?? date('Y-m-d H:i:s');
        $data['is_read'] = $data['is_read'] ?? 0;
        return $this->db->insert($this->table, $data);
    }

    public function createLowStockAlert(int $productId): string
    {
        $product = $this->db->fetch(
            "SELECT name, quantity_in_stock, unit FROM products WHERE id = ?",
            [$productId]
        );
        if (!$product) {
            return '';
        }

        $admins = $this->db->fetchAll(
            "SELECT id FROM users WHERE role = 'admin' AND is_active = 1"
        );

        $notificationId = '';
        foreach ($admins as $admin) {
            $notificationId = $this->create([
                'user_id' => $admin['id'],
                'title' => 'Low Stock Alert',
                'message' => "Product \"{$product['name']}\" is running low. Current stock: {$product['quantity_in_stock']} {$product['unit']}.",
                'type' => 'warning',
            ]);
        }
        return $notificationId;
    }

    public function createExpiryAlert(int $productId): string
    {
        $product = $this->db->fetch(
            "SELECT name, expiry_date, quantity_in_stock, unit FROM products WHERE id = ?",
            [$productId]
        );
        if (!$product) {
            return '';
        }

        $admins = $this->db->fetchAll(
            "SELECT id FROM users WHERE role = 'admin' AND is_active = 1"
        );

        $notificationId = '';
        foreach ($admins as $admin) {
            $notificationId = $this->create([
                'user_id' => $admin['id'],
                'title' => 'Product Expiry Alert',
                'message' => "Product \"{$product['name']}\" ({$product['quantity_in_stock']} {$product['unit']}) expires on {$product['expiry_date']}.",
                'type' => 'danger',
            ]);
        }
        return $notificationId;
    }

    public function createDebtAlert(int $customerId): string
    {
        $customer = $this->db->fetch(
            "SELECT name, outstanding_balance FROM customers WHERE id = ?",
            [$customerId]
        );
        if (!$customer || (float) ($customer['outstanding_balance'] ?? 0) <= 0) {
            return '';
        }

        $admins = $this->db->fetchAll(
            "SELECT id FROM users WHERE role = 'admin' AND is_active = 1"
        );

        $notificationId = '';
        foreach ($admins as $admin) {
            $notificationId = $this->create([
                'user_id' => $admin['id'],
                'title' => 'Customer Debt Alert',
                'message' => "Customer \"{$customer['name']}\" has an outstanding balance of {$customer['outstanding_balance']}.",
                'type' => 'info',
            ]);
        }
        return $notificationId;
    }
}
