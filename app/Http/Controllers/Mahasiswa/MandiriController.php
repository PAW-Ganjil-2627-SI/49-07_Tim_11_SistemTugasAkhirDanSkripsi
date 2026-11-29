<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\BidangMinat;
use App\Models\Periode;
use App\Models\TopikMandiri;
use App\Models\User;
use App\Services\Bimbingan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MandiriController extends Controller
{
    private const MAKS_AKTIF = 2;

    public function index()
    {
        $items = TopikMandiri::with(['dosen', 'bidangMinat', 'periode'])->where('mahasiswa_id', Auth::id())->latest()->get();
        return view('mahasiswa.mandiri.index', compact('items'));
    }

    public function create()
    {
        $periode = Periode::aktifSaja();
        if (! $periode || ! $periode->dibuka()) {
            return redirect()->route('mahasiswa.mandiri.index')->with('error', 'Periode pengajuan topik sedang tidak dibuka.');
        }
        return view('mahasiswa.mandiri.form', $this->formData(new TopikMandiri()));
    }

    public function store(Request $request)
    {
        $periode = Periode::aktifSaja();
        if (! $periode || ! $periode->dibuka()) {
            return back()->with('error', 'Periode pengajuan topik sedang tidak dibuka.');
        }
        if (Bimbingan::sudahDiterima(Auth::id(), $periode->id)) {
            return back()->with('error', 'Anda sudah diterima pada sebuah topik di periode ini.');
        }
        $aktif = TopikMandiri::where('mahasiswa_id', Auth::id())->where('periode_id', $periode->id)->whereIn('status', ['menunggu', 'revisi'])->count();
        if ($aktif >= self::MAKS_AKTIF) {
            return back()->with('error', 'Maksimal ' . self::MAKS_AKTIF . ' usulan topik mandiri yang masih diproses pada satu periode.');
        }

        TopikMandiri::create($this->validated($request) + [
            'mahasiswa_id' => Auth::id(), 'periode_id' => $periode->id, 'status' => 'menunggu',
        ]);

        return redirect()->route('mahasiswa.mandiri.index')->with('success', 'Usulan topik mandiri berhasil dikirim ke calon pembimbing.');
    }

    public function edit(TopikMandiri $mandiri)
    {
        $this->pastikanBisaDiubah($mandiri);
        return view('mahasiswa.mandiri.form', $this->formData($mandiri));
    }

    // Update: setelah revisi, usulan kembali berstatus menunggu
    public function update(Request $request, TopikMandiri $mandiri)
    {
        $this->pastikanBisaDiubah($mandiri);
        $mandiri->update($this->validated($request) + ['status' => 'menunggu']);

        return redirect()->route('mahasiswa.mandiri.index')->with('success', 'Usulan topik diperbarui dan dikirim ulang ke dosen.');
    }

    private function pastikanBisaDiubah(TopikMandiri $mandiri): void
    {
        abort_unless($mandiri->mahasiswa_id === Auth::id(), 403, 'Usulan ini bukan milik Anda.');
        abort_unless(in_array($mandiri->status, ['menunggu', 'revisi']), 403, 'Usulan yang sudah diterima/ditolak tidak dapat diubah.');
    }

    private function formData(TopikMandiri $item): array
    {
        return [
            'item' => $item,
            'bidangs' => BidangMinat::where('aktif', true)->orWhere('id', $item->bidang_minat_id)->orderBy('nama')->get(),
            'dosens' => User::where('role', 'dosen')->orderBy('nama')->get(),
        ];
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'bidang_minat_id' => ['required', 'exists:bidang_minats,id'],
            'dosen_id' => ['required', 'exists:users,id,role,dosen'],
            'deskripsi' => ['required', 'string', 'max:3000'],
        ], ['dosen_id.exists' => 'Calon pembimbing tidak valid.']);
    }
}
