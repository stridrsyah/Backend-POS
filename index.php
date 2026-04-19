<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0);
session_start();

require_once 'config/config.php';
require_once 'config/database.php';
require_once 'config/google.php';
require_once 'config/mail.php';

spl_autoload_register(function ($class) {
    $paths = ['app/Controllers/', 'app/Models/', 'core/', 'app/Helpers/'];
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) { require_once $file; return; }
    }
});

$url = isset($_GET['url']) ? trim($_GET['url'], '/') : 'auth/login';
if (empty($url)) $url = 'auth/login';
$url   = filter_var($url, FILTER_SANITIZE_URL);
$parts = explode('/', $url);

// ================================================================
// API ROUTING — handle URL: api/{endpoint}/{subParam}
// ================================================================
if ($parts[0] === 'api') {
    // CORS headers
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
    header('Access-Control-Max-Age: 86400');

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        http_response_code(200);
        exit;
    }

    $endpoint = $parts[1] ?? null;
    $subParam = $parts[2] ?? null;

    require_once 'app/Controllers/ApiController.php';
    $api = new ApiController();

    if (!$endpoint) { $api->index(); exit; }

    switch ($endpoint) {
        case 'auth':
            if ($subParam === 'login')  { $api->login();  exit; }
            if ($subParam === 'logout') { $api->logout(); exit; }
            break;
        case 'products':
            $api->products(is_numeric($subParam) ? (int)$subParam : null);
            exit;
        case 'categories':
            $api->categories(); exit;
        case 'suppliers':
            $api->suppliers(); exit;
        case 'customers':
            $api->customers(); exit;
        case 'transactions':
            $api->transactions(is_numeric($subParam) ? (int)$subParam : null);
            exit;
        case 'stock':
            $api->stock($subParam); exit;
        case 'reports':
            $api->reports($subParam ?? 'summary'); exit;
        case 'dashboard':
            $api->dashboard(); exit;
    }

    http_response_code(404);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => "Endpoint '/api/{$endpoint}' tidak ditemukan.", 'data' => null]);
    exit;
}

// ================================================================
// WEB ROUTING (existing — tidak diubah)
// ================================================================
$controllerName = !empty($parts[0]) ? ucfirst($parts[0]) . 'Controller' : 'AuthController';
$method = isset($parts[1]) && !empty($parts[1]) ? $parts[1] : 'index';
// Konversi kebab-case ke camelCase: forgot-password → forgotPassword
$method = lcfirst(str_replace(' ', '', ucwords(str_replace('-', ' ', $method))));
$params  = array_slice($parts, 2);

$controllerFile = 'app/Controllers/' . $controllerName . '.php';
if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName();
    if (method_exists($controller, $method)) {
        call_user_func_array([$controller, $method], $params);
    } else {
        http_response_code(404);
        die('<h3>404 - Halaman tidak ditemukan</h3><a href="'.url('dashboard').'">Kembali</a>');
    }
} else {
    http_response_code(404);
    die('<h3>404 - Controller tidak ditemukan: '.$controllerName.'</h3><a href="'.url('dashboard').'">Kembali</a>');
}
