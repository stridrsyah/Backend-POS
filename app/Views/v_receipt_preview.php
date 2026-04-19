<?php
// v_receipt_preview.php
// Preview menggunakan data dari receipt_settings (database)
// Semua template otomatis menggunakan store_name yang sama

$fontSizeMap = ['small' => '11px', 'normal' => '13px', 'large' => '15px'];
$bodyFontSize = $fontSizeMap[$settings['font_size'] ?? 'normal'];
$template = $settings['template'] ?? 'standard';
$storeName = htmlspecialchars($settings['store_name'] ?? 'TOKO SAYA');
$storeAddress = htmlspecialchars($settings['store_address'] ?? '');
$storePhone = htmlspecialchars($settings['store_phone'] ?? '');
$storeEmail = htmlspecialchars($settings['store_email'] ?? '');
$headerText = htmlspecialchars($settings['header_text'] ?? '');
$footerText = htmlspecialchars($settings['footer_text'] ?? 'Terima kasih atas kunjungan Anda!');
$showTax = $settings['show_tax'] ?? 1;
$showDiscount = $settings['show_discount'] ?? 1;
?>
<!DOCTYPE html>
<html>

<head>
    <title>Preview Struk - <?= $storeName ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box
        }

        body {
            font-family: 'Courier New', monospace;
            width: <?= $settings['paper_width'] ?? '80mm' ?>;
            margin: 20px auto;
            font-size: <?= $bodyFontSize ?>
        }

        .receipt {
            padding: 10px;
            border: 1px dashed #ccc
        }

        .header {
            text-align: center;
            border-bottom: 2px dashed #000;
            padding-bottom: 8px;
            margin-bottom: 8px
        }

        .item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px
        }

        .total {
            border-top: 2px dashed #000;
            padding-top: 8px;
            margin-top: 8px;
            font-weight: bold
        }

        .payment-info {
            display: flex;
            justify-content: space-between;
            margin-top: 4px;
            margin-bottom: 4px
        }

        .template-label {
            background: #f0f0f0;
            border: 1px solid #ccc;
            border-radius: 4px;
            padding: 4px 8px;
            font-size: 10px;
            text-align: center;
            margin-bottom: 8px;
            color: #666
        }

        @media print {
            .no-print {
                display: none
            }

            @page {
                margin: 0
            }
        }
    </style>
</head>

<body>
    <div class="receipt">
        <div class="template-label">📄 Template: <?= strtoupper($template) ?> — Nama Toko: <?= $storeName ?></div>
        <div class="header">
            <?php if (!empty($settings['logo_path'])): ?>
                <div style="text-align:center;margin-bottom:4px;margin-top:4px"> <!-- dari 6px → 3px -->
                    <img src="<?= htmlspecialchars($settings['logo_path']) ?>" style="max-width:80%;max-height:80px;object-fit:contain;display:block;margin:0 auto">
                    <!-- max-width: 100%→70%, max-height: 60px→40px, tambah display:block+margin auto -->
                </div>
            <?php endif; ?>
            <strong style="font-size:1.3em"><?= $storeName ?></strong><br>
            <?php if ($storeAddress): ?><span style="font-size:0.9em"><?= nl2br($storeAddress) ?></span><br><?php endif; ?>
            <?php if ($storePhone): ?><span>Telp: <?= $storePhone ?></span><br><?php endif; ?>
            <?php if ($storeEmail): ?><span><?= $storeEmail ?></span><br><?php endif; ?>
        </div>

        <?php if ($headerText): ?>
            <div style="text-align:center;margin-bottom:6px;font-style:italic;font-size:0.9em"><?= nl2br($headerText) ?></div>
        <?php endif; ?>

        <div style="margin-bottom:8px;font-size:0.9em">
            <div>No: INV-<?= date('Ymd') ?>-PREVIEW</div>
            <div>Tgl: <?= date('d/m/Y H:i') ?></div>
            <div>Kasir: Preview Kasir</div>
            <?php if ((int)($settings['show_customer'] ?? 1)): ?>
            <div>Customer: Pelanggan Umum</div>
            <?php endif; ?>
            <div class="payment-info">
                <span>Metode Bayar:</span>
                <span><strong>TUNAI</strong></span>
            </div>
        </div>

        <div style="border-top:1px dashed #000;border-bottom:1px dashed #000;padding:5px 0">
            <?php if ($template === 'detail'): ?>
                <div class="item">
                    <div style="font-size:0.85em;color:#666">SKU: PRD001</div>
                </div>
            <?php endif; ?>
            <div class="item">
                <div>Contoh Produk A</div>
            </div>
            <div class="item">
                <div>2 x Rp 25.000</div>
                <div>Rp 50.000</div>
            </div>
            <?php if ($template !== 'minimal'): ?>
                <div class="item">
                    <div>Contoh Produk B</div>
                </div>
                <div class="item">
                    <div>1 x Rp 15.000</div>
                    <div>Rp 15.000</div>
                </div>
            <?php endif; ?>
        </div>

        <div class="total">
            <div class="item"><span>Subtotal:</span><span><?= $template !== 'minimal' ? 'Rp 65.000' : 'Rp 50.000' ?></span></div>
            <?php if ($showDiscount): ?>
                <div class="item"><span>Diskon:</span><span>Rp 0</span></div>
            <?php endif; ?>
            <?php if ($showTax): ?>
                <div class="item"><span>Pajak:</span><span>Rp 0</span></div>
            <?php endif; ?>
            <div class="item" style="font-size:1.1em"><span>TOTAL:</span><span><?= $template !== 'minimal' ? 'Rp 65.000' : 'Rp 50.000' ?></span></div>
            <div class="item"><span>Cara Bayar:</span><span><strong>TUNAI</strong></span></div>
            <div class="item"><span>Bayar:</span><span>Rp 100.000</span></div>
            <div class="item"><span>Kembali:</span><span><?= $template !== 'minimal' ? 'Rp 35.000' : 'Rp 50.000' ?></span></div>
        </div>

        <?php if ($footerText): ?>
            <div style="text-align:center;margin-top:10px;border-top:1px dashed #000;padding-top:8px;font-size:0.9em">
                <?= nl2br($footerText) ?>
            </div>
        <?php endif; ?>

        <div class="no-print" style="margin-top:16px;text-align:center">
            <button onclick="window.print()" style="padding:8px 16px;background:#3498db;color:white;border:none;border-radius:5px;cursor:pointer;margin-right:8px">
                🖨️ Print
            </button>
            <button onclick="window.close()" style="padding:8px 16px;background:#e74c3c;color:white;border:none;border-radius:5px;cursor:pointer">
                ✕ Tutup
            </button>
        </div>
    </div>
</body>

</html>