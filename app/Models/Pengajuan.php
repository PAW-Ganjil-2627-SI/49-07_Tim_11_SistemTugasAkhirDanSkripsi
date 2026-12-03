<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    protected $table = 'pengajuans';
    protected $fillable = ['topik_dosen_id', 'mahasiswa_id', 'status', 'catatan'];

    public function topik()
    {
        return $this->belongsTo(TopikDosen::class, 'topik_dosen_id');
    }

    public function mahasiswa()
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }
}
