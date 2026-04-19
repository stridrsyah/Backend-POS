<?php

/**
 * app/Controllers/ApiController.php — MULTI-TENANT FIXED
 *
 * FIX UTAMA: Isolasi data per owner_id (multi-tenancy)
 * - Setiap owner hanya melihat data miliknya sendiri
 * - Karyawan (kasir) melihat data milik ownernya
 * - getOwnerScope() → helper utama untuk filter semua query
 *
 * Perubahan per endpoint:
 *  - products    → filter by owner_id di kolom products
 *  - categories  → filter by owner_id di kolom categories
 *  - suppliers   → filter by owner_id di kolom suppliers
 *  - customers   → filter by owner_id di kolom customers
 *  - transactions → filter by owner_id (via user_id → users.owner_id)
 *  - stock       → filter by owner_id di produk
 *  - dashboard   → filter by owner
 *  - reports     → filter by owner
 *  - receipt_settings → per owner (bukan id=1 global)
 *  - promos      → filter by owner_id
 */

if (!class_exists('Controller')) {
    require_once ROOT_PATH . 'core/Controller.php';
}

class ApiController extends Controller
{
    private const TOKEN_EXPIRY  = 86400;
    private const OWNER_ROLES   = ['owner', 'admin', 'manager'];
    private const KASIR_ROLES   = ['kasir', 'cashier'];

    // =========================================================
    // MULTI-TENANT HELPER — WAJIB DIPANGGIL DI SEMUA ENDPOINT
    // =========================================================

    /**
     * Ambil owner_id yang aktif dari user yang sedang login.
     *  - Jika user = owner   → return $user['id']
     *  - Jika user = karyawan → return $user['owner_id']
     * Selalu non-null setelah login berhasil.
     */
    private function getOwnerScope(array $user): int
    {
        if ($user['role'] === 'owner') {
            return (int)$user['id'];
        }
        // Karyawan: ambil owner_id dari data user
        $ownerId = (int)($user['owner_id'] ?? 0);
        if ($ownerId <= 0) {
            // Fallback: reload dari DB
            $row = $this->loadModel('User')->find($user['id']);
            $ownerId = (int)($row['owner_id'] ?? 0);
        }
        if ($ownerId <= 0) {
            $this->fail('Akun karyawan belum terhubung ke owner. Hubungi pemilik toko.', 403);
        }
        return $ownerId;
    }

    /**
     * Auto-migrate: pastikan semua kolom owner_id ada di tabel terkait.
     * Dipanggil lazy (sekali per request).
     */
    private function ensureOwnerColumns(): void
    {
        static $done = false;
        if ($done) return;
        $done = true;
        try {
            $pdo = db();

            // users
            if (!$pdo->query("SHOW COLUMNS FROM users LIKE 'business_name'")->fetch())
                $pdo->exec("ALTER TABLE users ADD COLUMN business_name VARCHAR(150) NULL DEFAULT NULL AFTER name");
            if (!$pdo->query("SHOW COLUMNS FROM users LIKE 'owner_id'")->fetch())
                $pdo->exec("ALTER TABLE users ADD COLUMN owner_id INT NULL DEFAULT NULL AFTER business_name");

            // products
            if (!$pdo->query("SHOW COLUMNS FROM products LIKE 'owner_id'")->fetch())
                $pdo->exec("ALTER TABLE products ADD COLUMN owner_id INT NULL DEFAULT NULL, ADD INDEX idx_products_owner (owner_id)");

            // categories
            if (!$pdo->query("SHOW COLUMNS FROM categories LIKE 'owner_id'")->fetch())
                $pdo->exec("ALTER TABLE categories ADD COLUMN owner_id INT NULL DEFAULT NULL, ADD INDEX idx_categories_owner (owner_id)");

            // suppliers
            if (!$pdo->query("SHOW COLUMNS FROM suppliers LIKE 'owner_id'")->fetch())
                $pdo->exec("ALTER TABLE suppliers ADD COLUMN owner_id INT NULL DEFAULT NULL, ADD INDEX idx_suppliers_owner (owner_id)");

            // customers
            if (!$pdo->query("SHOW COLUMNS FROM customers LIKE 'owner_id'")->fetch())
                $pdo->exec("ALTER TABLE customers ADD COLUMN owner_id INT NULL DEFAULT NULL, ADD INDEX idx_customers_owner (owner_id)");

            // transactions — tambah owner_id untuk query cepat
            if (!$pdo->query("SHOW COLUMNS FROM transactions LIKE 'owner_id'")->fetch())
                $pdo->exec("ALTER TABLE transactions ADD COLUMN owner_id INT NULL DEFAULT NULL, ADD INDEX idx_transactions_owner (owner_id)");

            // promos
            if (!$pdo->query("SHOW COLUMNS FROM promos LIKE 'owner_id'")->fetch())
                $pdo->exec("ALTER TABLE promos ADD COLUMN owner_id INT NULL DEFAULT NULL, ADD INDEX idx_promos_owner (owner_id)");

            // receipt_settings — hapus constraint id=1, gunakan owner_id
            if (!$pdo->query("SHOW COLUMNS FROM receipt_settings LIKE 'owner_id'")->fetch())
                $pdo->exec("ALTER TABLE receipt_settings ADD COLUMN owner_id INT NULL DEFAULT NULL, ADD INDEX idx_receipt_owner (owner_id)");
        } catch (\Throwable $e) {
            // silent — jangan crash app karena migration
        }
    }

    // =========================================================
    // AUTH
    // =========================================================

    public function login(): void
    {
        $this->needMethod('POST');
        $b        = $this->body();
        $username = trim($b['username'] ?? $b['email'] ?? '');
        $password = $b['password'] ?? '';

        if (!$username || !$password)
            $this->fail('Email dan password wajib diisi', 400);

        $this->ensureOwnerColumns();
        $um   = $this->loadModel('User');
        $user = $um->findByUsername($username);

        if (!$user || !password_verify($password, $user['password']))
            $this->fail('Email atau password salah', 401);

        if (isset($user['is_active']) && !$user['is_active'])
            $this->fail('Akun tidak aktif. Hubungi pemilik toko.', 403);

        // Validasi karyawan punya owner_id valid
        if ($user['role'] !== 'owner') {
            $ownerId = (int)($user['owner_id'] ?? 0);
            if ($ownerId <= 0) {
                $this->fail('Akun belum terhubung ke owner. Hubungi pemilik toko.', 403);
            }
        }

        $token     = bin2hex(random_bytes(32));
        $expiredAt = date('Y-m-d H:i:s', time() + self::TOKEN_EXPIRY);
        $um->saveApiToken($user['id'], $token, $expiredAt);

        $this->send([
            'token'      => $token,
            'expired_at' => $expiredAt,
            'user'       => $this->formatUser($user),
        ], 'Login berhasil');
    }

    public function logout(): void
    {
        $user = $this->guard();
        $this->loadModel('User')->revokeApiToken($user['id']);
        $this->send(null, 'Logout berhasil');
    }

    public function registerOwner(): void
    {
        $this->needMethod('POST');
        $b = $this->body();

        foreach (['name', 'business_name', 'email', 'password', 'password_confirmation', 'phone'] as $f) {
            if (empty(trim($b[$f] ?? '')))
                $this->fail("Field '{$f}' wajib diisi", 400);
        }

        $name    = sanitizeInput(trim($b['name']));
        $bizName = sanitizeInput(trim($b['business_name']));
        $email   = strtolower(trim($b['email']));
        $pass    = $b['password'];
        $confirm = $b['password_confirmation'];
        $phone   = sanitizeInput(trim($b['phone']));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL))
            $this->fail('Format email tidak valid', 400);
        if (strlen($pass) < 6)
            $this->fail('Password minimal 6 karakter', 400);
        if ($pass !== $confirm)
            $this->fail('Konfirmasi password tidak cocok', 400);

        $this->ensureOwnerColumns();
        $um = $this->loadModel('User');

        if ($um->first('email', $email))
            $this->fail('Email sudah terdaftar. Silakan login atau gunakan email lain.', 409);

        $id = $um->create([
            'name'          => $name,
            'business_name' => $bizName,
            'email'         => $email,
            'password'      => password_hash($pass, PASSWORD_DEFAULT),
            'role'          => 'owner',
            'phone'         => $phone,
            'owner_id'      => null,   // owner tidak punya owner_id
            'is_active'     => 1,
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ]);

        // Auto-buat receipt_settings kosong untuk owner baru
        try {
            $this->createDefaultReceiptSettings($id, $bizName, $phone);
        } catch (\Throwable $e) { /* silent */
        }

        // Auto-login
        $token     = bin2hex(random_bytes(32));
        $expiredAt = date('Y-m-d H:i:s', time() + self::TOKEN_EXPIRY);
        $um->saveApiToken($id, $token, $expiredAt);
        $user = $um->find($id);

        $this->send([
            'token'      => $token,
            'expired_at' => $expiredAt,
            'user'       => $this->formatUser($user),
        ], 'Registrasi berhasil! Selamat datang, ' . $name, 201);
    }

    /** Buat receipt_settings default untuk owner baru */
    private function createDefaultReceiptSettings(int $ownerId, string $storeName, string $phone): void
    {
        $pdo = db();
        $exists = $pdo->prepare("SELECT id FROM receipt_settings WHERE owner_id = ? LIMIT 1");
        $exists->execute([$ownerId]);
        if (!$exists->fetch()) {
            $pdo->prepare(
                "INSERT INTO receipt_settings (owner_id, store_name, store_phone, footer_text, show_discount, show_tax, paper_width, font_size, template, created_at, updated_at)
                 VALUES (?, ?, ?, 'Terima kasih telah berbelanja!', 1, 0, '58mm', 'normal', 'standard', NOW(), NOW())"
            )->execute([$ownerId, $storeName, $phone]);
        }
    }

    // =========================================================
    // STAFF (kelola karyawan — owner only)
    // =========================================================

    public function staff($id = null): void
    {
        $user = $this->guard();
        $this->onlyOwner($user);
        $this->ensureOwnerColumns();

        $method  = $_SERVER['REQUEST_METHOD'];
        $um      = $this->loadModel('User');
        $ownerId = (int)$user['id'];  // hanya owner yang bisa akses endpoint ini

        if (!$id) {
            if ($method === 'POST') {
                $b = $this->body();
                if (empty($b['name']) || empty($b['email']) || empty($b['password']))
                    $this->fail('Nama, email, dan password wajib diisi', 400);
                if (strlen($b['password']) < 6)
                    $this->fail('Password minimal 6 karakter', 400);
                if (!filter_var($b['email'], FILTER_VALIDATE_EMAIL))
                    $this->fail('Format email tidak valid', 400);
                if ($um->first('email', strtolower(trim($b['email']))))
                    $this->fail('Email sudah terdaftar', 409);

                $newId = $um->create([
                    'name'          => sanitizeInput($b['name']),
                    'business_name' => null,
                    'email'         => strtolower(trim($b['email'])),
                    'password'      => password_hash($b['password'], PASSWORD_DEFAULT),
                    'role'          => 'kasir',
                    'phone'         => sanitizeInput($b['phone'] ?? ''),
                    'owner_id'      => $ownerId,   // ← KUNCI: karyawan milik owner ini
                    'is_active'     => 1,
                    'created_at'    => date('Y-m-d H:i:s'),
                    'updated_at'    => date('Y-m-d H:i:s'),
                ]);
                $this->send(['id' => $newId], 'Karyawan berhasil ditambahkan', 201);
            } else {
                // List karyawan HANYA milik owner ini
                $stmt = db()->prepare(
                    "SELECT id, name, email, phone, role, is_active, created_at
                     FROM users WHERE owner_id = ? ORDER BY name ASC"
                );
                $stmt->execute([$ownerId]);
                $this->send($stmt->fetchAll());
            }
        } else {
            $target = $um->find((int)$id);
            if (!$target || (int)$target['owner_id'] !== $ownerId)
                $this->fail('Karyawan tidak ditemukan atau bukan milik Anda', 404);

            if ($method === 'PUT') {
                $b    = $this->body();
                $data = ['updated_at' => date('Y-m-d H:i:s')];
                foreach (['name', 'phone'] as $f)
                    if (isset($b[$f])) $data[$f] = sanitizeInput($b[$f]);
                if (isset($b['is_active'])) $data['is_active'] = (int)$b['is_active'];
                if (!empty($b['password'])) {
                    if (strlen($b['password']) < 6) $this->fail('Password minimal 6 karakter', 400);
                    $data['password'] = password_hash($b['password'], PASSWORD_DEFAULT);
                }
                $um->update((int)$id, $data);
                $this->send(null, 'Data karyawan diperbarui');
            } elseif ($method === 'DELETE') {
                $um->update((int)$id, ['is_active' => 0, 'updated_at' => date('Y-m-d H:i:s')]);
                $this->send(null, 'Karyawan dinonaktifkan');
            } else {
                $this->send($this->formatUser($target));
            }
        }
    }

    public function me(): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $fullRow = $this->loadModel('User')->find($user['id']);
        $this->send($this->formatUser($fullRow));
    }

    // =========================================================
    // PRODUCTS — MULTI-TENANT
    // =========================================================

    public function products($id = null): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $ownerId = $this->getOwnerScope($user);
        $pm      = $this->loadModel('Product');

        if ($id) {
            $p = $this->productByOwner((int)$id, $ownerId);
            if (!$p) $this->fail('Produk tidak ditemukan', 404);
            $this->send($this->addPhotoUrl($this->normalizeBuyingPrice($p)));
        }

        if (isset($_GET['code'])) {
            $stmt = db()->prepare(
                "SELECT p.*, c.name as category_name, s.name as supplier_name
                 FROM products p
                 LEFT JOIN categories c ON c.id = p.category_id
                 LEFT JOIN suppliers s ON s.id = p.supplier_id
                 WHERE p.barcode = ? AND p.owner_id = ? AND p.is_active = 1 LIMIT 1"
            );
            $stmt->execute([trim($_GET['code']), $ownerId]);
            $p = $stmt->fetch();
            if (!$p) $this->fail('Barcode tidak ditemukan', 404);
            $this->send($this->addPhotoUrl($this->normalizeBuyingPrice($p)));
        }

        if (isset($_GET['q'])) {
            $q = '%' . trim($_GET['q']) . '%';
            $stmt = db()->prepare(
                "SELECT p.*, c.name as category_name, s.name as supplier_name
                 FROM products p
                 LEFT JOIN categories c ON c.id = p.category_id
                 LEFT JOIN suppliers s ON s.id = p.supplier_id
                 WHERE p.owner_id = ? AND p.is_active = 1
                   AND (p.name LIKE ? OR p.barcode LIKE ?)
                 ORDER BY p.name ASC"
            );
            $stmt->execute([$ownerId, $q, $q]);
            $products = $stmt->fetchAll();
            $this->send($this->addPhotoUrls(array_map([$this, 'normalizeBuyingPrice'], $products)));
        }

        // Semua produk aktif milik owner ini
        $stmt = db()->prepare(
            "SELECT p.*, c.name as category_name, s.name as supplier_name
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             LEFT JOIN suppliers s ON s.id = p.supplier_id
             WHERE p.owner_id = ? AND p.is_active = 1
             ORDER BY p.name ASC"
        );
        $stmt->execute([$ownerId]);
        $products = $stmt->fetchAll();
        $this->send($this->addPhotoUrls(array_map([$this, 'normalizeBuyingPrice'], $products)));
    }

    public function productCreate(): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $this->only($user, ['admin', 'manager']);
        $ownerId = $this->getOwnerScope($user);

        $b = $this->body();
        if (empty($b['name']))          $this->fail('Nama produk wajib diisi', 400);
        if (empty($b['selling_price'])) $this->fail('Harga jual wajib diisi', 400);

        $id = $this->loadModel('Product')->create([
            'name'           => sanitizeInput($b['name']),
            'barcode'        => sanitizeInput($b['barcode'] ?? ''),
            'category_id'    => intval($b['category_id'] ?? 0) ?: null,
            'supplier_id'    => intval($b['supplier_id'] ?? 0) ?: null,
            'purchase_price' => floatval($b['purchase_price'] ?? $b['buying_price'] ?? 0),
            'selling_price'  => floatval($b['selling_price']),
            'stock'          => intval($b['stock'] ?? 0),
            'min_stock'      => intval($b['min_stock'] ?? 5),
            'unit'           => sanitizeInput($b['unit'] ?? 'pcs'),
            'description'    => sanitizeInput($b['description'] ?? ''),
            'owner_id'       => $ownerId,   // ← KUNCI
            'is_active'      => 1,
            'created_at'     => date('Y-m-d H:i:s'),
            'updated_at'     => date('Y-m-d H:i:s'),
        ]);

        $this->send(['id' => $id], 'Produk ditambahkan', 201);
    }

    public function productUpdate($id): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $this->only($user, ['admin', 'manager']);
        $ownerId = $this->getOwnerScope($user);

        $p = $this->productByOwner((int)$id, $ownerId);
        if (!$p) $this->fail('Produk tidak ditemukan', 404);

        $b = $this->body();
        $data = ['updated_at' => date('Y-m-d H:i:s')];
        $fields = ['name', 'barcode', 'purchase_price', 'selling_price', 'stock', 'min_stock', 'unit', 'description', 'is_active'];
        foreach ($fields as $f)
            if (isset($b[$f])) $data[$f] = is_string($b[$f]) ? sanitizeInput($b[$f]) : $b[$f];
        if (isset($b['category_id'])) $data['category_id'] = intval($b['category_id']) ?: null;
        if (isset($b['supplier_id'])) $data['supplier_id'] = intval($b['supplier_id']) ?: null;
        if (isset($b['buying_price']) && !isset($b['purchase_price']))
            $data['purchase_price'] = floatval($b['buying_price']);

        $this->loadModel('Product')->update((int)$id, $data);
        $this->send(null, 'Produk diupdate');
    }

    public function productDelete($id): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $this->only($user, ['admin']);
        $ownerId = $this->getOwnerScope($user);

        $p = $this->productByOwner((int)$id, $ownerId);
        if (!$p) $this->fail('Produk tidak ditemukan', 404);

        $this->loadModel('Product')->update((int)$id, ['is_active' => 0, 'updated_at' => date('Y-m-d H:i:s')]);
        $this->send(null, 'Produk dihapus');
    }

    public function productPhotoUpload($id): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $this->only($user, ['admin', 'manager']);
        $ownerId = $this->getOwnerScope($user);

        $p = $this->productByOwner((int)$id, $ownerId);
        if (!$p) $this->fail('Produk tidak ditemukan', 404);

        if (empty($_FILES['photo']['tmp_name'])) $this->fail('File foto tidak ditemukan', 400);
        $file = $_FILES['photo'];
        $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) $this->fail('Format foto tidak valid', 400);
        if ($file['size'] > 2 * 1024 * 1024) $this->fail('Ukuran foto maksimal 2MB', 400);

        $uploadDir = __DIR__ . '/../../public/uploads/products/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        if (!empty($p['photo'])) {
            $oldFile = $uploadDir . $p['photo'];
            if (file_exists($oldFile)) @unlink($oldFile);
        }

        $filename = 'prod_' . $id . '_' . time() . '.' . $ext;
        if (!move_uploaded_file($file['tmp_name'], $uploadDir . $filename))
            $this->fail('Gagal menyimpan foto', 500);

        $this->loadModel('Product')->update((int)$id, ['photo' => $filename, 'updated_at' => date('Y-m-d H:i:s')]);
        $this->send([
            'photo'     => $filename,
            'photo_url' => BASE_URL . 'public/uploads/products/' . $filename,
        ], 'Foto berhasil diupload');
    }

    /** Ambil produk hanya jika milik owner yang benar */
    private function productByOwner(int $id, int $ownerId): ?array
    {
        $stmt = db()->prepare("SELECT * FROM products WHERE id = ? AND owner_id = ? LIMIT 1");
        $stmt->execute([$id, $ownerId]);
        return $stmt->fetch() ?: null;
    }

    // =========================================================
    // CATEGORIES — MULTI-TENANT
    // =========================================================

    public function categories(): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $ownerId = $this->getOwnerScope($user);

        $stmt = db()->prepare(
            "SELECT c.*, COUNT(p.id) as product_count
             FROM categories c
             LEFT JOIN products p ON p.category_id = c.id AND p.owner_id = ? AND p.is_active = 1
             WHERE c.owner_id = ?
             GROUP BY c.id ORDER BY c.name ASC"
        );
        $stmt->execute([$ownerId, $ownerId]);
        $this->send($stmt->fetchAll());
    }

    public function categoryCreate(): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $this->only($user, ['admin', 'manager']);
        $ownerId = $this->getOwnerScope($user);

        $b = $this->body();
        if (empty($b['name'])) $this->fail('Nama kategori wajib diisi', 400);

        $id = $this->loadModel('Category')->create([
            'name'        => sanitizeInput($b['name']),
            'description' => sanitizeInput($b['description'] ?? ''),
            'owner_id'    => $ownerId,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
        $this->send(['id' => $id], 'Kategori ditambahkan', 201);
    }

    public function categoryUpdate($id): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $this->only($user, ['admin', 'manager']);
        $ownerId = $this->getOwnerScope($user);

        if (!$this->ownedBy('categories', (int)$id, $ownerId))
            $this->fail('Kategori tidak ditemukan', 404);

        $b = $this->body();
        $data = [];
        if (isset($b['name']))        $data['name']        = sanitizeInput($b['name']);
        if (isset($b['description'])) $data['description'] = sanitizeInput($b['description']);
        if ($data) $this->loadModel('Category')->update((int)$id, $data);
        $this->send(null, 'Kategori diupdate');
    }

    public function categoryDelete($id): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $this->only($user, ['admin']);
        $ownerId = $this->getOwnerScope($user);

        if (!$this->ownedBy('categories', (int)$id, $ownerId))
            $this->fail('Kategori tidak ditemukan', 404);

        $this->loadModel('Category')->forceDelete((int)$id);
        $this->send(null, 'Kategori dihapus');
    }

    // =========================================================
    // SUPPLIERS — MULTI-TENANT
    // =========================================================

    public function suppliers(): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $ownerId = $this->getOwnerScope($user);

        $stmt = db()->prepare(
            "SELECT s.*, COUNT(p.id) as product_count
             FROM suppliers s
             LEFT JOIN products p ON p.supplier_id = s.id AND p.owner_id = ? AND p.is_active = 1
             WHERE s.owner_id = ?
             GROUP BY s.id ORDER BY s.name ASC"
        );
        $stmt->execute([$ownerId, $ownerId]);
        $this->send($stmt->fetchAll());
    }

    public function supplierCreate(): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $this->only($user, ['admin', 'manager']);
        $ownerId = $this->getOwnerScope($user);

        $b = $this->body();
        if (empty($b['name'])) $this->fail('Nama supplier wajib diisi', 400);

        $id = $this->loadModel('Supplier')->create([
            'name'       => sanitizeInput($b['name']),
            'phone'      => sanitizeInput($b['phone'] ?? ''),
            'email'      => sanitizeInput($b['email'] ?? ''),
            'address'    => sanitizeInput($b['address'] ?? ''),
            'owner_id'   => $ownerId,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $this->send(['id' => $id], 'Supplier ditambahkan', 201);
    }

    public function supplierUpdate($id): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $this->only($user, ['admin', 'manager']);
        $ownerId = $this->getOwnerScope($user);

        if (!$this->ownedBy('suppliers', (int)$id, $ownerId))
            $this->fail('Supplier tidak ditemukan', 404);

        $b = $this->body();
        $data = [];
        foreach (['name', 'phone', 'email', 'address'] as $f)
            if (isset($b[$f])) $data[$f] = sanitizeInput($b[$f]);
        if ($data) $this->loadModel('Supplier')->update((int)$id, $data);
        $this->send(null, 'Supplier diupdate');
    }

    public function supplierDelete($id): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $this->only($user, ['admin']);
        $ownerId = $this->getOwnerScope($user);

        if (!$this->ownedBy('suppliers', (int)$id, $ownerId))
            $this->fail('Supplier tidak ditemukan', 404);

        $this->loadModel('Supplier')->delete((int)$id);
        $this->send(null, 'Supplier dihapus');
    }

    // =========================================================
    // CUSTOMERS — MULTI-TENANT
    // =========================================================

    public function customers(): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $ownerId = $this->getOwnerScope($user);

        $stmt = db()->prepare(
            "SELECT * FROM customers WHERE owner_id = ? ORDER BY name ASC"
        );
        $stmt->execute([$ownerId]);
        $this->send($stmt->fetchAll());
    }

    public function customerDetail($id): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $ownerId = $this->getOwnerScope($user);

        $stmt = db()->prepare("SELECT * FROM customers WHERE id = ? AND owner_id = ? LIMIT 1");
        $stmt->execute([(int)$id, $ownerId]);
        $c = $stmt->fetch();
        if (!$c) $this->fail('Customer tidak ditemukan', 404);
        $this->send($c);
    }

    public function customerCreate(): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $ownerId = $this->getOwnerScope($user);

        $b = $this->body();
        if (empty($b['name'])) $this->fail('Nama customer wajib diisi', 400);

        $id = $this->loadModel('Customer')->create([
            'name'       => sanitizeInput($b['name']),
            'phone'      => sanitizeInput($b['phone'] ?? ''),
            'email'      => sanitizeInput($b['email'] ?? ''),
            'address'    => sanitizeInput($b['address'] ?? ''),
            'owner_id'   => $ownerId,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
        $this->send(['id' => $id], 'Customer ditambahkan', 201);
    }

    public function customerUpdate($id): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $ownerId = $this->getOwnerScope($user);

        if (!$this->ownedBy('customers', (int)$id, $ownerId))
            $this->fail('Customer tidak ditemukan', 404);

        $b = $this->body();
        $data = [];
        foreach (['name', 'phone', 'email', 'address'] as $f)
            if (isset($b[$f])) $data[$f] = sanitizeInput($b[$f]);
        if ($data) $this->loadModel('Customer')->update((int)$id, $data);
        $this->send(null, 'Customer diupdate');
    }

    public function customerDelete($id): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $this->only($user, ['admin', 'manager']);
        $ownerId = $this->getOwnerScope($user);

        if (!$this->ownedBy('customers', (int)$id, $ownerId))
            $this->fail('Customer tidak ditemukan', 404);

        $this->loadModel('Customer')->delete((int)$id);
        $this->send(null, 'Customer dihapus');
    }

    // =========================================================
    // TRANSACTIONS — MULTI-TENANT
    // =========================================================

    public function transactions($id = null): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $ownerId = $this->getOwnerScope($user);
        $tm      = $this->loadModel('Transaction');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $b     = json_decode(file_get_contents('php://input'), true) ?? [];
            $items = $b['items'] ?? [];
            if (empty($items)) $this->fail('Items transaksi kosong', 400);

            $pm = isset($b['payment_method']) && $b['payment_method'] !== '' && $b['payment_method'] !== null
                ? strtolower(trim(sanitizeInput($b['payment_method'])))
                : 'cash';

            $inv  = $tm->generateInvoiceNumber();
            $data = [
                'invoice_number'   => $inv,
                'user_id'          => $user['id'],
                'owner_id'         => $ownerId,   // ← KUNCI
                'customer_id'      => intval($b['customer_id'] ?? 0) ?: null,
                'subtotal'         => floatval($b['subtotal'] ?? 0),
                'discount'         => floatval($b['discount'] ?? 0),
                'total'            => floatval($b['total'] ?? 0),
                'payment_amount'   => floatval($b['payment_amount'] ?? 0),
                'change_amount'    => floatval($b['change_amount'] ?? 0),
                'payment_method'   => $pm,
                'notes'            => sanitizeInput($b['notes'] ?? ''),
                'transaction_date' => date('Y-m-d H:i:s'),
                'created_at'       => date('Y-m-d H:i:s'),
                'updated_at'       => date('Y-m-d H:i:s'),
            ];

            $details = [];
            foreach ($items as $item) {
                $details[] = [
                    'product_id'   => intval($item['product_id']),
                    'product_name' => sanitizeInput($item['product_name'] ?? ''),
                    'quantity'     => intval($item['quantity']),
                    'price'        => floatval($item['price']),
                    'subtotal'     => floatval($item['subtotal']),
                ];
            }
            $trxId = $tm->createWithDetails($data, $details);

            $this->send([
                'transaction_id' => $trxId,
                'invoice_number' => $inv,
            ], 'Transaksi berhasil', 201);
        }

        if ($id) {
            // Pastikan transaksi milik owner yang benar
            $stmt = db()->prepare(
                "SELECT t.*, u.name as cashier_name, c.name as customer_name
                 FROM transactions t
                 LEFT JOIN users u ON u.id = t.user_id
                 LEFT JOIN customers c ON c.id = t.customer_id
                 WHERE t.id = ? AND t.owner_id = ? LIMIT 1"
            );
            $stmt->execute([(int)$id, $ownerId]);
            $trx = $stmt->fetch();
            if (!$trx) $this->fail('Transaksi tidak ditemukan', 404);
            $trx['payment_method'] = $this->normalizePayment($trx['payment_method'] ?? null);
            $trx['items']          = $tm->getDetails((int)$id);
            $this->send($trx);
        }

        // List transaksi per periode — hanya milik owner ini
        $s    = $_GET['start_date'] ?? date('Y-m-d');
        $e    = $_GET['end_date']   ?? date('Y-m-d');
        $rows = $this->getTransactionsByOwner($ownerId, $s, $e);
        $rows = array_map(function ($r) {
            $r['payment_method'] = $this->normalizePayment($r['payment_method'] ?? null);
            return $r;
        }, $rows);
        $this->send($rows);
    }

    /** Query transaksi per owner + rentang tanggal */
    private function getTransactionsByOwner(int $ownerId, string $start, string $end): array
    {
        $stmt = db()->prepare(
            "SELECT t.*, u.name as cashier_name, c.name as customer_name
             FROM transactions t
             LEFT JOIN users u ON u.id = t.user_id
             LEFT JOIN customers c ON c.id = t.customer_id
             WHERE t.owner_id = ?
               AND DATE(t.transaction_date) BETWEEN ? AND ?
             ORDER BY t.transaction_date DESC"
        );
        $stmt->execute([$ownerId, $start, $end]);
        return $stmt->fetchAll();
    }

    // =========================================================
    // STOCK — MULTI-TENANT
    // =========================================================

    public function stock($action = 'low'): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $ownerId = $this->getOwnerScope($user);

        if ($action === 'low') {
            $stmt = db()->prepare(
                "SELECT p.*, c.name as category_name
                 FROM products p
                 LEFT JOIN categories c ON c.id = p.category_id
                 WHERE p.owner_id = ? AND p.is_active = 1 AND p.stock <= p.min_stock
                 ORDER BY p.stock ASC LIMIT 50"
            );
            $stmt->execute([$ownerId]);
            $this->send($stmt->fetchAll());
        }

        if ($action === 'in' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->only($user, ['admin', 'manager']);
            $b   = $this->body();
            $pid = intval($b['product_id'] ?? 0);
            $qty = intval($b['quantity'] ?? 0);
            if (!$pid || !$qty) $this->fail('product_id dan quantity wajib diisi', 400);

            // Validasi produk milik owner ini
            if (!$this->productByOwner($pid, $ownerId))
                $this->fail('Produk tidak ditemukan', 404);

            $this->loadModel('StockIn')->create([
                'product_id'  => $pid,
                'supplier_id' => intval($b['supplier_id'] ?? 0) ?: null,
                'quantity'    => $qty,
                'unit_cost'   => floatval($b['unit_cost'] ?? 0),
                'total_cost'  => $qty * floatval($b['unit_cost'] ?? 0),
                'notes'       => sanitizeInput($b['notes'] ?? ''),
                'created_by'  => $user['id'],
                'created_at'  => date('Y-m-d H:i:s'),
            ]);
            $this->loadModel('Product')->updateStock($pid, $qty);
            $this->send(null, "Stok ditambahkan +{$qty}", 201);
        }

        $this->fail('Endpoint stok tidak valid', 404);
    }

    // =========================================================
    // DASHBOARD — MULTI-TENANT
    // =========================================================

    public function dashboard(): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $ownerId = $this->getOwnerScope($user);

        $today = date('Y-m-d');
        $ms    = date('Y-m-01');

        // Transaksi hari ini milik owner ini
        $trx = $this->getTransactionsByOwner($ownerId, $today, $today);

        // Profit bulan ini
        $profitSummary = $this->getProfitSummaryByOwner($ownerId, $ms, $today);

        // Produk stok rendah milik owner ini
        $lowStockStmt = db()->prepare(
            "SELECT p.*, c.name as category_name
             FROM products p LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.owner_id = ? AND p.is_active = 1 AND p.stock <= p.min_stock
             ORDER BY p.stock ASC LIMIT 20"
        );
        $lowStockStmt->execute([$ownerId]);
        $lowStock = $lowStockStmt->fetchAll();

        // Produk terlaris milik owner ini
        $topProdsStmt = db()->prepare(
            "SELECT p.name, SUM(td.quantity) as total_qty, SUM(td.subtotal) as total_revenue
             FROM transaction_details td
             JOIN transactions t ON t.id = td.transaction_id
             JOIN products p ON p.id = td.product_id
             WHERE t.owner_id = ? AND DATE(t.transaction_date) BETWEEN ? AND ?
             GROUP BY td.product_id, p.name
             ORDER BY total_qty DESC LIMIT 5"
        );
        $topProdsStmt->execute([$ownerId, $ms, $today]);
        $topProducts = $topProdsStmt->fetchAll();

        $this->send([
            'today'      => [
                'revenue'      => array_sum(array_column($trx, 'total')),
                'transactions' => count($trx),
            ],
            'this_month' => ['profit_summary' => $profitSummary],
            'low_stock'  => $lowStock,
            'top_products' => $topProducts,
        ]);
    }

    // =========================================================
    // REPORTS — MULTI-TENANT
    // =========================================================

    public function reports($type = 'summary'): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $this->only($user, ['admin', 'manager']);
        $ownerId = $this->getOwnerScope($user);

        $s = $_GET['start_date'] ?? date('Y-m-d');
        $e = $_GET['end_date']   ?? date('Y-m-d');

        switch ($type) {
            case 'summary':
                $trx = $this->getTransactionsByOwner($ownerId, date('Y-m-d'), date('Y-m-d'));
                $lowStmt = db()->prepare(
                    "SELECT COUNT(*) as cnt FROM products WHERE owner_id = ? AND is_active = 1 AND stock <= min_stock"
                );
                $lowStmt->execute([$ownerId]);
                $this->send([
                    'date'               => date('Y-m-d'),
                    'total_revenue'      => array_sum(array_column($trx, 'total')),
                    'total_transactions' => count($trx),
                    'low_stock_count'    => (int)$lowStmt->fetch()['cnt'],
                ]);
                break;

            case 'sales':
                $trx = $this->getTransactionsByOwner($ownerId, $s, $e);
                $this->send([
                    'transactions' => $trx,
                    'total'        => array_sum(array_column($trx, 'total')),
                    'count'        => count($trx),
                    'start_date'   => $s,
                    'end_date'     => $e,
                ]);
                break;

            case 'profit':
                $rawSum   = $this->getProfitSummaryByOwner($ownerId, $s, $e);
                $rawDaily = $this->getProfitByDateByOwner($ownerId, $s, $e);
                $rawProd  = $this->getProfitByProductByOwner($ownerId, $s, $e);

                $summary = [
                    'total_revenue'      => floatval($rawSum['total_pendapatan'] ?? 0),
                    'total_cost'         => floatval($rawSum['total_hpp']        ?? 0),
                    'total_profit'       => floatval($rawSum['laba_kotor']       ?? 0),
                    'total_discount'     => floatval($rawSum['total_diskon']     ?? 0),
                    'total_transaksi'    => intval($rawSum['jumlah_transaksi']   ?? 0),
                    'total_item_terjual' => intval($rawSum['total_item_terjual'] ?? 0),
                ];
                $daily = array_map(fn($d) => [
                    'date'    => $d['tanggal']          ?? '-',
                    'revenue' => floatval($d['total_pendapatan'] ?? 0),
                    'cost'    => floatval($d['total_hpp']        ?? 0),
                    'profit'  => floatval($d['laba_kotor']       ?? 0),
                    'trx'     => intval($d['jumlah_transaksi']   ?? 0),
                ], $rawDaily);
                $byProduct = array_map(fn($p) => [
                    'product_name' => $p['product_name'] ?? '-',
                    'unit'         => $p['unit']         ?? '',
                    'total_qty'    => intval($p['qty_terjual'] ?? 0),
                    'revenue'      => floatval($p['pendapatan'] ?? 0),
                    'cost'         => floatval($p['hpp']        ?? 0),
                    'profit'       => floatval($p['laba']       ?? 0),
                ], $rawProd);
                $this->send(['summary' => $summary, 'daily' => $daily, 'by_product' => $byProduct]);
                break;

            case 'top_products':
                $limit = intval($_GET['limit'] ?? 20);
                $stmt  = db()->prepare(
                    "SELECT p.name, p.unit, SUM(td.quantity) as total_qty, SUM(td.subtotal) as total_revenue
                     FROM transaction_details td
                     JOIN transactions t ON t.id = td.transaction_id
                     JOIN products p ON p.id = td.product_id
                     WHERE t.owner_id = ? AND DATE(t.transaction_date) BETWEEN ? AND ?
                     GROUP BY td.product_id, p.name, p.unit
                     ORDER BY total_qty DESC LIMIT ?"
                );
                $stmt->execute([$ownerId, $s, $e, $limit]);
                $this->send($stmt->fetchAll());
                break;

            case 'sales_by_supplier':
                $this->send($this->getSalesBySupplierByOwner($ownerId, $s, $e));
                break;

            case 'analytics':
                $summary     = $this->getProfitSummaryByOwner($ownerId, $s, $e);
                $dailySales  = $this->getDailySalesByOwner($ownerId, $s, $e);
                $topProducts = $this->getTopProductsByOwner($ownerId, $s, $e, 10);
                $byCategory  = $this->getSalesByCategoryByOwner($ownerId, $s, $e);
                $byPayment   = $this->getSalesByPaymentByOwner($ownerId, $s, $e);
                $hourly      = $this->getHourlyPatternByOwner($ownerId, $s, $e);

                // Merge null/unknown payment → qris
                $mergedPayment = [];
                foreach ($byPayment as $r) {
                    $key = $this->normalizePayment($r['payment_method'] ?? null) ?? 'qris';
                    if (isset($mergedPayment[$key])) {
                        $mergedPayment[$key]['jumlah']     += intval($r['jumlah']);
                        $mergedPayment[$key]['total_nilai'] += floatval($r['total_nilai']);
                    } else {
                        $mergedPayment[$key] = [
                            'payment_method' => $key,
                            'jumlah'         => intval($r['jumlah']),
                            'total_nilai'    => floatval($r['total_nilai']),
                        ];
                    }
                }
                usort($mergedPayment, fn($a, $b) => $b['total_nilai'] <=> $a['total_nilai']);

                $totalRev = floatval($summary['total_pendapatan'] ?? 0);
                $totalTrx = intval($summary['jumlah_transaksi'] ?? 0);

                $this->send([
                    'summary' => [
                        'total_revenue'      => $totalRev,
                        'total_profit'       => floatval($summary['laba_kotor'] ?? 0),
                        'avg_transaction'    => $totalTrx > 0 ? round($totalRev / $totalTrx) : 0,
                        'total_transaksi'    => $totalTrx,
                        'total_item_terjual' => intval($summary['total_item_terjual'] ?? 0),
                        'total_hpp'          => floatval($summary['total_hpp'] ?? 0),
                        'total_diskon'       => floatval($summary['total_diskon'] ?? 0),
                    ],
                    'daily_sales'    => $dailySales,
                    'top_products'   => $topProducts,
                    'by_category'    => $byCategory,
                    'by_payment'     => array_values($mergedPayment),
                    'hourly_pattern' => $hourly,
                    'period'         => ['start_date' => $s, 'end_date' => $e],
                ]);
                break;

            default:
                $this->fail('Tipe laporan tidak dikenal', 404);
        }
    }

    // ── Query helpers untuk reports multi-tenant ─────────────

    private function getProfitSummaryByOwner(int $ownerId, string $s, string $e): array
    {
        $stmt = db()->prepare(
            "SELECT
               COALESCE(SUM(t.total), 0) as total_pendapatan,
               COALESCE(SUM(t.discount), 0) as total_diskon,
               COALESCE(SUM(td.quantity * p.purchase_price), 0) as total_hpp,
               COALESCE(SUM(t.total) - SUM(td.quantity * p.purchase_price), 0) as laba_kotor,
               COUNT(DISTINCT t.id) as jumlah_transaksi,
               COALESCE(SUM(td.quantity), 0) as total_item_terjual
             FROM transactions t
             LEFT JOIN transaction_details td ON td.transaction_id = t.id
             LEFT JOIN products p ON p.id = td.product_id
             WHERE t.owner_id = ? AND DATE(t.transaction_date) BETWEEN ? AND ?"
        );
        $stmt->execute([$ownerId, $s, $e]);
        return $stmt->fetch() ?: [];
    }

    private function getProfitByDateByOwner(int $ownerId, string $s, string $e): array
    {
        $stmt = db()->prepare(
            "SELECT
               DATE(t.transaction_date) as tanggal,
               COALESCE(SUM(t.total), 0) as total_pendapatan,
               COALESCE(SUM(td.quantity * p.purchase_price), 0) as total_hpp,
               COALESCE(SUM(t.total) - SUM(td.quantity * p.purchase_price), 0) as laba_kotor,
               COUNT(DISTINCT t.id) as jumlah_transaksi
             FROM transactions t
             LEFT JOIN transaction_details td ON td.transaction_id = t.id
             LEFT JOIN products p ON p.id = td.product_id
             WHERE t.owner_id = ? AND DATE(t.transaction_date) BETWEEN ? AND ?
             GROUP BY DATE(t.transaction_date) ORDER BY tanggal ASC"
        );
        $stmt->execute([$ownerId, $s, $e]);
        return $stmt->fetchAll();
    }

    private function getProfitByProductByOwner(int $ownerId, string $s, string $e): array
    {
        $stmt = db()->prepare(
            "SELECT
               p.name as product_name, p.unit,
               SUM(td.quantity) as qty_terjual,
               SUM(td.subtotal) as pendapatan,
               SUM(td.quantity * p.purchase_price) as hpp,
               SUM(td.subtotal - td.quantity * p.purchase_price) as laba
             FROM transaction_details td
             JOIN transactions t ON t.id = td.transaction_id
             JOIN products p ON p.id = td.product_id
             WHERE t.owner_id = ? AND DATE(t.transaction_date) BETWEEN ? AND ?
             GROUP BY td.product_id, p.name, p.unit
             ORDER BY laba DESC LIMIT 50"
        );
        $stmt->execute([$ownerId, $s, $e]);
        return $stmt->fetchAll();
    }

    private function getDailySalesByOwner(int $ownerId, string $s, string $e): array
    {
        $stmt = db()->prepare(
            "SELECT
               DATE(t.transaction_date) as tanggal,
               COUNT(t.id) as jumlah_transaksi,
               COALESCE(SUM(t.total), 0) as total_penjualan
             FROM transactions t
             WHERE t.owner_id = ? AND DATE(t.transaction_date) BETWEEN ? AND ?
             GROUP BY DATE(t.transaction_date) ORDER BY tanggal ASC"
        );
        $stmt->execute([$ownerId, $s, $e]);
        return $stmt->fetchAll();
    }

    private function getTopProductsByOwner(int $ownerId, string $s, string $e, int $limit): array
    {
        $stmt = db()->prepare(
            "SELECT p.name as product_name, p.unit,
               SUM(td.quantity) as total_qty,
               SUM(td.subtotal) as total_revenue
             FROM transaction_details td
             JOIN transactions t ON t.id = td.transaction_id
             JOIN products p ON p.id = td.product_id
             WHERE t.owner_id = ? AND DATE(t.transaction_date) BETWEEN ? AND ?
             GROUP BY td.product_id, p.name, p.unit
             ORDER BY total_qty DESC LIMIT ?"
        );
        $stmt->execute([$ownerId, $s, $e, $limit]);
        return $stmt->fetchAll();
    }

    private function getSalesByCategoryByOwner(int $ownerId, string $s, string $e): array
    {
        $stmt = db()->prepare(
            "SELECT COALESCE(c.name, 'Tanpa Kategori') as kategori,
               SUM(td.quantity) as total_qty,
               SUM(td.subtotal) as total_penjualan
             FROM transaction_details td
             JOIN transactions t ON t.id = td.transaction_id
             JOIN products p ON p.id = td.product_id
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE t.owner_id = ? AND DATE(t.transaction_date) BETWEEN ? AND ?
             GROUP BY p.category_id, kategori ORDER BY total_penjualan DESC"
        );
        $stmt->execute([$ownerId, $s, $e]);
        return $stmt->fetchAll();
    }

    private function getSalesByPaymentByOwner(int $ownerId, string $s, string $e): array
    {
        $stmt = db()->prepare(
            "SELECT payment_method,
               COUNT(id) as jumlah,
               SUM(total) as total_nilai
             FROM transactions
             WHERE owner_id = ? AND DATE(transaction_date) BETWEEN ? AND ?
             GROUP BY payment_method"
        );
        $stmt->execute([$ownerId, $s, $e]);
        return $stmt->fetchAll();
    }

    private function getHourlyPatternByOwner(int $ownerId, string $s, string $e): array
    {
        $stmt = db()->prepare(
            "SELECT HOUR(transaction_date) as jam,
               COUNT(id) as jumlah_transaksi,
               SUM(total) as total_penjualan
             FROM transactions
             WHERE owner_id = ? AND DATE(transaction_date) BETWEEN ? AND ?
             GROUP BY HOUR(transaction_date) ORDER BY jam ASC"
        );
        $stmt->execute([$ownerId, $s, $e]);
        return $stmt->fetchAll();
    }

    private function getSalesBySupplierByOwner(int $ownerId, string $s, string $e): array
    {
        $stmt = db()->prepare(
            "SELECT
               COALESCE(sup.name, 'Tanpa Supplier') as supplier_name,
               COUNT(DISTINCT t.id) as total_transaksi,
               SUM(td.quantity) as total_qty,
               SUM(td.subtotal) as total_revenue
             FROM transaction_details td
             JOIN transactions t ON t.id = td.transaction_id
             JOIN products p ON p.id = td.product_id
             LEFT JOIN suppliers sup ON sup.id = p.supplier_id
             WHERE t.owner_id = ? AND DATE(t.transaction_date) BETWEEN ? AND ?
             GROUP BY p.supplier_id, supplier_name ORDER BY total_revenue DESC"
        );
        $stmt->execute([$ownerId, $s, $e]);
        $rows = $stmt->fetchAll();

        // Attach top products per supplier
        foreach ($rows as &$row) {
            $pStmt = db()->prepare(
                "SELECT p.name as product_name, SUM(td.quantity) as total_qty, SUM(td.subtotal) as total_revenue
                 FROM transaction_details td
                 JOIN transactions t ON t.id = td.transaction_id
                 JOIN products p ON p.id = td.product_id
                 LEFT JOIN suppliers sup ON sup.id = p.supplier_id
                 WHERE t.owner_id = ? AND DATE(t.transaction_date) BETWEEN ? AND ?
                   AND COALESCE(sup.name, 'Tanpa Supplier') = ?
                 GROUP BY td.product_id, p.name ORDER BY total_qty DESC LIMIT 5"
            );
            $pStmt->execute([$ownerId, $s, $e, $row['supplier_name']]);
            $row['products'] = $pStmt->fetchAll();
        }
        return $rows;
    }

    // =========================================================
    // RECEIPT DATA — MULTI-TENANT
    // =========================================================

    public function receiptData($id): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $ownerId = $this->getOwnerScope($user);

        if (!$id) $this->fail('ID transaksi diperlukan', 400);

        // Ambil transaksi — pastikan milik owner ini
        $stmt = db()->prepare(
            "SELECT t.*, u.name as cashier_name, c.name as customer_name
             FROM transactions t
             LEFT JOIN users u ON u.id = t.user_id
             LEFT JOIN customers c ON c.id = t.customer_id
             WHERE t.id = ? AND t.owner_id = ? LIMIT 1"
        );
        $stmt->execute([(int)$id, $ownerId]);
        $trx = $stmt->fetch();
        if (!$trx) $this->fail('Transaksi tidak ditemukan', 404);

        $items = $this->loadModel('Transaction')->getDetails((int)$id);

        // Ambil receipt settings milik owner ini
        $rs = $this->getReceiptSettingsByOwner($ownerId);

        $this->send([
            'transaction'  => $trx,
            'items'        => $items,
            'store'        => [
                'store_name'    => $rs['store_name']    ?? 'KasirPOS',
                'store_address' => $rs['store_address'] ?? '',
                'store_phone'   => $rs['store_phone']   ?? '',
                'footer'        => $rs['footer_text']   ?? 'Terima kasih!',
            ],
            'total_items'  => count($items),
        ]);
    }

    // =========================================================
    // RECEIPT SETTINGS — MULTI-TENANT
    // =========================================================

    public function receiptSettings(): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $ownerId = $this->getOwnerScope($user);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->only($user, ['admin']);
            $b       = $this->body();
            $allowed = [
                'store_name',
                'store_address',
                'store_phone',
                'store_email',
                'store_website',
                'header_text',
                'footer_text',
                'show_tax',
                'show_discount',
                'paper_width',
                'font_size',
                'template'
            ];
            $data    = ['owner_id' => $ownerId, 'updated_at' => date('Y-m-d H:i:s')];
            foreach ($allowed as $key)
                if (isset($b[$key])) $data[$key] = sanitizeInput((string)$b[$key]);

            try {
                $exists = db()->prepare("SELECT id FROM receipt_settings WHERE owner_id = ? LIMIT 1");
                $exists->execute([$ownerId]);
                if ($exists->fetch()) {
                    $sets = implode(',', array_map(fn($k) => "`$k`=?", array_keys($data)));
                    $stmt = db()->prepare("UPDATE receipt_settings SET $sets WHERE owner_id = ?");
                    $stmt->execute([...array_values($data), $ownerId]);
                } else {
                    $data['created_at'] = date('Y-m-d H:i:s');
                    $cols = implode(',', array_map(fn($k) => "`$k`", array_keys($data)));
                    $vals = implode(',', array_fill(0, count($data), '?'));
                    db()->prepare("INSERT INTO receipt_settings ($cols) VALUES ($vals)")
                        ->execute(array_values($data));
                }
                $this->send(null, 'Pengaturan struk disimpan');
            } catch (\Throwable $e) {
                $this->fail('Gagal simpan: ' . $e->getMessage(), 500);
            }
        }

        // GET
        $s = $this->getReceiptSettingsByOwner($ownerId);
        $this->send($s);
    }

    private function getReceiptSettingsByOwner(int $ownerId): array
    {
        try {
            $stmt = db()->prepare("SELECT * FROM receipt_settings WHERE owner_id = ? LIMIT 1");
            $stmt->execute([$ownerId]);
            $s = $stmt->fetch();
            return $s ?: [
                'store_name'    => 'TOKO SAYA',
                'store_address' => '',
                'store_phone'   => '',
                'store_email'   => '',
                'footer_text'   => 'Terima kasih!',
                'show_tax'      => 0,
                'show_discount' => 1,
                'paper_width'   => '58mm',
                'font_size'     => 'normal',
                'template'      => 'standard',
            ];
        } catch (\Throwable $e) {
            return ['store_name' => 'TOKO SAYA', 'footer_text' => 'Terima kasih!'];
        }
    }

    // =========================================================
    // PROMOS — MULTI-TENANT
    // =========================================================

    public function promos(): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $ownerId = $this->getOwnerScope($user);

        try {
            $stmt = db()->prepare(
                "SELECT * FROM promos WHERE owner_id = ? AND is_active = 1 ORDER BY created_at DESC"
            );
            $stmt->execute([$ownerId]);
            $this->send($stmt->fetchAll());
        } catch (\Throwable $e) {
            $this->send([]);
        }
    }

    public function promoCreate(): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $this->only($user, ['admin', 'manager']);
        $ownerId = $this->getOwnerScope($user);

        $b = $this->body();
        if (empty($b['name'])) $this->fail('Nama promo wajib diisi', 400);

        $id = $this->loadModel('Promo')->create([
            'name'         => sanitizeInput($b['name']),
            'code'         => sanitizeInput($b['code'] ?? ''),
            'type'         => sanitizeInput($b['type'] ?? 'percent'),
            'value'        => floatval($b['value'] ?? 0),
            'min_purchase' => floatval($b['min_purchase'] ?? 0),
            'max_discount' => floatval($b['max_discount'] ?? 0),
            'start_date'   => $b['start_date'] ?? date('Y-m-d'),
            'end_date'     => $b['end_date']   ?? date('Y-m-d'),
            'is_active'    => intval($b['is_active'] ?? 1),
            'owner_id'     => $ownerId,
            'created_at'   => date('Y-m-d H:i:s'),
        ]);
        $this->send(['id' => $id], 'Promo ditambahkan', 201);
    }

    public function promoUpdate($id): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $this->only($user, ['admin', 'manager']);
        $ownerId = $this->getOwnerScope($user);

        if (!$this->ownedBy('promos', (int)$id, $ownerId))
            $this->fail('Promo tidak ditemukan', 404);

        $b = $this->body();
        $data = [];
        foreach (['name', 'code', 'type', 'value', 'min_purchase', 'max_discount', 'start_date', 'end_date', 'is_active'] as $f)
            if (isset($b[$f])) $data[$f] = $b[$f];
        if ($data) $this->loadModel('Promo')->update((int)$id, $data);
        $this->send(null, 'Promo diupdate');
    }

    public function promoDelete($id): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $this->only($user, ['admin']);
        $ownerId = $this->getOwnerScope($user);

        if (!$this->ownedBy('promos', (int)$id, $ownerId))
            $this->fail('Promo tidak ditemukan', 404);

        $this->loadModel('Promo')->delete((int)$id);
        $this->send(null, 'Promo dihapus');
    }

    // =========================================================
    // USERS (admin only — legacy, bisa dihapus jika tidak dipakai)
    // =========================================================

    public function users(): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $ownerId = $this->getOwnerScope($user);
        $this->only($user, ['admin', 'manager']);

        // Tampilkan karyawan milik owner ini saja
        $stmt = db()->prepare(
            "SELECT id,name,email,role,phone,is_active,owner_id,created_at
             FROM users WHERE owner_id = ? ORDER BY name ASC"
        );
        $stmt->execute([$ownerId]);
        $this->send($stmt->fetchAll());
    }

    public function userCreate(): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $this->only($user, ['admin', 'manager']);
        $ownerId = $this->getOwnerScope($user);

        $b = $this->body();
        if (empty($b['name']) || empty($b['email']) || empty($b['password']))
            $this->fail('Nama, email, password wajib diisi', 400);
        if ($this->loadModel('User')->first('email', $b['email']))
            $this->fail('Email sudah terdaftar', 409);

        $role = in_array($b['role'] ?? '', ['manager', 'kasir', 'cashier']) ? $b['role'] : 'kasir';
        $id   = $this->loadModel('User')->create([
            'name'       => sanitizeInput($b['name']),
            'email'      => sanitizeInput($b['email']),
            'password'   => password_hash($b['password'], PASSWORD_DEFAULT),
            'role'       => $role,
            'phone'      => sanitizeInput($b['phone'] ?? ''),
            'owner_id'   => $ownerId,
            'is_active'  => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $this->send(['id' => $id], 'User ditambahkan', 201);
    }

    public function userUpdate($id): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $this->only($user, ['admin', 'manager']);
        $ownerId = $this->getOwnerScope($user);

        $target = $this->loadModel('User')->find((int)$id);
        if (!$target || (int)($target['owner_id'] ?? 0) !== $ownerId)
            $this->fail('User tidak ditemukan', 404);

        $b    = $this->body();
        $data = ['updated_at' => date('Y-m-d H:i:s')];
        foreach (['name', 'email', 'phone'] as $f)
            if (isset($b[$f])) $data[$f] = sanitizeInput($b[$f]);
        if (isset($b['is_active'])) $data['is_active'] = intval($b['is_active']);
        if (!empty($b['password']))  $data['password']  = password_hash($b['password'], PASSWORD_DEFAULT);
        $this->loadModel('User')->update((int)$id, $data);
        $this->send(null, 'User diupdate');
    }

    public function userDelete($id): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $this->only($user, ['admin']);
        $ownerId = $this->getOwnerScope($user);

        if ($user['id'] == $id) $this->fail('Tidak bisa hapus akun sendiri', 400);

        $target = $this->loadModel('User')->find((int)$id);
        if (!$target || (int)($target['owner_id'] ?? 0) !== $ownerId)
            $this->fail('User tidak ditemukan', 404);

        $this->loadModel('User')->update((int)$id, ['is_active' => 0, 'updated_at' => date('Y-m-d H:i:s')]);
        $this->send(null, 'User dinonaktifkan');
    }

    // =========================================================
    // EXPORT
    // =========================================================

    public function export($type, $start, $end, $format = 'excel'): void
    {
        $user    = $this->guard();
        $this->ensureOwnerColumns();
        $this->only($user, ['admin', 'manager']);
        $ownerId = $this->getOwnerScope($user);

        switch ($type) {
            case 'sales':
                $trx = $this->getTransactionsByOwner($ownerId, $start, $end);
                $this->send([
                    'type' => 'sales',
                    'format' => $format,
                    'title' => 'Laporan Penjualan',
                    'start_date' => $start,
                    'end_date' => $end,
                    'headers' => ['No', 'Invoice', 'Tanggal', 'Kasir', 'Total', 'Metode'],
                    'rows' => array_map(fn($t, $i) => [
                        $i + 1,
                        $t['invoice_number'],
                        ($t['transaction_date'] ?? ''),
                        $t['cashier_name'] ?? '-',
                        $t['total'],
                        $t['payment_method'] ?? '-'
                    ], $trx, array_keys($trx)),
                ]);
                break;
            case 'profit':
            case 'top-products':
            case 'top_products':
                $this->send(['message' => 'Export tersedia', 'start_date' => $start, 'end_date' => $end]);
                break;
            default:
                $this->fail('Tipe export tidak dikenal', 400);
        }
    }

    // =========================================================
    // PRIVATE HELPERS
    // =========================================================

    private function normalizePayment(?string $m): ?string
    {
        if ($m === null || trim($m) === '' || strtolower(trim($m)) === 'unknown') return null;
        return strtolower(trim($m));
    }

    private function guard(): array
    {
        $h    = getallheaders();
        $auth = $h['Authorization'] ?? $h['authorization'] ?? '';
        if (stripos($auth, 'Bearer ') !== 0)
            $this->fail('Token diperlukan. Silakan login dulu.', 401);
        $token = trim(substr($auth, 7));
        $user  = $this->loadModel('User')->findByApiToken($token);
        if (!$user)
            $this->fail('Token tidak valid atau expired. Login ulang.', 401);
        return $user;
    }

    private function only(array $user, array $roles): void
    {
        if (in_array($user['role'], ['owner', 'admin'])) return;
        if (!in_array($user['role'], $roles))
            $this->fail('Akses ditolak. Role tidak memiliki izin.', 403);
    }

    private function onlyOwner(array $user): void
    {
        if ($user['role'] !== 'owner' && $user['role'] !== 'admin')
            $this->fail('Hanya owner yang dapat mengelola karyawan.', 403);
    }

    private function needMethod(string $m): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== strtoupper($m))
            $this->fail("Gunakan method {$m}", 405);
    }

    private function body(): array
    {
        $d = json_decode(file_get_contents('php://input'), true);
        if (json_last_error() !== JSON_ERROR_NONE) return $_POST ?: [];
        return $d ?? [];
    }

    private function send($data, string $msg = 'OK', int $code = 200): void
    {
        ob_end_clean();
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        echo json_encode(['success' => true, 'message' => $msg, 'data' => $data], JSON_UNESCAPED_UNICODE);
        exit;
    }

    private function fail(string $msg, int $code = 400): void
    {
        ob_end_clean();
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');
        echo json_encode(['success' => false, 'message' => $msg, 'data' => null], JSON_UNESCAPED_UNICODE);
        exit;
    }

    private function formatUser(array $u): array
    {
        return [
            'id'            => (int)$u['id'],
            'name'          => $u['name'],
            'business_name' => $u['business_name'] ?? null,
            'email'         => $u['email'],
            'phone'         => $u['phone'] ?? '',
            'role'          => $u['role'],
            'owner_id'      => isset($u['owner_id']) ? (int)$u['owner_id'] : null,
            'is_active'     => (bool)($u['is_active'] ?? true),
        ];
    }

    /** Alias untuk backward-compat */
    private function ensureOwnerCols(): void
    {
        $this->ensureOwnerColumns();
    }

    private function normalizeBuyingPrice(array $p): array
    {
        if (isset($p['purchase_price']) && !isset($p['buying_price']))
            $p['buying_price'] = $p['purchase_price'];
        return $p;
    }

    private function addPhotoUrl(array $product): array
    {
        if (!empty($product['photo'])) {
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
            if (str_contains($host, 'ngrok')) $scheme = 'https';
            $product['photo_url'] = $scheme . '://' . $host . '/pos-app/public/uploads/products/' . $product['photo'];
        } else {
            $product['photo_url'] = null;
        }
        return $product;
    }

    private function addPhotoUrls(array $products): array
    {
        return array_map([$this, 'addPhotoUrl'], $products);
    }

    /**
     * Cek apakah record di tabel tertentu milik owner ini.
     * Dipakai untuk categories, suppliers, customers, promos.
     */
    private function ownedBy(string $table, int $id, int $ownerId): bool
    {
        $stmt = db()->prepare("SELECT id FROM `$table` WHERE id = ? AND owner_id = ? LIMIT 1");
        $stmt->execute([$id, $ownerId]);
        return (bool)$stmt->fetch();
    }
}
