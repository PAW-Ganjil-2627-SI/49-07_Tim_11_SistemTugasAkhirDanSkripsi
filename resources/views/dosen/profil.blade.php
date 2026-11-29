@extends('layouts.app')
@section('title', 'Profil Bidang Minat')
@section('content')
<div class="pagehead"><div><h1>Profil Bidang Minat</h1><div class="muted">Pilih bidang minat yang Anda ampu dan tuliskan profil singkat keahlian Anda.</div></div></div>
<div class="card" style="max-width:820px">
    <form action="{{ route('dosen.profil.update') }}" method="POST">
        @csrf @method('PUT')
        @forelse($bidangs as $b)
            @php $on = $terpilih->has($b->id); @endphp
            <div style="border:1px solid var(--line);border-radius:12px;padding:14px;margin-bottom:12px">
                <label class="check"><input type="checkbox" name="bidang[]" value="{{ $b->id }}" {{ $on ? 'checked' : '' }}> <b>{{ $b->nama }}</b></label>
                <div class="muted small" style="margin:2px 0 8px 26px">{{ $b->deskripsi }}</div>
                <div style="margin-left:26px"><input type="text" name="profil[{{ $b->id }}]" value="{{ old('profil.' . $b->id, $on ? $terpilih[$b->id]->pivot->profil : '') }}" placeholder="Profil/keahlian Anda pada bidang ini (opsional)"></div>
            </div>
        @empty
            <div class="empty">Belum ada bidang minat aktif.</div>
        @endforelse
        <button class="btn" type="submit">Simpan Profil</button>
    </form>
</div>
@endsection
