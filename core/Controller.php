<?php

/**
 * core/Controller.php — Base Controller
 * LETAKKAN DI: C:\xampp\htdocs\pos-app\core\Controller.php
 */

abstract class Controller
{
    public function loadModel(string $name): object
    {
        $path = APP_PATH . "Models/{$name}.php";
        if (!file_exists($path)) {
            throw new RuntimeException("Model '{$name}' tidak ditemukan di: {$path}");
        }
        require_once $path;
        return new $name();
    }

    protected function json($data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    protected function validateCsrf(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['csrf_token'] ?? '';
            if (function_exists('verifyCsrf') && !verifyCsrf($token)) {
                if (function_exists('flashMessage')) flashMessage('error', 'Invalid CSRF token');
                if (function_exists('redirect')) redirect($_SERVER['HTTP_REFERER'] ?? 'dashboard');
            }
        }
    }

    protected function redirectByRole(): void
    {
        $role = $_SESSION['user_role'] ?? 'kasir';
        switch ($role) {
            case 'admin':
            case 'manager':
                redirect('dashboard');
                break;
            case 'kasir':
            case 'cashier':
            default:
                redirect('pos');
                break;
        }
    }
}

// ── Helper functions ──────────────────────────────────────────

if (!function_exists('sanitizeInput')) {
    function sanitizeInput($input): string
    {
        if (is_array($input)) $input = implode('', $input);
        return htmlspecialchars(strip_tags(trim((string)$input)), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('logActivity')) {
    function logActivity($action, $module = '', $description = ''): void {}
}

if (!function_exists('checkAccess')) {
    function checkAccess($module): void {}
}

if (!function_exists('isLoggedIn')) {
    function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }
}

if (!function_exists('redirect')) {
    function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }
}

if (!function_exists('view')) {
    function view(string $name, array $data = []): void {}
}

if (!function_exists('flashMessage')) {
    function flashMessage(string $type, string $message): void {}
}