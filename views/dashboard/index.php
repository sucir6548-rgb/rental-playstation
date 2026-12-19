
<?php
$pageTitle = 'Dashboard';

require_once __DIR__ . '/../layouts/header.php';

$totalPelanggan = $totalPelanggan ?? 0;
$totalPs = $totalPs ?? 0;
$totalTransaksi = $totalTransaksi ?? 0;
$totalPendapatan = $totalPendapatan ?? 0;
?>

<div class="dashboard-container">

    <!-- Judul Dashboard -->
    <div class="dashboard-welcome">
        <div>
            <h2>Dashboard</h2>
            <p>Selamat datang di Sistem Informasi Rental PlayStation.</p>
        </div>

        <div class="dashboard-date">
            <span>📅</span>
            <?= date('d F Y') ?>
        </div>
    </div>

    <!-- Statistik -->
    <div class="dashboard-cards">

        <div class="dashboard-stat-card pelanggan">
            <div class="stat-icon">👥</div>
            <div class="stat-info">
                <p>Total Pelanggan</p>
                <h3><?= number_format((int) $totalPelanggan) ?></h3>
                <span>Data pelanggan terdaftar</span>
            </div>
        </div>

        <div class="dashboard-stat-card playstation">
            <div class="stat-icon">🎮</div>
            <div class="stat-info">
                <p>Total PlayStation</p>
                <h3><?= number_format((int) $totalPs) ?></h3>
                <span>Unit PlayStation terdaftar</span>
            </div>
        </div>

        <div class="dashboard-stat-card transaksi">
            <div class="stat-icon">🧾</div>
            <div class="stat-info">
                <p>Total Transaksi</p>
                <h3><?= number_format((int) $totalTransaksi) ?></h3>
                <span>Total transaksi tercatat</span>
            </div>
        </div>

        <div class="dashboard-stat-card pendapatan">
            <div class="stat-icon">💰</div>
            <div class="stat-info">
                <p>Total Pendapatan</p>
                <h3>Rp <?= number_format((float) $totalPendapatan, 0, ',', '.') ?></h3>
                <span>Akumulasi pendapatan</span>
            </div>
        </div>

    </div>

    <!-- Menu Akses Cepat -->
    <div class="dashboard-section">
        <div class="section-heading">
            <div>
                <h3>Akses Cepat</h3>
                <p>Pilih menu untuk mengelola sistem rental.</p>
            </div>
        </div>

        <div class="quick-access-grid">

            <a href="index.php?page=pelanggan&action=index" class="quick-access-card">
                <span class="quick-icon">👥</span>
                <div>
                    <h4>Data Pelanggan</h4>
                    <p>Kelola data pelanggan</p>
                </div>
                <span class="quick-arrow">→</span>
            </a>

            <a href="index.php?page=ps&action=index" class="quick-access-card">
                <span class="quick-icon">🎮</span>
                <div>
                    <h4>Data PlayStation</h4>
                    <p>Kelola unit PlayStation</p>
                </div>
                <span class="quick-arrow">→</span>
            </a>

            <a href="index.php?page=transaksi&action=index" class="quick-access-card">
                <span class="quick-icon">🧾</span>
                <div>
                    <h4>Transaksi</h4>
                    <p>Kelola transaksi rental</p>
                </div>
                <span class="quick-arrow">→</span>
            </a>

            <a href="index.php?page=laporan&action=index" class="quick-access-card">
                <span class="quick-icon">📊</span>
                <div>
                    <h4>Laporan</h4>
                    <p>Lihat laporan rental</p>
                </div>
                <span class="quick-arrow">→</span>
            </a>

        </div>
    </div>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
