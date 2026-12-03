<?php

namespace App\Http\Controllers\DataMahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Modul Data Mahasiswa – Muhammad Fatih Wicaksono (Individu C).
 */
class MahasiswaController extends Controller
{
    private function aturan(?int $abaikanId = null): array
    {
        return [
            'nim'      => ['required', 'string', 'max:30', Rule::unique('mahasiswa', 'nim')->ignore($abaikanId)],
            'nama'     => ['required', 'string', 'max:255'],
            'angkatan' => ['required', 'digits:4'],
            'sks'      => ['required', 'integer', 'min:0', 'max:200'],
            'status'   => ['required', Rule::in(['Aktif TA', 'Cuti'])],
        ];
    }

    private function pesan(): array
    {
        return [
            'nim.unique'      => 'NIM sudah terdaftar.',
            'angkatan.digits' => 'Angkatan harus 4 digit tahun, contoh 2023.',
        ];
    }

    public function index()
    {
        $dataMahasiswa = Mahasiswa::orderBy('nim')->get();

        return view('data-mahasiswa.index', compact('dataMahasiswa'));
    }

    public function create()
    {
        return view('data-mahasiswa.form', ['mahasiswa' => new Mahasiswa()]);
    }

    public function store(Request $request)
    {
        Mahasiswa::create($request->validate($this->aturan(), $this->pesan()));

        return redirect()->route('data-mahasiswa.index')->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    public function show($nim)
    {
        $mahasiswa = Mahasiswa::where('nim', $nim)->firstOrFail();

        return view('data-mahasiswa.show', compact('mahasiswa'));
    }

    public function edit($nim)
    {
        $mahasiswa = Mahasiswa::where('nim', $nim)->firstOrFail();

        return view('data-mahasiswa.form', compact('mahasiswa'));
    }

    public function update(Request $request, $nim)
    {
        $mahasiswa = Mahasiswa::where('nim', $nim)->firstOrFail();
        $mahasiswa->update($request->validate($this->aturan($mahasiswa->id), $this->pesan()));

        return redirect()->route('data-mahasiswa.index')->with('success', 'Data mahasiswa berhasil diubah!');
    }

    public function destroy($nim)
    {
        Mahasiswa::where('nim', $nim)->firstOrFail()->delete();

        return redirect()->route('data-mahasiswa.index')->with('success', 'Data mahasiswa berhasil dihapus!');
    }
}
