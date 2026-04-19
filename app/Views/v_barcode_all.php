<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Semua Barcode</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <style>
        /* ============================================================
           SCREEN STYLES
        ============================================================ */
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Segoe UI',Arial,sans-serif;background:linear-gradient(135deg,#0f172a,#1e293b,#0f172a);min-height:100vh;color:#e2e8f0}

        .topbar{background:rgba(255,255,255,.05);backdrop-filter:blur(12px);border-bottom:1px solid rgba(255,255,255,.1);padding:14px 24px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100}
        .topbar-left{display:flex;align-items:center;gap:12px}
        .logo{width:40px;height:40px;background:linear-gradient(135deg,#f59e0b,#ef4444);border-radius:11px;display:flex;align-items:center;justify-content:center;font-size:20px}
        .topbar-title{font-size:16px;font-weight:700}
        .topbar-sub{font-size:12px;color:#94a3b8}
        .actions{display:flex;gap:10px;flex-wrap:wrap}

        .btn{display:inline-flex;align-items:center;gap:7px;padding:9px 18px;border-radius:10px;border:none;font-size:13px;font-weight:600;cursor:pointer;transition:all .2s;white-space:nowrap;text-decoration:none}
        .btn:hover{transform:translateY(-1px)}
        .btn-primary{background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff}
        .btn-primary:hover{box-shadow:0 6px 20px rgba(59,130,246,.5)}
        .btn-success{background:linear-gradient(135deg,#10b981,#059669);color:#fff}
        .btn-success:hover{box-shadow:0 6px 20px rgba(16,185,129,.5)}
        .btn-ghost{background:rgba(255,255,255,.08);color:#e2e8f0;border:1px solid rgba(255,255,255,.15)}
        .btn-ghost:hover{background:rgba(255,255,255,.15)}
        .btn-outline{background:transparent;color:#3b82f6;border:1px solid rgba(59,130,246,.5)}
        .btn-outline:hover{background:rgba(59,130,246,.1)}

        .container{max-width:1000px;margin:0 auto;padding:28px 20px}

        .stats-row{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px}
        .stat-card{background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:14px;padding:16px;text-align:center}
        .stat-num{font-size:28px;font-weight:800;margin-bottom:4px}
        .stat-label{font-size:11px;color:#94a3b8;font-weight:600;text-transform:uppercase}
        .c-blue{color:#60a5fa}.c-green{color:#34d399}.c-yellow{color:#fbbf24}.c-red{color:#f87171}

        .controls{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:16px;padding:20px;margin-bottom:20px;display:grid;grid-template-columns:1fr 1fr 1fr auto;gap:14px;align-items:end}
        .ctrl-group label{font-size:11px;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.5px;display:block;margin-bottom:6px}
        .ctrl-group select,.ctrl-group input{width:100%;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);border-radius:8px;color:#e2e8f0;padding:8px 10px;font-size:13px}
        .ctrl-group select option{background:#1e293b}

        .search-wrap{position:relative;margin-bottom:20px}
        .search-wrap input{width:100%;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);border-radius:12px;color:#e2e8f0;padding:12px 16px 12px 42px;font-size:14px}
        .search-icon{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#64748b}

        .sel-bar{background:rgba(59,130,246,.15);border:1px solid rgba(59,130,246,.3);border-radius:12px;padding:12px 18px;margin-bottom:18px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px}
        .sel-info{font-size:13px;font-weight:600;color:#93c5fd}
        .sel-actions{display:flex;gap:8px}

        .products-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:14px}
        .product-card{background:rgba(255,255,255,.06);border:1.5px solid rgba(255,255,255,.1);border-radius:14px;padding:14px;cursor:pointer;transition:all .2s;position:relative;user-select:none}
        .product-card:hover{border-color:rgba(59,130,246,.4);background:rgba(59,130,246,.08);transform:translateY(-2px)}
        .product-card.selected{border-color:#3b82f6;background:rgba(59,130,246,.15)}
        .check-badge{position:absolute;top:10px;right:10px;width:22px;height:22px;border-radius:50%;background:#3b82f6;display:none;align-items:center;justify-content:center;font-size:11px;color:#fff}
        .product-card.selected .check-badge{display:flex}
        .card-bc-wrap{background:#fff;border-radius:8px;padding:7px 4px 4px;margin-bottom:10px;text-align:center;min-height:60px;display:flex;align-items:center;justify-content:center}
        .card-name{font-size:12px;font-weight:700;margin-bottom:3px;line-height:1.3;color:#e2e8f0}
        .card-bc-num{font-size:10px;color:#64748b;font-family:monospace;margin-bottom:6px;word-break:break-all}
        .card-meta{display:flex;justify-content:space-between;align-items:center}
        .card-price{font-size:12px;font-weight:800;color:#34d399}
        .card-stock{font-size:11px;color:#94a3b8}
        .no-bc-badge{font-size:10px;color:#ef4444;font-style:italic}

        .empty-state{grid-column:1/-1;text-align:center;padding:60px 20px;color:#64748b}
        .empty-state i{font-size:48px;margin-bottom:16px;display:block;opacity:.4}

        /* Modal */
        .modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,.8);backdrop-filter:blur(6px);z-index:500;display:flex;align-items:center;justify-content:center;padding:20px}
        .modal-box{background:#1e293b;border:1px solid rgba(255,255,255,.12);border-radius:20px;width:100%;max-width:520px;overflow:hidden}
        .modal-head{padding:18px 22px;border-bottom:1px solid rgba(255,255,255,.08);display:flex;align-items:center;justify-content:space-between}
        .modal-head h3{font-size:15px;font-weight:700;display:flex;align-items:center;gap:8px}
        .modal-body{padding:22px}
        .modal-foot{padding:14px 22px;border-top:1px solid rgba(255,255,255,.08);display:flex;gap:10px;justify-content:flex-end}

        .field label{font-size:11px;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.4px;display:block;margin-bottom:6px}
        .field select{width:100%;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);border-radius:8px;color:#e2e8f0;padding:9px 12px;font-size:13px}
        .field select option{background:#1e293b}
        .qty-row{display:flex;align-items:center;gap:10px}
        .qty-btn{width:34px;height:34px;border-radius:8px;background:rgba(59,130,246,.2);border:1px solid rgba(59,130,246,.4);color:#93c5fd;font-size:18px;cursor:pointer;display:flex;align-items:center;justify-content:center;font-weight:700;transition:.15s;flex-shrink:0}
        .qty-btn:hover{background:rgba(59,130,246,.4)}
        .qty-input{width:64px;text-align:center;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);border-radius:8px;color:#e2e8f0;padding:7px;font-size:15px;font-weight:700}

        .progress-wrap{margin-top:16px;display:none}
        .progress-label{font-size:12px;color:#94a3b8;margin-bottom:6px}
        .progress-bar{background:rgba(255,255,255,.1);border-radius:8px;height:8px;overflow:hidden}
        .progress-fill{height:100%;background:linear-gradient(90deg,#3b82f6,#8b5cf6);border-radius:8px;transition:width .2s;width:0%}

        .toast{position:fixed;bottom:24px;right:24px;z-index:9999;background:#10b981;color:#fff;padding:13px 20px;border-radius:12px;font-size:13px;font-weight:600;transform:translateY(70px);opacity:0;transition:all .3s;box-shadow:0 8px 24px rgba(0,0,0,.4);display:flex;align-items:center;gap:8px;max-width:320px}
        .toast.show{transform:translateY(0);opacity:1}
        .toast.err{background:#ef4444}

        /* ============================================================
           PRINT STYLES — hanya #printArea yang muncul saat print
           Semua elemen lain disembunyikan via .no-print
        ============================================================ */
        #printArea{display:none}

        @media print {
            /* Sembunyikan SEMUA kecuali #printArea */
            body > *:not(#printArea) { display:none !important; }

            #printArea {
                display:block !important;
                background:#fff;
                margin:0; padding:6mm;
            }

            .print-page {
                display: flex;
                flex-wrap: wrap;
                gap: 4mm;
                align-content: flex-start;
            }

            /* Label barcode untuk printer */
            .print-label {
                display: inline-flex;
                flex-direction: column;
                align-items: center;
                border: 0.5pt solid #ccc;
                border-radius: 3pt;
                padding: 4pt 6pt;
                page-break-inside: avoid;
                background: #fff;
                text-align: center;
            }

            .print-label .lbl-store {
                font-size: 5pt;
                color: #888;
                text-transform: uppercase;
                letter-spacing: 0.8pt;
                margin-bottom: 2pt;
                font-family: Arial, sans-serif;
            }
            .print-label .lbl-name {
                font-size: 9pt;
                font-weight: 800;
                color: #111;
                margin-bottom: 3pt;
                font-family: Arial, sans-serif;
                max-width: 40mm;
                word-break: break-word;
                line-height: 1.25;
            }
            .print-label svg {
                display: block;
                /* Jangan di-scale, biarkan ukuran asli agar scanner bisa baca */
            }
            .print-label .lbl-num {
                font-size: 11pt;
                font-family: 'Courier New', monospace;
                color: #111;
                letter-spacing: 2.5pt;
                margin-top: 3pt;
                font-weight: 900;
            }
            .print-label .lbl-price {
                font-size: 11pt;
                font-weight: 900;
                color: #000;
                font-family: Arial, sans-serif;
                margin-top: 2pt;
            }
        }
    </style>
</head>
<body>

<!-- ====== PRINT AREA — hanya ini yang muncul saat Ctrl+P ====== -->
<div id="printArea">
    <div class="print-page" id="printPage"></div>
</div>

<!-- ====== UI UTAMA (disembunyikan saat print lewat no-print atau selector) ====== -->
<div class="topbar">
    <div class="topbar-left">
        <div class="logo"><i class="fas fa-barcode"></i></div>
        <div>
            <div class="topbar-title">Print Semua Barcode</div>
            <div class="topbar-sub">Pilih produk → Print atau Download PDF</div>
        </div>
    </div>
    <div class="actions">
        <button class="btn btn-ghost" onclick="window.close()"><i class="fas fa-times"></i> Tutup &amp; Kembali</button>
        <button class="btn btn-primary" onclick="openModal()"><i class="fas fa-print"></i> Print / PDF Terpilih</button>
    </div>
</div>

<div class="container">

    <!-- Stats -->
    <div class="stats-row">
        <div class="stat-card"><div class="stat-num c-blue"><?= count($products) ?></div><div class="stat-label">Total Produk</div></div>
        <div class="stat-card"><div class="stat-num c-green" id="statWith">0</div><div class="stat-label">Punya Barcode</div></div>
        <div class="stat-card"><div class="stat-num c-yellow" id="statSel">0</div><div class="stat-label">Dipilih</div></div>
        <div class="stat-card"><div class="stat-num c-red" id="statNo">0</div><div class="stat-label">Tanpa Barcode</div></div>
    </div>

    <!-- Filter & Search -->
    <div class="controls">
        <div class="ctrl-group">
            <label><i class="fas fa-tag"></i> Kategori</label>
            <select id="fCat" onchange="render()">
                <option value="">Semua Kategori</option>
                <?php foreach ($categories as $c): ?>
                <option value="<?= htmlspecialchars($c['name']) ?>"><?= htmlspecialchars($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="ctrl-group">
            <label><i class="fas fa-sort"></i> Urutkan</label>
            <select id="fSort" onchange="render()">
                <option value="name">Nama A-Z</option>
                <option value="price_desc">Harga Tertinggi</option>
                <option value="stock_desc">Stok Terbanyak</option>
            </select>
        </div>
        <div class="ctrl-group">
            <label><i class="fas fa-ruler-combined"></i> Ukuran Label PDF</label>
            <select id="pdfSize">
                <option value="small">Kecil (38×25 mm)</option>
                <option value="medium" selected>Sedang (58×40 mm)</option>
                <option value="large">Besar (80×60 mm)</option>
            </select>
        </div>
        <div class="ctrl-group">
            <label style="visibility:hidden">x</label>
            <button class="btn btn-outline" onclick="toggleAll()"><i class="fas fa-check-double"></i> Pilih Semua</button>
        </div>
    </div>

    <div class="search-wrap">
        <i class="fas fa-search search-icon"></i>
        <input type="text" id="fSearch" placeholder="Cari nama produk atau kode barcode..." oninput="render()">
    </div>

    <!-- Selection bar -->
    <div class="sel-bar" id="selBar" style="display:none">
        <div class="sel-info"><i class="fas fa-check-circle"></i> <span id="selCount">0</span> produk dipilih</div>
        <div class="sel-actions">
            <button class="btn btn-ghost" style="padding:7px 14px;font-size:12px" onclick="deselectAll()"><i class="fas fa-times"></i> Batal</button>
            <button class="btn btn-primary" style="padding:7px 14px;font-size:12px" onclick="openModal()"><i class="fas fa-print"></i> Print / PDF</button>
        </div>
    </div>

    <!-- Product Cards -->
    <div class="products-grid" id="grid"></div>
</div>

<!-- ====== MODAL KONFIGURASI ====== -->
<div class="modal-overlay" id="modal" style="display:none">
    <div class="modal-box">
        <div class="modal-head">
            <h3><i class="fas fa-sliders-h" style="color:#3b82f6"></i> Konfigurasi Output</h3>
            <button class="btn btn-ghost" style="padding:5px 11px;font-size:12px" onclick="closeModal()"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:18px">
                <div class="field">
                    <label>Copy per Produk</label>
                    <div class="qty-row">
                        <button class="qty-btn" onclick="adjCopy(-1)">−</button>
                        <input type="number" id="copyQty" class="qty-input" value="1" min="1" max="50">
                        <button class="qty-btn" onclick="adjCopy(1)">+</button>
                    </div>
                </div>
                <div class="field">
                    <label>Output</label>
                    <select id="outMode">
                        <option value="print">🖨 Langsung Print</option>
                        <option value="pdf">📄 Download PDF</option>
                    </select>
                </div>
            </div>
            <div style="background:rgba(59,130,246,.08);border:1px solid rgba(59,130,246,.2);border-radius:10px;padding:12px 14px;font-size:12px;color:#93c5fd;line-height:1.6">
                <i class="fas fa-info-circle"></i>
                <strong>Catatan:</strong> Barcode menggunakan format <strong>CODE128</strong> dengan lebar bar optimal agar bisa terbaca oleh semua barcode scanner.
                Saat print, pastikan tidak ada <em>scaling/fit-to-page</em> (pilih <strong>100% / Actual Size</strong>) agar barcode tidak menyusut.
            </div>
            <div class="progress-wrap" id="progressWrap">
                <div class="progress-label" id="progressLabel">Memproses...</div>
                <div class="progress-bar"><div class="progress-fill" id="progressFill"></div></div>
            </div>
        </div>
        <div class="modal-foot">
            <button class="btn btn-ghost" onclick="closeModal()" id="btnCancel">Batal</button>
            <button class="btn btn-primary" onclick="execute()" id="btnExec">
                <i class="fas fa-rocket"></i> Proses
            </button>
        </div>
    </div>
</div>

<div class="toast" id="toast"><i class="fas fa-check-circle"></i><span id="toastMsg"></span></div>

<script>
/* ----------------------------------------------------------------
   DATA
---------------------------------------------------------------- */
const ALL = <?= json_encode(array_values($products)) ?>;
let selected = new Set();
let filtered = [];
let allSelectMode = false; // toggle antara pilih semua / batal semua

/* ----------------------------------------------------------------
   INIT
---------------------------------------------------------------- */
(function init() {
    const withBc = ALL.filter(p => p.barcode?.trim()).length;
    document.getElementById('statWith').textContent = withBc;
    document.getElementById('statNo').textContent = ALL.length - withBc;
    render();
})();

/* ----------------------------------------------------------------
   RENDER GRID
---------------------------------------------------------------- */
function render() {
    const q    = document.getElementById('fSearch').value.toLowerCase();
    const cat  = document.getElementById('fCat').value;
    const sort = document.getElementById('fSort').value;

    filtered = ALL.filter(p => {
        if (!p.barcode?.trim()) return false;
        const mQ   = !q   || p.name.toLowerCase().includes(q) || p.barcode.toLowerCase().includes(q);
        const mCat = !cat || p.category_name === cat;
        return mQ && mCat;
    });

    if (sort === 'name')       filtered.sort((a,b) => a.name.localeCompare(b.name));
    if (sort === 'price_desc') filtered.sort((a,b) => b.selling_price - a.selling_price);
    if (sort === 'stock_desc') filtered.sort((a,b) => b.stock - a.stock);

    const grid = document.getElementById('grid');
    if (!filtered.length) {
        grid.innerHTML = '<div class="empty-state"><i class="fas fa-barcode"></i><p>Tidak ada produk dengan barcode</p></div>';
        return;
    }

    grid.innerHTML = filtered.map(p => `
        <div class="product-card ${selected.has(+p.id) ? 'selected' : ''}"
             onclick="toggle(${p.id})" data-id="${p.id}">
            <div class="check-badge"><i class="fas fa-check"></i></div>
            <div class="card-bc-wrap">
                <svg id="gbc_${p.id}" xmlns="http://www.w3.org/2000/svg"></svg>
            </div>
            <div class="card-name">${esc(p.name)}</div>
            <div class="card-bc-num">${esc(p.barcode)}</div>
            <div class="card-meta">
                <span class="card-price">${rupiah(p.selling_price)}</span>
                <span class="card-stock">${p.stock} ${esc(p.unit)}</span>
            </div>
        </div>
    `).join('');

    /* Render barcode pada card dengan delay agar DOM siap */
    requestAnimationFrame(() => {
        filtered.forEach(p => {
            try {
                JsBarcode(`#gbc_${p.id}`, p.barcode, {
                    format      : 'CODE128',
                    width       : 1.2,
                    height      : 38,
                    displayValue: false,
                    margin      : 2,
                    background  : '#ffffff',
                    lineColor   : '#000000',
                });
            } catch(e) {
                const el = document.querySelector(`#gbc_${p.id}`);
                if (el) el.parentElement.innerHTML = '<span style="font-size:10px;color:#ef4444">Barcode tidak valid</span>';
            }
        });
    });
}

/* ----------------------------------------------------------------
   SELECTION
---------------------------------------------------------------- */
function toggle(id) {
    id = +id;
    if (selected.has(id)) selected.delete(id);
    else selected.add(id);
    document.querySelector(`[data-id="${id}"]`)?.classList.toggle('selected', selected.has(id));
    document.querySelector(`[data-id="${id}"] .check-badge`)?.style.setProperty('display', selected.has(id) ? 'flex' : 'none');
    updateSelBar();
}

function selectAll() {
    filtered.forEach(p => selected.add(+p.id));
    document.querySelectorAll('.product-card').forEach(c => {
        c.classList.add('selected');
        c.querySelector('.check-badge').style.display = 'flex';
    });
    updateSelBar();
}

function deselectAll() {
    selected.clear();
    document.querySelectorAll('.product-card').forEach(c => {
        c.classList.remove('selected');
        c.querySelector('.check-badge').style.display = 'none';
    });
    allSelectMode = false;
    updateSelBar();
}

function toggleAll() {
    if (allSelectMode) { deselectAll(); allSelectMode = false; }
    else { selectAll(); allSelectMode = true; }
}

function updateSelBar() {
    const n = selected.size;
    document.getElementById('selCount').textContent = n;
    document.getElementById('statSel').textContent = n;
    document.getElementById('selBar').style.display = n > 0 ? 'flex' : 'none';
}

/* ----------------------------------------------------------------
   MODAL
---------------------------------------------------------------- */
function openModal() {
    if (!selected.size) { showToast('Pilih minimal 1 produk dulu!', true); return; }
    document.getElementById('modal').style.display = 'flex';
    document.getElementById('progressWrap').style.display = 'none';
    document.getElementById('progressFill').style.width = '0%';
    document.getElementById('btnExec').disabled = false;
    document.getElementById('btnCancel').disabled = false;
}

function closeModal() {
    document.getElementById('modal').style.display = 'none';
}

function adjCopy(d) {
    const el = document.getElementById('copyQty');
    el.value = Math.max(1, Math.min(50, +el.value + d));
}

/* ----------------------------------------------------------------
   EXECUTE (print / pdf)
---------------------------------------------------------------- */
async function execute() {
    const copies  = Math.max(1, +document.getElementById('copyQty').value || 1);
    const mode    = document.getElementById('outMode').value;
    const prods   = ALL.filter(p => selected.has(+p.id));

    setUI(true);

    if (mode === 'print') {
        await buildPrintLabels(prods, copies);

        /* KRITIS: tutup modal dulu, tunggu browser hilangkan overlay,
           BARU panggil window.print() */
        document.getElementById('modal').style.display = 'none';
        await sleep(350); // tunggu modal hilang dari DOM / repaint
        window.print();
        setUI(false);
    } else {
        await buildPDF(prods, copies);
        closeModal();
        setUI(false);
    }
}

/* ----------------------------------------------------------------
   BUILD PRINT LABELS
   Label dibuat di dalam #printPage (di dalam #printArea).
   Saat @media print: semua elemen selain #printArea di-hide oleh CSS.
---------------------------------------------------------------- */
async function buildPrintLabels(prods, copies) {
    const page  = document.getElementById('printPage');
    page.innerHTML = '';

    const total = prods.length * copies;
    let   done  = 0;

    for (const p of prods) {
        for (let c = 0; c < copies; c++) {
            const uid   = `pl_${p.id}_${c}_${Date.now()}`;
            const label = document.createElement('div');
            label.className = 'print-label';
            label.innerHTML = `
                <span class="lbl-name">${esc(p.name)}</span>
                <svg id="${uid}" xmlns="http://www.w3.org/2000/svg"></svg>
                <span class="lbl-num">${esc(p.barcode)}</span>
                <span class="lbl-price">${rupiah(p.selling_price)}</span>
            `;
            page.appendChild(label);
            done++;
            setProgress(done / total * 60, `Menyiapkan label ${done}/${total}...`);
        }
    }

    /* Generate semua barcode — tunggu render selesai */
    await new Promise(resolve => {
        requestAnimationFrame(() => {
            let i = 0;
            for (const p of prods) {
                for (let c = 0; c < copies; c++) {
                    const uid = `pl_${p.id}_${c}_${[...document.querySelectorAll('.print-label')][i]?.querySelector('svg')?.id.split('_').pop() || ''}`;
                    /* Cari SVG di label ke-i */
                    const svgEl = document.querySelectorAll('#printPage .print-label')[i]?.querySelector('svg');
                    if (svgEl) {
                        try {
                            JsBarcode(svgEl, p.barcode, {
                                format      : 'CODE128',
                                width       : 2,      // bar width px — penting untuk scan
                                height      : 60,     // tinggi bar px
                                displayValue: false,
                                margin      : 8,      // quiet zone kiri-kanan
                                background  : '#ffffff',
                                lineColor   : '#000000',
                            });
                        } catch(e) {}
                    }
                    i++;
                    setProgress(60 + (i / total) * 40, `Generate barcode ${i}/${total}...`);
                }
            }
            resolve();
        });
    });
}

/* ----------------------------------------------------------------
   BUILD PDF
   Menggunakan pendekatan SVG → canvas → gambar PNG di jsPDF.
   Quiet zone (margin) minimal 10px agar scanner bisa baca.
---------------------------------------------------------------- */
async function buildPDF(prods, copies) {
    const sizeKey = document.getElementById('pdfSize').value;
    const { jsPDF } = window.jspdf;

    // dimensi label dalam mm dan jumlah kolom per halaman A4
    const SIZES = {
        small  : { w:38, h:25, cols:4 },
        medium : { w:58, h:40, cols:3 },
        large  : { w:80, h:60, cols:2 },
    };
    const { w: LW, h: LH, cols: COLS } = SIZES[sizeKey];

    const PAGE_W = 210, PAGE_H = 297;
    const MX = 10, MY = 12, GX = 4, GY = 4;
    const CELL_W = (PAGE_W - MX * 2 - GX * (COLS - 1)) / COLS;

    const pdf = new jsPDF({ unit:'mm', format:'a4' });

    // Offscreen container untuk generate SVG
    const off = document.createElement('div');
    off.style.cssText = 'position:fixed;left:-9999px;top:0;visibility:hidden;';
    document.body.appendChild(off);

    let col = 0, row = 0, done = 0;
    const total = prods.length * copies;
    let firstPage = true;

    for (const p of prods) {
        for (let c = 0; c < copies; c++) {
            done++;
            setProgress(done / total * 100, `PDF label ${done}/${total}: ${p.name}`);

            // posisi label di halaman saat ini
            const lx = MX + col * (CELL_W + GX);
            const ly = MY + row * (LH + GY);

            // cek apakah perlu halaman baru
            if (!firstPage && col === 0 && row === 0) {
                pdf.addPage();
            }
            firstPage = false;

            const fx = MX + col * (CELL_W + GX);
            const fy = MY + row * (LH + GY);

            // border label
            pdf.setDrawColor(180, 180, 180);
            pdf.setLineWidth(0.25);
            pdf.roundedRect(fx, fy, CELL_W, LH, 2, 2, 'S');

            // nama produk
            pdf.setFont('helvetica', 'bold');
            pdf.setFontSize(sizeKey === 'small' ? 7.5 : 9);
            pdf.setTextColor(30, 30, 30);
            const nm = p.name.length > 28 ? p.name.substring(0, 28) + '…' : p.name;
            pdf.text(nm, fx + CELL_W / 2, fy + 5, { align: 'center' });

            // generate barcode ke SVG lalu canvas lalu PNG
            const svgNode = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
            svgNode.setAttribute('xmlns', 'http://www.w3.org/2000/svg');
            off.appendChild(svgNode);

            let barcodeOk = false;
            try {
                JsBarcode(svgNode, p.barcode, {
                    format      : 'CODE128',
                    width       : 2,      // 2px per bar → scannable
                    height      : 80,     // px
                    displayValue: false,
                    margin      : 10,     // quiet zone px
                    background  : '#ffffff',
                    lineColor   : '#000000',
                });
                barcodeOk = true;
            } catch(e) {}

            if (barcodeOk) {
                // SVG → serialized string
                svgNode.setAttribute('xmlns', 'http://www.w3.org/2000/svg');
                const svgStr  = new XMLSerializer().serializeToString(svgNode);
                const svgBlob = new Blob([svgStr], { type: 'image/svg+xml;charset=utf-8' });
                const svgUrl  = URL.createObjectURL(svgBlob);

                await new Promise(resolve => {
                    const img = new Image();
                    img.onload = () => {
                        const cv  = document.createElement('canvas');
                        cv.width  = img.naturalWidth  || img.width;
                        cv.height = img.naturalHeight || img.height;
                        const ctx = cv.getContext('2d');
                        ctx.fillStyle = '#ffffff';
                        ctx.fillRect(0, 0, cv.width, cv.height);
                        ctx.drawImage(img, 0, 0);

                        const imgData  = cv.toDataURL('image/png');
                        const bcH_mm   = LH - 18;    // lebih pendek untuk beri ruang kode angka
                        const bcW_mm   = CELL_W - 4;
                        pdf.addImage(imgData, 'PNG', fx + 2, fy + 7, bcW_mm, bcH_mm, '', 'FAST');
                        URL.revokeObjectURL(svgUrl);
                        resolve();
                    };
                    img.onerror = () => { URL.revokeObjectURL(svgUrl); resolve(); };
                    img.src = svgUrl;
                });
            }

            // kode angka barcode (di bawah barcode, sebelum harga)
            pdf.setFont('courier', 'bold');
            pdf.setFontSize(sizeKey === 'small' ? 8.5 : 11);
            pdf.setTextColor(10, 10, 10);
            pdf.text(p.barcode, fx + CELL_W / 2, fy + LH - 6, { align: 'center' });

            // harga
            pdf.setFont('helvetica', 'bold');
            pdf.setFontSize(sizeKey === 'small' ? 8.5 : 11);
            pdf.setTextColor(10, 10, 10);
            pdf.text(rupiah(p.selling_price), fx + CELL_W / 2, fy + LH - 2, { align: 'center' });

            // maju ke posisi berikutnya
            col++;
            if (col >= COLS) {
                col = 0;
                row++;
                if (fy + (row + 1) * (LH + GY) > PAGE_H - MY) {
                    col = 0; row = 0; // halaman baru diurus di iterasi berikutnya
                    if (done < total) pdf.addPage();
                }
            }
        }
    }

    document.body.removeChild(off);
    const fname = `barcode_${prods.length}produk_${copies}copy.pdf`;
    pdf.save(fname);
    showToast(`✅ PDF berhasil! ${total} label didownload.`);
}

/* ----------------------------------------------------------------
   HELPERS
---------------------------------------------------------------- */
function setUI(loading) {
    document.getElementById('btnExec').disabled    = loading;
    document.getElementById('btnCancel').disabled  = loading;
    document.getElementById('progressWrap').style.display = loading ? 'block' : 'none';
}

function setProgress(pct, label) {
    document.getElementById('progressFill').style.width = Math.min(100, pct) + '%';
    document.getElementById('progressLabel').textContent = label;
}

function showToast(msg, isErr = false) {
    const t = document.getElementById('toast');
    t.className = 'toast' + (isErr ? ' err' : '');
    document.getElementById('toastMsg').textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 4000);
}

function sleep(ms) { return new Promise(r => setTimeout(r, ms)); }

function esc(s) {
    return String(s ?? '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

function rupiah(n) {
    return 'Rp ' + Math.round(+n || 0).toLocaleString('id-ID');
}
</script>
</body>
</html>