<?php ob_start(); ?>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-tags"></i> Manajemen Promo & Diskon</h2>
        <?php if (in_array($_SESSION['user_role'], ['admin', 'manager'])): ?>
            <button onclick="document.getElementById('modalTambah').style.display='flex'" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Promo
            </button>
        <?php endif; ?>
    </div>

    <!-- Ringkasan -->
    <?php
    $totalPromo  = count($promos);
    $aktif       = count(array_filter($promos, fn($p) => $p['is_active']));
    $nonAktif    = $totalPromo - $aktif;
    ?>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px;margin-bottom:20px">
        <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:10px;padding:14px;text-align:center">
            <div style="font-size:22px;font-weight:700;color:#1d4ed8"><?= $totalPromo ?></div>
            <div style="font-size:11px;color:#3b82f6;margin-top:2px">Total Promo</div>
        </div>
        <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:14px;text-align:center">
            <div style="font-size:22px;font-weight:700;color:#15803d"><?= $aktif ?></div>
            <div style="font-size:11px;color:#16a34a;margin-top:2px">Aktif</div>
        </div>
        <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:10px;padding:14px;text-align:center">
            <div style="font-size:22px;font-weight:700;color:#dc2626"><?= $nonAktif ?></div>
            <div style="font-size:11px;color:#ef4444;margin-top:2px">Tidak Aktif</div>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Promo</th>
                    <th>Kode</th>
                    <th>Tipe</th>
                    <th>Nilai</th>
                    <th>Min. Order</th>
                    <th>Maks. Diskon</th>
                    <th>Berlaku</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($promos)): $no = 1;
                    foreach ($promos as $p): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td>
                            <strong><?= htmlspecialchars($p['name']) ?></strong>
                            <?php if ($p['description']): ?>
                                <div style="font-size:11px;color:#9ca3af"><?= htmlspecialchars($p['description']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($p['code']): ?>
                                <code style="background:#f1f5f9;padding:3px 8px;border-radius:5px;font-size:12px;font-weight:700;color:#1e40af"><?= htmlspecialchars($p['code']) ?></code>
                            <?php else: ?>
                                <span style="color:#d1d5db;font-size:12px">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($p['type'] === 'percent'): ?>
                                <span style="background:#fef3c7;color:#92400e;padding:3px 8px;border-radius:5px;font-size:11px;font-weight:600">Persen (%)</span>
                            <?php else: ?>
                                <span style="background:#ede9fe;color:#4c1d95;padding:3px 8px;border-radius:5px;font-size:11px;font-weight:600">Nominal (Rp)</span>
                            <?php endif; ?>
                        </td>
                        <td style="font-weight:700;color:#1d4ed8">
                            <?= $p['type'] === 'percent' ? $p['value'] . '%' : formatRupiah($p['value']) ?>
                        </td>
                        <td><?= $p['min_order'] > 0 ? formatRupiah($p['min_order']) : '—' ?></td>
                        <td><?= $p['max_discount'] ? formatRupiah($p['max_discount']) : '—' ?></td>
                        <td style="font-size:12px">
                            <?php
                            $sd = $p['start_date'] ? date('d/m/Y', strtotime($p['start_date'])) : '∞';
                            $ed = $p['end_date']   ? date('d/m/Y', strtotime($p['end_date']))   : '∞';
                            echo "$sd – $ed";
                            ?>
                        </td>
                        <td>
                            <a href="<?= url('promo/toggleActive/' . $p['id']) ?>"
                               style="display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:600;text-decoration:none;
                               background:<?= $p['is_active'] ? '#dcfce7' : '#fee2e2' ?>;
                               color:<?= $p['is_active'] ? '#15803d' : '#dc2626' ?>">
                                <i class="fas fa-<?= $p['is_active'] ? 'check-circle' : 'times-circle' ?>"></i>
                                <?= $p['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                            </a>
                        </td>
                        <td>
                            <?php if (in_array($_SESSION['user_role'], ['admin', 'manager'])): ?>
                                <button onclick="showEdit(<?= htmlspecialchars(json_encode($p)) ?>)" class="btn btn-sm btn-warning" title="Edit"><i class="fas fa-edit"></i></button>
                                <a href="<?= url('promo/delete/' . $p['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus promo ini?')" title="Hapus"><i class="fas fa-trash"></i></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach;
                else: ?>
                    <tr>
                        <td colspan="10" style="text-align:center;padding:40px;color:#9ca3af">
                            <i class="fas fa-tags" style="font-size:36px;display:block;margin-bottom:10px"></i>
                            Belum ada promo. Tambahkan promo pertama Anda!
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL TAMBAH -->
<div id="modalTambah" class="modal-overlay" style="display:none">
    <div class="modal-box" style="width:560px;max-width:96%">
        <div class="modal-header">
            <h3><i class="fas fa-plus-circle"></i> Tambah Promo</h3>
            <button onclick="document.getElementById('modalTambah').style.display='none'" class="modal-close">&times;</button>
        </div>
        <form method="POST" action="<?= url('promo/store') ?>">
            <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
            <div class="modal-body">
                <div style="display:flex;gap:14px">
                    <div class="form-group" style="flex:2">
                        <label>Nama Promo <span style="color:red">*</span></label>
                        <input type="text" name="name" class="form-control" required placeholder="Contoh: Promo Lebaran 10%">
                    </div>
                    <div class="form-group" style="flex:1">
                        <label>Kode Promo</label>
                        <input type="text" name="code" class="form-control" placeholder="LEBARAN10" style="text-transform:uppercase">
                        <small style="color:#9ca3af;font-size:11px">Kosongkan jika tanpa kode</small>
                    </div>
                </div>
                <div style="display:flex;gap:14px">
                    <div class="form-group" style="flex:1">
                        <label>Tipe Diskon <span style="color:red">*</span></label>
                        <select name="type" class="form-control" id="addType" onchange="updateValueLabel('add')">
                            <option value="percent">Persen (%)</option>
                            <option value="fixed">Nominal (Rp)</option>
                        </select>
                    </div>
                    <div class="form-group" style="flex:1">
                        <label id="addValueLabel">Nilai Diskon (%) <span style="color:red">*</span></label>
                        <input type="number" name="value" class="form-control" required min="0" step="0.01" placeholder="10">
                    </div>
                </div>
                <div style="display:flex;gap:14px">
                    <div class="form-group" style="flex:1">
                        <label>Min. Order (Rp)</label>
                        <input type="number" name="min_order" class="form-control" min="0" value="0">
                    </div>
                    <div class="form-group" style="flex:1">
                        <label>Maks. Diskon (Rp)</label>
                        <input type="number" name="max_discount" class="form-control" min="0" value="0">
                        <small style="color:#9ca3af;font-size:11px">0 = tidak dibatasi</small>
                    </div>
                </div>
                <div style="display:flex;gap:14px">
                    <div class="form-group" style="flex:1">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="start_date" class="form-control">
                    </div>
                    <div class="form-group" style="flex:1">
                        <label>Tanggal Berakhir</label>
                        <input type="date" name="end_date" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Keterangan promo..."></textarea>
                </div>
                <div class="form-group">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                        <input type="checkbox" name="is_active" value="1" checked style="width:16px;height:16px">
                        <span>Aktifkan promo ini</span>
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Simpan</button>
                <button type="button" onclick="document.getElementById('modalTambah').style.display='none'" class="btn btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT -->
<div id="modalEdit" class="modal-overlay" style="display:none">
    <div class="modal-box" style="width:560px;max-width:96%">
        <div class="modal-header" style="background:#e67e22">
            <h3><i class="fas fa-edit"></i> Edit Promo</h3>
            <button onclick="document.getElementById('modalEdit').style.display='none'" class="modal-close">&times;</button>
        </div>
        <form id="formEdit" method="POST">
            <input type="hidden" name="csrf_token" value="<?= csrf() ?>">
            <div class="modal-body">
                <div style="display:flex;gap:14px">
                    <div class="form-group" style="flex:2">
                        <label>Nama Promo <span style="color:red">*</span></label>
                        <input type="text" id="eName" name="name" class="form-control" required>
                    </div>
                    <div class="form-group" style="flex:1">
                        <label>Kode Promo</label>
                        <input type="text" id="eCode" name="code" class="form-control" style="text-transform:uppercase">
                    </div>
                </div>
                <div style="display:flex;gap:14px">
                    <div class="form-group" style="flex:1">
                        <label>Tipe Diskon</label>
                        <select name="type" id="eType" class="form-control" onchange="updateValueLabel('e')">
                            <option value="percent">Persen (%)</option>
                            <option value="fixed">Nominal (Rp)</option>
                        </select>
                    </div>
                    <div class="form-group" style="flex:1">
                        <label id="eValueLabel">Nilai Diskon</label>
                        <input type="number" id="eValue" name="value" class="form-control" required min="0" step="0.01">
                    </div>
                </div>
                <div style="display:flex;gap:14px">
                    <div class="form-group" style="flex:1">
                        <label>Min. Order (Rp)</label>
                        <input type="number" id="eMinOrder" name="min_order" class="form-control" min="0">
                    </div>
                    <div class="form-group" style="flex:1">
                        <label>Maks. Diskon (Rp)</label>
                        <input type="number" id="eMaxDisc" name="max_discount" class="form-control" min="0">
                    </div>
                </div>
                <div style="display:flex;gap:14px">
                    <div class="form-group" style="flex:1">
                        <label>Tanggal Mulai</label>
                        <input type="date" id="eStartDate" name="start_date" class="form-control">
                    </div>
                    <div class="form-group" style="flex:1">
                        <label>Tanggal Berakhir</label>
                        <input type="date" id="eEndDate" name="end_date" class="form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea id="eDesc" name="description" class="form-control" rows="2"></textarea>
                </div>
                <div class="form-group">
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
                        <input type="checkbox" id="eActive" name="is_active" value="1" style="width:16px;height:16px">
                        <span>Aktifkan promo ini</span>
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Update</button>
                <button type="button" onclick="document.getElementById('modalEdit').style.display='none'" class="btn btn-secondary">Batal</button>
            </div>
        </form>
    </div>
</div>

<style>
    .modal-overlay{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.55);z-index:1000;display:flex;align-items:center;justify-content:center}
    .modal-box{background:#fff;border-radius:12px;box-shadow:0 10px 40px rgba(0,0,0,.2);overflow:hidden;max-height:92vh;display:flex;flex-direction:column}
    .modal-header{background:#3b5bdb;color:#fff;padding:14px 20px;display:flex;justify-content:space-between;align-items:center}
    .modal-header h3{margin:0;font-size:15px}
    .modal-close{background:none;border:none;color:#fff;font-size:22px;cursor:pointer}
    .modal-body{padding:18px;overflow-y:auto}
    .modal-footer{padding:14px 18px;border-top:1px solid #eee;display:flex;gap:10px;justify-content:flex-end}
    .form-group{margin-bottom:14px}
</style>

<script>
    function updateValueLabel(prefix) {
        const type = document.getElementById(prefix === 'add' ? 'addType' : 'eType').value;
        const label = document.getElementById(prefix === 'add' ? 'addValueLabel' : 'eValueLabel');
        label.textContent = type === 'percent' ? 'Nilai Diskon (%) *' : 'Nilai Diskon (Rp) *';
    }

    function showEdit(p) {
        document.getElementById('formEdit').action = '<?= url('promo/update/') ?>' + p.id;
        document.getElementById('eName').value      = p.name;
        document.getElementById('eCode').value      = p.code || '';
        document.getElementById('eType').value      = p.type;
        document.getElementById('eValue').value     = p.value;
        document.getElementById('eMinOrder').value  = p.min_order;
        document.getElementById('eMaxDisc').value   = p.max_discount || 0;
        document.getElementById('eStartDate').value = p.start_date || '';
        document.getElementById('eEndDate').value   = p.end_date || '';
        document.getElementById('eDesc').value      = p.description || '';
        document.getElementById('eActive').checked  = p.is_active == 1;
        updateValueLabel('e');
        document.getElementById('modalEdit').style.display = 'flex';
    }

    document.querySelectorAll('.modal-overlay').forEach(function(el) {
        el.addEventListener('click', function(e) { if (e.target === el) el.style.display = 'none'; });
    });
</script>

<?php $content = ob_get_clean(); $title = 'Promo & Diskon'; include APP_PATH . 'Views/layouts/app.php'; ?>
