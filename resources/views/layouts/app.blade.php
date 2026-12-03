<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - Sistem Tugas Akhir &amp; Skripsi</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@php $u = Auth::user(); @endphp
<header class="topbar">
    <div class="in">
        <a href="{{ url('/dashboard') }}" class="brand"><span class="logo">&#127891;</span> Sistem TA &amp; Skripsi</a>
        <nav class="nav">
            <a href="{{ url('/dashboard') }}" class="{{ request()->is('dashboard') ? 'on' : '' }}">Dashboard</a>
            @if($u->role === 'admin')
                <a href="{{ route('admin.bidang-minat.index') }}" class="{{ request()->is('admin/bidang-minat*') ? 'on' : '' }}">Bidang Minat</a>
                <a href="{{ route('admin.periode.index') }}" class="{{ request()->is('admin/periode*') ? 'on' : '' }}">Kuota &amp; Periode</a>
                <a href="{{ route('admin.topik.index') }}" class="{{ request()->is('admin/topik*') ? 'on' : '' }}">Monitoring Topik</a>
                <a href="{{ route('pembimbing.pengajuan.index') }}" class="{{ request()->is('pembimbing*') ? 'on' : '' }}">Pengajuan Pembimbing</a>
                <a href="{{ route('data-mahasiswa.index') }}" class="{{ request()->is('data-mahasiswa*') ? 'on' : '' }}">Data Mahasiswa</a>
            @elseif($u->role === 'staff')
                <a href="{{ route('pembimbing.pengajuan.index') }}" class="{{ request()->is('pembimbing*') ? 'on' : '' }}">Pengajuan Pembimbing</a>
                <a href="{{ route('data-mahasiswa.index') }}" class="{{ request()->is('data-mahasiswa*') ? 'on' : '' }}">Data Mahasiswa</a>
            @elseif($u->role === 'dosen')
                <a href="{{ route('dosen.topik.index') }}" class="{{ request()->is('dosen/topik*') ? 'on' : '' }}">Topik Saya</a>
                <a href="{{ route('dosen.pengajuan.index') }}" class="{{ request()->is('dosen/pengajuan*') ? 'on' : '' }}">Pengajuan Mahasiswa</a>
                <a href="{{ route('dosen.mandiri.index') }}" class="{{ request()->is('dosen/mandiri*') ? 'on' : '' }}">Topik Mandiri</a>
                <a href="{{ route('dosen.profil.edit') }}" class="{{ request()->is('dosen/profil*') ? 'on' : '' }}">Profil Bidang Minat</a>
            @elseif($u->role === 'mahasiswa')
                <a href="{{ route('mahasiswa.katalog.index') }}" class="{{ request()->is('mahasiswa/katalog*') ? 'on' : '' }}">Katalog Topik</a>
                <a href="{{ route('mahasiswa.pengajuan.index') }}" class="{{ request()->is('mahasiswa/pengajuan*') ? 'on' : '' }}">Status Pengajuan</a>
                <a href="{{ route('mahasiswa.mandiri.index') }}" class="{{ request()->is('mahasiswa/mandiri*') ? 'on' : '' }}">Topik Mandiri</a>
            @endif
        </nav>
        <div class="userbox">
            <div class="who"><b>{{ $u->nama }}</b><span class="rolechip">{{ $u->role }}</span></div>
            <form action="{{ route('logout') }}" method="POST">@csrf<button class="btn sm ghost" type="submit">Keluar</button></form>
        </div>
    </div>
</header>

<main class="wrap">
    @include('partials.flash')
    @yield('content')
</main>

<footer class="foot">
    @include('partials.identitas')
</footer>
</body>
</html>
