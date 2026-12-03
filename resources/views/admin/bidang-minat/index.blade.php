@extends('layouts.app')
@section('title', 'Bidang Minat')
@section('content')
<div class="pagehead">
    <div><h1>Bidang Minat</h1><div class="muted">Kelola daftar bidang minat penelitian.</div></div>
    <a href="{{ route('admin.bidang-minat.create') }}" class="btn">+ Tambah Bidang Minat</a>
</div>
<div class="card tablewrap">
    <table>
        <thead><tr><th>#</th><th>Nama</th><th>Deskripsi</th><th>Topik</th><th>Dosen</th><th>Status</th><th class="right">Aksi</th></tr></thead>
        <tbody>
        @forelse($items as $i => $b)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td><b>{{ $b->nama }}</b></td>
                <td class="muted">{{ \Illuminate\Support\Str::limit($b->deskripsi, 90) }}</td>
                <td>{{ $b->topik_count }}</td>
                <td>{{ $b->dosens_count }}</td>
                <td>@include('partials.badge', ['s' => $b->aktif ? 'aktif' : 'nonaktif'])</td>
                <td class="right actions">
                    <a href="{{ route('admin.bidang-minat.edit', $b) }}" class="btn sm warn">Edit</a>
                    <form action="{{ route('admin.bidang-minat.destroy', $b) }}" method="POST" onsubmit="return confirm('Hapus bidang minat ini?')">
                        @csrf @method('DELETE')<button class="btn sm bad">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty">Belum ada bidang minat.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
