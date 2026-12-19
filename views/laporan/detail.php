
<?php

$pageTitle = 'Detail Laporan';

$laporan = $laporan ?? [];
$detailLaporan = $detailLaporan ?? [];

require_once __DIR__ . '/../layouts/header.php';

?>

<div class="content-container">

    <h2>Detail Laporan Keuangan</h2>

    <div class="form-group">
        <strong>Nomor Laporan:</strong>
        <?= (int) ($laporan['id_laporan'] ?? 0) ?>
    </div>

    <div class="form-group">
        <strong>Tanggal Laporan:</strong>
        <?= htmlspecialchars($laporan['tanggal_laporan'] ?? '-') ?>
    </div>

    <div class="form-group">
        <strong>Periode:</strong>
        <?= htmlspecialchars($laporan['periode_awal'] ?? '-') ?>
        sampai
        <?= htmlspecialchars($laporan['periode_akhir'] ?? '-') ?>
    </div>

    <div class="form-group">
        <strong>Total Transaksi:</strong>
        <?= (int) ($laporan['total_transaksi'] ?? 0) ?>
    </div>

    <div class="form-group">
        <strong>Total Pendapatan:</strong>
        Rp<?= number_format(
            (float) ($laporan['total_pendapatan'] ?? 0),
            0,
            ',',
            '.'
        ) ?>
    </div>

    <hr>

    <h3>Rincian Transaksi</h3>

    <table>

        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>No. HP</th>
                <th>Kode PS</th>
                <th>Tipe PS</th>
                <th>Waktu Mulai</th>
                <th>Waktu Selesai</th>
                <th>Durasi</th>
                <th>Total Bayar</th>
                <th>Metode Bayar</th>
                <th>Status Bayar</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($detailLaporan)): ?>

                <?php $no = 1; ?>

                <?php foreach ($detailLaporan as $row): ?>

                    <tr>

                        <td><?= $no++ ?></td>

                        <td>
                            <?= htmlspecialchars($row['tanggal_transaksi'] ?? '-') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['nama_pelanggan'] ?? '-') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['no_hp'] ?? '-') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['kode_ps'] ?? '-') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['tipe'] ?? '-') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['waktu_mulai'] ?? '-') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['waktu_selesai'] ?? '-') ?>
                        </td>

                        <td>
                            <?= (int) ($row['durasi_menit'] ?? 0) ?> menit
                        </td>

                        <td>
                            Rp<?= number_format(
                                (float) ($row['total_bayar'] ?? 0),
                                0,
                                ',',
                                '.'
                            ) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['metode_bayar'] ?? '-') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['status_bayar'] ?? '-') ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="12">Tidak ada rincian transaksi.</td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

    <br>

    <a href="index.php?page=laporan" class="btn-secondary">
        Kembali
    </a>

    <a
        href="index.php?page=laporan&action=cetak&id=<?= (int) ($laporan['id_laporan'] ?? 0) ?>"
        class="btn-primary"
        target="_blank"
    >
        Cetak Laporan
    </a>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
