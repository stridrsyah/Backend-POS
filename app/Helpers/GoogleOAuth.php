<?php
// ============================================================
// app/Helpers/GoogleOAuth.php
// Tanpa Composer — pakai cURL (dengan fallback file_get_contents)
// LETAKKAN DI: pos-app/app/Helpers/GoogleOAuth.php
// ============================================================

class GoogleOAuth
{
    private string $clientId;
    private string $clientSecret;
    private string $redirectUri;

    public function __construct()
    {
        if (!defined('GOOGLE_CLIENT_ID')) {
            require_once ROOT_PATH . 'config/google.php';
        }
        $this->clientId     = GOOGLE_CLIENT_ID;
        $this->clientSecret = GOOGLE_CLIENT_SECRET;
        $this->redirectUri  = GOOGLE_REDIRECT_URI;
    }

    // ── 1. Buat URL redirect ke Google ──────────────────────
    public function getAuthUrl(): string
    {
        $state = bin2hex(random_bytes(16));
        $_SESSION['google_oauth_state'] = $state;

        $params = http_build_query([
            'client_id'     => $this->clientId,
            'redirect_uri'  => $this->redirectUri,
            'response_type' => 'code',
            'scope'         => GOOGLE_SCOPES,
            'access_type'   => 'online',
            'state'         => $state,
            'prompt'        => 'select_account',
        ]);

        return 'https://accounts.google.com/o/oauth2/v2/auth?' . $params;
    }

    // ── 2. Tukar code → access token ────────────────────────
    public function getAccessToken(string $code): ?array
    {
        $postData = http_build_query([
            'code'          => $code,
            'client_id'     => $this->clientId,
            'client_secret' => $this->clientSecret,
            'redirect_uri'  => $this->redirectUri,
            'grant_type'    => 'authorization_code',
        ]);

        $response = $this->httpPost('https://oauth2.googleapis.com/token', $postData);

        if (!$response || isset($response['error'])) {
            error_log('Google token error: ' . json_encode($response));
            return null;
        }

        return $response;
    }

    // ── 3. Ambil info user dari Google ───────────────────────
    public function getUserInfo(string $accessToken): ?array
    {
        $response = $this->httpGet(
            'https://www.googleapis.com/oauth2/v3/userinfo',
            $accessToken
        );

        if (!$response || isset($response['error'])) {
            error_log('Google userinfo error: ' . json_encode($response));
            return null;
        }

        return $response;
    }

    // ── Verifikasi state (anti-CSRF) ─────────────────────────
    public function verifyState(string $state): bool
    {
        $saved = $_SESSION['google_oauth_state'] ?? '';
        unset($_SESSION['google_oauth_state']);
        return !empty($saved) && hash_equals($saved, $state);
    }

    // ── HTTP POST — cURL dengan fallback file_get_contents ───
    private function httpPost(string $url, string $postData): ?array
    {
        // Coba cURL dulu
        if (function_exists('curl_init')) {
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL            => $url,
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => $postData,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 15,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
            ]);
            $result = curl_exec($ch);
            $err    = curl_error($ch);
            curl_close($ch);

            if ($err) error_log('cURL POST error: ' . $err);
            if ($result !== false) return json_decode($result, true);
        }

        // Fallback: file_get_contents (butuh allow_url_fopen = On)
        $context = stream_context_create([
            'http' => [
                'method'  => 'POST',
                'header'  => "Content-Type: application/x-www-form-urlencoded\r\n" .
                             "Content-Length: " . strlen($postData) . "\r\n",
                'content' => $postData,
                'timeout' => 15,
                'ignore_errors' => true,
            ],
            'ssl' => [
                'verify_peer'      => false,
                'verify_peer_name' => false,
            ],
        ]);

        $result = @file_get_contents($url, false, $context);
        if ($result === false) {
            error_log('file_get_contents POST failed for: ' . $url);
            return null;
        }

        return json_decode($result, true);
    }

    // ── HTTP GET — cURL dengan fallback file_get_contents ────
    private function httpGet(string $url, string $accessToken): ?array
    {
        // Coba cURL dulu
        if (function_exists('curl_init')) {
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL            => $url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT        => 15,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . $accessToken],
            ]);
            $result = curl_exec($ch);
            $err    = curl_error($ch);
            curl_close($ch);

            if ($err) error_log('cURL GET error: ' . $err);
            if ($result !== false) return json_decode($result, true);
        }

        // Fallback: file_get_contents
        $context = stream_context_create([
            'http' => [
                'method'  => 'GET',
                'header'  => "Authorization: Bearer {$accessToken}\r\n",
                'timeout' => 15,
                'ignore_errors' => true,
            ],
            'ssl' => [
                'verify_peer'      => false,
                'verify_peer_name' => false,
            ],
        ]);

        $result = @file_get_contents($url, false, $context);
        if ($result === false) {
            error_log('file_get_contents GET failed for: ' . $url);
            return null;
        }

        return json_decode($result, true);
    }
}