@extends('layouts.app')
@section('title', $item->exists ? 'Revisi Topik Mandiri' : 'Ajukan Topik Mandiri')
@section('content')
<div class="pagehead"><h1>{{ $item->exists ? 'Edit / Revisi' : 'Ajukan' }} Topik Mandiri</h1></div>
@if($item->status === 'revisi')<div class="alert warn"><b>Catatan dosen:</b> {{ $item->catatan_dosen }}</div>@endif
<div class="card" style="max-width:760px">
    <form action="{{ $item->exists ? route('mahasiswa.mandiri.update', $item) : route('mahasiswa.mandiri.store') }}" method="POST">
        @csrf @if($item->exists) @method('PUT') @endif
        <div class="field"><label for="judul">Judul Topik</label><input type="text" id="judul" name="judul" value="{{ old('judul', $item->judul) }}" required></div>
        <div class="row">
            <div class="field"><label for="bidang_minat_id">Bidang Minat</label>
                <select id="bidang_minat_id" name="bidang_minat_id" required><option value="">-- pilih --</option>
                    @foreach($bidangs as $b)<option value="{{ $b->id }}" @selected(old('bidang_minat_id', $item->bidang_minat_id) == $b->id)>{{ $b->nama }}</option>@endforeach</select></div>
            <div class="field"><label for="dosen_id">Calon Pembimbing</label>
                <select id="dosen_id" name="dosen_id" required><option value="">-- pilih dosen --</option>
                    @foreach($dosens as $d)<option value="{{ $d->id }}" @selected(old('dosen_id', $item->dosen_id) == $d->id)>{{ $d->nama }}</option>@endforeach</select></div>
        </div>
        <div class="field"><label for="deskripsi">Deskripsi Topik</label>
            <textarea id="deskripsi" name="deskripsi" required placeholder="Latar belakang, rumusan masalah, dan metode singkat">{{ old('deskripsi', $item->deskripsi) }}</textarea></div>
        <button class="btn" type="submit">{{ $item->exists ? 'Kirim Ulang' : 'Kirim Usulan' }}</button>
        <a href="{{ route('mahasiswa.mandiri.index') }}" class="btn ghost">Batal</a>
    </form>
</div>
@endsection
