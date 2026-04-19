<?php
/**
 * core/Controller.php — Base Controller
 * LETAKKAN DI: C:\xampp\htdocs\pos-app\core\Controller.php
 *
 * Hanya berisi method yang dibutuhkan WEBSITE.
 * ApiController punya method sendiri (guard, send, fail, dll).
 */

abstract class Controller
{
    /**
     * Load model — dipakai semua controller (web & API)
     */
    public function loadModel(string $name): object
    {
        $path = APP_PATH . "Models/{$name}.php";
        if (!file_exists($path)) {
            throw new RuntimeException("Model '{$name}' tidak ditemukan di: {$path}");
        }
        require_once $path;
        return new $name();
    }

    /**
     * Validasi CSRF token — dipakai AuthController & web controller
     */
    public function validateCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (
            empty($token) ||
            !isset($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            flashMessage('error', 'Token keamanan tidak valid. Silakan coba lagi.');
            redirect('auth/login');
        }
    }

    /**
     * Redirect berdasarkan role — dipakai AuthController
     */
    protected function redirectByRole(): void
    {
        $role = $_SESSION['user_role'] ?? '';
        if ($role === 'kasir' || $role === 'cashier') {
            redirect('pos');
        } else {
            redirect('dashboard');
        }
    }

    /**
     * Render view — dipakai web controller
     */
    protected function view(string $name, array $data = []): void
    {
        extract($data);
        $path = APP_PATH . 'Views/' . $name . '.php';
        if (file_exists($path)) {
            require $path;
        } else {
            die("View tidak ditemukan: {$name}");
        }
    }
}