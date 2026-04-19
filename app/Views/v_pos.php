<?php ob_start(); ?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Sora:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
/* ============================================================
   ROOT — Putih · Biru · Kuning
   ============================================================ */
:root {
    --bg:          #f4f6fb;
    --surface:     #ffffff;
    --surface2:    #eef2fa;
    --border:      #d0daea;
    --accent:      #1a73e8;
    --accent-lt:   #e8f0fd;
    --accent-glow: rgba(26,115,232,0.15);
    --yellow:      #f9a825;
    --yellow-lt:   #fff8e1;
    --red:         #d32f2f;
    --red-lt:      #fdecea;
    --green:       #1a7f3c;
    --text:        #1c2b4a;
    --muted:       #6b7a99;
    --mono:        'JetBrains Mono', monospace;
    --sans:        'Sora', sans-serif;
    --r:           12px;
    --r-lg:        20px;
    --shadow:      0 4px 20px rgba(26,115,232,0.12);
    --shadow-md:   0 8px 28px rgba(26,115,232,0.18);
}

*, *::before, *::after { box-sizing: border-box; }
/* Note: don't override html/body overflow here - it breaks sidebar overlay */

/* Pastikan sidebar toggle TETAP berfungsi di halaman POS */
.sidebar-toggle {
    display: flex !important;
    visibility: visible !important;
    pointer-events: auto !important;
    z-index: 9999 !important;
    position: relative !important;
    cursor: pointer !important;
}

/* Sidebar dan overlay harus di atas semua elemen POS */
.sidebar-overlay {
    z-index: 1099 !important;
}
.sidebar {
    z-index: 1100 !important;
}
.topbar {
    z-index: 1050 !important;
}

/* Reset margin/padding hanya untuk elemen POS, bukan global */
.pos-wrapper *,
.pos-wrapper *::before,
.pos-wrapper *::after {
    margin: 0;
    padding: 0;
}

/* ============================================================
   LAYOUT DESKTOP — 2 kolom
   ============================================================ */
.pos-wrapper {
    display: grid;
    grid-template-columns: 1fr 430px;
    gap: 20px;
    padding: 20px;
    /* Remove min-height: 100vh to avoid stacking context conflict with sidebar */
    align-items: start;
    background:
        radial-gradient(ellipse at 5% 0%,   rgba(26,115,232,0.07) 0%, transparent 45%),
        radial-gradient(ellipse at 95% 100%, rgba(249,168,37,0.07) 0%, transparent 45%),
        var(--bg);
    /* Do NOT use position, transform, or will-change here - would block sidebar overlay */
}

/* ============================================================
   SHARED PANEL
   ============================================================ */
.panel {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r-lg);
    box-shadow: var(--shadow);
}

/* ============================================================
   LEFT COLUMN
   ============================================================ */
.search-panel { padding: 16px 20px 16px; margin-bottom: 16px; }

.pos-header { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; flex-wrap: wrap; }
.pos-header h2 {
    font-size: 16px;
    font-weight: 700;
    color: var(--text);
    flex: 1;
    min-width: 120px;
    display: flex;
    align-items: center;
}
.pos-header h2 i { font-size: 18px; margin-right: 8px; }

.invoice-badge {
    font-family: var(--mono); font-size: 10px; color: var(--accent);
    background: var(--accent-lt); border: 1px solid rgba(26,115,232,0.25);
    border-radius: 8px; padding: 4px 10px;
}

.btn-help {
    background: var(--surface2); border: 1px solid var(--border);
    border-radius: 8px; color: var(--muted); padding: 5px 10px;
    cursor: pointer; font-size: 12px; font-family: var(--sans);
}

.search-wrap { position: relative; }
.search-wrap i {
    position: absolute; left: 14px; top: 50%;
    transform: translateY(-50%); color: var(--accent); font-size: 15px; pointer-events: none;
}
#barcodeInput {
    width: 100%; padding: 12px 14px 12px 42px;
    font-size: 14px; font-family: var(--sans);
    background: var(--surface2); border: 2px solid var(--border);
    border-radius: var(--r); color: var(--text); outline: none;
    transition: border-color .2s, box-shadow .2s;
}
#barcodeInput::placeholder { color: var(--muted); }
#barcodeInput:focus { border-color: var(--accent); box-shadow: 0 0 0 4px var(--accent-glow); }

#productList {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(148px, 1fr));
    gap: 14px; padding: 0 20px 20px;
}
.product-item {
    background: var(--surface); border: 1.5px solid var(--border);
    border-radius: var(--r); padding: 14px 10px 12px; text-align: center;
    cursor: pointer; transition: all .2s ease; position: relative; overflow: hidden;
    display: flex; flex-direction: column; align-items: stretch;
    padding: 0;
}
.product-item::after {
    content: ''; position: absolute; bottom: 0; left: 0; right: 0;
    height: 3px; background: linear-gradient(90deg, var(--accent), var(--yellow));
    opacity: 0; transition: opacity .2s;
}
.product-item:hover { border-color: var(--accent); transform: translateY(-3px); box-shadow: var(--shadow-md); }
.product-item:hover::after { opacity: 1; }
.product-item:active { transform: scale(0.96); }
.product-item .pos-prod-img { width:100%; aspect-ratio:1/1; object-fit:cover; display:block; background:var(--surface2); }
.product-item .pos-prod-placeholder { width:100%; aspect-ratio:1/1; background:var(--surface2); display:flex; align-items:center; justify-content:center; color:var(--border); }
.product-item .pos-prod-placeholder i { font-size:28px; }
.product-item .pos-prod-body { padding:8px 8px 9px; display:flex; flex-direction:column; align-items:center; gap:2px; flex:1; }
.product-item h4 { font-size: 13px; font-weight: 600; color: var(--text); margin-bottom: 5px; line-height: 1.4; }
.product-item .price { font-family: var(--mono); font-size: 13px; font-weight: 700; color: var(--accent); margin-bottom: 5px; }
.product-item .stock-badge { font-size: 11px; color: var(--muted); background: var(--surface2); border-radius: 6px; padding: 3px 7px; display: inline-block; }
.product-empty { grid-column: 1/-1; text-align: center; color: var(--muted); padding: 40px 20px; font-size: 14px; }
.product-empty i { font-size: 36px; margin-bottom: 10px; color: var(--border); display: block; }

/* ── OUT OF STOCK ── */
.product-item.out-of-stock {
    opacity: 0.55;
    cursor: not-allowed;
    pointer-events: none;
}
.product-item.out-of-stock:hover { transform: none; box-shadow: none; border-color: var(--border); }
.product-item.out-of-stock::after { display: none; }
.stock-badge.empty {
    background: var(--red-lt);
    color: var(--red);
    font-weight: 700;
}
.out-of-stock-overlay {
    position: absolute;
    top: 6px; right: 6px;
    background: var(--red);
    color: white;
    font-size: 9px;
    font-weight: 700;
    padding: 2px 7px;
    border-radius: 20px;
    letter-spacing: 0.5px;
    z-index: 2;
    pointer-events: none;
}

/* ============================================================
   RIGHT — CART PANEL
   ============================================================ */
.cart-panel {
    display: flex;
    flex-direction: column;
    padding: 18px;
    gap: 14px;
}

/* ============================================================
   SECTION HEADERS
   ============================================================ */
.section-header {
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 6px;
}
.section-header i {
    font-size: 13px;
    color: var(--accent);
    width: 16px;
}

/* ============================================================
   CUSTOMER
   ============================================================ */
.customer-section { margin-bottom: 2px; }

.fselect {
    width: 100%; padding: 9px 11px; font-size: 13px; font-family: var(--sans);
    background: var(--surface2); border: 1.5px solid var(--border);
    border-radius: var(--r); color: var(--text); outline: none;
    transition: border-color .2s, box-shadow .2s; cursor: pointer;
}
.fselect:focus { border-color: var(--accent); box-shadow: 0 0 0 4px var(--accent-glow); }

/* ============================================================
   CART ITEMS
   ============================================================ */
.cart-section {
    display: flex;
    flex-direction: column;
    max-height: 380px;
    overflow-y: auto;
    border: 1px solid var(--border);
    border-radius: var(--r);
    padding: 0 10px;
    background: var(--surface2);
}

.cart-section .section-header {
    position: sticky;
    top: 0;
    background: var(--surface2);
    padding: 10px 0 6px 0;
    margin: 0;
    z-index: 5;
    border-bottom: 1px solid var(--border);
}

#cartItems { padding: 6px 0 10px 0; }

.cart-item {
    display: flex; flex-direction: column; gap: 7px;
    padding: 10px 0;
    border-bottom: 1px solid var(--border);
    animation: fadeIn .2s ease;
}
.cart-item:last-child { border-bottom: none; }
@keyframes fadeIn { from { opacity:0; transform:translateY(-4px); } to { opacity:1; transform:none; } }

.ci-top { display: flex; justify-content: space-between; align-items: flex-start; }
.ci-name { font-size: 12px; font-weight: 600; color: var(--text); line-height: 1.4; }
.ci-price { font-family: var(--mono); font-size: 10px; color: var(--muted); margin-top: 2px; }
.ci-sub { font-family: var(--mono); font-size: 12px; font-weight: 700; color: var(--accent); white-space: nowrap; margin-left: 8px; }

.ci-ctrl { display: flex; align-items: center; gap: 5px; }
.qty-btn {
    width: 26px; height: 26px;
    border: 1.5px solid var(--border);
    background: white; color: var(--text); border-radius: 6px;
    cursor: pointer; font-size: 14px; font-weight: 700;
    display: flex; align-items: center; justify-content: center; transition: all .15s; flex-shrink: 0;
}
.qty-btn:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-lt); }
.qty-btn.del:hover { border-color: var(--red); color: var(--red); background: var(--red-lt); }
.qty-inp {
    width: 42px; padding: 3px; font-family: var(--mono); font-size: 12px; font-weight: 700;
    text-align: center; background: white; border: 1.5px solid var(--border);
    border-radius: 6px; color: var(--text); outline: none;
}
.qty-inp:focus { border-color: var(--accent); }
.cart-empty {
    text-align: center; color: var(--muted); padding: 30px 16px;
    font-size: 12px; background: transparent; border-radius: var(--r); margin: 8px 0;
}
.cart-empty i { font-size: 28px; color: var(--border); display: block; margin-bottom: 8px; }

/* ============================================================
   TOTALS SECTION
   ============================================================ */
.totals-section {
    background: var(--surface2);
    border-radius: var(--r);
    padding: 12px;
    border: 1px solid var(--border);
}

.total-row {
    display: flex; justify-content: space-between; align-items: center;
    font-size: 12px; margin-bottom: 8px; padding: 0 2px;
}
.total-row .lbl { color: var(--muted); }
.total-row .val { font-family: var(--mono); font-weight: 600; color: var(--text); }

.discount-row {
    display: flex; align-items: center; gap: 7px; margin-bottom: 10px;
}
.discount-row .section-header { margin-bottom: 0; min-width: 55px; }
.discount-input-wrap { flex: 1; display: flex; gap: 5px; align-items: center; }
.finput {
    flex: 1; padding: 8px 10px; font-size: 12px; font-family: var(--sans);
    background: white; border: 1.5px solid var(--border);
    border-radius: var(--r); color: var(--text); outline: none;
    transition: border-color .2s, box-shadow .2s;
}
.finput:focus { border-color: var(--accent); box-shadow: 0 0 0 4px var(--accent-glow); }
.disc-switch {
    display: flex; border: 1.5px solid var(--border);
    border-radius: var(--r); overflow: hidden; flex-shrink: 0;
}
.disc-switch button {
    padding: 0 12px; font-size: 12px; font-weight: 700; font-family: var(--mono);
    background: white; border: none; color: var(--muted); cursor: pointer;
    transition: all .15s; min-width: 40px; height: 34px;
}
.disc-switch button.active { background: var(--accent); color: white; }

.tax-row { display: flex; align-items: center; gap: 7px; margin-bottom: 12px; }
.tax-row .section-header { margin-bottom: 0; min-width: 55px; }
.tax-input {
    flex: 1; padding: 8px 10px; font-size: 12px; font-family: var(--sans);
    background: white; border: 1.5px solid var(--border);
    border-radius: var(--r); color: var(--text); outline: none;
}
.tax-input:focus { border-color: var(--accent); box-shadow: 0 0 0 4px var(--accent-glow); }

.total-grand {
    display: flex; justify-content: space-between; align-items: center;
    padding: 12px 14px;
    background: var(--accent-lt);
    border: 1.5px solid rgba(26,115,232,0.2);
    border-radius: var(--r);
    margin: 10px 0 4px;
}
.total-grand .lbl { font-size: 13px; font-weight: 700; color: var(--accent); }
.total-grand .val { font-family: var(--mono); font-size: 18px; font-weight: 700; color: var(--accent); }

/* ============================================================
   PAYMENT SECTION
   ============================================================ */
.payment-section {
    background: var(--surface2);
    border-radius: var(--r);
    padding: 12px;
    border: 1px solid var(--border);
}

.method-tabs-container {
    overflow-x: auto; overflow-y: hidden;
    margin-bottom: 10px; padding-bottom: 4px;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: thin;
    scrollbar-color: var(--accent) var(--border);
}
.method-tabs-container::-webkit-scrollbar { height: 3px; }
.method-tabs-container::-webkit-scrollbar-track { background: var(--border); border-radius: 4px; }
.method-tabs-container::-webkit-scrollbar-thumb { background: var(--accent); border-radius: 4px; }

.method-tabs { display: flex; gap: 5px; min-width: min-content; padding: 0 2px; }

.method-tab {
    min-width: 80px; padding: 7px 10px; font-size: 10px; font-weight: 600;
    text-align: center; background: white; border: 1.5px solid var(--border);
    border-radius: var(--r); color: var(--muted); cursor: pointer;
    transition: all .15s; white-space: nowrap;
    display: flex; flex-direction: column; align-items: center; gap: 2px;
}
.method-tab i { font-size: 13px; margin-bottom: 1px; }
.method-tab.active { border-color: var(--accent); color: var(--accent); background: var(--accent-lt); }
.method-tab.qris-tab i { color: #00B4A0; }
.method-tab.qris-tab.active { border-color: #00B4A0; color: #00B4A0; background: #e6f7f5; }

.payment-row {
    display: flex; align-items: center; gap: 7px; margin-bottom: 8px;
}
.payment-row .section-header { margin-bottom: 0; min-width: 55px; }
#paymentInput {
    flex: 1; padding: 8px 10px; font-size: 15px; font-family: var(--mono); font-weight: 700;
    background: white; border: 1.5px solid var(--border);
    border-radius: var(--r); color: var(--text); outline: none;
    transition: border-color .2s, box-shadow .2s;
}
#paymentInput:focus { border-color: var(--accent); box-shadow: 0 0 0 4px var(--accent-glow); }

#paymentShortcuts {
    display: grid; grid-template-columns: repeat(3,1fr);
    gap: 5px; margin-bottom: 8px;
}
.btn-sc {
    padding: 7px 4px; font-size: 11px; font-family: var(--mono); font-weight: 700;
    background: white; border: 1.5px solid var(--border);
    border-radius: var(--r); color: var(--text); cursor: pointer; transition: all .15s; text-align: center;
}
.btn-sc:hover { border-color: var(--yellow); color: var(--yellow); background: var(--yellow-lt); }
.btn-sc:active { transform: scale(0.94); }
.btn-sc.exact {
    grid-column: 1/-1; background: var(--yellow-lt);
    border-color: rgba(249,168,37,0.4); color: #b37800;
}
.btn-sc.exact:hover { border-color: var(--yellow); background: #fff0b3; color: #7a5200; }

.change-row {
    display: flex; justify-content: space-between; align-items: center;
    padding: 9px 12px; background: white; border: 1.5px solid var(--border);
    border-radius: var(--r); margin: 6px 0 3px;
}
.change-row .ch-lbl {
    font-size: 11px; color: var(--muted); font-weight: 600;
    display: flex; align-items: center; gap: 5px;
}
.change-row .ch-lbl i { color: var(--accent); }
#changeDisplay { font-family: var(--mono); font-size: 14px; font-weight: 700; color: var(--text); transition: color .3s; }

/* QRIS */
.qris-info {
    display: none; margin-top: 8px; padding: 10px;
    background: white; border: 1.5px solid #00B4A0;
    border-radius: var(--r); text-align: center;
}
.qris-info.show { display: block; animation: fadeIn .3s ease; }
.qris-info i { font-size: 40px; color: #00B4A0; margin-bottom: 6px; }
.qris-info p { font-size: 11px; color: var(--text); margin-bottom: 3px; }
.qris-info small { font-size: 9px; color: var(--muted); display: block; }

.payment-method-badge {
    display: inline-block; padding: 3px 7px; border-radius: var(--r);
    font-size: 10px; font-weight: 600; margin-left: 6px;
}
.payment-method-badge.cash   { background: var(--green); color: white; }
.payment-method-badge.card   { background: var(--accent); color: white; }
.payment-method-badge.transfer { background: var(--yellow); color: var(--text); }
.payment-method-badge.qris   { background: #00B4A0; color: white; }

/* ============================================================
   ACTION BUTTONS
   ============================================================ */
.action-buttons { display: flex; flex-direction: column; gap: 7px; margin-top: 3px; }

.btn-checkout {
    width: 100%; padding: 13px 14px; font-size: 14px;
    font-family: var(--sans); font-weight: 700; letter-spacing: .5px;
    background: linear-gradient(135deg, var(--accent), #1557b0);
    color: white; border: none; border-radius: var(--r);
    cursor: pointer; transition: all .2s;
    display: flex; align-items: center; justify-content: center; gap: 8px;
    box-shadow: 0 4px 14px var(--accent-glow);
    position: relative; overflow: hidden;
}
.btn-checkout::after { content:''; position:absolute; inset:0; background:white; opacity:0; transition:opacity .15s; }
.btn-checkout:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(26,115,232,.3); }
.btn-checkout:active::after { opacity:.1; }
.btn-checkout:disabled { opacity:.5; cursor:not-allowed; transform:none; }

.btn-reset {
    width: 100%; padding: 9px; font-size: 12px;
    font-family: var(--sans); font-weight: 600;
    background: transparent; color: var(--muted);
    border: 1.5px solid var(--border); border-radius: var(--r);
    cursor: pointer; transition: all .2s;
    display: flex; align-items: center; justify-content: center; gap: 6px;
}
.btn-reset:hover { border-color: var(--red); color: var(--red); background: var(--red-lt); }

.kbd-badge {
    font-family: var(--mono); font-size: 9px;
    background: rgba(255,255,255,.2); border-radius: 4px; padding: 2px 5px;
}
.kbd-hint {
    font-family: var(--mono); font-size: 9px; color: var(--muted);
    background: var(--surface2); border: 1px solid var(--border);
    border-bottom-width: 2px; border-radius: 4px; padding: 2px 5px; display: inline-block;
}

/* ============================================================
   TOAST
   ============================================================ */
#toast-container { position:fixed; top:20px; right:20px; z-index:9999; display:flex; flex-direction:column; gap:8px; pointer-events:none; }
.toast {
    display:flex; align-items:center; gap:10px; padding:10px 14px;
    border-radius:var(--r); border:1.5px solid; font-size:13px; font-weight:500;
    min-width:230px; box-shadow:var(--shadow-md);
    animation:slideIn .25s ease forwards; pointer-events:auto; background:white;
}
.toast.success { border-color:#34a853; color:#1e7e34; }
.toast.error   { border-color:var(--red); color:var(--red); }
.toast.warning { border-color:var(--yellow); color:#7a5200; }
.toast.info    { border-color:var(--accent); color:var(--accent); }
.toast.hide    { animation:slideOut .25s ease forwards; }
@keyframes slideIn  { from{opacity:0;transform:translateX(40px);} to{opacity:1;transform:none;} }
@keyframes slideOut { from{opacity:1;transform:none;} to{opacity:0;transform:translateX(40px);} }

/* ============================================================
   SHORTCUT MODAL
   ============================================================ */
#shortcutHelp {
    position:fixed; inset:0; background:rgba(28,43,74,.5);
    z-index:10000; display:none;
    align-items:center; justify-content:center; backdrop-filter:blur(4px);
}
.sc-modal {
    background:var(--surface); border:1.5px solid var(--border);
    border-top:4px solid var(--accent); border-radius:var(--r-lg);
    padding:24px; width:340px; max-width:90vw; box-shadow:var(--shadow-md);
}
.sc-modal h3 { font-size:15px; font-weight:700; color:var(--text); margin-bottom:14px; display:flex; align-items:center; gap:10px; }
.sc-list { display:flex; flex-direction:column; gap:9px; }
.sc-item { display:flex; justify-content:space-between; align-items:center; font-size:12px; color:var(--muted); }
.sc-item .keys { display:flex; gap:5px; }
.sc-close { margin-top:16px; width:100%; padding:9px; background:var(--surface2); border:1px solid var(--border); border-radius:var(--r); color:var(--text); cursor:pointer; font-family:var(--sans); font-size:13px; }

/* ============================================================
   MOBILE TOGGLE CART BUTTON
   ============================================================ */
.mobile-cart-toggle {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 500;
    background: var(--accent);
    color: white;
    border: none;
    border-radius: 50px;
    padding: 12px 20px;
    font-size: 13px;
    font-weight: 700;
    font-family: var(--sans);
    cursor: pointer;
    box-shadow: 0 6px 20px rgba(26,115,232,.4);
    display: none;
    align-items: center;
    gap: 8px;
    transition: all .2s;
    text-decoration: none;
    max-width: calc(100vw - 40px);
    overflow: hidden;
    white-space: nowrap;
}
.mobile-cart-toggle:hover { transform: translateY(-2px); box-shadow: 0 10px 28px rgba(26,115,232,.5); }
.mobile-cart-badge {
    background: var(--yellow);
    color: #333;
    font-size: 10px;
    font-weight: 800;
    border-radius: 50%;
    width: 20px; height: 20px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

/* ============================================================
   RESPONSIVE TABLET (≤1024px) - POS stack 1 kolom di bawah 1024
   ============================================================ */
@media (max-width: 1024px) {
    .pos-wrapper {
        grid-template-columns: 1fr;
        gap: 16px;
        padding: 16px;
    }

    .cart-panel {
        order: -1; /* cart di atas di tablet */
    }

    #productList {
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        gap: 10px;
        padding: 0 16px 16px;
    }
}

/* ============================================================
   RESPONSIVE MOBILE (≤768px) - Full mobile optimization
   ============================================================ */
@media (max-width: 768px) {
    .pos-wrapper {
        grid-template-columns: 1fr;
        gap: 14px;
        padding: 12px;
        padding-bottom: 110px;
    }

    .cart-panel { order: -1; }
    .cart-panel.mobile-hidden { display: none; }

    #productList {
        grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
        gap: 8px;
        padding: 0 12px 12px;
    }
    .product-item h4 { font-size: 11px; }
    .product-item .price { font-size: 11px; }
    .product-item { padding: 10px 8px; }
    .search-panel { padding: 12px 14px; }
    .pos-header h2 { font-size: 14px; }
    .mobile-cart-toggle { display: flex !important; }

    .cart-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(28,43,74,.55);
        z-index: 400;
        backdrop-filter: blur(2px);
    }
    .cart-overlay.active { display: block; }

    /* ═══════════════════════════════════════
       MOBILE CART PANEL — Bottom Sheet
       Struktur: fixed + flex column
       Hanya cart-section yang scroll
    ═══════════════════════════════════════ */
        /* Mobile cart: halaman terpisah (v_pos_cart.php) */
    .cart-panel { display: none !important; }
    .cart-overlay { display: none !important; }
}

/* ============================================================
   RESPONSIVE SMALL (≤480px)
   ============================================================ */
@media (max-width: 480px) {
    .pos-wrapper { padding: 10px; padding-bottom: 100px; }

    #productList {
        grid-template-columns: repeat(3, 1fr);
        gap: 6px;
        padding: 0 10px 10px;
    }

    .invoice-badge { display: none; }
    .method-tab { min-width: 66px; font-size: 9px; }
    .method-tab i { font-size: 12px; }

    /* cart-section tidak perlu max-height di sini karena sudah diatur flex di 768px */
    .ci-name { font-size: 12px; }
    .qty-btn { width: 28px; height: 28px; font-size: 15px; }
}

/* ── PROMO / VOUCHER ROW ── */
.promo-row {
    padding: 8px 0;
    border-bottom: 1px solid var(--border);
    margin-bottom: 8px;
}
.promo-input-wrap {
    display: flex;
    align-items: center;
    gap: 4px;
    background: var(--surface2);
    border: 1.5px solid var(--border);
    border-radius: 8px;
    padding: 4px 6px;
    transition: border-color .2s;
}
.promo-input-wrap:focus-within {
    border-color: var(--accent);
    background: #fff;
}
.promo-icon { color: var(--accent); font-size: 13px; padding: 0 2px; }
.promo-input {
    flex: 1;
    border: none;
    background: transparent;
    font-size: 12px;
    font-weight: 600;
    font-family: var(--mono);
    color: var(--text);
    outline: none;
    letter-spacing: 1px;
}
.promo-input::placeholder { font-weight: 400; letter-spacing: 0; font-family: var(--sans); }
.promo-input-wrap button {
    border: none;
    background: var(--accent);
    color: white;
    border-radius: 5px;
    width: 26px;
    height: 26px;
    cursor: pointer;
    font-size: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background .2s;
    flex-shrink: 0;
}
.promo-input-wrap button:hover { background: #1557b0; }

/* ── MOBILE CART: tampilkan produk seperti desktop ── */
/* mobile cart styles consolidated above */
</style>

<!-- Toast -->
<div id="toast-container"></div>

<!-- Cart Overlay (mobile) -->
<div class="cart-overlay" id="cartOverlay" onclick="toggleMobileCart()"></div>

<!-- Shortcut Help Modal -->
<div id="shortcutHelp">
    <div class="sc-modal">
        <h3><i class="fas fa-keyboard" style="color:var(--accent)"></i> Keyboard Shortcuts</h3>
        <div class="sc-list">
            <div class="sc-item"><span>Proses Checkout</span><span class="keys"><kbd class="kbd-hint">F12</kbd></span></div>
            <div class="sc-item"><span>Reset Transaksi</span><span class="keys"><kbd class="kbd-hint">Ctrl</kbd>+<kbd class="kbd-hint">R</kbd></span></div>
            <div class="sc-item"><span>Fokus ke Search</span><span class="keys"><kbd class="kbd-hint">Esc</kbd></span></div>
            <div class="sc-item"><span>Uang Pas</span><span class="keys"><kbd class="kbd-hint">Ctrl</kbd>+<kbd class="kbd-hint">E</kbd></span></div>
            <div class="sc-item"><span>Toggle Diskon %/Rp</span><span class="keys"><kbd class="kbd-hint">Ctrl</kbd>+<kbd class="kbd-hint">D</kbd></span></div>
            <div class="sc-item"><span>Tampilkan Shortcut</span><span class="keys"><kbd class="kbd-hint">?</kbd></span></div>
        </div>
        <button class="sc-close" onclick="document.getElementById('shortcutHelp').style.display='none'">Tutup</button>
    </div>
</div>

<!-- ============================================================
     MAIN LAYOUT
     ============================================================ -->
<div class="pos-wrapper">

    <!-- LEFT — Product Search -->
    <div>
        <div class="panel search-panel">
            <div class="pos-header">
                <h2><i class="fas fa-cash-register" style="color:var(--accent)"></i>Point of Sale</h2>
                <span class="invoice-badge"><?= $invoiceNumber ?></span>
                <button class="btn-help" onclick="document.getElementById('shortcutHelp').style.display='flex'">
                    <i class="fas fa-keyboard"></i> ?
                </button>
            </div>
            <div class="search-wrap">
                <i class="fas fa-barcode"></i>
                <input type="text" id="barcodeInput" placeholder="Scan barcode atau ketik nama produk... (Enter)" autofocus>
            </div>
        </div>

        <div id="productList">
            <div class="product-empty">
                <i class="fas fa-box-open"></i>
                Mulai ketik atau scan barcode untuk mencari produk
            </div>
        </div>
    </div>

    <!-- RIGHT — Cart Panel (mobile: slide-up) -->
    <div class="cart-panel panel" id="cartPanel" style="display:none" data-desktop-cart="1">
        <!-- Drag handle (mobile only) -->
        <div class="cart-drag-handle" id="cartDragHandle"></div>

        <!-- Customer -->
        <div class="customer-section">
            <div class="section-header">
                <i class="fas fa-user"></i>
                <span>Customer</span>
                <?php if (!$showCustomer): ?>
                    <span style="margin-left:auto;font-size:10px;background:#fff3cd;color:#856404;border:1px solid #ffc107;border-radius:6px;padding:2px 7px;font-weight:600;display:flex;align-items:center;gap:4px;">
                        <i class="fas fa-lock" style="font-size:9px"></i> Nonaktif
                    </span>
                <?php endif; ?>
            </div>
            <?php if (!$showCustomer): ?>
                <div id="customerDisabledNotice" style="
                    background: #fff8e1;
                    border: 1.5px solid #ffc107;
                    border-radius: var(--r);
                    padding: 9px 12px;
                    font-size: 12px;
                    color: #7a5200;
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    cursor: pointer;
                " onclick="window.open('index.php?url=receipt','_blank')">
                    <i class="fas fa-exclamation-triangle" style="color:#f9a825;font-size:14px;flex-shrink:0"></i>
                    <span>Nama customer dinonaktifkan. <u style="font-weight:700;">Aktifkan di Format Struk</u> untuk menggunakannya.</span>
                </div>
                <select id="customerId" class="fselect" disabled style="
                    opacity: 0.45;
                    pointer-events: none;
                    cursor: not-allowed;
                    background: #f0f0f0;
                    color: #aaa;
                    border-color: #ddd;
                    margin-top: 6px;
                ">
                    <option value="">Pelanggan Umum</option>
                </select>
            <?php else: ?>
                <select id="customerId" class="fselect">
                    <option value="">Pelanggan Umum</option>
                    <?php foreach ($customers as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= $c['name'] ?></option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>
        </div>

        <!-- Cart Items -->
        <div class="cart-section">
            <div class="section-header">
                <i class="fas fa-shopping-cart"></i>
                <span>Keranjang <span id="cartCount" style="color:var(--accent)"></span></span>
            </div>
            <div id="cartItems">
                <div class="cart-empty"><i class="fas fa-cart-plus"></i>Keranjang masih kosong</div>
            </div>
        </div>

        <!-- Totals -->
        <div class="totals-section">
            <div class="total-row">
                <span class="lbl">Subtotal</span>
                <span class="val" id="subtotalDisplay">Rp 0</span>
            </div>

            <!-- Kode Promo / Voucher -->
            <div class="promo-row">
                <div class="promo-input-wrap">
                    <div class="promo-icon"><i class="fas fa-ticket-alt"></i></div>
                    <input type="text" id="promoCodeInput" class="promo-input"
                           placeholder="Kode promo / voucher" autocomplete="off"
                           style="text-transform:uppercase">
                    <button id="promoApplyBtn" onclick="applyPromo()" title="Terapkan">
                        <i class="fas fa-check"></i>
                    </button>
                    <button id="promoClearBtn" onclick="clearPromo()" title="Hapus promo" style="display:none;background:var(--red)">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div id="promoStatus" style="display:none;font-size:11px;margin-top:5px;padding:5px 8px;border-radius:6px"></div>
            </div>

            <!-- Diskon -->
            <div class="discount-row">
                <div class="section-header">
                    <i class="fas fa-tag"></i>
                    <span>Diskon <span id="discPromoLabel" style="font-size:10px;color:var(--accent);display:none">(+Promo)</span></span>
                </div>
                <div class="discount-input-wrap">
                    <input type="number" id="discountInput" value="0" class="finput" placeholder="0" min="0">
                    <div class="disc-switch">
                        <button id="discRpBtn" class="active" onclick="setDiscountMode('rp')">Rp</button>
                        <button id="discPctBtn" onclick="setDiscountMode('pct')">%</button>
                    </div>
                </div>
            </div>

            <!-- Pajak -->
            <div class="tax-row">
                <div class="section-header">
                    <i class="fas fa-percent"></i>
                    <span>Pajak</span>
                </div>
                <input type="number" id="taxInput" value="0" class="tax-input" placeholder="0" min="0" max="100">
            </div>

            <!-- Grand Total -->
            <div class="total-grand">
                <span class="lbl">TOTAL</span>
                <span class="val" id="totalDisplay">Rp 0</span>
            </div>
        </div>

        <!-- Payment -->
        <div class="payment-section">
            <div class="section-header">
                <i class="fas fa-money-bill-wave"></i>
                <span>Metode Bayar</span>
            </div>

            <!-- Method Tabs -->
            <div class="method-tabs-container">
                <div class="method-tabs">
                    <div class="method-tab active" data-method="cash">
                        <i class="fas fa-money-bill"></i>
                        Tunai
                    </div>
                    <div class="method-tab" data-method="card">
                        <i class="fas fa-credit-card"></i>
                        Kartu
                    </div>
                    <div class="method-tab" data-method="transfer">
                        <i class="fas fa-university"></i>
                        Transfer
                    </div>
                    <div class="method-tab qris-tab" data-method="qris">
                        <i class="fas fa-qrcode"></i>
                        QRIS
                    </div>
                </div>
            </div>

            <select id="paymentMethod" style="display:none">
                <option value="cash">Tunai</option>
                <option value="card">Kartu</option>
                <option value="transfer">Transfer</option>
                <option value="qris">QRIS</option>
            </select>

            <!-- Payment Method Preview -->
            <div style="display: flex; align-items: center; justify-content: flex-end; margin-bottom: 7px;">
                <span style="font-size: 10px; color: var(--muted);">Pembayaran:</span>
                <span id="paymentMethodPreview" class="payment-method-badge cash">Tunai</span>
            </div>

            <!-- QRIS Info -->
            <div id="qrisInfo" class="qris-info">
                <i class="fas fa-qrcode"></i>
                <p>Scan QRIS untuk membayar</p>
                <small>Buka aplikasi pembayaran yang mendukung QRIS</small>
            </div>

            <!-- Jumlah Bayar -->
            <div class="payment-row">
                <div class="section-header">
                    <i class="fas fa-hand-holding-usd"></i>
                    <span>Bayar</span>
                </div>
                <input type="number" id="paymentInput" placeholder="0" class="finput">
            </div>

            <!-- Shortcut Bayar -->
            <div id="paymentShortcuts">
                <button type="button" class="btn-sc" data-amount="10000">10K</button>
                <button type="button" class="btn-sc" data-amount="20000">20K</button>
                <button type="button" class="btn-sc" data-amount="50000">50K</button>
                <button type="button" class="btn-sc" data-amount="100000">100K</button>
                <button type="button" class="btn-sc" data-amount="200000">200K</button>
                <button type="button" class="btn-sc" data-amount="500000">500K</button>
                <button type="button" class="btn-sc exact" id="exactBtn">
                    <i class="fas fa-equals"></i>Uang Pas
                    <span class="kbd-hint">Ctrl+E</span>
                </button>
            </div>

            <!-- Kembalian -->
            <div class="change-row">
                <span class="ch-lbl"><i class="fas fa-coins"></i>Kembalian</span>
                <span id="changeDisplay">Rp 0</span>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <button id="checkoutBtn" class="btn-checkout">
                <i class="fas fa-check-circle"></i>PROSES CHECKOUT
                <span class="kbd-badge">F12</span>
            </button>
            <button id="resetBtn" class="btn-reset">
                <i class="fas fa-redo"></i>Reset Transaksi
                <span class="kbd-hint">Ctrl+R</span>
            </button>
        </div>

    </div><!-- end cart-panel -->
</div><!-- end pos-wrapper -->

<!-- Mobile Cart FAB Button -->
<a href="index.php?url=pos/cart" id="mobileCartBtn" class="mobile-cart-toggle" onclick="saveCartAndGo(event)">
    <i class="fas fa-shopping-cart"></i>
    <span>Keranjang</span>
    <span class="mobile-cart-badge" id="mobileCartBadge" style="display:none">0</span>
</a>

<script>
    let cart = [];
    let selectedPaymentMethod = 'cash';
    let discountMode = 'rp';
    let mobileCartOpen = false;
    let appliedPromo = null;
    let promoDiscount = 0;
    const invoiceNumber = '<?= $invoiceNumber ?>';
    const isMobilePOS = () => window.innerWidth <= 768;
    const CART_KEY = 'pos_cart_v1';

    // Load cart dari sessionStorage HANYA jika kembali dari halaman cart mobile
    (function() {
        try {
            const fromCart = sessionStorage.getItem('pos_from_cart');
            if (fromCart === '1') {
                sessionStorage.removeItem('pos_from_cart'); // hapus flag
                const saved = sessionStorage.getItem(CART_KEY);
                if (saved) { cart = JSON.parse(saved); updateCart(); }
            } else {
                // Refresh biasa / transaksi baru → bersihkan cart lama
                sessionStorage.removeItem(CART_KEY);
            }
        } catch(e) {}
    })();

    // Simpan cart ke sessionStorage lalu navigasi ke halaman cart
    function saveCartAndGo(e) {
        if (!isMobilePOS()) { e.preventDefault(); return; }
        sessionStorage.setItem(CART_KEY, JSON.stringify(cart));
        sessionStorage.setItem('pos_from_cart', '1'); // tandai: pergi ke cart
        // Biarkan link berjalan normal
    }

    /* toggleMobileCart: tidak dipakai di mobile (pakai halaman terpisah) */
    function toggleMobileCart() {
        if (isMobilePOS()) {
            sessionStorage.setItem(CART_KEY, JSON.stringify(cart));
            sessionStorage.setItem('pos_from_cart', '1'); // tandai: pergi ke cart
            window.location.href = 'index.php?url=pos/cart';
        }
    }

    function showToastPOS(msg, type='info', dur=2500) {
        const icons = {success:'fa-check-circle',error:'fa-exclamation-circle',warning:'fa-exclamation-triangle',info:'fa-info-circle'};
        const t = $(`<div class="toast ${type}"><i class="fas ${icons[type]}"></i><span>${msg}</span></div>`);
        $('#toast-container').append(t);
        setTimeout(()=>{ t.addClass('hide'); setTimeout(()=>t.remove(),300); }, dur);
    }
    // Gunakan var (bukan const) agar tidak konflik saat main.js juga mendeklarasikan fungsi yang sama
    var showSuccess = m => showToastPOS(m,'success');
    var showError   = m => showToastPOS(m,'error',3500);
    var showWarning = m => showToastPOS(m,'warning');
    var showInfo    = m => showToastPOS(m,'info');

    /* ===== DISCOUNT MODE ===== */
    function setDiscountMode(mode) {
        discountMode = mode;
        if (mode === 'rp') {
            $('#discRpBtn').addClass('active'); $('#discPctBtn').removeClass('active');
            $('#discountInput').attr('placeholder','0').removeAttr('max');
        } else {
            $('#discPctBtn').addClass('active'); $('#discRpBtn').removeClass('active');
            $('#discountInput').attr('placeholder','0').attr('max','100');
        }
        $('#discountInput').val(0);
        calculateTotal();
    }

    /* ===== UPDATE PAYMENT METHOD PREVIEW ===== */
    function updatePaymentMethodPreview(method) {
        const preview = $('#paymentMethodPreview');
        preview.removeClass('cash card transfer qris').addClass(method);
        const methodNames = {'cash':'Tunai','card':'Kartu','transfer':'Transfer','qris':'QRIS'};
        preview.text(methodNames[method]);
    }

    /* ===== INIT ===== */
    $(document).ready(function () {
    // Desktop: tampilkan cart panel
    if (!isMobilePOS()) {
        document.getElementById('cartPanel').style.display = '';
        document.getElementById('mobileCartBtn').style.display = 'none';
    }

        $('#barcodeInput').focus();

        // Barcode scanner support: langsung tambah saat Enter
        $('#barcodeInput').on('keypress', function(e) {
            if (e.which === 13) {
                const v = $(this).val().trim();
                if (v) { searchProduct(v); $(this).val(''); }
            }
        });

        // Auto-search by name/barcode saat ketik
        let searchTimer;
        $('#barcodeInput').on('input', function() {
            clearTimeout(searchTimer);
            const kw = $(this).val().trim();
            if (kw.length >= 2) {
                searchTimer = setTimeout(() => searchByNameOrBarcode(kw), 300);
            } else if (kw.length === 0) {
                resetProductList();
            }
        });

        $('#discountInput, #taxInput, #paymentInput').on('input', calculateTotal);
        $('#checkoutBtn').on('click', checkout);

        $('#resetBtn').on('click', function() {
            if (cart.length > 0) { if (confirm('Reset transaksi ini?')) location.reload(); }
            else location.reload();
        });

        $('.method-tab').on('click', function() {
            selectedPaymentMethod = $(this).data('method');
            $('.method-tab').removeClass('active');
            $(this).addClass('active');
            $('#paymentMethod').val(selectedPaymentMethod);
            updatePaymentMethodPreview(selectedPaymentMethod);

            if (selectedPaymentMethod === 'cash') {
                $('#paymentShortcuts').show();
                $('#paymentInput').prop('readonly', false).val('');
                $('#qrisInfo').removeClass('show');
            } else if (selectedPaymentMethod === 'qris') {
                $('#paymentShortcuts').hide();
                $('#paymentInput').prop('readonly', true).val(Math.ceil(getTotal()));
                $('#qrisInfo').addClass('show');
                updateChange();
            } else {
                $('#paymentShortcuts').hide();
                $('#paymentInput').prop('readonly', false).val(Math.ceil(getTotal()));
                $('#qrisInfo').removeClass('show');
                updateChange();
            }
        });

        $('#paymentShortcuts').on('click', '.btn-sc:not(.exact)', function() {
            $('#paymentInput').val($(this).data('amount')); updateChange();
        });

        $('#exactBtn').on('click', function() {
            $('#paymentInput').val(Math.ceil(getTotal())); updateChange();
        });

        /* Keyboard shortcuts */
        $(document).on('keydown', function(e) {
            const isInput = ['input','select','textarea'].includes(document.activeElement.tagName.toLowerCase());
            if (e.key === 'F12')                       { e.preventDefault(); checkout(); }
            else if (e.ctrlKey && e.key === 'r')       { e.preventDefault(); $('#resetBtn').trigger('click'); }
            else if (e.ctrlKey && e.key === 'e')       { e.preventDefault(); $('#exactBtn').trigger('click'); }
            else if (e.ctrlKey && e.key === 'd')       { e.preventDefault(); setDiscountMode(discountMode==='rp'?'pct':'rp'); }
            else if (!isInput && e.key === '?')        { document.getElementById('shortcutHelp').style.display='flex'; }
            else if (e.key === 'Escape') {
                const h = document.getElementById('shortcutHelp');
                if (h.style.display==='flex') h.style.display='none';
                else { $('#barcodeInput').focus(); if(mobileCartOpen) toggleMobileCart(); }
            }
        });
    });

    function resetProductList() {
        $('#productList').html('<div class="product-empty"><i class="fas fa-box-open"></i>Mulai ketik atau scan barcode untuk mencari produk</div>');
    }

    /* ===== SEARCH — Barcode ===== */
    function searchProduct(barcode) {
        $.get('index.php?url=pos/searchProduct', {barcode}, function(res) {
            if (res.success) addToCart(res.product);
            else showError('Produk tidak ditemukan: ' + barcode);
        }).fail(()=>showError('Tidak dapat menghubungi server!'));
    }

    function searchByNameOrBarcode(keyword) {
        // Jika murni angka → coba barcode dulu, fallback ke nama
        const isNumeric = /^[0-9]+$/.test(keyword);
        if (isNumeric && keyword.length >= 3) {
            $.get('index.php?url=pos/searchProduct', {barcode: keyword}, function(res) {
                if (res.success) {
                    const p = res.product;
                    const safe = JSON.stringify(p).replace(/'/g,"&#39;");
                    const outOfStock = parseInt(p.stock) <= 0;
                    const cardClass  = outOfStock ? 'product-item out-of-stock' : 'product-item';
                    const stockClass = outOfStock ? 'stock-badge empty' : 'stock-badge';
                    const stockLabel = outOfStock
                        ? `<i class="fas fa-times-circle" style="margin-right:2px"></i>Habis`
                        : `<i class="fas fa-cube" style="margin-right:2px"></i>${p.stock} ${p.unit||""}`;
                    const overlayHtml = outOfStock ? '<span class="out-of-stock-overlay">HABIS</span>' : '';
                    const clickAttr  = outOfStock ? '' : `onclick='addToCart(${safe})'`;
                    const imgHtml = p.photo
                        ? `<img class="pos-prod-img" src="<?= asset("uploads/products/") ?>${p.photo}" alt="${p.name}" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'"><div class="pos-prod-placeholder" style="display:none"><i class="fas fa-image"></i></div>`
                        : `<div class="pos-prod-placeholder"><i class="fas fa-image"></i></div>`;
                    $('#productList').html(`<div class="${cardClass}" ${clickAttr}>${overlayHtml}${imgHtml}<div class="pos-prod-body"><h4>${p.name}</h4><div class="price">${formatRupiah(p.selling_price)}</div><span class="${stockClass}">${stockLabel}</span></div></div>`);
                } else {
                    // Fallback ke search nama
                    searchByName(keyword);
                }
            }).fail(() => searchByName(keyword));
        } else {
            searchByName(keyword);
        }
    }

    function searchByName(keyword) {
        $.get('index.php?url=pos/searchByName', {keyword}, function(res) {
            if (res.products && res.products.length > 0) {
                let html = '';
                res.products.forEach(p => {
                    const safe = JSON.stringify(p).replace(/'/g,"&#39;");
                    const outOfStock = parseInt(p.stock) <= 0;
                    const cardClass  = outOfStock ? 'product-item out-of-stock' : 'product-item';
                    const stockClass = outOfStock ? 'stock-badge empty' : 'stock-badge';
                    const stockLabel = outOfStock
                        ? `<i class="fas fa-times-circle" style="margin-right:2px"></i>Habis`
                        : `<i class="fas fa-cube" style="margin-right:2px"></i>${p.stock} ${p.unit||""}`;
                    const overlayHtml = outOfStock ? '<span class="out-of-stock-overlay">HABIS</span>' : '';
                    const clickAttr  = outOfStock ? '' : `onclick='addToCart(${safe})'`;
                    const imgHtml = p.photo
                        ? `<img class="pos-prod-img" src="<?= asset("uploads/products/") ?>${p.photo}" alt="${p.name}" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'"><div class="pos-prod-placeholder" style="display:none"><i class="fas fa-image"></i></div>`
                        : `<div class="pos-prod-placeholder"><i class="fas fa-image"></i></div>`;
                    html += `<div class="${cardClass}" ${clickAttr}>
                        ${overlayHtml}
                        ${imgHtml}
                        <div class="pos-prod-body">
                          <h4>${p.name}</h4>
                          <div class="price">${formatRupiah(p.selling_price)}</div>
                          <span class="${stockClass}">${stockLabel}</span>
                        </div>
                    </div>`;
                });
                $('#productList').html(html);
            } else {
                $('#productList').html('<div class="product-empty"><i class="fas fa-search-minus"></i>Tidak ada produk ditemukan</div>');
            }
        }).fail(()=>showError('Tidak dapat mengambil data produk!'));
    }

    /* ===== CART ===== */
    function addToCart(product) {
        // ── Blokir produk habis ──
        if (parseInt(product.stock) <= 0) {
            showError('⛔ Stok ' + product.name + ' sudah habis!');
            return;
        }
        const ex = cart.find(i => i.id == product.id);
        if (ex) {
            if (ex.quantity < parseInt(product.stock)) { ex.quantity++; showInfo('Jumlah ditambah: '+product.name); }
            else { showWarning('⚠️ Stok tidak cukup! Maks: ' + product.stock); return; }
        } else {
            cart.push({id:product.id, name:product.name, price:parseFloat(product.selling_price), quantity:1, stock:parseInt(product.stock)});
            showSuccess('✅ Ditambahkan: '+product.name);
        }
        updateCart();
        // Mobile: update badge saja, cart ada di halaman terpisah
        if (isMobilePOS()) { sessionStorage.setItem(CART_KEY, JSON.stringify(cart)); }
    }

    function removeFromCart(i) {
        const n = cart[i].name; cart.splice(i,1); showWarning('Dihapus: '+n); updateCart();
    }

    function updateQuantity(i, qty) {
        if (qty <= 0) { removeFromCart(i); return; }
        if (qty > cart[i].stock) { showWarning('Stok tidak cukup! Maks: '+cart[i].stock); return; }
        cart[i].quantity = qty; updateCart();
    }

    function updateCart() {
        const count = cart.reduce((s,i)=>s+i.quantity, 0);
        $('#cartCount').text(cart.length > 0 ? `(${cart.length})` : '');

        // Update mobile badge
        if (count > 0) {
            $('#mobileCartBadge').text(count).show();
        } else {
            $('#mobileCartBadge').hide();
        }

        if (cart.length === 0) {
            $('#cartItems').html('<div class="cart-empty"><i class="fas fa-cart-plus"></i>Keranjang masih kosong</div>');
            calculateTotal(); return;
        }
        let html = '';
        cart.forEach((item, i) => {
            const sub = item.price * item.quantity;
            html += `<div class="cart-item">
                <div class="ci-top">
                    <div>
                        <div class="ci-name">${item.name}</div>
                        <div class="ci-price">${formatRupiah(item.price)} / pcs</div>
                    </div>
                    <span class="ci-sub">${formatRupiah(sub)}</span>
                </div>
                <div class="ci-ctrl">
                    <button class="qty-btn" onclick="updateQuantity(${i},${item.quantity-1})">−</button>
                    <input class="qty-inp" type="number" value="${item.quantity}"
                           onchange="updateQuantity(${i},parseInt(this.value)||0)" min="1" max="${item.stock}">
                    <button class="qty-btn" onclick="updateQuantity(${i},${item.quantity+1})">+</button>
                    <button class="qty-btn del" onclick="removeFromCart(${i})" title="Hapus">
                        <i class="fas fa-trash-alt" style="font-size:9px"></i>
                    </button>
                </div>
            </div>`;
        });
        $('#cartItems').html(html);
        calculateTotal();
        // Sync ke sessionStorage supaya halaman cart bisa baca
        try { sessionStorage.setItem(CART_KEY, JSON.stringify(cart)); } catch(e) {}
    }

    /* ===== TOTALS ===== */
    function getDiscountRp() {
        const subtotal = cart.reduce((s,i)=>s+i.price*i.quantity, 0);
        const val = parseFloat($('#discountInput').val()) || 0;
        const manualDisc = discountMode === 'pct' ? subtotal * val / 100 : val;
        return manualDisc + promoDiscount;
    }

    function getTotal() {
        const subtotal = cart.reduce((s,i)=>s+i.price*i.quantity, 0);
        const discRp   = getDiscountRp();
        const taxPct   = parseFloat($('#taxInput').val()) || 0;
        const tax      = (subtotal - discRp) * taxPct / 100;
        return Math.max(0, subtotal - discRp + tax);
    }

    function calculateTotal() {
        const subtotal = cart.reduce((s,i)=>s+i.price*i.quantity, 0);
        const discRp   = getDiscountRp();
        const taxPct   = parseFloat($('#taxInput').val()) || 0;
        const tax      = (subtotal - discRp) * taxPct / 100;
        const total    = Math.max(0, subtotal - discRp + tax);

        $('#subtotalDisplay').text(formatRupiah(subtotal));
        $('#totalDisplay').text(formatRupiah(total));

        if (selectedPaymentMethod !== 'cash') {
            $('#paymentInput').val(Math.ceil(total));
        }
        updateChange();
        updateMobileCartBtn();
    }

    function updateChange() {
        const total   = getTotal();
        const payment = parseFloat($('#paymentInput').val()) || 0;
        const change  = payment - total;
        if (payment === 0) {
            $('#changeDisplay').text('Rp 0').css('color','var(--text)');
        } else if (payment < total) {
            $('#changeDisplay').text('− '+formatRupiah(total-payment)).css('color','var(--red)');
        } else {
            $('#changeDisplay').text(formatRupiah(change)).css('color','var(--green)');
        }
    }

    /* ===== CHECKOUT ===== */
    function checkout() {
        if (cart.length === 0) { showWarning('Keranjang masih kosong!'); return; }
        const subtotal = cart.reduce((s,i)=>s+i.price*i.quantity, 0);
        const discRp   = getDiscountRp();
        const taxPct   = parseFloat($('#taxInput').val()) || 0;
        const tax      = (subtotal - discRp) * taxPct / 100;
        const total    = Math.max(0, subtotal - discRp + tax);
        const payment  = parseFloat($('#paymentInput').val()) || 0;

        if (selectedPaymentMethod === 'cash' && payment < total) {
            showError('Pembayaran kurang! Kurang: '+formatRupiah(total-payment));
            $('#paymentInput').focus();
            return;
        }

        const cartItems = cart.map(i=>({id:i.id,name:i.name,price:i.price,quantity:i.quantity,subtotal:i.price*i.quantity}));
        $('#checkoutBtn').prop('disabled',true).html('<i class="fas fa-spinner fa-spin"></i> Memproses...');

        $.ajax({
            url:'index.php?url=pos/checkout', type:'POST',
            data: {
                csrf_token:'<?= csrf() ?>',
                invoice_number:invoiceNumber,
                customer_id:$('#customerId').val()||'',
                cart_items:JSON.stringify(cartItems),
                subtotal, discount:discRp, tax, total,
                payment_method:selectedPaymentMethod,
                payment_amount:payment,
                change_amount:payment-total,
                notes:'',
                promo_code: appliedPromo ? appliedPromo.promo.code : '',
                promo_id: appliedPromo ? appliedPromo.promo.id : ''
            },
            dataType:'json',
            success(res) {
                if (res.success) {
                    // ── Hapus cart dari sessionStorage SEBELUM reload ──
                    try { sessionStorage.removeItem(CART_KEY); } catch(e) {}
                    showSuccess('✅ Transaksi berhasil! Siap transaksi baru.');
                    setTimeout(() => resetTransaction(res.invoice_number), 1200);
                } else {
                    showError('❌ '+res.message);
                    $('#checkoutBtn').prop('disabled',false).html('<i class="fas fa-check-circle"></i>PROSES CHECKOUT <span class="kbd-badge">F12</span>');
                }
            },
            error() {
                showError('❌ Tidak dapat menyimpan transaksi!');
                $('#checkoutBtn').prop('disabled',false).html('<i class="fas fa-check-circle"></i>PROSES CHECKOUT <span class="kbd-badge">F12</span>');
            }
        });
    }

    /* ===== RESET TRANSACTION (after successful checkout) ===== */
    function resetTransaction(newInvoice) {
        // ── Pastikan sessionStorage bersih sebelum reload ──
        try { sessionStorage.removeItem(CART_KEY); } catch(e) {}
        cart = [];

        // Reload halaman agar CSRF token & invoice number fresh
        location.reload();
    }

    /* ===== PROMO / VOUCHER ===== */
    function applyPromo() {
        const code = $('#promoCodeInput').val().trim().toUpperCase();
        if (!code) { showWarning('Masukkan kode promo terlebih dahulu'); return; }
        const subtotal = cart.reduce((s,i)=>s+i.price*i.quantity, 0);
        if (subtotal <= 0) { showWarning('Tambahkan produk ke keranjang terlebih dahulu'); return; }

        $('#promoApplyBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
        $.ajax({
            url: 'index.php?url=promo/check',
            type: 'GET',
            data: { code: code, total: subtotal },
            dataType: 'json',
            success(res) {
                $('#promoApplyBtn').prop('disabled', false).html('<i class="fas fa-check"></i>');
                const status = $('#promoStatus');
                if (res.success) {
                    appliedPromo = res;
                    promoDiscount = res.discount_amount;
                    const discVal = res.promo.type === 'percent'
                        ? res.promo.value + '%'
                        : 'Rp ' + formatRupiah(res.promo.value).replace('Rp ','');
                    status.show().css({background:'#d1fae5',color:'#065f46'})
                        .html('<i class="fas fa-check-circle"></i> <b>' + res.promo.name + '</b> — Hemat ' + formatRupiah(res.discount_amount));
                    $('#discPromoLabel').show();
                    $('#promoClearBtn').show();
                    $('#promoCodeInput').prop('readonly', true);
                    calculateTotal();
                    showSuccess('Promo "' + code + '" berhasil diterapkan!');
                } else {
                    appliedPromo = null; promoDiscount = 0;
                    status.show().css({background:'#fee2e2',color:'#991b1b'})
                        .html('<i class="fas fa-times-circle"></i> ' + res.message);
                    calculateTotal();
                }
            },
            error() {
                $('#promoApplyBtn').prop('disabled', false).html('<i class="fas fa-check"></i>');
                showError('Gagal memeriksa kode promo');
            }
        });
    }

    function clearPromo() {
        appliedPromo = null;
        promoDiscount = 0;
        $('#promoCodeInput').val('').prop('readonly', false);
        $('#promoStatus').hide();
        $('#discPromoLabel').hide();
        $('#promoClearBtn').hide();
        calculateTotal();
        showInfo('Promo dihapus');
    }

    // Enter key on promo input triggers apply
    $(document).on('keypress', '#promoCodeInput', function(e) {
        if (e.which === 13) applyPromo();
    });

    /* ===== UPDATE MOBILE CART BUTTON ===== */
    function updateMobileCartBtn() {
        if (!isMobilePOS()) {
            $('#mobileCartBtn').hide();
            return;
        }
        const totalItems = cart.reduce((s,i)=>s+i.quantity, 0);
        const total = getTotal();
        if (totalItems > 0) {
            $('#mobileCartBtn').html(
                '<i class="fas fa-shopping-cart"></i>' +
                '<span>' + formatRupiah(total) + '</span>' +
                '<span class="mobile-cart-badge" id="mobileCartBadge">' + totalItems + '</span>'
            );
            $('#mobileCartBtn').show();
        } else {
            $('#mobileCartBtn').html(
                '<i class="fas fa-shopping-cart"></i>' +
                '<span>Keranjang</span>' +
                '<span class="mobile-cart-badge" id="mobileCartBadge" style="display:none">0</span>'
            );
            $('#mobileCartBtn').hide();
        }
    }

        function formatRupiah(n) {
        return 'Rp '+Math.floor(n).toString().replace(/(\d)(?=(\d{3})+(?!\d))/g,'$1.');
    }
</script>

<?php
$content = ob_get_clean();
$title = 'Point of Sale (POS)';
include APP_PATH . 'Views/layouts/app.php';
?>