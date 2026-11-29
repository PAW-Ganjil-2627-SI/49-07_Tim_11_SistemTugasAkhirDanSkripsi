@php
    $map = ['aktif'=>'b-ok','diterima'=>'b-ok','menunggu'=>'b-warn','revisi'=>'b-info','ditolak'=>'b-bad','ditangguhkan'=>'b-bad','nonaktif'=>'b-gray','dibatalkan'=>'b-gray'];
@endphp
<span class="badge {{ $map[$s] ?? 'b-gray' }}">{{ $s }}</span>
