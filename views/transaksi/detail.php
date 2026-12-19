
<?php
$pageTitle = 'Detail Transaksi';

require_once __DIR__ . '/../layouts/header.php';
?>

<div class="content-container">

    <h2>Detail Transaksi</h2>
    <p>Informasi lengkap transaksi penyewaan PlayStation.</p>

    <?php if (!empty($transaksi)): ?>

        <table>
            <tbody>
                <tr>
                    <th>ID Transaksi</th>
                    <td><?= htmlspecialchars((string) $transaksi['id_transaksi']) ?></td>
                </tr>

                <tr>
                    <th>Tanggal Transaksi</th>
                    <td><?= htmlspecialchars($transaksi['tanggal_transaksi'] ?? '-') ?></td>
                </tr>

                <tr>
                    <th>Nama Pelanggan</th>
                    <td><?= htmlspecialchars($transaksi['nama_pelanggan'] ?? '-') ?></td>
                </tr>

                <tr>
                    <th>Kode PlayStation</th>
                    <td><?= htmlspecialchars($transaksi['kode_ps'] ?? '-') ?></td>
                </tr>

                <tr>
                    <th>Tipe PlayStation</th>
                    <td><?= htmlspecialchars($transaksi['tipe'] ?? '-') ?></td>
                </tr>

                <tr>
                    <th>Waktu Mulai</th>
                    <td><?= htmlspecialchars($transaksi['waktu_mulai'] ?? '-') ?></td>
                </tr>

                <tr>
                    <th>Waktu Rencana Selesai</th>
                    <td><?= htmlspecialchars($transaksi['waktu_rencana_selesai'] ?? '-') ?></td>
                </tr>

                <tr>
                    <th>Waktu Selesai Aktual</th>
                    <td><?= htmlspecialchars($transaksi['waktu_selesai'] ?? '-') ?></td>
                </tr>

                <tr>
                    <th>Durasi Sewa</th>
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
                    <th>Total Bayar</th>
                    <td>
                        Rp<?= number_format((float) ($transaksi['total_bayar'] ?? 0), 0, ',', '.') ?>
                    </td>
                </tr>

                <tr>
                    <th>Uang Dibayarkan</th>
                    <td>
                        Rp<?= number_format((float) ($transaksi['uang_dibayar'] ?? 0), 0, ',', '.') ?>
                    </td>
                </tr>

                <tr>
                    <th>Kembalian</th>
                    <td>
                        Rp<?= number_format((float) ($transaksi['kembalian'] ?? 0), 0, ',', '.') ?>
                    </td>
                </tr>

                <tr>
                    <th>Metode Pembayaran</th>
                    <td><?= htmlspecialchars($transaksi['metode_bayar'] ?? '-') ?></td>
                </tr>

                <tr>
                    <th>Status Pembayaran</th>
                    <td><?= htmlspecialchars($transaksi['status_bayar'] ?? '-') ?></td>
                </tr>
            </tbody>
        </table>

        <br>

        <a href="index.php?page=transaksi" class="btn-secondary">
            Kembali
        </a>

    <?php else: ?>

        <p>Data transaksi tidak ditemukan.</p>

        <a href="index.php?page=transaksi">
            Kembali ke Data Transaksi
        </a>

    <?php endif; ?>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
