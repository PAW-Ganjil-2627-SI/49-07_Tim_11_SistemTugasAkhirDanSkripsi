<?php

namespace Database\Seeders;

use App\Models\BidangMinat;
use App\Models\DaftarDosen;
use App\Models\Mahasiswa;
use App\Models\PengajuanPembimbing;
use App\Models\Periode;
use App\Models\TopikDosen;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===== Akun demo (password: "password") =====
        $akun = [
            ['admin1', 'Admin Sistem', 'admin'],
            ['dosen1', 'Dr. Budi Santoso', 'dosen'],
            ['dosen2', 'Dr. Siti Rahma', 'dosen'],
            ['mahasiswa1', 'Mahasiswa Satu', 'mahasiswa'],
            ['mahasiswa2', 'Mahasiswa Dua', 'mahasiswa'],
        ];
        foreach ($akun as [$username, $nama, $role]) {
            User::updateOrCreate(['username' => $username], ['nama' => $nama, 'password' => 'password', 'role' => $role]);
        }

        // Akun staff baru (role untuk modul Pengajuan Pembimbing & Data Mahasiswa)
        User::updateOrCreate(['username' => 'staff1'], ['nama' => 'Staff Akademik', 'password' => 'password', 'role' => 'staff']);

        // Akun dari modul Data Mahasiswa (login dengan email). Role "petugas" disatukan menjadi "staff".
        User::updateOrCreate(['email' => 'admin@mail.com'], ['nama' => 'Administrator', 'password' => 'password', 'role' => 'admin']);
        User::updateOrCreate(['email' => 'petugas@mail.com'], ['nama' => 'Petugas Kampus', 'password' => 'password', 'role' => 'staff']);

        // ===== Data contoh (hanya diisi bila tabel masih kosong) =====
        if (BidangMinat::count() === 0) {
            $bidang = collect([
                ['Kecerdasan Buatan', 'Machine learning, deep learning, NLP, dan computer vision.'],
                ['Sistem Informasi', 'Perancangan dan pengembangan sistem informasi organisasi.'],
                ['Data & Analitik', 'Data warehouse, business intelligence, dan analitik data.'],
                ['Jaringan & Keamanan', 'Keamanan siber, jaringan komputer, dan IoT.'],
            ])->map(fn ($b) => BidangMinat::create(['nama' => $b[0], 'deskripsi' => $b[1], 'aktif' => true]));
        } else {
            $bidang = BidangMinat::orderBy('id')->get();
        }

        $periode = Periode::first() ?? Periode::create([
            'nama' => 'Ganjil 2026/2027',
            'tanggal_mulai' => now()->subMonth()->toDateString(),
            'tanggal_selesai' => now()->addMonths(3)->toDateString(),
            'kuota_maks_topik' => 5,
            'kuota_maks_dosen' => 8,
            'aktif' => true,
        ]);

        if (TopikDosen::count() === 0) {
            $d1 = User::where('username', 'dosen1')->first();
            $d2 = User::where('username', 'dosen2')->first();
            $topik = [
                [$d1, 0, 'Klasifikasi Citra Medis dengan Deep Learning', 'Membangun model CNN untuk klasifikasi citra rontgen dan mengevaluasi akurasinya.', 2],
                [$d1, 0, 'Analisis Sentimen Ulasan Aplikasi Berbahasa Indonesia', 'Penerapan NLP dan model transformer untuk analisis sentimen ulasan aplikasi.', 3],
                [$d2, 1, 'Rancang Bangun Sistem Informasi Akademik Berbasis Web', 'Pengembangan SIAKAD dengan framework Laravel dan pengujian usability.', 3],
                [$d2, 2, 'Perancangan Data Warehouse untuk Penjualan Retail', 'Pemodelan dimensional dan dashboard BI untuk data penjualan retail.', 1],
                [$d1, 3, 'Deteksi Intrusi Jaringan Menggunakan Machine Learning', 'Klasifikasi trafik jaringan untuk mendeteksi serangan pada dataset publik.', 2],
            ];
            foreach ($topik as [$dosen, $idx, $judul, $desk, $kuota]) {
                TopikDosen::create([
                    'dosen_id' => $dosen->id, 'bidang_minat_id' => $bidang[$idx]->id, 'periode_id' => $periode->id,
                    'judul' => $judul, 'deskripsi' => $desk, 'kuota' => $kuota, 'status' => 'aktif',
                ]);
            }
        }

        // ===== Contoh data modul Pengajuan Dosen Pembimbing (Aksa) =====
        if (DaftarDosen::count() === 0) {
            foreach (['Dr. Andi Pratama, S.Kom., M.Kom.', 'Dr. Rina Kusuma, S.T., M.T.', 'Budi Hartono, S.Kom., M.Sc.'] as $nama) {
                DaftarDosen::create(['nama' => $nama, 'nidn' => '-', 'jabatan' => '-', 'keahlian' => '-', 'bidang_riset' => '-', 'topik' => '-']);
            }
        }
        if (PengajuanPembimbing::count() === 0) {
            PengajuanPembimbing::create([
                'nama_mhs' => 'Mahasiswa Satu', 'nim_mhs' => '102022500001',
                'judul_ta' => 'Sistem Rekomendasi Topik Skripsi Berbasis Content-Based Filtering',
                'dosen_pilih' => 'Dr. Andi Pratama, S.Kom., M.Kom.', 'waktu_submit' => now(),
            ]);
        }

        // ===== Contoh data modul Data Mahasiswa (Fatih) =====
        if (Mahasiswa::count() === 0) {
            Mahasiswa::create(['nim' => '102022500001', 'nama' => 'Mahasiswa Satu', 'angkatan' => '2022', 'sks' => 120, 'status' => 'Aktif TA']);
            Mahasiswa::create(['nim' => '102022500002', 'nama' => 'Mahasiswa Dua', 'angkatan' => '2022', 'sks' => 112, 'status' => 'Cuti']);
        }
    }
}
