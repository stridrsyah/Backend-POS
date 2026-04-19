<?php ob_start(); ?>

<style>
    .produk-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 18px
    }

    .produk-header h2 {
        margin: 0;
        font-size: 18px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
        color: #1c2b4a
    }

    .produk-toolbar {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
        flex-wrap: wrap
    }

    .produk-search-wrap {
        position: relative;
        flex: 1;
        min-width: 200px
    }

    .produk-search-wrap i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #6b7a99;
        pointer-events: none
    }

    #produkSearch {
        width: 100%;
        padding: 9px 12px 9px 36px;
        border: 1.5px solid #d0daea;
        border-radius: 9px;
        font-size: 13px;
        background: #f4f6fb;
        color: #1c2b4a;
        outline: none;
        transition: border .2s
    }

    #produkSearch:focus {
        border-color: #1a73e8;
        background: #fff
    }

    .produk-count {
        font-size: 13px;
        color: #6b7a99;
        white-space: nowrap
    }

    .produk-filter-bar {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
        flex-wrap: wrap
    }

    .produk-filter-btn {
        padding: 7px 16px;
        border-radius: 20px;
        border: 1.5px solid #d0daea;
        background: #f4f6fb;
        color: #6b7a99;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all .18s;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 6px
    }

    .produk-filter-btn:hover {
        border-color: #1a73e8;
        color: #1a73e8;
        background: #eef4ff
    }

    .produk-filter-btn.active {
        background: #1a73e8;
        border-color: #1a73e8;
        color: #fff;
        box-shadow: 0 2px 8px rgba(26, 115, 232, 0.25)
    }

    .produk-filter-btn .filter-count {
        background: rgba(255, 255, 255, 0.3);
        border-radius: 10px;
        padding: 1px 7px;
        font-size: 11px
    }

    .produk-filter-btn:not(.active) .filter-count {
        background: #e0e7f0;
        color: #6b7a99
    }

    .produk-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(215px, 1fr));
        gap: 18px
    }

    .produk-card {
        background: #fff;
        border: 1.5px solid #e0e7f0;
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        box-shadow: 0 2px 10px rgba(26, 115, 232, 0.07);
        transition: transform .2s, box-shadow .2s, border-color .2s
    }

    .produk-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(26, 115, 232, 0.13);
        border-color: #1a73e8
    }

    .produk-card-img-wrap {
        width: 100%;
        padding-bottom: 100%;
        position: relative;
        overflow: hidden;
        display: block;
        flex-shrink: 0
    }

    .produk-card-img {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        margin: 0;
        padding: 0;
        border: none
    }

    .produk-card-img-placeholder {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #eef2fa 0%, #f4f6fb 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #c0ccdf
    }

    .produk-card-img-placeholder i {
        font-size: 46px
    }

    .produk-card-body {
        padding: 14px 14px 10px;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 5px
    }

    .produk-card-name {
        font-weight: 700;
        font-size: 14px;
        color: #1c2b4a;
        line-height: 1.4;
        margin: 0;
        overflow: hidden;
        max-height: 2.8em
    }

    .produk-card-category {
        font-size: 12px;
        color: #6b7a99;
        margin: 0
    }

    .produk-card-barcode {
        font-size: 12px;
        color: #9aa5bb;
        font-family: monospace;
        margin: 0
    }

    .produk-card-price {
        font-size: 16px;
        font-weight: 700;
        color: #1a73e8;
        margin: 6px 0 0
    }

    .produk-card-stock {
        font-size: 12px;
        color: #6b7a99;
        margin: 2px 0 0
    }

    .produk-card-stock .badge-low {
        color: #d32f2f;
        font-weight: 600
    }

    .produk-card-actions {
        padding: 10px 12px 12px;
        border-top: 1px solid #edf0f7;
        display: flex;
        gap: 8px;
        justify-content: flex-end
    }

    .produk-card-actions .btn-sm {
        padding: 8px 12px;
        font-size: 13px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-weight: 600
    }

    @media(max-width:1200px) {
        .produk-grid {
            grid-template-columns: repeat(auto-fill, minmax(195px, 1fr))
        }
    }

    @media(max-width:768px) {
        .produk-grid {
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 14px
        }
    }

    @media(max-width:480px) {
        .produk-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 10px
        }
    }
</style>

<div class="card" style="padding:20px">
    <div class="produk-header">
        <h2><i class="fas fa-box"></i> Data Produk</h2>
        <div style="display:flex;gap:8px;flex-wrap:wrap">
            <?php $urlBarcodeAll = url('products/barcodeAll'); ?>
            <a href="#" onclick="openBarcodeWin('<?= $urlBarcodeAll ?>'); return false;" class="btn btn-secondary" style="font-size:13px"><i class="fas fa-barcode"></i> Print Semua Barcode</a>
            <a href="#" onclick="openPdfWin('<?= url('products/exportPdf') ?>'); return false;" class="btn btn-secondary" style="font-size:13px;background:#1a4fc4;border-color:#1a4fc4;color:#fff"><i class="fas fa-file-pdf"></i> Download PDF</a>
            <a href="index.php?url=products/downloadPdf" class="btn btn-primary">
                ⬇ Download PDF
            </a>
            <?php if (in_array($_SESSION['user_role'], ['admin', 'manager'])): ?>
                <button onclick="showTambahProduk()" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Produk</button>
            <?php endif; ?>
        </div>
    </div>
    <div class="produk-toolbar">
        <div class="produk-search-wrap">
            <i class="fas fa-search"></i>
            <input type="text" id="produkSearch" placeholder="Cari nama, barcode, kategori..." oninput="filterProdukCards()">
        </div>
        <span class="produk-count" id="produkCount"><?= count($products) ?> produk</span>
    </div>

    <!-- FILTER KATEGORI -->
    <div class="produk-filter-bar" id="produkFilterBar">
        <button class="produk-filter-btn active" onclick="setFilterKategori('', this)" data-cat="">
            <i class="fas fa-th-large"></i> Semua
            <span class="filter-count"><?= count($products) ?></span>
        </button>
        <?php
        $catCounts = [];
        foreach ($products as $p) {
            $catName = $p['category_name'] ?? '';
            if ($catName !== '') $catCounts[$catName] = ($catCounts[$catName] ?? 0) + 1;
        }
        foreach ($catCounts as $catName => $count):
        ?>
            <button class="produk-filter-btn" onclick="setFilterKategori('<?= strtolower(htmlspecialchars($catName)) ?>', this)" data-cat="<?= strtolower(htmlspecialchars($catName)) ?>">
                <?= htmlspecialchars($catName) ?>
                <span class="filter-count"><?= $count ?></span>
            </button>
        <?php endforeach; ?>
    </div>

    <div class="produk-grid" id="produkGrid">
        <?php foreach ($products as $p): ?>
            <div class="produk-card"
                data-name="<?= strtolower(htmlspecialchars($p['name'])) ?>"
                data-barcode="<?= strtolower(htmlspecialchars($p['barcode'])) ?>"
                data-category="<?= strtolower(htmlspecialchars($p['category_name'] ?? '')) ?>">
                <div class="produk-card-img-wrap">
                    <?php if (!empty($p['photo'])): ?>
                        <img class="produk-card-img" src="<?= asset('uploads/products/' . $p['photo']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                        <div class="produk-card-img-placeholder" style="display:none"><i class="fas fa-image"></i></div>
                    <?php else: ?>
                        <div class="produk-card-img-placeholder"><i class="fas fa-image"></i></div>
                    <?php endif; ?>
                </div>
                <div class="produk-card-body">
                    <p class="produk-card-name"><?= htmlspecialchars($p['name']) ?></p>
                    <?php if (!empty($p['category_name'])): ?><p class="produk-card-category"><i class="fas fa-tag" style="margin-right:3px;font-size:10px"></i><?= htmlspecialchars($p['category_name']) ?></p><?php endif; ?>
                    <?php if (!empty($p['barcode'])): ?><p class="produk-card-barcode"><?= htmlspecialchars($p['barcode']) ?></p><?php endif; ?>
                    <p class="produk-card-price"><?= formatRupiah($p['selling_price']) ?></p>
                    <p class="produk-card-stock">
                        <?php if ($p['stock'] <= ($p['min_stock'] ?? 5) && $p['stock'] > 0): ?><i class="fas fa-exclamation-triangle" style="color:#f9a825;margin-right:3px"></i><span class="badge-low">Stok: <?= $p['stock'] ?> <?= htmlspecialchars($p['unit']) ?></span>
                        <?php elseif ($p['stock'] <= 0): ?><i class="fas fa-times-circle" style="color:#d32f2f;margin-right:3px"></i><span class="badge-low">Habis</span>
                        <?php else: ?><i class="fas fa-cube" style="margin-right:3px"></i>Stok: <?= $p['stock'] ?> <?= htmlspecialchars($p['unit']) ?><?php endif; ?>
                    </p>
                </div>
                <div class="produk-card-actions">
                    <a href="#" onclick="openBarcodeWin('<?= url('products/printBarcode/' . $p['id']) ?>'); return false;" class="btn btn-sm btn-primary" title="Barcode"><i class="fas fa-barcode"></i></a>
                    <?php if (in_array($_SESSION['user_role'], ['admin', 'manager'])): ?>
                        <button onclick="showEditProduk(<?= $p['id'] ?>,'<?= addslashes($p['barcode']) ?>','<?= addslashes($p['name']) ?>','<?= addslashes($p['description'] ?? '') ?>',<?= $p['category_id'] ?? 'null' ?>,<?= $p['supplier_id'] ?? 'null' ?>,<?= $p['purchase_price'] ?>,<?= $p['selling_price'] ?>,<?= $p['stock'] ?>,<?= $p['min_stock'] ?>,'<?= addslashes($p['unit']) ?>','<?= addslashes($p['photo'] ?? '') ?>')" class="btn btn-sm btn-warning" title="Edit"><i class="fas fa-edit"></i></button>
                    <?php endif; ?>
                    <?php if (in_array($_SESSION['user_role'], ['admin', 'manager'])): ?>
                        <button onclick="hapusProduk(<?= $p['id'] ?>,'<?= addslashes($p['name']) ?>')" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <div id="produkEmpty" style="display:none;text-align:center;padding:50px 20px;color:#9aa5bb">
        <i class="fas fa-search" style="font-size:36px;display:block;margin-bottom:12px;color:#d0daea"></i>Tidak ada produk yang sesuai
    </div>
</div>

<!-- MODAL TAMBAH -->
<div id="modalTambahProduk" class="modal-overlay" style="display:none">
    <div class="modal-box">
        <div class="modal-header">
            <h3><i class="fas fa-plus-circle"></i> Tambah Produk</h3>
            <button onclick="tutupModal('modalTambahProduk')" class="modal-close">&times;</button>
        </div>
        <form method="POST" action="<?= url('products/store') ?>" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
            <div class="modal-body">

                <div class="form-section-title"><i class="fas fa-info-circle"></i> Informasi Produk</div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Barcode</label>
                        <div style="display:flex;gap:6px;align-items:center">
                            <input type="text" name="barcode" id="t_barcode" class="form-control" placeholder="Scan/ketik barcode" style="flex:1;font-family:monospace">
                            <button type="button" onclick="generateBarcode('t_barcode')" title="Generate barcode otomatis"
                                style="padding:9px 14px;background:linear-gradient(135deg,#6f42c1,#5a32a3);color:#fff;border:none;border-radius:9px;cursor:pointer;font-size:13px;white-space:nowrap;flex-shrink:0;font-weight:600;display:flex;align-items:center;gap:5px">
                                <i class="fas fa-magic"></i> Auto
                            </button>
                        </div>
                        <div id="t_barcode_status" style="font-size:11px;margin-top:4px;display:none"></div>
                    </div>
                    <div class="form-group">
                        <label>Nama Produk <span class="req">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Masukkan nama produk">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Supplier</label>
                        <select name="supplier_id" class="form-control">
                            <option value="">-- Pilih Supplier --</option>
                            <?php foreach ($suppliers as $s): ?><option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="category_id" class="form-control">
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group" style="max-width:140px">
                        <label>Satuan <span class="req">*</span></label>
                        <input type="text" name="unit" class="form-control" required placeholder="pcs, kg, ltr...">
                    </div>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Keterangan tambahan (opsional)"></textarea>
                </div>

                <div class="form-section-title"><i class="fas fa-tag"></i> Harga & Stok</div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Harga Beli <span class="req">*</span></label>
                        <input type="number" name="purchase_price" class="form-control" required min="0" step="1" value="0">
                    </div>
                    <div class="form-group">
                        <label>Harga Jual <span class="req">*</span></label>
                        <input type="number" name="selling_price" class="form-control" required min="0" step="1" value="0">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Stok Awal</label>
                        <input type="number" name="stock" class="form-control" min="0" value="0">
                    </div>
                    <div class="form-group">
                        <label>Min. Stok</label>
                        <input type="number" name="min_stock" class="form-control" min="0" value="5">
                    </div>
                </div>

                <div class="form-section-title"><i class="fas fa-camera"></i> Foto Produk</div>

                <div class="foto-upload-zone" id="t_foto_zone">
                    <div id="t_photo_preview" class="foto-preview-wrap" style="display:none">
                        <img id="t_photo_img" src="" alt="preview">
                        <div class="foto-preview-info">
                            <div class="foto-name" id="t_foto_name">Foto dipilih</div>
                            <div class="foto-sub">Klik zona foto untuk ganti gambar</div>
                        </div>
                        <button type="button" class="btn-hapus-foto" onclick="hapusFotoTambah(); event.stopPropagation()"><i class="fas fa-times"></i> Hapus</button>
                    </div>
                    <label class="foto-upload-trigger" for="t_photo_input">
                        <div class="foto-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                        <div class="foto-text">
                            <strong>Klik untuk upload foto</strong>
                            <span>JPG, PNG, GIF • Maks. 5MB</span>
                        </div>
                    </label>
                    <input type="file" name="photo" id="t_photo_input" class="foto-file-input" accept="image/*" onchange="previewTambahPhoto(this)">
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" onclick="tutupModal('modalTambahProduk')" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan Produk</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT -->
<div id="modalEditProduk" class="modal-overlay" style="display:none">
    <div class="modal-box">
        <div class="modal-header" style="background:linear-gradient(135deg,#e67e22,#c0611a)">
            <h3><i class="fas fa-edit"></i> Edit Produk</h3>
            <button onclick="tutupModal('modalEditProduk')" class="modal-close">&times;</button>
        </div>
        <form id="formEditProduk" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
            <div class="modal-body">

                <div class="form-section-title"><i class="fas fa-info-circle"></i> Informasi Produk</div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Barcode</label>
                        <div style="display:flex;gap:6px;align-items:center">
                            <input type="text" id="e_barcode" name="barcode" class="form-control" style="flex:1;font-family:monospace">
                            <button type="button" onclick="generateBarcode('e_barcode')" title="Generate barcode otomatis"
                                style="padding:9px 14px;background:linear-gradient(135deg,#6f42c1,#5a32a3);color:#fff;border:none;border-radius:9px;cursor:pointer;font-size:13px;white-space:nowrap;flex-shrink:0;font-weight:600;display:flex;align-items:center;gap:5px">
                                <i class="fas fa-magic"></i> Auto
                            </button>
                        </div>
                        <div id="e_barcode_status" style="font-size:11px;margin-top:4px;display:none"></div>
                    </div>
                    <div class="form-group">
                        <label>Nama Produk <span class="req">*</span></label>
                        <input type="text" id="e_name" name="name" class="form-control" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Supplier</label>
                        <select id="e_sup" name="supplier_id" class="form-control">
                            <option value="">-- Pilih Supplier --</option>
                            <?php foreach ($suppliers as $s): ?><option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select id="e_cat" name="category_id" class="form-control">
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group" style="max-width:140px">
                        <label>Satuan <span class="req">*</span></label>
                        <input type="text" id="e_unit" name="unit" class="form-control" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea id="e_desc" name="description" class="form-control" rows="2"></textarea>
                </div>

                <div class="form-section-title"><i class="fas fa-tag"></i> Harga & Stok</div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Harga Beli <span class="req">*</span></label>
                        <input type="number" id="e_buy" name="purchase_price" class="form-control" required min="0">
                    </div>
                    <div class="form-group">
                        <label>Harga Jual <span class="req">*</span></label>
                        <input type="number" id="e_sell" name="selling_price" class="form-control" required min="0">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" id="e_stock" name="stock" class="form-control" min="0">
                    </div>
                    <div class="form-group">
                        <label>Min. Stok</label>
                        <input type="number" id="e_min" name="min_stock" class="form-control" min="0">
                    </div>
                </div>

                <div class="form-section-title"><i class="fas fa-camera"></i> Foto Produk</div>

                <div class="foto-upload-zone" id="e_foto_zone">
                    <div id="e_photo_thumb" class="foto-preview-wrap" style="display:none">
                        <img id="e_photo_img" src="" alt="foto">
                        <div class="foto-preview-info">
                            <div class="foto-name" id="e_foto_name">Foto saat ini</div>
                            <div class="foto-sub">Klik zona foto untuk ganti gambar</div>
                        </div>
                        <button type="button" class="btn-hapus-foto" onclick="hapusFotoEdit(); event.stopPropagation()"><i class="fas fa-times"></i> Hapus</button>
                    </div>
                    <label class="foto-upload-trigger" for="e_photo_input">
                        <div class="foto-icon"><i class="fas fa-sync-alt"></i></div>
                        <div class="foto-text">
                            <strong>Klik untuk ganti foto</strong>
                            <span>Biarkan kosong jika tidak ingin mengubah foto</span>
                        </div>
                    </label>
                    <input type="file" name="photo" id="e_photo_input" class="foto-file-input" accept="image/*" onchange="previewNewPhoto(this)">
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" onclick="tutupModal('modalEditProduk')" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Update Produk</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL HAPUS -->
<div id="modalHapusProduk" class="modal-overlay" style="display:none">
    <div class="modal-box" style="width:400px;max-width:96%">
        <div class="modal-header" style="background:#dc3545">
            <h3><i class="fas fa-exclamation-triangle"></i> Konfirmasi Hapus</h3><button onclick="tutupModal('modalHapusProduk')" class="modal-close">&times;</button>
        </div>
        <div class="modal-body" style="text-align:center;padding:28px"><i class="fas fa-trash-alt" style="font-size:44px;color:#dc3545;margin-bottom:12px"></i>
            <p>Hapus produk:</p><strong id="hNamaProduk" style="font-size:15px;color:#333;display:block;margin:6px 0"></strong>
            <p style="color:#888;font-size:13px">Data tidak dapat dikembalikan!</p>
        </div>
        <div class="modal-footer" style="justify-content:center"><button id="hLinkProduk" onclick="doHapusProduk()" class="btn btn-danger"><i class="fas fa-trash"></i> Ya, Hapus</button><button onclick="tutupModal('modalHapusProduk')" class="btn btn-secondary">Batal</button></div>
    </div>
</div>

<style>
    /* ===== MODAL OVERLAY ===== */
    .modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(3px);
        z-index: 9999;
        display: flex;
        align-items: flex-start;
        justify-content: center;
        padding: 24px 16px;
        overflow-y: auto;
        overflow-x: hidden;
    }

    /* ===== MODAL BOX PRODUK ===== */
    .modal-box {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.22), 0 4px 16px rgba(15, 23, 42, 0.10);
        width: 100%;
        max-width: 720px;
        display: flex;
        flex-direction: column;
        max-height: none;
        margin: auto;
        position: relative;
        animation: modalSlideIn .22s cubic-bezier(.22, 1, .36, 1);
        flex-shrink: 0;
    }

    @keyframes modalSlideIn {
        from {
            opacity: 0;
            transform: translateY(28px) scale(.97);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }

    /* ===== MODAL HEADER ===== */
    .modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 24px;
        background: linear-gradient(135deg, #1a73e8 0%, #1558c0 100%);
        border-radius: 16px 16px 0 0;
        flex-shrink: 0;
    }

    .modal-header[style*="e67e22"],
    .modal-header[style*="background:#e67e22"] {
        background: linear-gradient(135deg, #e67e22 0%, #c0611a 100%) !important;
    }

    .modal-header[style*="dc3545"] {
        background: linear-gradient(135deg, #dc3545 0%, #a71d2a 100%) !important;
    }

    .modal-header h3 {
        margin: 0;
        color: #fff;
        font-size: 16px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
        letter-spacing: .01em;
    }

    .modal-close {
        background: rgba(255, 255, 255, 0.15);
        border: none;
        color: #fff;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        font-size: 18px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
        transition: background .15s;
        flex-shrink: 0;
    }

    .modal-close:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    /* ===== MODAL BODY – SCROLLABLE ===== */
    .modal-box .modal-body {
        overflow-y: visible;
        flex: 1;
        padding: 24px 28px 16px;
        overscroll-behavior: contain;
    }

    /* ===== MODAL FOOTER ===== */
    .modal-box .modal-footer {
        flex-shrink: 0;
        padding: 14px 24px;
        border-top: 1.5px solid #edf0f7;
        background: #f8fafd;
        border-radius: 0 0 16px 16px;
        display: flex;
        gap: 10px;
        justify-content: flex-end;
    }

    /* ===== FORM LAYOUT ===== */
    .form-row {
        display: flex;
        gap: 16px;
        margin-bottom: 0;
    }

    .form-row .form-group {
        flex: 1;
        min-width: 0;
    }

    .form-group {
        margin-bottom: 14px;
    }

    .form-group label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 5px;
        letter-spacing: .03em;
        text-transform: uppercase;
    }

    .req {
        color: #dc3545;
    }

    .form-control {
        width: 100%;
        padding: 9px 12px;
        border: 1.5px solid #d0daea;
        border-radius: 9px;
        font-size: 13.5px;
        color: #1c2b4a;
        background: #f8fafd;
        outline: none;
        transition: border-color .18s, background .18s, box-shadow .18s;
        box-sizing: border-box;
    }

    .form-control:focus {
        border-color: #1a73e8;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.12);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 72px;
    }

    select.form-control {
        cursor: pointer;
    }

    /* ===== FOTO UPLOAD ZONE ===== */
    .foto-upload-zone {
        border: 2px dashed #d0daea;
        border-radius: 12px;
        background: #f8fafd;
        transition: border-color .18s, background .18s;
        overflow: hidden;
    }

    .foto-upload-zone:hover {
        border-color: #1a73e8;
        background: #eef4ff;
    }

    .foto-preview-wrap {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 16px;
        background: #eef4ff;
        border-bottom: 1.5px solid #d0daea;
    }

    .foto-preview-wrap img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 10px;
        border: 2.5px solid #fff;
        box-shadow: 0 2px 10px rgba(26, 115, 232, 0.15);
        flex-shrink: 0;
    }

    .foto-preview-info {
        flex: 1;
        min-width: 0;
    }

    .foto-preview-info .foto-name {
        font-size: 13px;
        font-weight: 600;
        color: #1c2b4a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .foto-preview-info .foto-sub {
        font-size: 11px;
        color: #6b7a99;
        margin-top: 2px;
    }

    .btn-hapus-foto {
        background: #fee2e2;
        color: #dc3545;
        border: 1.5px solid #fca5a5;
        border-radius: 8px;
        padding: 6px 12px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        gap: 5px;
        transition: background .15s, color .15s;
    }

    .btn-hapus-foto:hover {
        background: #dc3545;
        color: #fff;
        border-color: #dc3545;
    }

    .foto-upload-trigger {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 16px;
        cursor: pointer;
    }

    .foto-upload-trigger .foto-icon {
        width: 38px;
        height: 38px;
        border-radius: 9px;
        background: #dbeafe;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #1a73e8;
        font-size: 16px;
        flex-shrink: 0;
    }

    .foto-upload-trigger .foto-text {
        font-size: 13px;
        color: #4a5568;
    }

    .foto-upload-trigger .foto-text strong {
        color: #1a73e8;
        display: block;
        font-size: 13px;
    }

    .foto-upload-trigger .foto-text span {
        font-size: 11px;
        color: #9aa5bb;
    }

    .foto-file-input {
        display: none;
    }

    /* Section divider */
    .form-section-title {
        font-size: 11px;
        font-weight: 700;
        color: #9aa5bb;
        text-transform: uppercase;
        letter-spacing: .08em;
        margin: 18px 0 12px;
        padding-bottom: 6px;
        border-bottom: 1.5px solid #edf0f7;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .form-section-title i {
        color: #1a73e8;
        font-size: 11px;
    }

    @media(max-width: 600px) {
        .form-row {
            flex-direction: column;
            gap: 0;
        }

        .modal-box .modal-body {
            padding: 18px 16px 12px;
        }

        .modal-header {
            padding: 14px 18px;
        }

        .modal-box .modal-footer {
            padding: 12px 16px;
        }
    }
</style>
<script>
    function tutupModal(id) {
        document.getElementById(id).style.display = 'none';
        document.body.style.overflow = '';
    }

    function _bukaModal(id) {
        document.getElementById(id).style.display = 'flex';
        document.body.style.overflow = 'hidden';
        // Scroll overlay ke atas agar form mulai dari awal
        document.getElementById(id).scrollTop = 0;
    }

    function generateBarcode(inputId) {
        var input = document.getElementById(inputId);
        var statusId = inputId === 't_barcode' ? 't_barcode_status' : 'e_barcode_status';
        var statusDiv = document.getElementById(statusId);

        // 3 digit prefix + 6 digit timestamp (detik) + 3 digit random = 12 digit
        var prefix = '899';
        var timePart = Math.floor(Date.now() / 1000).toString().slice(-6);
        var randPart = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
        var raw = prefix + timePart + randPart; // 12 digit

        // Hitung check digit EAN-13
        var sum = 0;
        for (var i = 0; i < 12; i++) {
            sum += parseInt(raw[i]) * (i % 2 === 0 ? 1 : 3);
        }
        var checkDigit = (10 - (sum % 10)) % 10;
        var barcode = raw + checkDigit; // 13 digit final

        input.value = barcode;
        statusDiv.style.display = 'block';
        statusDiv.style.color = '#888';
        statusDiv.textContent = 'Mengecek ketersediaan...';

        fetch('<?= url("products/checkBarcode") ?>?barcode=' + barcode)
            .then(function(res) {
                return res.json();
            })
            .then(function(data) {
                if (data.available) {
                    statusDiv.style.color = '#28a745';
                    statusDiv.textContent = '✓ Barcode tersedia';
                } else {
                    statusDiv.style.color = '#dc3545';
                    statusDiv.textContent = '✗ Sudah dipakai, generate ulang...';
                    setTimeout(function() {
                        generateBarcode(inputId);
                    }, 400);
                }
            })
            .catch(function() {
                statusDiv.style.color = '#f9a825';
                statusDiv.textContent = '⚠ Tidak dapat verifikasi, silakan cek manual';
            });
    }

    function showTambahProduk() {
        // Reset seluruh form tambah
        var form = document.querySelector('#modalTambahProduk form');
        form.reset();
        // Reset barcode status
        var barcodeStatus = document.getElementById('t_barcode_status');
        barcodeStatus.style.display = 'none';
        barcodeStatus.textContent = '';
        // Reset preview foto
        document.getElementById('t_photo_preview').style.display = 'none';
        document.getElementById('t_photo_img').src = '';
        _bukaModal('modalTambahProduk');
    }

    function showEditProduk(id, barcode, name, desc, cat, sup, buy, sell, stock, min, unit, photo) {
        document.getElementById('formEditProduk').action = '<?= url("products/update/") ?>' + id;
        document.getElementById('e_barcode').value = barcode;
        document.getElementById('e_name').value = name;
        document.getElementById('e_desc').value = desc;
        document.getElementById('e_buy').value = buy;
        document.getElementById('e_sell').value = sell;
        document.getElementById('e_stock').value = stock;
        document.getElementById('e_min').value = min;
        document.getElementById('e_unit').value = unit;
        var cs = document.getElementById('e_cat');
        for (var i = 0; i < cs.options.length; i++) cs.options[i].selected = (cs.options[i].value == cat);
        var ss = document.getElementById('e_sup');
        for (var i = 0; i < ss.options.length; i++) ss.options[i].selected = (ss.options[i].value == sup);
        // Reset & set foto
        document.getElementById('e_photo_input').value = '';
        var thumbDiv = document.getElementById('e_photo_thumb');
        var thumbImg = document.getElementById('e_photo_img');
        if (photo && photo !== '') {
            thumbImg.src = '<?= asset("uploads/products/") ?>' + photo;
            thumbDiv.style.display = 'flex';
        } else {
            thumbDiv.style.display = 'none';
        }
        document.getElementById('modalEditProduk').style.display = 'flex';
        document.body.style.overflow = 'hidden';
        document.getElementById('modalEditProduk').scrollTop = 0;
    }

    function previewNewPhoto(input) {
        var thumbDiv = document.getElementById('e_photo_thumb');
        var thumbImg = document.getElementById('e_photo_img');
        var nameEl = document.getElementById('e_foto_name');
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                thumbImg.src = e.target.result;
                if (nameEl) nameEl.textContent = input.files[0].name;
                thumbDiv.style.display = 'flex';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function previewTambahPhoto(input) {
        var prev = document.getElementById('t_photo_preview');
        var img = document.getElementById('t_photo_img');
        var nameEl = document.getElementById('t_foto_name');
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                if (nameEl) nameEl.textContent = input.files[0].name;
                prev.style.display = 'flex';
            };
            reader.readAsDataURL(input.files[0]);
        } else {
            prev.style.display = 'none';
        }
    }

    function hapusFotoTambah() {
        document.getElementById('t_photo_input').value = '';
        document.getElementById('t_photo_preview').style.display = 'none';
        document.getElementById('t_photo_img').src = '';
    }

    function hapusFotoEdit() {
        document.getElementById('e_photo_input').value = '';
        document.getElementById('e_photo_thumb').style.display = 'none';
        document.getElementById('e_photo_img').src = '';
    }
    var _hapusUrl = '';

    function hapusProduk(id, nama) {
        _hapusUrl = '<?= url("products/delete/") ?>' + id;
        document.getElementById('hNamaProduk').textContent = nama;
        _bukaModal('modalHapusProduk');
    }

    function doHapusProduk() {
        if (_hapusUrl) window.location.href = _hapusUrl;
    }
    var _activeKategori = '';

    function setFilterKategori(cat, btn) {
        _activeKategori = cat;
        // update active button style
        document.querySelectorAll('.produk-filter-btn').forEach(function(b) {
            b.classList.remove('active');
        });
        btn.classList.add('active');
        filterProdukCards();
    }

    function filterProdukCards() {
        var q = document.getElementById('produkSearch').value.toLowerCase().trim();
        var cat = _activeKategori;
        var cards = document.querySelectorAll('#produkGrid .produk-card');
        var visible = 0;
        cards.forEach(function(card) {
            var cardCat = card.getAttribute('data-category');
            var matchCat = !cat || cardCat === cat;
            var matchQ = !q ||
                card.getAttribute('data-name').includes(q) ||
                card.getAttribute('data-barcode').includes(q) ||
                cardCat.includes(q);
            var show = matchCat && matchQ;
            card.style.display = show ? '' : 'none';
            if (show) visible++;
        });
        document.getElementById('produkCount').textContent = visible + ' produk';
        document.getElementById('produkEmpty').style.display = visible === 0 ? 'block' : 'none';
    }
    document.querySelectorAll('.modal-overlay').forEach(function(el) {
        el.addEventListener('click', function(e) {
            if (e.target === el) tutupModal(el.id);
        });
    });
</script>

<script>
    function openBarcodeWin(url) {
        var w = window.open(url, 'barcodeWindow', 'width=1100,height=820,scrollbars=yes,resizable=yes');
        if (w) w.focus();
    }

    function openPdfWin(url) {
        var w = window.open(url, 'pdfWindow', 'width=1280,height=900,scrollbars=yes,resizable=yes');
        if (w) w.focus();
    }
</script>
<?php $content = ob_get_clean();
$title = 'Data Produk';
include APP_PATH . 'Views/layouts/app.php'; ?>