<?php
/**
 * v_produk_pdf_download.php
 * Generate & download PDF Laporan Data Produk menggunakan mPDF
 *
 * CARA INSTALL mPDF:
 *   composer require mpdf/mpdf
 *
 * Akses: index.php?url=products/downloadPdf
 */

// Load mPDF via Composer autoload
// Sesuaikan path ini dengan struktur folder project Anda
$autoloadPath = __DIR__ . '/../../vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    die('mPDF belum diinstall. Jalankan: composer require mpdf/mpdf');
}
require_once $autoloadPath;

use Mpdf\Mpdf;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;

// ── Data Kalkulasi ──────────────────────────────────────────────
$grouped     = [];
foreach ($products as $p) {
    $sup = $p['supplier_name'] ?? 'Tanpa Supplier';
    $grouped[$sup][] = $p;
}
ksort($grouped);

$totalProduk = count($products);
$totalStok   = array_sum(array_column($products, 'stock'));
$totalNilai  = array_sum(array_map(fn($p) => $p['stock'] * $p['selling_price'],  $products));
$totalBeli   = array_sum(array_map(fn($p) => $p['stock'] * $p['purchase_price'], $products));
$totalUntung = $totalNilai - $totalBeli;
$lowStock    = count(array_filter($products, fn($p) => $p['stock'] <= ($p['min_stock'] ?? 0)));
$aktifCount  = count(array_filter($products, fn($p) => $p['is_active']));
$supplierCount = count($grouped);

// ── Inisialisasi mPDF ────────────────────────────────────────────
$mpdf = new Mpdf([
    'mode'              => 'utf-8',
    'format'            => 'A4-L',          // A4 Landscape
    'margin_top'        => 18,
    'margin_bottom'     => 18,
    'margin_left'       => 15,
    'margin_right'      => 15,
    'margin_header'     => 6,
    'margin_footer'     => 6,
    'default_font_size' => 9,
    'default_font'      => 'dejavusans',
]);

$mpdf->SetTitle('Laporan Data Produk - ' . date('d-m-Y'));
$mpdf->SetAuthor($user ?? 'Admin');
$mpdf->SetCreator('Sistem Manajemen Inventori');

// ── HEADER setiap halaman ────────────────────────────────────────
$mpdf->SetHTMLHeader('
<table width="100%" style="border-bottom:2px solid #1a3a6b; padding-bottom:5px; font-family:Arial,sans-serif;">
    <tr>
        <td style="background:#1a3a6b; padding:7px 14px; color:#fff;">
            <span style="font-size:7pt; color:rgba(255,255,255,0.7); display:block; letter-spacing:1px; text-transform:uppercase;">Sistem Manajemen Inventori</span>
            <span style="font-size:13pt; font-weight:bold; letter-spacing:0.5px; text-transform:uppercase;">LAPORAN DATA PRODUK</span>
            <span style="font-size:7pt; color:rgba(255,255,255,0.7); font-style:italic; display:block; margin-top:2px;">Inventori &amp; Daftar Harga &mdash; Dikelompokkan per Supplier</span>
        </td>
        <td style="background:#1a3a6b; padding:7px 14px; color:#fff; text-align:right; vertical-align:top; white-space:nowrap;">
            <span style="font-size:7.5pt; color:rgba(255,255,255,0.7); display:block;">Tanggal Cetak: <b style="color:#fff;">' . date('d F Y') . '</b></span>
            <span style="font-size:7.5pt; color:rgba(255,255,255,0.7); display:block; margin-top:2px;">Total Produk: <b style="color:#fff;">' . $totalProduk . ' Item</b></span>
            <span style="font-size:7.5pt; color:rgba(255,255,255,0.7); display:block; margin-top:2px;">Nilai Inventori: <b style="color:#fff;">Rp ' . number_format($totalNilai, 0, ',', '.') . '</b></span>
        </td>
    </tr>
</table>
<table width="100%" style="background:#eef1f8; border:1px solid #c8d0e2; margin-top:3px; font-family:Arial,sans-serif;">
    <tr>
        <td style="padding:4px 12px; font-size:7.5pt; color:#444;">
            <span style="color:#999; font-size:7pt; text-transform:uppercase; letter-spacing:0.4px;">Dicetak Oleh</span><br>
            <b style="color:#1a1a1a;">' . htmlspecialchars($user ?? 'Admin') . '</b>
        </td>
        <td style="padding:4px 12px; font-size:7.5pt; color:#444;">
            <span style="color:#999; font-size:7pt; text-transform:uppercase; letter-spacing:0.4px;">Waktu Cetak</span><br>
            <b style="color:#1a1a1a;">' . ($generated ?? date('d/m/Y H:i')) . '</b>
        </td>
        <td style="padding:4px 12px; font-size:7.5pt; color:#444;">
            <span style="color:#999; font-size:7pt; text-transform:uppercase; letter-spacing:0.4px;">Jumlah Supplier</span><br>
            <b style="color:#1a1a1a;">' . $supplierCount . ' Supplier</b>
        </td>
        <td style="padding:4px 12px; font-size:7.5pt; color:#444;">
            <span style="color:#999; font-size:7pt; text-transform:uppercase; letter-spacing:0.4px;">Periode Data</span><br>
            <b style="color:#1a1a1a;">' . date('F Y') . '</b>
        </td>
    </tr>
</table>
');

// ── FOOTER setiap halaman ────────────────────────────────────────
$mpdf->SetHTMLFooter('
<table width="100%" style="border-top:2px solid #1a3a6b; background:#f5f7fc; padding:5px 0; font-family:Arial,sans-serif; font-size:7pt; color:#666;">
    <tr>
        <td style="padding:4px 12px;">
            &copy; ' . date('Y') . ' &nbsp;&bull;&nbsp;
            Dicetak oleh <b style="color:#333;">' . htmlspecialchars($user ?? 'Admin') . '</b> &nbsp;&bull;&nbsp; ' . ($generated ?? date('d/m/Y H:i')) . '
        </td>
        <td style="text-align:right; padding:4px 12px;">
            <b style="color:#333;">' . $totalProduk . '</b> produk &nbsp;|&nbsp;
            <b style="color:#333;">' . number_format($totalStok) . '</b> unit &nbsp;|&nbsp;
            Rp <b style="color:#333;">' . number_format($totalNilai, 0, ',', '.') . '</b>
            &nbsp;&nbsp;&nbsp; Halaman {PAGENO} dari {nbpg}
        </td>
    </tr>
</table>
');

// ── BUILD HTML CONTENT ───────────────────────────────────────────
ob_start();
?>
<html><body style="font-family:Arial,sans-serif; font-size:9pt; color:#1a1a1a; margin:0; padding:0;">

<!-- ══ SUMMARY BAR ══ -->
<table width="100%" style="border-bottom:2px solid #1a3a6b; background:#f5f7fc; margin-bottom:10px;">
    <tr>
        <td style="text-align:center; padding:8px 6px; border-right:1px solid #d0d7e8;">
            <div style="font-size:14pt; font-weight:bold; color:#1a3a6b;"><?= $totalProduk ?></div>
            <div style="font-size:6.5pt; color:#666; text-transform:uppercase; letter-spacing:0.5px; margin-top:3px;">Total Produk</div>
        </td>
        <td style="text-align:center; padding:8px 6px; border-right:1px solid #d0d7e8;">
            <div style="font-size:14pt; font-weight:bold; color:#1a5c2e;"><?= $aktifCount ?></div>
            <div style="font-size:6.5pt; color:#666; text-transform:uppercase; letter-spacing:0.5px; margin-top:3px;">Produk Aktif</div>
        </td>
        <td style="text-align:center; padding:8px 6px; border-right:1px solid #d0d7e8;">
            <div style="font-size:14pt; font-weight:bold; color:#1a3a6b;"><?= number_format($totalStok) ?></div>
            <div style="font-size:6.5pt; color:#666; text-transform:uppercase; letter-spacing:0.5px; margin-top:3px;">Total Unit Stok</div>
        </td>
        <td style="text-align:center; padding:8px 6px; border-right:1px solid #d0d7e8;">
            <div style="font-size:14pt; font-weight:bold; color:#8b0000;"><?= $lowStock ?></div>
            <div style="font-size:6.5pt; color:#666; text-transform:uppercase; letter-spacing:0.5px; margin-top:3px;">Stok Menipis</div>
        </td>
        <td style="text-align:center; padding:8px 6px; border-right:1px solid #d0d7e8;">
            <div style="font-size:10pt; font-weight:bold; color:#1a3a6b;">Rp <?= number_format($totalBeli, 0, ',', '.') ?></div>
            <div style="font-size:6.5pt; color:#666; text-transform:uppercase; letter-spacing:0.5px; margin-top:3px;">Total Nilai Beli</div>
        </td>
        <td style="text-align:center; padding:8px 6px;">
            <div style="font-size:10pt; font-weight:bold; color:#1a5c2e;">Rp <?= number_format($totalNilai, 0, ',', '.') ?></div>
            <div style="font-size:6.5pt; color:#666; text-transform:uppercase; letter-spacing:0.5px; margin-top:3px;">Total Nilai Jual</div>
        </td>
    </tr>
</table>

<!-- ══ DAFTAR PRODUK PER SUPPLIER ══ -->
<?php foreach ($grouped as $supplierName => $items):
    $supStok  = array_sum(array_column($items, 'stock'));
    $supNilai = array_sum(array_map(fn($p) => $p['stock'] * $p['selling_price'], $items));
    $supBeli  = array_sum(array_map(fn($p) => $p['stock'] * $p['purchase_price'], $items));
    $supLow   = count(array_filter($items, fn($p) => $p['stock'] <= ($p['min_stock'] ?? 0)));
?>
<div style="page-break-inside: avoid;">
<table width="100%" style="border-collapse:collapse; font-size:8.5pt; border:1px solid #bdc5d8; margin-bottom:12px;">
    <thead>
        <!-- Baris judul supplier -->
        <tr>
            <td colspan="8" style="background:#eef1f8; border-left:4px solid #1a3a6b; border-bottom:1px solid #c8d0e2; padding:6px 10px;">
                <span style="font-size:9pt; font-weight:bold; color:#1a1a1a; text-transform:uppercase; letter-spacing:0.2px;"><?= htmlspecialchars($supplierName) ?></span>
                <span style="font-size:7.5pt; color:#666; margin-left:10px;">
                    Stok: <?= number_format($supStok) ?> unit &nbsp;|&nbsp;
                    Nilai Jual: Rp <?= number_format($supNilai, 0, ',', '.') ?>
                </span>
            </td>
            <td colspan="3" style="background:#eef1f8; border-bottom:1px solid #c8d0e2; padding:6px 10px; text-align:right; white-space:nowrap;">
                <span style="font-size:7.5pt; color:#666;"><?= count($items) ?> item &bull; <?= $supLow ?> menipis</span>
                &nbsp;
                <span style="font-size:7.5pt; font-weight:bold; color:#1a3a6b; background:#d9e2f3; border:1px solid #b0bfd8; padding:2px 8px;"><?= count($items) ?> Produk</span>
            </td>
        </tr>
        <!-- Baris header kolom -->
        <tr style="background:#2a4d8f;">
            <th style="padding:5px 6px; color:#fff; text-align:center; font-size:7pt; text-transform:uppercase; border-right:1px solid rgba(255,255,255,0.15); white-space:nowrap; width:20px;">No</th>
            <th style="padding:5px 6px; color:#fff; text-align:left;   font-size:7pt; text-transform:uppercase; border-right:1px solid rgba(255,255,255,0.15);">Nama Produk</th>
            <th style="padding:5px 6px; color:#fff; text-align:left;   font-size:7pt; text-transform:uppercase; border-right:1px solid rgba(255,255,255,0.15); white-space:nowrap;">Barcode</th>
            <th style="padding:5px 6px; color:#fff; text-align:center; font-size:7pt; text-transform:uppercase; border-right:1px solid rgba(255,255,255,0.15); white-space:nowrap;">Kategori</th>
            <th style="padding:5px 6px; color:#fff; text-align:right;  font-size:7pt; text-transform:uppercase; border-right:1px solid rgba(255,255,255,0.15); white-space:nowrap;">Hrg Beli</th>
            <th style="padding:5px 6px; color:#fff; text-align:right;  font-size:7pt; text-transform:uppercase; border-right:1px solid rgba(255,255,255,0.15); white-space:nowrap;">Hrg Jual</th>
            <th style="padding:5px 6px; color:#fff; text-align:center; font-size:7pt; text-transform:uppercase; border-right:1px solid rgba(255,255,255,0.15); white-space:nowrap;">Margin</th>
            <th style="padding:5px 6px; color:#fff; text-align:center; font-size:7pt; text-transform:uppercase; border-right:1px solid rgba(255,255,255,0.15); white-space:nowrap;">Stok</th>
            <th style="padding:5px 6px; color:#fff; text-align:center; font-size:7pt; text-transform:uppercase; border-right:1px solid rgba(255,255,255,0.15); white-space:nowrap;">Min</th>
            <th style="padding:5px 6px; color:#fff; text-align:center; font-size:7pt; text-transform:uppercase; border-right:1px solid rgba(255,255,255,0.15); white-space:nowrap;">Satuan</th>
            <th style="padding:5px 6px; color:#fff; text-align:center; font-size:7pt; text-transform:uppercase; white-space:nowrap;">Status</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($items as $p):
            $isLow  = ($p['stock'] <= ($p['min_stock'] ?? 0));
            $margin = $p['selling_price'] > 0
                ? round(($p['selling_price'] - $p['purchase_price']) / $p['selling_price'] * 100)
                : 0;

            $marginBg    = $margin >= 30 ? '#edf7f0' : ($margin >= 15 ? '#fdf6e3' : '#fdf0f0');
            $marginColor = $margin >= 30 ? '#1a5c2e' : ($margin >= 15 ? '#6b4a00' : '#8b0000');
            $marginBord  = $margin >= 30 ? '#8ab89a' : ($margin >= 15 ? '#d4b87a' : '#c89898');

            $catName  = strtolower($p['category_name'] ?? '');
            $catBg    = '#eef1f8'; $catColor = '#1a3a6b'; $catBord = '#b0bfd8';
            if (str_contains($catName, 'makanan'))   { $catBg = '#fdf6e3'; $catColor = '#6b4a00'; $catBord = '#d4b87a'; }
            elseif (str_contains($catName, 'minuman'))  { $catBg = '#edf7f0'; $catColor = '#1a5c2e'; $catBord = '#8ab89a'; }
            elseif (str_contains($catName, 'skincare')) { $catBg = '#fdf0f5'; $catColor = '#7a1a3e'; $catBord = '#c89ab0'; }
            elseif (str_contains($catName, 'kesehatan')){ $catBg = '#f0edf7'; $catColor = '#3e1a7a'; $catBord = '#9a8ab8'; }

            $rowBg = ($no % 2 === 0) ? '#f8f9fc' : '#ffffff';
        ?>
        <tr style="background:<?= $rowBg ?>; border-bottom:1px solid #dde3ef;">
            <td style="padding:4px 6px; text-align:center; color:#888; font-size:8pt; border-right:1px solid #e8ecf5;"><?= $no++ ?></td>
            <td style="padding:4px 6px; border-right:1px solid #e8ecf5;">
                <span style="font-weight:bold; font-size:8.5pt; color:#1a1a1a;"><?= htmlspecialchars($p['name']) ?></span>
                <?php if (!empty($p['description'])): ?>
                    <br><span style="font-size:7.5pt; color:#888; font-style:italic;"><?= htmlspecialchars(mb_substr($p['description'], 0, 70)) ?><?= mb_strlen($p['description']) > 70 ? '…' : '' ?></span>
                <?php endif; ?>
            </td>
            <td style="padding:4px 6px; font-family:monospace; font-size:8pt; color:#444; border-right:1px solid #e8ecf5; white-space:nowrap;"><?= htmlspecialchars($p['barcode'] ?? '—') ?></td>
            <td style="padding:4px 6px; text-align:center; border-right:1px solid #e8ecf5;">
                <?php if (!empty($p['category_name'])): ?>
                    <span style="background:<?= $catBg ?>; color:<?= $catColor ?>; border:1px solid <?= $catBord ?>; padding:1px 5px; font-size:7.5pt; font-weight:bold; white-space:nowrap;"><?= htmlspecialchars($p['category_name']) ?></span>
                <?php else: ?>
                    <span style="color:#ccc;">—</span>
                <?php endif; ?>
            </td>
            <td style="padding:4px 6px; text-align:right; font-family:monospace; font-size:8pt; border-right:1px solid #e8ecf5; white-space:nowrap;">Rp <?= number_format($p['purchase_price'], 0, ',', '.') ?></td>
            <td style="padding:4px 6px; text-align:right; font-family:monospace; font-size:8pt; border-right:1px solid #e8ecf5; white-space:nowrap;">Rp <?= number_format($p['selling_price'],  0, ',', '.') ?></td>
            <td style="padding:4px 6px; text-align:center; border-right:1px solid #e8ecf5;">
                <span style="background:<?= $marginBg ?>; color:<?= $marginColor ?>; border:1px solid <?= $marginBord ?>; padding:1px 4px; font-size:7.5pt; font-weight:bold;"><?= $margin ?>%</span>
            </td>
            <td style="padding:4px 6px; text-align:center; border-right:1px solid #e8ecf5;">
                <span style="font-weight:bold; color:<?= $isLow ? '#8b0000' : '#1a5c2e' ?>; font-family:monospace;"><?= number_format($p['stock']) ?></span>
                <?php if ($isLow): ?><br><span style="background:#fff8e1; color:#7a4a00; border:1px solid #d4a040; padding:0 3px; font-size:7pt; font-weight:bold;">Tipis</span><?php endif; ?>
            </td>
            <td style="padding:4px 6px; text-align:center; color:#888; font-size:8pt; border-right:1px solid #e8ecf5;"><?= $p['min_stock'] ?? 0 ?></td>
            <td style="padding:4px 6px; text-align:center; font-size:8pt; color:#444; border-right:1px solid #e8ecf5;"><?= htmlspecialchars($p['unit'] ?? '—') ?></td>
            <td style="padding:4px 6px; text-align:center;">
                <?php if ($p['is_active']): ?>
                    <span style="background:#edf7f0; color:#1a5c2e; border:1px solid #8ab89a; padding:1px 6px; font-size:7.5pt; font-weight:bold;">Aktif</span>
                <?php else: ?>
                    <span style="background:#fdf0f0; color:#8b0000; border:1px solid #c89898; padding:1px 6px; font-size:7.5pt; font-weight:bold;">Nonaktif</span>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr style="background:#eef1f8; border-top:2px solid #2a4d8f;">
            <td colspan="4" style="padding:5px 8px; font-weight:bold; color:#1a3a6b; font-size:8pt;">
                Subtotal — <?= htmlspecialchars($supplierName) ?>
            </td>
            <td style="padding:5px 8px; text-align:right; font-weight:bold; color:#1a3a6b; font-size:8pt; font-family:monospace; white-space:nowrap;">Rp <?= number_format($supBeli, 0, ',', '.') ?></td>
            <td style="padding:5px 8px; text-align:right; font-weight:bold; color:#1a3a6b; font-size:8pt; font-family:monospace; white-space:nowrap;">Rp <?= number_format($supNilai, 0, ',', '.') ?></td>
            <td colspan="5" style="padding:5px 8px; color:#666; font-size:7.5pt;">
                <?= count($items) ?> produk &nbsp;&bull;&nbsp; <?= number_format($supStok) ?> unit
            </td>
        </tr>
    </tfoot>
</table>

</div>

<?php endforeach; ?>

<!-- ══ RINGKASAN KESELURUHAN ══ -->
<table width="100%" style="background:#f5f7fc; border:1.5px solid #b0bfd8; margin-top:8px; margin-bottom:12px;">
    <tr>
        <td style="padding:12px 18px; vertical-align:top;">
            <div style="font-size:8pt; font-weight:bold; color:#1a3a6b; text-transform:uppercase; letter-spacing:0.6px; border-bottom:1px solid #c8d0e2; padding-bottom:4px; margin-bottom:8px;">Ringkasan Keseluruhan</div>
            <table>
                <tr>
                    <td style="padding-right:22px; padding-bottom:2px;">
                        <div style="font-size:13pt; font-weight:bold; color:#1a3a6b; font-family:monospace;"><?= $totalProduk ?></div>
                        <div style="font-size:6.5pt; color:#666; text-transform:uppercase; letter-spacing:0.5px;">Total Produk</div>
                    </td>
                    <td style="padding-right:22px; padding-bottom:2px;">
                        <div style="font-size:13pt; font-weight:bold; color:#1a3a6b; font-family:monospace;"><?= number_format($totalStok) ?></div>
                        <div style="font-size:6.5pt; color:#666; text-transform:uppercase; letter-spacing:0.5px;">Total Unit</div>
                    </td>
                    <td style="padding-right:22px; padding-bottom:2px;">
                        <div style="font-size:13pt; font-weight:bold; color:#1a3a6b; font-family:monospace;"><?= $supplierCount ?></div>
                        <div style="font-size:6.5pt; color:#666; text-transform:uppercase; letter-spacing:0.5px;">Supplier</div>
                    </td>
                    <td style="padding-right:22px; padding-bottom:2px;">
                        <div style="font-size:13pt; font-weight:bold; color:#8b0000; font-family:monospace;"><?= $lowStock ?></div>
                        <div style="font-size:6.5pt; color:#666; text-transform:uppercase; letter-spacing:0.5px;">Stok Menipis</div>
                    </td>
                    <td style="padding-right:22px; padding-bottom:2px;">
                        <div style="font-size:10pt; font-weight:bold; color:#1a3a6b; font-family:monospace;">Rp <?= number_format($totalBeli, 0, ',', '.') ?></div>
                        <div style="font-size:6.5pt; color:#666; text-transform:uppercase; letter-spacing:0.5px;">Total Nilai Beli</div>
                    </td>
                    <td style="padding-right:22px; padding-bottom:2px;">
                        <div style="font-size:10pt; font-weight:bold; color:#1a5c2e; font-family:monospace;">Rp <?= number_format($totalNilai, 0, ',', '.') ?></div>
                        <div style="font-size:6.5pt; color:#666; text-transform:uppercase; letter-spacing:0.5px;">Total Nilai Jual</div>
                    </td>
                </tr>
            </table>
        </td>
        <td style="background:#1a3a6b; padding:14px 20px; text-align:center; vertical-align:middle; white-space:nowrap; border:2px solid #122d56; width:160px;">
            <div style="font-size:14pt; font-weight:bold; color:#fff; font-family:monospace;">Rp <?= number_format($totalUntung, 0, ',', '.') ?></div>
            <div style="font-size:7pt; color:rgba(255,255,255,0.8); text-transform:uppercase; letter-spacing:0.6px; margin-top:3px;">Potensi Keuntungan</div>
        </td>
    </tr>
</table>

<!-- ══ TANDA TANGAN ══ -->
<table width="100%" style="margin-top:6px; margin-bottom:0;">
    <tr>
        <td width="70%"></td>
        <td style="text-align:center; vertical-align:top; padding:0 10px;">
            <table width="100%" style="border-collapse:collapse;">
                <tr>
                    <td style="text-align:center; font-size:8.5pt; color:#333; padding-bottom:0;">Mengetahui,</td>
                </tr>
                <tr>
                    <td style="text-align:center; font-size:8.5pt; color:#333; padding-bottom:0;"><?= date('d F Y') ?></td>
                </tr>
                <!-- Baris kosong untuk ruang tanda tangan — mPDF render &nbsp; lebih andal dari height -->
                <tr><td style="font-size:8.5pt; line-height:1.8;">&nbsp;</td></tr>
                <tr><td style="font-size:8.5pt; line-height:1.8;">&nbsp;</td></tr>
                <tr><td style="font-size:8.5pt; line-height:1.8;">&nbsp;</td></tr>
                <tr><td style="font-size:8.5pt; line-height:1.8;">&nbsp;</td></tr>
                <tr>
                    <td style="text-align:center; border-top:1px solid #333; padding-top:3px; font-size:9pt; font-weight:bold; color:#1a1a1a;">
                        <?= htmlspecialchars($user ?? 'Admin') ?>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>

</body></html>
<?php
$html = ob_get_clean();

// ── Render HTML ke PDF ───────────────────────────────────────────
$mpdf->WriteHTML($html);

// ── Output PDF sebagai download ──────────────────────────────────
$filename = 'Laporan_Data_Produk_' . date('d-m-Y') . '.pdf';
$mpdf->Output($filename, 'D'); // 'D' = force download, 'I' = inline browser
exit;