<?php ob_start(); ?>

<style>
    .tpl-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
    }

    @media(max-width:900px) {
        .tpl-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media(max-width:580px) {
        .tpl-grid {
            grid-template-columns: 1fr;
        }
    }

    .tpl-card {
        border: 2px solid var(--border);
        border-radius: var(--radius);
        padding: 18px;
        cursor: pointer;
        transition: all .22s;
        background: var(--white);
    }

    .tpl-card:hover {
        border-color: var(--accent);
        box-shadow: var(--shadow-md);
        transform: translateY(-3px);
    }

    .tpl-card.tpl-active {
        border-color: var(--accent);
        background: linear-gradient(160deg, #eff6ff, #fff);
        box-shadow: 0 0 0 4px rgba(59, 130, 246, .1);
    }

    .tpl-badge-wrap {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 4px;
    }

    .tpl-name {
        font-size: 15px;
        font-weight: 800;
        color: var(--text-dark);
    }

    .tpl-pill {
        font-size: 11px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 20px;
        background: var(--bg);
        color: var(--text-light);
        border: 1px solid var(--border);
        transition: all .2s;
        white-space: nowrap;
    }

    .tpl-card.tpl-active .tpl-pill {
        background: var(--accent);
        color: white;
        border-color: var(--accent);
    }

    .tpl-desc {
        font-size: 12px;
        color: var(--text-light);
        margin-bottom: 14px;
        line-height: 1.4;
    }

    .tpl-features {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        margin-top: 10px;
    }

    .tpl-tag {
        font-size: 11px;
        font-weight: 600;
        color: var(--text-mid);
        background: var(--bg);
        border: 1px solid var(--border);
        padding: 2px 8px;
        border-radius: 20px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .tpl-tag i {
        color: #10b981;
        font-size: 9px;
    }

    .tpl-card.tpl-active .tpl-tag {
        background: #dbeafe;
        border-color: #bfdbfe;
        color: #1e40af;
    }

    .tpl-card.tpl-active .tpl-tag i {
        color: var(--accent);
    }

    /* Live Preview */
    .live-preview-wrap {
        background: #f1f5f9;
        border-radius: 14px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
    }

    .live-preview-paper {
        background: white;
        width: 220px;
        min-height: 320px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, .15);
        border-radius: 4px 4px 6px 6px;
        padding: 14px 12px;
        font-family: 'Courier New', monospace;
        font-size: 9.5px;
        line-height: 1.8;
        color: #111;
        word-break: break-word;
        position: relative;
        transition: all .3s;
    }

    .live-preview-paper::after {
        content: '';
        display: block;
        height: 18px;
        background: repeating-linear-gradient(to right, white 0px, white 6px, #f1f5f9 6px, #f1f5f9 8px);
        margin: 10px -12px -14px;
        border-radius: 0 0 4px 4px;
    }

    .lp-center {
        text-align: center;
        display: block;
    }

    .lp-bold {
        font-weight: 700;
    }

    .lp-dim {
        color: #888;
        font-size: 8.5px;
        display: block;
        text-align: center;
    }

    .lp-hr {
        color: #bbb;
        display: block;
        letter-spacing: .5px;
    }

    .lp-row {
        display: flex;
        justify-content: space-between;
    }

    .lp-logo {
        max-width: 80px;
        max-height: 32px;
        display: block;
        margin: 0 auto 2px;
        filter: grayscale(1) contrast(2);
    }

    .badge-live {
        font-size: 10px;
        background: #10b981;
        color: white;
        padding: 2px 8px;
        border-radius: 99px;
        font-weight: 700;
    }

    /* Logo upload */
    .logo-upload-box {
        border: 2px dashed var(--border);
        border-radius: 12px;
        padding: 24px;
        text-align: center;
        background: var(--bg);
        transition: all .2s;
        cursor: pointer;
        position: relative;
    }

    .logo-upload-box:hover {
        border-color: var(--accent);
        background: #eff6ff;
    }

    .logo-upload-box input[type=file] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
    }

    .logo-preview-wrap {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        background: var(--bg);
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 14px;
    }

    .logo-preview-wrap img {
        max-height: 80px;
        max-width: 160px;
        object-fit: contain;
        border-radius: 6px;
        border: 1px solid var(--border);
    }

    /* Receipt Settings Responsive Layout */
    .receipt-settings-grid {
        display: grid;
        grid-template-columns: 1fr 270px;
        gap: 22px;
        align-items: start;
    }

    .preview-col {
        position: sticky;
        top: 88px;
    }

    .preview-card-inner {
        transition: all .3s;
    }

    /* Mobile Preview FAB */
    .preview-fab {
        display: none;
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 500;
        background: #1a73e8;
        color: white;
        border: none;
        border-radius: 50px;
        padding: 11px 16px;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 6px 20px rgba(26, 115, 232, .4);
        align-items: center;
        gap: 7px;
        transition: all .2s;
    }

    .preview-fab:hover {
        transform: translateY(-2px);
    }

    .preview-fab-badge {
        background: #f9a825;
        color: #333;
        font-size: 9px;
        font-weight: 800;
        border-radius: 10px;
        padding: 1px 7px;
    }

    /* Mobile preview overlay */
    .preview-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 400;
        backdrop-filter: blur(2px);
    }

    .preview-overlay.active {
        display: block;
    }

    /* Mobile preview bottom sheet */
    @media (max-width: 900px) {
        .receipt-settings-grid {
            grid-template-columns: 1fr;
        }

        /* Hide the sticky column on mobile - use bottom sheet instead */
        .preview-col {
            position: fixed !important;
            bottom: 0;
            left: 0;
            right: 0;
            top: auto;
            z-index: 450;
            max-height: 85vh;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            transform: translateY(100%);
            transition: transform .3s cubic-bezier(0.4, 0, 0.2, 1);
            padding: 0 12px 12px;
        }

        .preview-col.open {
            transform: translateY(0);
        }

        .preview-fab {
            display: flex !important;
        }

        .preview-card-inner {
            border-radius: 16px 16px 0 0 !important;
        }

        /* Drag handle */
        .preview-card-inner::before {
            content: '';
            display: block;
            width: 40px;
            height: 4px;
            background: #d0daea;
            border-radius: 2px;
            margin: 0 auto 14px;
        }

        /* Padding for FAB */
        .page-body {
            padding-bottom: 80px;
        }
    }

    @media (max-width: 580px) {
        .tpl-grid {
            grid-template-columns: 1fr !important;
        }
    }
</style>

<?php
$s          = $settings;
$storeName  = htmlspecialchars($s['store_name']    ?? 'TOKO SAYA');
$storeAddr  = htmlspecialchars($s['store_address'] ?? 'Jl. Contoh No.123');
$storePhone = htmlspecialchars($s['store_phone']   ?? '021-1234567');
$storeEmail = htmlspecialchars($s['store_email']   ?? '');
$storeWebsite = htmlspecialchars($s['store_website'] ?? '');
$headerText = htmlspecialchars($s['header_text']   ?? '');
$footerTxt  = htmlspecialchars($s['footer_text']   ?? 'Terima kasih!');
$tpl        = $s['template'] ?? 'standard';
$logoPath   = $s['logo_path'] ?? '';
$logoUrl    = !empty($logoPath) ? asset($logoPath) . '?v=' . time() : '';
?>

<div class="receipt-settings-grid">

    <!-- ── Kolom Kiri: form & template ── -->
    <div>
        <div class="card">
            <div class="card-header">
                <span class="card-title"><i class="fas fa-file-invoice" style="color:var(--accent);margin-right:8px"></i>Format Struk ESC/POS</span>
            </div>

            <form method="POST" action="<?= url('receipt/update') ?>" id="templateForm" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
                <input type="hidden" name="template" id="selectedTemplate" value="<?= htmlspecialchars($tpl) ?>">
                <input type="hidden" name="remove_logo" id="removeLogo" value="0">

                <!-- ══ INFORMASI TOKO (dapat diubah di sini) ══ -->
                <div style="margin-bottom:24px;padding:18px;background:#f8faff;border:1.5px solid #dbeafe;border-radius:12px">
                    <div style="font-size:14px;font-weight:700;color:var(--text-dark);margin-bottom:14px">
                        <i class="fas fa-store" style="color:var(--accent);margin-right:6px"></i>
                        Informasi Toko
                        <span style="font-size:11px;font-weight:400;color:var(--text-light);margin-left:8px">
                            ⚠️ Perubahan di sini otomatis berlaku ke <strong>semua template struk</strong>
                        </span>
                    </div>
                    <div class="form-row" style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px">
                        <div>
                            <label style="font-size:12px;font-weight:600;color:var(--text-mid);display:block;margin-bottom:4px">
                                Nama Toko <span style="color:#e53e3e">*</span>
                            </label>
                            <input type="text" name="store_name" class="form-control"
                                value="<?= htmlspecialchars($s['store_name'] ?? 'TOKO SAYA') ?>"
                                placeholder="Nama toko Anda" required
                                oninput="PV.storeName=this.value;renderPreview(chosenTpl)">
                        </div>
                        <div>
                            <label style="font-size:12px;font-weight:600;color:var(--text-mid);display:block;margin-bottom:4px">No. Telepon</label>
                            <input type="text" name="store_phone" class="form-control"
                                value="<?= htmlspecialchars($s['store_phone'] ?? '') ?>"
                                placeholder="021-12345678"
                                oninput="PV.storePhone=this.value;renderPreview(chosenTpl)">
                        </div>
                    </div>
                    <div style="margin-bottom:12px">
                        <label style="font-size:12px;font-weight:600;color:var(--text-mid);display:block;margin-bottom:4px">Alamat</label>
                        <input type="text" name="store_address" class="form-control"
                            value="<?= htmlspecialchars($s['store_address'] ?? '') ?>"
                            placeholder="Jl. Contoh No. 123, Kota"
                            oninput="PV.storeAddr=this.value;renderPreview(chosenTpl)">
                    </div>
                    <div class="form-row" style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px">
                        <div>
                            <label style="font-size:12px;font-weight:600;color:var(--text-mid);display:block;margin-bottom:4px">Email</label>
                            <input type="text" name="store_email" class="form-control"
                                value="<?= htmlspecialchars($s['store_email'] ?? '') ?>"
                                placeholder="toko@email.com atau teks bebas"
                                oninput="PV.storeEmail=this.value;renderPreview(chosenTpl)">
                        </div>
                        <div>
                            <label style="font-size:12px;font-weight:600;color:var(--text-mid);display:block;margin-bottom:4px">Website</label>
                            <input type="text" name="store_website" class="form-control"
                                value="<?= htmlspecialchars($s['store_website'] ?? '') ?>"
                                placeholder="www.tokosaya.com"
                                oninput="PV.storeWebsite=this.value;renderPreview(chosenTpl)">
                        </div>
                    </div>
                    <div class="form-row" style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
                        <div>
                            <label style="font-size:12px;font-weight:600;color:var(--text-mid);display:block;margin-bottom:4px">Teks Header (opsional)</label>
                            <input type="text" name="header_text" class="form-control"
                                value="<?= htmlspecialchars($s['header_text'] ?? '') ?>"
                                placeholder="Slogan atau promo"
                                oninput="PV.headerText=this.value;renderPreview(chosenTpl)">
                        </div>
                        <div>
                            <label style="font-size:12px;font-weight:600;color:var(--text-mid);display:block;margin-bottom:4px">Teks Footer</label>
                            <input type="text" name="footer_text" class="form-control"
                                value="<?= htmlspecialchars($s['footer_text'] ?? 'Terima kasih!') ?>"
                                placeholder="Terima kasih atas kunjungan Anda!"
                                oninput="PV.footerTxt=this.value;renderPreview(chosenTpl)">
                        </div>
                    </div>
                    <div class="form-row" style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;margin-top:12px">
                        <div>
                            <label style="font-size:12px;font-weight:600;color:var(--text-mid);display:block;margin-bottom:4px">Ukuran Kertas</label>
                            <select name="paper_width" class="form-control">
                                <option value="58mm" <?= ($s['paper_width'] ?? '58mm') === '58mm' ? 'selected' : '' ?>>58mm (standar)</option>
                                <option value="80mm" <?= ($s['paper_width'] ?? '58mm') === '80mm' ? 'selected' : '' ?>>80mm (lebar)</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-size:12px;font-weight:600;color:var(--text-mid);display:block;margin-bottom:4px">Ukuran Font</label>
                            <select name="font_size" class="form-control">
                                <option value="small" <?= ($s['font_size'] ?? 'normal') === 'small' ? 'selected' : '' ?>>Kecil</option>
                                <option value="normal" <?= ($s['font_size'] ?? 'normal') === 'normal' ? 'selected' : '' ?>>Normal</option>
                                <option value="large" <?= ($s['font_size'] ?? 'normal') === 'large' ? 'selected' : '' ?>>Besar</option>
                            </select>
                        </div>
                        <div>
                            <label style="font-size:12px;font-weight:600;color:var(--text-mid);display:block;margin-bottom:4px">Tampilkan</label>
                            <div style="display:flex;flex-direction:column;gap:5px;padding-top:4px">
                                <label style="font-size:12px;display:flex;align-items:center;gap:6px;cursor:pointer">
                                    <input type="checkbox" name="show_tax" value="1" <?= ($s['show_tax'] ?? 1) ? 'checked' : '' ?>> Pajak
                                </label>
                                <label style="font-size:12px;display:flex;align-items:center;gap:6px;cursor:pointer">
                                    <input type="checkbox" name="show_discount" value="1" <?= ($s['show_discount'] ?? 1) ? 'checked' : '' ?>> Diskon
                                </label>
                                <label style="font-size:12px;display:flex;align-items:center;gap:6px;cursor:pointer">
                                    <input type="checkbox" name="show_customer" value="1"
                                        <?= ($s['show_customer'] ?? 1) ? 'checked' : '' ?>> Nama Customer
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- LOGO UPLOAD -->
                <div style="margin-bottom:24px;padding-bottom:24px;border-bottom:1px solid var(--border)">
                    <div style="font-size:14px;font-weight:700;color:var(--text-dark);margin-bottom:6px">
                        <i class="fas fa-image" style="color:var(--accent);margin-right:6px"></i>Logo Toko (Opsional)
                    </div>
                    <p style="font-size:12px;color:var(--text-mid);margin-bottom:12px;line-height:1.6">
                        Upload logo toko — <strong>warna bebas</strong>, otomatis dikonversi ke <strong>hitam-putih</strong> saat cetak. Format: JPG, PNG, WEBP. Maks 2MB.
                    </p>
                    <?php if (!empty($logoPath)): ?>
                        <div class="logo-preview-wrap" id="logoPreviewWrap">
                            <img src="<?= $logoUrl ?>" alt="Logo" id="logoPreviewImg">
                            <div>
                                <div style="font-size:13px;font-weight:600;margin-bottom:6px"><i class="fas fa-check-circle" style="color:#10b981"></i> Logo terpasang</div>
                                <div style="font-size:11px;color:var(--text-light);margin-bottom:10px"><?= htmlspecialchars(basename($logoPath)) ?></div>
                                <div style="display:flex;gap:8px;flex-wrap:wrap">
                                    <label class="btn btn-secondary btn-sm" style="cursor:pointer;position:relative;overflow:hidden">
                                        <i class="fas fa-upload"></i> Ganti
                                        <input type="file" name="logo_file" accept="image/*" style="position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%" onchange="previewLogo(this)">
                                    </label>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="doRemoveLogo()"><i class="fas fa-trash"></i> Hapus</button>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="logo-upload-box" id="logoUploadBox">
                            <input type="file" name="logo_file" accept="image/*" onchange="previewLogo(this)">
                            <i class="fas fa-cloud-upload-alt" style="font-size:28px;color:#94a3b8;display:block;margin-bottom:8px"></i>
                            <div style="font-size:13px;font-weight:600;color:var(--text-mid)">Klik atau drag logo ke sini</div>
                            <div style="font-size:11px;color:var(--text-light);margin-top:4px">JPG, PNG, WEBP — maks. 2MB</div>
                        </div>
                        <div class="logo-preview-wrap" id="logoPreviewWrap" style="display:none">
                            <img src="" alt="Preview" id="logoPreviewImg">
                            <div>
                                <div style="font-size:13px;font-weight:600;margin-bottom:4px">Preview Logo</div>
                                <div style="font-size:11px;color:var(--text-light);margin-bottom:10px">Akan jadi hitam-putih saat cetak</div>
                                <button type="button" class="btn btn-danger btn-sm" onclick="cancelLogoPreview()"><i class="fas fa-times"></i> Batal</button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- PILIH TEMPLATE -->
                <div style="font-size:14px;font-weight:700;color:var(--text-dark);margin-bottom:12px">
                    <i class="fas fa-palette" style="color:var(--accent);margin-right:6px"></i>Pilih Template Struk
                </div>
                <div class="tpl-grid">

                    <!-- T1: STANDAR -->
                    <div class="tpl-card <?= $tpl === 'standard' ? 'tpl-active' : '' ?>" onclick="selectTpl('standard')" id="card-standard">
                        <div class="tpl-badge-wrap">
                            <span class="tpl-name">Standar</span>
                            <span class="tpl-pill" id="pill-standard"><?= $tpl === 'standard' ? '<i class="fas fa-check"></i> Aktif' : 'Pilih' ?></span>
                        </div>
                        <div class="tpl-desc">Format klasik ringkas &amp; bersih</div>
                        <div class="tpl-features">
                            <span class="tpl-tag"><i class="fas fa-check"></i> Klasik</span>
                            <span class="tpl-tag"><i class="fas fa-check"></i> Ringkas</span>
                        </div>
                    </div>

                    <!-- T2: DETAIL -->
                    <div class="tpl-card <?= $tpl === 'detail' ? 'tpl-active' : '' ?>" onclick="selectTpl('detail')" id="card-detail">
                        <div class="tpl-badge-wrap">
                            <span class="tpl-name">Detail</span>
                            <span class="tpl-pill" id="pill-detail"><?= $tpl === 'detail' ? '<i class="fas fa-check"></i> Aktif' : 'Pilih' ?></span>
                        </div>
                        <div class="tpl-desc">No. urut, cara bayar &amp; info kasir</div>
                        <div class="tpl-features">
                            <span class="tpl-tag"><i class="fas fa-check"></i> No. urut</span>
                            <span class="tpl-tag"><i class="fas fa-check"></i> Cara bayar</span>
                        </div>
                    </div>

                    <!-- T3: MINIMALIS -->
                    <div class="tpl-card <?= $tpl === 'minimal' ? 'tpl-active' : '' ?>" onclick="selectTpl('minimal')" id="card-minimal">
                        <div class="tpl-badge-wrap">
                            <span class="tpl-name">Minimalis</span>
                            <span class="tpl-pill" id="pill-minimal"><?= $tpl === 'minimal' ? '<i class="fas fa-check"></i> Aktif' : 'Pilih' ?></span>
                        </div>
                        <div class="tpl-desc">Ultra ringkas, hemat kertas &amp; tinta</div>
                        <div class="tpl-features">
                            <span class="tpl-tag"><i class="fas fa-check"></i> Hemat kertas</span>
                            <span class="tpl-tag"><i class="fas fa-check"></i> Cepat cetak</span>
                        </div>
                    </div>
                </div>

                <div style="margin-top:24px;display:flex;align-items:center;gap:14px;flex-wrap:wrap">
                    <button type="submit" class="btn btn-success btn-lg" id="saveBtn">
                        <i class="fas fa-save"></i> Simpan Pengaturan
                    </button>
                    <span style="font-size:13px;color:var(--text-light)">Aktif: <strong id="currentLabel" style="color:var(--text-dark)"><?= ucfirst($tpl) ?></strong></span>
                </div>
            </form>
        </div>
    </div><!-- end kolom kiri -->

    <!-- ── Kolom Kanan: Live Preview (Desktop sticky, Mobile bottom sheet) ── -->
    <div class="preview-col" id="previewCol">
        <div class="card preview-card-inner" style="padding:16px">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
                <span style="font-size:13px;font-weight:700;color:var(--text-dark)"><i class="fas fa-eye" style="color:var(--accent);margin-right:6px"></i>Live Preview</span>
                <span class="badge-live" id="liveTemplateBadge"><?= ucfirst($tpl) ?></span>
            </div>
            <div class="live-preview-wrap">
                <div class="live-preview-paper" id="livePreview">
                    <!-- diisi oleh JS -->
                </div>
                <div style="font-size:10px;color:var(--text-light);text-align:center">Preview otomatis berubah saat pilih template</div>
            </div>
        </div>
    </div>

</div><!-- end grid -->

<!-- Mobile preview overlay -->
<div class="preview-overlay" id="previewOverlay" onclick="toggleMobilePreview()"></div>

<!-- Mobile FAB: Preview Button -->
<button class="preview-fab" id="previewFab" onclick="toggleMobilePreview()">
    <i class="fas fa-eye"></i>
    <span>Preview</span>
    <span class="preview-fab-badge" id="previewFabBadge"><?= ucfirst($tpl) ?></span>
</button>

<!-- Info card -->
<div class="card" style="background:linear-gradient(135deg,#eff6ff,#dbeafe);border-color:#bfdbfe">
    <div style="display:flex;align-items:flex-start;gap:14px">
        <div style="width:40px;height:40px;background:var(--accent);border-radius:10px;display:flex;align-items:center;justify-content:center;color:white;font-size:16px;flex-shrink:0"><i class="fas fa-lightbulb"></i></div>
        <div>
            <div style="font-size:14px;font-weight:700;color:var(--text-dark);margin-bottom:6px">Info Penting</div>
            <div style="font-size:13px;color:var(--text-mid);line-height:1.8">
                🖼️ <strong>Logo berwarna</strong> otomatis dikonversi ke <strong>hitam-putih</strong> — tidak perlu file terpisah.<br>
                📄 Semua template dioptimalkan untuk <strong>kertas 58mm (32 karakter per baris)</strong>.<br>
                💾 Template tersimpan permanen dan langsung aktif saat kasir checkout.
            </div>
        </div>
    </div>
</div>

<script>
    // ── DATA dari PHP ──
    const PV = {
        storeName: <?= json_encode($storeName) ?>,
        storeAddr: <?= json_encode($storeAddr) ?>,
        storePhone: <?= json_encode($storePhone) ?>,
        storeEmail: <?= json_encode($storeEmail) ?>,
        storeWebsite: <?= json_encode($storeWebsite) ?>,
        headerText: <?= json_encode($headerText) ?>,
        footerTxt: <?= json_encode($footerTxt) ?>,
        logoUrl: <?= json_encode($logoUrl) ?>,
        originalLogoUrl: <?= json_encode($logoUrl) ?>,
        currentTpl: <?= json_encode($tpl) ?>,
    };

    let chosenTpl = PV.currentTpl;

    // ── Helpers ──
    function rpRow(label, val) {
        return '<div class="lp-row"><span>' + esc(label) + '</span><span>' + esc(val) + '</span></div>';
    }

    function esc(s) {
        return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;');
    }

    function hr(char) {
        return '<span class="lp-hr">' + char.repeat(32) + '</span>';
    }

    function logoHtml() {
        if (!PV.logoUrl) return '';
        return '<img src="' + PV.logoUrl + '" class="lp-logo" alt="logo" style="margin-bottom:1px">';
    }

    // ── Render preview sesuai template ──
    function renderPreview(tpl) {
        var now = new Date();
        var dt = now.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: '2-digit',
                year: '2-digit'
            }) +
            ' ' + now.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit'
            });
        var yr = now.getFullYear();
        var mo = String(now.getMonth() + 1).padStart(2, '0');
        var html = '';

        if (tpl === 'standard') {
            html = logoHtml() +
                (PV.headerText ? '<span class="lp-dim lp-center">' + esc(PV.headerText) + '</span>\n' : '') +
                '<span class="lp-center lp-bold">' + esc(PV.storeName) + '</span>\n' +
                '<span class="lp-dim">' + esc(PV.storeAddr) + '</span>\n' +
                (PV.storePhone ? '<span class="lp-dim">Telp: ' + esc(PV.storePhone) + '</span>\n' : '') +
                (PV.storeEmail ? '<span class="lp-dim">' + esc(PV.storeEmail) + '</span>\n' : '') +
                (PV.storeWebsite ? '<span class="lp-dim">' + esc(PV.storeWebsite) + '</span>\n' : '') +
                hr('=') + '\n' +
                '<span style="display:block">No  : INV-' + yr + mo + '-001</span>\n' +
                '<span style="display:block">Tgl : ' + dt + '</span>\n' +
                '<span style="display:block">Kasir: Admin</span>\n' +
                '<span style="display:block">Customer: Umum</span>\n' +
                hr('=') + '\n' +
                '<span style="display:block">Kopi Susu Gula Aren</span>\n' +
                rpRow('2 x Rp15.000', 'Rp30.000') + '\n' +
                rpRow('Teh Manis', 'Rp8.000') + '\n' +
                hr('=') + '\n' +
                rpRow('Subtotal:', 'Rp38.000') + '\n' +
                rpRow('Diskon:', 'Rp0') + '\n' +
                rpRow('Pajak:', 'Rp0') + '\n' +
                hr('-') + '\n' +
                '<div class="lp-row lp-bold"><span>TOTAL:</span><span>Rp38.000</span></div>\n' +
                rpRow('Bayar:', 'Rp50.000') + '\n' +
                rpRow('Kembali:', 'Rp12.000') + '\n' +
                hr('=') + '\n' +
                '<span class="lp-dim">' + esc(PV.footerTxt) + '</span>\n' +
                '<span class="lp-dim">Barang tdk dpt ditukar</span>';

        } else if (tpl === 'detail') {
            html = logoHtml() +
                '<span class="lp-center">' + '*'.repeat(32) + '</span>\n' +
                (PV.headerText ? '<span class="lp-dim lp-center">' + esc(PV.headerText) + '</span>\n' : '') +
                '<span class="lp-center lp-bold">' + esc(PV.storeName) + '</span>\n' +
                '<span class="lp-dim">' + esc(PV.storeAddr) + '</span>\n' +
                (PV.storePhone ? '<span class="lp-dim">Telp: ' + esc(PV.storePhone) + '</span>\n' : '') +
                (PV.storeEmail ? '<span class="lp-dim">' + esc(PV.storeEmail) + '</span>\n' : '') +
                (PV.storeWebsite ? '<span class="lp-dim">' + esc(PV.storeWebsite) + '</span>\n' : '') +
                '<span class="lp-center">' + '*'.repeat(32) + '</span>\n' +
                '<span style="display:block">No  : INV-001</span>\n' +
                '<span style="display:block">Tgl : ' + dt + '</span>\n' +
                '<span style="display:block">Kasir: Admin</span>\n' +
                '<span style="display:block">Cust : Pelanggan Umum</span>\n' +
                '<span style="display:block">Cara : TUNAI</span>\n' +
                hr('-') + '\n' +
                '<span class="lp-bold">1. Kopi Susu Gula Aren</span>\n' +
                rpRow('   2x Rp15.000', 'Rp30.000') + '\n' +
                '<span class="lp-bold">2. Teh Manis</span>\n' +
                rpRow('   1x Rp8.000', 'Rp8.000') + '\n' +
                hr('-') + '\n' +
                rpRow('Subtotal :', 'Rp38.000') + '\n' +
                hr('=') + '\n' +
                '<div class="lp-row lp-bold"><span>TOTAL    :</span><span>Rp38.000</span></div>\n' +
                hr('=') + '\n' +
                rpRow('Tunai    :', 'Rp50.000') + '\n' +
                rpRow('Kembali  :', 'Rp12.000') + '\n' +
                '<span class="lp-center">' + '*'.repeat(32) + '</span>\n' +
                '<span class="lp-center lp-bold lp-dim">' + esc(PV.footerTxt) + '</span>\n' +
                '<span class="lp-dim">Barang tdk dpt ditukar</span>';

        } else { // minimal
            html = logoHtml() +
                (PV.headerText ? '<span class="lp-dim lp-center">' + esc(PV.headerText) + '</span>\n' : '') +
                '<span class="lp-center lp-bold">' + esc(PV.storeName) + '</span>\n' +
                (PV.storePhone ? '<span class="lp-dim">Telp: ' + esc(PV.storePhone) + '</span>\n' : '') +
                (PV.storeWebsite ? '<span class="lp-dim">' + esc(PV.storeWebsite) + '</span>\n' : '') +
                '<span style="display:block">INV-001 | ' + dt + '</span>\n' +
                '<span class="lp-hr">' + '.'.repeat(32) + '</span>\n' +
                rpRow('2x Kopi Susu', 'Rp30.000') + '\n' +
                rpRow('1x Teh Manis', 'Rp8.000') + '\n' +
                '<span class="lp-hr">' + '.'.repeat(32) + '</span>\n' +
                rpRow('Disc', '-Rp0') + '\n' +
                '<div class="lp-row lp-bold"><span>TOTAL</span><span>Rp38.000</span></div>\n' +
                rpRow('Bayar', 'Rp50.000') + '\n' +
                rpRow('Kembalian', 'Rp12.000') + '\n' +
                '<span class="lp-hr">' + '.'.repeat(32) + '</span>\n' +
                '<span class="lp-dim">-- Terima kasih --</span>';
        }

        document.getElementById('livePreview').innerHTML = html;
        var tplLabels = {
            standard: 'Standar',
            detail: 'Detail',
            minimal: 'Minimalis'
        };
        var badge = document.getElementById('liveTemplateBadge');
        if (badge) badge.textContent = tplLabels[tpl] || tpl;
    }

    // ── Pilih template ──
    function selectTpl(name) {
        var tplLabels = {
            standard: 'Standar',
            detail: 'Detail',
            minimal: 'Minimalis'
        };

        // Reset all cards
        ['standard', 'detail', 'minimal'].forEach(function(t) {
            var card = document.getElementById('card-' + t);
            var pill = document.getElementById('pill-' + t);
            if (card) card.classList.remove('tpl-active');
            if (pill) pill.innerHTML = 'Pilih';
        });

        // Activate chosen card
        var chosenCard = document.getElementById('card-' + name);
        var chosenPill = document.getElementById('pill-' + name);
        if (chosenCard) chosenCard.classList.add('tpl-active');
        if (chosenPill) chosenPill.innerHTML = '<i class="fas fa-check"></i> Aktif';

        // Update state & labels
        document.getElementById('selectedTemplate').value = name;
        chosenTpl = name;
        var label = tplLabels[name] || name;
        var currentLabel = document.getElementById('currentLabel');
        var saveBtn = document.getElementById('saveBtn');
        var fabBadge = document.getElementById('previewFabBadge');
        if (currentLabel) currentLabel.textContent = label;
        if (saveBtn) saveBtn.innerHTML = '<i class="fas fa-save"></i> Simpan \u2014 Template ' + label;
        if (fabBadge) fabBadge.textContent = label;

        renderPreview(name);
    }

    // ── Logo upload preview ──
    function previewLogo(input) {
        if (!input.files || !input.files[0]) return;
        if (input.files[0].size > 2 * 1024 * 1024) {
            alert('Maksimal 2MB!');
            input.value = '';
            return;
        }
        var reader = new FileReader();
        reader.onload = function(e) {
            var img = document.getElementById('logoPreviewImg');
            var wrap = document.getElementById('logoPreviewWrap');
            var box = document.getElementById('logoUploadBox');
            if (img) img.src = e.target.result;
            if (wrap) wrap.style.display = 'flex';
            if (box) box.style.display = 'none';
            PV.logoUrl = e.target.result;
            document.getElementById('removeLogo').value = '0';
            renderPreview(chosenTpl);
        };
        reader.readAsDataURL(input.files[0]);
    }

    function cancelLogoPreview() {
        var wrap = document.getElementById('logoPreviewWrap');
        var box = document.getElementById('logoUploadBox');
        if (wrap) wrap.style.display = 'none';
        if (box) box.style.display = 'block';
        var fi = document.querySelector('input[name="logo_file"]');
        if (fi) fi.value = '';
        PV.logoUrl = PV.originalLogoUrl;
        renderPreview(chosenTpl);
    }

    function doRemoveLogo() {
        if (!confirm('Hapus logo toko?')) return;
        document.getElementById('removeLogo').value = '1';
        PV.logoUrl = '';
        renderPreview(chosenTpl);
        document.getElementById('templateForm').submit();
    }

    // ── Mobile preview toggle ──
    var mobilePreviewOpen = false;

    function toggleMobilePreview() {
        mobilePreviewOpen = !mobilePreviewOpen;
        var col = document.getElementById('previewCol');
        var overlay = document.getElementById('previewOverlay');
        if (mobilePreviewOpen) {
            col.classList.add('open');
            overlay.classList.add('active');
            document.body.style.overflow = 'hidden';
        } else {
            col.classList.remove('open');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        }
    }

    // ── Init ──
    document.addEventListener('DOMContentLoaded', function() {
        renderPreview(chosenTpl);
    });
</script>

<?php $content = ob_get_clean();
$title = 'Format Struk';
include APP_PATH . 'Views/layouts/app.php'; ?>