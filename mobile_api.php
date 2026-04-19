<?php
/**
 * mobile_api.php — Entry Point API Mobile
 * LETAKKAN DI: C:\xampp\htdocs\pos-app\mobile_api.php
 */

// ── WAJIB PALING AWAL: tangkap semua output HTML ─────────────
ob_start();

// Override display_errors dari config.php (config.php set ini = 1)
// Ini HARUS sebelum require config.php
ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);

// Fatal error handler → JSON bukan HTML
register_shutdown_function(function () {
    $e = error_get_last();
    if ($e && in_array($e['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        if (ob_get_level()) ob_end_clean();
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode([
            'success' => false,
            'message' => 'PHP Fatal: ' . $e['message'],
            'file'    => basename($e['file']) . ':' . $e['line'],
            'data'    => null,
        ]);
    }
});

// ── CORS ──────────────────────────────────────────────────────
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, Accept');
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    ob_end_clean();
    http_response_code(200);
    exit;
}

// ── Load config & database ────────────────────────────────────
// config.php mendefinisikan ROOT_PATH, APP_PATH, BASE_URL, dll
// CATATAN: config.php set display_errors=1, tapi kita sudah override di atas
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

// ── Load core ─────────────────────────────────────────────────
require_once __DIR__ . '/core/Model.php';
require_once __DIR__ . '/core/Controller.php';

// ── Load Models ───────────────────────────────────────────────
foreach ([
    'User', 'Product', 'Category', 'Supplier', 'Customer',
    'Transaction', 'StockIn', 'Promo', 'ReceiptSetting', 'ActivityLog'
] as $m) {
    $f = APP_PATH . "Models/{$m}.php";
    if (file_exists($f)) require_once $f;
}

require_once APP_PATH . 'Controllers/ApiController.php';

// ── Parse URL ─────────────────────────────────────────────────
$cleanPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$cleanPath = preg_replace('#^/pos-app/mobile_api\.php#', '', $cleanPath);
$cleanPath = trim($cleanPath, '/');
$segments  = $cleanPath ? explode('/', $cleanPath) : [];

$action = $segments[0] ?? '';
$seg1   = $segments[1] ?? null;
$seg2   = $segments[2] ?? null;
$seg3   = $segments[3] ?? null;
$seg4   = $segments[4] ?? null;
$method = $_SERVER['REQUEST_METHOD'];

// ── Router ────────────────────────────────────────────────────
try {
    // Buang semua output HTML (warning/notice dari require di atas)
    if (ob_get_level()) ob_end_clean();

    $api = new ApiController();

    switch ($action) {

        case '':
        case 'ping':
            echo json_encode(['success' => true, 'message' => 'KasirPOS API aktif', 'data' => ['time' => date('Y-m-d H:i:s')]]);
            break;

        case 'auth':
            if      ($seg1 === 'login')    $api->login();
            elseif  ($seg1 === 'logout')   $api->logout();
            elseif  ($seg1 === 'register') $api->registerOwner();
            else    apiError('Endpoint auth tidak ditemukan', 404);
            break;

        case 'dashboard':
            $api->dashboard();
            break;

        case 'products':
            if ($seg2 === 'photo' && $seg1) {
                $api->productPhotoUpload((int)$seg1);
            } elseif (!$seg1) {
                if ($method === 'POST') $api->productCreate();
                else $api->products();
            } else {
                $id = (int)$seg1;
                if ($method === 'PUT')        $api->productUpdate($id);
                elseif ($method === 'DELETE') $api->productDelete($id);
                else $api->products($id);
            }
            break;

        case 'categories':
            if (!$seg1) {
                if ($method === 'POST') $api->categoryCreate();
                else $api->categories();
            } else {
                $id = (int)$seg1;
                if ($method === 'PUT')        $api->categoryUpdate($id);
                elseif ($method === 'DELETE') $api->categoryDelete($id);
                else $api->categories();
            }
            break;

        case 'suppliers':
            if (!$seg1) {
                if ($method === 'POST') $api->supplierCreate();
                else $api->suppliers();
            } else {
                $id = (int)$seg1;
                if ($method === 'PUT')        $api->supplierUpdate($id);
                elseif ($method === 'DELETE') $api->supplierDelete($id);
                else $api->suppliers();
            }
            break;

        case 'customers':
            if (!$seg1) {
                if ($method === 'POST') $api->customerCreate();
                else $api->customers();
            } else {
                $id = (int)$seg1;
                if ($method === 'PUT')        $api->customerUpdate($id);
                elseif ($method === 'DELETE') $api->customerDelete($id);
                else $api->customerDetail($id);
            }
            break;

        case 'transactions':
            $api->transactions($seg1 ? (int)$seg1 : null);
            break;

        case 'stock':
            $api->stock($seg1 ?? 'low');
            break;

        case 'reports':
            $api->reports($seg1 ?? 'summary');
            break;

        case 'export':
            $api->export($seg1 ?? 'sales', $seg2 ?? date('Y-m-d'), $seg3 ?? date('Y-m-d'), $seg4 ?? 'excel');
            break;

        case 'receipt':
            if ($seg1) $api->receiptData((int)$seg1);
            else apiError('ID transaksi diperlukan', 400);
            break;

        case 'receipt-settings':
        case 'receipt_settings':
            $api->receiptSettings();
            break;

        case 'users':
            if (!$seg1) {
                if ($method === 'POST') $api->userCreate();
                else $api->users();
            } else {
                $id = (int)$seg1;
                if ($method === 'PUT')        $api->userUpdate($id);
                elseif ($method === 'DELETE') $api->userDelete($id);
                else $api->users();
            }
            break;

        case 'promos':
            if (!$seg1) {
                if ($method === 'POST') $api->promoCreate();
                else $api->promos();
            } else {
                $id = (int)$seg1;
                if ($method === 'PUT')        $api->promoUpdate($id);
                elseif ($method === 'DELETE') $api->promoDelete($id);
                else $api->promos();
            }
            break;
            
        case 'me':
            $api->me();
            break;
 
        case 'staff':
            $api->staff($seg1 ? (int)$seg1 : null);
            break;

        default:
            apiError("Endpoint '/{$action}' tidak ditemukan", 404);
    }

} catch (\Throwable $e) {
    if (ob_get_level()) ob_end_clean();
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
        'data'    => null,
    ]);
}

function apiError(string $msg, int $code = 400): void {
    if (ob_get_level()) ob_end_clean();
    http_response_code($code);
    echo json_encode(['success' => false, 'message' => $msg, 'data' => null]);
    exit;
}
