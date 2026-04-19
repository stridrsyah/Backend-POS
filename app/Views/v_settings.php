<?php ob_start();
$s   = $settings;
$get = fn($k, $d = '') => htmlspecialchars($s[$k] ?? $d);
$chk = fn($k) => ($s[$k] ?? '0') === '1' ? 'checked' : '';

$isMaintenance = ($s['maintenance_mode'] ?? '0') === '1';
?>

<style>
.sw { max-width: 820px; margin: 0 auto; }

/* ── Header ── */
.sw-header {
    background: linear-gradient(135deg,#1e293b,#0f172a);
    border-radius: 18px; padding: 22px 26px; margin-bottom: 22px;
    color: #fff; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;
}
.sw-header h1 { margin:0; font-size:18px; font-weight:700; display:flex; align-items:center; gap:10px; }
.sw-header p  { margin:4px 0 0; opacity:.65; font-size:12px; }

/* ── Stats strip ── */
.stats-strip { display:grid; grid-template-columns:repeat(5,1fr); gap:10px; margin-bottom:22px; }
.sbox { background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:14px 10px; text-align:center; box-shadow:0 1px 4px rgba(0,0,0,.05); }
.sbox .n { font-size:22px; font-weight:800; margin-bottom:2px; }
.sbox .l { font-size:10px; color:#94a3b8; font-weight:600; text-transform:uppercase; letter-spacing:.3px; }
.n-blue{color:#3b82f6} .n-green{color:#10b981} .n-yellow{color:#f59e0b} .n-red{color:#ef4444} .n-purple{color:#8b5cf6}

/* ── Quick actions ── */
.qa-row { display:grid; grid-template-columns:repeat(3,1fr); gap:12px; margin-bottom:22px; }
.qa {
    border-radius:14px; padding:16px 14px; display:flex; align-items:center; gap:12px;
    cursor:pointer; border:1.5px solid transparent; transition:all .2s; text-decoration:none;
    background:none; font-family:inherit; text-align:left; width:100%;
}
.qa:hover { transform:translateY(-2px); }
.qa-ico { width:42px; height:42px; border-radius:11px; display:flex; align-items:center; justify-content:center; font-size:18px; flex-shrink:0; }
.qa-t  { font-size:13px; font-weight:700; margin-bottom:2px; }
.qa-s  { font-size:11px; opacity:.7; }

.qa-backup { background:linear-gradient(135deg,#eff6ff,#dbeafe); border-color:#bfdbfe; color:#1e40af; }
.qa-backup .qa-ico { background:#3b82f6; color:#fff; }

.qa-maint  { background:linear-gradient(135deg,#fffbeb,#fef3c7); border-color:#fde68a; color:#92400e; }
.qa-maint  .qa-ico { background:#f59e0b; color:#fff; }
.qa-maint.on { background:linear-gradient(135deg,#fef3c7,#fde68a); border-color:#f59e0b; }

.qa-reset  { background:linear-gradient(135deg,#fef2f2,#fee2e2); border-color:#fecaca; color:#991b1b; }
.qa-reset  .qa-ico { background:#ef4444; color:#fff; }

/* Maintenance banner */
.maint-banner {
    background:linear-gradient(135deg,#fef3c7,#fde68a); border:1.5px solid #f59e0b;
    border-radius:13px; padding:14px 18px; margin-bottom:18px;
    display:flex; align-items:center; gap:12px;
}
.maint-banner i { font-size:20px; color:#d97706; flex-shrink:0; }
.maint-banner strong { font-size:13px; color:#92400e; display:block; margin-bottom:2px; }
.maint-banner span   { font-size:12px; color:#92400e; opacity:.85; }

/* ── Section card ── */
.sc { background:#fff; border:1px solid #e2e8f0; border-radius:16px; margin-bottom:16px; overflow:hidden; box-shadow:0 1px 6px rgba(0,0,0,.05); }
.sc-head { padding:14px 20px; border-bottom:1px solid #f1f5f9; display:flex; align-items:center; gap:9px; }
.sc-head h3 { margin:0; font-size:13px; font-weight:700; color:#1e293b; }
.sc-head .badge-works  { margin-left:auto; background:#dcfce7; color:#15803d; border:1px solid #bbf7d0; padding:3px 9px; border-radius:20px; font-size:10px; font-weight:700; }
.sc-body { padding:18px 20px; }

/* ── Form fields ── */
.fg { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
.fg3{ display:grid; grid-template-columns:1fr 1fr 1fr; gap:14px; }
.full{ grid-column:1/-1; }
.f label { font-size:11px; font-weight:700; color:#475569; display:block; margin-bottom:5px; text-transform:uppercase; letter-spacing:.3px; }
.f input,.f select,.f textarea { width:100%; border:1.5px solid #e2e8f0; border-radius:9px; padding:9px 12px; font-size:13px; color:#1e293b; transition:border .15s; font-family:inherit; background:#fff; }
.f input:focus,.f select:focus,.f textarea:focus { outline:none; border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,.1); }
.f small { color:#94a3b8; font-size:11px; margin-top:3px; display:block; line-height:1.4; }

/* ── Toggle rows ── */
.toggle-list { padding:2px 0; }
.tr { display:flex; align-items:flex-start; justify-content:space-between; padding:13px 0; border-bottom:1px solid #f8fafc; gap:16px; }
.tr:last-child { border-bottom:none; }
.tr-info { flex:1; min-width:0; }
.tr-title { font-size:13px; font-weight:600; color:#1e293b; display:flex; align-items:center; gap:7px; margin-bottom:3px; }
.tr-desc  { font-size:12px; color:#94a3b8; line-height:1.5; }
.tr-tag   { display:inline-block; padding:1px 7px; border-radius:10px; font-size:10px; font-weight:700; margin-left:4px; }
.tag-live { background:#dcfce7; color:#15803d; }
.tag-new  { background:#eff6ff; color:#1e40af; }

/* Switch */
.sw-toggle { position:relative; display:inline-block; width:42px; height:23px; flex-shrink:0; margin-top:1px; }
.sw-toggle input { opacity:0; width:0; height:0; }
.slider { position:absolute; cursor:pointer; inset:0; background:#e2e8f0; border-radius:23px; transition:.2s; }
.slider:before { position:absolute; content:''; height:17px; width:17px; left:3px; bottom:3px; background:#fff; border-radius:50%; transition:.2s; box-shadow:0 1px 3px rgba(0,0,0,.2); }
input:checked+.slider { background:#3b82f6; }
input:checked+.slider:before { transform:translateX(19px); }

/* ── Notice boxes ── */
.notice { border-radius:11px; padding:12px 16px; font-size:12px; line-height:1.6; display:flex; gap:10px; align-items:flex-start; }
.notice i { margin-top:1px; flex-shrink:0; }
.notice-blue   { background:#eff6ff; color:#1e40af; border:1px solid #bfdbfe; }
.notice-orange { background:#fff7ed; color:#9a3412; border:1px solid #fed7aa; }
.notice-green  { background:#f0fdf4; color:#15803d; border:1px solid #bbf7d0; }

/* ── Save button ── */
.btn-save { background:linear-gradient(135deg,#10b981,#059669); color:#fff; border:none; padding:11px 28px; border-radius:11px; font-size:14px; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:8px; transition:all .2s; }
.btn-save:hover { transform:translateY(-1px); box-shadow:0 6px 20px rgba(16,185,129,.4); }

@media(max-width:640px){.stats-strip,.fg,.fg3,.qa-row{grid-template-columns:1fr 1fr}}
@media(max-width:420px){.stats-strip,.qa-row{grid-template-columns:1fr}}
</style>

<div class="sw">

    <!-- Header -->
    <div class="sw-header">
        <div>
            <h1><i class="fas fa-shield-alt"></i> Pengaturan Admin</h1>
            <p>Hanya fitur yang benar-benar berfungsi di sistem ini</p>
        </div>
        <?php if ($isMaintenance): ?>
        <span style="background:rgba(245,158,11,.25);border:1px solid rgba(245,158,11,.5);color:#fde68a;padding:6px 14px;border-radius:20px;font-size:12px;font-weight:700;display:flex;align-items:center;gap:6px">
            <i class="fas fa-tools"></i> Mode Maintenance AKTIF
        </span>
        <?php endif; ?>
    </div>

    <!-- Stats Strip -->
    <div class="stats-strip">
        <div class="sbox"><div class="n n-blue"><?= number_format($stats['total_products'] ?? 0) ?></div><div class="l">Produk</div></div>
        <div class="sbox"><div class="n n-green"><?= number_format($stats['total_transactions'] ?? 0) ?></div><div class="l">Transaksi</div></div>
        <div class="sbox"><div class="n n-yellow"><?= number_format($stats['low_stock_count'] ?? 0) ?></div><div class="l">Stok Tipis</div></div>
        <div class="sbox"><div class="n n-purple"><?= number_format($stats['total_users'] ?? 0) ?></div><div class="l">Pengguna</div></div>
        <div class="sbox"><div class="n n-red" style="font-size:13px;line-height:1.3"><?= formatRupiah($stats['today_revenue'] ?? 0) ?></div><div class="l">Omzet Hari Ini</div></div>
    </div>

    <!-- Quick Actions -->
    <div class="qa-row">
        <a href="<?= url('settings/backup') ?>" class="qa qa-backup">
            <div class="qa-ico"><i class="fas fa-database"></i></div>
            <div><div class="qa-t">Backup Database</div><div class="qa-s">Download .sql sekarang</div></div>
        </a>
        <form method="POST" action="<?= url('settings/toggleMaintenance') ?>" style="margin:0;display:contents">
            <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
            <button type="submit" class="qa qa-maint <?= $isMaintenance ? 'on' : '' ?>">
                <div class="qa-ico"><i class="fas fa-tools"></i></div>
                <div>
                    <div class="qa-t"><?= $isMaintenance ? '✅ Nonaktifkan' : 'Aktifkan' ?> Maintenance</div>
                    <div class="qa-s"><?= $isMaintenance ? 'Sistem sedang maintenance' : 'Blokir akses kasir sementara' ?></div>
                </div>
            </button>
        </form>
        <form method="POST" action="<?= url('settings/resetDefaults') ?>" style="margin:0;display:contents"
              onsubmit="return confirm('Reset semua pengaturan ke default? Tidak dapat dibatalkan.')">
            <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
            <button type="submit" class="qa qa-reset">
                <div class="qa-ico"><i class="fas fa-undo"></i></div>
                <div><div class="qa-t">Reset ke Default</div><div class="qa-s">Kembalikan semua nilai awal</div></div>
            </button>
        </form>
    </div>

    <?php if ($isMaintenance): ?>
    <div class="maint-banner">
        <i class="fas fa-exclamation-triangle"></i>
        <div>
            <strong>⚠ Mode Maintenance Aktif!</strong>
            <span>Kasir tidak bisa login. Hanya admin yang bisa mengakses sistem saat ini.</span>
        </div>
    </div>
    <?php endif; ?>

    <!-- ═══════════════════════════════════════════════════════
         FORM UTAMA
    ═══════════════════════════════════════════════════════ -->
    <form method="POST" action="<?= url('settings/save') ?>">
    <input type="hidden" name="csrf_token" value="<?= csrf() ?>">

    <!-- ── 1. TRANSAKSI & KEUANGAN ── -->
    <div class="sc">
        <div class="sc-head">
            <i class="fas fa-coins" style="color:#f59e0b"></i>
            <h3>Transaksi &amp; Keuangan</h3>
            <span class="badge-works">✓ Aktif di sistem</span>
        </div>
        <div class="sc-body">
            <div class="notice notice-green" style="margin-bottom:16px">
                <i class="fas fa-check-circle"></i>
                <span><strong>Semua field di sini benar-benar berfungsi.</strong>
                Nilai ini dibaca langsung oleh POS, laporan, dan kalkulasi transaksi.</span>
            </div>
            <div class="fg3">
                <div class="f">
                    <label>Batas Stok Menipis (unit)</label>
                    <input type="number" name="low_stock_threshold" value="<?= $get('low_stock_threshold','10') ?>" min="0" max="9999">
                    <small>Produk dengan stok ≤ nilai ini muncul di peringatan Dashboard dan laporan stok tipis. Setiap produk juga punya batas min sendiri saat dibuat.</small>
                </div>
                <div class="f">
                    <label>Diskon Maksimal (%)</label>
                    <input type="number" name="max_discount_percent" value="<?= $get('max_discount_percent','50') ?>" min="0" max="100">
                    <small>Batas diskon yang bisa diinput kasir di POS. Input melebihi ini akan ditolak validasi.</small>
                </div>
                <div class="f">
                    <label>Metode Bayar Default</label>
                    <select name="default_payment_method">
                        <?php
                        $pm = $s['default_payment_method'] ?? 'cash';
                        $opts = ['cash'=>'💵 Tunai (Cash)','debit'=>'💳 Kartu Debit','transfer'=>'🏦 Transfer Bank','qris'=>'📱 QRIS'];
                        foreach ($opts as $v=>$l): ?>
                        <option value="<?= $v ?>" <?= $pm===$v?'selected':'' ?>><?= $l ?></option>
                        <?php endforeach; ?>
                    </select>
                    <small>Metode yang sudah terpilih otomatis saat kasir buka layar pembayaran di POS.</small>
                </div>
            </div>
        </div>
    </div>

    <!-- ── 2. TOGGLE FITUR ── -->
    <div class="sc">
        <div class="sc-head">
            <i class="fas fa-toggle-on" style="color:#8b5cf6"></i>
            <h3>Toggle Fitur Sistem</h3>
            <span class="badge-works">✓ Aktif di sistem</span>
        </div>
        <div class="sc-body" style="padding-top:6px;padding-bottom:6px">
            <div class="toggle-list">

                <div class="tr">
                    <div class="tr-info">
                        <div class="tr-title">
                            <i class="fas fa-tools" style="color:#ef4444"></i> Mode Maintenance
                            <span class="tr-tag tag-live">LIVE</span>
                        </div>
                        <div class="tr-desc">Blokir semua login kecuali admin. Berguna saat update sistem, migrasi data, atau tutup toko darurat. Kasir yang sudah login otomatis tidak bisa akses halaman baru.</div>
                    </div>
                    <label class="sw-toggle">
                        <input type="hidden" name="maintenance_mode" value="0">
                        <input type="checkbox" name="maintenance_mode" value="1" <?= $chk('maintenance_mode') ?> id="chkMaint">
                        <span class="slider"></span>
                    </label>
                </div>

                <div class="tr">
                    <div class="tr-info">
                        <div class="tr-title">
                            <i class="fas fa-bell" style="color:#f59e0b"></i> Notifikasi Stok Menipis
                            <span class="tr-tag tag-live">LIVE</span>
                        </div>
                        <div class="tr-desc">Tampilkan banner peringatan di Dashboard ketika ada produk yang stoknya di bawah batas minimum. Jika dimatikan, peringatan disembunyikan meski stok sudah habis.</div>
                    </div>
                    <label class="sw-toggle">
                        <input type="hidden" name="low_stock_notif" value="0">
                        <input type="checkbox" name="low_stock_notif" value="1" <?= $chk('low_stock_notif') ?>>
                        <span class="slider"></span>
                    </label>
                </div>

                <div class="tr">
                    <div class="tr-info">
                        <div class="tr-title">
                            <i class="fas fa-user-tag" style="color:#3b82f6"></i> Wajib Pilih Pelanggan di POS
                            <span class="tr-tag tag-live">LIVE</span>
                        </div>
                        <div class="tr-desc">Jika aktif, kasir tidak bisa checkout tanpa memilih nama pelanggan terlebih dahulu. Berguna untuk toko yang ingin melacak pembelian per pelanggan.</div>
                    </div>
                    <label class="sw-toggle">
                        <input type="hidden" name="pos_require_customer" value="0">
                        <input type="checkbox" name="pos_require_customer" value="1" <?= $chk('pos_require_customer') ?>>
                        <span class="slider"></span>
                    </label>
                </div>

                <div class="tr">
                    <div class="tr-info">
                        <div class="tr-title">
                            <i class="fas fa-id-badge" style="color:#10b981"></i> Nama Kasir di Struk
                            <span class="tr-tag tag-live">LIVE</span>
                        </div>
                        <div class="tr-desc">Nama login kasir yang sedang aktif akan dicetak di bagian bawah struk. Berguna untuk akuntabilitas dan pelacakan siapa yang melayani transaksi.</div>
                    </div>
                    <label class="sw-toggle">
                        <input type="hidden" name="receipt_show_cashier" value="0">
                        <input type="checkbox" name="receipt_show_cashier" value="1" <?= $chk('receipt_show_cashier') ?>>
                        <span class="slider"></span>
                    </label>
                </div>

            </div>
        </div>
    </div>

    <!-- ── 3. PESAN MAINTENANCE ── -->
    <div class="sc" id="maintMsgCard" style="<?= !$isMaintenance ? 'display:none' : '' ?>">
        <div class="sc-head">
            <i class="fas fa-comment-dots" style="color:#f59e0b"></i>
            <h3>Pesan Mode Maintenance</h3>
            <span class="badge-works">✓ Aktif di sistem</span>
        </div>
        <div class="sc-body">
            <div class="f">
                <label>Teks yang tampil ke kasir saat mencoba login</label>
                <textarea name="maintenance_message" rows="2" placeholder="Sistem sedang dalam pemeliharaan. Silakan hubungi admin."><?= $get('maintenance_message','Sistem sedang dalam pemeliharaan.') ?></textarea>
                <small>Kasir akan melihat teks ini di halaman login ketika maintenance aktif.</small>
            </div>
        </div>
    </div>

    <!-- ── 4. SESSION & KEAMANAN ── -->
    <div class="sc">
        <div class="sc-head">
            <i class="fas fa-lock" style="color:#6366f1"></i>
            <h3>Session &amp; Keamanan</h3>
            <span class="badge-works">✓ Aktif di sistem</span>
        </div>
        <div class="sc-body">
            <div class="fg">
                <div class="f">
                    <label>Auto Logout (menit tidak aktif)</label>
                    <input type="number" name="session_timeout_minutes" value="<?= $get('session_timeout_minutes','480') ?>" min="30" max="1440">
                    <small>Kasir otomatis di-logout setelah X menit tidak ada aktivitas. Default 480 menit (8 jam = 1 shift kerja). Minimum 30 menit.</small>
                </div>
                <div style="display:flex;align-items:center">
                    <div class="notice notice-blue" style="flex:1">
                        <i class="fas fa-info-circle"></i>
                        <span>Rekomendasi: <strong>480 menit</strong> untuk kasir shift penuh. <strong>60 menit</strong> jika perangkat POS dipakai bergantian.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div style="text-align:right;padding-bottom:28px">
        <button type="submit" class="btn-save">
            <i class="fas fa-save"></i> Simpan Pengaturan
        </button>
    </div>

    </form>
</div>

<script>
// Show/hide maintenance message card sesuai toggle
document.getElementById('chkMaint').addEventListener('change', function () {
    document.getElementById('maintMsgCard').style.display = this.checked ? 'block' : 'none';
});
</script>

<?php $content = ob_get_clean(); $title = 'Pengaturan Admin'; include APP_PATH . 'Views/layouts/app.php'; ?>