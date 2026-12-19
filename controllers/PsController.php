
<?php

require_once __DIR__ . '/../models/Ps.php';

class PsController
{
    private Ps $ps;

    public function __construct()
    {
        $this->ps = new Ps();
    }

    // Memeriksa hak akses admin
    private function checkAdmin(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (
            !isset($_SESSION['user']) ||
            $_SESSION['user']['role'] !== 'admin'
        ) {
            http_response_code(403);
            exit('Akses ditolak. Khusus Admin.');
        }
    }

    // Menampilkan daftar PS
    public function index(): void
    {
        $dataPs = $this->ps->getAll();

        require __DIR__ . '/../views/ps/index.php';
    }

    // Form tambah PS
    public function create(): void
    {
        $this->checkAdmin();

        require __DIR__ . '/../views/ps/create.php';
    }

    // Menyimpan PS
    public function store(): void
    {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            exit('Metode tidak diizinkan.');
        }

        $data = [
            'kode_ps'      => trim($_POST['kode_ps'] ?? ''),
            'tipe'         => $_POST['tipe'] ?? '',
            'tarif_per_jam'=> $_POST['tarif_per_jam'] ?? '',
            'status'       => $_POST['status'] ?? ''
        ];

        if (
            $data['kode_ps'] === '' ||
            $data['tipe'] === '' ||
            !is_numeric($data['tarif_per_jam']) ||
            $data['tarif_per_jam'] < 0 ||
            $data['status'] === ''
        ) {
            exit('Data PS tidak valid.');
        }

        $this->ps->create($data);

        header('Location: index.php?page=ps');
        exit;
    }

    // Form edit PS
    public function edit(): void
    {
        $this->checkAdmin();

        $id = (int) ($_GET['id'] ?? 0);

        $ps = $this->ps->getById($id);

        if (!$ps) {
            http_response_code(404);
            exit('Data PS tidak ditemukan.');
        }

        require __DIR__ . '/../views/ps/edit.php';
    }

    // Memperbarui PS
    public function update(): void
    {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            exit('Metode tidak diizinkan.');
        }

        $id = (int) ($_POST['id_ps'] ?? 0);

        $data = [
            'kode_ps'       => trim($_POST['kode_ps'] ?? ''),
            'tipe'          => $_POST['tipe'] ?? '',
            'tarif_per_jam' => $_POST['tarif_per_jam'] ?? '',
            'status'        => $_POST['status'] ?? ''
        ];

        if (
            $id <= 0 ||
            $data['kode_ps'] === '' ||
            $data['tipe'] === '' ||
            !is_numeric($data['tarif_per_jam']) ||
            $data['tarif_per_jam'] < 0 ||
            $data['status'] === ''
        ) {
            exit('Data PS tidak valid.');
        }

        $this->ps->update($id, $data);

        header('Location: index.php?page=ps');
        exit;
    }

    // Menghapus PS
    public function delete(): void
    {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            exit('Metode tidak diizinkan.');
        }

        $id = (int) ($_POST['id_ps'] ?? 0);

        if ($id <= 0) {
            exit('ID PS tidak valid.');
        }

        $this->ps->delete($id);

        header('Location: index.php?page=ps');
        exit;
    }
}
