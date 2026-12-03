@extends('layouts.app')
@section('title', $pengajuan->exists ? 'Edit Pengajuan' : 'Ajukan Pembimbing')
@section('content')
@include('pembimbing.subnav')
<div class="pagehead"><h1>{{ $pengajuan->exists ? 'Formulir Ubah Data Pengajuan' : 'Formulir Pengajuan Pembimbing' }}</h1></div>

@if($daftar_dosen->isEmpty())
    <div class="alert warn">Belum ada data dosen. <a href="{{ route('pembimbing.dosen.create') }}"><b>Tambahkan dosen</b></a> terlebih dahulu.</div>
@endif

<div class="card" style="max-width:680px">
    <form action="{{ $pengajuan->exists ? route('pembimbing.pengajuan.update', $pengajuan->id) : route('pembimbing.pengajuan.store') }}" method="POST">
        @csrf @if($pengajuan->exists) @method('PUT') @endif
        <div class="field">
            <label for="nama_mahasiswa">Nama Mahasiswa</label>
            <input type="text" id="nama_mahasiswa" name="nama_mahasiswa" value="{{ old('nama_mahasiswa', $pengajuan->nama_mhs) }}" placeholder="Masukkan nama lengkap" required>
        </div>
        <div class="field">
            <label for="nim">NIM</label>
            <input type="text" id="nim" name="nim" value="{{ old('nim', $pengajuan->nim_mhs) }}" placeholder="Masukkan NIM" required>
        </div>
        <div class="field">
            <label for="judul_ta">Rencana Judul Tugas Akhir</label>
            <textarea id="judul_ta" name="judul_ta" rows="3" placeholder="Masukkan rencana judul" required>{{ old('judul_ta', $pengajuan->judul_ta) }}</textarea>
        </div>
        <div class="field">
            <label for="dosen_pembimbing">Pilih Dosen Pembimbing</label>
            <select id="dosen_pembimbing" name="dosen_pembimbing" required>
                <option value="" disabled {{ old('dosen_pembimbing', $pengajuan->dosen_pilih) ? '' : 'selected' }}>-- Pilih Dosen --</option>
                @foreach($daftar_dosen as $dosen)
                    <option value="{{ $dosen->nama }}" {{ old('dosen_pembimbing', $pengajuan->dosen_pilih) === $dosen->nama ? 'selected' : '' }}>{{ $dosen->nama }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn" type="submit">{{ $pengajuan->exists ? 'Simpan Perubahan' : 'Kirim Berkas Pengajuan' }}</button>
        <a href="{{ route('pembimbing.pengajuan.index') }}" class="btn ghost">Batal</a>
    </form>
</div>
@endsection
