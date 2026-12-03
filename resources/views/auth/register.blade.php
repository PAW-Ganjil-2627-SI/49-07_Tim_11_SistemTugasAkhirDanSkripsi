@extends('layouts.auth')
@section('title', 'Daftar')
@section('form')
    <h2>Buat akun mahasiswa</h2>
    <p class="sub">Akun dosen dan admin dibuat oleh pengelola sistem.</p>

    @include('partials.flash')

    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="field">
            <label for="nama">Nama Lengkap</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required autofocus>
        </div>
        <div class="field">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="{{ old('username') }}" required autocomplete="username">
        </div>
        <div class="field">
            <label for="password">Password</label>
            <div class="pw">
                <input type="password" id="password" name="password" required autocomplete="new-password">
                <button type="button" onclick="togglePw('password', this)">Lihat</button>
            </div>
            <div class="hint">Minimal 6 karakter.</div>
        </div>
        <div class="field">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
        </div>
        <button type="submit" class="btn full">Daftar</button>
    </form>
    <p class="alt">Sudah punya akun? <a href="{{ route('login') }}"><b>Masuk</b></a></p>
@endsection
