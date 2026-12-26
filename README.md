# Sistem Informasi Rental PS

Aplikasi web untuk mengelola usaha rental PlayStation: data pelanggan, data unit PS,
transaksi penyewaan, dan laporan keuangan. Dibangun dengan PHP (arsitektur MVC), PDO,
dan MySQL.

## Fitur

- Login dan logout dengan dua jenis pengguna: **admin** dan **kasir**
- Pengelolaan data pelanggan
- Pengelolaan data unit PS (tipe, tarif per jam, status tersedia / dipakai / servis)
- Transaksi penyewaan: mulai sewa, selesaikan sewa, hitung durasi dan total bayar,
  catat pembayaran, dan cetak struk
- Laporan keuangan per periode
- Dashboard ringkasan: total pelanggan, unit PS, transaksi, dan pendapatan

## Hak akses

| Modul            | Admin                      | Kasir                                |
|------------------|----------------------------|--------------------------------------|
| Pelanggan        | Tambah, ubah, hapus, lihat | Lihat (dan tambah pelanggan baru)    |
| Data PS          | Tambah, ubah, hapus, lihat | Tidak ada akses                      |
| Transaksi        | Kelola penuh               | Tambah, selesaikan, bayar, lihat     |
| Laporan keuangan | Buat, lihat, cetak         | Lihat                                |

## Teknologi

- PHP 8 dengan pola Model-View-Controller
- PDO (prepared statement) dan MySQL / MariaDB
- HTML, CSS, dan JavaScript

## Kebutuhan

- Laragon atau XAMPP (PHP 8.0 atau lebih baru, MySQL / MariaDB)
- Browser modern

## Instalasi

1. Salin atau clone proyek ke folder web server:
   - Laragon: `C:\laragon\www\rental-playstation`
   - XAMPP: `C:\xampp\htdocs\rental-playstation`
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin, lalu import `database/db_rental_ps.sql`.
   File ini membuat database `db_rental_ps` beserta data contoh.
4. Periksa `config/database.php` (bawaan Laragon: user `root`, tanpa password).
5. Buka `http://localhost/rental-playstation/index.php?page=login`.

## Akun contoh

| Username | Password | Role  |
|----------|----------|-------|
| admin    | password | admin |
| kasir    | password | kasir |

Akun ini hanya untuk pengujian. Ganti password sebelum aplikasi dipakai sungguhan.

## Struktur folder

```
rental-playstation/
├── config/        koneksi database (database.php)
├── controllers/   logika aplikasi per modul
├── models/        query PDO per tabel
├── middleware/    pemeriksaan login dan role
├── views/         tampilan (layouts, auth, dashboard, pelanggan, ps, transaksi, laporan)
├── public/        css, js, dan folder uploads
├── database/      db_rental_ps.sql
├── docs_hki/      dokumen pendukung HKI
├── index.php      front controller dan routing
└── README.md
```

## Basis data

Enam tabel: `users`, `pelanggan`, `ps`, `transaksi`, `laporan_keuangan`, `detail_laporan`.
Relasi dijaga dengan foreign key, sehingga pelanggan, PS, atau pengguna yang sudah
memiliki transaksi tidak dapat dihapus.

## Keamanan

- Query memakai PDO prepared statement
- Kata sandi disimpan dalam bentuk hash (`password_hash` / `password_verify`)
- ID sesi diganti setelah login (`session_regenerate_id`)
- Proses sewa dan selesai sewa berjalan dalam transaksi database dengan penguncian
  baris, sehingga satu PS tidak dapat disewa dua kali bersamaan