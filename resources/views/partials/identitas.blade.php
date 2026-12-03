{{-- Identitas pemilik modul, dipilih otomatis dari halaman yang sedang dibuka --}}
@if(request()->is('pembimbing*'))
    <b>Identitas Mahasiswa</b><br>
    Nama: Muhammad Laksmana Kartanegara &nbsp;|&nbsp; NIM: 102022500289 &nbsp;|&nbsp; Kelas: SI4907 &nbsp;|&nbsp; Kelompok: 11<br>
    Modul Pengajuan Dosen Pembimbing (Individu B)
@elseif(request()->is('data-mahasiswa*'))
    <b>Identitas Mahasiswa</b><br>
    Nama: Muhammad Fatih Wicaksono &nbsp;|&nbsp; NIM: 102022500248 &nbsp;|&nbsp; Kelas: SI4907 &nbsp;|&nbsp; Kelompok: 11<br>
    Modul Data Mahasiswa (Individu C)
@elseif(request()->is('admin*', 'dosen*', 'mahasiswa*'))
    <b>Identitas Mahasiswa</b><br>
    Nama: Mohamad Rasya Dharmawan &nbsp;|&nbsp; NIM: 102022500276 &nbsp;|&nbsp; Kelas: SI4907 &nbsp;|&nbsp; Kelompok: 11<br>
    Modul Topik &amp; Bidang Minat (Individu A)
@else
    <b>Sistem Tugas Akhir &amp; Skripsi &middot; SI4907 &middot; Kelompok 11</b><br>
    Topik &amp; Bidang Minat: Mohamad Rasya Dharmawan (102022500276) &nbsp;|&nbsp;
    Pengajuan Dosen Pembimbing: Muhammad Laksmana Kartanegara (102022500289) &nbsp;|&nbsp;
    Data Mahasiswa: Muhammad Fatih Wicaksono (102022500248)
@endif
