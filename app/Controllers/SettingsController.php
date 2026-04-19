<?php
require_once 'core/Controller.php';

class SettingsController extends Controller
{
    public function index()
    {
        checkAccess('settings');
        $this->ensureTable();
        view('v_settings', [
            'settings' => $this->getSettings(),
            'stats'    => $this->getStats(),
        ]);
    }

    public function save()
    {
        checkRole(['admin']);
        $this->validateCsrf();
        $this->ensureTable();

        // Hanya field yang benar-benar dibaca oleh sistem
        $allowed = [
            'low_stock_threshold',
            'max_discount_percent',
            'default_payment_method',
            'maintenance_mode',
            'maintenance_message',
            'low_stock_notif',
            'pos_require_customer',
            'receipt_show_cashier',
            'session_timeout_minutes',
        ];

        foreach ($allowed as $key) {
            $val = sanitizeInput($_POST[$key] ?? '');
            $this->saveSetting($key, $val);
        }

        logActivity('update_settings', 'settings', 'Update pengaturan aplikasi');
        flashMessage('success', 'Pengaturan berhasil disimpan');
        redirect('settings');
    }

    // ─── BACKUP DATABASE ─────────────────────────────────────────────────────────
    public function backup()
    {
        checkRole(['admin']);

        $db     = $this->getDb();
        $tables = $db->query("SHOW TABLES")->fetchAll(\PDO::FETCH_COLUMN);
        $sql    = "-- POS Backup: " . date('Y-m-d H:i:s') . "\n";
        $sql   .= "SET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $table) {
            $row = $db->query("SHOW CREATE TABLE `{$table}`")->fetch(\PDO::FETCH_ASSOC);
            $k   = array_keys($row)[1];
            $sql .= "DROP TABLE IF EXISTS `{$table}`;\n" . $row[$k] . ";\n\n";

            $rows = $db->query("SELECT * FROM `{$table}`")->fetchAll(\PDO::FETCH_ASSOC);
            if ($rows) {
                $cols = implode('`, `', array_keys($rows[0]));
                foreach ($rows as $r) {
                    $vals = array_map(fn($v) => $v === null ? 'NULL' : $db->quote($v), array_values($r));
                    $sql .= "INSERT INTO `{$table}` (`{$cols}`) VALUES (" . implode(',', $vals) . ");\n";
                }
                $sql .= "\n";
            }
        }
        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        $filename = 'pos_backup_' . date('Ymd_His') . '.sql';
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . strlen($sql));
        logActivity('backup_database', 'settings', 'Backup DB: ' . $filename);
        echo $sql;
        exit;
    }

    // ─── TOGGLE MAINTENANCE ──────────────────────────────────────────────────────
    public function toggleMaintenance()
    {
        checkRole(['admin']);
        $this->validateCsrf();
        $current = $this->getSettings()['maintenance_mode'] ?? '0';
        $new     = $current === '1' ? '0' : '1';
        $this->saveSetting('maintenance_mode', $new);
        $status = $new === '1' ? 'AKTIF' : 'NONAKTIF';
        logActivity('toggle_maintenance', 'settings', 'Mode maintenance: ' . $status);
        flashMessage($new === '1' ? 'warning' : 'success', 'Mode maintenance ' . $status);
        redirect('settings');
    }

    // ─── RESET TO DEFAULTS ───────────────────────────────────────────────────────
    public function resetDefaults()
    {
        checkRole(['admin']);
        $this->validateCsrf();
        foreach ($this->getDefaults() as $k => $v) {
            $this->saveSetting($k, $v);
        }
        logActivity('reset_settings', 'settings', 'Reset pengaturan ke default');
        flashMessage('success', 'Pengaturan berhasil direset ke default');
        redirect('settings');
    }

    // ─── PRIVATE ─────────────────────────────────────────────────────────────────
    private function getStats(): array
    {
        $db = $this->getDb();
        $s  = [];
        try {
            $s['total_products']     = $db->query("SELECT COUNT(*) FROM products")->fetchColumn();
            $s['total_transactions'] = $db->query("SELECT COUNT(*) FROM transactions")->fetchColumn();
            $s['low_stock_count']    = $db->query("SELECT COUNT(*) FROM products WHERE stock <= min_stock")->fetchColumn();
            $s['today_revenue']      = $db->query("SELECT COALESCE(SUM(total_amount),0) FROM transactions WHERE DATE(transaction_date)=CURDATE()")->fetchColumn();
            $s['total_users']        = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
        } catch (\Exception $e) {
            $s = array_fill_keys(['total_products','total_transactions','low_stock_count','today_revenue','total_users'], 0);
        }
        return $s;
    }

    private function ensureTable(): void
    {
        $db = $this->getDb();
        $db->exec("CREATE TABLE IF NOT EXISTS app_settings (
            id            INT(11) NOT NULL AUTO_INCREMENT,
            setting_key   VARCHAR(100) NOT NULL UNIQUE,
            setting_value TEXT NULL,
            updated_at    DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY idx_settings_key (setting_key)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

        $stmt = $db->prepare("INSERT IGNORE INTO app_settings (setting_key, setting_value) VALUES (?, ?)");
        foreach ($this->getDefaults() as $k => $v) {
            $stmt->execute([$k, $v]);
        }
    }

    private function getDefaults(): array
    {
        return [
            'low_stock_threshold'     => '10',
            'max_discount_percent'    => '50',
            'default_payment_method'  => 'cash',
            'maintenance_mode'        => '0',
            'maintenance_message'     => 'Sistem sedang dalam pemeliharaan. Silakan hubungi admin.',
            'low_stock_notif'         => '1',
            'pos_require_customer'    => '0',
            'receipt_show_cashier'    => '1',
            'session_timeout_minutes' => '480',
        ];
    }

    private function getDb(): \PDO
    {
        return $this->loadModel('User')->getDb();
    }

    private function getSettings(): array
    {
        $stmt   = $this->getDb()->query("SELECT setting_key, setting_value FROM app_settings");
        $rows   = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        $result = [];
        foreach ($rows as $row) {
            $result[$row['setting_key']] = $row['setting_value'];
        }
        return $result;
    }

    private function saveSetting(string $key, string $value): void
    {
        $stmt = $this->getDb()->prepare(
            "INSERT INTO app_settings (setting_key, setting_value, updated_at)
             VALUES (?, ?, NOW())
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = NOW()"
        );
        $stmt->execute([$key, $value]);
    }
}
