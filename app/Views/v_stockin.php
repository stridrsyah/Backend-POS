<?php ob_start(); ?>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-bottom:20px">
    <div style="background:linear-gradient(135deg,#0ea5e9,#0284c7);border-radius:12px;padding:18px;color:#fff">
        <div style="font-size:11px;opacity:.8;margin-bottom:4px">TOTAL NILAI STOK MASUK</div>
        <div style="font-size:22px;font-weight:700"><?= formatRupiah($totalCost) ?></div>
        <div style="font-size:11px;opacity:.7;margin-top:4px">Periode terpilih</div>
    </div>
    <div style="background:linear-gradient(135deg,#10b981,#059669);border-radius:12px;padding:18px;color:#fff">
        <div style="font-size:11px;opacity:.8;margin-bottom:4px">TOTAL TRANSAKSI MASUK</div>
        <div style="font-size:22px;font-weight:700"><?= count($stockIns) ?></div>
        <div style="font-size:11px;opacity:.7;margin-top:4px">Entri stok</div>
    </div>
    <div style="background:linear-gradient(135deg,#8b5cf6,#7c3aed);border-radius:12px;padding:18px;color:#fff">
        <div style="font-size:11px;opacity:.8;margin-bottom:4px">TOTAL BARANG MASUK</div>
        <div style="font-size:22px;font-weight:700"><?= number_format(array_sum(array_column($stockIns, 'quantity'))) ?></div>
        <div style="font-size:11px;opacity:.7;margin-top:4px">Unit/item</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-boxes"></i> Stok Masuk</h2>
        <?php if (in_array($_SESSION['user_role'], ['admin', 'manager'])): ?>
            <button onclick="document.getElementById('modalTambah').style.display='flex'" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Stok Masuk
            </button>
        <?php endif; ?>
    </div>

    <!-- Filter Tanggal -->
    <form method="GET" action="<?= url('stockin') ?>" style="display:flex;gap:10px;align-items:flex-end;margin-bottom:18px;flex-wrap:wrap">
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;color:#666">Dari Tanggal</label>
            <input type="date" name="start_date" value="<?= $startDate ?>" class="form-control" required>
        </div>
        <div>
            <label style="display:block;font-size:12px;margin-bottom:4px;color:#666">Sampai Tanggal</label>
            <input type="date" name="end_date" value="<?= $endDate ?>" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
        <a href="<?= url('stockin') ?>" class="btn btn-secondary"><i class="fas fa-redo"></i> Reset</a>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Produk</th>
                    <th>Supplier</th>
                    <th style="text-align:center">Qty Masuk</th>
                    <th style="text-align:right">Harga Beli/Unit</th>
                    <th style="text-align:right">Total Biaya</th>
                    <th>Dicatat Oleh</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($stockIns)): ?>
                    <?php $no = 1; foreach ($stockIns as $s): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td style="white-space:nowrap"><?= date('d/m/Y H:i', strtotime($s['created_at'])) ?></td>
                            <td><strong><?= htmlspecialchars($s['product_name']) ?></strong> <span style="color:#9ca3af;font-size:11px"><?= htmlspecialchars($s['unit']) ?></span></td>
                            <td><?= htmlspecialchars($s['supplier_name'] ?? '—') ?></td>
                            <td style="text-align:center;font-weight:700;color:#059669">+<?= number_format($s['quantity']) ?></td>
                            <td style="text-align:right"><?= formatRupiah($s['unit_cost']) ?></td>
                            <td style="text-align:right;font-weight:600"><?= formatRupiah($s['total_cost']) ?></td>
                            <td style="font-size:12px;color:#6b7280"><?= htmlspecialchars($s['user_name'] ?? '—') ?></td>
                            <td style="font-size:12px;color:#6b7280"><?= htmlspecialchars($s['notes'] ?? '—') ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <tr style="font-weight:700;background:#f0fdf4">
                        <td colspan="4" style="text-align:right">TOTAL:</td>
                        <td style="text-align:center;color:#059669">+<?= number_format(array_sum(array_column($stockIns, 'quantity'))) ?></td>
                        <td></td>
                        <td style="text-align:right"><?= formatRupiah($totalCost) ?></td>
                        <td colspan="2"></td>
                    </tr>
                <?php else: ?>
                    <tr>
                        <td colspan="9" style="text-align:center;padding:40px;color:#9ca3af">
                            <i class="fas fa-box-open" style="font-size:36px;display:block;margin-bottom:10px"></i>
                            Belum ada data stok masuk pada periode ini
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL TAMBAH STOK MASUK -->
<div id="modalTambah" class="modal-overlay" style="display:none">
    <div class="modal-box" style="width:520px;max-width:96%">
        <div class="modal-header">
            <h3><i class="fas fa-plus-circle"></i> Tambah Stok Masuk</h3>
            <button onclick="document.getElementById('modalTambah').style.display='none'" class="modal-close">&times;</button>
        </div>
        <form method="POST" action="<?= url('stockin/store') ?>">
            <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
            <div class="modal-body">
                <div class="form-group">
                    <label>Produk <span style="color:#dc3545">*</span></label>
                    <select name="product_id" class="form-control" required>
                        <option value="">-- Pilih Produk --</option>
                        <?php foreach ($products as $p): ?>
                            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['name']) ?> (Stok: <?= $p['stock'] ?> <?= $p['unit'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Supplier</label>
                    <select name="supplier_id" class="form-control">
                        <option value="">-- Pilih Supplier (Opsional) --</option>
                        <?php foreach ($suppliers as $s): ?>
                            <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="display:flex;gap:14px">
                    <div class="form-group" style="flex:1">
                        <label>Jumlah Masuk <span style="color:#dc3545">*</span></label>
                        <input type="number" name="quantity" class="form-control" required min="1" placeholder="0">
                    </div>
                    <div class="form-group" style="flex:1">
                        <label>Harga Beli per Unit</label>
                        <input type="number" name="unit_cost" class="form-control" min="0" step="1" value="0" placeholder="0">
                    </div>
                </div>
                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Nomor PO, catatan, dll..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
                <button type="button" onclick="document.getElementById('modalTambah').style.display='none'" class="btn btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

<style>
    .modal-overlay { position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.55);z-index:1000;display:flex;align-items:center;justify-content:center }
    .modal-box { background:#fff;border-radius:12px;box-shadow:0 10px 40px rgba(0,0,0,.2);overflow:hidden;max-height:92vh;display:flex;flex-direction:column }
    .modal-header { background:#3b5bdb;color:#fff;padding:14px 20px;display:flex;justify-content:space-between;align-items:center }
    .modal-header h3 { margin:0;font-size:15px }
    .modal-close { background:none;border:none;color:#fff;font-size:22px;cursor:pointer }
    .modal-body { padding:18px;overflow-y:auto }
    .modal-footer { padding:14px 18px;border-top:1px solid #eee;display:flex;gap:10px;justify-content:flex-end }
    .form-group { margin-bottom:14px }
</style>

<script>
    document.getElementById('modalTambah').addEventListener('click', function(e) {
        if (e.target === this) this.style.display = 'none';
    });
</script>

<?php $content = ob_get_clean(); $title = 'Stok Masuk'; include APP_PATH . 'Views/layouts/app.php'; ?>
