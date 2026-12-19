
<?php
$role = $_SESSION['user']['role'] ?? '';
$currentPage = $_GET['page'] ?? 'dashboard';
?>

<aside class="sidebar">

    <div class="sidebar-brand">
        <div class="sidebar-logo">🎮</div>
        <div class="sidebar-brand-text">
            <h3>RENTAL PS</h3>
            <span>Management System</span>
        </div>
    </div>

    <div class="sidebar-divider"></div>

    <div class="sidebar-section-title">
        MENU UTAMA
    </div>

    <nav class="sidebar-nav">
        <ul>

            <li>
                <a href="index.php?page=dashboard"
                   class="<?= $currentPage === 'dashboard' ? 'active' : '' ?>">
                    <span class="menu-icon">▦</span>
                    <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a href="index.php?page=pelanggan"
                   class="<?= $currentPage === 'pelanggan' ? 'active' : '' ?>">
                    <span class="menu-icon">♙</span>
                    <span>Data Pelanggan</span>
                </a>
            </li>

            <?php if ($role === 'admin'): ?>
            <li>
                <a href="index.php?page=ps"
                   class="<?= $currentPage === 'ps' ? 'active' : '' ?>">
                    <span class="menu-icon">🎮</span>
                    <span>Data PlayStation</span>
                </a>
            </li>
            <?php endif; ?>

            <li>
                <a href="index.php?page=transaksi"
                   class="<?= $currentPage === 'transaksi' ? 'active' : '' ?>">
                    <span class="menu-icon">▤</span>
                    <span>Transaksi Rental</span>
                </a>
            </li>

            <?php if ($role === 'admin'): ?>
            <li>
                <a href="index.php?page=laporan"
                   class="<?= $currentPage === 'laporan' ? 'active' : '' ?>">
                    <span class="menu-icon">▥</span>
                    <span>Laporan Keuangan</span>
                </a>
            </li>
            <?php endif; ?>

        </ul>
    </nav>

    <div class="sidebar-bottom">
        <div class="sidebar-divider"></div>

        <a href="index.php?page=logout" class="logout-link">
            <span class="menu-icon">⇥</span>
            <span>Logout</span>
        </a>

        <div class="sidebar-version">
            Rental PS System v1.0
        </div>
    </div>

</aside>
