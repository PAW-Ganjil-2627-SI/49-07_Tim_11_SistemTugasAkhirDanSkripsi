@extends('layouts.auth')
@section('title', 'Masuk')
@section('form')
    <h2>Selamat datang kembali</h2>
    <p class="sub">Masuk dengan username atau email dan password Anda.</p>

    @include('partials.flash')

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="field">
            <label for="username">Username atau Email</label>
            <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="contoh: mahasiswa1 atau admin@mail.com" required autofocus autocomplete="username">
        </div>
        <div class="field">
            <label for="password">Password</label>
            <div class="pw">
                <input type="password" id="password" name="password" placeholder="Masukkan password" required autocomplete="current-password">
                <button type="button" onclick="togglePw('password', this)">Lihat</button>
            </div>
        </div>
        <button type="submit" class="btn full">Masuk</button>
    </form>
    <p class="alt">Belum punya akun? <a href="{{ route('register') }}"><b>Daftar sebagai mahasiswa</b></a></p>
@endsection
