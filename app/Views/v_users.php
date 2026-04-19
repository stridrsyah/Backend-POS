<?php ob_start(); ?>
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-user-shield"></i> Data Users</h2>
        <button onclick="showTambahUser()" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah User
        </button>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Telepon</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1;
                foreach ($users as $u): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($u['name']) ?></td>
                        <td><?= htmlspecialchars($u['email']) ?></td>
                        <td><span class="badge badge-<?= $u['role'] ?>"><?= strtoupper($u['role']) ?></span></td>
                        <td><?= htmlspecialchars($u['phone'] ?? '-') ?></td>
                        <td>
                            <?php if ($u['is_active']): ?>
                                <span style="color:#28a745;font-weight:600"><i class="fas fa-check-circle"></i> Aktif</span>
                            <?php else: ?>
                                <span style="color:#dc3545;font-weight:600"><i class="fas fa-times-circle"></i> Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php 
                            $canEdit = true;
                            $canDelete = ($u['id'] != $_SESSION['user_id']);
                            // Admin TIDAK BOLEH edit/hapus Manager
                            if ($_SESSION['user_role'] === 'admin' && $u['role'] === 'manager') {
                                $canEdit = false;
                                $canDelete = false;
                            }
                            // Kasir tidak bisa di-edit oleh manager (manager hanya bisa tambah user baru)
                            ?>
                            <?php if ($canEdit): ?>
                            <button onclick="showEditUser(
                        <?= $u['id'] ?>,
                        '<?= addslashes($u['name']) ?>',
                        '<?= addslashes($u['email']) ?>',
                        '<?= addslashes($u['role']) ?>',
                        '<?= addslashes($u['phone'] ?? '') ?>',
                        '<?= addslashes($u['address'] ?? '') ?>',
                        <?= $u['is_active'] ?>
                    )" class="btn btn-sm btn-warning" title="Edit">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <?php else: ?>
                            <span class="btn btn-sm" style="opacity:0.4;cursor:not-allowed;background:#f8f9fa;border:1px solid #dee2e6;color:#6c757d" title="Admin tidak bisa edit Manager"><i class="fas fa-lock"></i> Terkunci</span>
                            <?php endif; ?>
                            <?php if ($canDelete): ?>
                                <button onclick="hapusUser(<?= $u['id'] ?>, '<?= addslashes($u['name']) ?>')"
                                    class="btn btn-sm btn-danger" title="Hapus">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            <?php elseif (!$canDelete && $u['id'] != $_SESSION['user_id']): ?>
                                <span class="btn btn-sm" style="opacity:0.4;cursor:not-allowed;background:#f8f9fa;border:1px solid #dee2e6;color:#6c757d" title="Admin tidak bisa hapus Manager"><i class="fas fa-lock"></i></span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ===== MODAL TAMBAH USER ===== -->
<div id="modalTambahUser" class="modal-overlay" style="display:none">
    <div class="modal-box" style="width:540px;max-width:95%">
        <div class="modal-header">
            <h3><i class="fas fa-user-plus"></i> Tambah User Baru</h3>
            <button onclick="tutupModal('modalTambahUser')" class="modal-close">&times;</button>
        </div>
        <form method="POST" action="<?= url('users/store') ?>">
            <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Lengkap <span class="required">*</span></label>
                    <input type="text" name="name" class="form-control" required placeholder="Nama lengkap">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Email <span class="required">*</span></label>
                        <input type="email" name="email" class="form-control" required placeholder="email@domain.com">
                    </div>
                    <div class="form-group">
                        <label>Telepon</label>
                        <input type="text" name="phone" class="form-control" placeholder="08xx-xxxx-xxxx">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Password <span class="required">*</span></label>
                        <input type="password" name="password" class="form-control" required placeholder="Min. 6 karakter">
                    </div>
                    <div class="form-group">
                        <label>Role <span class="required">*</span></label>
                        <select name="role" class="form-control" required>
                            <option value="">-- Pilih Role --</option>
                            <option value="admin">Admin</option>
                            <option value="manager">Manager</option>
                            <option value="cashier">Kasir</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="address" class="form-control" rows="2" placeholder="Alamat user (opsional)"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
                <button type="button" onclick="tutupModal('modalTambahUser')" class="btn btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- ===== MODAL EDIT USER ===== -->
<div id="modalEditUser" class="modal-overlay" style="display:none">
    <div class="modal-box" style="width:540px;max-width:95%">
        <div class="modal-header" style="background:#e67e22">
            <h3><i class="fas fa-user-edit"></i> Edit User</h3>
            <button onclick="tutupModal('modalEditUser')" class="modal-close">&times;</button>
        </div>
        <form id="formEditUser" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Lengkap <span class="required">*</span></label>
                    <input type="text" id="edit_user_name" name="name" class="form-control" required>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Email <span class="required">*</span></label>
                        <input type="email" id="edit_user_email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Telepon</label>
                        <input type="text" id="edit_user_phone" name="phone" class="form-control">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Password Baru <small style="color:#666">(kosongkan jika tidak diubah)</small></label>
                        <input type="password" name="password" class="form-control" placeholder="Password baru...">
                    </div>
                    <div class="form-group">
                        <label>Role <span class="required">*</span></label>
                        <select id="edit_user_role" name="role" class="form-control" required>
                            <option value="admin">Admin</option>
                            <option value="manager">Manager</option>
                            <option value="cashier">Kasir</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea id="edit_user_address" name="address" class="form-control" rows="2"></textarea>
                </div>
                <div class="form-group">
                    <label>
                        <input type="checkbox" id="edit_user_active" name="is_active" value="1">
                        &nbsp;User Aktif
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Update</button>
                <button type="button" onclick="tutupModal('modalEditUser')" class="btn btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- ===== MODAL HAPUS USER ===== -->
<div id="modalHapusUser" class="modal-overlay" style="display:none">
    <div class="modal-box" style="width:400px;max-width:95%">
        <div class="modal-header" style="background:#dc3545">
            <h3><i class="fas fa-exclamation-triangle"></i> Konfirmasi Hapus</h3>
            <button onclick="tutupModal('modalHapusUser')" class="modal-close">&times;</button>
        </div>
        <div class="modal-body" style="text-align:center;padding:30px">
            <i class="fas fa-user-times" style="font-size:48px;color:#dc3545;margin-bottom:15px"></i>
            <p>Yakin ingin menghapus user:</p>
            <strong id="hapus_nama_user" style="font-size:16px;color:#333"></strong>
            <p style="color:#666;margin-top:10px;font-size:13px">Tindakan ini tidak dapat dibatalkan!</p>
        </div>
        <div class="modal-footer" style="justify-content:center">
            <a id="hapus_link_user" href="#" class="btn btn-danger"><i class="fas fa-trash"></i> Ya, Hapus</a>
            <button onclick="tutupModal('modalHapusUser')" class="btn btn-secondary">Batal</button>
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

    .badge-admin {
        background: #e74c3c;
    }

    .badge-manager {
        background: #f39c12;
    }

    .badge-cashier {
        background: #27ae60;
    }
</style>

<script>
    function showTambahUser() {
        document.getElementById('modalTambahUser').style.display = 'flex';
    }

    function showEditUser(id, name, email, role, phone, address, is_active) {
        document.getElementById('formEditUser').action = '<?= url('users/update/') ?>' + id;
        document.getElementById('edit_user_name').value = name;
        document.getElementById('edit_user_email').value = email;
        document.getElementById('edit_user_phone').value = phone;
        document.getElementById('edit_user_address').value = address;
        document.getElementById('edit_user_active').checked = is_active == 1;
        var roleSel = document.getElementById('edit_user_role');
        for (var i = 0; i < roleSel.options.length; i++) {
            roleSel.options[i].selected = (roleSel.options[i].value == role);
        }
        document.getElementById('modalEditUser').style.display = 'flex';
    }

    function hapusUser(id, nama) {
        document.getElementById('hapus_nama_user').textContent = nama;
        document.getElementById('hapus_link_user').href = '<?= url('users/delete/') ?>' + id;
        document.getElementById('modalHapusUser').style.display = 'flex';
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
$title = 'Data Users';
include APP_PATH . 'Views/layouts/app.php';
?>