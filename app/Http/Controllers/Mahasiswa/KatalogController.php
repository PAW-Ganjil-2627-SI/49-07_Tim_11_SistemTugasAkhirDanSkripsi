<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\BidangMinat;
use App\Models\Pengajuan;
use App\Models\Periode;
use App\Models\TopikDosen;
use App\Services\Bimbingan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KatalogController extends Controller
{
    private const MAKS_MENUNGGU = 3;

    public function index(Request $request)
    {
        $periode = Periode::aktifSaja();

        // Daftar bidang minat yang tersedia (aktif) beserta jumlah topik aktifnya
        $bidangs = BidangMinat::where('aktif', true)
            ->withCount(['topik as topik_aktif_count' => fn ($q) => $q->where('status', 'aktif')->where('periode_id', $periode?->id ?? 0)])
            ->orderBy('nama')->get();

        $query = TopikDosen::with(['dosen', 'bidangMinat', 'periode'])
            ->withCount(['pengajuans as terisi_count' => fn ($q) => $q->where('status', 'diterima')])
            ->where('status', 'aktif')
            ->where('periode_id', $periode?->id ?? 0);

        // Filter: bidang minat, nama dosen, kata kunci, dan kuota tersedia
        if ($request->filled('bidang')) {
            $query->where('bidang_minat_id', $request->bidang);
        }
        if ($request->filled('dosen')) {
            $nama = $request->dosen;
            $query->whereHas('dosen', fn ($q) => $q->where('nama', 'like', "%$nama%"));
        }
        if ($request->filled('q')) {
            $kw = $request->q;
            $query->where(fn ($q) => $q->where('judul', 'like', "%$kw%")->orWhere('deskripsi', 'like', "%$kw%"));
        }
        if ($request->boolean('tersedia')) {
            $query->whereRaw('kuota > (select count(*) from pengajuans where pengajuans.topik_dosen_id = topik_dosens.id and pengajuans.status = ?)', ['diterima']);
        }

        $pengajuanSaya = Pengajuan::where('mahasiswa_id', Auth::id())->get()->keyBy('topik_dosen_id');

        return view('mahasiswa.katalog.index', [
            'periode' => $periode,
            'bidangs' => $bidangs,
            'items' => $query->orderBy('judul')->get(),
            'pengajuanSaya' => $pengajuanSaya,
            'sudahDiterima' => $periode ? Bimbingan::sudahDiterima(Auth::id(), $periode->id) : false,
        ]);
    }

    // Mengambil topik dosen (Apply)
    public function apply(Request $request, TopikDosen $topik)
    {
        $topik->load('periode');
        $mhs = Auth::id();

        if (! $topik->periode->dibuka()) {
            return back()->with('error', 'Periode pendaftaran topik sedang tidak dibuka.');
        }
        if ($topik->status !== 'aktif') {
            return back()->with('error', 'Topik ini tidak sedang dibuka.');
        }
        if ($topik->sisaKuota() < 1) {
            return back()->with('error', 'Kuota topik ini sudah penuh.');
        }
        if (Bimbingan::sudahDiterima($mhs, $topik->periode_id)) {
            return back()->with('error', 'Anda sudah diterima pada sebuah topik di periode ini.');
        }

        $ada = Pengajuan::where('topik_dosen_id', $topik->id)->where('mahasiswa_id', $mhs)->first();
        if ($ada && in_array($ada->status, ['menunggu', 'diterima', 'ditolak'])) {
            return back()->with('error', 'Anda sudah pernah mengajukan topik ini (status: ' . $ada->status . ').');
        }

        $menunggu = Pengajuan::where('mahasiswa_id', $mhs)->where('status', 'menunggu')->count();
        if ($menunggu >= self::MAKS_MENUNGGU) {
            return back()->with('error', 'Maksimal ' . self::MAKS_MENUNGGU . ' pengajuan yang berstatus menunggu. Batalkan salah satu terlebih dahulu.');
        }

        $data = $request->validate(['catatan' => ['nullable', 'string', 'max:500']]);
        if ($ada) { // sebelumnya dibatalkan -> ajukan ulang
            $ada->update(['status' => 'menunggu', 'catatan' => $data['catatan'] ?? null]);
        } else {
            Pengajuan::create(['topik_dosen_id' => $topik->id, 'mahasiswa_id' => $mhs, 'status' => 'menunggu', 'catatan' => $data['catatan'] ?? null]);
        }

        return redirect()->route('mahasiswa.pengajuan.index')->with('success', 'Pengajuan topik "' . $topik->judul . '" berhasil dikirim.');
    }
}
