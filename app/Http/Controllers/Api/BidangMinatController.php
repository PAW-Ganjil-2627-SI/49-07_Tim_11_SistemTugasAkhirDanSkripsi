<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BidangMinat;
use App\Models\TopikMandiri;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BidangMinatController extends Controller
{
    public function index()
    {
        $data = BidangMinat::orderBy('id')->get();
        return response()->json([
            'success' => true,
            'message' => 'Daftar bidang minat berhasil diambil.',
            'total' => $data->count(),
            'data' => $data,
        ]);
    }

    public function show(int $id)
    {
        $item = BidangMinat::find($id);
        if (! $item) {
            return $this->notFound();
        }
        return response()->json(['success' => true, 'message' => 'Detail bidang minat berhasil diambil.', 'data' => $item]);
    }

    public function store(Request $request)
    {
        $item = BidangMinat::create($this->validated($request));
        return response()->json(['success' => true, 'message' => 'Bidang minat berhasil ditambahkan.', 'data' => $item], 201);
    }

    public function update(Request $request, int $id)
    {
        $item = BidangMinat::find($id);
        if (! $item) {
            return $this->notFound();
        }
        $item->update($this->validated($request, $item->id));
        return response()->json(['success' => true, 'message' => 'Bidang minat berhasil diperbarui.', 'data' => $item->fresh()]);
    }

    public function destroy(int $id)
    {
        $item = BidangMinat::find($id);
        if (! $item) {
            return $this->notFound();
        }
        $dipakai = $item->topik()->count() + TopikMandiri::where('bidang_minat_id', $item->id)->count();
        if ($dipakai > 0) {
            return response()->json(['success' => false, 'message' => 'Bidang minat tidak dapat dihapus karena sudah dipakai oleh topik.'], 409);
        }
        $item->delete();
        return response()->json(['success' => true, 'message' => 'Bidang minat berhasil dihapus.']);
    }

    private function notFound()
    {
        return response()->json(['success' => false, 'message' => 'Bidang minat tidak ditemukan.'], 404);
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100', Rule::unique('bidang_minats', 'nama')->ignore($ignoreId)],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'aktif' => ['nullable', 'boolean'],
        ]);
        $data['aktif'] = $data['aktif'] ?? true;
        return $data;
    }
}