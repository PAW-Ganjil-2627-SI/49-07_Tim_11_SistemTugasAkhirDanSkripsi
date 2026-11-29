<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Topik &amp; Bidang Minat</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="auth">
    <section class="side">
        <div>
            <div class="logo">&#127891;</div>
            <h1>Topik &amp; Bidang Minat<br>Tugas Akhir &amp; Skripsi</h1>
            <p>Temukan topik penelitian, hubungkan diri dengan dosen pembimbing, dan pantau pengajuanmu dalam satu tempat.</p>
            <ul>
                <li>Katalog topik dosen dengan filter bidang minat &amp; kuota</li>
                <li>Ajukan topik mandiri dan pantau status revisinya</li>
                <li>Dosen mengelola topik, kuota, dan menyetujui mahasiswa</li>
            </ul>
        </div>
        <div class="idn">Mohamad Rasya Dharmawan &middot; 102022500276 &middot; SI4907 &middot; Kelompok 11</div>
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
