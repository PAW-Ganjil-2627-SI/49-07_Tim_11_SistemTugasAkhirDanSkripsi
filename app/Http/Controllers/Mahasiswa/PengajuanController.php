<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use Illuminate\Support\Facades\Auth;

class PengajuanController extends Controller
{
    // Memantau status pengajuan topik dosen
    public function index()
    {
        $items = Pengajuan::with(['topik.dosen', 'topik.bidangMinat', 'topik.periode'])
            ->where('mahasiswa_id', Auth::id())->latest()->get();

        return view('mahasiswa.pengajuan.index', compact('items'));
    }

    public function cancel(Pengajuan $pengajuan)
    {
        abort_unless($pengajuan->mahasiswa_id === Auth::id(), 403);
        if ($pengajuan->status !== 'menunggu') {
            return back()->with('error', 'Hanya pengajuan berstatus menunggu yang dapat dibatalkan.');
        }
        $pengajuan->update(['status' => 'dibatalkan']);

        return back()->with('success', 'Pengajuan dibatalkan.');
    }
}
