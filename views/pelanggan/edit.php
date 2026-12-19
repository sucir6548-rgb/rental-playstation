
<?php
$pageTitle = 'Edit Pelanggan';

require_once __DIR__ . '/../layouts/header.php';
?>

<div class="content-container">

    <h2>Edit Pelanggan</h2>
    <p>Ubah informasi data pelanggan.</p>

    <?php if (!empty($error)): ?>
        <p class="error-message">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <?php if (!empty($pelanggan)): ?>

        <form action="index.php?page=pelanggan&action=update" method="POST">

            <input
                type="hidden"
                name="id_pelanggan"
                value="<?= (int) $pelanggan['id_pelanggan'] ?>"
            >

            <div class="form-group">
                <label for="nama">Nama Pelanggan</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="<?= htmlspecialchars($pelanggan['nama']) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="no_hp">Nomor HP</label>
                <input
                    type="text"
                    id="no_hp"
                    name="no_hp"
                    value="<?= htmlspecialchars($pelanggan['no_hp']) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea
                    id="alamat"
                    name="alamat"
                    required
                ><?= htmlspecialchars($pelanggan['alamat']) ?></textarea>
            </div>

            <button type="submit" class="btn-primary">
                Simpan Perubahan
            </button>

            <a href="index.php?page=pelanggan" class="btn-secondary">
                Kembali
            </a>

        </form>

    <?php else: ?>

        <p>Data pelanggan tidak ditemukan.</p>

        <a href="index.php?page=pelanggan">
            Kembali ke Data Pelanggan
        </a>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
