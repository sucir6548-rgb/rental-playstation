
<?php

$laporan = $laporan ?? [];
$detailLaporan = $detailLaporan ?? [];

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cetak Laporan Keuangan</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            color: #222;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h2 {
            margin-bottom: 5px;
        }

        .info {
            margin-bottom: 20px;
            line-height: 1.8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #eee;
        }

        .total {
            margin-top: 20px;
            text-align: right;
            font-weight: bold;
        }

        .actions {
            margin-top: 25px;
        }

        button {
            padding: 9px 16px;
            cursor: pointer;
        }

        @media print {
            .actions {
                display: none;
            }

            body {
                margin: 10px;
            }
        }
    </style>

</head>

<body>

    <div class="header">
        <h2>LAPORAN KEUANGAN</h2>
        <h3>RENTAL PLAYSTATION</h3>
        <p>
            Periode
            <?= htmlspecialchars($laporan['periode_awal'] ?? '-') ?>
            sampai
            <?= htmlspecialchars($laporan['periode_akhir'] ?? '-') ?>
        </p>
    </div>

    <div class="info">

        <strong>Nomor Laporan:</strong>
        <?= (int) ($laporan['id_laporan'] ?? 0) ?>
        <br>

        <strong>Tanggal Laporan:</strong>
        <?= htmlspecialchars($laporan['tanggal_laporan'] ?? '-') ?>
        <br>

        <strong>Total Transaksi:</strong>
        <?= (int) ($laporan['total_transaksi'] ?? 0) ?>
        <br>

        <strong>Total Pendapatan:</strong>
        Rp<?= number_format(
            (float) ($laporan['total_pendapatan'] ?? 0),
            0,
            ',',
            '.'
        ) ?>

    </div>

    <h3>Rincian Transaksi</h3>

    <table>

        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Kode PS</th>
                <th>Tipe PS</th>
                <th>Durasi</th>
                <th>Total Bayar</th>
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
                            <?= htmlspecialchars($row['kode_ps'] ?? '-') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['tipe'] ?? '-') ?>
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
                            <?= htmlspecialchars($row['status_bayar'] ?? '-') ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8">Tidak ada transaksi pada periode ini.</td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

    <div class="total">
        Total Pendapatan:
        Rp<?= number_format(
            (float) ($laporan['total_pendapatan'] ?? 0),
            0,
            ',',
            '.'
        ) ?>
    </div>

    <div class="actions">
        <button onclick="window.print()">Cetak Laporan</button>

        <button onclick="window.close()">Tutup</button>
    </div>

</body>

</html>
