<?php ob_start(); ?>
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-tags"></i> Data Kategori</h2>
        <?php if (in_array($_SESSION['user_role'], ['admin', 'manager'])): ?>
            <button onclick="document.getElementById('modalTambah').style.display='flex'" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Kategori</button>
        <?php endif; ?>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Supplier</th>
                    <th>Jml Produk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                foreach ($categories as $c): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($c['name']) ?></td>
                        <td><?= htmlspecialchars($c['description'] ?? '') ?></td>
                        <td>
                            <?php if (!empty($c['supplier_name'])): ?>
                                <span style="display:inline-flex;align-items:center;gap:5px;background:#eff6ff;color:#1e40af;border:1px solid #bfdbfe;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:600">
                                    <i class="fas fa-truck" style="font-size:10px"></i>
                                    <?= htmlspecialchars($c['supplier_name']) ?>
                                </span>
                            <?php else: ?>
                                <span style="color:#d1d5db;font-size:12px">—</span>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge"><?= $c['product_count'] ?></span></td>
                        <td>
                            <?php if (in_array($_SESSION['user_role'], ['admin', 'manager'])): ?>
                                <button onclick="showEdit(<?= $c['id'] ?>,'<?= addslashes($c['name']) ?>','<?= addslashes($c['description'] ?? '') ?>',<?= $c['supplier_id'] ?? 'null' ?>)" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</button>
                                <button onclick="showHapus(<?= $c['id'] ?>,'<?= addslashes($c['name']) ?>',<?= $c['product_count'] ?>)" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i> Hapus</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL TAMBAH -->
<div id="modalTambah" class="modal-overlay" style="display:none">
    <div class="modal-box" style="width:480px;max-width:95%">
        <div class="modal-header">
            <h3><i class="fas fa-plus-circle"></i> Tambah Kategori</h3>
            <button onclick="tutupModal('modalTambah')" class="modal-close">&times;</button>
        </div>
        <form method="POST" action="<?= url('categories/store') ?>">
            <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Kategori <span class="req">*</span></label>
                    <input type="text" name="name" class="form-control" required placeholder="Contoh: Minuman, Makanan...">
                </div>
                <div class="form-group">
                    <label>Supplier <span class="req">*</span></label>
                    <select name="supplier_id" class="form-control" required>
                        <option value="">-- Pilih Supplier --</option>
                        <?php foreach ($suppliers as $sup): ?>
                        <option value="<?= $sup['id'] ?>"><?= htmlspecialchars($sup['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <small style="color:#6b7280;font-size:11px;margin-top:4px;display:block">
                        <i class="fas fa-info-circle"></i> Supplier wajib dipilih
                    </small>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Deskripsi kategori (opsional)"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
                <button type="button" onclick="tutupModal('modalTambah')" class="btn btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT -->
<div id="modalEdit" class="modal-overlay" style="display:none">
    <div class="modal-box" style="width:480px;max-width:95%">
        <div class="modal-header" style="background:#e67e22">
            <h3><i class="fas fa-edit"></i> Edit Kategori</h3>
            <button onclick="tutupModal('modalEdit')" class="modal-close">&times;</button>
        </div>
        <form id="formEdit" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Kategori <span class="req">*</span></label>
                    <input type="text" id="eName" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Supplier <span class="req">*</span></label>
                    <select id="eSupplier" name="supplier_id" class="form-control" required>
                        <option value="">-- Pilih Supplier --</option>
                        <?php foreach ($suppliers as $sup): ?>
                        <option value="<?= $sup['id'] ?>"><?= htmlspecialchars($sup['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <small style="color:#6b7280;font-size:11px;margin-top:4px;display:block">
                        <i class="fas fa-info-circle"></i> Supplier wajib dipilih
                    </small>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea id="eDesc" name="description" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Update</button>
                <button type="button" onclick="tutupModal('modalEdit')" class="btn btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL HAPUS -->
<div id="modalHapus" class="modal-overlay" style="display:none">
    <div class="modal-box" style="width:420px;max-width:95%">
        <div class="modal-header" style="background:#dc3545">
            <h3><i class="fas fa-exclamation-triangle"></i> Konfirmasi Hapus</h3>
            <button onclick="tutupModal('modalHapus')" class="modal-close">&times;</button>
        </div>
        <div class="modal-body" style="text-align:center;padding:28px">
            <i class="fas fa-tags" style="font-size:44px;color:#dc3545;margin-bottom:12px"></i>
            <p>Hapus kategori:</p>
            <strong id="hNamaKat" style="font-size:15px;color:#333;display:block;margin:6px 0"></strong>
            <div id="hWarningProduk" style="display:none;margin-top:12px;padding:10px 14px;background:#fff3cd;border:1px solid #ffc107;border-radius:8px;font-size:13px;color:#856404;text-align:left">
                <i class="fas fa-exclamation-triangle" style="color:#ffc107;margin-right:6px"></i>
                <span id="hWarningText"></span><br>
                <small>Produk-produk tersebut akan menjadi <strong>tanpa kategori</strong>.</small>
            </div>
        </div>
        <div class="modal-footer" style="justify-content:center">
            <a id="hLinkKat" href="#" class="btn btn-danger"><i class="fas fa-trash"></i> Ya, Hapus</a>
            <button onclick="tutupModal('modalHapus')" class="btn btn-secondary">Batal</button>
        </div>
    </div>
</div>

<style>
    .modal-overlay { position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.55);z-index:1000;display:flex;align-items:center;justify-content:center }
    .modal-box { background:#fff;border-radius:12px;box-shadow:0 10px 40px rgba(0,0,0,.2);overflow:hidden;max-height:90vh;display:flex;flex-direction:column }
    .modal-header { background:#3b5bdb;color:#fff;padding:14px 20px;display:flex;justify-content:space-between;align-items:center }
    .modal-header h3 { margin:0;font-size:15px }
    .modal-close { background:none;border:none;color:#fff;font-size:22px;cursor:pointer }
    .modal-body { padding:18px;overflow-y:auto }
    .modal-footer { padding:14px 18px;border-top:1px solid #eee;display:flex;gap:10px;justify-content:flex-end }
    .req { color:#dc3545 }
    select.form-control:required:invalid { border-color:#dc3545 }
</style>

<script>
    function tutupModal(id) { document.getElementById(id).style.display = 'none' }

    function showEdit(id, name, desc, supplierId) {
        document.getElementById('formEdit').action = '<?= url('categories/update/') ?>' + id;
        document.getElementById('eName').value = name;
        document.getElementById('eDesc').value = desc;
        // Set supplier dropdown
        var sel = document.getElementById('eSupplier');
        sel.value = supplierId ?? '';
        document.getElementById('modalEdit').style.display = 'flex';
    }

    function showHapus(id, nama, productCount) {
        document.getElementById('hNamaKat').textContent = nama;
        document.getElementById('hLinkKat').href = '<?= url('categories/delete/') ?>' + id;
        var warningDiv = document.getElementById('hWarningProduk');
        if (productCount > 0) {
            document.getElementById('hWarningText').textContent = 'Kategori ini memiliki ' + productCount + ' produk.';
            warningDiv.style.display = 'block';
        } else {
            warningDiv.style.display = 'none';
        }
        document.getElementById('modalHapus').style.display = 'flex';
    }

    document.querySelectorAll('.modal-overlay').forEach(function(el) {
        el.addEventListener('click', function(e) { if (e.target === el) tutupModal(el.id) })
    });
</script>

<?php $content = ob_get_clean();
$title = 'Data Kategori';
include APP_PATH . 'Views/layouts/app.php'; ?>