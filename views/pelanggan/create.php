
<?php
$pageTitle = 'Tambah Pelanggan';

require_once __DIR__ . '/../layouts/header.php';
?>

<div class="content-container">

    <h2>Tambah Pelanggan</h2>
    <p>Masukkan data pelanggan baru.</p>

    <?php if (!empty($error)): ?>
        <p class="error-message">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form action="index.php?page=pelanggan&action=store" method="POST">

        <div class="form-group">
            <label for="nama">Nama Pelanggan</label>
            <input
                type="text"
                id="nama"
                name="nama"
                placeholder="Masukkan nama pelanggan"
                value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="no_hp">Nomor HP</label>
            <input
                type="text"
                id="no_hp"
                name="no_hp"
                placeholder="Masukkan nomor HP"
                value="<?= htmlspecialchars($_POST['no_hp'] ?? '') ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea
                id="alamat"
                name="alamat"
                placeholder="Masukkan alamat pelanggan"
                required
            ><?= htmlspecialchars($_POST['alamat'] ?? '') ?></textarea>
        </div>

        <button type="submit" class="btn-primary">
            Simpan
        </button>

        <a href="index.php?page=pelanggan" class="btn-secondary">
            Kembali
        </a>

    </form>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
