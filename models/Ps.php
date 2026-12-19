
<?php

require_once __DIR__ . '/../config/database.php';

class Ps
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // Mengambil seluruh data PS
    public function getAll(): array
    {
        $sql = "SELECT *
                FROM ps
                ORDER BY id_ps DESC";

        return $this->db->query($sql)->fetchAll();
    }

    // Menghitung jumlah PS
    public function countAll(): int
    {
        $sql = "SELECT COUNT(*) FROM ps";

        return (int) $this->db->query($sql)->fetchColumn();
    }

    // Mengambil PS yang tersedia
    public function getAvailable(): array
    {
        $sql = "SELECT *
                FROM ps
                WHERE status = 'tersedia'
                ORDER BY kode_ps ASC";

        return $this->db->query($sql)->fetchAll();
    }

    // Mencari PS berdasarkan ID
    public function getById(int $id): array|false
    {
        $sql = "SELECT *
                FROM ps
                WHERE id_ps = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    // Menambahkan PS
    public function create(array $data): bool
    {
        $tipeValid = ['PS3', 'PS4', 'PS5'];
        $statusValid = ['tersedia', 'dipakai', 'servis'];

        if (
            !in_array($data['tipe'], $tipeValid, true) ||
            !in_array($data['status'], $statusValid, true)
        ) {
            throw new InvalidArgumentException(
                'Tipe atau status PS tidak valid.'
            );
        }

        $sql = "INSERT INTO ps
                (kode_ps, tipe, tarif_per_jam, status)
                VALUES
                (:kode_ps, :tipe, :tarif_per_jam, :status)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'kode_ps'       => $data['kode_ps'],
            'tipe'          => $data['tipe'],
            'tarif_per_jam' => $data['tarif_per_jam'],
            'status'        => $data['status']
        ]);
    }

    // Mengubah data PS
    public function update(int $id, array $data): bool
    {
        $tipeValid = ['PS3', 'PS4', 'PS5'];
        $statusValid = ['tersedia', 'dipakai', 'servis'];

        if (
            !in_array($data['tipe'], $tipeValid, true) ||
            !in_array($data['status'], $statusValid, true)
        ) {
            throw new InvalidArgumentException(
                'Tipe atau status PS tidak valid.'
            );
        }

        $sql = "UPDATE ps
                SET kode_ps = :kode_ps,
                    tipe = :tipe,
                    tarif_per_jam = :tarif_per_jam,
                    status = :status
                WHERE id_ps = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'kode_ps'       => $data['kode_ps'],
            'tipe'          => $data['tipe'],
            'tarif_per_jam' => $data['tarif_per_jam'],
            'status'        => $data['status'],
            'id'            => $id
        ]);
    }

    // Menghapus PS
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM ps
                WHERE id_ps = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute(['id' => $id]);
    }

    // Mengubah status PS
    public function updateStatus(
        int $id,
        string $status
    ): bool {
        $statusValid = ['tersedia', 'dipakai', 'servis'];

        if (!in_array($status, $statusValid, true)) {
            throw new InvalidArgumentException(
                'Status PS tidak valid.'
            );
        }

        $sql = "UPDATE ps
                SET status = :status
                WHERE id_ps = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'status' => $status,
            'id' => $id
        ]);
    }
}
