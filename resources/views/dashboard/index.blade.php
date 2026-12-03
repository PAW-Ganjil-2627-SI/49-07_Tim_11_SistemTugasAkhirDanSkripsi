@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
@php $u = Auth::user(); @endphp
<div class="pagehead">
    <div>
        <h1>Halo, {{ $u->nama }} &#128075;</h1>
        <div class="muted">
            @if($periode)
                Periode aktif: <b>{{ $periode->nama }}</b> ({{ $periode->tanggal_mulai->format('d M Y') }} &ndash; {{ $periode->tanggal_selesai->format('d M Y') }})
                @if(! $periode->dibuka()) &middot; <span class="badge b-bad">di luar rentang tanggal</span>@endif
            @else
                Belum ada periode aktif.
            @endif
        </div>
    </div>
</div>

@if(in_array($u->role, ['admin', 'staff']))
    <div class="modul-grid">
        @if($u->role === 'admin')
        <a class="modul" href="{{ route('admin.topik.index') }}">
            <div class="lbl">Modul A</div><h3>Topik &amp; Bidang Minat</h3>
            <div class="n">{{ $jmlTopik }} topik &middot; {{ $jmlBidang }} bidang minat</div>
            <p>Bidang minat, kuota &amp; periode, monitoring dan moderasi topik.</p>
        </a>
        @endif
        <a class="modul" href="{{ route('pembimbing.pengajuan.index') }}">
            <div class="lbl">Modul B</div><h3>Pengajuan Dosen Pembimbing</h3>
            <div class="n">{{ $jmlPengajuanPembimbing }} pengajuan &middot; {{ $jmlDaftarDosen }} dosen</div>
            <p>Daftar dosen pembimbing dan riwayat pengajuan pembimbing.</p>
        </a>
        <a class="modul" href="{{ route('data-mahasiswa.index') }}">
            <div class="lbl">Modul C</div><h3>Data Mahasiswa</h3>
            <div class="n">{{ $jmlDataMahasiswa }} mahasiswa &middot; {{ $jmlMahasiswaAktifTa }} aktif TA</div>
            <p>Data mahasiswa peserta TA: NIM, angkatan, SKS, dan status.</p>
        </a>
    </div>
@endif

@if($u->role === 'staff')
    <div class="card">
        <h2>Menu Staff</h2>
        <a class="btn" href="{{ route('pembimbing.pengajuan.create') }}">Ajukan Pembimbing</a>
        <a class="btn ghost" href="{{ route('pembimbing.dosen.index') }}">Daftar Dosen</a>
        <a class="btn ghost" href="{{ route('data-mahasiswa.create') }}">Tambah Data Mahasiswa</a>
    </div>

@elseif($u->role === 'admin')
    <div class="stats">
        <div class="stat"><div class="n">{{ $jmlBidang }}</div><div class="l">Bidang Minat</div></div>
        <div class="stat"><div class="n">{{ $jmlTopik }}</div><div class="l">Topik Dosen</div></div>
        <div class="stat"><div class="n">{{ $jmlDosen }}</div><div class="l">Dosen</div></div>
        <div class="stat"><div class="n">{{ $jmlMahasiswa }}</div><div class="l">Mahasiswa</div></div>
        <div class="stat"><div class="n">{{ $jmlDiterima }}</div><div class="l">Mahasiswa Diterima</div></div>
        <div class="stat"><div class="n">{{ $jmlDitangguhkan }}</div><div class="l">Topik Ditangguhkan</div></div>
    </div>
    <div class="card">
        <h2>Menu Admin</h2>
        <a class="btn" href="{{ route('admin.bidang-minat.index') }}">Kelola Bidang Minat</a>
        <a class="btn ghost" href="{{ route('admin.periode.index') }}">Kuota &amp; Periode</a>
        <a class="btn ghost" href="{{ route('admin.topik.index') }}">Monitoring &amp; Moderasi Topik</a>
        <a class="btn ghost" href="{{ route('pembimbing.pengajuan.index') }}">Pengajuan Pembimbing</a>
        <a class="btn ghost" href="{{ route('data-mahasiswa.index') }}">Data Mahasiswa</a>
    </div>

@elseif($u->role === 'dosen')
    <div class="stats">
        <div class="stat"><div class="n">{{ $jmlTopik }}</div><div class="l">Topik Saya</div></div>
        <div class="stat"><div class="n">{{ $pengajuanMenunggu }}</div><div class="l">Pengajuan Menunggu</div></div>
        <div class="stat"><div class="n">{{ $mandiriMenunggu }}</div><div class="l">Topik Mandiri Menunggu</div></div>
        <div class="stat"><div class="n">{{ $mhsDiterima }}</div><div class="l">Mahasiswa Diterima</div></div>
    </div>
    <div class="card">
        <h2>Menu Dosen</h2>
        <a class="btn" href="{{ route('dosen.topik.index') }}">Topik Saya</a>
        <a class="btn ghost" href="{{ route('dosen.pengajuan.index') }}">Review Pengajuan</a>
        <a class="btn ghost" href="{{ route('dosen.mandiri.index') }}">Review Topik Mandiri</a>
        <a class="btn ghost" href="{{ route('dosen.profil.edit') }}">Profil Bidang Minat</a>
    </div>

@else
    @php $revisi = $mandiri->where('status', 'revisi'); @endphp
    @foreach($revisi as $r)
        <div class="alert warn">&#9998; Usulan topik mandiri <b>"{{ $r->judul }}"</b> diminta direvisi oleh {{ $r->dosen->nama }}. Catatan: {{ $r->catatan_dosen }}
            <a href="{{ route('mahasiswa.mandiri.edit', $r) }}"><b>Revisi sekarang</b></a></div>
    @endforeach
    <div class="stats">
        <div class="stat"><div class="n">{{ $pengajuan->count() }}</div><div class="l">Pengajuan ke Topik Dosen</div></div>
        <div class="stat"><div class="n">{{ $pengajuan->where('status','diterima')->count() + $mandiri->where('status','diterima')->count() }}</div><div class="l">Diterima</div></div>
        <div class="stat"><div class="n">{{ $pengajuan->where('status','menunggu')->count() + $mandiri->where('status','menunggu')->count() }}</div><div class="l">Menunggu Keputusan</div></div>
        <div class="stat"><div class="n">{{ $mandiri->count() }}</div><div class="l">Topik Mandiri</div></div>
    </div>
    <div class="cols">
        <div class="col card">
            <h2>Pengajuan Topik Dosen</h2>
            @forelse($pengajuan->take(5) as $p)
                <p style="margin:0 0 10px"><b>{{ $p->topik->judul }}</b> @include('partials.badge', ['s' => $p->status])<br><span class="muted small">{{ $p->topik->dosen->nama }}</span></p>
            @empty
                <div class="empty">Belum ada pengajuan.</div>
            @endforelse
            <a class="btn ghost sm" href="{{ route('mahasiswa.katalog.index') }}">Jelajahi Katalog</a>
        </div>
        <div class="col card">
            <h2>Topik Mandiri</h2>
            @forelse($mandiri->take(5) as $m)
                <p style="margin:0 0 10px"><b>{{ $m->judul }}</b> @include('partials.badge', ['s' => $m->status])<br><span class="muted small">Calon pembimbing: {{ $m->dosen->nama }}</span></p>
            @empty
                <div class="empty">Belum ada usulan topik mandiri.</div>
            @endforelse
            <a class="btn ghost sm" href="{{ route('mahasiswa.mandiri.create') }}">Ajukan Topik Mandiri</a>
        </div>
    </div>
@endif
@endsection
