@extends('layouts.app')
@section('title', 'Katalog Topik')
@section('content')
<div class="pagehead"><div><h1>Katalog Topik &amp; Bidang Minat</h1>
    <div class="muted">@if($periode)Periode: <b>{{ $periode->nama }}</b> &middot; pendaftaran {{ $periode->dibuka() ? 'dibuka' : 'ditutup' }} ({{ $periode->tanggal_mulai->format('d M') }} &ndash; {{ $periode->tanggal_selesai->format('d M Y') }})@else Belum ada periode aktif.@endif</div></div>
    <a href="{{ route('mahasiswa.mandiri.create') }}" class="btn ghost">+ Ajukan Topik Mandiri</a></div>

@if($sudahDiterima)<div class="alert ok">Anda sudah diterima pada sebuah topik di periode ini.</div>@endif

<div class="card">
    <h2>Bidang Minat Tersedia</h2>
    <div class="chips">
        <a class="chip {{ ! request('bidang') ? 'on' : '' }}" href="{{ route('mahasiswa.katalog.index') }}"><b>Semua bidang</b><span>{{ $bidangs->sum('topik_aktif_count') }} topik</span></a>
        @foreach($bidangs as $b)
            <a class="chip {{ request('bidang') == $b->id ? 'on' : '' }}" href="{{ route('mahasiswa.katalog.index', array_merge(request()->except('bidang'), ['bidang' => $b->id])) }}" title="{{ $b->deskripsi }}"><b>{{ $b->nama }}</b><span>{{ $b->topik_aktif_count }} topik</span></a>
        @endforeach
    </div>
</div>

<div class="card">
    <form method="GET" class="filter">
        <div class="field" style="flex:2 1 240px"><label>Cari topik</label><input type="text" name="q" value="{{ request('q') }}" placeholder="kata kunci judul / deskripsi"></div>
        <div class="field"><label>Bidang minat</label>
            <select name="bidang"><option value="">Semua</option>@foreach($bidangs as $b)<option value="{{ $b->id }}" @selected(request('bidang') == $b->id)>{{ $b->nama }}</option>@endforeach</select></div>
        <div class="field"><label>Nama dosen</label><input type="text" name="dosen" value="{{ request('dosen') }}" placeholder="nama dosen"></div>
        <div class="field" style="flex:0 1 auto"><label class="check" style="margin-bottom:10px"><input type="checkbox" name="tersedia" value="1" {{ request('tersedia') ? 'checked' : '' }}> Kuota tersedia saja</label></div>
        <div class="btnbox"><button class="btn">Cari</button> <a class="btn ghost" href="{{ route('mahasiswa.katalog.index') }}">Reset</a></div>
    </form>
</div>

<p class="muted">Menampilkan <b>{{ $items->count() }}</b> topik.</p>
@forelse($items as $t)
    @php $sisa = max(0, $t->kuota - $t->terisi_count); $saya = $pengajuanSaya->get($t->id); $persen = $t->kuota ? min(100, round($t->terisi_count / $t->kuota * 100)) : 0; @endphp
    <div class="topik">
        <div style="display:flex;justify-content:space-between;flex-wrap:wrap">
            <h3>{{ $t->judul }}</h3>
            <span class="badge {{ $sisa > 0 ? 'b-ok' : 'b-bad' }}">{{ $sisa > 0 ? 'Sisa kuota ' . $sisa : 'Kuota penuh' }}</span>
        </div>
        <div class="meta"><span>&#128100; {{ $t->dosen->nama ?? '-' }}</span><span>&#127991; {{ $t->bidangMinat->nama }}</span></div>
        <p style="margin:0 0 6px;white-space:pre-line">{{ \Illuminate\Support\Str::limit($t->deskripsi, 280) }}</p>
        <div class="bar {{ $sisa < 1 ? 'full' : '' }}"><i style="width:{{ $persen }}%"></i></div>
        <div class="small muted" style="margin-bottom:10px">{{ $t->terisi_count }} dari {{ $t->kuota }} kuota terisi</div>

        @if($saya && in_array($saya->status, ['menunggu', 'diterima', 'ditolak']))
            Status pengajuan Anda: @include('partials.badge', ['s' => $saya->status])
            @if($saya->status === 'ditolak' && $saya->catatan)<span class="muted small"> &mdash; {{ $saya->catatan }}</span>@endif
        @elseif($sisa > 0 && $periode && $periode->dibuka() && ! $sudahDiterima)
            <form action="{{ route('mahasiswa.katalog.apply', $t) }}" method="POST" style="display:flex;flex-wrap:wrap;align-items:center">
                @csrf
                <input type="text" name="catatan" placeholder="Motivasi singkat (opsional)" style="flex:1 1 240px;margin-right:8px">
                <button class="btn sm" onclick="return confirm('Ajukan topik ini?')">Ambil Topik (Apply)</button>
            </form>
        @endif
    </div>
@empty
    <div class="card empty">Tidak ada topik yang cocok dengan filter Anda.</div>
@endforelse
@endsection
