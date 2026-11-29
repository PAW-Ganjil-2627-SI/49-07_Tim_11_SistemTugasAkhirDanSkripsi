<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Periode extends Model
{
    protected $table = 'periodes';
    protected $fillable = ['nama', 'tanggal_mulai', 'tanggal_selesai', 'kuota_maks_topik', 'kuota_maks_dosen', 'aktif'];
    protected $casts = ['aktif' => 'boolean', 'tanggal_mulai' => 'date', 'tanggal_selesai' => 'date'];

    // Periode yang sedang aktif dan masih dalam rentang tanggal
    public static function berjalan(): ?self
    {
        return static::where('aktif', true)
            ->whereDate('tanggal_mulai', '<=', now())
            ->whereDate('tanggal_selesai', '>=', now())
            ->first();
    }

    // Periode yang ditandai aktif (tanpa memeriksa tanggal)
    public static function aktifSaja(): ?self
    {
        return static::where('aktif', true)->first();
    }

    public function dibuka(): bool
    {
        return $this->aktif && now()->between($this->tanggal_mulai->startOfDay(), $this->tanggal_selesai->endOfDay());
    }

    public function topik()
    {
        return $this->hasMany(TopikDosen::class, 'periode_id');
    }
}
