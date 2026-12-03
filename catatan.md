# Catatan Penggabungan – Sistem Tugas Akhir & Skripsi (Kelompok 11, SI4907)

| Modul | Pemilik | Versi Laravel asal | URL di web gabungan |
|---|---|---|---|
| A. Topik & Bidang Minat | Mohamad Rasya Dharmawan (102022500276) | 13 | `/admin/...`, `/dosen/...`, `/mahasiswa/...` |
| B. Pengajuan Dosen Pembimbing | Muhammad Laksmana Kartanegara (102022500289) | 10 | `/pembimbing/...` (asli `/pengajuan/...`) |
| C. Data Mahasiswa | Muhammad Fatih Wicaksono (102022500248) | 12 | `/data-mahasiswa/...` (asli `/mahasiswa/...`) |

Web gabungan memakai **Laravel 13** (dari modul A), sehingga butuh **PHP 8.3 atau lebih baru**.

## Cara menjalankan

```bash
composer install
copy .env.example .env        # Linux/Mac: cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Bawaannya memakai SQLite (`database/database.sqlite`). Untuk MySQL, buat database **baru** (misalnya `tugasakhir_gabungan`), lalu ubah `DB_*` di `.env`. Jangan arahkan ke database lama yang masih dipakai, karena `migrate:fresh` menghapus semua tabel di database itu.

## Akun demo (semua password: `password`)

| Login | Role | Bisa membuka |
|---|---|---|
| `admin1` atau `admin@mail.com` | admin | Semua modul, termasuk hapus data |
| `staff1` atau `petugas@mail.com` | staff | Modul B & C (lihat, tambah, ubah) |
| `dosen1`, `dosen2` | dosen | Modul A (bagian dosen) |
| `mahasiswa1`, `mahasiswa2` | mahasiswa | Modul A (bagian mahasiswa) |

Satu form login menerima username maupun email. Registrasi (`/register`) hanya membuat akun mahasiswa.

## Konflik yang diselesaikan

1. **Tiga versi Laravel berbeda (10, 12, 13).** Kode modul B dan C dipindahkan ke struktur Laravel 13. File khusus Laravel 10 (`app/Http/Kernel.php`, `app/Console/Kernel.php`, `app/Exceptions/Handler.php`) tidak dipakai lagi.
2. **Tabel `users` berbeda.** Modul A memakai `nama` + `username`, sedangkan modul B & C memakai `name` + `email`. Sekarang tabelnya satu: `nama`, `username`, `email`, `password`, `role`. Model `User` juga punya `$user->name` sebagai alias `nama`.
3. **Tiga migration `add_role_to_users_table`.** Ketiganya digabung ke migration `users`. Kalau dibiarkan, akan error *duplicate column*.
4. **Role berbeda.** A: admin/dosen/mahasiswa, B: admin/staff, C: admin/petugas. Role `petugas` disatukan menjadi `staff`.
5. **Nama model `Pengajuan` dipakai dua modul.** Model milik modul B diganti nama menjadi `PengajuanPembimbing`, dan `Dosen` menjadi `DaftarDosen`.
6. **Tabel modul B tidak punya migration.** Model B memakai tabel `pengajuan_pembimbing` dan `daftar_dosen`, tetapi migration aslinya membuat `pengajuans` dan `dosens`. Tabel `pengajuans` itu juga bentrok dengan tabel modul A. Migration lama diganti dengan migration yang membuat tabel yang benar-benar dipakai.
7. **URL `/mahasiswa/{nim}` (modul C) bentrok dengan `/mahasiswa/katalog` (modul A).** Modul C dipindah ke `/data-mahasiswa`. Modul B dipindah ke `/pembimbing` supaya jelas.
8. **Modul A tidak punya migration `sessions`/`cache`**, padahal `.env` memakai driver database. Sekarang migration-nya sudah ditambahkan.
9. **Tampilan.** Modul B (CSS inline) dan C (Bootstrap CDN) dipindah ke layout modul A supaya seragam. Footer otomatis menampilkan identitas pemilik modul yang sedang dibuka.
10. **Perbaikan kecil supaya tidak error:**
    - Modul C sekarang menolak NIM duplikat dengan pesan. Sebelumnya muncul error 500.
    - API update modul B hanya menerima kolom yang dikenal.
    - Halaman register modul B dihapus karena siapa pun bisa mendaftar sebagai admin.
    - File sisa yang tidak terpakai dihapus: migration `topiks`/`topik_barus` dan view `show-dosen`.

## API (tanpa login, sesuai modul asli)

- `/api/bidang-minat` – modul A
- `/api/pengajuan-pembimbing` – modul B (asli `/api/pengajuan`)
- `/api/mahasiswa` – modul C

## Pengujian

```bash
php artisan test
```

`tests/Feature/IntegrasiModulTest.php` menguji:
- login keenam akun;
- setiap halaman GET dibuka oleh setiap role;
- hak akses antar-role;
- tidak ada bentrokan URL;
- CRUD modul B & C;
- alur apply–approve modul A;
- API ketiga modul;
- seeder yang dijalankan ulang.
