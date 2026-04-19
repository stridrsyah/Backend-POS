<?php ob_start(); ?>

<!-- Header -->
<div style="background:linear-gradient(135deg,#0f172a,#1e3a5f);border-radius:16px;padding:22px 26px;margin-bottom:20px;color:#fff;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px">
    <div>
        <h1 style="margin:0;font-size:20px;font-weight:700;display:flex;align-items:center;gap:10px">
            <i class="fas fa-cash-register"></i> Ringkasan Shift Hari Ini
        </h1>
        <p style="margin:4px 0 0;opacity:.75;font-size:12px">
            <?= date('l, d F Y', strtotime($today)) ?> — <?= $_SESSION['user_name'] ?>
        </p>
    </div>
    <button onclick="window.print()" class="btn btn-primary no-print" style="background:rgba(255,255,255,.2);border:1px solid rgba(255,255,255,.3)">
        <i class="fas fa-print"></i> Cetak Ringkasan
    </button>
</div>

<!-- Kartu Ringkasan -->
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;margin-bottom:20px">
    <div style="background:#fff;border-radius:12px;padding:18px;border:1px solid #e2e8f0;box-shadow:0 2px 8px rgba(0,0,0,.06)">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px">
            <div style="width:38px;height:38px;border-radius:10px;background:#dcfce7;display:flex;align-items:center;justify-content:center;color:#15803d;font-size:16px"><i class="fas fa-money-bill-wave"></i></div>
            <span style="font-size:11px;color:#64748b;font-weight:600">TOTAL PENDAPATAN</span>
        </div>
        <div style="font-size:20px;font-weight:700;color:#15803d"><?= formatRupiah($totalRevenue) ?></div>
    </div>
    <div style="background:#fff;border-radius:12px;padding:18px;border:1px solid #e2e8f0;box-shadow:0 2px 8px rgba(0,0,0,.06)">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px">
            <div style="width:38px;height:38px;border-radius:10px;background:#dbeafe;display:flex;align-items:center;justify-content:center;color:#1d4ed8;font-size:16px"><i class="fas fa-receipt"></i></div>
            <span style="font-size:11px;color:#64748b;font-weight:600">JUMLAH TRANSAKSI</span>
        </div>
        <div style="font-size:20px;font-weight:700;color:#1d4ed8"><?= $totalTrx ?></div>
    </div>
    <div style="background:#fff;border-radius:12px;padding:18px;border:1px solid #e2e8f0;box-shadow:0 2px 8px rgba(0,0,0,.06)">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px">
            <div style="width:38px;height:38px;border-radius:10px;background:#fef3c7;display:flex;align-items:center;justify-content:center;color:#b45309;font-size:16px"><i class="fas fa-tags"></i></div>
            <span style="font-size:11px;color:#64748b;font-weight:600">TOTAL DISKON</span>
        </div>
        <div style="font-size:20px;font-weight:700;color:#b45309"><?= formatRupiah($totalDiscount) ?></div>
    </div>
    <div style="background:#fff;border-radius:12px;padding:18px;border:1px solid #e2e8f0;box-shadow:0 2px 8px rgba(0,0,0,.06)">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px">
            <div style="width:38px;height:38px;border-radius:10px;background:#f3e8ff;display:flex;align-items:center;justify-content:center;color:#7c3aed;font-size:16px"><i class="fas fa-calculator"></i></div>
            <span style="font-size:11px;color:#64748b;font-weight:600">RATA-RATA/TRX</span>
        </div>
        <div style="font-size:20px;font-weight:700;color:#7c3aed">
            <?= $totalTrx > 0 ? formatRupiah($totalRevenue / $totalTrx) : 'Rp 0' ?>
        </div>
    </div>
</div>

<!-- Per Kasir (hanya admin/manager) -->
<?php if (!empty($perCashier) && count($perCashier) > 1): ?>
<div class="card" style="margin-bottom:20px">
    <div class="card-header"><h3 style="margin:0;font-size:15px"><i class="fas fa-users" style="color:#1d4ed8"></i> Ringkasan Per Kasir</h3></div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kasir</th>
                    <th style="text-align:center">Jml Transaksi</th>
                    <th style="text-align:right">Total Diskon</th>
                    <th style="text-align:right">Total Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($perCashier as $c): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($c['name']) ?></strong></td>
                    <td style="text-align:center"><?= $c['count'] ?></td>
                    <td style="text-align:right;color:#d97706"><?= formatRupiah($c['discount']) ?></td>
                    <td style="text-align:right;font-weight:700;color:#15803d"><?= formatRupiah($c['total']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- Daftar Transaksi Hari Ini -->
<div class="card">
    <div class="card-header">
        <h3 style="margin:0;font-size:15px"><i class="fas fa-list" style="color:#1d4ed8"></i> Daftar Transaksi Hari Ini</h3>
        <span style="font-size:12px;color:#64748b"><?= $totalTrx ?> transaksi</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Invoice</th>
                    <th>Waktu</th>
                    <th>Kasir</th>
                    <th style="text-align:right">Subtotal</th>
                    <th style="text-align:right">Diskon</th>
                    <th style="text-align:right">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($transactions)): $no = 1;
                    foreach ($transactions as $t): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><a href="<?= url('transactions/detail/' . $t['id']) ?>" style="color:#1d4ed8;font-weight:600"><?= htmlspecialchars($t['invoice_number']) ?></a></td>
                        <td><?= date('H:i', strtotime($t['transaction_date'])) ?></td>
                        <td><?= htmlspecialchars($t['cashier_name']) ?></td>
                        <td style="text-align:right"><?= formatRupiah($t['subtotal']) ?></td>
                        <td style="text-align:right;color:#d97706"><?= formatRupiah($t['discount']) ?></td>
                        <td style="text-align:right;font-weight:700"><?= formatRupiah($t['total']) ?></td>
                    </tr>
                <?php endforeach;
                else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center;padding:40px;color:#9ca3af">
                            <i class="fas fa-moon" style="font-size:36px;display:block;margin-bottom:10px"></i>
                            Belum ada transaksi hari ini
                        </td>
                    </tr>
                <?php endif; ?>
                <?php if (!empty($transactions)): ?>
                <tr style="font-weight:700;background:#f0fdf4;border-top:2px solid #bbf7d0">
                    <td colspan="4" style="text-align:right">TOTAL HARI INI:</td>
                    <td style="text-align:right"><?= formatRupiah(array_sum(array_column($transactions, 'subtotal'))) ?></td>
                    <td style="text-align:right;color:#d97706"><?= formatRupiah($totalDiscount) ?></td>
                    <td style="text-align:right;color:#15803d"><?= formatRupiah($totalRevenue) ?></td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<style>
@media print {
    .no-print, .sidebar, .topbar { display:none !important; }
    .main-content { margin-left:0 !important; }
    .page-body { padding:0 !important; }
    body { background:#fff; font-size:11px; }
}
</style>

<?php $content = ob_get_clean(); $title = 'Ringkasan Shift'; include APP_PATH . 'Views/layouts/app.php'; ?>
