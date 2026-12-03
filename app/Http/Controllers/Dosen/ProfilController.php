<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\BidangMinat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    public function edit()
    {
        $dosen = Auth::user();
        return view('dosen.profil', [
            'bidangs' => BidangMinat::where('aktif', true)->orderBy('nama')->get(),
            'terpilih' => $dosen->bidangMinats->keyBy('id'),
        ]);
    }

    // Mengatur profil bidang minat dosen
    public function update(Request $request)
    {
        $request->validate([
            'bidang' => ['nullable', 'array'],
            'bidang.*' => ['exists:bidang_minats,id'],
            'profil' => ['nullable', 'array'],
            'profil.*' => ['nullable', 'string', 'max:500'],
        ]);

        $sync = [];
        foreach ((array) $request->input('bidang', []) as $id) {
            $sync[$id] = ['profil' => $request->input("profil.$id")];
        }
        Auth::user()->bidangMinats()->sync($sync);

        return back()->with('success', 'Profil bidang minat berhasil disimpan.');
    }
}
