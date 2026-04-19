<?php
// ============================================================
// app/Controllers/AuthController.php
// LETAKKAN DI: pos-app/app/Controllers/AuthController.php
// Menggantikan AuthController.php yang sudah ada
// ============================================================

require_once 'core/Controller.php';

class AuthController extends Controller
{
    // ════════════════════════════════════════════════════════
    // LOGIN BIASA
    // ════════════════════════════════════════════════════════
    public function login()
    {
        if (isLoggedIn()) $this->redirectByRole();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $email    = sanitizeInput($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                flashMessage('error', 'Email dan password wajib diisi!');
                setOld(['email' => $email]);
                redirect('auth/login');
            }

            $userModel = $this->loadModel('User');
            $user      = $userModel->authenticate($email, $password);

            if ($user) {
                $this->startUserSession($user);
                logActivity('login', 'auth', 'Login biasa dari IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
                flashMessage('success', 'Selamat datang, ' . htmlspecialchars($user['name']) . '!');
                $this->redirectByRole();
            } else {
                flashMessage('error', 'Email atau password salah!');
                setOld(['email' => $_POST['email'] ?? '']);
                redirect('auth/login');
            }
        }

        view('v_login');
    }

    // ════════════════════════════════════════════════════════
    // REGISTER
    // ════════════════════════════════════════════════════════
    public function register()
    {
        if (isLoggedIn()) $this->redirectByRole();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $name    = sanitizeInput($_POST['name'] ?? '');
            $email   = sanitizeInput($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm  = $_POST['confirm_password'] ?? '';
            $phone    = sanitizeInput($_POST['phone'] ?? '');

            if (empty($name) || empty($email) || empty($password)) {
                flashMessage('error', 'Nama, email, dan password wajib diisi!');
                setOld(['name' => $name, 'email' => $email, 'phone' => $phone]);
                redirect('auth/register');
            }

            if (strlen($password) < 6) {
                flashMessage('error', 'Password minimal 6 karakter!');
                setOld(['name' => $name, 'email' => $email, 'phone' => $phone]);
                redirect('auth/register');
            }

            if ($password !== $confirm) {
                flashMessage('error', 'Konfirmasi password tidak cocok!');
                setOld(['name' => $name, 'email' => $email, 'phone' => $phone]);
                redirect('auth/register');
            }

            $userModel = $this->loadModel('User');

            if ($userModel->first('email', $email)) {
                flashMessage('error', 'Email sudah terdaftar! Silakan gunakan email lain.');
                setOld(['name' => $name, 'email' => $email, 'phone' => $phone]);
                redirect('auth/register');
            }

            $userModel->create([
                'name'       => $name,
                'email'      => $email,
                'password'   => password_hash($password, PASSWORD_DEFAULT),
                'role'       => 'kasir',
                'phone'      => $phone,
                'is_active'  => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            flashMessage('success', 'Registrasi berhasil! Silakan login.');
            redirect('auth/login');
        }

        view('v_register');
    }

    // ════════════════════════════════════════════════════════
    // GOOGLE OAUTH — Step 1: Redirect ke Google
    // ════════════════════════════════════════════════════════
    public function googleRedirect()
    {
        if (isLoggedIn()) $this->redirectByRole();

        require_once APP_PATH . 'Helpers/GoogleOAuth.php';
        $google = new GoogleOAuth();
        redirect($google->getAuthUrl());
    }

    // ════════════════════════════════════════════════════════
    // GOOGLE OAUTH — Step 2: Callback dari Google
    // URL: auth/google-callback
    // ════════════════════════════════════════════════════════
    public function googleCallback()
    {
        if (isLoggedIn()) $this->redirectByRole();

        // Cek error dari Google
        if (isset($_GET['error'])) {
            flashMessage('error', 'Login Google dibatalkan.');
            redirect('auth/login');
        }

        $code  = $_GET['code']  ?? '';
        $state = $_GET['state'] ?? '';

        if (empty($code)) {
            flashMessage('error', 'Kode otorisasi tidak ditemukan.');
            redirect('auth/login');
        }

        require_once APP_PATH . 'Helpers/GoogleOAuth.php';
        $google = new GoogleOAuth();

        // Verifikasi state (anti-CSRF)
        if (!$google->verifyState($state)) {
            flashMessage('error', 'Request tidak valid. Silakan coba lagi.');
            redirect('auth/login');
        }

        // Tukar code → access token
        $tokenData = $google->getAccessToken($code);
        if (!$tokenData || empty($tokenData['access_token'])) {
            flashMessage('error', 'Gagal mendapatkan token Google. Silakan coba lagi.');
            redirect('auth/login');
        }

        // Ambil data user dari Google
        $googleUser = $google->getUserInfo($tokenData['access_token']);
        if (!$googleUser || empty($googleUser['email'])) {
            flashMessage('error', 'Gagal mendapatkan data akun Google.');
            redirect('auth/login');
        }

        // Cek email terverifikasi
        if (empty($googleUser['email_verified'])) {
            flashMessage('error', 'Email Google Anda belum terverifikasi.');
            redirect('auth/login');
        }

        // Cari atau buat user
        $userModel = $this->loadModel('User');
        $user      = $userModel->findOrCreateGoogle($googleUser);

        if (!$user) {
            flashMessage('error', 'Akun Anda tidak aktif. Hubungi administrator.');
            redirect('auth/login');
        }

        // Login
        $this->startUserSession($user);
        logActivity('login', 'auth', 'Login via Google dari IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
        flashMessage('success', 'Selamat datang, ' . htmlspecialchars($user['name']) . '!');
        $this->redirectByRole();
    }

    // ════════════════════════════════════════════════════════
    // FORGOT PASSWORD — Step 1: Form input email
    // URL: auth/forgot-password
    // ════════════════════════════════════════════════════════
    public function forgotPassword()
    {
        if (isLoggedIn()) $this->redirectByRole();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $email = sanitizeInput($_POST['email'] ?? '');

            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                flashMessage('error', 'Masukkan alamat email yang valid!');
                redirect('auth/forgot-password');
            }

            $userModel = $this->loadModel('User');
            $user      = $userModel->first('email', $email);

            // Selalu tampilkan pesan sukses meskipun email tidak ada
            // (mencegah email enumeration attack)
            if ($user && $user['is_active']) {
                $token     = bin2hex(random_bytes(32));
                $resetLink = url('auth/reset-password/' . $token);

                $userModel->saveResetToken($user['id'], $token);

                // Kirim email
                require_once APP_PATH . 'Helpers/MailHelper.php';
                $sent = MailHelper::sendResetPassword($user['email'], $user['name'], $resetLink);

                if (!$sent) {
                    // Fallback: tampilkan link langsung (dev mode)
                    flashMessage('error', 'Gagal kirim email. Gunakan link ini: <a href="' . $resetLink . '" style="color:#1d4ed8;word-break:break-all">' . $resetLink . '</a>');
                    redirect('auth/forgot-password');
                }
            }

            // Pesan generik
            flashMessage('success', 'Jika email terdaftar, link reset password telah dikirim. Cek inbox (dan folder spam) Anda.');
            redirect('auth/forgot-password');
        }

        view('v_forgot_password');
    }

    // ════════════════════════════════════════════════════════
    // RESET PASSWORD — Step 2: Form password baru
    // URL: auth/reset-password/{token}
    // ════════════════════════════════════════════════════════
    public function resetPassword($token = '')
    {
        if (isLoggedIn()) $this->redirectByRole();

        if (empty($token)) {
            flashMessage('error', 'Token tidak valid.');
            redirect('auth/forgot-password');
        }

        $userModel = $this->loadModel('User');
        $user      = $userModel->findByResetToken($token);

        if (!$user) {
            flashMessage('error', 'Link reset password tidak valid atau sudah kadaluarsa. Silakan minta link baru.');
            redirect('auth/forgot-password');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->validateCsrf();

            $password = $_POST['password'] ?? '';
            $confirm  = $_POST['confirm_password'] ?? '';

            if (strlen($password) < 6) {
                flashMessage('error', 'Password minimal 6 karakter!');
                redirect('auth/reset-password/' . $token);
            }

            if ($password !== $confirm) {
                flashMessage('error', 'Konfirmasi password tidak cocok!');
                redirect('auth/reset-password/' . $token);
            }

            // Simpan password baru & hapus token
            $userModel->updatePassword($user['id'], password_hash($password, PASSWORD_DEFAULT));
            $userModel->clearResetToken($user['id']);

            logActivity('reset_password', 'auth', 'Reset password dari IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
            flashMessage('success', 'Password berhasil diubah! Silakan login dengan password baru.');
            redirect('auth/login');
        }

        // Pass token ke view
        view('v_reset_password', ['token' => $token, 'user' => $user]);
    }

    // ════════════════════════════════════════════════════════
    // LOGOUT
    // ════════════════════════════════════════════════════════
    public function logout()
    {
        if (isLoggedIn()) {
            logActivity('logout', 'auth', 'Logout dari IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
        redirect('auth/login');
    }

    // ════════════════════════════════════════════════════════
    // PRIVATE HELPERS
    // ════════════════════════════════════════════════════════
    private function startUserSession(array $user): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_name']  = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role']  = $user['role'];
        clearOld();
    }
}
