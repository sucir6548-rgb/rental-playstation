
<?php

$pageTitle = 'Tambah Transaksi';

$dataPelanggan = $dataPelanggan ?? [];
$dataPs = $dataPs ?? [];

require_once __DIR__ . '/../layouts/header.php';

?>

<div class="content-container">

    <h2>Tambah Transaksi</h2>

    <form action="index.php?page=transaksi&action=store" method="POST" id="formTransaksi">

        <div class="form-group">
            <label for="id_pelanggan">Pelanggan</label>

            <select name="id_pelanggan" id="id_pelanggan" required>
                <option value="">-- Pilih Pelanggan --</option>

                <?php foreach ($dataPelanggan as $pelanggan): ?>
                    <option value="<?= htmlspecialchars((string) $pelanggan['id_pelanggan']) ?>">
                        <?= htmlspecialchars($pelanggan['nama'] ?? '-') ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div class="form-group">
            <label for="id_ps">Pilih PlayStation</label>

            <select name="id_ps" id="id_ps" required>
                <option value="">-- Pilih PlayStation --</option>

                <?php foreach ($dataPs as $ps): ?>
                    <option
                        value="<?= htmlspecialchars((string) $ps['id_ps']) ?>"
                        data-tarif="<?= htmlspecialchars((string) $ps['tarif_per_jam']) ?>"
                        <?= $ps['status'] !== 'tersedia' ? 'disabled' : '' ?>
                    >
                        <?= htmlspecialchars($ps['kode_ps']) ?>
                        -
                        <?= htmlspecialchars($ps['tipe']) ?>
                        - Rp<?= number_format((float) $ps['tarif_per_jam'], 0, ',', '.') ?>/jam
                        (<?= htmlspecialchars($ps['status']) ?>)
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div class="form-group">
            <label for="durasi_jam">Durasi Sewa (Jam)</label>

            <input
                type="number"
                name="durasi_jam"
                id="durasi_jam"
                min="1"
                max="24"
                step="1"
                value="1"
                required
            >
        </div>

        <div class="form-group">
            <label>Tarif per Jam</label>
            <input type="text" id="tarif_tampil" value="Rp0" readonly>
        </div>

        <div class="form-group">
            <label>Total Pembayaran</label>
            <input type="text" id="total_tampil" value="Rp0" readonly>
        </div>

        <div class="form-group">
            <label for="uang_dibayar">Uang Dibayarkan</label>

            <input
                type="number"
                name="uang_dibayar"
                id="uang_dibayar"
                min="0"
                step="0.01"
                placeholder="Masukkan jumlah pembayaran"
                required
            >
        </div>

        <div class="form-group">
            <label>Kembalian</label>
            <input type="text" id="kembalian_tampil" value="Rp0" readonly>
        </div>

        <div class="form-group">
            <label for="metode_bayar">Metode Pembayaran</label>

            <select name="metode_bayar" id="metode_bayar" required>
                <option value="">-- Pilih Metode Pembayaran --</option>
                <option value="tunai">Tunai</option>
                <option value="transfer">Transfer</option>
            </select>
        </div>

        <div class="form-group">
            <label>Status Pembayaran</label>
            <input type="text" id="status_tampil" value="Belum dibayar" readonly>
            <small>Status ditentukan otomatis setelah pembayaran mencukupi.</small>
        </div>

        <button type="submit" class="btn-primary" id="btnSimpan">
            Simpan Transaksi
        </button>

        <a href="index.php?page=transaksi" class="btn-secondary">
            Kembali
        </a>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const psSelect = document.getElementById('id_ps');
    const durasiInput = document.getElementById('durasi_jam');
    const uangInput = document.getElementById('uang_dibayar');

    const tarifTampil = document.getElementById('tarif_tampil');
    const totalTampil = document.getElementById('total_tampil');
    const kembalianTampil = document.getElementById('kembalian_tampil');
    const statusTampil = document.getElementById('status_tampil');

    const form = document.getElementById('formTransaksi');
    const btnSimpan = document.getElementById('btnSimpan');

    function formatRupiah(nilai) {
        return 'Rp' + Number(nilai).toLocaleString('id-ID', {
            maximumFractionDigits: 2
        });
    }

    function hitungPembayaran() {

        const pilihanPs = psSelect.options[psSelect.selectedIndex];

        const tarif = pilihanPs && pilihanPs.dataset.tarif
            ? Number(pilihanPs.dataset.tarif)
            : 0;

        const durasi = Number(durasiInput.value);
        const uangDibayar = Number(uangInput.value);

        const total = tarif * durasi;

        tarifTampil.value = formatRupiah(tarif);
        totalTampil.value = formatRupiah(total);

        const kembalian = uangDibayar - total;

        kembalianTampil.value = formatRupiah(
            kembalian > 0 ? kembalian : 0
        );

        const pembayaranCukup =
            tarif > 0 &&
            durasi >= 1 &&
            durasi <= 24 &&
            Number.isInteger(durasi) &&
            uangInput.value !== '' &&
            uangDibayar >= total;

        if (pembayaranCukup) {
            statusTampil.value = 'Lunas';
            btnSimpan.disabled = false;
        } else {
            statusTampil.value = 'Belum dibayar / pembayaran kurang';
            btnSimpan.disabled = true;
        }
    }

    psSelect.addEventListener('change', hitungPembayaran);
    durasiInput.addEventListener('input', hitungPembayaran);
    uangInput.addEventListener('input', hitungPembayaran);

    form.addEventListener('submit', function (event) {
        hitungPembayaran();

        if (btnSimpan.disabled) {
            event.preventDefault();
            alert('Pastikan PlayStation dipilih, durasi valid, dan pembayaran mencukupi.');
        }
    });

    hitungPembayaran();

});

</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
