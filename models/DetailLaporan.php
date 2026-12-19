
<?php

require_once __DIR__ . '/../config/database.php';

class DetailLaporan
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // Mengambil seluruh detail laporan
    public function getAll(): array
    {
        $sql = "SELECT
                    d.*,
                    l.periode_awal,
                    l.periode_akhir,
                    t.tanggal_transaksi,
                    t.durasi_menit,
                    t.total_bayar,
                    p.nama AS nama_pelanggan,
                    ps.kode_ps
                FROM detail_laporan d
                INNER JOIN laporan_keuangan l
                    ON d.id_laporan = l.id_laporan
                INNER JOIN transaksi t
                    ON d.id_transaksi = t.id_transaksi
                INNER JOIN pelanggan p
                    ON t.id_pelanggan = p.id_pelanggan
                INNER JOIN ps
                    ON t.id_ps = ps.id_ps
                ORDER BY d.id_detail DESC";

        return $this->db->query($sql)->fetchAll();
    }

    // Mengambil detail berdasarkan ID laporan
    public function getByLaporanId(int $id): array
    {
        $sql = "SELECT
                    d.id_detail,
                    d.id_laporan,
                    d.id_transaksi,
                    t.tanggal_transaksi,
                    t.waktu_mulai,
                    t.waktu_selesai,
                    t.durasi_menit,
                    t.total_bayar,
                    t.metode_bayar,
                    t.status_bayar,
                    p.nama AS nama_pelanggan,
                    p.no_hp,
                    ps.kode_ps,
                    ps.tipe
                FROM detail_laporan d
                INNER JOIN transaksi t
                    ON d.id_transaksi = t.id_transaksi
                INNER JOIN pelanggan p
                    ON t.id_pelanggan = p.id_pelanggan
                INNER JOIN ps
                    ON t.id_ps = ps.id_ps
                WHERE d.id_laporan = :id
                ORDER BY d.id_detail ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetchAll();
    }

    // Mengambil detail berdasarkan ID transaksi
    public function getByTransaksiId(int $id): array|false
    {
        $sql = "SELECT *
                FROM detail_laporan
                WHERE id_transaksi = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }
}
