<?php
// Load receipt settings
$rsModel = new ReceiptSetting();
$rs = $rsModel->getSettings();
$fontSizeMap = ['small' => '11px', 'normal' => '13px', 'large' => '15px'];
$bodyFontSize = $fontSizeMap[$rs['font_size'] ?? 'normal'];

// Format metode pembayaran untuk tampilan
$paymentMethodLabels = [
    'cash' => 'TUNAI',
    'card' => 'KARTU',
    'transfer' => 'TRANSFER',
    'qris' => 'QRIS'
];
$paymentMethod = $transaction['payment_method'] ?? 'cash';
$paymentMethodDisplay = $paymentMethodLabels[$paymentMethod] ?? strtoupper($paymentMethod);
?>
<!DOCTYPE html>
<html>

<head>
    <title>Struk - <?= htmlspecialchars($transaction['invoice_number']) ?></title>
    <style>
        * {
            margin: 0;
            padding: 0
        }

        body {
            font-family: 'Courier New', monospace;
            width: <?= $rs['paper_width'] ?? '80mm' ?>;
            margin: 0 auto;
            font-size: <?= $bodyFontSize ?>
        }

        .receipt {
            padding: 10px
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

        .payment-badge {
            display: inline-block;
            padding: 2px 6px;
            background: #000;
            color: #fff;
            font-weight: bold;
            margin-left: 5px;
            font-size: 0.9em;
        }

        .payment-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
        }

        .payment-info .label {
            font-weight: normal;
        }

        .payment-info .value {
            font-weight: bold;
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
        <div class="header">
            <strong style="font-size:1.2em"><?= htmlspecialchars($rs['store_name']) ?></strong><br>
            <?php if ($rs['store_address']): ?><span><?= nl2br(htmlspecialchars($rs['store_address'])) ?></span><br><?php endif; ?>
            <?php if ($rs['store_phone']): ?><span>Telp: <?= htmlspecialchars($rs['store_phone']) ?></span><br><?php endif; ?>
            <?php if ($rs['store_email']): ?><span><?= htmlspecialchars($rs['store_email']) ?></span><br><?php endif; ?>
            <?php if ($rs['store_website']): ?><span><?= htmlspecialchars($rs['store_website']) ?></span><br><?php endif; ?>
        </div>

        <?php if ($rs['header_text'] ?? ''): ?>
            <div style="text-align:center;border-bottom:1px dashed #000;padding-bottom:6px;margin-bottom:6px;font-style:italic"><?= nl2br(htmlspecialchars($rs['header_text'])) ?></div>
        <?php endif; ?>

        <div style="margin-bottom:8px">
            <div>No: <?= htmlspecialchars($transaction['invoice_number']) ?></div>
            <div>Tgl: <?= date('d/m/Y H:i', strtotime($transaction['transaction_date'])) ?></div>
            <div>Kasir: <?= htmlspecialchars($_SESSION['user_name']) ?></div>
            <?php if ((int)($rs['show_customer'] ?? 1)): ?>
                <div>Customer: <?= htmlspecialchars($customerName) ?></div>
            <?php endif; ?>
            <!-- Tampilkan metode pembayaran -->
            <div class="payment-info">
                <span class="label">Metode Bayar:</span>
                <span class="value"><?= $paymentMethodDisplay ?></span>
            </div>
        </div>

        <div style="border-top:1px dashed #000;border-bottom:1px dashed #000;padding:5px 0">
            <?php foreach ($details as $d): ?>
                <div class="item">
                    <div style="flex:1"><?= htmlspecialchars($d['product_name']) ?></div>
                </div>
                <div class="item">
                    <div><?= $d['quantity'] ?> x <?= formatRupiah($d['price']) ?></div>
                    <div><?= formatRupiah($d['subtotal']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="total">
            <div class="item"><span>Subtotal:</span><span><?= formatRupiah($transaction['subtotal']) ?></span></div>
            <?php if ($rs['show_discount']): ?><div class="item"><span>Diskon:</span><span><?= formatRupiah($transaction['discount']) ?></span></div><?php endif; ?>
            <?php if ($rs['show_tax']): ?><div class="item"><span>Pajak:</span><span><?= formatRupiah($transaction['tax']) ?></span></div><?php endif; ?>
            <div class="item" style="font-size:1.1em"><span>TOTAL:</span><span><?= formatRupiah($transaction['total']) ?></span></div>
            <div class="item"><span>Bayar:</span><span><?= formatRupiah($transaction['payment_amount']) ?></span></div>
            <div class="item"><span>Kembali:</span><span><?= formatRupiah($transaction['change_amount']) ?></span></div>
        </div>

        <?php if ($rs['footer_text'] ?? ''): ?>
            <div style="text-align:center;margin-top:12px;border-top:1px dashed #000;padding-top:8px"><?= nl2br(htmlspecialchars($rs['footer_text'])) ?></div>
        <?php else: ?>
            <div style="text-align:center;margin-top:12px;font-size:0.9em">Terima kasih atas kunjungan Anda!</div>
        <?php endif; ?>

        <div class="no-print" style="margin-top:20px;text-align:center">
            <button onclick="window.print()" style="padding:10px 20px;background:#3498db;color:white;border:none;border-radius:5px;cursor:pointer;margin-right:10px">Print</button>
            <button onclick="window.close()" style="padding:10px 20px;background:#e74c3c;color:white;border:none;border-radius:5px;cursor:pointer">Tutup</button>
        </div>
    </div>
</body>

</html>