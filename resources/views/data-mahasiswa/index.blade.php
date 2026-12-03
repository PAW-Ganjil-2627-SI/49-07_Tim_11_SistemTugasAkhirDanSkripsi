@extends('layouts.app')
@section('title', 'Data Mahasiswa')
@section('content')
<div class="pagehead">
    <div><h1>Daftar Mahasiswa Peserta TA</h1><div class="muted">Management Data Mahasiswa &middot; {{ $dataMahasiswa->count() }} mahasiswa terdaftar.</div></div>
    <a href="{{ route('data-mahasiswa.create') }}" class="btn">+ Tambah Mahasiswa Baru</a>
</div>
<div class="card tablewrap">
    <table>
        <thead><tr><th style="width:50px">No</th><th>NIM</th><th>Nama Mahasiswa</th><th>Angkatan</th><th>SKS Lulus</th><th>Status</th><th class="right">Aksi</th></tr></thead>
        <tbody>
        @forelse($dataMahasiswa as $index => $mhs)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $mhs->nim }}</td>
                <td><b>{{ $mhs->nama }}</b></td>
                <td>{{ $mhs->angkatan }}</td>
                <td>{{ $mhs->sks }}</td>
                <td>@include('data-mahasiswa.status', ['status' => $mhs->status])</td>
                <td class="right actions">
                    <a href="{{ route('data-mahasiswa.show', $mhs->nim) }}" class="btn sm ghost">Detail</a>
                    <a href="{{ route('data-mahasiswa.edit', $mhs->nim) }}" class="btn sm warn">Edit</a>
                    @if(Auth::user()->role === 'admin')
                        <form action="{{ route('data-mahasiswa.destroy', $mhs->nim) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf @method('DELETE')<button class="btn sm bad">Hapus</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty">Belum ada data mahasiswa.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
