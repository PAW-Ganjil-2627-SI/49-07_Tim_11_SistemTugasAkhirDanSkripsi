<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Bidang Minat (dikelola Admin)
        Schema::create('bidang_minats', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->unique();
            $table->text('deskripsi')->nullable();
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        // Periode & aturan kuota (dikelola Admin)
        Schema::create('periodes', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->unsignedSmallInteger('kuota_maks_topik')->default(5);   // batas kuota per topik
            $table->unsignedSmallInteger('kuota_maks_dosen')->default(10);  // batas total mahasiswa diterima per dosen
            $table->boolean('aktif')->default(false);
            $table->timestamps();
        });

        // Profil bidang minat dosen (pivot dosen <-> bidang minat)
        // dosen_id merujuk users.id (tanpa foreign key agar cocok dengan tipe id tabel users yang sudah ada)
        Schema::create('bidang_minat_dosen', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('dosen_id')->index();
            $table->foreignId('bidang_minat_id')->constrained('bidang_minats')->cascadeOnDelete();
            $table->text('profil')->nullable();
            $table->timestamps();
            $table->unique(['dosen_id', 'bidang_minat_id']);
        });

        // Topik penelitian yang ditawarkan dosen
        Schema::create('topik_dosens', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('dosen_id')->index();
            $table->foreignId('bidang_minat_id')->constrained('bidang_minats')->restrictOnDelete();
            $table->foreignId('periode_id')->constrained('periodes')->restrictOnDelete();
            $table->string('judul', 200);
            $table->text('deskripsi');
            $table->unsignedSmallInteger('kuota')->default(1);
            $table->string('status', 20)->default('aktif');      // aktif | nonaktif | ditangguhkan (moderasi admin)
            $table->text('catatan_moderasi')->nullable();
            $table->timestamps();
        });

        // Pengajuan mahasiswa ke topik dosen (Apply)
        Schema::create('pengajuans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('topik_dosen_id')->constrained('topik_dosens')->cascadeOnDelete();
            $table->unsignedBigInteger('mahasiswa_id')->index();
            $table->string('status', 20)->default('menunggu');   // menunggu | diterima | ditolak | dibatalkan
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->unique(['topik_dosen_id', 'mahasiswa_id']);
        });

        // Topik mandiri usulan mahasiswa
        Schema::create('topik_mandiris', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('mahasiswa_id')->index();
            $table->unsignedBigInteger('dosen_id')->index();      // calon pembimbing
            $table->foreignId('bidang_minat_id')->constrained('bidang_minats')->restrictOnDelete();
            $table->foreignId('periode_id')->constrained('periodes')->restrictOnDelete();
            $table->string('judul', 200);
            $table->text('deskripsi');
            $table->string('status', 20)->default('menunggu');   // menunggu | diterima | revisi | ditolak
            $table->text('catatan_dosen')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('topik_mandiris');
        Schema::dropIfExists('pengajuans');
        Schema::dropIfExists('topik_dosens');
        Schema::dropIfExists('bidang_minat_dosen');
        Schema::dropIfExists('periodes');
        Schema::dropIfExists('bidang_minats');
    }
};
