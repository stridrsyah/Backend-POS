<?php ob_start(); ?>
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-truck"></i> Data Supplier</h2>
        <?php if (in_array($_SESSION['user_role'], ['admin', 'manager'])): ?>
            <button onclick="showTambahSupplier()" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Supplier
            </button>
        <?php endif; ?>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Perusahaan</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Alamat</th>
                    <th>Produk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                foreach ($suppliers as $s): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($s['name']) ?></td>
                        <td><?= htmlspecialchars($s['company'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($s['email'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($s['phone'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($s['address'] ?? '-') ?></td>
                        <td><span class="badge"><?= $s['product_count'] ?></span></td>
                        <td>
                            <?php if (in_array($_SESSION['user_role'], ['admin', 'manager'])): ?>
                                <button onclick="showEditSupplier(
                        <?= $s['id'] ?>,
                        '<?= addslashes($s['name']) ?>',
                        '<?= addslashes($s['email'] ?? '') ?>',
                        '<?= addslashes($s['phone'] ?? '') ?>',
                        '<?= addslashes($s['address'] ?? '') ?>',
                        '<?= addslashes($s['company'] ?? '') ?>',
                        '<?= addslashes($s['description'] ?? '') ?>'
                    )" class="btn btn-sm btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                            <?php endif; ?>
                            <?php if (in_array($_SESSION['user_role'], ['admin','manager']) && $s['product_count'] == 0): ?>
                                <button onclick="hapusSupplier(<?= $s['id'] ?>, '<?= addslashes($s['name']) ?>')"
                                    class="btn btn-sm btn-danger" title="Hapus">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            <?php elseif (in_array($_SESSION['user_role'], ['admin','manager']) && $s['product_count'] > 0): ?>
                                <button class="btn btn-sm btn-danger" disabled title="Masih ada produk terkait"><i class="fas fa-trash"></i> Hapus</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ===== MODAL TAMBAH SUPPLIER ===== -->
<div id="modalTambahSupplier" class="modal-overlay" style="display:none">
    <div class="modal-box" style="width:560px;max-width:95%">
        <div class="modal-header">
            <h3><i class="fas fa-plus-circle"></i> Tambah Supplier</h3>
            <button onclick="tutupModal('modalTambahSupplier')" class="modal-close">&times;</button>
        </div>
        <form method="POST" action="<?= url('suppliers/store') ?>">
            <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Supplier <span class="required">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Nama supplier">
                    </div>
                    <div class="form-group">
                        <label>Perusahaan</label>
                        <input type="text" name="company" class="form-control" placeholder="Nama perusahaan">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" placeholder="email@supplier.com">
                    </div>
                    <div class="form-group">
                        <label>Telepon</label>
                        <input type="text" name="phone" class="form-control" placeholder="08xx-xxxx-xxxx">
                    </div>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="address" class="form-control" rows="2" placeholder="Alamat lengkap supplier"></textarea>
                </div>
                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Catatan tambahan (opsional)"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
                <button type="button" onclick="tutupModal('modalTambahSupplier')" class="btn btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- ===== MODAL EDIT SUPPLIER ===== -->
<div id="modalEditSupplier" class="modal-overlay" style="display:none">
    <div class="modal-box" style="width:560px;max-width:95%">
        <div class="modal-header" style="background:#e67e22">
            <h3><i class="fas fa-edit"></i> Edit Supplier</h3>
            <button onclick="tutupModal('modalEditSupplier')" class="modal-close">&times;</button>
        </div>
        <form id="formEditSupplier" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nama Supplier <span class="required">*</span></label>
                        <input type="text" id="edit_sup_name" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Perusahaan</label>
                        <input type="text" id="edit_sup_company" name="company" class="form-control">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" id="edit_sup_email" name="email" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Telepon</label>
                        <input type="text" id="edit_sup_phone" name="phone" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea id="edit_sup_address" name="address" class="form-control" rows="2"></textarea>
                </div>
                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea id="edit_sup_description" name="description" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Update</button>
                <button type="button" onclick="tutupModal('modalEditSupplier')" class="btn btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- ===== MODAL HAPUS SUPPLIER ===== -->
<div id="modalHapusSupplier" class="modal-overlay" style="display:none">
    <div class="modal-box" style="width:400px;max-width:95%">
        <div class="modal-header" style="background:#dc3545">
            <h3><i class="fas fa-exclamation-triangle"></i> Konfirmasi Hapus</h3>
            <button onclick="tutupModal('modalHapusSupplier')" class="modal-close">&times;</button>
        </div>
        <div class="modal-body" style="text-align:center;padding:30px">
            <i class="fas fa-truck" style="font-size:48px;color:#dc3545;margin-bottom:15px"></i>
            <p>Yakin ingin menghapus supplier:</p>
            <strong id="hapus_nama_supplier" style="font-size:16px;color:#333"></strong>
        </div>
        <div class="modal-footer" style="justify-content:center">
            <a id="hapus_link_supplier" href="#" class="btn btn-danger"><i class="fas fa-trash"></i> Ya, Hapus</a>
            <button onclick="tutupModal('modalHapusSupplier')" class="btn btn-secondary">Batal</button>
        </div>
    </div>
</div>

<style>
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.55);
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-box {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        overflow: hidden;
        max-height: 90vh;
        display: flex;
        flex-direction: column;
    }

    .modal-header {
        background: #3b5bdb;
        color: #fff;
        padding: 15px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header h3 {
        margin: 0;
        font-size: 16px;
    }

    .modal-close {
        background: none;
        border: none;
        color: #fff;
        font-size: 22px;
        cursor: pointer;
        line-height: 1;
    }

    .modal-body {
        padding: 20px;
        overflow-y: auto;
    }

    .modal-footer {
        padding: 15px 20px;
        border-top: 1px solid #eee;
        display: flex;
        gap: 10px;
        justify-content: flex-end;
    }

    .form-row {
        display: flex;
        gap: 15px;
    }

    .form-row .form-group {
        flex: 1;
    }

    .required {
        color: #dc3545;
    }
</style>

<script>
    function showTambahSupplier() {
        document.getElementById('modalTambahSupplier').style.display = 'flex';
    }

    function showEditSupplier(id, name, email, phone, address, company, description) {
        document.getElementById('formEditSupplier').action = '<?= url('suppliers/update/') ?>' + id;
        document.getElementById('edit_sup_name').value = name;
        document.getElementById('edit_sup_email').value = email;
        document.getElementById('edit_sup_phone').value = phone;
        document.getElementById('edit_sup_address').value = address;
        document.getElementById('edit_sup_company').value = company;
        document.getElementById('edit_sup_description').value = description;
        document.getElementById('modalEditSupplier').style.display = 'flex';
    }

    function hapusSupplier(id, nama) {
        document.getElementById('hapus_nama_supplier').textContent = nama;
        document.getElementById('hapus_link_supplier').href = '<?= url('suppliers/delete/') ?>' + id;
        document.getElementById('modalHapusSupplier').style.display = 'flex';
    }

    function tutupModal(id) {
        document.getElementById(id).style.display = 'none';
    }
    document.querySelectorAll('.modal-overlay').forEach(function(el) {
        el.addEventListener('click', function(e) {
            if (e.target === el) tutupModal(el.id);
        });
    });
</script>

<?php
$content = ob_get_clean();
$title = 'Data Supplier';
include APP_PATH . 'Views/layouts/app.php';
?>