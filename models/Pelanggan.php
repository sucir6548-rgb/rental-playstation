
<?php

require_once __DIR__ . '/../config/database.php';

class Pelanggan
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // Mengambil seluruh pelanggan
    public function getAll(): array
    {
        $sql = "SELECT *
                FROM pelanggan
                ORDER BY id_pelanggan DESC";

        return $this->db->query($sql)->fetchAll();
    }

    // Menghitung jumlah pelanggan
    public function countAll(): int
    {
        $sql = "SELECT COUNT(*) FROM pelanggan";

        return (int) $this->db->query($sql)->fetchColumn();
    }

    // Mencari pelanggan berdasarkan ID
    public function getById(int $id): array|false
    {
        $sql = "SELECT *
                FROM pelanggan
                WHERE id_pelanggan = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    // Menambahkan pelanggan
    public function create(array $data): bool
    {
        $sql = "INSERT INTO pelanggan
                (nama, no_hp, alamat)
                VALUES
                (:nama, :no_hp, :alamat)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'nama'   => $data['nama'],
            'no_hp'  => $data['no_hp'],
            'alamat' => $data['alamat']
        ]);
    }

    // Mengubah pelanggan
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE pelanggan
                SET nama = :nama,
                    no_hp = :no_hp,
                    alamat = :alamat
                WHERE id_pelanggan = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'nama'   => $data['nama'],
            'no_hp'  => $data['no_hp'],
            'alamat' => $data['alamat'],
            'id'     => $id
        ]);
    }

    // Menghapus pelanggan
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM pelanggan
                WHERE id_pelanggan = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute(['id' => $id]);
    }
}
