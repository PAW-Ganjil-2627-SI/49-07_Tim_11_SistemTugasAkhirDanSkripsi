<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Modul Pengajuan Dosen Pembimbing (Muhammad Laksmana Kartanegara – Individu B).
 *
 * Model aslinya memakai tabel daftar_dosen & pengajuan_pembimbing, tetapi migration
 * aslinya membuat tabel lain (dosens & pengajuans). Tabel "pengajuans" juga bentrok
 * dengan modul Topik & Bidang Minat, jadi migration lama diganti dengan yang ini.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('daftar_dosen')) {
            Schema::create('daftar_dosen', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->string('nidn', 30)->nullable();
                $table->string('jabatan', 100)->nullable();
                $table->string('keahlian')->nullable();
                $table->string('bidang_riset')->nullable();
                $table->string('topik')->nullable();
            });
        }

        if (! Schema::hasTable('pengajuan_pembimbing')) {
            Schema::create('pengajuan_pembimbing', function (Blueprint $table) {
                $table->id();
                $table->string('nama_mhs');
                $table->string('nim_mhs', 50);
                $table->text('judul_ta');
                $table->string('dosen_pilih');
                $table->string('status', 20)->default('Pending');
                $table->dateTime('waktu_submit')->nullable();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_pembimbing');
        Schema::dropIfExists('daftar_dosen');
    }
};
