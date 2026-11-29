@extends('layouts.app')
@section('title', 'Topik Mandiri')
@section('content')
<div class="pagehead"><div><h1>Topik Mandiri Saya</h1><div class="muted">Usulan topik yang Anda ajukan sendiri kepada calon pembimbing.</div></div>
    <a href="{{ route('mahasiswa.mandiri.create') }}" class="btn">+ Ajukan Topik Mandiri</a></div>
@forelse($items as $m)
    <div class="topik">
        <div style="display:flex;justify-content:space-between;flex-wrap:wrap"><h3>{{ $m->judul }}</h3>@include('partials.badge', ['s' => $m->status])</div>
        <div class="meta"><span>&#128100; Calon pembimbing: {{ $m->dosen->nama ?? '-' }}</span><span>&#127991; {{ $m->bidangMinat->nama }}</span><span>&#128197; {{ $m->periode->nama }}</span></div>
        <p style="white-space:pre-line;margin:0 0 10px">{{ $m->deskripsi }}</p>
        @if($m->status === 'revisi')<div class="alert warn small"><b>Perlu revisi:</b> {{ $m->catatan_dosen }}</div>
        @elseif($m->status === 'ditolak')<div class="alert bad small"><b>Ditolak:</b> {{ $m->catatan_dosen }}</div>
        @elseif($m->status === 'diterima')<div class="alert ok small">Usulan Anda diterima oleh {{ $m->dosen->nama ?? 'dosen' }}.{{ $m->catatan_dosen ? ' Catatan: ' . $m->catatan_dosen : '' }}</div>
        @endif
        @if(in_array($m->status, ['menunggu', 'revisi']))<a href="{{ route('mahasiswa.mandiri.edit', $m) }}" class="btn sm warn">{{ $m->status === 'revisi' ? 'Revisi & Kirim Ulang' : 'Edit' }}</a>@endif
    </div>
@empty
    <div class="card empty">Belum ada usulan topik mandiri.</div>
@endforelse
@endsection
