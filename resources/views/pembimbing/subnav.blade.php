{{-- Sub-menu modul Pengajuan Dosen Pembimbing (Aksa) --}}
<div class="subnav">
    <a href="{{ route('pembimbing.pengajuan.index') }}" class="{{ request()->routeIs('pembimbing.pengajuan.index') ? 'on' : '' }}">Riwayat Pengajuan</a>
    <a href="{{ route('pembimbing.pengajuan.create') }}" class="{{ request()->routeIs('pembimbing.pengajuan.create', 'pembimbing.pengajuan.edit') ? 'on' : '' }}">Ajukan Pembimbing</a>
    <a href="{{ route('pembimbing.dosen.index') }}" class="{{ request()->routeIs('pembimbing.dosen.index') ? 'on' : '' }}">Daftar Dosen</a>
    <a href="{{ route('pembimbing.dosen.create') }}" class="{{ request()->routeIs('pembimbing.dosen.create', 'pembimbing.dosen.edit') ? 'on' : '' }}">Tambah Dosen</a>
</div>
