<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Periode;
use Illuminate\Http\Request;

class PeriodeController extends Controller
{
    public function index()
    {
        $items = Periode::withCount('topik')->orderByDesc('tanggal_mulai')->get();
        return view('admin.periode.index', compact('items'));
    }

    public function create()
    {
        return view('admin.periode.form', ['item' => new Periode(['kuota_maks_topik' => 5, 'kuota_maks_dosen' => 10])]);
    }

    public function store(Request $request)
    {
        $periode = Periode::create($this->validated($request) + ['aktif' => false]);
        if ($request->boolean('aktif')) {
            $this->jadikanAktif($periode);
        }
        return redirect()->route('admin.periode.index')->with('success', 'Periode berhasil ditambahkan.');
    }

    public function edit(Periode $periode)
    {
        return view('admin.periode.form', ['item' => $periode]);
    }

    public function update(Request $request, Periode $periode)
    {
        $periode->update($this->validated($request));
        if ($request->boolean('aktif')) {
            $this->jadikanAktif($periode);
        } else {
            $periode->update(['aktif' => false]);
        }
        return redirect()->route('admin.periode.index')->with('success', 'Periode & kuota berhasil diperbarui.');
    }

    public function aktifkan(Periode $periode)
    {
        $this->jadikanAktif($periode);
        return back()->with('success', 'Periode "' . $periode->nama . '" sekarang aktif.');
    }

    public function destroy(Periode $periode)
    {
        if ($periode->topik()->exists()) {
            return back()->with('error', 'Periode tidak dapat dihapus karena sudah memiliki topik.');
        }
        $periode->delete();
        return back()->with('success', 'Periode berhasil dihapus.');
    }

    // Hanya satu periode yang boleh aktif dalam satu waktu
    private function jadikanAktif(Periode $periode): void
    {
        Periode::where('id', '!=', $periode->id)->update(['aktif' => false]);
        $periode->update(['aktif' => true]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'kuota_maks_topik' => ['required', 'integer', 'min:1', 'max:100'],
            'kuota_maks_dosen' => ['required', 'integer', 'min:1', 'max:200'],
        ]);
    }
}
