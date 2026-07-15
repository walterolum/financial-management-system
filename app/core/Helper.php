<?php

namespace App\Core;

class Helper
{
    public static function formatMoney(float|int $amount): string
    {
        return 'UGX ' . number_format((float) $amount, 0, '.', ',');
    }

    public static function formatDate(string $date, string $format = 'd M Y'): string
    {
        if (empty($date)) {
            return '';
        }
        return date($format, strtotime($date));
    }

    public static function formatDateTime(string $datetime): string
    {
        if (empty($datetime)) {
            return '';
        }
        return date('d M Y, H:i', strtotime($datetime));
    }

    public static function generateNumber(string $prefix, string $table, string $column, int $padding = 5): string
    {
        $db = Database::getInstance();
        $row = $db->fetch("SELECT MAX(CAST(SUBSTRING({$column}, " . (strlen($prefix) + 2) . ") AS UNSIGNED)) as max_num FROM {$table} WHERE {$column} LIKE ?", [
            $prefix . '-%',
        ]);

        $nextNum = 1;
        if ($row && $row['max_num'] !== null) {
            $nextNum = (int) $row['max_num'] + 1;
        }

        return $prefix . '-' . str_pad($nextNum, $padding, '0', STR_PAD_LEFT);
    }

    public static function sanitize(mixed $input): string
    {
        if (is_array($input)) {
            return array_map([self::class, 'sanitize'], $input);
        }
        return htmlspecialchars(trim((string) $input), ENT_QUOTES, 'UTF-8');
    }

    public static function slug(string $string): string
    {
        $slug = strtolower(trim($string));
        $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
        $slug = preg_replace('/[\s-]+/', '-', $slug);
        return trim($slug, '-');
    }

    public static function timeAgo(string $datetime): string
    {
        $now = new \DateTime();
        $past = new \DateTime($datetime);
        $diff = $now->diff($past);

        if ($diff->y > 0) {
            return $diff->y . ' year' . ($diff->y > 1 ? 's' : '') . ' ago';
        }
        if ($diff->m > 0) {
            return $diff->m . ' month' . ($diff->m > 1 ? 's' : '') . ' ago';
        }
        if ($diff->d > 0) {
            return $diff->d . ' day' . ($diff->d > 1 ? 's' : '') . ' ago';
        }
        if ($diff->h > 0) {
            return $diff->h . ' hour' . ($diff->h > 1 ? 's' : '') . ' ago';
        }
        if ($diff->i > 0) {
            return $diff->i . ' minute' . ($diff->i > 1 ? 's' : '') . ' ago';
        }
        return 'Just now';
    }

    public static function getStatusBadge(string $status): string
    {
        $colors = [
            'active'       => '#28a745',
            'completed'    => '#28a745',
            'paid'         => '#28a745',
            'approved'     => '#28a745',
            'in_stock'     => '#28a745',
            'pending'      => '#ffc107',
            'processing'   => '#ffc107',
            'partial'      => '#ffc107',
            'low_stock'    => '#ffc107',
            'inactive'     => '#6c757d',
            'cancelled'    => '#6c757d',
            'draft'        => '#6c757d',
            'returned'     => '#6c757d',
            'failed'       => '#dc3545',
            'overdue'      => '#dc3545',
            'out_of_stock' => '#dc3545',
            'rejected'     => '#dc3545',
            'expired'      => '#dc3545',
            'danger'       => '#dc3545',
            'error'        => '#dc3545',
            'info'         => '#17a2b8',
            'sent'         => '#17a2b8',
            'delivered'    => '#17a2b8',
        ];

        $label = ucfirst(str_replace('_', ' ', $status));
        $color = $colors[strtolower($status)] ?? '#6c757d';

        return '<span style="background-color:' . $color . ';color:#fff;padding:3px 10px;border-radius:4px;font-size:0.8em;font-weight:600;">' . $label . '</span>';
    }

    public static function logActivity(
        string $action,
        string $model = '',
        ?int $modelId = null,
        ?array $oldValues = null,
        ?array $newValues = null
    ): void {
        try {
            $db = Database::getInstance();
            $db->insert('activity_logs', [
                'user_id'    => Session::getUserId() ?? null,
                'action'     => $action,
                'model'      => $model,
                'model_id'   => $modelId,
                'old_values' => $oldValues ? json_encode($oldValues) : null,
                'new_values' => $newValues ? json_encode($newValues) : null,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Exception $e) {
            // Log to file instead
            $logFile = LOG_DIR . '/activity_' . date('Y-m-d') . '.log';
            $message = date('Y-m-d H:i:s') . " [{$action}] {$model}#{$modelId} - User#" . (Session::getUserId() ?? 'guest') . "\n";
            @file_put_contents($logFile, $message, FILE_APPEND | LOCK_EX);
        }
    }

    public static function redirect(string $url): void
    {
        if (!str_starts_with($url, 'http')) {
            $url = BASE_URL . '/' . ltrim($url, '/');
        }
        header('Location: ' . $url);
        exit;
    }

    public static function getInput(): array
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

        if (strpos($contentType, 'application/json') !== false) {
            $raw = file_get_contents('php://input');
            $decoded = json_decode($raw, true);
            return is_array($decoded) ? $decoded : [];
        }

        return $_POST;
    }

    public static function jsonResponse(mixed $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public static function generateBarcode(int $length = 12): string
    {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $barcode = '';
        for ($i = 0; $i < $length; $i++) {
            $barcode .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $barcode;
    }

    public static function getSetting(string $key, string $default = ''): string
    {
        try {
            $db = Database::getInstance();
            $row = $db->fetch("SELECT `setting_value` FROM settings WHERE `setting_key` = ?", [$key]);
            return $row ? (string) $row['setting_value'] : $default;
        } catch (\Exception $e) {
            return $default;
        }
    }

    public static function setSetting(string $key, mixed $value): bool
    {
        try {
            $db = Database::getInstance();
                $existing = $db->fetch("SELECT id FROM settings WHERE `setting_key` = ?", [$key]);

                if ($existing) {
                    $db->update('settings', [
                        'setting_value' => (string) $value,
                        'updated_at' => date('Y-m-d H:i:s'),
                    ], '`setting_key` = ?', [$key]);
                } else {
                    $db->insert('settings', [
                        'setting_key' => $key,
                        'setting_value' => (string) $value,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
