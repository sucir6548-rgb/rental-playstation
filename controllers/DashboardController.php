
<?php

require_once __DIR__ . '/../models/Pelanggan.php';
require_once __DIR__ . '/../models/Ps.php';
require_once __DIR__ . '/../models/Transaksi.php';

class DashboardController
{
    private Pelanggan $pelanggan;
    private Ps $ps;
    private Transaksi $transaksi;

    public function __construct()
    {
        $this->pelanggan = new Pelanggan();
        $this->ps = new Ps();
        $this->transaksi = new Transaksi();
    }

    public function index(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        try {
            $totalPelanggan = $this->pelanggan->countAll();
            $totalPs = $this->ps->countAll();
            $totalTransaksi = $this->transaksi->countAll();

            $totalPendapatan = $this->transaksi
                ->getTotalPendapatan();

            $statusPs = $this->ps->getAll();

            $transaksiTerbaru = $this->transaksi
                ->getLatestTransactions();

            require __DIR__ . '/../views/dashboard/index.php';

        } catch (Throwable $e) {
            error_log($e->getMessage());
            die('Gagal menampilkan dashboard.');
        }
    }
}
