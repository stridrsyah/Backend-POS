<?php ob_start(); ?>

<style>
.receipt-wrapper {
    max-width: 500px;
    margin: 0 auto;
}

.receipt-card {
    background: white;
    border-radius: 16px;
    box-shadow: 0 4px 24px rgba(0,0,0,0.10);
    overflow: hidden;
}

.receipt-header-bar {
    background: linear-gradient(135deg, #1a73e8, #1557b0);
    color: white;
    padding: 16px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
}
.receipt-header-bar h2 {
    font-size: 15px;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
}
.receipt-header-bar .back-btn {
    background: rgba(255,255,255,0.2);
    color: white;
    border: 1px solid rgba(255,255,255,0.3);
    border-radius: 8px;
    padding: 6px 14px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: background .2s;
}
.receipt-header-bar .back-btn:hover { background: rgba(255,255,255,0.3); }

/* Struk area */
.receipt-body {
    padding: 20px;
}

.receipt-paper {
    font-family: 'Courier New', Courier, monospace;
    font-size: 13px;
    background: #fafafa;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 20px;
    line-height: 1.7;
}

.receipt-store-name {
    text-align: center;
    font-size: 16px;
    font-weight: 700;
    letter-spacing: 1px;
    margin-bottom: 2px;
}
.receipt-store-info {
    text-align: center;
    font-size: 11px;
    color: #555;
    margin-bottom: 10px;
}
.receipt-divider {
    border: none;
    border-top: 1px dashed #999;
    margin: 10px 0;
}
.receipt-divider.double {
    border-top: 2px dashed #333;
}

.receipt-meta {
    font-size: 11px;
    color: #444;
    margin-bottom: 4px;
}

.receipt-items {
    margin: 8px 0;
}
.receipt-item {
    margin-bottom: 6px;
}
.receipt-item-name {
    font-size: 12px;
    font-weight: 600;
    color: #1c2b4a;
}
.receipt-item-detail {
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    color: #555;
    padding-left: 10px;
}

.receipt-total-row {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    padding: 2px 0;
    color: #444;
}
.receipt-total-row.grand {
    font-size: 14px;
    font-weight: 700;
    color: #1a73e8;
    border-top: 2px dashed #333;
    padding-top: 8px;
    margin-top: 4px;
}
.receipt-total-row.payment {
    font-size: 12px;
    color: #333;
}

.receipt-payment-badge {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 10px;
    font-weight: 700;
    background: #1a73e8;
    color: white;
}
.receipt-payment-badge.cash     { background: #1a7f3c; }
.receipt-payment-badge.card     { background: #1a73e8; }
.receipt-payment-badge.transfer { background: #f9a825; color: #333; }
.receipt-payment-badge.qris     { background: #00B4A0; }

.receipt-footer-text {
    text-align: center;
    font-size: 11px;
    color: #666;
    margin-top: 4px;
}

/* Action buttons */
.receipt-actions {
    padding: 16px 20px;
    background: #f8faff;
    border-top: 1px solid #e2e8f0;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    justify-content: center;
}
.receipt-actions .btn {
    flex: 1;
    min-width: 120px;
    max-width: 200px;
}

/* Responsive */
@media (max-width: 540px) {
    .receipt-wrapper { max-width: 100%; }
    .receipt-paper { padding: 14px; font-size: 12px; }
    .receipt-store-name { font-size: 14px; }
    .receipt-total-row.grand { font-size: 13px; }
    .receipt-header-bar h2 { font-size: 13px; }
}
@media (max-width: 360px) {
    .receipt-body { padding: 12px; }
    .receipt-paper { padding: 12px; font-size: 11px; }
}
</style>

<?php
// Load receipt settings
require_once APP_PATH . 'Models/ReceiptSetting.php';
$rs = (new ReceiptSetting())->getSettings();
$paymentLabels = ['cash'=>'TUNAI','card'=>'KARTU','transfer'=>'TRANSFER','qris'=>'QRIS'];
$payMethod = $transaction['payment_method'] ?? 'cash';
$payLabel  = $paymentLabels[$payMethod] ?? strtoupper($payMethod);
$storeName = htmlspecialchars($rs['store_name'] ?? 'TOKO SAYA');
?>

<div class="receipt-wrapper">
  <div class="receipt-card">

    <!-- Header bar -->
    <div class="receipt-header-bar">
      <h2><i class="fas fa-receipt"></i> Struk Transaksi</h2>
      <a href="<?= url('transactions') ?>" class="back-btn">
        <i class="fas fa-arrow-left"></i> Kembali
      </a>
    </div>

    <!-- Struk -->
    <div class="receipt-body">
      <div class="receipt-paper">

        <!-- Nama toko -->
        <div class="receipt-store-name"><?= $storeName ?></div>
        <?php if($rs['store_address'] ?? ''): ?>
        <div class="receipt-store-info"><?= htmlspecialchars($rs['store_address']) ?></div>
        <?php endif; ?>
        <?php if($rs['store_phone'] ?? ''): ?>
        <div class="receipt-store-info">Telp: <?= htmlspecialchars($rs['store_phone']) ?></div>
        <?php endif; ?>

        <hr class="receipt-divider double">

        <!-- Info transaksi -->
        <div class="receipt-meta">No: <strong><?= htmlspecialchars($transaction['invoice_number']) ?></strong></div>
        <div class="receipt-meta">Tgl: <?= date('d/m/Y H:i', strtotime($transaction['transaction_date'])) ?></div>
        <div class="receipt-meta">Kasir: <?= htmlspecialchars($_SESSION['user_name'] ?? 'Admin') ?></div>
        <?php if ((int)($rs['show_customer'] ?? 1)): ?>
        <div class="receipt-meta">Customer: <?= htmlspecialchars($customerName ?? 'Pelanggan Umum') ?></div>
        <?php endif; ?>
        <div class="receipt-meta" style="display:flex;align-items:center;gap:6px;margin-top:4px">
          Bayar via:
          <span class="receipt-payment-badge <?= $payMethod ?>"><?= $payLabel ?></span>
        </div>

        <hr class="receipt-divider">

        <!-- Item-item -->
        <div class="receipt-items">
          <?php foreach($details as $d): ?>
          <div class="receipt-item">
            <div class="receipt-item-name"><?= htmlspecialchars($d['product_name']) ?></div>
            <div class="receipt-item-detail">
              <span><?= $d['quantity'] ?> x <?= formatRupiah($d['price']) ?></span>
              <span><strong><?= formatRupiah($d['subtotal']) ?></strong></span>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <hr class="receipt-divider">

        <!-- Totals -->
        <div class="receipt-total-row">
          <span>Subtotal</span>
          <span><?= formatRupiah($transaction['subtotal']) ?></span>
        </div>
        <?php if(($rs['show_discount'] ?? 1) && $transaction['discount'] > 0): ?>
        <div class="receipt-total-row">
          <span>Diskon</span>
          <span>-<?= formatRupiah($transaction['discount']) ?></span>
        </div>
        <?php endif; ?>
        <?php if(($rs['show_tax'] ?? 1) && $transaction['tax'] > 0): ?>
        <div class="receipt-total-row">
          <span>Pajak</span>
          <span><?= formatRupiah($transaction['tax']) ?></span>
        </div>
        <?php endif; ?>
        <div class="receipt-total-row grand">
          <span>TOTAL</span>
          <span><?= formatRupiah($transaction['total']) ?></span>
        </div>
        <div class="receipt-total-row payment">
          <span>Dibayar (<?= $payLabel ?>)</span>
          <span><?= formatRupiah($transaction['payment_amount']) ?></span>
        </div>
        <?php if($payMethod === 'cash' && $transaction['change_amount'] >= 0): ?>
        <div class="receipt-total-row payment">
          <span>Kembalian</span>
          <span><?= formatRupiah($transaction['change_amount']) ?></span>
        </div>
        <?php endif; ?>

        <hr class="receipt-divider">

        <!-- Footer -->
        <div class="receipt-footer-text">
          <?= nl2br(htmlspecialchars($rs['footer_text'] ?? 'Terima kasih atas kunjungan Anda!')) ?>
        </div>

      </div>
    </div>

    <!-- Buttons -->
    <div class="receipt-actions">
      <a href="<?= url('pos/receipt/'.$transaction['id']) ?>" target="_blank" class="btn btn-primary">
        <i class="fas fa-print"></i> Cetak Struk
      </a>
      <a href="<?= url('transactions') ?>" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
      </a>
    </div>

  </div>
</div>

<?php
$content = ob_get_clean();
$title = 'Detail Transaksi — ' . htmlspecialchars($transaction['invoice_number']);
include APP_PATH . 'Views/layouts/app.php';
?>