<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barcode — <?= htmlspecialchars($product['name']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <style>
        /* ============================================================
           SCREEN
        ============================================================ */
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Segoe UI',Arial,sans-serif;background:linear-gradient(135deg,#0f172a,#1e293b,#0f172a);min-height:100vh;color:#e2e8f0}

        .topbar{background:rgba(255,255,255,.05);backdrop-filter:blur(12px);border-bottom:1px solid rgba(255,255,255,.1);padding:14px 24px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50}
        .topbar-left{display:flex;align-items:center;gap:12px}
        .logo{width:38px;height:38px;background:linear-gradient(135deg,#3b82f6,#8b5cf6);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px}
        .title{font-size:16px;font-weight:700}
        .sub{font-size:12px;color:#94a3b8}
        .topbar-right{display:flex;gap:10px;flex-wrap:wrap}

        .btn{display:inline-flex;align-items:center;gap:7px;padding:9px 18px;border-radius:10px;border:none;font-size:13px;font-weight:600;cursor:pointer;transition:all .2s;white-space:nowrap;text-decoration:none}
        .btn:hover{transform:translateY(-1px)}
        .btn-primary{background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff}
        .btn-primary:hover{box-shadow:0 6px 20px rgba(59,130,246,.5)}
        .btn-success{background:linear-gradient(135deg,#10b981,#059669);color:#fff}
        .btn-success:hover{box-shadow:0 6px 20px rgba(16,185,129,.5)}
        .btn-ghost{background:rgba(255,255,255,.08);color:#e2e8f0;border:1px solid rgba(255,255,255,.15)}
        .btn-ghost:hover{background:rgba(255,255,255,.15)}

        .container{max-width:640px;margin:0 auto;padding:28px 20px}

        /* Info card */
        .info-card{background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:18px;padding:20px 24px;margin-bottom:24px;display:flex;align-items:center;gap:16px}
        .info-icon{width:52px;height:52px;flex-shrink:0;background:linear-gradient(135deg,#3b82f6,#8b5cf6);border-radius:13px;display:flex;align-items:center;justify-content:center;font-size:22px}
        .info-name{font-size:17px;font-weight:800;margin-bottom:3px}
        .info-sub{font-size:12px;color:#94a3b8}
        .badges{display:flex;gap:8px;flex-wrap:wrap;margin-top:8px}
        .badge{display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600}
        .b-blue{background:rgba(59,130,246,.2);color:#93c5fd;border:1px solid rgba(59,130,246,.3)}
        .b-green{background:rgba(16,185,129,.2);color:#6ee7b7;border:1px solid rgba(16,185,129,.3)}
        .b-purple{background:rgba(139,92,246,.2);color:#c4b5fd;border:1px solid rgba(139,92,246,.3)}

        /* Settings bar */
        .settings-bar{display:grid;grid-template-columns:auto 1fr 1fr;gap:14px;margin-bottom:22px;align-items:end}
        .sfield label{font-size:11px;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.4px;display:block;margin-bottom:6px}
        .sfield select{background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);border-radius:8px;color:#e2e8f0;padding:8px 10px;font-size:13px;width:100%}
        .sfield select option{background:#1e293b}
        .qty-row{display:flex;align-items:center;gap:8px}
        .qty-btn{width:32px;height:32px;border-radius:8px;background:rgba(59,130,246,.2);border:1px solid rgba(59,130,246,.4);color:#93c5fd;font-size:17px;cursor:pointer;display:flex;align-items:center;justify-content:center;font-weight:700;transition:.15s;flex-shrink:0}
        .qty-btn:hover{background:rgba(59,130,246,.4)}
        .qty-input{width:56px;text-align:center;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);border-radius:8px;color:#e2e8f0;padding:6px;font-size:14px;font-weight:700}

        /* Preview barcode card */
        .bc-card{background:#fff;border-radius:20px;padding:30px 24px;text-align:center;box-shadow:0 20px 60px rgba(0,0,0,.45);position:relative;overflow:hidden;margin-bottom:20px}
        .bc-card::before{content:'';position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,#3b82f6,#8b5cf6,#ec4899)}
        .bc-store{font-size:10px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:1.4px;margin-bottom:4px}
        .bc-name{font-size:22px;font-weight:900;color:#1e293b;margin-bottom:14px;line-height:1.3}
        .bc-num{font-family:'Courier New',monospace;font-size:19px;font-weight:900;color:#1e293b;margin-top:8px;letter-spacing:3px}
        .bc-divider{width:70px;height:2px;margin:12px auto;background:linear-gradient(90deg,#3b82f6,#8b5cf6);border-radius:2px}
        .bc-price{font-size:28px;font-weight:900;color:#1e293b;margin:2px 0}
        .bc-unit{font-size:12px;color:#94a3b8}

        /* Multi-preview */
        .multi-section{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:14px;padding:18px;margin-bottom:20px}
        .multi-title{font-size:12px;font-weight:700;color:#94a3b8;margin-bottom:12px}
        .multi-grid{display:flex;flex-wrap:wrap;gap:8px;max-height:220px;overflow-y:auto}
        .mini-bc{background:#fff;border-radius:8px;padding:7px 10px;text-align:center;flex:0 0 auto}
        .mini-name{font-size:8px;color:#334155;font-weight:700;max-width:110px;word-break:break-word}
        .mini-price{font-size:8px;color:#1e293b;font-weight:900;margin-top:1px}

        /* Bottom actions */
        .bottom-actions{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}

        /* Toast */
        .toast{position:fixed;bottom:22px;right:22px;z-index:999;background:#10b981;color:#fff;padding:11px 18px;border-radius:11px;font-size:13px;font-weight:600;transform:translateY(60px);opacity:0;transition:all .3s;box-shadow:0 6px 20px rgba(0,0,0,.3);display:flex;align-items:center;gap:7px;max-width:300px}
        .toast.show{transform:translateY(0);opacity:1}
        .toast.err{background:#ef4444}

        /* ============================================================
           PRINT — hanya #printArea yang terlihat
        ============================================================ */
        #printArea { display: none; }

        @media print {
            /* Sembunyikan seluruh halaman */
            body > *:not(#printArea) { display: none !important; }

            #printArea {
                display: block !important;
                background: #fff;
                padding: 6mm;
            }
            .print-page {
                display: flex;
                flex-wrap: wrap;
                gap: 4mm;
                align-content: flex-start;
            }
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
            .print-label .lbl-name  { font-size:9pt;  font-weight:800; color:#111; margin-bottom:3pt; font-family:Arial,sans-serif; max-width:40mm; line-height:1.25; word-break:break-word; }
            .print-label svg        { display:block; }
            .print-label .lbl-num   { font-size:11pt;  font-family:'Courier New',monospace; color:#111; letter-spacing:2.5pt; margin-top:3pt; font-weight:900; }
            .print-label .lbl-price { font-size:11pt;  font-weight:900; color:#000; font-family:Arial,sans-serif; margin-top:2pt; }
        }
    </style>
</head>
<body>

<!-- ====== PRINT AREA ====== -->
<div id="printArea">
    <div class="print-page" id="printPage"></div>
</div>

<!-- ====== TOP BAR ====== -->
<div class="topbar">
    <div class="topbar-left">
        <div class="logo"><i class="fas fa-barcode"></i></div>
        <div>
            <div class="title">Barcode Produk</div>
            <div class="sub">Generator & Print Label</div>
        </div>
    </div>
    <div class="topbar-right">
        <button class="btn btn-ghost" onclick="window.close()"><i class="fas fa-times"></i> Tutup</button>
        <button class="btn btn-primary" onclick="doPrint()"><i class="fas fa-print"></i> Print</button>
        <button class="btn btn-success" onclick="downloadPDF()"><i class="fas fa-file-pdf"></i> Download PDF</button>
    </div>
</div>

<!-- ====== CONTENT ====== -->
<div class="container">

    <!-- Info produk -->
    <div class="info-card">
        <div class="info-icon"><i class="fas fa-box-open"></i></div>
        <div style="flex:1;min-width:0">
            <div class="info-name"><?= htmlspecialchars($product['name']) ?></div>
            <div class="info-sub">Kode: <strong style="color:#e2e8f0"><?= htmlspecialchars($product['barcode']) ?></strong></div>
            <div class="badges">
                <?php if (!empty($product['category_name'])): ?>
                <span class="badge b-blue"><i class="fas fa-tag"></i> <?= htmlspecialchars($product['category_name']) ?></span>
                <?php endif; ?>
                <span class="badge b-green"><i class="fas fa-boxes"></i> Stok: <?= $product['stock'] ?> <?= htmlspecialchars($product['unit']) ?></span>
                <span class="badge b-purple"><i class="fas fa-money-bill-wave"></i> <?= formatRupiah($product['selling_price']) ?></span>
            </div>
        </div>
    </div>

    <!-- Settings: qty + ukuran -->
    <div class="settings-bar">
        <div class="sfield">
            <label><i class="fas fa-copy"></i> Jumlah Label</label>
            <div class="qty-row">
                <button class="qty-btn" onclick="adjQty(-1)">−</button>
                <input type="number" id="qty" class="qty-input" value="1" min="1" max="200" oninput="updateMulti()">
                <button class="qty-btn" onclick="adjQty(1)">+</button>
            </div>
        </div>
        <div class="sfield">
            <label><i class="fas fa-ruler-combined"></i> Ukuran Label (PDF)</label>
            <select id="pdfSize">
                <option value="small">Kecil (38×25 mm)</option>
                <option value="medium" selected>Sedang (58×40 mm)</option>
                <option value="large">Besar (80×60 mm)</option>
            </select>
        </div>
        <div class="sfield">
            <label><i class="fas fa-print"></i> Ukuran Print</label>
            <select id="printSize">
                <option value="small">Kecil</option>
                <option value="medium" selected>Sedang</option>
                <option value="large">Besar</option>
            </select>
        </div>
    </div>

    <!-- Preview utama -->
    <div class="bc-card">
        <div class="bc-store">POS System</div>
        <div class="bc-name"><?= htmlspecialchars($product['name']) ?></div>
        <svg id="bcMain" xmlns="http://www.w3.org/2000/svg"></svg>
        <div class="bc-num"><?= htmlspecialchars($product['barcode']) ?></div>
        <div class="bc-divider"></div>
        <div class="bc-price"><?= formatRupiah($product['selling_price']) ?></div>
        <div class="bc-unit">per <?= htmlspecialchars($product['unit']) ?></div>
    </div>

    <!-- Multi-preview (muncul jika qty > 1) -->
    <div class="multi-section" id="multiSection" style="display:none">
        <div class="multi-title"><i class="fas fa-th"></i> Preview <span id="qtyDisplay">1</span> Label</div>
        <div class="multi-grid" id="multiGrid"></div>
    </div>

    <!-- Aksi -->
    <div class="bottom-actions">
        <button class="btn btn-primary" onclick="doPrint()" style="padding:11px 26px;font-size:14px">
            <i class="fas fa-print"></i> Print Semua Label
        </button>
        <button class="btn btn-success" onclick="downloadPDF()" style="padding:11px 26px;font-size:14px">
            <i class="fas fa-file-pdf"></i> Download PDF
        </button>
    </div>

    <!-- Catatan scanner -->
    <div style="background:rgba(59,130,246,.08);border:1px solid rgba(59,130,246,.2);border-radius:12px;padding:14px 16px;margin-top:20px;font-size:12px;color:#93c5fd;line-height:1.7">
        <i class="fas fa-info-circle"></i>
        <strong>Tips agar barcode terbaca scanner:</strong><br>
        • Saat print, pilih skala <strong>100% / Actual Size</strong> (jangan "fit to page")<br>
        • Format CODE128 kompatibel dengan semua barcode scanner standar<br>
        • Pastikan kode barcode produk minimal 4 karakter
    </div>
</div>

<div class="toast" id="toast"><i class="fas fa-check-circle"></i><span id="toastMsg"></span></div>

<script>
/* ----------------------------------------------------------------
   DATA PRODUK
---------------------------------------------------------------- */
const P = {
    name   : <?= json_encode($product['name']) ?>,
    barcode: <?= json_encode($product['barcode']) ?>,
    price  : <?= json_encode(formatRupiah($product['selling_price'])) ?>,
    unit   : <?= json_encode($product['unit']) ?>,
};

/* ----------------------------------------------------------------
   RENDER BARCODE UTAMA (preview layar)
   width:2.5 px per bar → optimal untuk tampilan layar
---------------------------------------------------------------- */
JsBarcode('#bcMain', P.barcode, {
    format      : 'CODE128',
    width       : 2.5,
    height      : 80,
    displayValue: false,
    margin      : 10,
    background  : '#ffffff',
    lineColor   : '#000000',
});

/* ----------------------------------------------------------------
   QTY CONTROL
---------------------------------------------------------------- */
function adjQty(d) {
    const el = document.getElementById('qty');
    el.value = Math.max(1, Math.min(200, +el.value + d));
    updateMulti();
}

function updateMulti() {
    const qty = +document.getElementById('qty').value || 1;
    document.getElementById('qtyDisplay').textContent = qty;
    const sec = document.getElementById('multiSection');
    if (qty > 1) {
        sec.style.display = 'block';
        buildMultiGrid(qty);
    } else {
        sec.style.display = 'none';
    }
}

function buildMultiGrid(qty) {
    const grid  = document.getElementById('multiGrid');
    const show  = Math.min(qty, 30);
    grid.innerHTML = '';
    for (let i = 0; i < show; i++) {
        const div = document.createElement('div');
        div.className = 'mini-bc';
        const sid = `mg_${i}`;
        div.innerHTML = `<div class="mini-name">${esc(P.name)}</div><svg id="${sid}" xmlns="http://www.w3.org/2000/svg"></svg><div class="mini-price">${P.price}</div>`;
        grid.appendChild(div);
    }
    requestAnimationFrame(() => {
        for (let i = 0; i < show; i++) {
            try {
                JsBarcode(`#mg_${i}`, P.barcode, { format:'CODE128', width:1.2, height:36, displayValue:false, margin:4, background:'#fff', lineColor:'#000' });
            } catch(e) {}
        }
        if (qty > 30) {
            const more = document.createElement('div');
            more.style.cssText = 'padding:14px;color:#64748b;font-size:12px;display:flex;align-items:center;';
            more.textContent = `+${qty - 30} label lagi saat print`;
            grid.appendChild(more);
        }
    });
}

/* ----------------------------------------------------------------
   PRINT
   1. Bangun label di #printPage
   2. Tunggu barcode ter-render (requestAnimationFrame + setTimeout)
   3. window.print() — TIDAK ada overlay/modal yang tampil saat ini
---------------------------------------------------------------- */
async function doPrint() {
    const qty       = Math.max(1, +document.getElementById('qty').value || 1);
    const sizeKey   = document.getElementById('printSize').value;
    const barSizes  = { small:[1.6,48], medium:[2,60], large:[2.5,80] };
    const [bw, bh]  = barSizes[sizeKey];

    showToast(`Menyiapkan ${qty} label...`);

    // Bangun label di printPage
    const page = document.getElementById('printPage');
    page.innerHTML = '';

    for (let i = 0; i < qty; i++) {
        const uid   = `pl_${i}`;
        const label = document.createElement('div');
        label.className = 'print-label';
        label.innerHTML = `
            <span class="lbl-name">${esc(P.name)}</span>
            <svg id="${uid}" xmlns="http://www.w3.org/2000/svg"></svg>
            <span class="lbl-num">${esc(P.barcode)}</span>
            <span class="lbl-price">${P.price}</span>
        `;
        page.appendChild(label);
    }

    // Tunggu DOM render lalu generate barcode
    await new Promise(resolve => {
        requestAnimationFrame(() => {
            for (let i = 0; i < qty; i++) {
                try {
                    JsBarcode(`#pl_${i}`, P.barcode, {
                        format      : 'CODE128',
                        width       : bw,    // px per bar — 2px+ agar bisa scan
                        height      : bh,    // px
                        displayValue: false,
                        margin      : 10,    // quiet zone
                        background  : '#ffffff',
                        lineColor   : '#000000',
                    });
                } catch(e) {}
            }
            resolve();
        });
    });

    // Tunggu browser selesai render SVG
    await new Promise(r => setTimeout(r, 300));

    window.print();
}

/* ----------------------------------------------------------------
   PDF
---------------------------------------------------------------- */
async function downloadPDF() {
    const qty     = Math.max(1, +document.getElementById('qty').value || 1);
    const sizeKey = document.getElementById('pdfSize').value;
    const { jsPDF } = window.jspdf;

    const SIZES = {
        small  : { w:38, h:25, cols:4 },
        medium : { w:58, h:40, cols:3 },
        large  : { w:80, h:60, cols:2 },
    };
    const { w:LW, h:LH, cols:COLS } = SIZES[sizeKey];
    const PAGE_W=210, PAGE_H=297, MX=10, MY=12, GX=4, GY=4;
    const CELL_W = (PAGE_W - MX*2 - GX*(COLS-1)) / COLS;

    showToast(`Membuat PDF ${qty} label...`);

    const pdf = new jsPDF({ unit:'mm', format:'a4' });
    const off = document.createElement('div');
    off.style.cssText = 'position:fixed;left:-9999px;top:0;visibility:hidden;';
    document.body.appendChild(off);

    let col=0, row=0;

    for (let i = 0; i < qty; i++) {
        // cek halaman baru
        const fx = MX + col*(CELL_W+GX);
        const fy = MY + row*(LH+GY);
        if (i > 0 && fy + LH > PAGE_H - MY) {
            pdf.addPage(); col=0; row=0;
        }
        const lfx = MX + col*(CELL_W+GX);
        const lfy = MY + row*(LH+GY);

        // border
        pdf.setDrawColor(180,180,180); pdf.setLineWidth(0.25);
        pdf.roundedRect(lfx, lfy, CELL_W, LH, 2, 2, 'S');

        // nama
        pdf.setFont('helvetica','bold'); pdf.setFontSize(sizeKey==='small'?7.5:9); pdf.setTextColor(30,30,30);
        const nm = P.name.length>28 ? P.name.substring(0,28)+'…' : P.name;
        pdf.text(nm, lfx+CELL_W/2, lfy+5, { align:'center' });

        // barcode → SVG → canvas → PNG
        const svgNode = document.createElementNS('http://www.w3.org/2000/svg','svg');
        svgNode.setAttribute('xmlns','http://www.w3.org/2000/svg');
        off.appendChild(svgNode);
        let ok = false;
        try {
            JsBarcode(svgNode, P.barcode, {
                format:'CODE128', width:2, height:80,
                displayValue:false, margin:10,
                background:'#ffffff', lineColor:'#000000',
            });
            ok = true;
        } catch(e) {}

        if (ok) {
            const svgStr  = new XMLSerializer().serializeToString(svgNode);
            const svgBlob = new Blob([svgStr],{type:'image/svg+xml;charset=utf-8'});
            const svgUrl  = URL.createObjectURL(svgBlob);
            await new Promise(resolve => {
                const img = new Image();
                img.onload = () => {
                    const cv=document.createElement('canvas');
                    cv.width=img.naturalWidth||img.width; cv.height=img.naturalHeight||img.height;
                    const ctx=cv.getContext('2d');
                    ctx.fillStyle='#fff'; ctx.fillRect(0,0,cv.width,cv.height);
                    ctx.drawImage(img,0,0);
                    pdf.addImage(cv.toDataURL('image/png'),'PNG',lfx+2,lfy+7,CELL_W-4,LH-18,'','FAST');
                    URL.revokeObjectURL(svgUrl); resolve();
                };
                img.onerror=()=>{ URL.revokeObjectURL(svgUrl); resolve(); };
                img.src=svgUrl;
            });
        }

        // kode angka barcode (di bawah barcode, sebelum harga)
        pdf.setFont('courier', 'bold'); pdf.setFontSize(sizeKey==='small'?8.5:11); pdf.setTextColor(10,10,10);
        pdf.text(P.barcode, lfx+CELL_W/2, lfy+LH-6, { align:'center' });

        // harga
        pdf.setFont('helvetica','bold');
        pdf.setFontSize(sizeKey==='small'?8.5:11);
        pdf.setTextColor(10,10,10);
        pdf.text(P.price, lfx+CELL_W/2, lfy+LH-2, { align:'center' });

        col++; if(col>=COLS){ col=0; row++; }
    }

    document.body.removeChild(off);
    pdf.save(`barcode_${P.barcode}_x${qty}.pdf`);
    showToast(`✅ PDF ${qty} label berhasil didownload!`);
}

/* ----------------------------------------------------------------
   HELPERS
---------------------------------------------------------------- */
function showToast(msg, isErr=false) {
    const t = document.getElementById('toast');
    t.className = 'toast' + (isErr?' err':'');
    document.getElementById('toastMsg').textContent = msg;
    t.classList.add('show');
    setTimeout(()=>t.classList.remove('show'), 4000);
}
function esc(s){ return String(s??'').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
</script>
</body>
</html>