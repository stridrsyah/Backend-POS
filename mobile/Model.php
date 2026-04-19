<?php
/**
 * =============================================================
 * core/Model.php — Base Model dengan PDO
 * =============================================================
 * LETAKKAN DI: htdocs/pos-app/core/Model.php
 * File ini menggantikan/melengkapi core/Model.php yang sudah ada.
 * Jika core/Model.php sudah ada dan berjalan, SKIP file ini.
 * =============================================================
 */

// ── Database config: baca dari config.php yang sudah ada ─────
// Jika DB_HOST belum didefinisikan, coba load config
if (!defined('DB_HOST')) {
    $cfgPaths = [
        __DIR__ . '/config.php',
        __DIR__ . '/../config.php',
        dirname(__DIR__) . '/config.php',
    ];
    foreach ($cfgPaths as $cfgPath) {
        if (file_exists($cfgPath)) {
            require_once $cfgPath;
            break;
        }
    }
}

// Fallback ke XAMPP default jika config tidak ditemukan
if (!defined('DB_HOST'))    define('DB_HOST',    'localhost');
if (!defined('DB_PORT'))    define('DB_PORT',    '3306');
if (!defined('DB_NAME'))    define('DB_NAME',    'pos_system');   // ← ganti jika perlu
if (!defined('DB_USER'))    define('DB_USER',    'root');
if (!defined('DB_PASS'))    define('DB_PASS',    '');
if (!defined('DB_CHARSET')) define('DB_CHARSET', 'utf8mb4');

// Pastikan konstanta lain yang sering dipakai juga ada
if (!defined('APP_PATH'))  define('APP_PATH',  dirname(__DIR__) . '/app/');
if (!defined('ROOT_PATH')) define('ROOT_PATH', dirname(__DIR__) . '/');

/**
 * Singleton PDO — satu koneksi untuk seluruh request
 */
function getDbConnection(): PDO
{
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s',
        DB_HOST, DB_PORT, DB_NAME, DB_CHARSET);

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        throw new RuntimeException(
            "Koneksi DB gagal: " . $e->getMessage() .
            " | DSN: {$dsn}"
        );
    }
    return $pdo;
}

// Fungsi helper db() — dipanggil langsung oleh beberapa kode
// Ini yang menyebabkan error "call to undefined function db()"
if (!function_exists('db')) {
    function db(): PDO { return getDbConnection(); }
}

abstract class Model
{
    protected string $table      = '';
    protected string $primaryKey = 'id';
    protected PDO    $db;

    public function __construct()
    {
        $this->db = getDbConnection();
    }

    public function query(string $sql, array $params = []): array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll() ?: [];
    }

    public function execute(string $sql, array $params = []): int
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    public function all(string $orderBy = ''): array
    {
        $order = $orderBy ? "ORDER BY {$orderBy}" : "ORDER BY {$this->primaryKey} ASC";
        return $this->query("SELECT * FROM `{$this->table}` {$order}");
    }

    public function find($id): ?array
    {
        $rows = $this->query(
            "SELECT * FROM `{$this->table}` WHERE `{$this->primaryKey}` = ? LIMIT 1", [$id]);
        return $rows[0] ?? null;
    }

    public function first(string $col, $val): ?array
    {
        $rows = $this->query(
            "SELECT * FROM `{$this->table}` WHERE `{$col}` = ? LIMIT 1", [$val]);
        return $rows[0] ?? null;
    }

    public function create(array $data): int
    {
        $cols = implode(', ', array_map(fn($k) => "`{$k}`", array_keys($data)));
        $ph   = implode(', ', array_fill(0, count($data), '?'));
        $this->execute("INSERT INTO `{$this->table}` ({$cols}) VALUES ({$ph})", array_values($data));
        return (int) $this->db->lastInsertId();
    }

    public function update($id, array $data): int
    {
        $set    = implode(', ', array_map(fn($k) => "`{$k}` = ?", array_keys($data)));
        $vals   = array_values($data);
        $vals[] = $id;
        return $this->execute(
            "UPDATE `{$this->table}` SET {$set} WHERE `{$this->primaryKey}` = ?", $vals);
    }

    public function delete($id): int
    {
        return $this->execute(
            "DELETE FROM `{$this->table}` WHERE `{$this->primaryKey}` = ?", [$id]);
    }

    public function count(string $where = '', array $params = []): int
    {
        $sql = "SELECT COUNT(*) as n FROM `{$this->table}`";
        if ($where) $sql .= " WHERE {$where}";
        return (int)($this->query($sql, $params)[0]['n'] ?? 0);
    }

    public function getDb(): PDO { return $this->db; }

    public function beginTransaction(): void { $this->db->beginTransaction(); }
    public function commit(): void           { $this->db->commit(); }
    public function rollback(): void         { $this->db->rollBack(); }
}