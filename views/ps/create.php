
<?php
$pageTitle = 'Tambah PlayStation';

require_once __DIR__ . '/../layouts/header.php';

$tipeDipilih = $_POST['tipe'] ?? '';
$statusDipilih = $_POST['status'] ?? 'tersedia';
?>

<div class="content-container">

    <h2>Tambah PlayStation</h2>
    <p>Masukkan data PlayStation baru.</p>

    <?php if (!empty($error)): ?>
        <p class="error-message">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form action="index.php?page=ps&action=store" method="POST">

        <div class="form-group">
            <label for="kode_ps">Kode PlayStation</label>
            <input
                type="text"
                id="kode_ps"
                name="kode_ps"
                placeholder="Contoh: PS001"
                value="<?= htmlspecialchars($_POST['kode_ps'] ?? '') ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="tipe">Tipe PlayStation</label>
            <select id="tipe" name="tipe" required>
                <option value="">-- Pilih Tipe PS --</option>
                <option value="PS3" <?= $tipeDipilih === 'PS3' ? 'selected' : '' ?>>PS3</option>
                <option value="PS4" <?= $tipeDipilih === 'PS4' ? 'selected' : '' ?>>PS4</option>
                <option value="PS5" <?= $tipeDipilih === 'PS5' ? 'selected' : '' ?>>PS5</option>
            </select>
        </div>

        <div class="form-group">
            <label for="tarif_per_jam">Tarif Per Jam</label>
            <input
                type="number"
                id="tarif_per_jam"
                name="tarif_per_jam"
                placeholder="Masukkan tarif per jam"
                min="0"
                step="0.01"
                value="<?= htmlspecialchars($_POST['tarif_per_jam'] ?? '') ?>"
                required
            >
        </div>

        <div class="form-group">
            <label for="status">Status PlayStation</label>
            <select id="status" name="status" required>
                <option value="tersedia" <?= $statusDipilih === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
                <option value="dipakai" <?= $statusDipilih === 'dipakai' ? 'selected' : '' ?>>Dipakai</option>
                <option value="servis" <?= $statusDipilih === 'servis' ? 'selected' : '' ?>>Servis</option>
            </select>
        </div>

        <button type="submit" class="btn-primary">
            Simpan
        </button>

        <a href="index.php?page=ps" class="btn-secondary">
            Kembali
        </a>

    </form>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
