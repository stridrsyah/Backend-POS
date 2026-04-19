<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'POS System') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <!-- jQuery di head agar tersedia untuk semua halaman termasuk POS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Anti-flash sidebar: terapkan state sebelum render -->
    <script>
        if (localStorage.getItem('pos_sidebar_hidden') === '1' && window.innerWidth > 768) {
            document.documentElement.style.setProperty('--sidebar-init', 'none');
        }
    </script>
    <style>
        /* MOBILE: sidebar overlay FULL SCREEN — menutupi topbar juga */
        @media (max-width: 768px) {
            #sidebar {
                transform: translateX(-100%) !important;
                position: fixed !important;
                z-index: 1300 !important; /* Di atas topbar (1200) */
                width: 270px !important;
                top: 0 !important; /* Mulai dari paling atas */
                height: 100vh !important;
                height: 100dvh !important;
            }
            #sidebar.mobile-open {
                transform: translateX(0) !important;
            }
            #mainContent {
                margin-left: 0 !important;
            }
            /* Topbar tetap sticky seperti biasa */
            .topbar {
                position: sticky !important;
                z-index: 1200 !important;
            }
            /* Overlay juga full screen dari atas */
            .sidebar-overlay {
                top: 0 !important;
                z-index: 1250 !important; /* Di bawah sidebar tapi di atas topbar */
            }
        }
    </style>
</head>

<body>
    <?php
    $role = $_SESSION['user_role'] ?? '';
    $currentUrl  = isset($_GET['url']) ? trim($_GET['url'], '/') : '';
    $urlParts    = explode('/', $currentUrl);
    $currentPage = $urlParts[0] ?? '';
    function isActive(string $page, string $current): string
    {
        return $current === $page ? 'active' : '';
    }
    // Helper for sub-page detection
    $sub           = $urlParts[1] ?? '';
    $isTopProducts = ($currentPage === 'reports' && $sub === 'top_products');
    $isProfit      = ($currentPage === 'reports' && $sub === 'profit');
    $isReports     = ($currentPage === 'reports' && !$isTopProducts && !$isProfit);
    ?>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>
    <aside class="sidebar" id="sidebar">
        <a href="<?= url($role === 'kasir' || $role === 'cashier' ? 'pos' : 'dashboard') ?>" class="sidebar-logo">
            <div class="sidebar-logo-icon"><i class="fas fa-cash-register"></i></div>
            <span class="sidebar-logo-text">PAY<span>POS</span></span>
        </a>
        <nav class="sidebar-nav">
            <?php if (in_array($role, ['admin', 'manager'])): ?>
                <div class="nav-section">Utama</div>
                <a href="<?= url('dashboard') ?>" class="<?= isActive('dashboard', $currentPage) ?>">
                    <span class="nav-icon"><i class="fas fa-chart-pie"></i></span>
                    <span class="nav-label">Dashboard</span>
                    <span class="nav-tooltip">Dashboard</span>
                </a>
            <?php endif; ?>
            <a href="<?= url('pos') ?>" class="<?= isActive('pos', $currentPage) ?>">
                <span class="nav-icon"><i class="fas fa-cash-register"></i></span>
                <span class="nav-label">Kasir / POS</span>
                <span class="nav-tooltip">Kasir / POS</span>
            </a>
            <a href="<?= url('shift') ?>" class="<?= isActive('shift', $currentPage) ?>">
                <span class="nav-icon"><i class="fas fa-clock"></i></span>
                <span class="nav-label">Ringkasan Shift</span>
                <span class="nav-tooltip">Shift</span>
            </a>
            <?php if (in_array($role, ['admin', 'manager'])): ?>
                <div class="nav-section">Inventori</div>
                <a href="<?= url('products') ?>" class="<?= isActive('products', $currentPage) ?>">
                    <span class="nav-icon"><i class="fas fa-box-open"></i></span>
                    <span class="nav-label">Produk</span>
                    <span class="nav-tooltip">Produk</span>
                </a>
                <a href="<?= url('categories') ?>" class="<?= isActive('categories', $currentPage) ?>">
                    <span class="nav-icon"><i class="fas fa-tags"></i></span>
                    <span class="nav-label">Kategori</span>
                    <span class="nav-tooltip">Kategori</span>
                </a>
                <a href="<?= url('suppliers') ?>" class="<?= isActive('suppliers', $currentPage) ?>">
                    <span class="nav-icon"><i class="fas fa-truck"></i></span>
                    <span class="nav-label">Supplier</span>
                    <span class="nav-tooltip">Supplier</span>
                </a>
                <a href="<?= url('stockin') ?>" class="<?= isActive('stockin', $currentPage) ?>">
                    <span class="nav-icon"><i class="fas fa-boxes"></i></span>
                    <span class="nav-label">Stok Masuk</span>
                    <span class="nav-tooltip">Stok Masuk</span>
                </a>
                <div class="nav-section">Penjualan</div>
                <a href="<?= url('customers') ?>" class="<?= isActive('customers', $currentPage) ?>">
                    <span class="nav-icon"><i class="fas fa-users"></i></span>
                    <span class="nav-label">Customer</span>
                    <span class="nav-tooltip">Customer</span>
                </a>
                <a href="<?= url('transactions') ?>" class="<?= isActive('transactions', $currentPage) ?>">
                    <span class="nav-icon"><i class="fas fa-receipt"></i></span>
                    <span class="nav-label">Transaksi</span>
                    <span class="nav-tooltip">Transaksi</span>
                </a>
                <a href="<?= url('promo') ?>" class="<?= isActive('promo', $currentPage) ?>">
                    <span class="nav-icon"><i class="fas fa-tags"></i></span>
                    <span class="nav-label">Promo & Diskon</span>
                    <span class="nav-tooltip">Promo</span>
                </a>
            <?php endif; ?>
            <?php if ($role === 'manager'): ?>
                <div class="nav-section">Manajer</div>
                <a href="<?= url('reports') ?>" class="<?= $isReports ? 'active' : '' ?>">
                    <span class="nav-icon"><i class="fas fa-chart-bar"></i></span>
                    <span class="nav-label">Laporan Penjualan</span>
                    <span class="nav-tooltip">Laporan</span>
                </a>
                <a href="<?= url('reports/profit') ?>" class="<?= $isProfit ? 'active' : '' ?>">
                    <span class="nav-icon"><i class="fas fa-chart-line"></i></span>
                    <span class="nav-label">Laba / Rugi</span>
                    <span class="nav-tooltip">Laba/Rugi</span>
                </a>
                <a href="<?= url('reports/top_products') ?>" class="<?= $isTopProducts ? 'active' : '' ?>">
                    <span class="nav-icon"><i class="fas fa-trophy"></i></span>
                    <span class="nav-label">Produk Terlaris</span>
                    <span class="nav-tooltip">Produk Terlaris</span>
                </a>
                <a href="<?= url('analytics') ?>" class="<?= isActive('analytics', $currentPage) ?>">
                    <span class="nav-icon"><i class="fas fa-chart-pie"></i></span>
                    <span class="nav-label">Analytics & Insight</span>
                    <span class="nav-tooltip">Analytics</span>
                </a>
                <a href="<?= url('receipt') ?>" class="<?= isActive('receipt', $currentPage) ?>">
                    <span class="nav-icon"><i class="fas fa-file-invoice"></i></span>
                    <span class="nav-label">Format Struk</span>
                    <span class="nav-tooltip">Format Struk</span>
                </a>
                <a href="<?= url('activity') ?>" class="<?= isActive('activity', $currentPage) ?>">
                    <span class="nav-icon"><i class="fas fa-history"></i></span>
                    <span class="nav-label">Log Aktivitas</span>
                    <span class="nav-tooltip">Log Aktivitas</span>
                </a>
            <?php endif; ?>
            <?php if (in_array($role, ['admin', 'manager'])): ?>
                <div class="nav-section"><?= $role === 'admin' ? 'Admin' : 'Manajemen' ?></div>
                <?php if ($role === 'admin'): ?>
                <a href="<?= url('reports') ?>" class="<?= $isReports ? 'active' : '' ?>">
                    <span class="nav-icon"><i class="fas fa-chart-bar"></i></span>
                    <span class="nav-label">Laporan Penjualan</span>
                    <span class="nav-tooltip">Laporan</span>
                </a>
                <a href="<?= url('reports/profit') ?>" class="<?= $isProfit ? 'active' : '' ?>">
                    <span class="nav-icon"><i class="fas fa-chart-line"></i></span>
                    <span class="nav-label">Laba / Rugi</span>
                    <span class="nav-tooltip">Laba/Rugi</span>
                </a>
                <a href="<?= url('reports/top_products') ?>" class="<?= $isTopProducts ? 'active' : '' ?>">
                    <span class="nav-icon"><i class="fas fa-trophy"></i></span>
                    <span class="nav-label">Produk Terlaris</span>
                    <span class="nav-tooltip">Produk Terlaris</span>
                </a>
                <a href="<?= url('analytics') ?>" class="<?= isActive('analytics', $currentPage) ?>">
                    <span class="nav-icon"><i class="fas fa-chart-pie"></i></span>
                    <span class="nav-label">Analytics & Insight</span>
                    <span class="nav-tooltip">Analytics</span>
                </a>
                <?php endif; ?>
                <a href="<?= url('users') ?>" class="<?= isActive('users', $currentPage) ?>">
                    <span class="nav-icon"><i class="fas fa-user-shield"></i></span>
                    <span class="nav-label">Manajemen User</span>
                    <span class="nav-tooltip">Users</span>
                </a>
                <?php if ($role === 'admin'): ?>
                <a href="<?= url('settings') ?>" class="<?= isActive('settings', $currentPage) ?>">
                    <span class="nav-icon"><i class="fas fa-sliders-h"></i></span>
                    <span class="nav-label">Pengaturan</span>
                    <span class="nav-tooltip">Settings</span>
                </a>
                <?php endif; ?>
            <?php endif; ?>
        </nav>
        <div class="sidebar-footer">
            <a href="<?= url('auth/logout') ?>">
                <span class="nav-icon"><i class="fas fa-sign-out-alt"></i></span>
                <span class="nav-label">Keluar</span>
            </a>
        </div>
    </aside>
    <div class="main-content" id="mainContent">
        <header class="topbar">
            <div class="topbar-left">
                <button class="sidebar-toggle" id="sidebarToggle" onclick="toggleSidebar()" title="Toggle Sidebar">
                    <i class="fas fa-bars" id="toggleIcon"></i>
                </button>
                <h1 class="topbar-title"><?= htmlspecialchars($title ?? 'Dashboard') ?></h1>
            </div>
            <div class="topbar-right">
                <?php if (in_array($role, ['admin', 'manager'])): ?>
                <?php
                // Hitung stok menipis untuk bell notifikasi
                require_once APP_PATH . 'Models/Product.php';
                $notifModel   = new Product();
                $lowStockItems = $notifModel->getLowStock();
                $lowCount      = count($lowStockItems);
                ?>
                <div class="notif-bell" id="notifBell" onclick="toggleNotif(event)">
                    <i class="fas fa-bell"></i>
                    <?php if ($lowCount > 0): ?>
                        <span class="notif-badge"><?= $lowCount ?></span>
                    <?php endif; ?>
                    <!-- Dropdown -->
                    <div class="notif-dropdown" id="notifDropdown">
                        <div class="notif-header">
                            <strong><i class="fas fa-exclamation-triangle" style="color:#f59e0b"></i> Stok Menipis</strong>
                            <a href="<?= url('reports/stock') ?>" style="font-size:11px;color:#3b82f6">Lihat semua</a>
                        </div>
                        <?php if ($lowCount > 0): ?>
                            <div class="notif-list">
                                <?php foreach (array_slice($lowStockItems, 0, 6) as $item): ?>
                                <div class="notif-item">
                                    <span class="notif-dot" style="background:<?= $item['stock'] == 0 ? '#dc2626' : '#f59e0b' ?>"></span>
                                    <div>
                                        <div style="font-size:12px;font-weight:600;color:#0f172a"><?= htmlspecialchars($item['name']) ?></div>
                                        <div style="font-size:11px;color:#64748b">Stok: <strong style="color:<?= $item['stock'] == 0 ? '#dc2626' : '#d97706' ?>"><?= $item['stock'] ?></strong> / Min: <?= $item['min_stock'] ?> <?= $item['unit'] ?></div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                                <?php if ($lowCount > 6): ?>
                                    <div style="text-align:center;padding:8px;font-size:11px;color:#64748b">+<?= $lowCount - 6 ?> produk lainnya</div>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div style="padding:20px;text-align:center;color:#94a3b8;font-size:12px">
                                <i class="fas fa-check-circle" style="color:#22c55e;font-size:24px;display:block;margin-bottom:8px"></i>
                                Semua stok aman!
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
                <div class="user-pill role-<?= $role ?>">
                    <div class="user-avatar"><?= strtoupper(substr($_SESSION['user_name'] ?? 'U', 0, 1)) ?></div>
                    <div class="user-pill-info">
                        <span class="user-pill-name"><?= htmlspecialchars($_SESSION['user_name'] ?? '') ?></span>
                        <span class="user-pill-role"><?= strtoupper($role) ?></span>
                    </div>
                </div>
            </div>
        </header>
        <?php $flash = getFlashMessage();
        if ($flash): ?>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    <?php if ($flash['type'] === 'success'): ?>showSuccess('<?= addslashes($flash['message']) ?>');
                    <?php elseif ($flash['type'] === 'error'): ?>showError('<?= addslashes($flash['message']) ?>');
                    <?php elseif ($flash['type'] === 'warning'): ?>showWarning('<?= addslashes($flash['message']) ?>');
                    <?php else: ?>showInfo('<?= addslashes($flash['message']) ?>');
                <?php endif; ?>
                });
            </script>
        <?php endif; ?>
        <div class="page-body"><?= $content ?></div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script src="<?= asset('js/main.js') ?>"></script>
    <script>
        const SIDEBAR_KEY = 'pos_sidebar_hidden';
        const isMobile = () => window.innerWidth <= 768;

        // Init state SEGERA — sebelum browser paint
        (function () {
            if (!isMobile()) {
                // Desktop: pulihkan state hidden dari localStorage
                if (localStorage.getItem(SIDEBAR_KEY) === '1') {
                    document.body.classList.add('sidebar-hidden');
                    const icon = document.getElementById('toggleIcon');
                    if (icon) icon.className = 'fas fa-bars-staggered';
                }
            }
        })();

        function toggleSidebar() {
            if (isMobile()) {
                // ── MOBILE: overlay ──
                const sidebar  = document.getElementById('sidebar');
                const overlay  = document.getElementById('sidebarOverlay');
                const isOpen   = sidebar.classList.toggle('mobile-open');
                overlay.classList.toggle('active', isOpen);
                document.body.style.overflow = isOpen ? 'hidden' : '';
            } else {
                // ── DESKTOP: sembunyikan / tampilkan sidebar ──
                const isHidden = document.body.classList.toggle('sidebar-hidden');
                localStorage.setItem(SIDEBAR_KEY, isHidden ? '1' : '0');
                const icon = document.getElementById('toggleIcon');
                icon.className = isHidden ? 'fas fa-bars-staggered' : 'fas fa-bars';
            }
        }

        function closeSidebar() {
            document.getElementById('sidebar').classList.remove('mobile-open');
            document.getElementById('sidebarOverlay').classList.remove('active');
            document.body.style.overflow = '';
        }

        // Resize: bersihkan state mobile saat kembali ke desktop
        window.addEventListener('resize', function () {
            if (!isMobile()) {
                closeSidebar();
            }
        });

        // Tutup sidebar saat klik link di mobile
        document.querySelectorAll('.sidebar-nav a, .sidebar-footer a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (isMobile()) closeSidebar();
            });
        });

        // ── NOTIFIKASI BELL ──
        function toggleNotif(e) {
            e.stopPropagation();
            const dd = document.getElementById('notifDropdown');
            if (dd) dd.classList.toggle('open');
        }
        document.addEventListener('click', function () {
            const dd = document.getElementById('notifDropdown');
            if (dd) dd.classList.remove('open');
        });
    </script>
</body>

</html>