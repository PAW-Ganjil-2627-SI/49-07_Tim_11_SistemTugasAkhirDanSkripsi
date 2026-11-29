# Modul Topik & Bidang Minat (Laravel + MySQL / Laragon)

## Menjalankan
1. Nyalakan Laragon (Start All) dan pastikan database `tugasakhir` ada.
2. Pastikan ekstensi `pdo_mysql` aktif (Laragon > PHP > Extensions).
3. Di folder project:
   ```
   composer install
   php artisan migrate
   php artisan db:seed
   php artisan serve
   ```
   JANGAN pakai `migrate:fresh` (akan menghapus tabel users lama).
4. Buka http://127.0.0.1:8000

## Akun demo (password: `password`)
| Role | Username |
|------|----------|
| Admin | admin1 |
| Dosen | dosen1, dosen2 |
| Mahasiswa | mahasiswa1, mahasiswa2 (atau daftar lewat /register) |

`db:seed` mengatur ulang password akun demo di atas menjadi `password`.

## Tabel baru
bidang_minats, periodes, bidang_minat_dosen, topik_dosens, pengajuans, topik_mandiris
(tabel users lama tidak diubah).
