@extends('layouts.app')
@section('title', 'Detail Mahasiswa')
@section('content')
<div class="pagehead"><h1>Detail Data Mahasiswa</h1></div>
<div class="card" style="max-width:680px">
    <table class="detail">
        <tr><th>Nomor Induk Mahasiswa (NIM)</th><td>{{ $mahasiswa->nim }}</td></tr>
        <tr><th>Nama Lengkap</th><td><b>{{ $mahasiswa->nama }}</b></td></tr>
        <tr><th>Angkatan</th><td>{{ $mahasiswa->angkatan }}</td></tr>
        <tr><th>Total SKS Lulus</th><td>{{ $mahasiswa->sks }}</td></tr>
        <tr><th>Status Keaktifan</th><td>@include('data-mahasiswa.status', ['status' => $mahasiswa->status])</td></tr>
    </table>
    <div style="margin-top:16px">
        <a href="{{ route('data-mahasiswa.edit', $mahasiswa->nim) }}" class="btn warn">Edit</a>
        <a href="{{ route('data-mahasiswa.index') }}" class="btn ghost">Kembali</a>
    </div>
</div>
@endsection
