<?php ob_start(); ?>
<div class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
        <h2><i class="fas fa-chart-line"></i> Laporan Penjualan</h2>
        <div style="display:flex;gap:8px;flex-wrap:wrap" class="no-print">
            <a href="<?= url('reports/exportExcel?start_date=' . $startDate . '&end_date=' . $endDate . '&type=transactions') ?>"
                class="btn btn-success" title="Export Transaksi ke Excel">
                <i class="fas fa-file-excel"></i> Excel Transaksi
            </a>
            <a href="<?= url('reports/exportExcel?start_date=' . $startDate . '&end_date=' . $endDate . '&type=supplier') ?>"
                class="btn btn-success" style="background:#16a34a" title="Export Per Supplier ke Excel">
                <i class="fas fa-file-excel"></i> Excel Supplier
            </a>
            <a href="<?= url('reports/exportPdf?start_date=' . $startDate . '&end_date=' . $endDate . '&type=transactions') ?>"
                class="btn btn-danger" title="Export Transaksi ke PDF">
                <i class="fas fa-file-pdf"></i> PDF Transaksi
            </a>
            <a href="<?= url('reports/exportPdf?start_date=' . $startDate . '&end_date=' . $endDate . '&type=supplier') ?>"
                class="btn btn-danger" style="background:#dc2626" title="Export Per Supplier ke PDF">
                <i class="fas fa-file-pdf"></i> PDF Supplier
            </a>
            <button onclick="window.print()" class="btn btn-primary">
                <i class="fas fa-print"></i> Print
            </button>
        </div>
    </div>

    <form method="GET" action="<?= url('reports/sales') ?>" style="display:flex;gap:10px;align-items:flex-end;margin-bottom:20px;flex-wrap:wrap" class="no-print">
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;color:#666">Dari Tanggal</label>
            <input type="date" name="start_date" value="<?= $startDate ?>" class="form-control" required>
        </div>
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;color:#666">Sampai Tanggal</label>
            <input type="date" name="end_date" value="<?= $endDate ?>" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-filter"></i> Filter
        </button>
        <a href="<?= url('reports/sales') ?>" class="btn btn-secondary">
            <i class="fas fa-redo"></i> Reset
        </a>
    </form>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:15px;margin-bottom:24px">
        <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:16px;text-align:center">
            <div style="font-size:12px;color:#16a34a;margin-bottom:4px">TOTAL PENDAPATAN</div>
            <div style="font-size:20px;font-weight:700;color:#15803d"><?= formatRupiah($totalRevenue) ?></div>
        </div>
        <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;padding:16px;text-align:center">
            <div style="font-size:12px;color:#2563eb;margin-bottom:4px">JUMLAH TRANSAKSI</div>
            <div style="font-size:20px;font-weight:700;color:#1d4ed8"><?= count($transactions) ?></div>
        </div>
        <div style="background:#fefce8;border:1px solid #fde68a;border-radius:10px;padding:16px;text-align:center">
            <div style="font-size:12px;color:#d97706;margin-bottom:4px">TOTAL PRODUK TERJUAL</div>
            <div style="font-size:20px;font-weight:700;color:#b45309">
                <?= !empty($soldBySupplier) ? array_sum(array_column($soldBySupplier, 'total_qty')) : 0 ?>
            </div>
        </div>
    </div>

    <div style="display:flex;gap:0;margin-bottom:20px;border-bottom:2px solid #e5e7eb" class="no-print">
        <button id="tabTrx" onclick="showTab('trx')" class="tab-btn"
            style="padding:10px 20px;border:none;background:none;cursor:pointer;font-weight:600;color:#3b5bdb;border-bottom:3px solid #3b5bdb;margin-bottom:-2px">
            <i class="fas fa-receipt"></i> Transaksi (<?= count($transactions) ?>)
        </button>
        <button id="tabSup" onclick="showTab('sup')" class="tab-btn"
            style="padding:10px 20px;border:none;background:none;cursor:pointer;color:#666;border-bottom:3px solid transparent;margin-bottom:-2px">
            <i class="fas fa-truck"></i> Per Supplier (<?= count($soldBySupplier) ?> produk)
        </button>
    </div>

    <div id="panelTrx">
        <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width:50px">No</th>
                    <th>Invoice</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Customer</th>
                    <th style="text-align:right">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($transactions)): ?>
                    <?php $no = 1; foreach ($transactions as $t): ?>
                        <tr>
                            <td style="text-align:center"><?= $no++ ?></td>
                            <td><strong><?= htmlspecialchars($t['invoice_number']) ?></strong></td>
                            <td><?= date('d/m/Y H:i', strtotime($t['transaction_date'])) ?></td>
                            <td><?= htmlspecialchars($t['cashier_name']) ?></td>
                            <td><?= htmlspecialchars($t['customer_name'] ?? 'Umum') ?></td>
                            <td style="font-weight:600;text-align:right"><?= formatRupiah($t['total']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr style="font-weight:700;background:#f8f9fa">
                        <td colspan="5" style="text-align:right">TOTAL:</td>
                        <td style="text-align:right"><?= formatRupiah($totalRevenue) ?></td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center;padding:40px;color:#888">
                            <i class="fas fa-inbox" style="font-size:40px;margin-bottom:10px;display:block"></i>
                            Tidak ada transaksi pada periode ini
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>

    <div id="panelSup" style="display:none">
        <?php if (!empty($soldBySupplier)): ?>
            <?php $currentSupplier = null; $supplierTotal = 0; $supplierQty = 0; ?>
            <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th style="width:50px">No</th>
                        <th>Supplier</th>
                        <th>Nama Produk</th>
                        <th style="text-align:right;width:120px">Harga Satuan</th>
                        <th style="text-align:center;width:100px">Qty Terjual</th>
                        <th style="text-align:center;width:80px">Satuan</th>
                        <th style="width:130px">Kasir</th>
                        <th style="text-align:right;width:150px">Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($soldBySupplier as $i => $row): ?>
                        <?php if ($currentSupplier !== $row['supplier_name']): ?>
                            <?php if ($currentSupplier !== null): ?>
                                <tr style="background:#fef3c7;font-weight:600">
                                    <td colspan="3" style="text-align:right;font-size:13px">Subtotal <?= htmlspecialchars($currentSupplier) ?>:</td>
                                    <td></td>
                                    <td style="text-align:center"><?= number_format($supplierQty, 0, ',', '.') ?></td>
                                    <td></td>
                                    <td></td>
                                    <td style="text-align:right"><?= formatRupiah($supplierTotal) ?></td>
                                </tr>
                            <?php $supplierTotal = 0; $supplierQty = 0; endif; ?>
                            <?php $currentSupplier = $row['supplier_name']; ?>
                            <tr style="background:#dbeafe">
                                <td colspan="8" style="font-weight:700;color:#1e40af;padding:8px 12px">
                                    <i class="fas fa-truck"></i> <?= htmlspecialchars($row['supplier_name']) ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                        <tr>
                            <td style="text-align:center"><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['supplier_name']) ?></td>
                            <td><?= htmlspecialchars($row['product_name']) ?></td>
                            <td style="text-align:right;font-weight:600;color:#2563eb"><?= formatRupiah($row['price']) ?></td>
                            <td style="font-weight:600;color:#059669;text-align:center"><?= number_format($row['total_qty'], 0, ',', '.') ?></td>
                            <td style="text-align:center"><?= htmlspecialchars($row['unit']) ?></td>
                            <td style="font-size:12px;color:#374151"><?= htmlspecialchars($row['cashier_name'] ?? '-') ?></td>
                            <td style="text-align:right"><?= formatRupiah($row['total_revenue']) ?></td>
                        </tr>
                        <?php $supplierTotal += $row['total_revenue']; $supplierQty += $row['total_qty']; ?>
                        <?php if ($i === array_key_last($soldBySupplier)): ?>
                            <tr style="background:#fef3c7;font-weight:600">
                                <td colspan="3" style="text-align:right;font-size:13px">Subtotal <?= htmlspecialchars($currentSupplier) ?>:</td>
                                <td></td>
                                <td style="text-align:center"><?= number_format($supplierQty, 0, ',', '.') ?></td>
                                <td></td>
                                <td></td>
                                <td style="text-align:right"><?= formatRupiah($supplierTotal) ?></td>
                            </tr>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <tr style="font-weight:700;background:#dcfce7">
                        <td colspan="3" style="text-align:right">GRAND TOTAL:</td>
                        <td></td>
                        <td style="text-align:center"><?= number_format(array_sum(array_column($soldBySupplier, 'total_qty')), 0, ',', '.') ?></td>
                        <td></td>
                        <td></td>
                        <td style="text-align:right"><?= formatRupiah(array_sum(array_column($soldBySupplier, 'total_revenue'))) ?></td>
                    </tr>
                </tbody>
            </table>
            </div>
        <?php else: ?>
            <div style="text-align:center;padding:40px;color:#888">
                <i class="fas fa-inbox" style="font-size:40px;margin-bottom:10px;display:block"></i>
                <p>Tidak ada data penjualan pada periode ini</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .tab-btn:hover { background: #f1f5f9; }
    @media print {
        .no-print { display: none !important; }
        #panelSup { display: block !important; }
        #panelTrx { display: block; }
        body { font-size: 11px; }
        table { page-break-inside: auto; }
        tr { page-break-inside: avoid; page-break-after: auto; }
    }
</style>

<script>
    function showTab(tab) {
        document.getElementById('panelTrx').style.display = tab === 'trx' ? 'block' : 'none';
        document.getElementById('panelSup').style.display = tab === 'sup' ? 'block' : 'none';
        document.getElementById('tabTrx').style.cssText += tab === 'trx' ? ';color:#3b5bdb;border-bottom:3px solid #3b5bdb' : ';color:#666;border-bottom:3px solid transparent';
        document.getElementById('tabSup').style.cssText += tab === 'sup' ? ';color:#3b5bdb;border-bottom:3px solid #3b5bdb' : ';color:#666;border-bottom:3px solid transparent';
    }
</script>

<?php $content = ob_get_clean(); $title = 'Laporan Penjualan'; include APP_PATH . 'Views/layouts/app.php'; ?>