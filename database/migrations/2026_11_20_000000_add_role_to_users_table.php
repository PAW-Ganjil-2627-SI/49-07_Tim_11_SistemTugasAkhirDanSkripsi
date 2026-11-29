<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Menambahkan kolom role pada tabel users (admin / dosen / mahasiswa)
    public function up(): void
    {
        // Jika tabel users belum ada, buat sekaligus dengan kolom role
        if (! Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->string('username')->unique();
                $table->string('password');
                $table->string('role')->default('dosen');
            });
            return;
        }

        // Jika sudah ada, cukup tambahkan kolom role
        if (! Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role')->default('dosen')->after('password');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }
    }
};
