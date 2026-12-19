
<?php

require_once __DIR__ . '/../models/Laporan.php';
require_once __DIR__ . '/../models/DetailLaporan.php';

class LaporanController
{
    private Laporan $laporan;
    private DetailLaporan $detail;

    public function __construct()
    {
        $this->laporan = new Laporan();
        $this->detail = new DetailLaporan();
    }

    // Menampilkan daftar laporan
    public function index(): void
    {
        $dataLaporan = $this->laporan->getAll();

        require __DIR__ . '/../views/laporan/index.php';
    }

    // Form membuat laporan
    public function create(): void
    {
        require __DIR__ . '/../views/laporan/create.php';
    }

    // Membuat laporan berdasarkan periode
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

        $periodeAwal = $_POST['periode_awal'] ?? '';
        $periodeAkhir = $_POST['periode_akhir'] ?? '';

        if (
            $periodeAwal === '' ||
            $periodeAkhir === '' ||
            $periodeAwal > $periodeAkhir
        ) {
            exit('Periode laporan tidak valid.');
        }

        $data = [
            'id_user' => $_SESSION['user']['id_user'],
            'tanggal_laporan' => date('Y-m-d'),
            'periode_awal' => $periodeAwal,
            'periode_akhir' => $periodeAkhir
        ];

        $idLaporan = $this->laporan->createReport($data);

        header(
            'Location: index.php?page=laporan&action=detail&id=' . $idLaporan
        );
        exit;
    }

    // Detail laporan
    public function detail(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        $laporan = $this->laporan->getById($id);

        if (!$laporan) {
            http_response_code(404);
            exit('Laporan tidak ditemukan.');
        }

        $detailLaporan = $this->detail->getByLaporanId($id);

        require __DIR__ . '/../views/laporan/detail.php';
    }

    // Cetak laporan
    public function cetak(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        $laporan = $this->laporan->getById($id);

        if (!$laporan) {
            http_response_code(404);
            exit('Laporan tidak ditemukan.');
        }

        $detailLaporan = $this->detail->getByLaporanId($id);

        require __DIR__ . '/../views/laporan/cetak.php';
    }
}
