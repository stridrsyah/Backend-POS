<?php ob_start(); ?>

<style>
/* ============================================================
   TOP PRODUCTS PAGE — Responsive
   ============================================================ */
:root {
    --gold:   #f59e0b;
    --silver: #94a3b8;
    --bronze: #cd7f32;
}

.tp-header-card {
    background: linear-gradient(135deg, #1a73e8, #1557b0);
    border-radius: 16px;
    padding: 20px 24px;
    margin-bottom: 20px;
    color: white;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
}
.tp-header-card h1 {
    font-size: 18px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 10px;
}
.tp-header-card p {
    font-size: 12px;
    opacity: 0.8;
    margin-top: 3px;
}
.tp-filter-form {
    display: flex;
    gap: 8px;
    align-items: center;
    flex-wrap: wrap;
}
.tp-filter-form input[type="date"] {
    padding: 8px 12px;
    border-radius: 8px;
    border: 1px solid rgba(255,255,255,0.4);
    background: rgba(255,255,255,0.15);
    color: white;
    font-size: 12px;
    font-family: inherit;
}
.tp-filter-form input[type="date"]::-webkit-calendar-picker-indicator {
    filter: invert(1);
}
.tp-filter-form button {
    padding: 8px 16px;
    border-radius: 8px;
    border: none;
    background: rgba(255,255,255,0.25);
    color: white;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: background .2s;
}
.tp-filter-form button:hover { background: rgba(255,255,255,0.35); }

/* Stats bar */
.tp-stats-bar {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 20px;
}
.tp-stat {
    background: white;
    border-radius: 12px;
    padding: 16px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    text-align: center;
}
.tp-stat-icon {
    width: 40px; height: 40px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
    margin: 0 auto 8px;
}
.tp-stat-icon.blue   { background: #dbeafe; color: #1d4ed8; }
.tp-stat-icon.green  { background: #dcfce7; color: #15803d; }
.tp-stat-icon.yellow { background: #fef3c7; color: #b45309; }
.tp-stat-icon.purple { background: #f3e8ff; color: #7c3aed; }
.tp-stat-val {
    font-size: 18px; font-weight: 700; color: #0f172a;
    line-height: 1.2;
}
.tp-stat-lbl {
    font-size: 11px; color: #64748b; margin-top: 2px;
}

/* Chart section */
.tp-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}
.tp-chart-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
}
.tp-chart-title {
    font-size: 14px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.tp-chart-title i { color: #1a73e8; }

/* Horizontal bar chart */
.tp-bar-list { list-style: none; padding: 0; margin: 0; }
.tp-bar-item {
    margin-bottom: 12px;
}
.tp-bar-label {
    display: flex;
    justify-content: space-between;
    font-size: 12px;
    margin-bottom: 5px;
}
.tp-bar-name {
    font-weight: 600;
    color: #1c2b4a;
    display: flex;
    align-items: center;
    gap: 6px;
    max-width: 70%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.tp-bar-val { color: #475569; font-family: monospace; flex-shrink: 0; }
.tp-bar-track {
    height: 8px;
    background: #f1f5f9;
    border-radius: 4px;
    overflow: hidden;
}
.tp-bar-fill {
    height: 100%;
    border-radius: 4px;
    background: linear-gradient(90deg, #1a73e8, #4f9ef8);
    transition: width .6s cubic-bezier(.4,0,.2,1);
}
.tp-bar-fill.revenue { background: linear-gradient(90deg, #059669, #34d399); }

/* Rank medals */
.rank-medal {
    font-size: 14px;
    flex-shrink: 0;
}

/* Table */
.tp-table-card {
    background: white;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    overflow: hidden;
    margin-bottom: 20px;
}
.tp-table-header {
    padding: 16px 20px;
    border-bottom: 1px solid #e2e8f0;
    font-size: 14px;
    font-weight: 700;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    justify-content: space-between;
}
.tp-table-header i { color: #1a73e8; }

.tp-table-wrap { overflow-x: auto; }
.tp-table { width: 100%; border-collapse: collapse; }
.tp-table th {
    background: #f8fafc;
    padding: 10px 16px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #64748b;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
    white-space: nowrap;
}
.tp-table td {
    padding: 12px 16px;
    font-size: 13px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}
.tp-table tr:last-child td { border-bottom: none; }
.tp-table tr:hover td { background: #f8fafc; }

.rank-cell {
    font-weight: 700;
    font-size: 14px;
    text-align: center;
    width: 40px;
}
.rank-1 { color: var(--gold); }
.rank-2 { color: var(--silver); }
.rank-3 { color: var(--bronze); }
.rank-n { color: #94a3b8; }

.product-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #f1f5f9;
    border-radius: 20px;
    padding: 4px 10px;
    font-size: 12px;
    font-weight: 600;
    color: #1c2b4a;
}

/* Period badge */
.period-badge {
    display: inline-block;
    background: rgba(255,255,255,0.2);
    border: 1px solid rgba(255,255,255,0.3);
    border-radius: 20px;
    padding: 3px 10px;
    font-size: 11px;
    font-weight: 600;
}

/* Empty state */
.tp-empty {
    text-align: center;
    padding: 60px 20px;
    color: #94a3b8;
}
.tp-empty i { font-size: 48px; display: block; margin-bottom: 14px; }
.tp-empty p { font-size: 14px; }

/* ── RESPONSIVE ── */
@media (max-width: 900px) {
    .tp-grid { grid-template-columns: 1fr; }
    .tp-stats-bar { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 600px) {
    .tp-header-card {
        flex-direction: column;
        align-items: flex-start;
    }
    .tp-header-card h1 { font-size: 15px; }
    .tp-filter-form { width: 100%; }
    .tp-filter-form input[type="date"] { flex: 1; min-width: 0; }
    .tp-stats-bar { grid-template-columns: repeat(2, 1fr); gap: 10px; }
    .tp-stat { padding: 12px; }
    .tp-stat-val { font-size: 15px; }
    .tp-table th, .tp-table td { padding: 8px 12px; }
    .tp-table th:nth-child(4), .tp-table td:nth-child(4) { display: none; } /* hide unit on small */
}
@media (max-width: 400px) {
    .tp-stats-bar { grid-template-columns: 1fr 1fr; gap: 8px; }
    .tp-stat-icon { width: 32px; height: 32px; font-size: 14px; }
    .tp-stat-val { font-size: 13px; }
}
</style>

<?php
$topProducts  = $topProducts ?? [];
$totalTrx     = $totalTransactions ?? 0;
$totalRevenue = $grandRevenue ?? 0;
$totalItems   = array_sum(array_column($topProducts, 'total_qty'));
$uniqueProds  = count($topProducts);
$maxQty       = !empty($topProducts) ? max(array_column($topProducts, 'total_qty')) : 1;
$maxRev       = !empty($topProducts) ? max(array_column($topProducts, 'total_revenue')) : 1;

function rankIcon($i) {
    if ($i===0) return '🥇';
    if ($i===1) return '🥈';
    if ($i===2) return '🥉';
    return '#'.($i+1);
}
?>

<!-- Header -->
<div class="tp-header-card">
    <div>
        <h1><i class="fas fa-trophy"></i> Produk Terlaris</h1>
        <p>Analisis produk berdasarkan jumlah terjual & pendapatan</p>
        <span class="period-badge">📅 <?= date('d M Y', strtotime($startDate)) ?> – <?= date('d M Y', strtotime($endDate)) ?></span>
    </div>
    <form method="GET" action="<?= url('reports/top_products') ?>" class="tp-filter-form">
        <input type="hidden" name="url" value="reports/top_products">
        <input type="date" name="start_date" value="<?= $startDate ?>">
        <span style="opacity:.7;font-size:12px">s/d</span>
        <input type="date" name="end_date" value="<?= $endDate ?>">
        <button type="submit"><i class="fas fa-filter"></i> Filter</button>
    </form>
</div>

<!-- Stats Bar -->
<div class="tp-stats-bar">
    <div class="tp-stat">
        <div class="tp-stat-icon blue"><i class="fas fa-box"></i></div>
        <div class="tp-stat-val"><?= number_format($uniqueProds) ?></div>
        <div class="tp-stat-lbl">Produk Terjual</div>
    </div>
    <div class="tp-stat">
        <div class="tp-stat-icon green"><i class="fas fa-shopping-bag"></i></div>
        <div class="tp-stat-val"><?= number_format($totalItems) ?></div>
        <div class="tp-stat-lbl">Total Item</div>
    </div>
    <div class="tp-stat">
        <div class="tp-stat-icon yellow"><i class="fas fa-receipt"></i></div>
        <div class="tp-stat-val"><?= number_format($totalTrx) ?></div>
        <div class="tp-stat-lbl">Transaksi</div>
    </div>
    <div class="tp-stat">
        <div class="tp-stat-icon purple"><i class="fas fa-wallet"></i></div>
        <div class="tp-stat-val" style="font-size:14px"><?= formatRupiah($totalRevenue) ?></div>
        <div class="tp-stat-lbl">Total Pendapatan</div>
    </div>
</div>

<?php if (empty($topProducts)): ?>
<div class="tp-table-card">
    <div class="tp-empty">
        <i class="fas fa-chart-bar"></i>
        <p>Belum ada data penjualan untuk periode ini.<br><small>Coba ubah rentang tanggal di atas.</small></p>
    </div>
</div>
<?php else: ?>

<!-- Charts side by side -->
<div class="tp-grid">
    <!-- Chart: By Qty -->
    <div class="tp-chart-card">
        <div class="tp-chart-title"><i class="fas fa-sort-amount-down"></i> Top 10 — Terbanyak Terjual (Qty)</div>
        <ul class="tp-bar-list">
            <?php foreach(array_slice($topProducts,0,10) as $i=>$p): ?>
            <li class="tp-bar-item">
                <div class="tp-bar-label">
                    <span class="tp-bar-name">
                        <span class="rank-medal"><?= rankIcon($i) ?></span>
                        <?= htmlspecialchars($p['name']) ?>
                    </span>
                    <span class="tp-bar-val"><?= number_format($p['total_qty']) ?> pcs</span>
                </div>
                <div class="tp-bar-track">
                    <div class="tp-bar-fill" style="width:<?= round($p['total_qty']/$maxQty*100) ?>%"></div>
                </div>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- Chart: By Revenue -->
    <div class="tp-chart-card">
        <div class="tp-chart-title"><i class="fas fa-coins"></i> Top 10 — Tertinggi Pendapatan</div>
        <ul class="tp-bar-list">
            <?php 
            $byRev = $topProducts;
            usort($byRev, fn($a,$b)=>$b['total_revenue']<=>$a['total_revenue']);
            foreach(array_slice($byRev,0,10) as $i=>$p): ?>
            <li class="tp-bar-item">
                <div class="tp-bar-label">
                    <span class="tp-bar-name">
                        <span class="rank-medal"><?= rankIcon($i) ?></span>
                        <?= htmlspecialchars($p['name']) ?>
                    </span>
                    <span class="tp-bar-val"><?= 'Rp'.number_format($p['total_revenue']/1000,0,',','.') ?>K</span>
                </div>
                <div class="tp-bar-track">
                    <div class="tp-bar-fill revenue" style="width:<?= round($p['total_revenue']/$maxRev*100) ?>%"></div>
                </div>
            </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<!-- Full Table -->
<div class="tp-table-card">
    <div class="tp-table-header">
        <span><i class="fas fa-table"></i> Tabel Lengkap Semua Produk Terjual</span>
        <span style="font-size:12px;color:#64748b"><?= count($topProducts) ?> produk</span>
    </div>
    <div class="tp-table-wrap">
        <table class="tp-table">
            <thead>
                <tr>
                    <th style="text-align:center">Rank</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th>Qty Terjual</th>
                    <th>Pendapatan</th>
                    <th>% dari Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($topProducts as $i=>$p): 
                    $pct = $totalItems > 0 ? round($p['total_qty']/$totalItems*100,1) : 0;
                ?>
                <tr>
                    <td class="rank-cell <?= $i<3?'rank-'.($i+1):'rank-n' ?>">
                        <?= $i===0?'🥇':($i===1?'🥈':($i===2?'🥉':'#'.($i+1))) ?>
                    </td>
                    <td>
                        <span class="product-chip">
                            <i class="fas fa-box" style="font-size:10px;color:#64748b"></i>
                            <?= htmlspecialchars($p['name']) ?>
                        </span>
                    </td>
                    <td><span style="font-size:11px;color:#64748b"><?= htmlspecialchars($p['category_name'] ?? '-') ?></span></td>
                    <td><span style="font-size:11px;color:#64748b"><?= htmlspecialchars($p['unit'] ?? 'pcs') ?></span></td>
                    <td>
                        <strong style="color:#1a73e8"><?= number_format($p['total_qty']) ?></strong>
                    </td>
                    <td>
                        <strong style="color:#059669"><?= formatRupiah($p['total_revenue']) ?></strong>
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px">
                            <div style="flex:1;height:6px;background:#f1f5f9;border-radius:3px;min-width:50px">
                                <div style="height:100%;width:<?= $pct ?>%;background:#1a73e8;border-radius:3px"></div>
                            </div>
                            <span style="font-size:11px;font-weight:600;color:#475569;white-space:nowrap"><?= $pct ?>%</span>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php endif; ?>

<?php
$content = ob_get_clean();
$title = 'Produk Terlaris';
include APP_PATH . 'Views/layouts/app.php';
?>
