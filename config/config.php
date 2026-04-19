<?php
define('BASE_URL', 'http://' . $_SERVER['HTTP_HOST'] . '/pos-app/');
define('APP_NAME', 'POS System');
define('APP_VERSION', '1.0.0');
define('ROOT_PATH', dirname(__DIR__) . '/');
define('APP_PATH', ROOT_PATH . 'app/');
define('PUBLIC_PATH', ROOT_PATH . 'public/');
define('UPLOAD_PATH', PUBLIC_PATH . 'uploads/');
date_default_timezone_set('Asia/Jakarta');
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ============================================================
// AKSES KONTROL PER ROLE
// ✅ Support 'kasir' DAN 'cashier' (keduanya sama)
// ============================================================
define('ROLE_ROUTES', serialize([
    'kasir'    => ['pos', 'shift', 'auth'],     // ✅ Bahasa Indonesia
    'cashier'  => ['pos', 'shift', 'auth'],     // ✅ Bahasa Inggris (backward compatibility)
    'admin'    => ['dashboard', 'pos', 'products', 'categories', 'suppliers', 'customers', 'transactions', 'users', 'reports', 'stockin', 'promo', 'shift', 'settings', 'auth'],
    'manager'  => ['dashboard', 'pos', 'products', 'categories', 'suppliers', 'customers', 'transactions', 'users', 'reports', 'receipt', 'activity', 'stockin', 'promo', 'shift', 'auth'],
]));

function asset($path)
{
    return BASE_URL . 'public/' . ltrim($path, '/');
}

// ✅ FIX: Cegah double URL
function url($path = '')
{
    // Cegah double slash
    $path = ltrim($path, '/');
    
    // Jika path sudah lengkap (berisi BASE_URL), return apa adanya
    if (strpos($path, BASE_URL) === 0) {
        return $path;
    }
    
    // Jika path berisi http/https (absolute URL), return apa adanya
    if (preg_match('/^https?:\/\//', $path)) {
        return $path;
    }
    
    return BASE_URL . $path;
}

// ✅ FIX: Redirect yang lebih kuat dengan output buffer cleanup
function redirect($url)
{
    // Clean any output buffer yang mungkin ada
    while (ob_get_level()) {
        ob_end_clean();
    }
    
    // Jangan tambahkan BASE_URL jika sudah ada
    $location = (strpos($url, 'http') === 0) ? $url : url($url);
    
    // Set header dengan proper HTTP response code
    header('Location: ' . $location, true, 302);
    
    // CRITICAL: Force exit immediately
    exit();
}

function view($view, $data = [])
{
    extract($data);
    $viewPath = APP_PATH . 'Views/' . $view . '.php';
    if (file_exists($viewPath)) {
        require_once $viewPath;
    } else {
        die("View not found: " . $view);
    }
}

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function checkAuth()
{
    if (!isLoggedIn()) redirect('auth/login');
}

// Cek akses berdasarkan role & module
function checkAccess($module)
{
    checkAuth();
    $routes = unserialize(ROLE_ROUTES);
    $role   = $_SESSION['user_role'] ?? '';
    $allowed = $routes[$role] ?? [];
    if (!in_array($module, $allowed)) {
        flashMessage('error', 'Akses ditolak. Anda tidak memiliki izin untuk halaman ini.');
        // ✅ Support kasir & cashier
        if ($role === 'kasir' || $role === 'cashier') {
            redirect('pos');
        } else {
            redirect('dashboard');
        }
    }
}

function checkRole($roles = [])
{
    checkAuth();
    if (!in_array($_SESSION['user_role'], $roles)) {
        flashMessage('error', 'Akses ditolak.');
        redirect('dashboard');
    }
}

// Helper log aktivitas (dipanggil dari controller)
function logActivity($action, $module, $description = '')
{
    if (!isLoggedIn()) return;
    try {
        require_once APP_PATH . 'Models/ActivityLog.php';
        $log = new ActivityLog();
        $log->log(
            $_SESSION['user_id'],
            $_SESSION['user_name'],
            $_SESSION['user_role'],
            $action,
            $module,
            $description
        );
    } catch (Exception $e) {
    }
}

function formatRupiah($number)
{
    return 'Rp ' . number_format($number, 0, ',', '.');
}

function flashMessage($type, $message)
{
    $_SESSION['flash_type']    = $type;
    $_SESSION['flash_message'] = $message;
}

function getFlashMessage()
{
    if (isset($_SESSION['flash_message'])) {
        $msg = ['type' => $_SESSION['flash_type'], 'message' => $_SESSION['flash_message']];
        unset($_SESSION['flash_type'], $_SESSION['flash_message']);
        return $msg;
    }
    return null;
}

function old($key, $default = '')
{
    return $_SESSION['old'][$key] ?? $default;
}
function setOld($data)
{
    $_SESSION['old'] = $data;
}
function clearOld()
{
    unset($_SESSION['old']);
}

function csrf()
{
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}

function verifyCsrf($token)
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function sanitizeInput($data)
{
    if (is_array($data)) return array_map('sanitizeInput', $data);
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}
