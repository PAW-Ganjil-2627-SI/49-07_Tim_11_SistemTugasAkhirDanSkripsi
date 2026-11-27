<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistem Tugas Akhir & Skripsi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f4f6f9;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            color: #1e293b;
        }
        .header-bg {
            background-color: #7b1113;
            padding: 20px 0 95px 0;
        }
        .login-wrapper {
            margin-top: -75px;
            margin-bottom: 48px;
            position: relative;
            z-index: 2;
        }
        .login-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.1);
            padding: 32px 28px;
            max-width: 420px;
            width: 100%;
        }
        .login-title {
            color: #1e293b;
            font-weight: 700;
        }
        .form-label {
            color: #1e293b;
            font-weight: 600;
            font-size: 0.92rem;
        }
        .form-control {
            border-color: #cbd5e1;
            padding: 10px 12px;
            color: #1e293b;
        }
        .form-control:focus {
            border-color: #7b1113;
            box-shadow: 0 0 0 0.2rem rgba(123, 17, 19, 0.18);
        }
        .btn-login-primary {
            background-color: #4a0e17;
            border-color: #4a0e17;
            color: #ffffff;
            font-weight: 700;
            padding: 10px 16px;
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }
        .btn-login-primary:hover,
        .btn-login-primary:focus {
            background-color: #7b1113;
            border-color: #7b1113;
            color: #ffffff;
        }
        footer {
            background-color: #1a1a1a;
            color: #d1d5db;
            text-align: center;
            padding: 18px 12px;
            margin-top: auto;
            font-size: 13.5px;
        }
    </style>
</head>
<body>

    <div class="header-bg text-white">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center px-2">
                <span class="fw-semibold">Portal Akademik TA</span>
            </div>
        </div>
    </div>

    <main class="container login-wrapper d-flex justify-content-center align-items-start flex-grow-1 px-3">
        <div class="login-card">
            <h3 class="login-title text-center mb-4">Login Sistem TA</h3>

            @if ($errors->any())
                <div class="alert alert-danger py-2 px-3 small" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('status'))
                <div class="alert alert-success py-2 px-3 small" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="nama@email.com"
                        required
                        autofocus
                    >
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <button type="submit" class="btn btn-login-primary w-100">
                    Masuk
                </button>
            </form>
        </div>
    </main>

    <footer>
        <p class="mb-1"><strong>Profil:</strong></p>
        <p class="mb-0">Nama: Muhammad Fatih Wicaksono | NIM: 102022500248 | Kelas: SI-49-07 | Kelompok: 11</p>
        <p class="mb-0">Modul Pilihan: Modul Data Mahasiswa (Individu C)</p>
    </footer>

</body>
</html>