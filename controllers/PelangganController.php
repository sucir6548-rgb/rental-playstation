
<?php

require_once __DIR__ . '/../models/Pelanggan.php';

class PelangganController
{
    private Pelanggan $pelanggan;

    public function __construct()
    {
        $this->pelanggan = new Pelanggan();
    }

    // Menampilkan semua pelanggan
    public function index(): void
    {
        $dataPelanggan = $this->pelanggan->getAll();

        require __DIR__ . '/../views/pelanggan/index.php';
    }

    // Form tambah pelanggan
    public function create(): void
    {
        $error = null;

        require __DIR__ . '/../views/pelanggan/create.php';
    }

    // Menyimpan pelanggan
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            exit('Metode tidak diizinkan.');
        }

        $data = [
            'nama'   => trim($_POST['nama'] ?? ''),
            'no_hp'  => trim($_POST['no_hp'] ?? ''),
            'alamat' => trim($_POST['alamat'] ?? '')
        ];

        if (
            $data['nama'] === '' ||
            $data['no_hp'] === '' ||
            $data['alamat'] === ''
        ) {
            die('Semua data pelanggan wajib diisi.');
        }

        $this->pelanggan->create($data);

        header('Location: index.php?page=pelanggan');
        exit;
    }

    // Form edit pelanggan
    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        $pelanggan = $this->pelanggan->getById($id);

        if (!$pelanggan) {
            http_response_code(404);
            exit('Pelanggan tidak ditemukan.');
        }

        require __DIR__ . '/../views/pelanggan/edit.php';
    }

    // Memperbarui pelanggan
    public function update(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            exit('Metode tidak diizinkan.');
        }

        $id = (int) ($_POST['id_pelanggan'] ?? 0);

        $data = [
            'nama'   => trim($_POST['nama'] ?? ''),
            'no_hp'  => trim($_POST['no_hp'] ?? ''),
            'alamat' => trim($_POST['alamat'] ?? '')
        ];

        if (
            $id <= 0 ||
            $data['nama'] === '' ||
            $data['no_hp'] === '' ||
            $data['alamat'] === ''
        ) {
            exit('Data pelanggan tidak valid.');
        }

        $this->pelanggan->update($id, $data);

        header('Location: index.php?page=pelanggan');
        exit;
    }

    // Menghapus pelanggan
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            exit('Metode tidak diizinkan.');
        }

        $id = (int) ($_POST['id_pelanggan'] ?? 0);

        if ($id <= 0) {
            exit('ID pelanggan tidak valid.');
        }

        $this->pelanggan->delete($id);

        header('Location: index.php?page=pelanggan');
        exit;
    }
}
