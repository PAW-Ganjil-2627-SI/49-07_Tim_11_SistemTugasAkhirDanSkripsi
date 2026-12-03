<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BidangMinat extends Model
{
    protected $table = 'bidang_minats';
    protected $fillable = ['nama', 'deskripsi', 'aktif'];
    protected $casts = ['aktif' => 'boolean'];

    public function topik()
    {
        return $this->hasMany(TopikDosen::class, 'bidang_minat_id');
    }

    public function dosens()
    {
        return $this->belongsToMany(User::class, 'bidang_minat_dosen', 'bidang_minat_id', 'dosen_id')->withPivot('profil');
    }
}
