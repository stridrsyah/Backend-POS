<?php
// ============================================================
// app/Helpers/MailHelper.php — Wrapper PHPMailer
// LETAKKAN DI: pos-app/app/Helpers/MailHelper.php
// ============================================================
// Pastikan PHPMailer sudah di-install:
//   composer require phpmailer/phpmailer
// atau download manual dari https://github.com/PHPMailer/PHPMailer
// dan letakkan folder PHPMailer di: pos-app/vendor/phpmailer/
// ============================================================

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class MailHelper
{
    // ── Kirim email reset password ───────────────────────────
    public static function sendResetPassword(string $toEmail, string $toName, string $resetLink): bool
    {
        if (!defined('MAIL_HOST')) {
            require_once ROOT_PATH . 'config/mail.php';
        }

        // Load PHPMailer — coba Composer autoload dulu, fallback manual
        if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
            $composerAutoload = ROOT_PATH . 'vendor/autoload.php';
            $manualLoad       = ROOT_PATH . 'vendor/phpmailer/phpmailer/src/PHPMailer.php';

            if (file_exists($composerAutoload)) {
                require_once $composerAutoload;
            } elseif (file_exists($manualLoad)) {
                require_once ROOT_PATH . 'vendor/phpmailer/phpmailer/src/Exception.php';
                require_once ROOT_PATH . 'vendor/phpmailer/phpmailer/src/SMTP.php';
                require_once $manualLoad;
            } else {
                error_log('PHPMailer tidak ditemukan. Install via: composer require phpmailer/phpmailer');
                return false;
            }
        }

        try {
            $mail = new PHPMailer(true);

            // Server settings
            $mail->isSMTP();
            $mail->Host       = MAIL_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = MAIL_USERNAME;
            $mail->Password   = MAIL_PASSWORD;
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = MAIL_PORT;
            $mail->CharSet    = 'UTF-8';

            // SSL workaround untuk localhost/XAMPP
            $mail->SMTPOptions = [
                'ssl' => [
                    'verify_peer'       => false,
                    'verify_peer_name'  => false,
                    'allow_self_signed' => true,
                ],
            ];

            // Pengirim & penerima
            $mail->setFrom(MAIL_FROM_EMAIL, MAIL_FROM_NAME);
            $mail->addAddress($toEmail, $toName);

            // Konten email
            $mail->isHTML(true);
            $mail->Subject = 'Reset Password — ' . APP_NAME;
            $mail->Body    = self::resetPasswordTemplate($toName, $resetLink);
            $mail->AltBody = "Halo {$toName},\n\nKlik link berikut untuk reset password Anda:\n{$resetLink}\n\nLink berlaku 60 menit.\n\nSalam,\n" . APP_NAME;

            $mail->send();
            return true;

        } catch (Exception $e) {
            error_log('MailHelper error: ' . $e->getMessage());
            return false;
        }
    }

    // ── Template HTML email ──────────────────────────────────
    private static function resetPasswordTemplate(string $name, string $link): string
    {
        $appName = APP_NAME ?? 'PayraPOS';
        $year    = date('Y');
        return <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
  body{margin:0;padding:0;background:#dde3ef;font-family:'Segoe UI',Arial,sans-serif;}
  .wrap{max-width:560px;margin:40px auto;background:#f1f4fb;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(15,23,42,.12);}
  .header{background:linear-gradient(135deg,#1e3a8a,#2563eb);padding:36px 40px;text-align:center;}
  .header-icon{width:56px;height:56px;background:rgba(255,255,255,.18);border-radius:14px;display:inline-flex;align-items:center;justify-content:center;margin-bottom:14px;}
  .header h1{color:#fff;font-size:22px;font-weight:800;margin:0;letter-spacing:-.3px;}
  .header p{color:rgba(255,255,255,.7);font-size:13px;margin:6px 0 0;}
  .body{padding:36px 40px;}
  .body p{color:#475569;font-size:14px;line-height:1.75;margin:0 0 16px;}
  .body .name{color:#0f172a;font-weight:700;}
  .btn-wrap{text-align:center;margin:28px 0;}
  .btn{display:inline-block;padding:13px 36px;background:#2563eb;color:#fff !important;text-decoration:none;border-radius:10px;font-size:14px;font-weight:700;letter-spacing:.2px;}
  .note{background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;padding:12px 16px;font-size:12.5px;color:#1e40af;margin-top:8px;}
  .footer{padding:20px 40px;text-align:center;border-top:1px solid #e2e8f0;}
  .footer p{color:#94a3b8;font-size:12px;margin:0;}
</style>
</head>
<body>
<div class="wrap">
  <div class="header">
    <div class="header-icon">
      <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
        <rect x="3" y="11" width="18" height="11" rx="2" stroke="white" stroke-width="1.8"/>
        <path d="M7 11V7a5 5 0 0110 0v4" stroke="white" stroke-width="1.8" stroke-linecap="round"/>
        <circle cx="12" cy="16" r="1.5" fill="white"/>
      </svg>
    </div>
    <h1>{$appName}</h1>
    <p>Sistem Kasir Digital</p>
  </div>
  <div class="body">
    <p>Halo, <span class="name">{$name}</span> 👋</p>
    <p>Kami menerima permintaan untuk mereset password akun <strong>{$appName}</strong> Anda. Klik tombol di bawah untuk membuat password baru.</p>
    <div class="btn-wrap">
      <a href="{$link}" class="btn">Reset Password Sekarang</a>
    </div>
    <div class="note">
      ⏱️ Link ini hanya berlaku selama <strong>60 menit</strong> dan hanya bisa digunakan sekali. Jika Anda tidak meminta reset password, abaikan email ini.
    </div>
    <p style="margin-top:20px;font-size:13px;color:#94a3b8;">Atau copy link berikut ke browser:<br>
    <span style="color:#2563eb;word-break:break-all;">{$link}</span></p>
  </div>
  <div class="footer">
    <p>&copy; {$year} {$appName} — Email otomatis, jangan dibalas.</p>
  </div>
</div>
</body>
</html>
HTML;
    }
}
