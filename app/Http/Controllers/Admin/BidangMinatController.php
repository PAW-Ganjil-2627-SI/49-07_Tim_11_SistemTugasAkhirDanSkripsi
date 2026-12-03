<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BidangMinat;
use App\Models\TopikMandiri;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BidangMinatController extends Controller
{
    public function index()
    {
        $items = BidangMinat::withCount(['topik', 'dosens'])->orderBy('nama')->get();
        return view('admin.bidang-minat.index', compact('items'));
    }

    public function create()
    {
        return view('admin.bidang-minat.form', ['item' => new BidangMinat(['aktif' => true])]);
    }

    public function store(Request $request)
    {
        BidangMinat::create($this->validated($request));
        return redirect()->route('admin.bidang-minat.index')->with('success', 'Bidang minat berhasil ditambahkan.');
    }

    public function edit(BidangMinat $bidangMinat)
    {
        return view('admin.bidang-minat.form', ['item' => $bidangMinat]);
    }

    public function update(Request $request, BidangMinat $bidangMinat)
    {
        $bidangMinat->update($this->validated($request, $bidangMinat->id));
        return redirect()->route('admin.bidang-minat.index')->with('success', 'Bidang minat berhasil diperbarui.');
    }

    public function destroy(BidangMinat $bidangMinat)
    {
        $dipakai = $bidangMinat->topik()->count() + TopikMandiri::where('bidang_minat_id', $bidangMinat->id)->count();
        if ($dipakai > 0) {
            return back()->with('error', 'Bidang minat tidak dapat dihapus karena sudah dipakai oleh topik. Nonaktifkan saja bila tidak ingin ditampilkan.');
        }
        $bidangMinat->delete();
        return redirect()->route('admin.bidang-minat.index')->with('success', 'Bidang minat berhasil dihapus.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('bidang_minats', 'nama')->ignore($ignoreId)],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ]);
        $data['aktif'] = $request->boolean('aktif');
        return $data;
    }
}
