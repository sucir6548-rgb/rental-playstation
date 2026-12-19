
<?php

$pageTitle = 'Laporan Keuangan';

$dataLaporan = $dataLaporan ?? [];

require_once __DIR__ . '/../layouts/header.php';

?>

<div class="content-container">

    <h2>Laporan Keuangan</h2>
    <p>Kelola dan lihat laporan keuangan rental PlayStation.</p>

    <div class="content-header">
        <a href="index.php?page=laporan&action=create" class="btn-primary">
            + Buat Laporan
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Laporan</th>
                <th>Periode Awal</th>
                <th>Periode Akhir</th>
                <th>Total Transaksi</th>
                <th>Total Pendapatan</th>
                <th>Dibuat Oleh</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($dataLaporan)): ?>

                <?php $no = 1; ?>

                <?php foreach ($dataLaporan as $row): ?>

                    <tr>
                        <td><?= $no++ ?></td>

                        <td>
                            <?= htmlspecialchars($row['tanggal_laporan'] ?? '-') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['periode_awal'] ?? '-') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['periode_akhir'] ?? '-') ?>
                        </td>

                        <td>
                            <?= (int) ($row['total_transaksi'] ?? 0) ?>
                        </td>

                        <td>
                            Rp<?= number_format(
                                (float) ($row['total_pendapatan'] ?? 0),
                                0,
                                ',',
                                '.'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['nama_user'] ?? '-') ?>
                        </td>

                        <td>
                            <a href="index.php?page=laporan&action=detail&id=<?= (int) $row['id_laporan'] ?>">
                                Detail
                            </a>

                            |

                            <a href="index.php?page=laporan&action=cetak&id=<?= (int) $row['id_laporan'] ?>" target="_blank">
                                Cetak
                            </a>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8">Belum ada laporan keuangan.</td>
                </tr>

            <?php endif; ?>

        </tbody>
    </table>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
