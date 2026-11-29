@extends('layouts.app')
@section('title', $item->exists ? 'Edit Periode' : 'Tambah Periode')
@section('content')
<div class="pagehead"><h1>{{ $item->exists ? 'Edit' : 'Tambah' }} Periode &amp; Kuota</h1></div>
<div class="card" style="max-width:720px">
    <form action="{{ $item->exists ? route('admin.periode.update', $item) : route('admin.periode.store') }}" method="POST">
        @csrf @if($item->exists) @method('PUT') @endif
        <div class="field">
            <label for="nama">Nama Periode</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama', $item->nama) }}" placeholder="contoh: Ganjil 2026/2027" required>
        </div>
        <div class="row">
            <div class="field"><label for="tanggal_mulai">Tanggal Mulai</label>
                <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ old('tanggal_mulai', optional($item->tanggal_mulai)->format('Y-m-d')) }}" required></div>
            <div class="field"><label for="tanggal_selesai">Tanggal Selesai</label>
                <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ old('tanggal_selesai', optional($item->tanggal_selesai)->format('Y-m-d')) }}" required></div>
        </div>
        <div class="row">
            <div class="field"><label for="kuota_maks_topik">Kuota Maksimal per Topik</label>
                <input type="number" min="1" id="kuota_maks_topik" name="kuota_maks_topik" value="{{ old('kuota_maks_topik', $item->kuota_maks_topik) }}" required>
                <div class="hint">Batas atas kuota yang boleh ditetapkan dosen pada satu topik.</div></div>
            <div class="field"><label for="kuota_maks_dosen">Kuota Maksimal Bimbingan per Dosen</label>
                <input type="number" min="1" id="kuota_maks_dosen" name="kuota_maks_dosen" value="{{ old('kuota_maks_dosen', $item->kuota_maks_dosen) }}" required>
                <div class="hint">Total mahasiswa yang dapat diterima seorang dosen pada periode ini.</div></div>
        </div>
        <div class="field">
            <label class="check"><input type="checkbox" name="aktif" value="1" {{ old('aktif', $item->aktif) ? 'checked' : '' }}> Jadikan periode aktif (periode lain otomatis nonaktif)</label>
        </div>
        <button class="btn" type="submit">Simpan</button>
        <a href="{{ route('admin.periode.index') }}" class="btn ghost">Batal</a>
    </form>
</div>
@endsection
