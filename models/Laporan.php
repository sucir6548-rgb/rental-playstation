
<?php

require_once __DIR__ . '/../config/database.php';

class Laporan
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // Mengambil seluruh laporan
    public function getAll(): array
    {
        $sql = "SELECT
                    l.*,
                    u.nama AS nama_user
                FROM laporan_keuangan l
                INNER JOIN users u
                    ON l.id_user = u.id_user
                ORDER BY l.id_laporan DESC";

        return $this->db->query($sql)->fetchAll();
    }

    // Mencari laporan berdasarkan ID
    public function getById(int $id): array|false
    {
        $sql = "SELECT
                    l.*,
                    u.nama AS nama_user
                FROM laporan_keuangan l
                INNER JOIN users u
                    ON l.id_user = u.id_user
                WHERE l.id_laporan = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    // Membuat laporan berdasarkan periode
    public function createReport(array $data): int
    {
        try {
            $this->db->beginTransaction();

            // Mengambil transaksi yang sudah selesai dan lunas
            $sqlTransaksi = "SELECT
                                id_transaksi,
                                total_bayar
                             FROM transaksi
                             WHERE tanggal_transaksi
                                BETWEEN :awal AND :akhir
                             AND waktu_selesai IS NOT NULL
                             AND status_bayar = 'lunas'
                             ORDER BY id_transaksi ASC";

            $stmtTransaksi = $this->db->prepare($sqlTransaksi);

            $stmtTransaksi->execute([
                'awal' => $data['periode_awal'],
                'akhir' => $data['periode_akhir']
            ]);

            $transaksi = $stmtTransaksi->fetchAll();

            $totalTransaksi = count($transaksi);

            $totalPendapatan = 0;

            foreach ($transaksi as $item) {
                $totalPendapatan += (float) $item['total_bayar'];
            }

            // Menyimpan laporan utama
            $sqlLaporan = "INSERT INTO laporan_keuangan (
                                id_user,
                                tanggal_laporan,
                                periode_awal,
                                periode_akhir,
                                total_transaksi,
                                total_pendapatan
                           ) VALUES (
                                :id_user,
                                :tanggal,
                                :awal,
                                :akhir,
                                :jumlah,
                                :pendapatan
                           )";

            $stmtLaporan = $this->db->prepare($sqlLaporan);

            $stmtLaporan->execute([
                'id_user' => $data['id_user'],
                'tanggal' => $data['tanggal_laporan'],
                'awal' => $data['periode_awal'],
                'akhir' => $data['periode_akhir'],
                'jumlah' => $totalTransaksi,
                'pendapatan' => $totalPendapatan
            ]);

            $idLaporan = (int) $this->db->lastInsertId();

            // Menyimpan detail transaksi laporan
            $sqlDetail = "INSERT INTO detail_laporan (
                              id_laporan,
                              id_transaksi
                          ) VALUES (
                              :id_laporan,
                              :id_transaksi
                          )";

            $stmtDetail = $this->db->prepare($sqlDetail);

            foreach ($transaksi as $item) {
                $stmtDetail->execute([
                    'id_laporan' => $idLaporan,
                    'id_transaksi' => $item['id_transaksi']
                ]);
            }

            $this->db->commit();

            return $idLaporan;

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    // Menghapus laporan
    public function delete(int $id): bool
    {
        try {
            $this->db->beginTransaction();

            $sqlDetail = "DELETE FROM detail_laporan
                          WHERE id_laporan = :id";

            $stmtDetail = $this->db->prepare($sqlDetail);
            $stmtDetail->execute(['id' => $id]);

            $sqlLaporan = "DELETE FROM laporan_keuangan
                           WHERE id_laporan = :id";

            $stmtLaporan = $this->db->prepare($sqlLaporan);
            $stmtLaporan->execute(['id' => $id]);

            $this->db->commit();

            return $stmtLaporan->rowCount() > 0;

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }
}
