
<?php

require_once __DIR__ . '/../models/Transaksi.php';
require_once __DIR__ . '/../models/Pelanggan.php';
require_once __DIR__ . '/../models/Ps.php';

class TransaksiController
{
    private Transaksi $transaksi;
    private Pelanggan $pelanggan;
    private Ps $ps;

    public function __construct()
    {
        $this->transaksi = new Transaksi();
        $this->pelanggan = new Pelanggan();
        $this->ps = new Ps();
    }

    // Menampilkan seluruh transaksi
    public function index(): void
    {
        $dataTransaksi = $this->transaksi->getAll();

        require __DIR__ . '/../views/transaksi/index.php';
    }

    // Menampilkan form transaksi baru
    public function create(): void
    {
        $dataPelanggan = $this->pelanggan->getAll();
        $dataPs = $this->ps->getAll();

        require __DIR__ . '/../views/transaksi/create.php';
    }

    // Memproses penyewaan PlayStation
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            exit('Metode tidak diizinkan.');
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['user'])) {
            header('Location: index.php?page=login');
            exit;
        }

        // Mengambil data dari form
        $idPelanggan = (int) ($_POST['id_pelanggan'] ?? 0);
        $idPs = (int) ($_POST['id_ps'] ?? 0);
        $durasiJam = (int) ($_POST['durasi_jam'] ?? 0);

        $uangInput = $_POST['uang_dibayar'] ?? '';

        $metodeBayar = trim(
            $_POST['metode_bayar'] ?? ''
        );

        // Validasi pelanggan dan PlayStation
        if ($idPelanggan <= 0 || $idPs <= 0) {
            exit('Pelanggan dan PlayStation wajib dipilih.');
        }

        // Validasi durasi
        if ($durasiJam < 1 || $durasiJam > 24) {
            exit('Durasi penyewaan harus antara 1 sampai 24 jam.');
        }

        // Validasi uang pembayaran
        if (
            $uangInput === '' ||
            !is_numeric($uangInput) ||
            (float) $uangInput < 0
        ) {
            exit('Nominal pembayaran tidak valid.');
        }

        // Validasi metode pembayaran
        $metodeValid = ['tunai', 'transfer'];

        if (!in_array($metodeBayar, $metodeValid, true)) {
            exit('Metode pembayaran tidak valid.');
        }

        // Menyiapkan data transaksi
        $data = [
            'id_user' => (int) $_SESSION['user']['id_user'],
            'id_pelanggan' => $idPelanggan,
            'id_ps' => $idPs,
            'durasi_jam' => $durasiJam,
            'uang_dibayar' => (float) $uangInput,
            'metode_bayar' => $metodeBayar
        ];

        try {

            // Menyimpan transaksi melalui Model
            $this->transaksi->create($data);

            header('Location: index.php?page=transaksi');
            exit;

        } catch (Throwable $e) {

            http_response_code(400);

            echo '<div style="
                margin: 30px;
                padding: 20px;
                background: #fff0f0;
                border: 1px solid #dc3545;
                border-radius: 8px;
                color: #842029;
                font-family: Arial;
            ">';

            echo '<h3>Transaksi Gagal</h3>';

            echo htmlspecialchars(
                $e->getMessage(),
                ENT_QUOTES,
                'UTF-8'
            );

            echo '<br><br>';

            echo '<a href="index.php?page=transaksi&action=create">
                    Kembali ke Form Transaksi
                  </a>';

            echo '</div>';

            exit;
        }
    }

    // Menampilkan detail transaksi
    public function detail(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        $transaksi = $this->transaksi->getById($id);

        if (!$transaksi) {
            http_response_code(404);
            exit('Transaksi tidak ditemukan.');
        }

        require __DIR__ . '/../views/transaksi/detail.php';
    }

    // Menyelesaikan penyewaan
    public function selesai(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            exit('Metode tidak diizinkan.');
        }

        $id = (int) ($_POST['id_transaksi'] ?? 0);

        if ($id <= 0) {
            exit('ID transaksi tidak valid.');
        }

        try {

            $this->transaksi->selesaikanTransaksi($id);

            header('Location: index.php?page=transaksi');
            exit;

        } catch (Throwable $e) {

            http_response_code(400);

            exit(
                htmlspecialchars(
                    $e->getMessage(),
                    ENT_QUOTES,
                    'UTF-8'
                )
            );
        }
    }

    // Mencetak struk transaksi
    public function cetak(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        $transaksi = $this->transaksi->getById($id);

        if (!$transaksi) {
            http_response_code(404);
            exit('Transaksi tidak ditemukan.');
        }

        require __DIR__ . '/../views/transaksi/struk.php';
    }
}
