@extends('layouts.app')
@section('title', $item->exists ? 'Edit Topik' : 'Tambah Topik')
@section('content')
<div class="pagehead"><h1>{{ $item->exists ? 'Edit' : 'Tambah' }} Topik Penelitian</h1><div class="muted">Periode: {{ $periode->nama }}</div></div>
<div class="card" style="max-width:760px">
    <form action="{{ $item->exists ? route('dosen.topik.update', $item) : route('dosen.topik.store') }}" method="POST">
        @csrf @if($item->exists) @method('PUT') @endif
        <div class="field"><label for="judul">Judul Topik</label>
            <input type="text" id="judul" name="judul" value="{{ old('judul', $item->judul) }}" required></div>
        <div class="row">
            <div class="field"><label for="bidang_minat_id">Bidang Minat</label>
                <select id="bidang_minat_id" name="bidang_minat_id" required>
                    <option value="">-- pilih --</option>
                    @foreach($bidangs as $b)<option value="{{ $b->id }}" @selected(old('bidang_minat_id', $item->bidang_minat_id) == $b->id)>{{ $b->nama }}</option>@endforeach
                </select></div>
            <div class="field"><label for="kuota">Kuota Mahasiswa</label>
                <input type="number" id="kuota" name="kuota" min="1" max="{{ $periode->kuota_maks_topik }}" value="{{ old('kuota', $item->kuota) }}" required>
                <div class="hint">Maksimal {{ $periode->kuota_maks_topik }} pada periode ini.</div></div>
        </div>
        <div class="field"><label for="deskripsi">Deskripsi Topik</label>
            <textarea id="deskripsi" name="deskripsi" required>{{ old('deskripsi', $item->deskripsi) }}</textarea></div>
        @if($item->status !== 'ditangguhkan')
        <div class="field"><label for="status">Status</label>
            <select id="status" name="status">
                <option value="aktif" @selected(old('status', $item->status) === 'aktif')>Aktif (tampil di katalog)</option>
                <option value="nonaktif" @selected(old('status', $item->status) === 'nonaktif')>Nonaktif (disembunyikan)</option>
            </select></div>
        @endif
        <button class="btn" type="submit">Simpan</button>
        <a href="{{ route('dosen.topik.index') }}" class="btn ghost">Batal</a>
    </form>
</div>
@endsection
