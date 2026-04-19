<?php
// ============================================================
// app/Models/User.php
// LETAKKAN DI: pos-app/app/Models/User.php
// Menggantikan User.php yang sudah ada
// ============================================================

class User extends Model
{
    protected string $table = 'users';

    // ── Login biasa ──────────────────────────────────────────
    public function authenticate(string $email, string $password): ?array
    {
        $user = $this->first('email', $email);
        if (!$user || !password_verify($password, $user['password'])) return null;
        if (isset($user['is_active']) && !$user['is_active']) return null;
        return $user;
    }

    public function findByUsername(string $username): ?array
    {
        $user = $this->first('email', $username);
        if (!$user) $user = $this->first('name', $username);
        return $user ?: null;
    }

    // ── Google OAuth ─────────────────────────────────────────
    /**
     * Cari user by google_id, atau buat baru jika belum ada.
     * Jika email sudah ada (register biasa), link google_id ke akun itu.
     */
    public function findOrCreateGoogle(array $googleUser): ?array
    {
        $this->ensureGoogleCol();

        $googleId = $googleUser['sub'];
        $email    = $googleUser['email'];
        $name     = $googleUser['name'] ?? $email;
        $picture  = $googleUser['picture'] ?? null;

        // 1. Cari by google_id dulu
        $user = $this->first('google_id', $googleId);
        if ($user) {
            // Update nama & foto jika berubah
            $this->update($user['id'], [
                'name'       => $name,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            return $this->find($user['id']);
        }

        // 2. Cari by email (akun sudah ada, link saja)
        $user = $this->first('email', $email);
        if ($user) {
            if (!$user['is_active']) return null;
            $this->update($user['id'], [
                'google_id'  => $googleId,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            return $this->find($user['id']);
        }

        // 3. Buat akun baru
        $id = $this->create([
            'name'       => $name,
            'email'      => $email,
            'password'   => password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT),
            'role'       => 'kasir',
            'phone'      => '',
            'google_id'  => $googleId,
            'is_active'  => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->find($id);
    }

    // ── Reset Password ───────────────────────────────────────
    public function saveResetToken(int $userId, string $token): void
    {
        $this->ensureResetCols();
        $expiredAt = date('Y-m-d H:i:s', time() + 3600); // 60 menit
        db()->prepare("UPDATE users SET reset_token = ?, reset_token_expired_at = ? WHERE id = ?")
            ->execute([$token, $expiredAt, $userId]);
    }

    public function findByResetToken(string $token): ?array
    {
        $this->ensureResetCols();
        $stmt = db()->prepare(
            "SELECT * FROM users
             WHERE reset_token = ?
               AND reset_token_expired_at > NOW()
               AND is_active = 1
             LIMIT 1"
        );
        $stmt->execute([$token]);
        return $stmt->fetch() ?: null;
    }

    public function clearResetToken(int $userId): void
    {
        $this->ensureResetCols();
        db()->prepare("UPDATE users SET reset_token = NULL, reset_token_expired_at = NULL WHERE id = ?")
            ->execute([$userId]);
    }

    public function updatePassword(int $userId, string $hashedPassword): void
    {
        $this->update($userId, [
            'password'   => $hashedPassword,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    // ── API Token (tidak diubah dari asli) ───────────────────
    public function saveApiToken(int $userId, string $token, string $expiredAt): void
    {
        $this->ensureTokenCols();
        db()->prepare("UPDATE users SET api_token=?, api_token_expired_at=? WHERE id=?")
            ->execute([$token, $expiredAt, $userId]);
    }

    public function revokeApiToken(int $userId): void
    {
        $this->ensureTokenCols();
        db()->prepare("UPDATE users SET api_token=NULL, api_token_expired_at=NULL WHERE id=?")
            ->execute([$userId]);
    }

    public function findByApiToken(string $token): ?array
    {
        $this->ensureTokenCols();
        $stmt = db()->prepare(
            "SELECT id,name,email,role,phone,is_active FROM users
             WHERE api_token=? AND api_token_expired_at>NOW() AND is_active=1 LIMIT 1"
        );
        $stmt->execute([$token]);
        return $stmt->fetch() ?: null;
    }

    // ── Auto-migrate kolom (safe, tidak drop apapun) ─────────
    private function ensureGoogleCol(): void
    {
        static $done = false;
        if ($done) return;
        $done = true;
        try {
            if (!db()->query("SHOW COLUMNS FROM users LIKE 'google_id'")->fetch())
                db()->exec("ALTER TABLE users ADD COLUMN google_id VARCHAR(255) NULL DEFAULT NULL AFTER phone");
        } catch (\Exception $e) {
        }
    }

    private function ensureResetCols(): void
    {
        static $done = false;
        if ($done) return;
        $done = true;
        try {
            $pdo = db();
            if (!$pdo->query("SHOW COLUMNS FROM users LIKE 'reset_token'")->fetch())
                $pdo->exec("ALTER TABLE users ADD COLUMN reset_token VARCHAR(255) NULL DEFAULT NULL");
            if (!$pdo->query("SHOW COLUMNS FROM users LIKE 'reset_token_expired_at'")->fetch())
                $pdo->exec("ALTER TABLE users ADD COLUMN reset_token_expired_at DATETIME NULL DEFAULT NULL");
        } catch (\Exception $e) {
        }
    }

    private function ensureTokenCols(): void
    {
        static $done = false;
        if ($done) return;
        $done = true;
        try {
            $pdo = db();
            if (!$pdo->query("SHOW COLUMNS FROM users LIKE 'api_token'")->fetch())
                $pdo->exec("ALTER TABLE users ADD COLUMN api_token VARCHAR(255) NULL DEFAULT NULL");
            if (!$pdo->query("SHOW COLUMNS FROM users LIKE 'api_token_expired_at'")->fetch())
                $pdo->exec("ALTER TABLE users ADD COLUMN api_token_expired_at DATETIME NULL DEFAULT NULL");
        } catch (\Exception $e) {
        }
    }
}
