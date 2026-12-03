<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PengajuanPembimbing as Pengajuan;
use Illuminate\Http\Request;

class PengajuanPembimbingApiController extends Controller
{
    public function index()
    {
        return response()->json(['status' => true, 'message' => 'List semua data pengajuan', 'data' => Pengajuan::all()], 200);
    }

    public function show($id)
    {
        $data = Pengajuan::find($id);
        if (!$data) return response()->json(['status' => false, 'message' => 'Data tidak ditemukan'], 404);
        return response()->json(['status' => true, 'message' => 'Detail data pengajuan', 'data' => $data], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_mhs' => 'required',
            'nim_mhs' => 'required',
            'judul_ta' => 'required',
            'dosen_pilih' => 'required',
        ]);

        $data = Pengajuan::create([
            'nama_mhs' => $request->nama_mhs,
            'nim_mhs' => $request->nim_mhs,
            'judul_ta' => $request->judul_ta,
            'dosen_pilih' => $request->dosen_pilih,
            'waktu_submit' => now(),
        ]);

        return response()->json(['status' => true, 'message' => 'Data pengajuan berhasil ditambahkan', 'data' => $data], 201);
    }

    public function update(Request $request, $id)
    {
        $data = Pengajuan::find($id);
        if (!$data) return response()->json(['status' => false, 'message' => 'Data tidak ditemukan'], 404);
        $data->update($request->only(['nama_mhs', 'nim_mhs', 'judul_ta', 'dosen_pilih', 'status']));
        return response()->json(['status' => true, 'message' => 'Data pengajuan berhasil diupdate', 'data' => $data], 200);
    }

    public function destroy($id)
    {
        $data = Pengajuan::find($id);
        if (!$data) return response()->json(['status' => false, 'message' => 'Data tidak ditemukan'], 404);
        $data->delete();
        return response()->json(['status' => true, 'message' => 'Data pengajuan berhasil dihapus'], 200);
    }
}
