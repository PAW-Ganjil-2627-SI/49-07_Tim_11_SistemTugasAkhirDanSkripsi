<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel users gabungan untuk tiga modul.
 *  - Modul Topik & Bidang Minat (Rasya): login dengan username, kolom nama.
 *  - Modul Pengajuan Pembimbing (Aksa) & Data Mahasiswa (Fatih): login dengan email.
 * Role: admin | dosen | mahasiswa | staff
 *
 * Aman dijalankan di database lama: kalau tabel users sudah ada,
 * migration ini hanya menambahkan kolom yang belum ada.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->string('username', 50)->nullable()->unique();
                $table->string('email')->nullable()->unique();
                $table->string('password');
                $table->string('role', 20)->default('mahasiswa');
                $table->rememberToken();
            });
        } else {
            Schema::table('users', function (Blueprint $table) {
                if (! Schema::hasColumn('users', 'username')) {
                    $table->string('username', 50)->nullable()->unique();
                }
                if (! Schema::hasColumn('users', 'email')) {
                    $table->string('email')->nullable()->unique();
                }
                if (! Schema::hasColumn('users', 'role')) {
                    $table->string('role', 20)->default('mahasiswa');
                }
                if (! Schema::hasColumn('users', 'remember_token')) {
                    $table->rememberToken();
                }
            });
        }

        if (! Schema::hasTable('password_reset_tokens')) {
            Schema::create('password_reset_tokens', function (Blueprint $table) {
                $table->string('email')->primary();
                $table->string('token');
                $table->timestamp('created_at')->nullable();
            });
        }

        if (! Schema::hasTable('sessions')) {
            Schema::create('sessions', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->foreignId('user_id')->nullable()->index();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->longText('payload');
                $table->integer('last_activity')->index();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
