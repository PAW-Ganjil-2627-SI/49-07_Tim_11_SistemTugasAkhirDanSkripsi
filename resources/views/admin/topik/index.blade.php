@extends('layouts.app')
@section('title', 'Monitoring Topik')
@section('content')
<div class="pagehead"><div><h1>Monitoring &amp; Moderasi Topik</h1><div class="muted">Pantau seluruh topik yang ditawarkan dosen dan tangguhkan bila perlu.</div></div></div>
<div class="stats">
    <div class="stat"><div class="n">{{ $ringkas['total'] }}</div><div class="l">Total Topik</div></div>
    <div class="stat"><div class="n">{{ $ringkas['aktif'] }}</div><div class="l">Aktif</div></div>
    <div class="stat"><div class="n">{{ $ringkas['nonaktif'] }}</div><div class="l">Nonaktif</div></div>
    <div class="stat"><div class="n">{{ $ringkas['ditangguhkan'] }}</div><div class="l">Ditangguhkan</div></div>
</div>
<div class="card">
    <form method="GET" class="filter">
        <div class="field"><label>Cari judul</label><input type="text" name="q" value="{{ request('q') }}"></div>
        <div class="field"><label>Bidang minat</label>
            <select name="bidang"><option value="">Semua</option>@foreach($bidangs as $b)<option value="{{ $b->id }}" @selected(request('bidang') == $b->id)>{{ $b->nama }}</option>@endforeach</select></div>
        <div class="field"><label>Periode</label>
            <select name="periode"><option value="">Semua</option>@foreach($periodes as $p)<option value="{{ $p->id }}" @selected(request('periode') == $p->id)>{{ $p->nama }}</option>@endforeach</select></div>
        <div class="field"><label>Status</label>
            <select name="status"><option value="">Semua</option>@foreach(['aktif','nonaktif','ditangguhkan'] as $s)<option value="{{ $s }}" @selected(request('status') == $s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
        <div class="btnbox"><button class="btn">Filter</button> <a class="btn ghost" href="{{ route('admin.topik.index') }}">Reset</a></div>
    </form>
</div>
<div class="card tablewrap">
    <table>
        <thead><tr><th>Topik</th><th>Dosen</th><th>Bidang</th><th>Kuota</th><th>Status</th><th class="right">Aksi</th></tr></thead>
        <tbody>
        @forelse($items as $t)
            <tr>
                <td><b>{{ $t->judul }}</b><div class="sub">{{ $t->periode->nama }}</div>
                    @if($t->status === 'ditangguhkan')<div class="sub" style="color:var(--bad)">Alasan: {{ $t->catatan_moderasi }}</div>@endif</td>
                <td>{{ $t->dosen->nama ?? '-' }}</td>
                <td>{{ $t->bidangMinat->nama }}</td>
                <td>{{ $t->terisi_count }} / {{ $t->kuota }}<div class="sub">{{ $t->menunggu_count }} menunggu</div></td>
                <td>@include('partials.badge', ['s' => $t->status])</td>
                <td class="right actions">
                    <a href="{{ route('admin.topik.show', $t) }}" class="btn sm ghost">Detail</a>
                    @if($t->status === 'ditangguhkan')
                        <form action="{{ route('admin.topik.status', $t) }}" method="POST">@csrf @method('PATCH')<input type="hidden" name="status" value="aktif"><button class="btn sm ok">Aktifkan</button></form>
                    @else
                        <form action="{{ route('admin.topik.status', $t) }}" method="POST" onsubmit="var a=prompt('Alasan penangguhan topik:'); if(!a){return false;} this.catatan_moderasi.value=a; return true;">
                            @csrf @method('PATCH')<input type="hidden" name="status" value="ditangguhkan"><input type="hidden" name="catatan_moderasi" value=""><button class="btn sm warn">Tangguhkan</button></form>
                    @endif
                    <form action="{{ route('admin.topik.destroy', $t) }}" method="POST" onsubmit="return confirm('Hapus topik beserta seluruh pengajuannya?')">@csrf @method('DELETE')<button class="btn sm bad">Hapus</button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="empty">Tidak ada topik yang cocok.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
