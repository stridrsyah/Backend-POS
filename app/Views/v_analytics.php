<?php ob_start(); ?>

<style>
:root {
    --c1: #1a73e8; --c2: #10b981; --c3: #f59e0b; --c4: #8b5cf6;
    --c5: #ef4444; --c6: #06b6d4; --c7: #ec4899; --c8: #84cc16;
}
.analytics-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}
.analytics-full { grid-column: 1 / -1; }
.stat-cards {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 20px;
}
@media (max-width: 900px) {
    .analytics-grid { grid-template-columns: 1fr; }
    .stat-cards { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 500px) {
    .stat-cards { grid-template-columns: 1fr 1fr; gap: 10px; }
}
.stat-card {
    background: #fff;
    border-radius: 14px;
    padding: 18px 16px;
    box-shadow: 0 2px 12px rgba(26,115,232,.1);
    border: 1px solid #e2e8f0;
    display: flex;
    flex-direction: column;
    gap: 6px;
    position: relative;
    overflow: hidden;
}
.stat-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0;
    width: 4px;
    height: 100%;
    background: var(--color, var(--c1));
    border-radius: 4px 0 0 4px;
}
.stat-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: var(--color-lt, #eff6ff);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--color, var(--c1));
    font-size: 16px;
    margin-bottom: 4px;
}
.stat-label { font-size: 11px; color: #6b7a99; font-weight: 500; }
.stat-value { font-size: 18px; font-weight: 800; color: #1c2b4a; line-height: 1; }
.stat-sub { font-size: 11px; color: #6b7a99; }
.chart-card {
    background: #fff;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 2px 16px rgba(26,115,232,.09);
    border: 1px solid #e2e8f0;
}
.chart-card h3 {
    font-size: 13px;
    font-weight: 700;
    color: #1c2b4a;
    margin: 0 0 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.chart-card h3 i { color: var(--c1); }
.chart-wrap { position: relative; }
canvas { max-width: 100%; }
.period-tabs {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}
.period-tab {
    padding: 6px 14px;
    border-radius: 20px;
    border: 1.5px solid #d0daea;
    background: #fff;
    color: #6b7a99;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: all .2s;
}
.period-tab.active, .period-tab:hover {
    background: var(--c1);
    border-color: var(--c1);
    color: #fff;
}
.top-products-list { list-style: none; padding: 0; margin: 0; }
.tp-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 0;
    border-bottom: 1px solid #f1f5f9;
}
.tp-item:last-child { border-bottom: none; }
.tp-rank {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: var(--c1);
    color: #fff;
    font-size: 10px;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.tp-rank.gold   { background: #f59e0b; }
.tp-rank.silver { background: #94a3b8; }
.tp-rank.bronze { background: #b45309; }
.tp-name { flex: 1; font-size: 12px; font-weight: 600; color: #1c2b4a; }
.tp-sub  { font-size: 10px; color: #6b7a99; }
.tp-rev  { font-size: 12px; font-weight: 700; color: var(--c2); white-space: nowrap; }
.bar-track {
    height: 6px;
    background: #f1f5f9;
    border-radius: 3px;
    margin-top: 4px;
    overflow: hidden;
}
.bar-fill {
    height: 100%;
    border-radius: 3px;
    background: linear-gradient(90deg, var(--c1), var(--c2));
    transition: width .6s ease;
}
.insight-box {
    background: linear-gradient(135deg, #eff6ff, #dbeafe);
    border: 1px solid #bfdbfe;
    border-radius: 12px;
    padding: 14px 16px;
    font-size: 12px;
    color: #1e40af;
    margin-top: 16px;
    display: flex;
    gap: 10px;
    align-items: flex-start;
}
.insight-box i { color: var(--c1); font-size: 16px; flex-shrink: 0; margin-top: 1px; }
</style>

<?php
$fmt = fn($n) => 'Rp ' . number_format($n, 0, ',', '.');
$totalRev   = array_sum(array_column($dailySales, 'total_penjualan'));
$totalTrx   = array_sum(array_column($dailySales, 'jumlah_transaksi'));
$avgTrx     = $totalTrx > 0 ? $totalRev / $totalTrx : 0;
$totalProfit = ($summary['laba_kotor'] ?? 0);
$margin     = $totalRev > 0 ? ($totalProfit / $totalRev * 100) : 0;

// Prepare JS data
$jsDaily    = json_encode($dailySales);
$jsCategory = json_encode($byCategory);
$jsPayment  = json_encode($byPayment);
$jsHourly   = json_encode($hourlyPattern);
$jsTop      = json_encode($topProducts);
?>

<!-- Period Tabs -->
<div class="period-tabs">
    <?php foreach ([7=>'7 Hari',14=>'14 Hari',30=>'30 Hari',60=>'2 Bulan',90=>'3 Bulan'] as $d=>$label): ?>
        <a href="?url=analytics&period=<?= $d ?>"
           class="period-tab <?= (int)$period === $d ? 'active' : '' ?>"><?= $label ?></a>
    <?php endforeach; ?>
</div>

<!-- Stat Cards -->
<div class="stat-cards">
    <div class="stat-card" style="--color:#1a73e8;--color-lt:#eff6ff">
        <div class="stat-icon"><i class="fas fa-chart-line"></i></div>
        <div class="stat-label">Total Penjualan</div>
        <div class="stat-value"><?= $fmt($totalRev) ?></div>
        <div class="stat-sub"><?= $period ?> hari terakhir · <?= number_format($totalTrx) ?> transaksi</div>
    </div>
    <div class="stat-card" style="--color:#10b981;--color-lt:#d1fae5">
        <div class="stat-icon"><i class="fas fa-hand-holding-usd"></i></div>
        <div class="stat-label">Laba Kotor</div>
        <div class="stat-value"><?= $fmt($totalProfit) ?></div>
        <div class="stat-sub">Margin: <?= number_format($margin, 1) ?>%</div>
    </div>
    <div class="stat-card" style="--color:#f59e0b;--color-lt:#fef3c7">
        <div class="stat-icon"><i class="fas fa-receipt"></i></div>
        <div class="stat-label">Rata-rata Transaksi</div>
        <div class="stat-value"><?= $fmt($avgTrx) ?></div>
        <div class="stat-sub">Per transaksi</div>
    </div>
    <div class="stat-card" style="--color:#8b5cf6;--color-lt:#ede9fe">
        <div class="stat-icon"><i class="fas fa-boxes"></i></div>
        <div class="stat-label">Item Terjual</div>
        <div class="stat-value"><?= number_format($summary['total_item_terjual'] ?? 0) ?></div>
        <div class="stat-sub">unit produk</div>
    </div>
</div>

<!-- Charts Grid -->
<div class="analytics-grid">

    <!-- Grafik Penjualan Harian -->
    <div class="chart-card analytics-full">
        <h3><i class="fas fa-chart-area"></i> Tren Penjualan Harian</h3>
        <div class="chart-wrap" style="height:240px">
            <canvas id="chartDaily"></canvas>
        </div>
    </div>

    <!-- Top Produk -->
    <div class="chart-card">
        <h3><i class="fas fa-trophy"></i> Top 10 Produk Terlaris</h3>
        <ul class="top-products-list" id="topProductsList"></ul>
    </div>

    <!-- Per Kategori -->
    <div class="chart-card">
        <h3><i class="fas fa-tags"></i> Penjualan per Kategori</h3>
        <div class="chart-wrap" style="height:220px">
            <canvas id="chartCategory"></canvas>
        </div>
    </div>

    <!-- Metode Pembayaran -->
    <div class="chart-card">
        <h3><i class="fas fa-credit-card"></i> Metode Pembayaran</h3>
        <div class="chart-wrap" style="height:220px">
            <canvas id="chartPayment"></canvas>
        </div>
    </div>

    <!-- Pola Transaksi per Jam -->
    <div class="chart-card">
        <h3><i class="fas fa-clock"></i> Pola Transaksi per Jam</h3>
        <div class="chart-wrap" style="height:200px">
            <canvas id="chartHourly"></canvas>
        </div>
        <div class="insight-box" id="peakInsight">
            <i class="fas fa-lightbulb"></i>
            <span id="peakInsightText">Menghitung jam tersibuk...</span>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const COLORS = ['#1a73e8','#10b981','#f59e0b','#8b5cf6','#ef4444','#06b6d4','#ec4899','#84cc16','#f97316','#64748b'];

const rawDaily    = <?= $jsDaily ?>;
const rawCategory = <?= $jsCategory ?>;
const rawPayment  = <?= $jsPayment ?>;
const rawHourly   = <?= $jsHourly ?>;
const rawTop      = <?= $jsTop ?>;

// Format Rupiah
const rp = n => 'Rp ' + Math.floor(n).toString().replace(/(\d)(?=(\d{3})+(?!\d))/g,'$1.');

/* ── Daily Sales Chart ── */
const dailyLabels = rawDaily.map(d => {
    const dt = new Date(d.tanggal);
    return dt.toLocaleDateString('id-ID', {day:'2-digit', month:'short'});
});

new Chart(document.getElementById('chartDaily'), {
    type: 'line',
    data: {
        labels: dailyLabels,
        datasets: [
            {
                label: 'Penjualan (Rp)',
                data: rawDaily.map(d => d.total_penjualan),
                borderColor: '#1a73e8',
                backgroundColor: 'rgba(26,115,232,0.08)',
                borderWidth: 2.5,
                pointRadius: 3,
                pointHoverRadius: 6,
                fill: true,
                tension: 0.4,
                yAxisID: 'y',
            },
            {
                label: 'Jumlah Transaksi',
                data: rawDaily.map(d => d.jumlah_transaksi),
                borderColor: '#10b981',
                backgroundColor: 'transparent',
                borderWidth: 2,
                pointRadius: 3,
                borderDash: [4, 3],
                fill: false,
                tension: 0.4,
                yAxisID: 'y1',
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: { position: 'top', labels: { font: { size: 11 } } },
            tooltip: {
                callbacks: {
                    label: ctx => ctx.datasetIndex === 0
                        ? ' ' + rp(ctx.raw)
                        : ' ' + ctx.raw + ' transaksi'
                }
            }
        },
        scales: {
            x: { grid: { display: false }, ticks: { font: { size: 10 } } },
            y: {
                position: 'left',
                grid: { color: '#f1f5f9' },
                ticks: { font: { size: 10 }, callback: v => rp(v) }
            },
            y1: {
                position: 'right',
                grid: { display: false },
                ticks: { font: { size: 10 } }
            }
        }
    }
});

/* ── Top Products List ── */
const maxRev = rawTop.length ? rawTop[0].total_revenue : 1;
const rankClass = i => i === 0 ? 'gold' : i === 1 ? 'silver' : i === 2 ? 'bronze' : '';
const list = document.getElementById('topProductsList');
rawTop.slice(0,10).forEach((p, i) => {
    const pct = Math.round(p.total_revenue / maxRev * 100);
    list.innerHTML += `
    <li class="tp-item">
        <div class="tp-rank ${rankClass(i)}">${i+1}</div>
        <div style="flex:1;min-width:0">
            <div class="tp-name">${p.product_name || p.name}</div>
            <div class="tp-sub">${p.total_qty || p.total_sold} terjual</div>
            <div class="bar-track"><div class="bar-fill" style="width:${pct}%"></div></div>
        </div>
        <div class="tp-rev">${rp(p.total_revenue)}</div>
    </li>`;
});
if (!rawTop.length) list.innerHTML = '<li style="text-align:center;padding:20px;color:#94a3b8;font-size:13px"><i class="fas fa-inbox"></i><br>Belum ada data</li>';

/* ── Category Doughnut ── */
if (rawCategory.length) {
    new Chart(document.getElementById('chartCategory'), {
        type: 'doughnut',
        data: {
            labels: rawCategory.map(c => c.kategori),
            datasets: [{
                data: rawCategory.map(c => c.total_penjualan),
                backgroundColor: COLORS,
                borderWidth: 2,
                borderColor: '#fff',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '60%',
            plugins: {
                legend: { position: 'right', labels: { font: { size: 10 }, boxWidth: 12 } },
                tooltip: { callbacks: { label: ctx => ' ' + rp(ctx.raw) } }
            }
        }
    });
} else {
    document.getElementById('chartCategory').parentElement.innerHTML = '<p style="text-align:center;color:#94a3b8;padding:40px 0">Belum ada data kategori</p>';
}

/* ── Payment Method Bar ── */
if (rawPayment.length) {
    const payLabels = { cash: 'Tunai', card: 'Kartu', transfer: 'Transfer', qris: 'QRIS' };
    new Chart(document.getElementById('chartPayment'), {
        type: 'bar',
        data: {
            labels: rawPayment.map(p => payLabels[p.payment_method] || p.payment_method),
            datasets: [{
                label: 'Total (Rp)',
                data: rawPayment.map(p => p.total_nilai),
                backgroundColor: COLORS,
                borderRadius: 8,
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: ctx => ' ' + rp(ctx.raw) + ' (' + rawPayment[ctx.dataIndex].jumlah + ' trx)' } }
            },
            scales: {
                x: { grid: { display: false }, ticks: { font: { size: 11 } } },
                y: { grid: { color: '#f1f5f9' }, ticks: { font: { size: 10 }, callback: v => rp(v) } }
            }
        }
    });
} else {
    document.getElementById('chartPayment').parentElement.innerHTML = '<p style="text-align:center;color:#94a3b8;padding:40px 0">Belum ada data pembayaran</p>';
}

/* ── Hourly Pattern ── */
if (rawHourly.length) {
    // Fill all 24 hours
    const hourData = Array(24).fill(0);
    const hourTrx  = Array(24).fill(0);
    rawHourly.forEach(h => {
        hourData[h.jam] = h.total_penjualan;
        hourTrx[h.jam]  = h.jumlah_transaksi;
    });
    const hourLabels = Array.from({length:24}, (_,i) => i.toString().padStart(2,'0') + ':00');

    new Chart(document.getElementById('chartHourly'), {
        type: 'bar',
        data: {
            labels: hourLabels,
            datasets: [{
                label: 'Transaksi',
                data: hourTrx,
                backgroundColor: hourTrx.map((v,i) => {
                    const max = Math.max(...hourTrx);
                    return v === max ? '#1a73e8' : 'rgba(26,115,232,0.25)';
                }),
                borderRadius: 4,
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: ctx => ' ' + ctx.raw + ' transaksi · ' + rp(hourData[ctx.dataIndex]) } }
            },
            scales: {
                x: { grid: { display: false }, ticks: { font: { size: 9 }, maxRotation: 0 } },
                y: { grid: { color: '#f1f5f9' }, ticks: { font: { size: 10 } } }
            }
        }
    });

    // Peak hour insight
    const peakHour = hourTrx.indexOf(Math.max(...hourTrx));
    const peakCount = hourTrx[peakHour];
    const slowHour  = hourTrx.indexOf(Math.min(...hourTrx.filter(v=>v>0)));
    if (peakCount > 0) {
        document.getElementById('peakInsightText').innerHTML =
            '⚡ Jam tersibuk: <strong>' + hourLabels[peakHour] + '</strong> (' + peakCount + ' transaksi). ' +
            'Pastikan staf cukup di jam ini. ' +
            (slowHour >= 0 ? 'Jam paling sepi: <strong>' + hourLabels[slowHour] + '</strong> — cocok untuk restocking atau briefing.' : '');
    }
} else {
    document.getElementById('chartHourly').closest('.chart-card').querySelector('.chart-wrap').innerHTML =
        '<p style="text-align:center;color:#94a3b8;padding:40px 0">Belum ada data jam transaksi</p>';
}
</script>

<?php
$content = ob_get_clean();
$title = 'Analytics & Insight';
include APP_PATH . 'Views/layouts/app.php';
?>
