<?php ob_start(); ?>
<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
        <h2><i class="fas fa-boxes"></i> Laporan Stok Produk</h2>
        <div style="display:flex;gap:8px">
            <a href="<?= url('reports/exportStockExcel') ?>" class="btn btn-success"><i class="fas fa-file-excel"></i> Export Excel</a>
            <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Print</button>
        </div>
    </div>
    <div class="table-wrap">
    <table>
        <thead><tr><th>No</th><th>Barcode</th><th>Nama Produk</th><th>Supplier</th><th>Kategori</th><th>Stok</th><th>Harga Beli</th><th>Harga Jual</th><th>Nilai Stok</th></tr></thead>
        <tbody>
        <?php $no=1; $totalValue=0; foreach($products as $p): $sv=$p['stock']*$p['purchase_price']; $totalValue+=$sv; ?>
        <tr <?= $p['stock']<=$p['min_stock']?'style="background:#fff5f5"':'' ?>>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($p['barcode']) ?></td>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td><?= htmlspecialchars($p['supplier_name'] ?? '-') ?></td>
            <td><?= htmlspecialchars($p['category_name']??'-') ?></td>
            <td><?= $p['stock'] <= $p['min_stock'] ? '<span style="color:#dc3545;font-weight:600">'.$p['stock'].'</span>' : $p['stock'] ?> <?= htmlspecialchars($p['unit']) ?></td>
            <td><?= formatRupiah($p['purchase_price']) ?></td>
            <td><?= formatRupiah($p['selling_price']) ?></td>
            <td><?= formatRupiah($sv) ?></td>
        </tr>
        <?php endforeach; ?>
        <tr style="font-weight:700;background:#f8f9fa"><td colspan="8" style="text-align:right">TOTAL NILAI STOK:</td><td><?= formatRupiah($totalValue) ?></td></tr>
        </tbody>
    </table>
    </div>
    <p style="font-size:12px;color:#888;margin-top:8px"><i class="fas fa-exclamation-circle" style="color:#dc3545"></i> Baris merah = stok di bawah batas minimum</p>
</div>
<?php $content=ob_get_clean(); $title='Laporan Stok'; include APP_PATH.'Views/layouts/app.php'; ?>
