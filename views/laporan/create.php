
<?php

$pageTitle = 'Buat Laporan';

require_once __DIR__ . '/../layouts/header.php';

?>

<div class="content-container">

    <h2>Buat Laporan Keuangan</h2>
    <p>Tentukan periode transaksi yang akan dimasukkan ke laporan.</p>

    <form action="index.php?page=laporan&action=store" method="POST">

        <div class="form-group">

            <label for="periode_awal">Tanggal Awal</label>

            <input
                type="date"
                name="periode_awal"
                id="periode_awal"
                required
            >

        </div>

        <div class="form-group">

            <label for="periode_akhir">Tanggal Akhir</label>

            <input
                type="date"
                name="periode_akhir"
                id="periode_akhir"
                required
            >

        </div>

        <div class="form-group">

            <button type="submit" class="btn-primary">
                Buat Laporan
            </button>

            <a href="index.php?page=laporan" class="btn-secondary">
                Kembali
            </a>

        </div>

    </form>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
