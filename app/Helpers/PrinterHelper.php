<?php

class PrinterHelper
{
    private $printerName;
    private $settings;
    private $W = 32; // 58mm = 32 karakter

    public function __construct($printerName = "POS-58")
    {
        $this->printerName = $printerName;
        $this->loadSettings();
    }

    private function loadSettings()
    {
        try {
            require_once __DIR__ . '/../Models/ReceiptSetting.php';
            $model = new ReceiptSetting();
            $s = $model->getSettings();
            $this->settings = $s ?: $this->defaultSettings();
        } catch (Exception $e) {
            $this->settings = $this->defaultSettings();
        }
    }

    private function defaultSettings()
    {
        return [
            'store_name'    => 'TOKO SAYA',
            'store_address' => 'Jl. Raya Klari DUren, Klari, Karawang',
            'store_phone'   => '021-1234567',
            'store_email'   => '',
            'footer_text'   => 'Terima kasih atas kunjungan Anda!',
            'show_tax'      => 1,
            'show_discount' => 1,
            'paper_width'   => '58mm',
            'template'      => 'standard',
            'logo_path'     => '',
        ];
    }

    // Fungsi untuk mendapatkan label metode pembayaran
    private function getPaymentMethodLabel($method)
    {
        $labels = [
            'cash' => 'TUNAI',
            'card' => 'KARTU',
            'transfer' => 'TRANSFER',
            'qris' => 'QRIS'
        ];
        return $labels[$method] ?? strtoupper($method);
    }

    public function printReceipt($transaction, $details, $customerName = 'Pelanggan Umum')
    {
        try {
            $autoloadPath = __DIR__ . '/../../vendor/autoload.php';
            if (!file_exists($autoloadPath)) {
                throw new Exception('Composer library not found.');
            }
            require_once $autoloadPath;

            $connectorClass = 'Mike42\\Escpos\\PrintConnectors\\WindowsPrintConnector';
            $printerClass   = 'Mike42\\Escpos\\Printer';
            $connector = new $connectorClass($this->printerName);
            $printer   = new $printerClass($connector);

            $template = $this->settings['template'] ?? 'standard';

            // Cetak logo jika ada
            $this->printLogo($printer, $printerClass);

            switch ($template) {
                case 'detail':
                    $this->printTemplateDetail($printer, $printerClass, $transaction, $details, $customerName);
                    break;
                case 'minimal':
                    $this->printTemplateMinimal($printer, $printerClass, $transaction, $details, $customerName);
                    break;
                default:
                    $this->printTemplateStandard($printer, $printerClass, $transaction, $details, $customerName);
                    break;
            }

            $printer->feed(3);
            $printer->cut();
            $printer->close();
            return true;

        } catch (Exception $e) {
            error_log("Printer Error: " . $e->getMessage());
            return false;
        }
    }

    // ── LOGO: konversi warna → hitam putih untuk thermal ──
    private function printLogo($printer, $printerClass)
    {
        try {
            $logoPath = $this->settings['logo_path'] ?? '';
            if (empty($logoPath)) return;

            // Coba berbagai kemungkinan path
            $absPath = '';
            $candidates = [
                $logoPath,
                PUBLIC_PATH . $logoPath,
                PUBLIC_PATH . ltrim($logoPath, '/'),
                __DIR__ . '/../../public/' . ltrim($logoPath, '/'),
            ];
            foreach ($candidates as $c) {
                if (!empty($c) && file_exists($c)) {
                    $absPath = $c;
                    break;
                }
            }

            if (empty($absPath)) {
                error_log("Logo file not found: " . $logoPath);
                return;
            }

            $ext = strtolower(pathinfo($absPath, PATHINFO_EXTENSION));
            $src = null;
            switch ($ext) {
                case 'png':  $src = @imagecreatefrompng($absPath); break;
                case 'jpg':
                case 'jpeg': $src = @imagecreatefromjpeg($absPath); break;
                case 'gif':  $src = @imagecreatefromgif($absPath); break;
                case 'webp': $src = @imagecreatefromwebp($absPath); break;
            }
            if (!$src) {
                error_log("Logo GD load failed: " . $absPath);
                return;
            }

            // Resize logo: maks 200px (~52% lebar kertas 58mm)
            $origW = imagesx($src);
            $origH = imagesy($src);
            $maxW  = 200;
            $newW  = min($origW, $maxW);
            $newH  = (int)round($origH * ($newW / $origW));
            if ($newH < 1) $newH = 1;

            // Buat canvas putih lalu resampled
            $resized = imagecreatetruecolor($newW, $newH);
            $white2  = imagecolorallocate($resized, 255, 255, 255);
            imagefill($resized, 0, 0, $white2);
            // Flatten alpha ke putih sebelum resize
            imagealphablending($resized, true);
            imagecopyresampled($resized, $src, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
            imagedestroy($src);

            // Grayscale dulu
            imagefilter($resized, IMG_FILTER_GRAYSCALE);
            // Tingkatkan kontras agar garis lebih tegas
            imagefilter($resized, IMG_FILTER_BRIGHTNESS, 10);
            imagefilter($resized, IMG_FILTER_CONTRAST, -40);

            // Konversi ke pure hitam-putih (threshold 128)
            $bw    = imagecreatetruecolor($newW, $newH);
            $black = imagecolorallocate($bw, 0, 0, 0);
            $white = imagecolorallocate($bw, 255, 255, 255);
            imagefill($bw, 0, 0, $white);
            for ($y = 0; $y < $newH; $y++) {
                for ($x = 0; $x < $newW; $x++) {
                    $rgb = imagecolorat($resized, $x, $y);
                    $gray = ($rgb >> 16) & 0xFF; // ambil channel R (sudah grayscale)
                    imagesetpixel($bw, $x, $y, $gray < 128 ? $black : $white);
                }
            }
            imagedestroy($resized);

            // Simpan ke file temp lalu load ke escpos
            $tmp = tempnam(sys_get_temp_dir(), 'pos_logo_') . '.png';
            imagepng($bw, $tmp);
            imagedestroy($bw);

            $eImg = \Mike42\Escpos\EscposImage::load($tmp);
            $printer->setJustification($printerClass::JUSTIFY_CENTER);
            // Kurangi line spacing ke 0 agar logo mepet ke teks di atas & bawahnya
            $printer->getPrintConnector()->write("\x1B\x33\x00"); // ESC 3 0: line spacing = 0 dot
            $printer->bitImage($eImg);
            $printer->getPrintConnector()->write("\x1B\x32");     // ESC 2: kembalikan default line spacing
            // Tidak ada feed() tambahan — logo langsung disusul header teks

            @unlink($tmp);
        } catch (Exception $e) {
            error_log("Logo print error: " . $e->getMessage());
        }
    }

    // ── TEMPLATE 1: STANDARD (dengan metode pembayaran) ──
    private function printTemplateStandard($printer, $printerClass, $transaction, $details, $customerName)
    {
        $W = $this->W;
        $paymentMethod = $this->getPaymentMethodLabel($transaction['payment_method'] ?? 'cash');

        $printer->setJustification($printerClass::JUSTIFY_CENTER);
        if (!empty($this->settings['header_text'])) {
            $printer->text($this->settings['header_text'] . "\n");
        }
        $printer->setEmphasis(true);
        $printer->text($this->settings['store_name'] . "\n");
        $printer->setEmphasis(false);
        $printer->text($this->settings['store_address'] . "\n");
        $printer->text("Telp: " . $this->settings['store_phone'] . "\n");
        if (!empty($this->settings['store_email'])) {
            $printer->text($this->settings['store_email'] . "\n");
        }
        if (!empty($this->settings['store_website'])) {
            $printer->text($this->settings['store_website'] . "\n");
        }
        $printer->text(str_repeat("=", $W) . "\n");

        $printer->setJustification($printerClass::JUSTIFY_LEFT);
        $printer->text("No  : " . $transaction['invoice_number'] . "\n");
        $printer->text("Tgl : " . date('d/m/Y H:i', strtotime($transaction['transaction_date'])) . "\n");
        $printer->text("Kasir: " . $_SESSION['user_name'] . "\n");
        if (!empty($this->settings['show_customer'])) {
            $printer->text("Customer: " . $customerName . "\n");
        }
        $printer->text("Bayar: " . $paymentMethod . "\n"); // Tambahkan metode pembayaran
        $printer->text(str_repeat("=", $W) . "\n");

        foreach ($details as $item) {
            $printer->text($this->formatLine($item['product_name'], $W) . "\n");
            $qty      = $item['quantity'] . " x " . $this->formatRupiah($item['price']);
            $subtotal = $this->formatRupiah($item['subtotal']);
            $printer->text($this->formatLineTwoColumn($qty, $subtotal, $W) . "\n");
        }

        $printer->text(str_repeat("=", $W) . "\n");
        $printer->text($this->formatLineTwoColumn("Subtotal:", $this->formatRupiah($transaction['subtotal']), $W) . "\n");
        $printer->text($this->formatLineTwoColumn("Diskon:", $this->formatRupiah($transaction['discount']), $W) . "\n");
        $printer->text($this->formatLineTwoColumn("Pajak:", $this->formatRupiah($transaction['tax']), $W) . "\n");
        $printer->text(str_repeat("-", $W) . "\n");

        $printer->setEmphasis(true);
        $printer->text($this->formatLineTwoColumn("TOTAL:", $this->formatRupiah($transaction['total']), $W) . "\n");
        $printer->setEmphasis(false);

        $printer->text($this->formatLineTwoColumn("Bayar:", $this->formatRupiah($transaction['payment_amount']), $W) . "\n");
        $printer->text($this->formatLineTwoColumn("Kembali:", $this->formatRupiah($transaction['change_amount']), $W) . "\n");
        $printer->text(str_repeat("=", $W) . "\n");

        $printer->setJustification($printerClass::JUSTIFY_CENTER);
        $printer->text("Terima kasih atas kunjungan Anda!\n");
        $printer->text("Barang yang sudah dibeli\n");
        $printer->text("tidak dapat ditukar/dikembalikan\n");
    }

    // ── TEMPLATE 2: DETAIL (nomor urut, bintang, info lengkap) dengan metode pembayaran ──
    private function printTemplateDetail($printer, $printerClass, $transaction, $details, $customerName)
    {
        $W = $this->W;
        $paymentMethod = $this->getPaymentMethodLabel($transaction['payment_method'] ?? 'cash');

        // Header — gunakan JUSTIFY_CENTER printer, BUKAN centerText()
        $printer->setJustification($printerClass::JUSTIFY_CENTER);
        $printer->text(str_repeat("*", $W) . "\n");
        if (!empty($this->settings['header_text'])) {
            $printer->text($this->settings['header_text'] . "\n");
        }
        $printer->setEmphasis(true);
        $printer->text($this->settings['store_name'] . "\n");
        $printer->setEmphasis(false);
        $printer->text($this->settings['store_address'] . "\n");
        if (!empty($this->settings['store_phone'])) {
            $printer->text("Telp: " . $this->settings['store_phone'] . "\n");
        }
        if (!empty($this->settings['store_email'])) {
            $printer->text($this->settings['store_email'] . "\n");
        }
        if (!empty($this->settings['store_website'])) {
            $printer->text($this->settings['store_website'] . "\n");
        }
        $printer->text(str_repeat("*", $W) . "\n");

        $printer->setJustification($printerClass::JUSTIFY_LEFT);
        $printer->text("No  : " . $this->trunc($transaction['invoice_number'], $W - 6) . "\n");
        $printer->text("Tgl : " . date('d/m/Y H:i:s', strtotime($transaction['transaction_date'])) . "\n");
        $printer->text("Kasir: " . $this->trunc($_SESSION['user_name'], $W - 7) . "\n");
        if (!empty($this->settings['show_customer'])) {
            $printer->text("Cust : " . $this->trunc($customerName, $W - 7) . "\n");
        }
        $printer->text("Cara : " . $paymentMethod . "\n"); // Metode pembayaran sudah ditampilkan
        $printer->text(str_repeat("-", $W) . "\n");

        $no = 1;
        foreach ($details as $item) {
            $printer->setEmphasis(true);
            $printer->text($no . ". " . $this->trunc($item['product_name'], $W - 3) . "\n");
            $printer->setEmphasis(false);
            $qty = "   " . $item['quantity'] . "x " . $this->formatRupiah($item['price']);
            $printer->text($this->formatLineTwoColumn($qty, $this->formatRupiah($item['subtotal']), $W) . "\n");
            $no++;
        }

        $printer->text(str_repeat("-", $W) . "\n");
        $printer->text($this->formatLineTwoColumn("Subtotal :", $this->formatRupiah($transaction['subtotal']), $W) . "\n");
        if ($this->settings['show_discount'] && $transaction['discount'] > 0) {
            $printer->text($this->formatLineTwoColumn("Diskon   :", "-" . $this->formatRupiah($transaction['discount']), $W) . "\n");
        }
        if ($this->settings['show_tax'] && $transaction['tax'] > 0) {
            $printer->text($this->formatLineTwoColumn("Pajak    :", $this->formatRupiah($transaction['tax']), $W) . "\n");
        }
        $printer->text(str_repeat("=", $W) . "\n");
        $printer->setEmphasis(true);
        $printer->text($this->formatLineTwoColumn("TOTAL    :", $this->formatRupiah($transaction['total']), $W) . "\n");
        $printer->setEmphasis(false);
        $printer->text(str_repeat("=", $W) . "\n");
        $printer->text($this->formatLineTwoColumn("Bayar    :", $this->formatRupiah($transaction['payment_amount']), $W) . "\n");
        $printer->text($this->formatLineTwoColumn("Kembali  :", $this->formatRupiah($transaction['change_amount']), $W) . "\n");
        $printer->text(str_repeat("*", $W) . "\n");

        $printer->setJustification($printerClass::JUSTIFY_CENTER);
        $footer = !empty($this->settings['footer_text']) ? $this->settings['footer_text'] : 'Terima kasih!';
        $printer->setEmphasis(true);
        $printer->text($footer . "\n");
        $printer->setEmphasis(false);
        $printer->text("Barang tdk dpt ditukar/dikembalikan\n");
    }

    // ── TEMPLATE 3: MINIMALIS (garis titik, super hemat kertas) dengan metode pembayaran ──
    private function printTemplateMinimal($printer, $printerClass, $transaction, $details, $customerName)
    {
        $W   = $this->W;
        $dot = str_repeat(".", $W);
        $paymentMethod = $this->getPaymentMethodLabel($transaction['payment_method'] ?? 'cash');

        // Header — JUSTIFY_CENTER printer langsung, tanpa centerText()
        $printer->setJustification($printerClass::JUSTIFY_CENTER);
        if (!empty($this->settings['header_text'])) {
            $printer->text($this->settings['header_text'] . "\n");
        }
        $printer->setEmphasis(true);
        $printer->text($this->settings['store_name'] . "\n");
        $printer->setEmphasis(false);
        if (!empty($this->settings['store_phone'])) {
            $printer->text("Telp: " . $this->settings['store_phone'] . "\n");
        }
        if (!empty($this->settings['store_website'])) {
            $printer->text($this->settings['store_website'] . "\n");
        }

        $printer->setJustification($printerClass::JUSTIFY_LEFT);
        $invLine = $this->trunc($transaction['invoice_number'] . " | " . date('d/m/y H:i', strtotime($transaction['transaction_date'])), $W);
        $printer->text($invLine . "\n");
        $printer->text($dot . "\n");

        foreach ($details as $item) {
            $subtotal = $this->formatRupiah($item['subtotal']);
            $maxName  = $W - mb_strlen($subtotal) - 1;
            $qtyName  = $item['quantity'] . "x " . mb_substr($item['product_name'], 0, max(1, $maxName - mb_strlen((string)$item['quantity']) - 3));
            if (mb_strlen($qtyName) > $maxName) {
                $qtyName = mb_substr($qtyName, 0, $maxName - 1) . ".";
            }
            $printer->text($this->formatLineTwoColumn($qtyName, $subtotal, $W) . "\n");
        }

        $printer->text($dot . "\n");
        $printer->text($this->formatLineTwoColumn("Metode", $paymentMethod, $W) . "\n"); // Tambahkan metode pembayaran
        if ($this->settings['show_discount'] && $transaction['discount'] > 0) {
            $printer->text($this->formatLineTwoColumn("Disc", "-" . $this->formatRupiah($transaction['discount']), $W) . "\n");
        }
        if ($this->settings['show_tax'] && $transaction['tax'] > 0) {
            $printer->text($this->formatLineTwoColumn("Pajak", $this->formatRupiah($transaction['tax']), $W) . "\n");
        }
        $printer->setEmphasis(true);
        $printer->text($this->formatLineTwoColumn("TOTAL", $this->formatRupiah($transaction['total']), $W) . "\n");
        $printer->setEmphasis(false);
        $printer->text($this->formatLineTwoColumn("Bayar", $this->formatRupiah($transaction['payment_amount']), $W) . "\n");
        $printer->text($this->formatLineTwoColumn("Kembalian", $this->formatRupiah($transaction['change_amount']), $W) . "\n");
        $printer->text($dot . "\n");

        $printer->setJustification($printerClass::JUSTIFY_CENTER);
        $printer->text("-- Terima kasih --\n");
    }

    // ── HELPERS ──
    private function formatRupiah($number)
    {
        return 'Rp' . number_format((float)$number, 0, ',', '.');
    }

    private function formatLine($text, $width = 32)
    {
        return str_pad(mb_substr($text, 0, $width), $width);
    }

    private function formatLineTwoColumn($left, $right, $width = 32)
    {
        $rLen  = mb_strlen($right);
        $lLen  = max(1, $width - $rLen);
        $left  = mb_substr($left, 0, $lLen);
        return str_pad($left, $lLen) . $right;
    }

    private function trunc($text, $max)
    {
        if (mb_strlen($text) > $max) {
            return mb_substr($text, 0, $max - 1) . '.';
        }
        return $text;
    }

    private function centerText($text, $width)
    {
        $len = mb_strlen($text);
        if ($len >= $width) return mb_substr($text, 0, $width);
        $pad = (int)(($width - $len) / 2);
        return str_repeat(" ", $pad) . $text;
    }
}