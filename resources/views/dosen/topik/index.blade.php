@extends('layouts.app')
@section('title', 'Topik Saya')
@section('content')
<div class="pagehead">
    <div><h1>Topik Penelitian Saya</h1>
        <div class="muted">@if($periode)Periode aktif: <b>{{ $periode->nama }}</b> &middot; kuota maks. per topik: {{ $periode->kuota_maks_topik }}@else Belum ada periode aktif.@endif</div></div>
    <a href="{{ route('dosen.topik.create') }}" class="btn">+ Tambah Topik</a>
</div>
<div class="card tablewrap">
    <table>
        <thead><tr><th>Topik</th><th>Bidang</th><th style="min-width:210px">Kuota</th><th>Status</th><th class="right">Aksi</th></tr></thead>
        <tbody>
        @forelse($items as $t)
            <tr>
                <td><b>{{ $t->judul }}</b><div class="sub">{{ $t->periode->nama }}</div>
                    @if($t->status === 'ditangguhkan')<div class="sub" style="color:var(--bad)">Ditangguhkan admin: {{ $t->catatan_moderasi }}</div>@endif</td>
                <td>{{ $t->bidangMinat->nama }}</td>
                <td>
                    <div class="small">{{ $t->terisi_count }} diterima &middot; {{ $t->menunggu_count }} menunggu</div>
                    <form action="{{ route('dosen.topik.kuota', $t) }}" method="POST" style="display:flex;align-items:center;margin-top:6px">
                        @csrf @method('PATCH')
                        <input type="number" name="kuota" value="{{ $t->kuota }}" min="{{ max(1, $t->terisi_count) }}" max="{{ $t->periode->kuota_maks_topik }}" style="width:80px;margin-right:6px">
                        <button class="btn sm ghost">Simpan</button>
                    </form>
                </td>
                <td>@include('partials.badge', ['s' => $t->status])</td>
                <td class="right actions">
                    <a href="{{ route('dosen.topik.edit', $t) }}" class="btn sm warn">Edit</a>
                    <form action="{{ route('dosen.topik.destroy', $t) }}" method="POST" onsubmit="return confirm('Hapus topik ini?')">@csrf @method('DELETE')<button class="btn sm bad">Hapus</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="empty">Anda belum memiliki topik. Klik "Tambah Topik" untuk memulai.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
