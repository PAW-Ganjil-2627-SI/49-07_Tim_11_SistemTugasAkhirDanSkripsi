<?php

namespace App\Http\Controllers\Pembimbing;

use App\Http\Controllers\Controller;
use App\Models\DaftarDosen;
use Illuminate\Http\Request;

/**
 * Daftar dosen untuk modul Pengajuan Dosen Pembimbing – Muhammad Laksmana Kartanegara (Individu B).
 */
class DosenController extends Controller
{
    public function index()
    {
        $daftar_dosen = DaftarDosen::orderBy('id')->get();
        return view('pembimbing.dosen.index', compact('daftar_dosen'));
    }

    public function create()
    {
        return view('pembimbing.dosen.form', ['dosen' => new DaftarDosen()]);
    }

    public function store(Request $request)
    {
        $request->validate(['nama_dosen' => 'required|string|max:255']);

        DaftarDosen::create([
            'nama'         => $request->nama_dosen,
            'nidn'         => '-',
            'jabatan'      => '-',
            'keahlian'     => '-',
            'bidang_riset' => '-',
            'topik'        => '-',
        ]);

        return redirect()->route('pembimbing.dosen.index')->with('success', 'Dosen pembimbing baru berhasil disimpan ke database!');
    }

    public function edit($id)
    {
        $dosen = DaftarDosen::findOrFail($id);
        return view('pembimbing.dosen.form', compact('dosen'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['nama_dosen' => 'required|string|max:255']);

        DaftarDosen::findOrFail($id)->update(['nama' => $request->nama_dosen]);

        return redirect()->route('pembimbing.dosen.index')->with('success', 'Data dosen berhasil diperbarui!');
    }

    public function destroy($id)
    {
        DaftarDosen::findOrFail($id)->delete();

        return redirect()->route('pembimbing.dosen.index')->with('success', 'Dosen berhasil dihapus dari database!');
    }
}
