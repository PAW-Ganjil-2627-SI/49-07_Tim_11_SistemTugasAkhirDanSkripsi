@extends('layouts.app')
@section('title', 'Topik Mandiri Mahasiswa')
@section('content')
<div class="pagehead"><div><h1>Topik Mandiri Mahasiswa</h1><div class="muted">Usulan topik dari mahasiswa yang memilih Anda sebagai calon pembimbing.</div></div></div>
<div class="card">
    <form method="GET" class="filter">
        <div class="field" style="max-width:240px"><label>Status</label>
            <select name="status" onchange="this.form.submit()">
                @foreach(['menunggu'=>'Menunggu','revisi'=>'Menunggu revisi mahasiswa','diterima'=>'Diterima','ditolak'=>'Ditolak','semua'=>'Semua'] as $k=>$v)<option value="{{ $k }}" @selected($status === $k)>{{ $v }}</option>@endforeach
            </select></div>
    </form>
</div>
@forelse($items as $m)
    <div class="topik">
        <div style="display:flex;justify-content:space-between;flex-wrap:wrap">
            <h3>{{ $m->judul }}</h3>@include('partials.badge', ['s' => $m->status])
        </div>
        <div class="meta"><span>&#128100; {{ $m->mahasiswa->nama ?? '-' }}</span><span>&#127991; {{ $m->bidangMinat->nama }}</span><span>&#128197; {{ $m->periode->nama }}</span></div>
        <p style="white-space:pre-line;margin:0 0 10px">{{ $m->deskripsi }}</p>
        @if($m->catatan_dosen)<div class="alert info small">Catatan Anda: {{ $m->catatan_dosen }}</div>@endif
        @if($m->status === 'menunggu')
            <form action="{{ route('dosen.mandiri.review', $m) }}" method="POST">
                @csrf @method('PATCH')
                <div class="field"><label>Catatan (wajib untuk revisi / tolak)</label><input type="text" name="catatan_dosen" placeholder="contoh: Mohon perjelas rumusan masalah dan metode"></div>
                <button class="btn sm ok" name="aksi" value="terima">Terima</button>
                <button class="btn sm warn" name="aksi" value="revisi">Minta Revisi</button>
                <button class="btn sm bad" name="aksi" value="tolak">Tolak</button>
            </form>
        @elseif($m->status === 'revisi')
            <div class="muted small">Menunggu mahasiswa memperbaiki deskripsi topik.</div>
        @endif
    </div>
@empty
    <div class="card empty">Tidak ada usulan topik mandiri.</div>
@endforelse
@endsection
