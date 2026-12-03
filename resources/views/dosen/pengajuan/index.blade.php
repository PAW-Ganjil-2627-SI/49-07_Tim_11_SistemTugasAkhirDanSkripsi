@extends('layouts.app')
@section('title', 'Pengajuan Mahasiswa')
@section('content')
<div class="pagehead"><div><h1>Pengajuan Mahasiswa</h1><div class="muted">Terima atau tolak mahasiswa yang mendaftar pada topik Anda.</div></div></div>
<div class="card">
    <form method="GET" class="filter">
        <div class="field" style="max-width:240px"><label>Status</label>
            <select name="status" onchange="this.form.submit()">
                @foreach(['menunggu'=>'Menunggu','diterima'=>'Diterima','ditolak'=>'Ditolak','dibatalkan'=>'Dibatalkan','semua'=>'Semua'] as $k=>$v)<option value="{{ $k }}" @selected($status === $k)>{{ $v }}</option>@endforeach
            </select></div>
    </form>
</div>
<div class="card tablewrap">
    <table>
        <thead><tr><th>Mahasiswa</th><th>Topik</th><th>Catatan Mahasiswa</th><th>Status</th><th class="right">Aksi</th></tr></thead>
        <tbody>
        @forelse($items as $p)
            <tr>
                <td><b>{{ $p->mahasiswa->nama ?? '-' }}</b><div class="sub">{{ $p->mahasiswa->username ?? '' }}</div></td>
                <td>{{ $p->topik->judul }}<div class="sub">{{ $p->topik->bidangMinat->nama }} &middot; sisa kuota {{ $p->topik->sisaKuota() }}/{{ $p->topik->kuota }}</div></td>
                <td class="muted">{{ $p->catatan ?: '-' }}</td>
                <td>@include('partials.badge', ['s' => $p->status])</td>
                <td class="right actions">
                    @if($p->status === 'menunggu')
                        <form action="{{ route('dosen.pengajuan.approve', $p) }}" method="POST">@csrf @method('PATCH')<button class="btn sm ok">Terima</button></form>
                        <form action="{{ route('dosen.pengajuan.reject', $p) }}" method="POST" onsubmit="var a=prompt('Alasan penolakan (opsional):'); if(a===null){return false;} this.catatan.value=a; return true;">
                            @csrf @method('PATCH')<input type="hidden" name="catatan" value=""><button class="btn sm bad">Tolak</button></form>
                    @else <span class="muted small">&mdash;</span> @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="empty">Tidak ada pengajuan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
