<?php ob_start();
$s = $summary;
$revenue  = floatval($s['total_pendapatan'] ?? 0);
$hpp      = floatval($s['total_hpp'] ?? 0);
$profit   = floatval($s['laba_kotor'] ?? 0);
$discount = floatval($s['total_diskon'] ?? 0);
$trxCount = intval($s['jumlah_transaksi'] ?? 0);
$margin   = $revenue > 0 ? round($profit / $revenue * 100, 1) : 0;
?>

<!-- Header -->
<div style="background:linear-gradient(135deg,#1e40af,#3b82f6);border-radius:16px;padding:22px 26px;margin-bottom:20px;color:#fff;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:14px">
    <div>
        <h1 style="margin:0;font-size:20px;font-weight:700;display:flex;align-items:center;gap:10px"><i class="fas fa-chart-line"></i> Laporan Laba / Rugi</h1>
        <p style="margin:4px 0 0;opacity:.8;font-size:12px">Analisis pendapatan, biaya pokok, dan laba bersih</p>
        <span style="background:rgba(255,255,255,.2);border-radius:20px;padding:3px 12px;font-size:11px;font-weight:600">
            📅 <?= date('d M Y', strtotime($startDate)) ?> – <?= date('d M Y', strtotime($endDate)) ?>
        </span>
    </div>
    <form method="GET" action="<?= url('reports/profit') ?>" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
        <input type="hidden" name="url" value="reports/profit">
        <input type="date" name="start_date" value="<?= $startDate ?>" style="padding:8px 12px;border-radius:8px;border:1px solid rgba(255,255,255,.4);background:rgba(255,255,255,.15);color:#fff;font-size:12px">
        <span style="opacity:.7;font-size:12px">s/d</span>
        <input type="date" name="end_date" value="<?= $endDate ?>" style="padding:8px 12px;border-radius:8px;border:1px solid rgba(255,255,255,.4);background:rgba(255,255,255,.15);color:#fff;font-size:12px">
        <button type="submit" style="padding:8px 16px;border-radius:8px;border:none;background:rgba(255,255,255,.25);color:#fff;font-size:12px;font-weight:600;cursor:pointer"><i class="fas fa-filter"></i> Filter</button>
    </form>
</div>

<!-- Ringkasan 4 Kartu -->
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-bottom:22px">
    <div style="background:#fff;border-radius:12px;padding:18px;border:1px solid #e2e8f0;box-shadow:0 2px 8px rgba(0,0,0,.06)">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px">
            <div style="width:38px;height:38px;border-radius:10px;background:#dbeafe;display:flex;align-items:center;justify-content:center;color:#1d4ed8;font-size:16px"><i class="fas fa-money-bill-wave"></i></div>
            <span style="font-size:11px;color:#64748b;font-weight:600">TOTAL PENDAPATAN</span>
        </div>
        <div style="font-size:20px;font-weight:700;color:#0f172a"><?= formatRupiah($revenue) ?></div>
        <div style="font-size:11px;color:#94a3b8;margin-top:4px"><?= $trxCount ?> transaksi</div>
    </div>
    <div style="background:#fff;border-radius:12px;padding:18px;border:1px solid #e2e8f0;box-shadow:0 2px 8px rgba(0,0,0,.06)">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px">
            <div style="width:38px;height:38px;border-radius:10px;background:#fee2e2;display:flex;align-items:center;justify-content:center;color:#dc2626;font-size:16px"><i class="fas fa-box"></i></div>
            <span style="font-size:11px;color:#64748b;font-weight:600">HARGA POKOK (HPP)</span>
        </div>
        <div style="font-size:20px;font-weight:700;color:#0f172a"><?= formatRupiah($hpp) ?></div>
        <div style="font-size:11px;color:#94a3b8;margin-top:4px">Harga beli × qty terjual</div>
    </div>
    <div style="background:#fff;border-radius:12px;padding:18px;border:1px solid #e2e8f0;box-shadow:0 2px 8px rgba(0,0,0,.06)">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px">
            <div style="width:38px;height:38px;border-radius:10px;background:<?= $profit >= 0 ? '#dcfce7' : '#fee2e2' ?>;display:flex;align-items:center;justify-content:center;color:<?= $profit >= 0 ? '#15803d' : '#dc2626' ?>;font-size:16px"><i class="fas fa-chart-line"></i></div>
            <span style="font-size:11px;color:#64748b;font-weight:600">LABA KOTOR</span>
        </div>
        <div style="font-size:20px;font-weight:700;color:<?= $profit >= 0 ? '#15803d' : '#dc2626' ?>"><?= formatRupiah($profit) ?></div>
        <div style="font-size:11px;color:#94a3b8;margin-top:4px">Pendapatan − HPP</div>
    </div>
    <div style="background:#fff;border-radius:12px;padding:18px;border:1px solid #e2e8f0;box-shadow:0 2px 8px rgba(0,0,0,.06)">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px">
            <div style="width:38px;height:38px;border-radius:10px;background:#fef3c7;display:flex;align-items:center;justify-content:center;color:#b45309;font-size:16px"><i class="fas fa-percentage"></i></div>
            <span style="font-size:11px;color:#64748b;font-weight:600">MARGIN LABA</span>
        </div>
        <div style="font-size:20px;font-weight:700;color:#b45309"><?= $margin ?>%</div>
        <div style="font-size:11px;color:#94a3b8;margin-top:4px">Dari total pendapatan</div>
    </div>
</div>

<!-- Tabel Harian -->
<div class="card" style="margin-bottom:20px">
    <div class="card-header">
        <h3 style="margin:0;font-size:15px"><i class="fas fa-calendar-alt" style="color:#1d4ed8"></i> Rincian Harian</h3>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th style="text-align:center">Transaksi</th>
                    <th style="text-align:right">Pendapatan</th>
                    <th style="text-align:right">HPP</th>
                    <th style="text-align:right">Diskon</th>
                    <th style="text-align:right">Laba Kotor</th>
                    <th style="text-align:right">Margin</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($daily)): ?>
                    <?php foreach ($daily as $d):
                        $dm = $d['total_pendapatan'] > 0 ? round($d['laba_kotor'] / $d['total_pendapatan'] * 100, 1) : 0;
                    ?>
                    <tr>
                        <td><?= date('d M Y', strtotime($d['tanggal'])) ?></td>
                        <td style="text-align:center"><?= $d['jumlah_transaksi'] ?></td>
                        <td style="text-align:right"><?= formatRupiah($d['total_pendapatan']) ?></td>
                        <td style="text-align:right;color:#dc2626"><?= formatRupiah($d['total_hpp']) ?></td>
                        <td style="text-align:right;color:#d97706"><?= formatRupiah($d['total_diskon']) ?></td>
                        <td style="text-align:right;font-weight:600;color:<?= $d['laba_kotor'] >= 0 ? '#15803d' : '#dc2626' ?>"><?= formatRupiah($d['laba_kotor']) ?></td>
                        <td style="text-align:right">
                            <span style="font-size:12px;font-weight:600;color:<?= $dm >= 20 ? '#15803d' : ($dm >= 10 ? '#d97706' : '#dc2626') ?>"><?= $dm ?>%</span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <tr style="font-weight:700;background:#f8fafc;border-top:2px solid #e2e8f0">
                        <td>TOTAL</td>
                        <td style="text-align:center"><?= $trxCount ?></td>
                        <td style="text-align:right"><?= formatRupiah($revenue) ?></td>
                        <td style="text-align:right;color:#dc2626"><?= formatRupiah($hpp) ?></td>
                        <td style="text-align:right;color:#d97706"><?= formatRupiah($discount) ?></td>
                        <td style="text-align:right;color:<?= $profit >= 0 ? '#15803d' : '#dc2626' ?>"><?= formatRupiah($profit) ?></td>
                        <td style="text-align:right;color:#b45309"><?= $margin ?>%</td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center;padding:40px;color:#94a3b8">
                            <i class="fas fa-inbox" style="font-size:36px;display:block;margin-bottom:10px"></i>
                            Belum ada data transaksi pada periode ini
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Tabel Per Produk -->
<div class="card">
    <div class="card-header">
        <h3 style="margin:0;font-size:15px"><i class="fas fa-box" style="color:#1d4ed8"></i> Laba Per Produk</h3>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th style="text-align:center">Qty Terjual</th>
                    <th style="text-align:right">Pendapatan</th>
                    <th style="text-align:right">HPP</th>
                    <th style="text-align:right">Laba</th>
                    <th style="text-align:right">Margin</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($byProduct)): $no = 1;
                    foreach ($byProduct as $bp):
                        $bm = $bp['pendapatan'] > 0 ? round($bp['laba'] / $bp['pendapatan'] * 100, 1) : 0;
                ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><strong><?= htmlspecialchars($bp['product_name']) ?></strong> <span style="color:#9ca3af;font-size:11px"><?= $bp['unit'] ?></span></td>
                        <td style="text-align:center"><?= number_format($bp['qty_terjual']) ?></td>
                        <td style="text-align:right"><?= formatRupiah($bp['pendapatan']) ?></td>
                        <td style="text-align:right;color:#dc2626"><?= formatRupiah($bp['hpp']) ?></td>
                        <td style="text-align:right;font-weight:600;color:<?= $bp['laba'] >= 0 ? '#15803d' : '#dc2626' ?>"><?= formatRupiah($bp['laba']) ?></td>
                        <td style="text-align:right">
                            <span style="font-size:12px;font-weight:600;color:<?= $bm >= 20 ? '#15803d' : ($bm >= 10 ? '#d97706' : '#dc2626') ?>"><?= $bm ?>%</span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" style="text-align:center;padding:30px;color:#94a3b8">Belum ada data</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $content = ob_get_clean(); $title = 'Laporan Laba/Rugi'; include APP_PATH . 'Views/layouts/app.php'; ?>
