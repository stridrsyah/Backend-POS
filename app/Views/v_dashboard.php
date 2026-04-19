<?php ob_start(); ?>

<style>
/* Stat card: ikon + teks sejajar di layar lebar, tumpuk di HP */
@media (min-width: 769px) {
    .stat-card { flex-direction: row; align-items: center; }
    .stat-value { font-size: 22px !important; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
}
@media (max-width: 480px) {
    .stat-card { flex-direction: column; align-items: flex-start; }
    .stat-value { font-size: 14px !important; white-space: normal; word-break: break-word; }
    .stat-label { font-size: 10px; }
}
</style>

<!-- Stat Cards -->
<div class="stat-cards">

    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="fas fa-box-open"></i>
        </div>
        <div class="stat-info">
            <div class="stat-value"><?= number_format($totalProducts) ?></div>
            <div class="stat-label">Total Produk</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon pink">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <div class="stat-value"><?= number_format($totalCustomers) ?></div>
            <div class="stat-label">Total Customer</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fas fa-wallet"></i>
        </div>
        <div class="stat-info">
            <div class="stat-value" style="font-size:18px"><?= formatRupiah($todayRevenue) ?></div>
            <div class="stat-label">Pendapatan Hari Ini</div>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fas fa-chart-line"></i>
        </div>
        <div class="stat-info">
            <div class="stat-value" style="font-size:18px"><?= formatRupiah($monthlyRevenue) ?></div>
            <div class="stat-label">Pendapatan Bulan Ini</div>
        </div>
    </div>

</div>

<!-- Dashboard Grid -->
<div class="dashboard-grid" style="display:grid;grid-template-columns:2fr 1fr;gap:24px;align-items:start">

    <!-- Transaksi Terbaru -->
    <div class="card" style="margin-bottom:0">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-receipt" style="color:var(--accent);margin-right:8px"></i>Transaksi Terbaru</span>
            <a href="<?= url('transactions') ?>" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-right"></i> Lihat Semua
            </a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Tanggal</th>
                        <th>Customer</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($recentTransactions)): ?>
                        <?php foreach ($recentTransactions as $t): ?>
                            <tr>
                                <td>
                                    <span style="font-weight:600;color:var(--accent)"><?= htmlspecialchars($t['invoice_number']) ?></span>
                                </td>
                                <td style="color:var(--text-light)">
                                    <?= date('d/m/Y H:i', strtotime($t['transaction_date'])) ?>
                                </td>
                                <td><?= htmlspecialchars($t['customer_name'] ?? 'Umum') ?></td>
                                <td>
                                    <span style="font-weight:700;color:#059669"><?= formatRupiah($t['total']) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" style="text-align:center;color:var(--text-light);padding:32px">
                                <i class="fas fa-inbox" style="font-size:24px;display:block;margin-bottom:8px"></i>
                                Belum ada transaksi
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Stok Menipis -->
    <div class="card" style="margin-bottom:0">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-exclamation-triangle" style="color:#f59e0b;margin-right:8px"></i>Stok Menipis</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($lowStockProducts)): ?>
                        <?php foreach ($lowStockProducts as $p): ?>
                            <tr>
                                <td style="font-weight:500"><?= htmlspecialchars($p['name']) ?></td>
                                <td>
                                    <span class="badge <?= $p['stock'] <= 3 ? 'badge-danger' : 'badge-warning' ?>">
                                        <?= $p['stock'] ?> pcs
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="2" style="text-align:center;color:var(--text-light);padding:32px">
                                <i class="fas fa-check-circle" style="font-size:24px;display:block;margin-bottom:8px;color:#10b981"></i>
                                Stok aman
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php
$content = ob_get_clean();
$title   = 'Dashboard';
include APP_PATH . 'Views/layouts/app.php';
?>