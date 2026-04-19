<?php
/**
 * v_produk_pdf.php
 * Laporan Data Produk — Format Profesional & Formal
 * Akses: index.php?url=products/exportPdf
 */

// Kelompokkan produk per supplier
$grouped = [];
foreach ($products as $p) {
    $sup = $p['supplier_name'] ?? 'Tanpa Supplier';
    $grouped[$sup][] = $p;
}
ksort($grouped);

$totalProduk = count($products);
$totalStok   = array_sum(array_column($products, 'stock'));
$totalNilai  = array_sum(array_map(fn($p) => $p['stock'] * $p['selling_price'], $products));
$totalBeli   = array_sum(array_map(fn($p) => $p['stock'] * $p['purchase_price'], $products));
$lowStock    = count(array_filter($products, fn($p) => $p['stock'] <= ($p['min_stock'] ?? 0)));
$aktifCount  = count(array_filter($products, fn($p) => $p['is_active']));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Data Produk — <?= date('d-m-Y') ?></title>
<style>
/* ── RESET ── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

/* ── SCREEN ── */
body {
    font-family: 'Times New Roman', Times, serif;
    font-size: 11px;
    color: #1a1a1a;
    background: #d8d8d8;
    padding: 28px 16px 40px;
    line-height: 1.5;
}

/* ── TOOLBAR (screen only) ── */
.toolbar {
    max-width: 1160px;
    margin: 0 auto 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #fff;
    border: 1px solid #bbb;
    padding: 11px 20px;
    gap: 12px;
}
.toolbar-left strong { font-size: 13px; color: #1a1a1a; font-weight: 700; display: block; font-family: Arial, sans-serif; }
.toolbar-left span   { font-size: 10.5px; color: #666; font-family: Arial, sans-serif; }
.toolbar-right { display: flex; gap: 10px; }
.btn {
    padding: 7px 18px;
    border: 1.5px solid #333;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    font-family: Arial, sans-serif;
    background: #fff;
    color: #1a1a1a;
    transition: background .15s;
}
.btn-print  { background: #1a3a6b; color: #fff; border-color: #1a3a6b; }
.btn-print:hover  { background: #122d56; }
.btn-close:hover  { background: #f5f5f5; }

/* ── PAGE WRAP ── */
.page-wrap {
    max-width: 1160px;
    margin: 0 auto;
    background: #fff;
    box-shadow: 0 4px 20px rgba(0,0,0,.15);
}

/* ═══════════════════════════════
   HEADER — Formal Letterhead Style
═══════════════════════════════ */
.doc-header {
    border-bottom: 4px double #1a3a6b;
    padding: 0;
}
.doc-header-top {
    background: #1a3a6b;
    padding: 18px 36px 14px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 20px;
}
.doc-title-block {}
.doc-company {
    font-size: 10px;
    color: rgba(255,255,255,.65);
    text-transform: uppercase;
    letter-spacing: 1.2px;
    font-family: Arial, sans-serif;
    font-weight: 400;
    margin-bottom: 4px;
}
.doc-title {
    font-size: 20px;
    font-weight: 700;
    color: #fff;
    letter-spacing: .5px;
    line-height: 1.2;
    font-family: Arial, sans-serif;
    text-transform: uppercase;
}
.doc-subtitle {
    font-size: 10px;
    color: rgba(255,255,255,.65);
    margin-top: 4px;
    font-family: Arial, sans-serif;
    font-style: italic;
}
.doc-ref-block {
    text-align: right;
    padding-top: 2px;
}
.doc-ref-line {
    font-size: 10px;
    color: rgba(255,255,255,.7);
    font-family: Arial, sans-serif;
    margin-bottom: 3px;
}
.doc-ref-line strong {
    color: #fff;
    font-weight: 600;
}

/* Meta strip below header top */
.doc-header-meta {
    background: #eef1f8;
    border-top: 1px solid #c8d0e2;
    border-bottom: 1px solid #c8d0e2;
    padding: 8px 36px;
    display: flex;
    gap: 32px;
    flex-wrap: wrap;
}
.doc-meta-item {
    font-size: 10px;
    color: #444;
    font-family: Arial, sans-serif;
}
.doc-meta-item .meta-label {
    color: #888;
    font-weight: 400;
    text-transform: uppercase;
    letter-spacing: .4px;
    font-size: 9px;
    display: block;
    margin-bottom: 1px;
}
.doc-meta-item strong {
    color: #1a1a1a;
    font-weight: 700;
}

/* ═══════════════════════════════
   SUMMARY BAR
═══════════════════════════════ */
.summary-bar {
    display: grid;
    grid-template-columns: repeat(6, 1fr);
    border-bottom: 2px solid #1a3a6b;
    background: #f5f7fc;
}
.summary-cell {
    padding: 12px 10px 11px;
    text-align: center;
    border-right: 1px solid #d0d7e8;
}
.summary-cell:last-child { border-right: none; }
.summary-val {
    font-size: 16px;
    font-weight: 700;
    color: #1a3a6b;
    letter-spacing: -.2px;
    line-height: 1.2;
    font-family: Arial, sans-serif;
}
.summary-val.danger { color: #8b0000; }
.summary-val.green  { color: #1a5c2e; }
.summary-val.sm     { font-size: 11.5px; }
.summary-lbl {
    font-size: 8.5px;
    color: #666;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .55px;
    margin-top: 4px;
    font-family: Arial, sans-serif;
}

/* ═══════════════════════════════
   BODY
═══════════════════════════════ */
.doc-body { padding: 24px 32px 28px; }

/* ── SUPPLIER SECTION ── */
.supplier-section { 
    margin-bottom: 28px; 
    page-break-inside: avoid;
}
.supplier-section:last-child { margin-bottom: 0; }

.supplier-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 14px;
    background: #eef1f8;
    border-left: 4px solid #1a3a6b;
    border-top: 1px solid #c8d0e2;
    border-bottom: 1px solid #c8d0e2;
    border-right: 1px solid #c8d0e2;
    margin-bottom: 0;
}
.supplier-heading-name {
    font-size: 11.5px;
    font-weight: 700;
    color: #1a1a1a;
    font-family: Arial, sans-serif;
    letter-spacing: .1px;
    text-transform: uppercase;
}
.supplier-heading-sub {
    font-size: 9.5px;
    color: #666;
    font-family: Arial, sans-serif;
    margin-top: 1px;
}
.supplier-heading-count {
    display: flex;
    align-items: center;
    gap: 10px;
}
.count-badge {
    font-size: 9.5px;
    font-weight: 700;
    color: #1a3a6b;
    background: #d9e2f3;
    border: 1px solid #b0bfd8;
    padding: 2px 10px;
    font-family: Arial, sans-serif;
    letter-spacing: .2px;
}
.supplier-stats {
    font-size: 9.5px;
    color: #666;
    font-family: Arial, sans-serif;
}

/* ── TABLE ── */
.tbl-wrap {
    border: 1px solid #bdc5d8;
    border-top: none;
}
table {
    width: 100%;
    border-collapse: collapse;
    font-size: 10.5px;
}
thead tr {
    background: #2a4d8f;
}
thead th {
    padding: 7px 9px;
    text-align: left;
    font-weight: 700;
    font-size: 9px;
    text-transform: uppercase;
    letter-spacing: .5px;
    color: #fff;
    white-space: nowrap;
    font-family: Arial, sans-serif;
    border-right: 1px solid rgba(255,255,255,.15);
}
thead th:last-child { border-right: none; }
thead th.r { text-align: right; }
thead th.c { text-align: center; }

tbody tr { border-bottom: 1px solid #dde3ef; }
tbody tr:last-child { border-bottom: none; }
tbody tr:nth-child(even) { background: #f8f9fc; }

tbody td {
    padding: 6px 9px;
    vertical-align: middle;
    color: #1a1a1a;
    font-size: 10.5px;
    font-family: 'Times New Roman', Times, serif;
    border-right: 1px solid #e8ecf5;
}
tbody td:last-child { border-right: none; }
tbody td.r   { text-align: right; }
tbody td.c   { text-align: center; }
tbody td.mono { font-family: 'Courier New', Courier, monospace; font-size: 9.5px; color: #444; letter-spacing: .2px; }
tbody td.num  { font-family: 'Courier New', Courier, monospace; text-align: right; font-size: 10px; }

.no-col { color: #888; font-size: 9.5px; font-weight: 600; font-family: Arial, sans-serif; }

.prod-name { font-weight: 700; color: #1a1a1a; font-size: 10.5px; font-family: Arial, sans-serif; }
.prod-desc { font-size: 9px; color: #888; margin-top: 1px; font-style: italic; }

/* category pill — subdued formal colours */
.cat-pill {
    display: inline-block;
    border: 1px solid #b0bfd8;
    padding: 1px 7px;
    font-size: 9px;
    font-weight: 700;
    background: #eef1f8;
    color: #1a3a6b;
    font-family: Arial, sans-serif;
    white-space: nowrap;
}
.cat-pill.makanan   { background: #fdf6e3; color: #6b4a00; border-color: #d4b87a; }
.cat-pill.minuman   { background: #edf7f0; color: #1a5c2e; border-color: #8ab89a; }
.cat-pill.skincare  { background: #fdf0f5; color: #7a1a3e; border-color: #c89ab0; }
.cat-pill.kesehatan { background: #f0edf7; color: #3e1a7a; border-color: #9a8ab8; }

/* stock */
.stock-ok  { font-weight: 700; color: #1a5c2e; font-family: 'Courier New', monospace; font-size: 10.5px; }
.stock-low { font-weight: 700; color: #8b0000; font-family: 'Courier New', monospace; font-size: 10.5px; }
.badge-low {
    display: inline-block;
    background: #fff8e1;
    color: #7a4a00;
    border: 1px solid #d4a040;
    padding: 0 5px;
    font-size: 8.5px;
    font-weight: 700;
    font-family: Arial, sans-serif;
    margin-left: 3px;
    vertical-align: middle;
}

/* profit margin */
.margin-pill {
    display: inline-block;
    font-size: 9px;
    font-weight: 700;
    border: 1px solid #bbb;
    padding: 1px 5px;
    font-family: Arial, sans-serif;
}
.margin-high   { background: #edf7f0; color: #1a5c2e; border-color: #8ab89a; }
.margin-mid    { background: #fdf6e3; color: #6b4a00; border-color: #d4b87a; }
.margin-low    { background: #fdf0f0; color: #8b0000; border-color: #c89898; }

/* status badges */
.badge-aktif    { display: inline-block; background: #edf7f0; color: #1a5c2e; border: 1px solid #8ab89a; padding: 1px 8px; font-size: 9px; font-weight: 700; font-family: Arial, sans-serif; }
.badge-nonaktif { display: inline-block; background: #fdf0f0; color: #8b0000; border: 1px solid #c89898; padding: 1px 8px; font-size: 9px; font-weight: 700; font-family: Arial, sans-serif; }

/* ── SUPPLIER TABLE FOOTER ── */
.tbl-subtotal { background: #eef1f8 !important; border-top: 2px solid #2a4d8f !important; }
.tbl-subtotal td {
    font-weight: 700 !important;
    color: #1a3a6b !important;
    font-size: 10px !important;
    font-family: Arial, sans-serif !important;
}

/* ── TOTALS SECTION ── */
.totals-section {
    margin-top: 24px;
    padding: 18px 22px;
    background: #f5f7fc;
    border: 1.5px solid #b0bfd8;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
}
.totals-label {
    font-size: 10px;
    font-weight: 700;
    color: #1a3a6b;
    text-transform: uppercase;
    letter-spacing: .6px;
    margin-bottom: 8px;
    font-family: Arial, sans-serif;
    border-bottom: 1px solid #c8d0e2;
    padding-bottom: 5px;
}
.totals-grid {
    display: flex;
    gap: 28px;
    flex-wrap: wrap;
}
.total-item-val  { font-size: 15px; font-weight: 700; color: #1a3a6b; font-family: 'Courier New', monospace; }
.total-item-val.danger { color: #8b0000; }
.total-item-val.green  { color: #1a5c2e; }
.total-item-lbl  { font-size: 8.5px; color: #666; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; margin-top: 2px; font-family: Arial, sans-serif; }

.totals-stamp {
    background: #1a3a6b;
    color: #fff;
    padding: 14px 22px;
    text-align: center;
    border: 2px solid #122d56;
}
.totals-stamp .stamp-val { font-size: 17px; font-weight: 700; font-family: 'Courier New', monospace; }
.totals-stamp .stamp-lbl { font-size: 8.5px; opacity: .8; text-transform: uppercase; letter-spacing: .6px; margin-top: 3px; font-family: Arial, sans-serif; }

/* ═══════════════════════════════
   FOOTER
═══════════════════════════════ */
.doc-footer {
    border-top: 3px double #1a3a6b;
    padding: 10px 32px;
    background: #f5f7fc;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    font-size: 9px;
    color: #666;
    font-family: Arial, sans-serif;
}
.doc-footer strong { color: #333; }
.footer-right { display: flex; align-items: center; gap: 14px; }
.footer-dot { color: #aaa; }

/* ── SIGNATURE BLOCK (tanpa garis bawah) ── */
.sign-block {
    margin: 20px 32px 0;
    display: flex;
    justify-content: flex-end;
}
.sign-box {
    text-align: center;
    width: 200px;
}
.sign-title {
    font-size: 9.5px;
    color: #333;
    font-family: Arial, sans-serif;
    font-weight: 400;
    margin-bottom: 2px;
}
.sign-location-date {
    font-size: 9.5px;
    color: #333;
    font-family: Arial, sans-serif;
    margin-bottom: 40px;
}
.sign-name {
    font-size: 10px;
    font-weight: 700;
    color: #1a1a1a;
    font-family: Arial, sans-serif;
    border: none !important;
    border-bottom: none !important;
    text-decoration: none !important;
    padding-bottom: 0;
    /* garis di bawah tanda tangan dihilangkan */
}

/* ═══════════════════════════════
   WATERMARK
═══════════════════════════════ */
.watermark {
    display: none;
}

@media print {
    .watermark {
        display: block;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) rotate(-45deg);
        font-size: 60px;
        font-family: Arial, sans-serif;
        font-weight: 700;
        color: rgba(0,0,0,0.08);
        white-space: nowrap;
        z-index: 999;
        pointer-events: none;
        text-transform: uppercase;
        letter-spacing: 4px;
    }
}

/* ── CLOSING BLOCK: gabungkan totals + tanda tangan ── */
.closing-block {
    page-break-inside: avoid;
    break-inside: avoid;
}

/* ═══════════════════════════════
   PRINT STYLES — dengan margin yang konsisten
═══════════════════════════════ */
@media print {
    body {
        background: #fff;
        padding: 0;
        margin: 0;
        font-size: 10px;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
        color-adjust: exact;
    }
    
    /* Toolbar disembunyikan saat print */
    .toolbar { display: none !important; }
    
    .page-wrap {
        box-shadow: none;
        max-width: 100%;
        margin: 0;
        padding: 0;
    }
    
    /* Margin untuk setiap halaman — konsisten di semua halaman */
    @page {
        size: A4 landscape;
        margin: 18mm 15mm 18mm 15mm;
    }

    /* Halaman pertama — tidak perlu padding tambahan */
    @page :first {
        margin: 18mm 15mm 18mm 15mm;
    }
    
    /* Pastikan header tidak mepet ke atas */
    .doc-header {
        margin-top: 0;
        padding-top: 0;
    }
    
    .doc-header-top {
        padding: 12px 22px 10px;
    }
    
    .doc-header-meta {
        padding: 6px 22px;
    }
    
    .summary-bar {
        margin-top: 5px;
    }
    
    .doc-body {
        padding: 16px 22px 20px;
    }
    
    .doc-footer {
        padding: 8px 22px;
        margin-bottom: 0;
    }
    
    .totals-section {
        padding: 12px 18px;
    }
    
    .sign-block {
        margin: 16px 22px 0;
    }
    
    /* Supplier section — hindari potongan di tengah */
    .supplier-section {
        page-break-inside: avoid;
        margin-bottom: 20px;
    }

    /* Supplier section pertama di halaman baru dapat padding atas */
    .supplier-section {
        padding-top: 0;
    }

    /* Tambahkan padding atas pada elemen yang muncul di awal halaman baru */
    .supplier-heading {
        padding-top: 8px;
        padding-bottom: 8px;
    }

    /* Konten setelah page-break tidak mepet ke atas */
    .doc-body > .supplier-section:not(:first-child) {
        margin-top: 0;
    }

    /* Pseudo-elemen untuk memberi jarak setelah page break */
    .tbl-wrap {
        margin-top: 0;
    }

    /* Jika supplier-section terpotong & lanjut ke halaman berikutnya,
       beri ruang atas lewat padding pada tabel tbody */
    tbody tr:first-child td {
        padding-top: 8px;
    }
    
    /* Table header berulang di setiap halaman */
    thead {
        display: table-header-group;
    }
    
    tfoot {
        display: table-footer-group;
    }
    
    /* Pastikan body tidak mepet */
    .page-wrap > :first-child {
        margin-top: 0;
    }

    /* Jangan potong blok totals + tanda tangan */
    .closing-block {
        page-break-inside: avoid;
        break-inside: avoid;
    }

    /* Footer selalu mengikuti tanda tangan, tidak terpisah */
    .doc-footer {
        page-break-before: avoid;
        break-before: avoid;
    }
}
</style>
</head>
<body>

<!-- WATERMARK (hanya tampil saat print) -->
<div class="watermark">
    LAPORAN RESMI
</div>

<!-- ─── TOOLBAR (screen only) ─── -->
<div class="toolbar">
    <div class="toolbar-left">
        <strong>Laporan Data Produk</strong>
        <span>Dicetak oleh: <?= htmlspecialchars($user) ?> &mdash; <?= $generated ?></span>
    </div>
    <div class="toolbar-right">
        <button class="btn btn-print" onclick="window.print()">Cetak / Simpan PDF</button>
        <button class="btn btn-close" onclick="history.back()">Tutup</button>
    </div>
</div>

<!-- ─── DOKUMEN ─── -->
<div class="page-wrap">

    <!-- ── HEADER ── -->
    <div class="doc-header">
        <div class="doc-header-top">
            <div class="doc-title-block">
                <div class="doc-company">Sistem Manajemen Inventori</div>
                <div class="doc-title">Laporan Data Produk</div>
                <div class="doc-subtitle">Inventori &amp; Daftar Harga &mdash; Dikelompokkan per Supplier</div>
            </div>
            <div class="doc-ref-block">
                <div class="doc-ref-line">Tanggal Cetak: <strong><?= date('d F Y') ?></strong></div>
                <div class="doc-ref-line">Total Produk: <strong><?= $totalProduk ?> Item</strong></div>
                <div class="doc-ref-line">Nilai Inventori: <strong>Rp&nbsp;<?= number_format($totalNilai, 0, ',', '.') ?></strong></div>
            </div>
        </div>
        <div class="doc-header-meta">
            <div class="doc-meta-item">
                <span class="meta-label">Dicetak Oleh</span>
                <strong><?= htmlspecialchars($user) ?></strong>
            </div>
            <div class="doc-meta-item">
                <span class="meta-label">Waktu Cetak</span>
                <strong><?= $generated ?></strong>
            </div>
            <div class="doc-meta-item">
                <span class="meta-label">Jumlah Supplier</span>
                <strong><?= count($grouped) ?> Supplier</strong>
            </div>
            <div class="doc-meta-item">
                <span class="meta-label">Periode Data</span>
                <strong><?= date('F Y') ?></strong>
            </div>
        </div>
    </div>

    <!-- ── SUMMARY BAR ── -->
    <div class="summary-bar">
        <div class="summary-cell">
            <div class="summary-val"><?= $totalProduk ?></div>
            <div class="summary-lbl">Total Produk</div>
        </div>
        <div class="summary-cell">
            <div class="summary-val green"><?= $aktifCount ?></div>
            <div class="summary-lbl">Produk Aktif</div>
        </div>
        <div class="summary-cell">
            <div class="summary-val"><?= number_format($totalStok) ?></div>
            <div class="summary-lbl">Total Unit Stok</div>
        </div>
        <div class="summary-cell">
            <div class="summary-val danger"><?= $lowStock ?></div>
            <div class="summary-lbl">Stok Menipis</div>
        </div>
        <div class="summary-cell">
            <div class="summary-val sm">Rp&nbsp;<?= number_format($totalBeli, 0, ',', '.') ?></div>
            <div class="summary-lbl">Nilai Beli</div>
        </div>
        <div class="summary-cell">
            <div class="summary-val sm">Rp&nbsp;<?= number_format($totalNilai, 0, ',', '.') ?></div>
            <div class="summary-lbl">Nilai Jual</div>
        </div>
    </div>

    <!-- ── DAFTAR PRODUK PER SUPPLIER ── -->
    <div class="doc-body">
        <?php foreach ($grouped as $supplierName => $items):
            $supStok  = array_sum(array_column($items, 'stock'));
            $supNilai = array_sum(array_map(fn($p) => $p['stock'] * $p['selling_price'], $items));
            $supBeli  = array_sum(array_map(fn($p) => $p['stock'] * $p['purchase_price'], $items));
        ?>
        <div class="supplier-section">
            <br><br>
            <div class="supplier-heading">
                <div class="supplier-heading-left">
                    <div>
                        <div class="supplier-heading-name"><?= htmlspecialchars($supplierName) ?></div>
                        <div class="supplier-heading-sub">
                            Stok: <?= number_format($supStok) ?> unit &nbsp;|&nbsp;
                            Nilai Jual: Rp <?= number_format($supNilai, 0, ',', '.') ?>
                        </div>
                    </div>
                </div>
                <div class="supplier-heading-count">
                    <span class="supplier-stats"><?= count($items) ?> item &bull; <?= count(array_filter($items, fn($p) => $p['stock'] <= ($p['min_stock'] ?? 0))) ?> menipis</span>
                    <span class="count-badge"><?= count($items) ?> Produk</span>
                </div>
            </div>

            <div class="tbl-wrap">
                <table>
                    <thead>
                        <tr>
                            <th style="width:28px" class="c">No</th>
                            <th style="min-width:160px">Nama Produk</th>
                            <th style="width:110px">Barcode</th>
                            <th style="width:90px" class="c">Kategori</th>
                            <th style="width:90px" class="r">Hrg Beli</th>
                            <th style="width:90px" class="r">Hrg Jual</th>
                            <th style="width:55px" class="c">Margin</th>
                            <th style="width:60px" class="c">Stok</th>
                            <th style="width:40px" class="c">Min</th>
                            <th style="width:48px" class="c">Satuan</th>
                            <th style="width:58px" class="c">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($items as $p):
                            $isLow  = ($p['stock'] <= ($p['min_stock'] ?? 0));
                            $margin = $p['selling_price'] > 0
                                ? round(($p['selling_price'] - $p['purchase_price']) / $p['selling_price'] * 100)
                                : 0;
                            $marginClass = $margin >= 30 ? 'margin-high' : ($margin >= 15 ? 'margin-mid' : 'margin-low');

                            $catName  = strtolower($p['category_name'] ?? '');
                            $catClass = 'cat-pill';
                            foreach (['makanan','minuman','skincare','kesehatan'] as $k) {
                                if (str_contains($catName, $k)) { $catClass .= " $k"; break; }
                            }
                        ?>
                        <tr>
                            <td class="c no-col"><?= $no++ ?></td>

                            <td>
                                <div class="prod-name"><?= htmlspecialchars($p['name']) ?></div>
                                <?php if (!empty($p['description'])): ?>
                                    <div class="prod-desc"><?= htmlspecialchars(mb_substr($p['description'], 0, 65)) ?><?= mb_strlen($p['description']) > 65 ? '&hellip;' : '' ?></div>
                                <?php endif; ?>
                            </td>

                            <td class="mono"><?= htmlspecialchars($p['barcode'] ?? '&mdash;') ?></td>

                            <td class="c">
                                <?php if (!empty($p['category_name'])): ?>
                                    <span class="<?= $catClass ?>"><?= htmlspecialchars($p['category_name']) ?></span>
                                <?php else: ?>
                                    <span style="color:#ccc">&mdash;</span>
                                <?php endif; ?>
                            </td>

                            <td class="num">Rp&nbsp;<?= number_format($p['purchase_price'], 0, ',', '.') ?></td>
                            <td class="num">Rp&nbsp;<?= number_format($p['selling_price'],  0, ',', '.') ?></td>

                            <td class="c">
                                <span class="margin-pill <?= $marginClass ?>"><?= $margin ?>%</span>
                            </td>

                            <td class="c">
                                <span class="<?= $isLow ? 'stock-low' : 'stock-ok' ?>"><?= number_format($p['stock']) ?></span>
                                <?php if ($isLow): ?>
                                    <span class="badge-low">Tipis</span>
                                <?php endif; ?>
                            </td>

                            <td class="c" style="color:#888;font-size:10px;font-family:Arial,sans-serif"><?= $p['min_stock'] ?? 0 ?></td>
                            <td class="c" style="color:#444;font-family:Arial,sans-serif"><?= htmlspecialchars($p['unit'] ?? '&mdash;') ?></td>

                            <td class="c">
                                <?php if ($p['is_active']): ?>
                                    <span class="badge-aktif">Aktif</span>
                                <?php else: ?>
                                    <span class="badge-nonaktif">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="tbl-subtotal">
                            <td colspan="4" style="padding:7px 9px;font-weight:700;color:#1a3a6b;font-size:10px;font-family:Arial,sans-serif;">
                                Subtotal &mdash; <?= htmlspecialchars($supplierName) ?>
                            </td>
                            <td class="num tbl-subtotal" style="padding:7px 9px;">Rp&nbsp;<?= number_format($supBeli, 0, ',', '.') ?></td>
                            <td class="num tbl-subtotal" style="padding:7px 9px;">Rp&nbsp;<?= number_format($supNilai, 0, ',', '.') ?></td>
                            <td colspan="5" class="tbl-subtotal" style="padding:7px 9px;color:#666;font-size:9.5px;font-family:Arial,sans-serif;">
                                <?= count($items) ?> produk &nbsp;&bull;&nbsp; <?= number_format($supStok) ?> unit
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

        </div>
        <?php endforeach; ?>

        <!-- ── GRAND TOTAL + TANDA TANGAN dalam satu blok agar tidak terpotong ── -->
        <div class="closing-block">

        <!-- ── GRAND TOTAL ── -->
        <div class="totals-section">
            <div>
                <div class="totals-label">Ringkasan Keseluruhan</div>
                <div class="totals-grid">
                    <div>
                        <div class="total-item-val"><?= $totalProduk ?></div>
                        <div class="total-item-lbl">Total Produk</div>
                    </div>
                    <div>
                        <div class="total-item-val"><?= number_format($totalStok) ?></div>
                        <div class="total-item-lbl">Total Unit</div>
                    </div>
                    <div>
                        <div class="total-item-val"><?= count($grouped) ?></div>
                        <div class="total-item-lbl">Supplier</div>
                    </div>
                    <div>
                        <div class="total-item-val danger"><?= $lowStock ?></div>
                        <div class="total-item-lbl">Stok Menipis</div>
                    </div>
                    <div>
                        <div class="total-item-val">Rp&nbsp;<?= number_format($totalBeli, 0, ',', '.') ?></div>
                        <div class="total-item-lbl">Total Nilai Beli</div>
                    </div>
                    <div>
                        <div class="total-item-val green">Rp&nbsp;<?= number_format($totalNilai, 0, ',', '.') ?></div>
                        <div class="total-item-lbl">Total Nilai Jual</div>
                    </div>
                </div>
            </div>
            <div class="totals-stamp">
                <div class="stamp-val">Rp&nbsp;<?= number_format($totalNilai - $totalBeli, 0, ',', '.') ?></div>
                <div class="stamp-lbl">Potensi Keuntungan</div>
            </div>
        </div>

        <!-- ── BLOK TANDA TANGAN (tanpa garis bawah) ── -->
        <div class="sign-block">
            <div class="sign-box">
                <div class="sign-title">Mengetahui,</div>
                <div class="sign-location-date"><?= date('d F Y') ?></div>
                <div class="sign-name"><?= htmlspecialchars($user) ?></div>
            </div>
        </div>

        </div><!-- /closing-block -->

    </div><!-- /doc-body -->

    <!-- ── FOOTER ── -->
    <div class="doc-footer">
        <span>
            &copy; <?= date('Y') ?> &nbsp;&bull;&nbsp;
            Dicetak oleh <strong><?= htmlspecialchars($user) ?></strong> &nbsp;&bull;&nbsp; <?= $generated ?>
        </span>
        <div class="footer-right">
            <span><strong><?= $totalProduk ?></strong> produk</span>
            <span class="footer-dot">|</span>
            <span><strong><?= number_format($totalStok) ?></strong> unit</span>
            <span class="footer-dot">|</span>
            <span>Rp&nbsp;<strong><?= number_format($totalNilai, 0, ',', '.') ?></strong></span>
        </div>
    </div>

</div><!-- /page-wrap -->

<script>
window.addEventListener('load', function () {
    setTimeout(function () { window.print(); }, 450);
});
</script>
</body>
</html>