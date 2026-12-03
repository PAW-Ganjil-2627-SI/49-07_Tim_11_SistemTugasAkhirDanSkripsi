<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Services\Bimbingan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengajuanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengajuan::with(['topik.bidangMinat', 'topik.periode', 'mahasiswa'])
            ->whereHas('topik', fn ($q) => $q->where('dosen_id', Auth::id()));

        $status = $request->input('status', 'menunggu');
        if ($status !== 'semua') {
            $query->where('status', $status);
        }

        return view('dosen.pengajuan.index', ['items' => $query->latest()->get(), 'status' => $status]);
    }

    // Terima (Approve)
    public function approve(Pengajuan $pengajuan)
    {
        $pengajuan->load('topik.periode');
        $this->pastikanMilik($pengajuan);
        $topik = $pengajuan->topik;

        if ($pengajuan->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }
        if ($topik->sisaKuota() < 1) {
            return back()->with('error', 'Kuota topik sudah penuh. Naikkan kuota terlebih dahulu bila ingin menerima.');
        }
        if (Bimbingan::sudahDiterima($pengajuan->mahasiswa_id, $topik->periode_id)) {
            return back()->with('error', 'Mahasiswa ini sudah diterima pada topik lain di periode yang sama.');
        }
        if (Bimbingan::bebanDosen(Auth::id(), $topik->periode_id) >= $topik->periode->kuota_maks_dosen) {
            return back()->with('error', "Batas bimbingan Anda pada periode ini ({$topik->periode->kuota_maks_dosen} mahasiswa) sudah tercapai.");
        }

        DB::transaction(function () use ($pengajuan, $topik) {
            $pengajuan->update(['status' => 'diterima']);
            // Pengajuan lain milik mahasiswa yang sama di periode ini otomatis dibatalkan
            Pengajuan::where('mahasiswa_id', $pengajuan->mahasiswa_id)
                ->where('id', '!=', $pengajuan->id)->where('status', 'menunggu')
                ->whereHas('topik', fn ($q) => $q->where('periode_id', $topik->periode_id))
                ->update(['status' => 'dibatalkan', 'catatan' => 'Otomatis dibatalkan karena Anda diterima pada topik lain.']);
        });

        return back()->with('success', 'Mahasiswa ' . $pengajuan->mahasiswa->nama . ' diterima.');
    }

    // Tolak (Reject)
    public function reject(Request $request, Pengajuan $pengajuan)
    {
        $this->pastikanMilik($pengajuan);
        if ($pengajuan->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }
        $data = $request->validate(['catatan' => ['nullable', 'string', 'max:500']]);
        $pengajuan->update(['status' => 'ditolak', 'catatan' => $data['catatan'] ?? null]);

        return back()->with('success', 'Pengajuan ' . $pengajuan->mahasiswa->nama . ' ditolak.');
    }

    private function pastikanMilik(Pengajuan $pengajuan): void
    {
        abort_unless($pengajuan->topik->dosen_id === Auth::id(), 403, 'Pengajuan ini bukan untuk topik Anda.');
    }
}
