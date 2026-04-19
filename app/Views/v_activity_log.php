<?php ob_start(); ?>

<div class="card">
    <!-- Header -->
    <div class="card-header">
        <span class="card-title">
            <i class="fas fa-history" style="color:var(--accent);margin-right:8px"></i>Log Aktivitas
        </span>
        <span style="font-size:12px;color:var(--text-light)">
            <i class="fas fa-info-circle"></i> Memantau semua pergerakan akun sistem
        </span>
    </div>

    <!-- Filter Form -->
    <div style="background:#f8fafc;border:1px solid var(--border);border-radius:var(--radius-sm);padding:16px;margin-bottom:20px">
        <form method="GET" style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end">
            <div style="flex:1;min-width:140px">
                <label style="display:block;font-size:12px;font-weight:600;color:var(--text-mid);margin-bottom:5px">Dari Tanggal</label>
                <input type="date" name="start_date" value="<?= $startDate ?>" class="form-control" style="height:38px">
            </div>
            <div style="flex:1;min-width:140px">
                <label style="display:block;font-size:12px;font-weight:600;color:var(--text-mid);margin-bottom:5px">Sampai Tanggal</label>
                <input type="date" name="end_date" value="<?= $endDate ?>" class="form-control" style="height:38px">
            </div>
            <div style="flex:1;min-width:140px">
                <label style="display:block;font-size:12px;font-weight:600;color:var(--text-mid);margin-bottom:5px">Modul</label>
                <select name="module" class="form-control" style="height:38px">
                    <option value="">Semua Modul</option>
                    <?php foreach (['auth', 'products', 'categories', 'suppliers', 'customers', 'users', 'pos', 'reports', 'receipt'] as $m): ?>
                        <option value="<?= $m ?>" <?= $module === $m ? 'selected' : '' ?>><?= ucfirst($m) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="display:flex;gap:8px;flex-shrink:0">
                <button type="submit" class="btn btn-primary" style="height:38px">
                    <i class="fas fa-filter"></i> Filter
                </button>
                <a href="<?= url('activity') ?>" class="btn btn-secondary" style="height:38px">
                    <i class="fas fa-redo"></i> Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Ringkasan per user -->
    <?php if (!empty($summary)): ?>
        <?php
        $userSummary = [];
        foreach ($summary as $s) {
            $key = $s['user_name'] . '|' . $s['user_role'];
            if (!isset($userSummary[$key])) {
                $userSummary[$key] = ['name' => $s['user_name'], 'role' => $s['user_role'], 'total' => 0, 'modules' => []];
            }
            $userSummary[$key]['total'] += $s['total'];
            $userSummary[$key]['modules'][] = $s['module'] . '(' . $s['total'] . ')';
        }
        $roleColors = ['admin' => '#ef4444', 'manager' => '#f59e0b', 'kasir' => '#10b981', 'cashier' => '#10b981'];
        ?>
        <div style="margin-bottom:20px">
            <div style="font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--text-light);margin-bottom:10px">
                <i class="fas fa-chart-pie"></i> Ringkasan Aktivitas
            </div>
            <div style="display:flex;flex-wrap:wrap;gap:10px">
                <?php foreach ($userSummary as $u): ?>
                    <div style="background:var(--white);border:1px solid var(--border);border-radius:var(--radius-sm);padding:12px 16px;min-width:170px;flex:1">
                        <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px">
                            <div style="width:28px;height:28px;border-radius:50%;background:<?= $roleColors[$u['role']] ?? '#94a3b8' ?>;display:flex;align-items:center;justify-content:center;color:white;font-size:11px;font-weight:700;flex-shrink:0">
                                <?= strtoupper(substr($u['name'], 0, 1)) ?>
                            </div>
                            <div>
                                <div style="font-size:13px;font-weight:600;color:var(--text-dark)"><?= htmlspecialchars($u['name']) ?></div>
                                <div style="font-size:10px;font-weight:700;text-transform:uppercase;color:<?= $roleColors[$u['role']] ?? '#94a3b8' ?>"><?= $u['role'] ?></div>
                            </div>
                        </div>
                        <div style="font-size:22px;font-weight:800;color:var(--accent)"><?= $u['total'] ?> <span style="font-size:12px;font-weight:400;color:var(--text-light)">aktivitas</span></div>
                        <div style="font-size:11px;color:var(--text-light);margin-top:2px"><?= implode(', ', $u['modules']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Tabel Log -->
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>User</th>
                    <th>Role</th>
                    <th>Aksi</th>
                    <th>Modul</th>
                    <th>Keterangan</th>
                    <th>IP</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($logs)): ?>
                    <tr>
                        <td colspan="7" style="text-align:center;padding:40px;color:var(--text-light)">
                            <i class="fas fa-inbox" style="font-size:28px;display:block;margin-bottom:8px"></i>
                            Tidak ada aktivitas ditemukan
                        </td>
                    </tr>
                <?php else: ?>
                    <?php
                    $actionColors = [
                        'login'   => ['bg' => '#d1fae5', 'color' => '#065f46'],
                        'logout'  => ['bg' => '#f1f5f9', 'color' => '#475569'],
                        'create'  => ['bg' => '#dbeafe', 'color' => '#1d4ed8'],
                        'update'  => ['bg' => '#fef3c7', 'color' => '#92400e'],
                        'delete'  => ['bg' => '#fee2e2', 'color' => '#991b1b'],
                    ];
                    ?>
                    <?php foreach ($logs as $l):
                        $action = $l['action'];
                        $ac = ['bg' => '#f1f5f9', 'color' => '#475569'];
                        foreach ($actionColors as $k => $v) {
                            if (strpos($action, $k) !== false) {
                                $ac = $v;
                                break;
                            }
                        }
                        $roleColor = ['admin' => '#ef4444', 'manager' => '#f59e0b', 'kasir' => '#10b981', 'cashier' => '#10b981'];
                        $rc = $roleColor[$l['user_role']] ?? '#94a3b8';
                    ?>
                        <tr>
                            <td style="font-size:12px;color:var(--text-light);white-space:nowrap">
                                <?= date('d/m/Y', strtotime($l['created_at'])) ?><br>
                                <span style="font-size:11px"><?= date('H:i:s', strtotime($l['created_at'])) ?></span>
                            </td>
                            <td>
                                <div style="display:flex;align-items:center;gap:7px">
                                    <div style="width:26px;height:26px;border-radius:50%;background:<?= $rc ?>;color:white;font-size:10px;font-weight:700;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                        <?= strtoupper(substr($l['user_name'], 0, 1)) ?>
                                    </div>
                                    <span style="font-size:13px;font-weight:600"><?= htmlspecialchars($l['user_name']) ?></span>
                                </div>
                            </td>
                            <td>
                                <span style="background:<?= $rc ?>1a;color:<?= $rc ?>;padding:2px 8px;border-radius:20px;font-size:11px;font-weight:700">
                                    <?= strtoupper($l['user_role']) ?>
                                </span>
                            </td>
                            <td>
                                <span style="background:<?= $ac['bg'] ?>;color:<?= $ac['color'] ?>;padding:3px 9px;border-radius:20px;font-size:11px;font-weight:700">
                                    <?= htmlspecialchars($action) ?>
                                </span>
                            </td>
                            <td>
                                <span style="background:#ede9fe;color:#7c3aed;padding:2px 8px;border-radius:20px;font-size:11px;font-weight:600">
                                    <?= htmlspecialchars($l['module']) ?>
                                </span>
                            </td>
                            <td style="font-size:12px;color:var(--text-mid);max-width:220px;white-space:normal">
                                <?= htmlspecialchars($l['description']) ?>
                            </td>
                            <td style="font-size:11px;color:var(--text-light)"><?= htmlspecialchars($l['ip_address'] ?? '-') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <p style="font-size:12px;color:var(--text-light);margin-top:10px">
        Menampilkan <strong><?= count($logs) ?></strong> aktivitas terbaru
    </p>
</div>

<?php $content = ob_get_clean();
$title = 'Log Aktivitas';
include APP_PATH . 'Views/layouts/app.php'; ?>