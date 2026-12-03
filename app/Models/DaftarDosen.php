<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Daftar dosen pembimbing untuk modul Pengajuan Pembimbing (Aksa).
 * Di modul aslinya bernama App\Models\Dosen.
 */
class DaftarDosen extends Model
{
    protected $table = 'daftar_dosen';

    public $timestamps = false;

    protected $fillable = ['nama', 'nidn', 'jabatan', 'keahlian', 'bidang_riset', 'topik'];
}
