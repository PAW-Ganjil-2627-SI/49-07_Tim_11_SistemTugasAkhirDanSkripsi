<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopikMandiri extends Model
{
    protected $table = 'topik_mandiris';
    protected $fillable = ['mahasiswa_id', 'dosen_id', 'bidang_minat_id', 'periode_id', 'judul', 'deskripsi', 'status', 'catatan_dosen'];

    public function mahasiswa()
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }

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
}
