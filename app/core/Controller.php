<?php

namespace App\Core;

class Controller
{
    protected Database $db;
    protected string $viewPath = '';

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function view(string $viewPath, array $data = []): void
    {
        extract($data);

        $contentView = __DIR__ . '/../../app/views/' . str_replace('.', '/', $viewPath) . '.php';

        if (!file_exists($contentView)) {
            http_response_code(404);
            echo "View not found: {$viewPath}";
            return;
        }

        ob_start();
        require $contentView;
        $content = ob_get_clean();

        $layout = $data['layout'] ?? 'layouts/app';
        $layoutPath = __DIR__ . '/../../app/views/' . str_replace('.', '/', $layout) . '.php';

        if (file_exists($layoutPath)) {
            require $layoutPath;
        } else {
            echo $content;
        }
    }

    public function redirect(string $url): void
    {
        if (!str_starts_with($url, 'http')) {
            $url = BASE_URL . '/' . ltrim($url, '/');
        }
        header('Location: ' . $url);
        exit;
    }

    public function json(mixed $data, int $statusCode = 200): void
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function getInput(): array
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

        if (strpos($contentType, 'application/json') !== false) {
            $raw = file_get_contents('php://input');
            $decoded = json_decode($raw, true);
            return is_array($decoded) ? $decoded : [];
        }

        return $_POST;
    }

    public function validate(array $data, array $rules): array
    {
        $errors = [];

        foreach ($rules as $field => $ruleSet) {
            $fieldRules = is_string($ruleSet) ? explode('|', $ruleSet) : $ruleSet;
            $value = $data[$field] ?? null;
            $label = ucfirst(str_replace('_', ' ', $field));

            foreach ($fieldRules as $rule) {
                $params = [];
                if (str_contains($rule, ':')) {
                    [$ruleName, $paramStr] = explode(':', $rule, 2);
                    $params = explode(',', $paramStr);
                    $rule = $ruleName;
                } else {
                    $ruleName = $rule;
                }

                switch ($ruleName) {
                    case 'required':
                        if ($value === null || $value === '' || (is_string($value) && trim($value) === '')) {
                            $errors[$field][] = "{$label} is required.";
                        }
                        break;

                    case 'email':
                        if ($value !== null && $value !== '' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                            $errors[$field][] = "{$label} must be a valid email address.";
                        }
                        break;

                    case 'min':
                        if ($value !== null && $value !== '' && strlen($value) < (int) ($params[0] ?? 0)) {
                            $errors[$field][] = "{$label} must be at least {$params[0]} characters.";
                        }
                        break;

                    case 'max':
                        if ($value !== null && $value !== '' && strlen($value) > (int) ($params[0] ?? 0)) {
                            $errors[$field][] = "{$label} must not exceed {$params[0]} characters.";
                        }
                        break;

                    case 'numeric':
                        if ($value !== null && $value !== '' && !is_numeric($value)) {
                            $errors[$field][] = "{$label} must be numeric.";
                        }
                        break;

                    case 'unique':
                        if ($value !== null && $value !== '' && count($params) >= 2) {
                            $table = $params[0];
                            $column = $params[1];
                            $excludeId = $params[2] ?? null;
                            $sql = "SELECT COUNT(*) as count FROM {$table} WHERE {$column} = ?";
                            $sqlParams = [$value];
                            if ($excludeId !== null) {
                                $sql .= " AND id != ?";
                                $sqlParams[] = $excludeId;
                            }
                            $row = $this->db->fetch($sql, $sqlParams);
                            if ($row && (int) $row['count'] > 0) {
                                $errors[$field][] = "{$label} already exists.";
                            }
                        }
                        break;
                }
            }
        }

        return $errors;
    }

    public function flash(string $type, string $message): void
    {
        Session::flash($type, $message);
    }
}
