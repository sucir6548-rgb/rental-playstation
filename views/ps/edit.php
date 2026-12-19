
<?php
$pageTitle = 'Edit PlayStation';

require_once __DIR__ . '/../layouts/header.php';
?>

<div class="content-container">

    <h2>Edit PlayStation</h2>
    <p>Ubah informasi data PlayStation.</p>

    <?php if (!empty($error)): ?>
        <p class="error-message">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <?php if (!empty($ps)): ?>

        <form action="index.php?page=ps&action=update" method="POST">

            <input
                type="hidden"
                name="id_ps"
                value="<?= (int) $ps['id_ps'] ?>"
            >

            <div class="form-group">
                <label for="kode_ps">Kode PlayStation</label>
                <input
                    type="text"
                    id="kode_ps"
                    name="kode_ps"
                    value="<?= htmlspecialchars($ps['kode_ps']) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="tipe">Tipe PlayStation</label>
                <select id="tipe" name="tipe" required>
                    <option value="PS3" <?= $ps['tipe'] === 'PS3' ? 'selected' : '' ?>>
                        PS3
                    </option>

                    <option value="PS4" <?= $ps['tipe'] === 'PS4' ? 'selected' : '' ?>>
                        PS4
                    </option>

                    <option value="PS5" <?= $ps['tipe'] === 'PS5' ? 'selected' : '' ?>>
                        PS5
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label for="tarif_per_jam">Tarif Per Jam</label>
                <input
                    type="number"
                    id="tarif_per_jam"
                    name="tarif_per_jam"
                    min="0"
                    step="0.01"
                    value="<?= htmlspecialchars((string) $ps['tarif_per_jam']) ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="status">Status PlayStation</label>
                <select id="status" name="status" required>

                    <option value="tersedia"
                        <?= $ps['status'] === 'tersedia' ? 'selected' : '' ?>>
                        Tersedia
                    </option>

                    <option value="dipakai"
                        <?= $ps['status'] === 'dipakai' ? 'selected' : '' ?>>
                        Dipakai
                    </option>

                    <option value="servis"
                        <?= $ps['status'] === 'servis' ? 'selected' : '' ?>>
                        Servis
                    </option>

                </select>
            </div>

            <button type="submit" class="btn-primary">
                Simpan Perubahan
            </button>

            <a href="index.php?page=ps" class="btn-secondary">
                Kembali
            </a>

        </form>

    <?php else: ?>

        <p>Data PlayStation tidak ditemukan.</p>

        <a href="index.php?page=ps">
            Kembali ke Data PlayStation
        </a>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
