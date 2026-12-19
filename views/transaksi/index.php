
<?php
$pageTitle = 'Data Transaksi';

require_once __DIR__ . '/../layouts/header.php';
?>

<div class="content-container">

    <h2>Data Transaksi</h2>
    <p>Kelola transaksi penyewaan PlayStation.</p>

    <div class="content-header">
        <a href="index.php?page=transaksi&action=create" class="btn-primary">
            + Transaksi Baru
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Kode PS</th>
                <th>Waktu Mulai</th>
                <th>Waktu Selesai</th>
                <th>Durasi (Menit)</th>
                <th>Total Bayar</th>
                <th>Status Bayar</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            <?php if (!empty($dataTransaksi)): ?>

                <?php $no = 1; ?>

                <?php foreach ($dataTransaksi as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>

                        <td><?= htmlspecialchars($row['tanggal_transaksi']) ?></td>

                        <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>

                        <td><?= htmlspecialchars($row['kode_ps']) ?></td>

                        <td><?= htmlspecialchars($row['waktu_mulai'] ?? '-') ?></td>

                        <td><?= htmlspecialchars($row['waktu_selesai'] ?? '-') ?></td>

                        <td><?= htmlspecialchars((string) ($row['durasi_menit'] ?? 0)) ?></td>

                        <td>
                            Rp<?= number_format((float) $row['total_bayar'], 0, ',', '.') ?>
                        </td>

                        <td><?= htmlspecialchars($row['status_bayar'] ?? '-') ?></td>

                        <td>
                            <a href="index.php?page=transaksi&action=detail&id=<?= (int) $row['id_transaksi'] ?>">
                                Detail
                            </a>

                            <?php if (empty($row['waktu_selesai'])): ?>
                                |
                                <form action="index.php?page=transaksi&action=selesai"
                                      method="POST"
                                      style="display:inline;"
                                      onsubmit="return confirm('Selesaikan transaksi ini?')">

                                    <input type="hidden"
                                           name="id_transaksi"
                                           value="<?= (int) $row['id_transaksi'] ?>">

                                    <button type="submit">Selesai</button>
                                </form>
                            <?php endif; ?>

                            |
                            <a href="index.php?page=transaksi&action=cetak&id=<?= (int) $row['id_transaksi'] ?>">
                                Cetak Struk
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="10">Belum ada data transaksi.</td>
                </tr>

            <?php endif; ?>
        </tbody>
    </table>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
