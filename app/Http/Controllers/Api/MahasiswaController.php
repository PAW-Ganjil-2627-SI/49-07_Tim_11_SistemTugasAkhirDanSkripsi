<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MahasiswaResource;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return MahasiswaResource::collection(Mahasiswa::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:255', 'unique:mahasiswa,nim'],
            'nama' => ['required', 'string', 'max:255'],
            'angkatan' => ['nullable', 'string', 'max:255'],
            'sks' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', 'string', 'max:255'],
        ]);

        $mahasiswa = Mahasiswa::create($validated);

        return (new MahasiswaResource($mahasiswa))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Mahasiswa $mahasiswa)
    {
        return new MahasiswaResource($mahasiswa);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:255', Rule::unique('mahasiswa', 'nim')->ignore($mahasiswa->id)],
            'nama' => ['required', 'string', 'max:255'],
            'angkatan' => ['nullable', 'string', 'max:255'],
            'sks' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', 'string', 'max:255'],
        ]);

        $mahasiswa->update($validated);

        return new MahasiswaResource($mahasiswa);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return response()->noContent();
    }
}