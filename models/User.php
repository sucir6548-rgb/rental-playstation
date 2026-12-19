
<?php

require_once __DIR__ . '/../config/database.php';

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // Mengambil seluruh pengguna
    public function getAll(): array
    {
        $sql = "SELECT id_user, nama, username, role
                FROM users
                ORDER BY id_user DESC";

        return $this->db->query($sql)->fetchAll();
    }

    // Mencari pengguna berdasarkan ID
    public function getById(int $id): array|false
    {
        $sql = "SELECT id_user, nama, username, role
                FROM users
                WHERE id_user = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    // Mencari pengguna berdasarkan username
    public function findByUsername(string $username): array|false
    {
        $sql = "SELECT *
                FROM users
                WHERE username = :username
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['username' => $username]);

        return $stmt->fetch();
    }

    // Menambahkan pengguna
    public function create(array $data): bool
    {
        $sql = "INSERT INTO users
                (nama, username, password, role)
                VALUES
                (:nama, :username, :password, :role)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'nama'     => $data['nama'],
            'username' => $data['username'],
            'password' => password_hash(
                $data['password'],
                PASSWORD_DEFAULT
            ),
            'role'     => $data['role']
        ]);
    }

    // Mengubah data pengguna
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE users
                SET nama = :nama,
                    username = :username,
                    role = :role
                WHERE id_user = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'nama'     => $data['nama'],
            'username' => $data['username'],
            'role'     => $data['role'],
            'id'       => $id
        ]);
    }

    // Mengubah password
    public function updatePassword(
        int $id,
        string $password
    ): bool {
        $sql = "UPDATE users
                SET password = :password
                WHERE id_user = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'password' => password_hash(
                $password,
                PASSWORD_DEFAULT
            ),
            'id' => $id
        ]);
    }

    // Menghapus pengguna
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM users
                WHERE id_user = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute(['id' => $id]);
    }
}
