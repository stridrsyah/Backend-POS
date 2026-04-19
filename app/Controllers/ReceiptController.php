<?php
require_once 'core/Controller.php';

class ReceiptController extends Controller
{
    public function index()
    {
        checkAccess('receipt');
        $settings = $this->loadModel('ReceiptSetting')->getSettings();
        view('v_receipt_settings', ['settings' => $settings]);
    }

    public function update()
    {
        checkAccess('receipt');
        $this->validateCsrf();

        $settingModel = $this->loadModel('ReceiptSetting');
        $current = $settingModel->getSettings();

        // ── Handle logo upload ──
        $logoPath = $current['logo_path'] ?? '';

        if (isset($_FILES['logo_file']) && $_FILES['logo_file']['error'] === UPLOAD_ERR_OK) {
            $file     = $_FILES['logo_file'];
            $allowed  = ['image/png', 'image/jpeg', 'image/gif', 'image/webp'];
            $finfo    = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($file['tmp_name']);

            if (!in_array($mimeType, $allowed)) {
                flashMessage('error', 'Format gambar tidak didukung. Gunakan JPG, PNG, GIF, atau WEBP.');
                redirect('receipt');
                return;
            }
            if ($file['size'] > 2 * 1024 * 1024) {
                flashMessage('error', 'Ukuran gambar maksimal 2MB.');
                redirect('receipt');
                return;
            }

            // Tentukan ekstensi dari mime type (lebih aman)
            $extMap = [
                'image/png'  => 'png',
                'image/jpeg' => 'jpg',
                'image/gif'  => 'gif',
                'image/webp' => 'webp',
            ];
            $ext     = $extMap[$mimeType] ?? pathinfo($file['name'], PATHINFO_EXTENSION);
            $newName = 'logo_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;

            // Selalu gunakan PUBLIC_PATH agar konsisten
            $uploadDir = PUBLIC_PATH . 'uploads/logos/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $dest = $uploadDir . $newName;
            if (move_uploaded_file($file['tmp_name'], $dest)) {
                // Hapus logo lama jika ada
                if (!empty($current['logo_path'])) {
                    $oldAbs = PUBLIC_PATH . ltrim($current['logo_path'], '/');
                    if (file_exists($oldAbs)) {
                        @unlink($oldAbs);
                    }
                }
                // Simpan path relatif dari public/
                $logoPath = 'uploads/logos/' . $newName;
                error_log("Logo uploaded OK: " . $dest . " → path: " . $logoPath);
            } else {
                error_log("Logo move_uploaded_file FAILED: " . $dest);
                flashMessage('error', 'Gagal menyimpan file logo. Periksa permission folder uploads/logos/.');
                redirect('receipt');
                return;
            }
        }

        // ── Handle hapus logo ──
        if (!empty($_POST['remove_logo']) && $_POST['remove_logo'] == '1') {
            if (!empty($current['logo_path'])) {
                $oldAbs = PUBLIC_PATH . ltrim($current['logo_path'], '/');
                if (file_exists($oldAbs)) {
                    @unlink($oldAbs);
                }
            }
            $logoPath = '';
        }

        // ── Simpan semua settings ──
        $data = [
            'store_name'    => sanitizeInput($_POST['store_name']    ?? ''),
            'store_address' => sanitizeInput($_POST['store_address'] ?? ''),
            'store_phone'   => sanitizeInput($_POST['store_phone']   ?? ''),
            'store_email'   => sanitizeInput($_POST['store_email']   ?? ''),
            'store_website' => sanitizeInput($_POST['store_website'] ?? ''),
            'header_text'   => sanitizeInput($_POST['header_text']   ?? ''),
            'footer_text'   => sanitizeInput($_POST['footer_text']   ?? ''),
            'show_tax'      => isset($_POST['show_tax']) ? 1 : 0,
            'show_discount' => isset($_POST['show_discount']) ? 1 : 0,
            'show_customer' => isset($_POST['show_customer']) ? 1 : 0,
            'paper_width'   => in_array($_POST['paper_width'] ?? '', ['58mm','80mm']) ? $_POST['paper_width'] : '58mm',
            'font_size'     => in_array($_POST['font_size']   ?? '', ['small','normal','large']) ? $_POST['font_size'] : 'normal',
            'template'      => in_array($_POST['template']    ?? '', ['standard','detail','minimal']) ? $_POST['template'] : 'standard',
            'logo_path'     => $logoPath,
        ];

        $settingModel->saveSettings($data, $_SESSION['user_id']);
        logActivity('update_receipt_settings', 'receipt', 'Update struk: template=' . $data['template'] . ', logo=' . ($logoPath ? 'ada' : 'tidak ada'));

        $msg = 'Pengaturan struk disimpan! Template: ' . ucfirst($data['template']);
        if ($logoPath) $msg .= ' · Logo: ✅';
        flashMessage('success', $msg);
        redirect('receipt');
    }

    public function preview()
    {
        checkAccess('receipt');
        $settings = $this->loadModel('ReceiptSetting')->getSettings();
        view('v_receipt_preview', ['settings' => $settings]);
    }
}