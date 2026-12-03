<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopikDosen extends Model
{
    protected $table = 'topik_dosens';
    protected $fillable = ['dosen_id', 'bidang_minat_id', 'periode_id', 'judul', 'deskripsi', 'kuota', 'status', 'catatan_moderasi'];

    public function dosen()
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    public function bidangMinat()
    {
        return $this->belongsTo(BidangMinat::class, 'bidang_minat_id');
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class, 'periode_id');
    }

    public function pengajuans()
    {
        return $this->hasMany(Pengajuan::class, 'topik_dosen_id');
    }

    // Jumlah mahasiswa yang sudah diterima
    public function terisi(): int
    {
        return $this->pengajuans()->where('status', 'diterima')->count();
    }

    public function sisaKuota(): int
    {
        return max(0, $this->kuota - $this->terisi());
    }
}
