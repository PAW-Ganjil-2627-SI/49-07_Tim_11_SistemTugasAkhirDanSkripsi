<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\DaftarDosen;
use App\Models\PengajuanPembimbing;
use Illuminate\Http\Request;

/**
 * Modul Pengajuan Dosen Pembimbing – Muhammad Laksmana Kartanegara (Individu B).
 */
class PengajuanController extends Controller
{
    private function aturan(): array
    {
        return [
            'nama_mahasiswa'   => 'required|string|max:255',
            'nim'              => 'required|string|max:50',
            'judul_ta'         => 'required|string',
            'dosen_pembimbing' => 'required|string|max:255',
        ];
    }

    public function index()
    {
        $pengajuans = PengajuanPembimbing::orderByDesc('id')->get();
        return view('pembimbing.pengajuan.index', compact('pengajuans'));
    }

    public function create()
    {
        $daftar_dosen = DaftarDosen::orderBy('nama')->get();
        return view('pembimbing.pengajuan.form', ['pengajuan' => new PengajuanPembimbing(), 'daftar_dosen' => $daftar_dosen]);
    }

    public function store(Request $request)
    {
        $request->validate($this->aturan());

        PengajuanPembimbing::create([
            'nama_mhs'     => $request->nama_mahasiswa,
            'nim_mhs'      => $request->nim,
            'judul_ta'     => $request->judul_ta,
            'dosen_pilih'  => $request->dosen_pembimbing,
            'waktu_submit' => now(),
        ]);

        return redirect()->route('pembimbing.pengajuan.index')->with('success', 'Berkas pengajuan pembimbing berhasil dikirim!');
    }

    public function edit($id)
    {
        $pengajuan = PengajuanPembimbing::findOrFail($id);
        $daftar_dosen = DaftarDosen::orderBy('nama')->get();
        return view('pembimbing.pengajuan.form', compact('pengajuan', 'daftar_dosen'));
    }

    public function update(Request $request, $id)
    {
        $request->validate($this->aturan());

        PengajuanPembimbing::findOrFail($id)->update([
            'nama_mhs'    => $request->nama_mahasiswa,
            'nim_mhs'     => $request->nim,
            'judul_ta'    => $request->judul_ta,
            'dosen_pilih' => $request->dosen_pembimbing,
        ]);

        return redirect()->route('pembimbing.pengajuan.index')->with('success', 'Data pengajuan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        PengajuanPembimbing::findOrFail($id)->delete();

        return redirect()->route('pembimbing.pengajuan.index')->with('success', 'Berkas pengajuan berhasil dihapus!');
    }
}
