<?php

namespace App\Services;

use App\Models\Pengajuan;
use App\Models\TopikMandiri;

/**
 * Aturan bersama untuk kuota & penerimaan mahasiswa.
 */
class Bimbingan
{
    // Apakah mahasiswa sudah diterima pada suatu topik (dosen/mandiri) di periode ini?
    public static function sudahDiterima(int $mahasiswaId, int $periodeId): bool
    {
        $viaTopik = Pengajuan::where('mahasiswa_id', $mahasiswaId)->where('status', 'diterima')
            ->whereHas('topik', fn ($q) => $q->where('periode_id', $periodeId))->exists();

        $viaMandiri = TopikMandiri::where('mahasiswa_id', $mahasiswaId)->where('status', 'diterima')
            ->where('periode_id', $periodeId)->exists();

        return $viaTopik || $viaMandiri;
    }

    // Jumlah mahasiswa yang sudah diterima seorang dosen pada periode tertentu
    public static function bebanDosen(int $dosenId, int $periodeId): int
    {
        $viaTopik = Pengajuan::where('status', 'diterima')
            ->whereHas('topik', fn ($q) => $q->where('dosen_id', $dosenId)->where('periode_id', $periodeId))->count();

        $viaMandiri = TopikMandiri::where('dosen_id', $dosenId)->where('periode_id', $periodeId)->where('status', 'diterima')->count();

        return $viaTopik + $viaMandiri;
    }
}
