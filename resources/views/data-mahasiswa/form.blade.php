@extends('layouts.app')
@section('title', $mahasiswa->exists ? 'Edit Data Mahasiswa' : 'Tambah Mahasiswa')
@section('content')
<div class="pagehead"><h1>{{ $mahasiswa->exists ? 'Edit Data Mahasiswa' : 'Formulir Registrasi Mahasiswa TA' }}</h1></div>
<div class="card" style="max-width:680px">
    <form action="{{ $mahasiswa->exists ? route('data-mahasiswa.update', $mahasiswa->nim) : route('data-mahasiswa.store') }}" method="POST">
        @csrf @if($mahasiswa->exists) @method('PUT') @endif
        <div class="field">
            <label for="nim">Nomor Induk Mahasiswa (NIM)</label>
            <input type="text" id="nim" name="nim" value="{{ old('nim', $mahasiswa->nim) }}" placeholder="Contoh: 102022500248" required>
        </div>
        <div class="field">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama', $mahasiswa->nama) }}" placeholder="Masukkan nama mahasiswa" required>
        </div>
        <div class="row">
            <div class="field">
                <label for="angkatan">Angkatan</label>
                <input type="number" id="angkatan" name="angkatan" value="{{ old('angkatan', $mahasiswa->angkatan) }}" placeholder="Contoh: 2023" required>
            </div>
            <div class="field">
                <label for="sks">Total SKS Lulus</label>
                <input type="number" id="sks" name="sks" min="0" value="{{ old('sks', $mahasiswa->sks) }}" placeholder="Contoh: 140" required>
            </div>
        </div>
        <div class="field">
            <label for="status">Status Keaktifan</label>
            <select id="status" name="status" required>
                <option value="" disabled {{ old('status', $mahasiswa->status) ? '' : 'selected' }}>Pilih Status</option>
                @foreach(['Aktif TA', 'Cuti'] as $s)
                    <option value="{{ $s }}" {{ old('status', $mahasiswa->status) === $s ? 'selected' : '' }}>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn" type="submit">{{ $mahasiswa->exists ? 'Update Data' : 'Simpan Data' }}</button>
        <a href="{{ route('data-mahasiswa.index') }}" class="btn ghost">Batal</a>
    </form>
</div>
@endsection
