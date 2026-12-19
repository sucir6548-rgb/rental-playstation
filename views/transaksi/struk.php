
<?php

// Mengambil data transaksi dari TransaksiController
$transaksi = $transaksi ?? [];

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Struk Transaksi Rental PlayStation</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            color: #222;
            margin: 0;
            padding: 30px;
        }

        .struk-container {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border: 1px solid #ddd;
        }

        .struk-header {
            text-align: center;
            border-bottom: 2px dashed #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .struk-header h2 {
            margin: 0 0 8px;
        }

        .struk-header p {
            margin: 4px 0;
            font-size: 13px;
        }

        .struk-info {
            margin-bottom: 20px;
        }

        .struk-info table {
            width: 100%;
        }

        .struk-info td {
            padding: 6px 0;
            font-size: 14px;
            vertical-align: top;
        }

        .struk-info td:first-child {
            width: 42%;
        }

        .struk-detail {
            border-top: 1px dashed #333;
            border-bottom: 1px dashed #333;
            padding: 15px 0;
        }

        .struk-detail h3 {
            margin-top: 0;
        }

        .struk-total {
            margin-top: 20px;
            text-align: right;
        }

        .struk-total h3 {
            font-size: 20px;
        }

        .struk-footer {
            text-align: center;
            margin-top: 30px;
            font-size: 13px;
        }

        .tombol {
            text-align: center;
            margin-top: 25px;
        }

        button,
        .btn-kembali {
            display: inline-block;
            padding: 10px 18px;
            border: none;
            background: #333;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            margin: 4px;
        }

        .btn-kembali {
            background: #777;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .struk-container {
                border: none;
                max-width: 100%;
                padding: 10px;
            }

            .tombol {
                display: none;
            }
        }
    </style>

</head>

<body>

    <div class="struk-container">

        <!-- Header Struk -->
        <div class="struk-header">

            <h2>RENTAL PLAYSTATION</h2>

            <p>Bukti Transaksi Penyewaan PlayStation</p>

            <p>Terima kasih telah menggunakan layanan kami.</p>

        </div>

        <!-- Informasi Transaksi -->
        <div class="struk-info">

            <table>

                <tr>
                    <td>Nomor Transaksi</td>
                    <td>:
                        <?= htmlspecialchars((string) ($transaksi['id_transaksi'] ?? '-')) ?>
                    </td>
                </tr>

                <tr>
                    <td>Tanggal Transaksi</td>
                    <td>:
                        <?= htmlspecialchars((string) ($transaksi['tanggal_transaksi'] ?? '-')) ?>
                    </td>
                </tr>

                <tr>
                    <td>Nama Pelanggan</td>
                    <td>:
                        <?= htmlspecialchars((string) ($transaksi['nama_pelanggan'] ?? '-')) ?>
                    </td>
                </tr>

                <tr>
                    <td>Nomor HP</td>
                    <td>:
                        <?= htmlspecialchars((string) ($transaksi['no_hp'] ?? '-')) ?>
                    </td>
                </tr>

                <tr>
                    <td>Kode PlayStation</td>
                    <td>:
                        <?= htmlspecialchars((string) ($transaksi['kode_ps'] ?? '-')) ?>
                    </td>
                </tr>

                <tr>
                    <td>Tipe PlayStation</td>
                    <td>:
                        <?= htmlspecialchars((string) ($transaksi['tipe'] ?? '-')) ?>
                    </td>
                </tr>

            </table>

        </div>

        <!-- Detail Penyewaan -->
        <div class="struk-detail">

            <h3>Detail Penyewaan</h3>

            <table width="100%">

                <tr>
                    <td>Waktu Mulai</td>
                    <td>
                        <?= htmlspecialchars((string) ($transaksi['waktu_mulai'] ?? '-')) ?>
                    </td>
                </tr>

                <tr>
                    <td>Rencana Selesai</td>
                    <td>
                        <?= htmlspecialchars((string) ($transaksi['waktu_rencana_selesai'] ?? '-')) ?>
                    </td>
                </tr>

                <tr>
                    <td>Waktu Selesai Aktual</td>
                    <td>
                        <?= htmlspecialchars((string) ($transaksi['waktu_selesai'] ?? '-')) ?>
                    </td>
                </tr>

                <tr>
                    <td>Durasi Sewa</td>
                    <td>
                        <?php
                        $durasi = (int) ($transaksi['durasi_menit'] ?? 0);
                        $jam = intdiv($durasi, 60);
                        $menit = $durasi % 60;
                        ?>

                        <?= $jam ?> jam <?= $menit ?> menit
                    </td>
                </tr>

                <tr>
                    <td>Tarif Per Jam</td>
                    <td>
                        Rp<?= number_format(
                            (float) ($transaksi['tarif_per_jam'] ?? 0),
                            0,
                            ',',
                            '.'
                        ) ?>
                    </td>
                </tr>

            </table>

        </div>

        <!-- Pembayaran -->
        <div class="struk-total">

            <p>
                Metode Pembayaran:
                <?= htmlspecialchars((string) ($transaksi['metode_bayar'] ?? '-')) ?>
            </p>

            <p>
                Status Pembayaran:
                <?= htmlspecialchars((string) ($transaksi['status_bayar'] ?? '-')) ?>
            </p>

            <p>
                Uang Dibayarkan:
                Rp<?= number_format(
                    (float) ($transaksi['uang_dibayar'] ?? 0),
                    0,
                    ',',
                    '.'
                ) ?>
            </p>

            <p>
                Kembalian:
                Rp<?= number_format(
                    (float) ($transaksi['kembalian'] ?? 0),
                    0,
                    ',',
                    '.'
                ) ?>
            </p>

            <h3>
                Total Bayar:
                Rp<?= number_format(
                    (float) ($transaksi['total_bayar'] ?? 0),
                    0,
                    ',',
                    '.'
                ) ?>
            </h3>

        </div>

        <!-- Footer -->
        <div class="struk-footer">

            <p>================================</p>

            <p>Terima kasih atas kunjungan Anda.</p>

            <p>Selamat bermain!</p>

        </div>

        <!-- Tombol -->
        <div class="tombol">

            <button onclick="window.print()">
                Cetak Struk
            </button>

            <a href="index.php?page=transaksi" class="btn-kembali">
                Kembali
            </a>

        </div>

    </div>

</body>
</html>
