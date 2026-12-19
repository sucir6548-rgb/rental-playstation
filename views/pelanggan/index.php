
<?php
$pageTitle = 'Data Pelanggan';

require_once __DIR__ . '/../layouts/header.php';
?>

<div class="content-container">

    <h2>Data Pelanggan</h2>
    <p>Kelola data pelanggan rental PlayStation.</p>

    <div class="content-header">
        <a href="index.php?page=pelanggan&action=create" class="btn-primary">
            + Tambah Pelanggan
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pelanggan</th>
                <th>No. HP</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($dataPelanggan)): ?>

                <?php $no = 1; ?>

                <?php foreach ($dataPelanggan as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>

                        <td>
                            <?= htmlspecialchars($row['nama']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['no_hp']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['alamat']) ?>
                        </td>

                        <td>
                            <div class="action-buttons">

                                <a
                                    href="index.php?page=pelanggan&action=edit&id=<?= (int) $row['id_pelanggan'] ?>"
                                    class="btn-edit">
                                    Edit
                                </a>

                                <form
                                    action="index.php?page=pelanggan&action=delete"
                                    method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')">

                                    <input
                                        type="hidden"
                                        name="id_pelanggan"
                                        value="<?= (int) $row['id_pelanggan'] ?>">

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
                    <td colspan="5">Belum ada data pelanggan.</td>
                </tr>

            <?php endif; ?>
        </tbody>
    </table>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
