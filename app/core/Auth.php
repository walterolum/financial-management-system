<?php

namespace App\Core;

class Auth
{
    public static function login(string $username, string $password): array|false
    {
        $db = Database::getInstance();

        $user = $db->fetch(
            "SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1",
            [$username, $username]
        );

        if (!$user) {
            return false;
        }

        if (isset($user['locked_until']) && $user['locked_until'] !== null && strtotime($user['locked_until']) > time()) {
            return false;
        }

        if (!password_verify($password, $user['password_hash'])) {
            $failedAttempts = ($user['failed_attempts'] ?? 0) + 1;

            if ($failedAttempts >= 5) {
                $lockUntil = date('Y-m-d H:i:s', strtotime('+15 minutes'));
                $db->update('users', [
                    'failed_attempts' => $failedAttempts,
                    'locked_until'    => $lockUntil,
                ], 'id = ?', [$user['id']]);
            } else {
                $db->update('users', [
                    'failed_attempts' => $failedAttempts,
                ], 'id = ?', [$user['id']]);
            }

            return false;
        }

        $db->update('users', [
            'failed_attempts' => 0,
            'locked_until'    => null,
            'last_login'      => date('Y-m-d H:i:s'),
        ], 'id = ?', [$user['id']]);

        Session::set('user_id', (int) $user['id']);
        Session::set('user_name', $user['full_name'] ?? $user['username']);
        Session::set('user_role', $user['role'] ?? 'user');
        Session::set('username', $user['username']);

        self::logActivity('login', 'User', $user['id']);

        unset($user['password_hash']);
        return $user;
    }

    public static function logout(): void
    {
        $userId = Session::getUserId();
        if ($userId) {
            self::logActivity('logout', 'User', $userId);
        }

        Session::destroy();
        header('Location: ' . BASE_URL . '/login');
        exit;
    }

    public static function register(array $data): string
    {
        $db = Database::getInstance();

        $data['password_hash'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        if (!isset($data['role'])) {
            $data['role'] = 'user';
        }

        $userId = $db->insert('users', $data);

        self::logActivity('register', 'User', $userId);

        return $userId;
    }

    public static function check(): bool
    {
        if (!Session::isLoggedIn()) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        return true;
    }

    public static function requireAdmin(): bool
    {
        if (!Session::isLoggedIn()) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        if (!Session::isAdmin()) {
            http_response_code(403);
            include __DIR__ . '/../../app/views/errors/403.php';
            exit;
        }

        return true;
    }

    public static function changePassword(int $userId, string $oldPassword, string $newPassword): bool
    {
        $db = Database::getInstance();

        $user = $db->fetch("SELECT * FROM users WHERE id = ?", [$userId]);
        if (!$user) {
            return false;
        }

        if (!password_verify($oldPassword, $user['password_hash'])) {
            return false;
        }

        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $db->update('users', [
            'password_hash' => $hashedPassword,
            'updated_at' => date('Y-m-d H:i:s'),
        ], 'id = ?', [$userId]);

        self::logActivity('change_password', 'User', $userId);

        return true;
    }

    public static function isLoggedIn(): bool
    {
        return Session::isLoggedIn();
    }

    public static function getUser(): ?array
    {
        if (!Session::isLoggedIn()) {
            return null;
        }

        $db = Database::getInstance();
        $user = $db->fetch("SELECT * FROM users WHERE id = ?", [Session::getUserId()]);

        if ($user) {
            unset($user['password_hash']);
        }

        return $user;
    }

    private static function logActivity(string $action, string $model = '', ?int $modelId = null): void
    {
        try {
            $db = Database::getInstance();
            $db->insert('activity_logs', [
                'user_id'    => Session::getUserId() ?? null,
                'action'     => $action,
                'model'      => $model,
                'model_id'   => $modelId,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '',
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Exception $e) {
            // Silently fail - activity logging should not block auth flows
        }
    }
}
