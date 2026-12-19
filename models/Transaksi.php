
<?php

require_once __DIR__ . '/../config/database.php';

class Transaksi
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // Mengambil seluruh transaksi beserta relasinya
    public function getAll(): array
    {
        $sql = "SELECT
                    t.*,
                    u.nama AS nama_user,
                    p.nama AS nama_pelanggan,
                    ps.kode_ps,
                    ps.tipe,
                    ps.tarif_per_jam
                FROM transaksi t
                INNER JOIN users u
                    ON t.id_user = u.id_user
                INNER JOIN pelanggan p
                    ON t.id_pelanggan = p.id_pelanggan
                INNER JOIN ps
                    ON t.id_ps = ps.id_ps
                ORDER BY t.id_transaksi DESC";

        return $this->db->query($sql)->fetchAll();
    }

    // Menghitung jumlah transaksi
    public function countAll(): int
    {
        $sql = "SELECT COUNT(*) FROM transaksi";

        return (int) $this->db->query($sql)->fetchColumn();
    }

    // Menghitung total pendapatan transaksi lunas
    public function getTotalPendapatan(): float
    {
        $sql = "SELECT COALESCE(SUM(total_bayar), 0)
                FROM transaksi
                WHERE status_bayar = 'lunas'";

        return (float) $this->db->query($sql)->fetchColumn();
    }

    // Mengambil transaksi terbaru
    public function getLatestTransactions(
        int $limit = 5
    ): array {

        $sql = "SELECT
                    t.*,
                    p.nama AS nama_pelanggan,
                    ps.kode_ps
                FROM transaksi t
                INNER JOIN pelanggan p
                    ON t.id_pelanggan = p.id_pelanggan
                INNER JOIN ps
                    ON t.id_ps = ps.id_ps
                ORDER BY t.id_transaksi DESC
                LIMIT :batas";

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(
            ':batas',
            $limit,
            PDO::PARAM_INT
        );

        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Membuat transaksi penyewaan
    public function create(array $data): bool
    {
        try {

            $this->db->beginTransaction();

            // Mengunci dan mengambil data PlayStation
            $sqlPs = "SELECT
                        id_ps,
                        tarif_per_jam,
                        status
                      FROM ps
                      WHERE id_ps = :id_ps
                      FOR UPDATE";

            $stmtPs = $this->db->prepare($sqlPs);

            $stmtPs->execute([
                'id_ps' => $data['id_ps']
            ]);

            $ps = $stmtPs->fetch(PDO::FETCH_ASSOC);

            if (!$ps) {
                throw new RuntimeException(
                    'PlayStation tidak ditemukan.'
                );
            }

            if ($ps['status'] !== 'tersedia') {
                throw new RuntimeException(
                    'PlayStation sedang tidak tersedia.'
                );
            }

            // Mengambil tarif dari database
            $tarif = (float) $ps['tarif_per_jam'];

            if ($tarif <= 0) {
                throw new RuntimeException(
                    'Tarif PlayStation tidak valid.'
                );
            }

            // Mengambil durasi penyewaan
            $durasiJam = (int) $data['durasi_jam'];

            if ($durasiJam < 1 || $durasiJam > 24) {
                throw new RuntimeException(
                    'Durasi penyewaan harus 1 sampai 24 jam.'
                );
            }

            // Menghitung durasi dalam menit
            $durasiMenit = $durasiJam * 60;

            // Menghitung total pembayaran
            $totalBayar = round(
                $tarif * $durasiJam,
                2
            );

            // Mengambil uang pelanggan
            $uangDibayar = round(
                (float) $data['uang_dibayar'],
                2
            );

            // Memeriksa kecukupan uang
            if ($uangDibayar < $totalBayar) {
                throw new RuntimeException(
                    'Uang pelanggan tidak mencukupi.'
                );
            }

            // Menghitung kembalian
            $kembalian = round(
                $uangDibayar - $totalBayar,
                2
            );

            // Mencatat waktu mulai dan rencana selesai
            $waktuMulai = new DateTimeImmutable();

            $waktuSelesai = $waktuMulai->modify(
                '+' . $durasiJam . ' hours'
            );

            // Menyimpan transaksi ke database
            $sql = "INSERT INTO transaksi (
                        id_user,
                        id_pelanggan,
                        id_ps,
                        tanggal_transaksi,
                        waktu_mulai,
                        waktu_rencana_selesai,
                        waktu_selesai,
                        durasi_menit,
                        total_bayar,
                        uang_dibayar,
                        kembalian,
                        metode_bayar,
                        status_bayar
                    ) VALUES (
                        :id_user,
                        :id_pelanggan,
                        :id_ps,
                        :tanggal_transaksi,
                        :waktu_mulai,
                        :waktu_rencana_selesai,
                        NULL,
                        :durasi_menit,
                        :total_bayar,
                        :uang_dibayar,
                        :kembalian,
                        :metode_bayar,
                        'lunas'
                    )";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                'id_user' => $data['id_user'],
                'id_pelanggan' => $data['id_pelanggan'],
                'id_ps' => $data['id_ps'],
                'tanggal_transaksi' => $waktuMulai->format('Y-m-d'),
                'waktu_mulai' => $waktuMulai->format('Y-m-d H:i:s'),
                'waktu_rencana_selesai' => $waktuSelesai->format('Y-m-d H:i:s'),
                'durasi_menit' => $durasiMenit,
                'total_bayar' => $totalBayar,
                'uang_dibayar' => $uangDibayar,
                'kembalian' => $kembalian,
                'metode_bayar' => $data['metode_bayar']
            ]);

            // Mengubah status PS menjadi dipakai
            $sqlUpdate = "UPDATE ps
                          SET status = 'dipakai'
                          WHERE id_ps = :id_ps
                          AND status = 'tersedia'";

            $stmtUpdate = $this->db->prepare($sqlUpdate);

            $stmtUpdate->execute([
                'id_ps' => $data['id_ps']
            ]);

            if ($stmtUpdate->rowCount() !== 1) {
                throw new RuntimeException(
                    'Status PlayStation gagal diperbarui.'
                );
            }

            $this->db->commit();

            return true;

        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    // Mencari transaksi berdasarkan ID
    public function getById(int $id): array|false
    {
        $sql = "SELECT
                    t.*,
                    u.nama AS nama_user,
                    p.nama AS nama_pelanggan,
                    p.no_hp,
                    p.alamat,
                    ps.kode_ps,
                    ps.tipe,
                    ps.tarif_per_jam
                FROM transaksi t
                INNER JOIN users u
                    ON t.id_user = u.id_user
                INNER JOIN pelanggan p
                    ON t.id_pelanggan = p.id_pelanggan
                INNER JOIN ps
                    ON t.id_ps = ps.id_ps
                WHERE t.id_transaksi = :id";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch();
    }

    // Menyelesaikan transaksi penyewaan
    public function selesaikanTransaksi(int $id): bool
    {
        try {

            $this->db->beginTransaction();

            // Mengunci data transaksi
            $sql = "SELECT
                        id_transaksi,
                        id_ps,
                        waktu_selesai
                    FROM transaksi
                    WHERE id_transaksi = :id
                    FOR UPDATE";

            $stmt = $this->db->prepare($sql);

            $stmt->execute([
                'id' => $id
            ]);

            $data = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$data) {
                throw new RuntimeException(
                    'Transaksi tidak ditemukan.'
                );
            }

            if ($data['waktu_selesai'] !== null) {
                throw new RuntimeException(
                    'Transaksi sudah diselesaikan.'
                );
            }

            // Mencatat waktu selesai aktual
            $sqlUpdate = "UPDATE transaksi
                          SET waktu_selesai = NOW()
                          WHERE id_transaksi = :id
                          AND waktu_selesai IS NULL";

            $stmtUpdate = $this->db->prepare($sqlUpdate);

            $stmtUpdate->execute([
                'id' => $id
            ]);

            if ($stmtUpdate->rowCount() !== 1) {
                throw new RuntimeException(
                    'Transaksi gagal diselesaikan.'
                );
            }

            // Mengembalikan status PS menjadi tersedia
            $sqlPs = "UPDATE ps
                      SET status = 'tersedia'
                      WHERE id_ps = :id_ps
                      AND status = 'dipakai'";

            $stmtPs = $this->db->prepare($sqlPs);

            $stmtPs->execute([
                'id_ps' => $data['id_ps']
            ]);

            if ($stmtPs->rowCount() !== 1) {
                throw new RuntimeException(
                    'Status PlayStation gagal diperbarui.'
                );
            }

            $this->db->commit();

            return true;

        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    // Memperbarui pembayaran transaksi
    public function updatePembayaran(
        int $id,
        string $metode,
        string $status
    ): bool {

        $statusValid = ['belum lunas', 'lunas'];

        if (!in_array($status, $statusValid, true)) {
            throw new InvalidArgumentException(
                'Status pembayaran tidak valid.'
            );
        }

        $metodeValid = ['tunai', 'transfer'];

        if (!in_array($metode, $metodeValid, true)) {
            throw new InvalidArgumentException(
                'Metode pembayaran tidak valid.'
            );
        }

        $sql = "UPDATE transaksi
                SET metode_bayar = :metode,
                    status_bayar = :status
                WHERE id_transaksi = :id
                AND waktu_selesai IS NOT NULL";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'metode' => $metode,
            'status' => $status,
            'id' => $id
        ]);
    }
}
