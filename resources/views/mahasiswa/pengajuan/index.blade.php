@extends('layouts.app')
@section('title', 'Status Pengajuan')
@section('content')
<div class="pagehead"><div><h1>Status Pengajuan Topik</h1><div class="muted">Pantau pengajuan Anda ke topik dosen.</div></div>
    <a href="{{ route('mahasiswa.katalog.index') }}" class="btn">Jelajahi Katalog</a></div>
<div class="card tablewrap">
    <table>
        <thead><tr><th>Topik</th><th>Dosen</th><th>Tanggal</th><th>Status</th><th class="right">Aksi</th></tr></thead>
        <tbody>
        @forelse($items as $p)
            <tr>
                <td><b>{{ $p->topik->judul }}</b><div class="sub">{{ $p->topik->bidangMinat->nama }} &middot; {{ $p->topik->periode->nama }}</div>
                    @if($p->catatan)<div class="sub">Catatan: {{ $p->catatan }}</div>@endif</td>
                <td>{{ $p->topik->dosen->nama ?? '-' }}</td>
                <td>{{ $p->created_at->format('d M Y') }}</td>
                <td>@include('partials.badge', ['s' => $p->status])</td>
                <td class="right actions">
                    @if($p->status === 'menunggu')
                        <form action="{{ route('mahasiswa.pengajuan.cancel', $p) }}" method="POST" onsubmit="return confirm('Batalkan pengajuan ini?')">@csrf @method('PATCH')<button class="btn sm bad">Batalkan</button></form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="empty">Anda belum mengajukan topik apa pun.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
