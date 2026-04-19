<?php ob_start(); ?>
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-users"></i> Data Customer</h2>
        <button onclick="showTambahCustomer()" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Customer
        </button>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Alamat</th>
                    <th>Transaksi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                foreach ($customers as $c): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($c['name']) ?></td>
                        <td><?= htmlspecialchars($c['email'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($c['phone'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($c['address'] ?? '-') ?></td>
                        <td><span class="badge"><?= $c['transaction_count'] ?></span></td>
                        <td>
                            <button onclick="showEditCustomer(
                        <?= $c['id'] ?>,
                        '<?= addslashes($c['name']) ?>',
                        '<?= addslashes($c['email'] ?? '') ?>',
                        '<?= addslashes($c['phone'] ?? '') ?>',
                        '<?= addslashes($c['address'] ?? '') ?>'
                    )" class="btn btn-sm btn-warning" title="Edit">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <?php if (in_array($_SESSION['user_role'], ['admin', 'manager']) && $c['transaction_count'] == 0): ?>
                                <button onclick="hapusCustomer(<?= $c['id'] ?>, '<?= addslashes($c['name']) ?>')"
                                    class="btn btn-sm btn-danger" title="Hapus">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ===== MODAL TAMBAH CUSTOMER ===== -->
<div id="modalTambahCustomer" class="modal-overlay" style="display:none">
    <div class="modal-box" style="width:520px;max-width:95%">
        <div class="modal-header">
            <h3><i class="fas fa-user-plus"></i> Tambah Customer</h3>
            <button onclick="tutupModal('modalTambahCustomer')" class="modal-close">&times;</button>
        </div>
        <form method="POST" action="<?= url('customers/store') ?>">
            <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Customer <span class="required">*</span></label>
                    <input type="text" name="name" class="form-control" required placeholder="Nama lengkap customer">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" placeholder="email@customer.com">
                    </div>
                    <div class="form-group">
                        <label>Telepon</label>
                        <input type="text" name="phone" class="form-control" placeholder="08xx-xxxx-xxxx">
                    </div>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="address" class="form-control" rows="3" placeholder="Alamat lengkap customer"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
                <button type="button" onclick="tutupModal('modalTambahCustomer')" class="btn btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- ===== MODAL EDIT CUSTOMER ===== -->
<div id="modalEditCustomer" class="modal-overlay" style="display:none">
    <div class="modal-box" style="width:520px;max-width:95%">
        <div class="modal-header" style="background:#e67e22">
            <h3><i class="fas fa-user-edit"></i> Edit Customer</h3>
            <button onclick="tutupModal('modalEditCustomer')" class="modal-close">&times;</button>
        </div>
        <form id="formEditCustomer" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Customer <span class="required">*</span></label>
                    <input type="text" id="edit_cust_name" name="name" class="form-control" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" id="edit_cust_email" name="email" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Telepon</label>
                        <input type="text" id="edit_cust_phone" name="phone" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea id="edit_cust_address" name="address" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Update</button>
                <button type="button" onclick="tutupModal('modalEditCustomer')" class="btn btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- ===== MODAL HAPUS CUSTOMER ===== -->
<div id="modalHapusCustomer" class="modal-overlay" style="display:none">
    <div class="modal-box" style="width:400px;max-width:95%">
        <div class="modal-header" style="background:#dc3545">
            <h3><i class="fas fa-exclamation-triangle"></i> Konfirmasi Hapus</h3>
            <button onclick="tutupModal('modalHapusCustomer')" class="modal-close">&times;</button>
        </div>
        <div class="modal-body" style="text-align:center;padding:30px">
            <i class="fas fa-user-times" style="font-size:48px;color:#dc3545;margin-bottom:15px"></i>
            <p>Yakin ingin menghapus customer:</p>
            <strong id="hapus_nama_cust" style="font-size:16px;color:#333"></strong>
        </div>
        <div class="modal-footer" style="justify-content:center">
            <a id="hapus_link_cust" href="#" class="btn btn-danger"><i class="fas fa-trash"></i> Ya, Hapus</a>
            <button onclick="tutupModal('modalHapusCustomer')" class="btn btn-secondary">Batal</button>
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
    function showTambahCustomer() {
        document.getElementById('modalTambahCustomer').style.display = 'flex';
    }

    function showEditCustomer(id, name, email, phone, address) {
        document.getElementById('formEditCustomer').action = '<?= url('customers/update/') ?>' + id;
        document.getElementById('edit_cust_name').value = name;
        document.getElementById('edit_cust_email').value = email;
        document.getElementById('edit_cust_phone').value = phone;
        document.getElementById('edit_cust_address').value = address;
        document.getElementById('modalEditCustomer').style.display = 'flex';
    }

    function hapusCustomer(id, nama) {
        document.getElementById('hapus_nama_cust').textContent = nama;
        document.getElementById('hapus_link_cust').href = '<?= url('customers/delete/') ?>' + id;
        document.getElementById('modalHapusCustomer').style.display = 'flex';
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
$title = 'Data Customer';
include APP_PATH . 'Views/layouts/app.php';
?>