<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\BidangMinat;
use App\Models\Periode;
use App\Models\TopikDosen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TopikController extends Controller
{
    public function index()
    {
        $items = TopikDosen::with(['bidangMinat', 'periode'])
            ->withCount(['pengajuans as terisi_count' => fn ($q) => $q->where('status', 'diterima')])
            ->withCount(['pengajuans as menunggu_count' => fn ($q) => $q->where('status', 'menunggu')])
            ->where('dosen_id', Auth::id())->latest()->get();

        return view('dosen.topik.index', ['items' => $items, 'periode' => Periode::aktifSaja()]);
    }

    public function create()
    {
        $periode = Periode::aktifSaja();
        if (! $periode) {
            return redirect()->route('dosen.topik.index')->with('error', 'Belum ada periode aktif. Hubungi admin untuk mengaktifkan periode.');
        }
        return view('dosen.topik.form', [
            'item' => new TopikDosen(['kuota' => 1, 'status' => 'aktif']),
            'periode' => $periode,
            'bidangs' => BidangMinat::where('aktif', true)->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $periode = Periode::aktifSaja();
        if (! $periode) {
            return back()->with('error', 'Belum ada periode aktif.');
        }
        $data = $this->validated($request, $periode);
        TopikDosen::create($data + ['dosen_id' => Auth::id(), 'periode_id' => $periode->id, 'status' => $request->input('status') === 'nonaktif' ? 'nonaktif' : 'aktif']);

        return redirect()->route('dosen.topik.index')->with('success', 'Topik berhasil ditambahkan.');
    }

    public function edit(TopikDosen $topik)
    {
        $this->pastikanMilik($topik);
        return view('dosen.topik.form', [
            'item' => $topik,
            'periode' => $topik->periode,
            'bidangs' => BidangMinat::where('aktif', true)->orWhere('id', $topik->bidang_minat_id)->orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, TopikDosen $topik)
    {
        $this->pastikanMilik($topik);
        $data = $this->validated($request, $topik->periode, $topik->terisi());
        if ($topik->status !== 'ditangguhkan') {
            $data['status'] = $request->input('status') === 'nonaktif' ? 'nonaktif' : 'aktif';
        }
        $topik->update($data);

        return redirect()->route('dosen.topik.index')->with('success', 'Topik berhasil diperbarui.');
    }

    // Mengatur kuota per topik (dari tabel daftar topik)
    public function updateKuota(Request $request, TopikDosen $topik)
    {
        $this->pastikanMilik($topik);
        $maks = $topik->periode->kuota_maks_topik;
        $min = max(1, $topik->terisi());
        $data = $request->validate(['kuota' => ['required', 'integer', 'min:' . $min, 'max:' . $maks]], [
            'kuota.min' => "Kuota tidak boleh kurang dari jumlah mahasiswa yang sudah diterima ($min).",
            'kuota.max' => "Kuota maksimal per topik pada periode ini adalah $maks.",
        ]);
        $topik->update($data);

        return back()->with('success', 'Kuota topik "' . $topik->judul . '" diubah menjadi ' . $data['kuota'] . '.');
    }

    public function destroy(TopikDosen $topik)
    {
        $this->pastikanMilik($topik);
        if ($topik->pengajuans()->whereIn('status', ['menunggu', 'diterima'])->exists()) {
            return back()->with('error', 'Topik tidak dapat dihapus karena masih memiliki pengajuan menunggu/diterima. Nonaktifkan saja topiknya.');
        }
        $topik->delete();
        return back()->with('success', 'Topik berhasil dihapus.');
    }

    private function pastikanMilik(TopikDosen $topik): void
    {
        abort_unless($topik->dosen_id === Auth::id(), 403, 'Topik ini bukan milik Anda.');
    }

    private function validated(Request $request, Periode $periode, int $min = 1): array
    {
        $min = max(1, $min);
        return $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'bidang_minat_id' => ['required', 'exists:bidang_minats,id'],
            'deskripsi' => ['required', 'string', 'max:3000'],
            'kuota' => ['required', 'integer', 'min:' . $min, 'max:' . $periode->kuota_maks_topik],
        ], [
            'kuota.max' => "Kuota maksimal per topik pada periode ini adalah {$periode->kuota_maks_topik}.",
            'kuota.min' => "Kuota tidak boleh kurang dari jumlah mahasiswa yang sudah diterima ($min).",
        ]);
    }
}
