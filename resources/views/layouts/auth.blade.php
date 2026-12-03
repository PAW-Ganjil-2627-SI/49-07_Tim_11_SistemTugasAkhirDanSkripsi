<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Sistem Tugas Akhir &amp; Skripsi</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="auth">
    <section class="side">
        <div>
            <div class="logo">&#127891;</div>
            <h1>Sistem Tugas Akhir<br>&amp; Skripsi</h1>
            <p>Satu portal untuk topik penelitian, pengajuan dosen pembimbing, dan data mahasiswa tugas akhir.</p>
            <ul>
                <li>Topik &amp; Bidang Minat: katalog topik dosen, topik mandiri, kuota &amp; periode</li>
                <li>Pengajuan Dosen Pembimbing: daftar dosen dan riwayat pengajuan</li>
                <li>Data Mahasiswa: data peserta TA, angkatan, SKS, dan status</li>
            </ul>
        </div>
        <div class="idn">SI4907 &middot; Kelompok 11 &middot; Rasya (102022500276) &middot; Laksmana (102022500289) &middot; Fatih (102022500248)</div>
    </section>
    <section class="main">
        <div class="box">
            @yield('form')
        </div>
    </section>
</div>
<script>
function togglePw(id, btn){var i=document.getElementById(id);if(i.type==='password'){i.type='text';btn.textContent='Sembunyikan';}else{i.type='password';btn.textContent='Lihat';}}
</script>
</body>
</html>
