<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Modul Data Mahasiswa (Muhammad Fatih Wicaksono – Individu C).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('mahasiswa')) {
            Schema::create('mahasiswa', function (Blueprint $table) {
                $table->id();
                $table->string('nim')->unique();
                $table->string('nama');
                $table->string('angkatan')->nullable();
                $table->integer('sks')->default(0);
                $table->string('status')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswa');
    }
};
