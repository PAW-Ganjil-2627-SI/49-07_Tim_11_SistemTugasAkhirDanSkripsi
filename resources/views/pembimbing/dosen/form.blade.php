@extends('layouts.app')
@section('title', $dosen->exists ? 'Edit Dosen' : 'Tambah Dosen')
@section('content')
@include('pembimbing.subnav')
<div class="pagehead"><h1>{{ $dosen->exists ? 'Formulir Edit Data Dosen' : 'Formulir Tambah Dosen Pembimbing' }}</h1></div>
<div class="card" style="max-width:680px">
    <form action="{{ $dosen->exists ? route('pembimbing.dosen.update', $dosen->id) : route('pembimbing.dosen.store') }}" method="POST">
        @csrf @if($dosen->exists) @method('PUT') @endif
        <div class="field">
            <label for="nama_dosen">Nama Lengkap Dosen &amp; Gelar</label>
            <input type="text" id="nama_dosen" name="nama_dosen" value="{{ old('nama_dosen', $dosen->nama) }}" placeholder="Contoh: Dr. Andi Pratama, S.Kom., M.Kom." required>
        </div>
        <button class="btn" type="submit">{{ $dosen->exists ? 'Perbarui Data' : 'Simpan Dosen' }}</button>
        <a href="{{ route('pembimbing.dosen.index') }}" class="btn ghost">Batal</a>
    </form>
</div>
@endsection
