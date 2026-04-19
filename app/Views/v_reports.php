<?php ob_start(); ?>
<div class="card">
    <h2 style="margin-bottom:30px">Laporan</h2>
    <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:20px">
        <a href="<?= url('reports/sales') ?>" class="card" style="text-decoration:none;color:#2c3e50;text-align:center;padding:40px">
            <i class="fas fa-chart-line" style="font-size:48px;color:#3498db;margin-bottom:15px"></i>
            <h3>Laporan Penjualan</h3>
        </a>
        <a href="<?= url('reports/stock') ?>" class="card" style="text-decoration:none;color:#2c3e50;text-align:center;padding:40px">
            <i class="fas fa-boxes" style="font-size:48px;color:#2ecc71;margin-bottom:15px"></i>
            <h3>Laporan Stok</h3>
        </a>
    </div>
</div>
<?php
$content = ob_get_clean();
$title = 'Laporan';
include APP_PATH . 'Views/layouts/app.php';
?>