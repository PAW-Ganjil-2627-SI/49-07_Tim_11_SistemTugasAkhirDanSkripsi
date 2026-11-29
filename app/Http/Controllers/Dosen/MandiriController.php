<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\TopikMandiri;
use App\Services\Bimbingan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MandiriController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'menunggu');
        $query = TopikMandiri::with(['mahasiswa', 'bidangMinat', 'periode'])->where('dosen_id', Auth::id());
        if ($status !== 'semua') {
            $query->where('status', $status);
        }

        return view('dosen.mandiri.index', ['items' => $query->latest()->get(), 'status' => $status]);
    }

    // Keputusan dosen: terima | revisi | tolak
    public function review(Request $request, TopikMandiri $mandiri)
    {
        abort_unless($mandiri->dosen_id === Auth::id(), 403, 'Usulan ini bukan ditujukan kepada Anda.');

        $data = $request->validate([
            'aksi' => ['required', 'in:terima,revisi,tolak'],
            'catatan_dosen' => ['required_if:aksi,revisi,tolak', 'nullable', 'string', 'max:1000'],
        ], [
            'catatan_dosen.required_if' => 'Catatan wajib diisi untuk revisi atau penolakan.',
        ]);

        if (! in_array($mandiri->status, ['menunggu', 'revisi'])) {
            return back()->with('error', 'Usulan ini sudah diputuskan.');
        }

        if ($data['aksi'] === 'terima') {
            $mandiri->load('periode');
            if (Bimbingan::sudahDiterima($mandiri->mahasiswa_id, $mandiri->periode_id)) {
                return back()->with('error', 'Mahasiswa ini sudah diterima pada topik lain di periode yang sama.');
            }
            if (Bimbingan::bebanDosen(Auth::id(), $mandiri->periode_id) >= $mandiri->periode->kuota_maks_dosen) {
                return back()->with('error', "Batas bimbingan Anda pada periode ini ({$mandiri->periode->kuota_maks_dosen} mahasiswa) sudah tercapai.");
            }
        }

        $status = ['terima' => 'diterima', 'revisi' => 'revisi', 'tolak' => 'ditolak'][$data['aksi']];
        $mandiri->update(['status' => $status, 'catatan_dosen' => $data['catatan_dosen'] ?? null]);

        return back()->with('success', 'Usulan topik "' . $mandiri->judul . '" ' . ['diterima' => 'diterima.', 'revisi' => 'dikembalikan untuk revisi.', 'ditolak' => 'ditolak.'][$status]);
    }
}
