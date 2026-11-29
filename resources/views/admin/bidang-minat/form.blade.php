@extends('layouts.app')
@section('title', $item->exists ? 'Edit Bidang Minat' : 'Tambah Bidang Minat')
@section('content')
<div class="pagehead"><h1>{{ $item->exists ? 'Edit' : 'Tambah' }} Bidang Minat</h1></div>
<div class="card" style="max-width:680px">
    <form action="{{ $item->exists ? route('admin.bidang-minat.update', $item) : route('admin.bidang-minat.store') }}" method="POST">
        @csrf @if($item->exists) @method('PUT') @endif
        <div class="field">
            <label for="nama">Nama Bidang Minat</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama', $item->nama) }}" required>
        </div>
        <div class="field">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi">{{ old('deskripsi', $item->deskripsi) }}</textarea>
        </div>
        <div class="field">
            <label class="check"><input type="checkbox" name="aktif" value="1" {{ old('aktif', $item->aktif) ? 'checked' : '' }}> Aktif (tampil di katalog mahasiswa)</label>
        </div>
        <button class="btn" type="submit">Simpan</button>
        <a href="{{ route('admin.bidang-minat.index') }}" class="btn ghost">Batal</a>
    </form>
</div>
@endsection
