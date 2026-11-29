@extends('layouts.app')
@section('title', 'Detail Topik')
@section('content')
<div class="pagehead"><div><h1>{{ $topik->judul }}</h1>
    <div class="muted">{{ $topik->dosen->nama ?? '-' }} &middot; {{ $topik->bidangMinat->nama }} &middot; {{ $topik->periode->nama }} @include('partials.badge', ['s' => $topik->status])</div></div>
    <a href="{{ route('admin.topik.index') }}" class="btn ghost">&larr; Kembali</a></div>
<div class="card">
    <h2>Deskripsi</h2><p style="white-space:pre-line">{{ $topik->deskripsi }}</p>
    <p class="muted">Kuota: <b>{{ $topik->terisi() }}</b> terisi dari <b>{{ $topik->kuota }}</b>.</p>
    @if($topik->status === 'ditangguhkan')<div class="alert bad">Ditangguhkan: {{ $topik->catatan_moderasi }}</div>@endif
</div>
<div class="card tablewrap">
    <h2>Pengajuan Mahasiswa ({{ $topik->pengajuans->count() }})</h2>
    <table>
        <thead><tr><th>Mahasiswa</th><th>Catatan</th><th>Status</th><th>Tanggal</th></tr></thead>
        <tbody>
        @forelse($topik->pengajuans as $p)
            <tr><td>{{ $p->mahasiswa->nama ?? '-' }}</td><td class="muted">{{ $p->catatan }}</td><td>@include('partials.badge', ['s' => $p->status])</td><td>{{ $p->created_at->format('d M Y H:i') }}</td></tr>
        @empty
            <tr><td colspan="4" class="empty">Belum ada pengajuan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
