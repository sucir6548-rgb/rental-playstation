
<?php
$pageTitle = 'Data PlayStation';

require_once __DIR__ . '/../layouts/header.php';
?>

<div class="content-container">

    <h2>Data PlayStation</h2>
    <p>Kelola data PlayStation pada sistem rental.</p>

    <div class="content-header">
        <a href="index.php?page=ps&action=create" class="btn-primary">
            + Tambah PlayStation
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode PS</th>
                <th>Tipe PS</th>
                <th>Tarif Per Jam</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($dataPs)): ?>

                <?php $no = 1; ?>

                <?php foreach ($dataPs as $row): ?>
                    <tr>

                        <td><?= $no++ ?></td>

                        <td>
                            <?= htmlspecialchars($row['kode_ps']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['tipe']) ?>
                        </td>

                        <td>
                            Rp<?= number_format(
                                (float) $row['tarif_per_jam'],
                                0,
                                ',',
                                '.'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['status']) ?>
                        </td>

                        <td>
                            <div class="action-buttons">

                                <!-- Tombol Edit -->
                                <a
                                    href="index.php?page=ps&action=edit&id=<?= (int) $row['id_ps'] ?>"
                                    class="btn-edit">
                                    Edit
                                </a>

                                <!-- Tombol Hapus -->
                                <form
                                    action="index.php?page=ps&action=delete"
                                    method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus data PlayStation ini?')">

                                    <input
                                        type="hidden"
                                        name="id_ps"
                                        value="<?= (int) $row['id_ps'] ?>">

                                    <button
                                        type="submit"
                                        class="btn-delete">
                                        Hapus
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>
                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="6">
                        Belum ada data PlayStation.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>
    </table>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
