
<?php
$error = $error ?? null;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Rental PS</title>

    <link rel="stylesheet" href="public/css/style.css?v=20">
</head>

<body class="rental-login">

<div class="rental-login-wrapper">

    <!-- BAGIAN KIRI -->
    <section class="rental-login-left">

        <div class="rental-login-brand">
            <div class="rental-brand-icon">🎮</div>
            <div>
                <h2>RENTAL PS</h2>
                <p>Management System</p>
            </div>
        </div>

        <div class="rental-login-content">

            <div class="rental-login-tag">
                GAMING RENTAL MANAGEMENT
            </div>

            <h1>
                Rental PlayStation
                Lebih Mudah &
                <span>Modern.</span>
            </h1>

            <p class="rental-login-description">
                Sistem informasi rental PlayStation untuk membantu
                pengelolaan pelanggan, perangkat, transaksi,
                dan laporan keuangan secara praktis dan terintegrasi.
            </p>

            <div class="rental-login-features">

                <div>
                    <span>✓</span>
                    Manajemen Data Pelanggan
                </div>

                <div>
                    <span>✓</span>
                    Pengelolaan PlayStation
                </div>

                <div>
                    <span>✓</span>
                    Monitoring Transaksi Rental
                </div>

                <div>
                    <span>✓</span>
                    Laporan Keuangan
                </div>

            </div>

        </div>

        <div class="rental-login-footer">
            <span>© <?= date('Y') ?> Rental PS</span>
            <span>Gaming Management System</span>
        </div>

    </section>


    <!-- BAGIAN KANAN -->
    <section class="rental-login-right">

        <div class="rental-login-card">

            <div class="rental-login-icon">
                🔐
            </div>

            <div class="rental-login-heading">
                <h2>Selamat Datang!</h2>
                <p>Silakan masuk untuk mengakses sistem Rental PS.</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="rental-login-error">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form action="index.php?page=login" method="POST">

                <div class="rental-input-group">
                    <label for="username">Username</label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Masukkan username"
                        value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                        autocomplete="username"
                        required
                        autofocus
                    >
                </div>

                <div class="rental-input-group">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit" class="rental-login-submit">
                    <span>Masuk ke Dashboard</span>
                    <span>→</span>
                </button>

            </form>

            <div class="rental-login-security">
                <span>🔒</span>
                Akses sistem hanya untuk pengguna terdaftar.
            </div>

        </div>

    </section>

</div>

</body>
</html>
