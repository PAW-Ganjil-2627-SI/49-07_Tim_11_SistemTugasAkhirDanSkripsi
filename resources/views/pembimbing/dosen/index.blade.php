@extends('layouts.app')
@section('title', 'Daftar Dosen Pembimbing')
@section('content')
@include('pembimbing.subnav')
<div class="pagehead">
    <div><h1>Daftar Dosen Pembimbing Aktif</h1><div class="muted">Dosen yang bisa dipilih pada formulir pengajuan pembimbing.</div></div>
    <a href="{{ route('pembimbing.dosen.create') }}" class="btn">+ Tambah Dosen</a>
</div>
<div class="card tablewrap">
    <table>
        <thead><tr><th style="width:60px">No</th><th>Nama Lengkap Dosen &amp; Gelar</th><th class="right">Aksi</th></tr></thead>
        <tbody>
        @forelse($daftar_dosen as $index => $dosen)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td><b>{{ $dosen->nama }}</b></td>
                <td class="right actions">
                    <a href="{{ route('pembimbing.dosen.edit', $dosen->id) }}" class="btn sm warn">Edit</a>
                    @if(Auth::user()->role === 'admin')
                        <form action="{{ route('pembimbing.dosen.destroy', $dosen->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus dosen ini?')">
                            @csrf @method('DELETE')<button class="btn sm bad">Hapus</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="3" class="empty">Belum ada data dosen di database.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
