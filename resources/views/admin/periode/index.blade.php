@extends('layouts.app')
@section('title', 'Kuota & Periode')
@section('content')
<div class="pagehead">
    <div><h1>Kuota &amp; Periode</h1><div class="muted">Atur periode pengajuan dan batas kuota. Hanya satu periode yang dapat aktif.</div></div>
    <a href="{{ route('admin.periode.create') }}" class="btn">+ Tambah Periode</a>
</div>
<div class="card tablewrap">
    <table>
        <thead><tr><th>Periode</th><th>Rentang Tanggal</th><th>Kuota Maks / Topik</th><th>Kuota Maks / Dosen</th><th>Topik</th><th>Status</th><th class="right">Aksi</th></tr></thead>
        <tbody>
        @forelse($items as $p)
            <tr>
                <td><b>{{ $p->nama }}</b></td>
                <td>{{ $p->tanggal_mulai->format('d M Y') }} &ndash; {{ $p->tanggal_selesai->format('d M Y') }}</td>
                <td>{{ $p->kuota_maks_topik }}</td>
                <td>{{ $p->kuota_maks_dosen }}</td>
                <td>{{ $p->topik_count }}</td>
                <td>@include('partials.badge', ['s' => $p->aktif ? 'aktif' : 'nonaktif'])</td>
                <td class="right actions">
                    @unless($p->aktif)
                        <form action="{{ route('admin.periode.aktifkan', $p) }}" method="POST">@csrf @method('PATCH')<button class="btn sm ok">Aktifkan</button></form>
                    @endunless
                    <a href="{{ route('admin.periode.edit', $p) }}" class="btn sm warn">Edit</a>
                    <form action="{{ route('admin.periode.destroy', $p) }}" method="POST" onsubmit="return confirm('Hapus periode ini?')">@csrf @method('DELETE')<button class="btn sm bad">Hapus</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty">Belum ada periode.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
