<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BidangMinat;
use App\Models\Periode;
use App\Models\TopikDosen;
use App\Models\User;
use Illuminate\Http\Request;

class TopikModerasiController extends Controller
{
    // Monitoring seluruh topik dosen
    public function index(Request $request)
    {
        $query = TopikDosen::with(['dosen', 'bidangMinat', 'periode'])
            ->withCount(['pengajuans as terisi_count' => fn ($q) => $q->where('status', 'diterima')])
            ->withCount(['pengajuans as menunggu_count' => fn ($q) => $q->where('status', 'menunggu')]);

        if ($request->filled('q')) {
            $query->where('judul', 'like', '%' . $request->q . '%');
        }
        if ($request->filled('bidang')) {
            $query->where('bidang_minat_id', $request->bidang);
        }
        if ($request->filled('periode')) {
            $query->where('periode_id', $request->periode);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return view('admin.topik.index', [
            'items' => $query->latest()->get(),
            'bidangs' => BidangMinat::orderBy('nama')->get(),
            'periodes' => Periode::orderByDesc('tanggal_mulai')->get(),
            'ringkas' => [
                'total' => TopikDosen::count(),
                'aktif' => TopikDosen::where('status', 'aktif')->count(),
                'nonaktif' => TopikDosen::where('status', 'nonaktif')->count(),
                'ditangguhkan' => TopikDosen::where('status', 'ditangguhkan')->count(),
            ],
        ]);
    }

    public function show(TopikDosen $topik)
    {
        $topik->load(['dosen', 'bidangMinat', 'periode', 'pengajuans.mahasiswa']);
        return view('admin.topik.show', compact('topik'));
    }

    // Moderasi: tangguhkan (wajib alasan) atau aktifkan kembali
    public function updateStatus(Request $request, TopikDosen $topik)
    {
        $data = $request->validate([
            'status' => ['required', 'in:aktif,ditangguhkan'],
            'catatan_moderasi' => ['required_if:status,ditangguhkan', 'nullable', 'string', 'max:500'],
        ], [
            'catatan_moderasi.required_if' => 'Alasan penangguhan wajib diisi.',
        ]);

        $topik->update([
            'status' => $data['status'],
            'catatan_moderasi' => $data['status'] === 'ditangguhkan' ? $data['catatan_moderasi'] : null,
        ]);

        return back()->with('success', $data['status'] === 'ditangguhkan' ? 'Topik ditangguhkan.' : 'Topik diaktifkan kembali.');
    }

    public function destroy(TopikDosen $topik)
    {
        $topik->delete(); // pengajuan terkait ikut terhapus (cascade)
        return redirect()->route('admin.topik.index')->with('success', 'Topik berhasil dihapus.');
    }
}
