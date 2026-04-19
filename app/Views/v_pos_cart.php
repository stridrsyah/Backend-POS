<?php
/**
 * v_pos_cart.php — Halaman Keranjang Mobile (terpisah dari v_pos.php)
 * Akses: index.php?url=pos/cart
 * Cart disimpan di sessionStorage dan di-sync via JS antar halaman
 */
ob_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
<title>Keranjang Belanja</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js"></script>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; }
:root {
    --accent: #1a73e8; --accent-lt: #e8f0fd;
    --green: #1a7f3c; --red: #d32f2f; --red-lt: #fdecea;
    --yellow: #f9a825;
    --text: #1c2b4a; --muted: #6b7a99;
    --border: #d0daea; --surface2: #eef2fa;
    --r: 12px; --mono: 'JetBrains Mono', monospace; --sans: 'Sora', sans-serif;
}
html, body {
    font-family: var(--sans);
    background: #f4f6fb;
    color: var(--text);
    min-height: 100vh;
}

/* ── TOPBAR ── */
.topbar {
    position: sticky;
    top: 0;
    z-index: 100;
    background: #fff;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    box-shadow: 0 2px 8px rgba(26,115,232,.08);
}
.btn-back {
    width: 38px; height: 38px;
    border-radius: 10px;
    border: 1.5px solid var(--border);
    background: #fff;
    color: var(--text);
    display: flex; align-items: center; justify-content: center;
    font-size: 16px;
    cursor: pointer;
    flex-shrink: 0;
    text-decoration: none;
}
.btn-back:active { background: var(--surface2); }
.topbar-title {
    flex: 1;
    font-size: 16px;
    font-weight: 700;
    color: var(--text);
}
.topbar-count {
    background: var(--accent);
    color: #fff;
    border-radius: 20px;
    padding: 3px 10px;
    font-size: 12px;
    font-weight: 700;
    min-width: 28px;
    text-align: center;
}

/* ── MAIN SCROLL AREA ── */
.cart-page {
    padding: 12px 16px 140px; /* bottom padding untuk fixed footer */
}

/* ── CUSTOMER ── */
.section-card {
    background: #fff;
    border-radius: var(--r);
    border: 1px solid var(--border);
    padding: 14px;
    margin-bottom: 12px;
}
.section-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
    color: var(--muted);
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 10px;
}
.section-label i { color: var(--accent); font-size: 13px; }
.fselect {
    width: 100%; padding: 10px 12px; font-size: 14px;
    font-family: var(--sans);
    background: var(--surface2); border: 1.5px solid var(--border);
    border-radius: var(--r); color: var(--text); outline: none;
}
.fselect:focus { border-color: var(--accent); }

/* ── CART ITEMS ── */
.cart-empty-msg {
    text-align: center;
    padding: 40px 20px;
    color: var(--muted);
    font-size: 14px;
}
.cart-empty-msg i { font-size: 36px; display: block; margin-bottom: 10px; color: var(--border); }

.cart-item {
    display: flex;
    flex-direction: column;
    gap: 10px;
    padding: 14px 0;
    border-bottom: 1px solid var(--border);
}
.cart-item:last-child { border-bottom: none; }

.ci-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
}
.ci-left { flex: 1; min-width: 0; }
.ci-name {
    font-size: 14px;
    font-weight: 600;
    color: var(--text);
    line-height: 1.4;
    word-break: break-word;
}
.ci-price {
    font-size: 12px;
    color: var(--muted);
    font-family: var(--mono);
    margin-top: 3px;
}
.ci-sub {
    font-size: 15px;
    font-weight: 700;
    color: var(--accent);
    font-family: var(--mono);
    white-space: nowrap;
    flex-shrink: 0;
}

.ci-ctrl {
    display: flex;
    align-items: center;
    gap: 8px;
}
.qty-btn {
    width: 36px; height: 36px;
    border: 1.5px solid var(--border);
    background: #fff;
    color: var(--text);
    border-radius: 9px;
    cursor: pointer;
    font-size: 18px;
    font-weight: 700;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    -webkit-tap-highlight-color: transparent;
}
.qty-btn:active { background: var(--surface2); }
.qty-btn.del { border-color: #fca5a5; color: var(--red); }
.qty-btn.del:active { background: var(--red-lt); }
.qty-inp {
    width: 56px; padding: 7px 4px;
    font-family: var(--mono); font-size: 15px; font-weight: 700;
    text-align: center;
    background: var(--surface2); border: 1.5px solid var(--border);
    border-radius: 9px; color: var(--text); outline: none;
}
.qty-inp:focus { border-color: var(--accent); background: #fff; }

/* ── PROMO ── */
.promo-wrap {
    display: flex;
    gap: 6px;
    align-items: center;
    background: var(--surface2);
    border: 1.5px solid var(--border);
    border-radius: var(--r);
    padding: 6px 10px;
    transition: border-color .2s;
}
.promo-wrap:focus-within { border-color: var(--accent); background: #fff; }
.promo-wrap i { color: var(--accent); font-size: 14px; }
.promo-inp {
    flex: 1; border: none; background: transparent;
    font-size: 13px; font-weight: 600; font-family: var(--mono);
    color: var(--text); outline: none; letter-spacing: 1px;
}
.promo-inp::placeholder { font-weight: 400; letter-spacing: 0; font-family: var(--sans); font-size: 13px; }
.promo-btn {
    border: none; border-radius: 7px;
    width: 32px; height: 32px;
    cursor: pointer; font-size: 13px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.promo-btn.apply { background: var(--accent); color: #fff; }
.promo-btn.clear { background: var(--red); color: #fff; display: none; }
#promoStatus {
    display: none;
    font-size: 12px;
    margin-top: 8px;
    padding: 7px 10px;
    border-radius: 8px;
}

/* ── TOTALS ── */
.total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 7px 0;
    font-size: 14px;
    border-bottom: 1px solid var(--surface2);
}
.total-row:last-child { border-bottom: none; }
.total-row .lbl { color: var(--muted); }
.total-row .val { font-weight: 600; font-family: var(--mono); }
.total-grand {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0 0;
    margin-top: 4px;
    border-top: 2px solid var(--border);
}
.total-grand .lbl { font-size: 13px; font-weight: 700; color: var(--muted); }
.total-grand .val { font-size: 22px; font-weight: 800; color: var(--accent); font-family: var(--mono); }

/* ── DISKON INPUT ── */
.disc-row {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 0;
    border-bottom: 1px solid var(--surface2);
}
.disc-row .lbl { color: var(--muted); font-size: 14px; flex: 1; }
.disc-input-wrap { display: flex; gap: 5px; align-items: center; }
.finput {
    width: 90px; padding: 7px 10px;
    font-size: 14px; font-family: var(--mono); font-weight: 600;
    background: var(--surface2); border: 1.5px solid var(--border);
    border-radius: var(--r); color: var(--text); outline: none; text-align: right;
}
.finput:focus { border-color: var(--accent); background: #fff; }
.disc-switch {
    display: flex;
    border: 1.5px solid var(--border);
    border-radius: var(--r);
    overflow: hidden;
}
.disc-switch button {
    border: none; background: #fff; color: var(--muted);
    padding: 7px 10px; font-size: 12px; font-weight: 700;
    cursor: pointer; font-family: var(--sans);
}
.disc-switch button.active { background: var(--accent); color: #fff; }

/* ── PAYMENT ── */
.method-tabs {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 6px;
    margin-bottom: 12px;
}
.method-tab {
    border: 1.5px solid var(--border);
    border-radius: 10px;
    background: #fff;
    padding: 10px 4px;
    text-align: center;
    cursor: pointer;
    font-size: 11px;
    font-weight: 600;
    color: var(--muted);
    display: flex; flex-direction: column; align-items: center; gap: 4px;
    -webkit-tap-highlight-color: transparent;
    transition: all .15s;
}
.method-tab i { font-size: 18px; }
.method-tab.active {
    border-color: var(--accent);
    background: var(--accent-lt);
    color: var(--accent);
}

.pay-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
}
.pay-row .lbl { color: var(--muted); font-size: 13px; min-width: 50px; }
.pay-input {
    flex: 1; padding: 11px 12px;
    font-size: 16px; font-family: var(--mono); font-weight: 700;
    background: var(--surface2); border: 1.5px solid var(--border);
    border-radius: var(--r); color: var(--text); outline: none; text-align: right;
}
.pay-input:focus { border-color: var(--accent); background: #fff; }

.shortcuts {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 6px;
    margin-bottom: 10px;
}
.btn-sc {
    border: 1.5px solid var(--border);
    background: #fff; color: var(--text);
    padding: 8px 4px; font-size: 12px; font-weight: 600;
    border-radius: 9px; cursor: pointer; font-family: var(--sans);
    -webkit-tap-highlight-color: transparent;
}
.btn-sc:active { background: var(--surface2); }
.btn-sc.exact { border-color: var(--accent); color: var(--accent); }

.change-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: var(--surface2);
    border-radius: var(--r);
    padding: 10px 14px;
    font-size: 14px;
}
.change-row .lbl { color: var(--muted); font-weight: 600; }
.change-row .val { font-family: var(--mono); font-weight: 700; font-size: 16px; }

/* ── FIXED FOOTER ── */
.footer-checkout {
    position: fixed;
    bottom: 0; left: 0; right: 0;
    background: #fff;
    border-top: 1px solid var(--border);
    padding: 12px 16px;
    z-index: 50;
    box-shadow: 0 -4px 16px rgba(26,115,232,.1);
}
.btn-checkout {
    width: 100%;
    padding: 15px;
    background: var(--accent);
    color: #fff;
    border: none;
    border-radius: var(--r);
    font-size: 15px;
    font-weight: 700;
    font-family: var(--sans);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    -webkit-tap-highlight-color: transparent;
}
.btn-checkout:disabled { opacity: .5; cursor: not-allowed; }
.btn-checkout:active:not(:disabled) { opacity: .9; }

/* ── TOAST ── */
#toast {
    position: fixed;
    top: 70px; left: 50%;
    transform: translateX(-50%);
    z-index: 9999;
    display: none;
    padding: 10px 18px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
    box-shadow: 0 4px 16px rgba(0,0,0,.15);
}
#toast.success { background: #d1fae5; color: #065f46; }
#toast.error   { background: #fee2e2; color: #991b1b; }
#toast.info    { background: #dbeafe; color: #1e40af; }
#toast.warning { background: #fef3c7; color: #92400e; }
</style>
</head>
<body>

<!-- Topbar -->
<div class="topbar">
    <a href="index.php?url=pos" class="btn-back"><i class="fas fa-arrow-left"></i></a>
    <span class="topbar-title"><i class="fas fa-shopping-cart" style="color:var(--accent);margin-right:6px"></i>Keranjang</span>
    <span class="topbar-count" id="topCount">0</span>
</div>

<!-- Toast -->
<div id="toast"></div>

<!-- Scrollable content -->
<div class="cart-page">

    <!-- Customer -->
    <div class="section-card">
        <div class="section-label">
            <i class="fas fa-user"></i> Customer
            <?php if (!$showCustomer): ?>
                <span style="margin-left:auto;font-size:10px;background:#fff3cd;color:#856404;border:1px solid #ffc107;border-radius:6px;padding:2px 7px;font-weight:600;display:flex;align-items:center;gap:4px;">
                    <i class="fas fa-lock" style="font-size:9px"></i> Nonaktif
                </span>
            <?php endif; ?>
        </div>
        <?php if (!$showCustomer): ?>
            <div style="
                background:#fff8e1;
                border:1.5px solid #ffc107;
                border-radius:var(--r);
                padding:10px 12px;
                font-size:12px;
                color:#7a5200;
                display:flex;
                align-items:center;
                gap:8px;
                margin-bottom:6px;
                cursor:pointer;
            " onclick="window.open('index.php?url=receipt','_blank')">
                <i class="fas fa-exclamation-triangle" style="color:#f9a825;font-size:15px;flex-shrink:0"></i>
                <span>Nama customer dinonaktifkan. Tap untuk <u style="font-weight:700;">aktifkan di Format Struk</u>.</span>
            </div>
            <select id="customerId" class="fselect" disabled style="opacity:0.45;pointer-events:none;cursor:not-allowed;background:#f0f0f0;color:#aaa;border-color:#ddd;">
                <option value="">Pelanggan Umum</option>
            </select>
        <?php else: ?>
            <select id="customerId" class="fselect">
                <option value="">Pelanggan Umum</option>
                <?php foreach ($customers as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                <?php endforeach; ?>
            </select>
        <?php endif; ?>
    </div>

    <!-- Cart Items -->
    <div class="section-card">
        <div class="section-label"><i class="fas fa-shopping-cart"></i> Item Belanja <span id="itemCount" style="color:var(--accent)"></span></div>
        <div id="cartItems">
            <div class="cart-empty-msg">
                <i class="fas fa-cart-plus"></i>
                Keranjang kosong.<br>
                <a href="index.php?url=pos" style="color:var(--accent)">← Kembali untuk pilih produk</a>
            </div>
        </div>
    </div>

    <!-- Promo -->
    <div class="section-card">
        <div class="section-label"><i class="fas fa-ticket-alt"></i> Kode Promo / Voucher</div>
        <div class="promo-wrap">
            <i class="fas fa-tag"></i>
            <input type="text" id="promoCodeInput" class="promo-inp" placeholder="Masukkan kode promo"
                   autocomplete="off" style="text-transform:uppercase">
            <button class="promo-btn apply" id="promoApplyBtn" onclick="applyPromo()"><i class="fas fa-check"></i></button>
            <button class="promo-btn clear" id="promoClearBtn" onclick="clearPromo()"><i class="fas fa-times"></i></button>
        </div>
        <div id="promoStatus"></div>
    </div>

    <!-- Totals & Diskon -->
    <div class="section-card">
        <div class="total-row">
            <span class="lbl">Subtotal</span>
            <span class="val" id="subtotalDisplay">Rp 0</span>
        </div>

        <!-- Diskon manual -->
        <div class="disc-row">
            <span class="lbl"><i class="fas fa-tag" style="color:var(--accent);margin-right:4px"></i> Diskon</span>
            <div class="disc-input-wrap">
                <input type="number" id="discountInput" value="0" class="finput" min="0">
                <div class="disc-switch">
                    <button id="discRpBtn" class="active" onclick="setDiscountMode('rp')">Rp</button>
                    <button id="discPctBtn" onclick="setDiscountMode('pct')">%</button>
                </div>
            </div>
        </div>

        <!-- Pajak -->
        <div class="disc-row">
            <span class="lbl"><i class="fas fa-percent" style="color:var(--accent);margin-right:4px"></i> Pajak (%)</span>
            <input type="number" id="taxInput" value="0" class="finput" style="width:70px" min="0" max="100">
        </div>

        <div class="total-grand">
            <span class="lbl">TOTAL</span>
            <span class="val" id="totalDisplay">Rp 0</span>
        </div>
    </div>

    <!-- Payment -->
    <div class="section-card">
        <div class="section-label"><i class="fas fa-money-bill-wave"></i> Metode Pembayaran</div>

        <div class="method-tabs">
            <div class="method-tab active" data-method="cash">
                <i class="fas fa-money-bill"></i> Tunai
            </div>
            <div class="method-tab" data-method="card">
                <i class="fas fa-credit-card"></i> Kartu
            </div>
            <div class="method-tab" data-method="transfer">
                <i class="fas fa-university"></i> Transfer
            </div>
            <div class="method-tab" data-method="qris">
                <i class="fas fa-qrcode"></i> QRIS
            </div>
        </div>

        <div class="pay-row">
            <span class="lbl">Bayar</span>
            <input type="number" id="paymentInput" class="pay-input" placeholder="0" inputmode="numeric">
        </div>

        <div class="shortcuts" id="payShortcuts">
            <button class="btn-sc" data-amount="10000">10K</button>
            <button class="btn-sc" data-amount="20000">20K</button>
            <button class="btn-sc" data-amount="50000">50K</button>
            <button class="btn-sc" data-amount="100000">100K</button>
            <button class="btn-sc" data-amount="200000">200K</button>
            <button class="btn-sc" data-amount="500000">500K</button>
            <button class="btn-sc exact" id="exactBtn">Uang Pas</button>
        </div>

        <div class="change-row">
            <span class="lbl"><i class="fas fa-coins" style="margin-right:5px"></i>Kembalian</span>
            <span class="val" id="changeDisplay" style="color:var(--text)">Rp 0</span>
        </div>
    </div>

</div><!-- end cart-page -->

<!-- Fixed Checkout Button -->
<div class="footer-checkout">
    <button class="btn-checkout" id="checkoutBtn" onclick="checkout()">
        <i class="fas fa-check-circle"></i> PROSES CHECKOUT
    </button>
</div>

<script>
// ── State ──
const CART_KEY   = 'pos_cart_v1';
const INVOICE_KEY = 'pos_invoice_v1';
const invoiceNumber = '<?= htmlspecialchars($invoiceNumber) ?>';

let cart             = [];
let selectedMethod   = 'cash';
let discountMode     = 'rp';
let appliedPromo     = null;
let promoDiscount    = 0;

// ── Init ──
$(function() {
    loadCart();
    renderCart();
    calculateTotal();

    // Sync invoice number
    sessionStorage.setItem(INVOICE_KEY, invoiceNumber);

    // Discount & tax input
    $('#discountInput, #taxInput').on('input', calculateTotal);
    $('#paymentInput').on('input', updateChange);

    // Payment shortcuts
    $(document).on('click', '.btn-sc[data-amount]', function() {
        $('#paymentInput').val($(this).data('amount'));
        updateChange();
    });
    $('#exactBtn').on('click', function() {
        $('#paymentInput').val(Math.ceil(getTotal()));
        updateChange();
    });

    // Method tabs
    $('.method-tab').on('click', function() {
        selectedMethod = $(this).data('method');
        $('.method-tab').removeClass('active');
        $(this).addClass('active');
        if (selectedMethod === 'cash') {
            $('#payShortcuts').show();
            $('#paymentInput').prop('readonly', false).val('');
        } else {
            $('#payShortcuts').hide();
            $('#paymentInput').prop('readonly', true).val(Math.ceil(getTotal()));
        }
        updateChange();
    });
});

// ── Cart Storage ──
function loadCart() {
    try {
        const raw = sessionStorage.getItem(CART_KEY);
        cart = raw ? JSON.parse(raw) : [];
    } catch(e) { cart = []; }
}
function saveCart() {
    sessionStorage.setItem(CART_KEY, JSON.stringify(cart));
}

// ── Render Cart ──
function renderCart() {
    const count = cart.reduce((s,i) => s + i.quantity, 0);
    $('#topCount').text(count);
    $('#itemCount').text(cart.length ? '(' + cart.length + ' produk)' : '');

    if (!cart.length) {
        $('#cartItems').html('<div class="cart-empty-msg"><i class="fas fa-cart-plus"></i>Keranjang kosong.<br><a href="index.php?url=pos" style="color:var(--accent)">← Pilih produk</a></div>');
        calculateTotal();
        return;
    }

    let html = '';
    cart.forEach((item, i) => {
        const sub = item.price * item.quantity;
        html += `
        <div class="cart-item">
            <div class="ci-top">
                <div class="ci-left">
                    <div class="ci-name">${escHtml(item.name)}</div>
                    <div class="ci-price">${rp(item.price)} / pcs</div>
                </div>
                <span class="ci-sub">${rp(sub)}</span>
            </div>
            <div class="ci-ctrl">
                <button class="qty-btn" onclick="updateQty(${i}, ${item.quantity - 1})">−</button>
                <input class="qty-inp" type="number" inputmode="numeric" value="${item.quantity}"
                    onchange="updateQty(${i}, parseInt(this.value)||0)" min="1" max="${item.stock}">
                <button class="qty-btn" onclick="updateQty(${i}, ${item.quantity + 1})">+</button>
                <button class="qty-btn del" onclick="removeItem(${i})">
                    <i class="fas fa-trash-alt" style="font-size:12px"></i>
                </button>
            </div>
        </div>`;
    });
    $('#cartItems').html(html);
    calculateTotal();
}

function updateQty(i, qty) {
    if (qty <= 0) { removeItem(i); return; }
    if (qty > cart[i].stock) { showToast('Stok tidak cukup! Maks: ' + cart[i].stock, 'warning'); return; }
    cart[i].quantity = qty;
    saveCart();
    renderCart();
}
function removeItem(i) {
    const name = cart[i].name;
    cart.splice(i, 1);
    saveCart();
    renderCart();
    showToast('Dihapus: ' + name, 'info');
}

// ── Totals ──
function getSubtotal() { return cart.reduce((s,i) => s + i.price * i.quantity, 0); }

function getDiscountRp() {
    const sub = getSubtotal();
    const val = parseFloat($('#discountInput').val()) || 0;
    const manual = discountMode === 'pct' ? sub * val / 100 : val;
    return manual + promoDiscount;
}

function getTotal() {
    const sub    = getSubtotal();
    const disc   = getDiscountRp();
    const taxPct = parseFloat($('#taxInput').val()) || 0;
    const tax    = (sub - disc) * taxPct / 100;
    return Math.max(0, sub - disc + tax);
}

function calculateTotal() {
    const sub    = getSubtotal();
    const disc   = getDiscountRp();
    const taxPct = parseFloat($('#taxInput').val()) || 0;
    const tax    = (sub - disc) * taxPct / 100;
    const total  = Math.max(0, sub - disc + tax);

    $('#subtotalDisplay').text(rp(sub));
    $('#totalDisplay').text(rp(total));

    if (selectedMethod !== 'cash') {
        $('#paymentInput').val(Math.ceil(total));
    }
    updateChange();
}

function updateChange() {
    const total   = getTotal();
    const payment = parseFloat($('#paymentInput').val()) || 0;
    const diff    = payment - total;
    const el = $('#changeDisplay');
    if (payment === 0) {
        el.text('Rp 0').css('color', 'var(--text)');
    } else if (payment < total) {
        el.text('− ' + rp(total - payment)).css('color', 'var(--red)');
    } else {
        el.text(rp(diff)).css('color', 'var(--green)');
    }
}

function setDiscountMode(mode) {
    discountMode = mode;
    $('#discRpBtn, #discPctBtn').removeClass('active');
    $('#disc' + (mode === 'rp' ? 'Rp' : 'Pct') + 'Btn').addClass('active');
    $('#discountInput').val(0);
    calculateTotal();
}

// ── Promo ──
function applyPromo() {
    const code = $('#promoCodeInput').val().trim().toUpperCase();
    if (!code) { showToast('Masukkan kode promo', 'warning'); return; }
    const sub = getSubtotal();
    if (sub <= 0) { showToast('Tambahkan produk dulu', 'warning'); return; }

    $('#promoApplyBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
    $.ajax({
        url: 'index.php?url=promo/check',
        type: 'GET',
        data: { code, total: sub },
        dataType: 'json',
        success(res) {
            $('#promoApplyBtn').prop('disabled', false).html('<i class="fas fa-check"></i>');
            const st = $('#promoStatus');
            if (res.success) {
                appliedPromo  = res;
                promoDiscount = res.discount_amount;
                st.show().css({ background: '#d1fae5', color: '#065f46' })
                  .html('<i class="fas fa-check-circle"></i> <b>' + res.promo.name + '</b> — Hemat ' + rp(res.discount_amount));
                $('#promoClearBtn').show();
                $('#promoCodeInput').prop('readonly', true);
                calculateTotal();
                showToast('Promo berhasil!', 'success');
            } else {
                appliedPromo = null; promoDiscount = 0;
                st.show().css({ background: '#fee2e2', color: '#991b1b' })
                  .html('<i class="fas fa-times-circle"></i> ' + res.message);
                calculateTotal();
            }
        },
        error() {
            $('#promoApplyBtn').prop('disabled', false).html('<i class="fas fa-check"></i>');
            showToast('Gagal cek promo', 'error');
        }
    });
}

function clearPromo() {
    appliedPromo = null; promoDiscount = 0;
    $('#promoCodeInput').val('').prop('readonly', false);
    $('#promoStatus').hide().text('');
    $('#promoClearBtn').hide();
    calculateTotal();
    showToast('Promo dihapus', 'info');
}

// ── Checkout ──
function checkout() {
    if (!cart.length) { showToast('Keranjang kosong!', 'warning'); return; }
    const sub     = getSubtotal();
    const disc    = getDiscountRp();
    const taxPct  = parseFloat($('#taxInput').val()) || 0;
    const tax     = (sub - disc) * taxPct / 100;
    const total   = Math.max(0, sub - disc + tax);
    const payment = parseFloat($('#paymentInput').val()) || 0;

    if (selectedMethod === 'cash' && payment < total) {
        showToast('Pembayaran kurang: ' + rp(total - payment), 'error');
        $('#paymentInput').focus();
        return;
    }

    const items = cart.map(i => ({ id: i.id, name: i.name, price: i.price, quantity: i.quantity, subtotal: i.price * i.quantity }));
    $('#checkoutBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Memproses...');

    $.ajax({
        url: 'index.php?url=pos/checkout',
        type: 'POST',
        data: {
            csrf_token:     '<?= csrf() ?>',
            invoice_number: invoiceNumber,
            customer_id:    $('#customerId').val() || '',
            cart_items:     JSON.stringify(items),
            subtotal: sub, discount: disc, tax, total,
            payment_method: selectedMethod,
            payment_amount: payment,
            change_amount:  payment - total,
            notes:          '',
            promo_code:     appliedPromo ? appliedPromo.promo.code : '',
            promo_id:       appliedPromo ? appliedPromo.promo.id : ''
        },
        dataType: 'json',
        success(res) {
            if (res.success) {
                sessionStorage.removeItem(CART_KEY);
                showToast('✅ Transaksi berhasil!', 'success');
                setTimeout(() => { window.location.href = 'index.php?url=pos'; }, 1500);
            } else {
                showToast('❌ ' + res.message, 'error');
                $('#checkoutBtn').prop('disabled', false).html('<i class="fas fa-check-circle"></i> PROSES CHECKOUT');
            }
        },
        error() {
            showToast('❌ Gagal menyimpan transaksi', 'error');
            $('#checkoutBtn').prop('disabled', false).html('<i class="fas fa-check-circle"></i> PROSES CHECKOUT');
        }
    });
}

// ── Helpers ──
function rp(n) {
    return 'Rp ' + Math.floor(n).toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1.');
}
function escHtml(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}
function showToast(msg, type = 'info') {
    const el = $('#toast');
    el.removeClass('success error info warning').addClass(type).text(msg).show();
    setTimeout(() => el.fadeOut(300), 2500);
}
</script>
</body>
</html>
<?php
// Halaman ini standalone, tidak pakai layout app.php
$content = ob_get_clean();
echo $content;
?>