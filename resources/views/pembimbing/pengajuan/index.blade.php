@extends('layouts.app')
@section('title', 'Riwayat Pengajuan Pembimbing')
@section('content')
@include('pembimbing.subnav')
<div class="pagehead">
    <div><h1>Riwayat Pengajuan Pembimbing</h1><div class="muted">Modul Dosen Pembimbing &middot; daftar berkas pengajuan mahasiswa.</div></div>
    <a href="{{ route('pembimbing.pengajuan.create') }}" class="btn">+ Tambah Pengajuan</a>
</div>
<div class="card tablewrap">
    <table>
        <thead><tr><th>Nama Mahasiswa</th><th>NIM</th><th>Judul Tugas Akhir</th><th>Dosen Pembimbing</th><th>Status</th><th>Waktu Submit</th><th class="right">Aksi</th></tr></thead>
        <tbody>
        @forelse($pengajuans as $pengajuan)
            <tr>
                <td><b>{{ $pengajuan->nama_mhs }}</b></td>
                <td>{{ $pengajuan->nim_mhs }}</td>
                <td>{{ $pengajuan->judul_ta }}</td>
                <td>{{ $pengajuan->dosen_pilih }}</td>
                <td><span class="badge b-warn">{{ $pengajuan->status ?: 'Pending' }}</span></td>
                <td class="muted small">{{ $pengajuan->waktu_submit?->format('d M Y H:i') ?? '-' }}</td>
                <td class="right actions">
                    <a href="{{ route('pembimbing.pengajuan.edit', $pengajuan->id) }}" class="btn sm warn">Edit</a>
                    @if(Auth::user()->role === 'admin')
                        <form action="{{ route('pembimbing.pengajuan.destroy', $pengajuan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus berkas pengajuan ini?')">
                            @csrf @method('DELETE')<button class="btn sm bad">Hapus</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty">Belum ada riwayat berkas pengajuan.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
