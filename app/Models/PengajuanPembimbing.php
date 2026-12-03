<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Modul Pengajuan Dosen Pembimbing (Aksa).
 * Di modul aslinya bernama App\Models\Pengajuan; diganti nama karena
 * bentrok dengan App\Models\Pengajuan milik modul Topik & Bidang Minat.
 */
class PengajuanPembimbing extends Model
{
    protected $table = 'pengajuan_pembimbing';

    public $timestamps = false;

    protected $fillable = ['nama_mhs', 'nim_mhs', 'judul_ta', 'dosen_pilih', 'status', 'waktu_submit'];

    protected function casts(): array
    {
        return ['waktu_submit' => 'datetime'];
    }
}
