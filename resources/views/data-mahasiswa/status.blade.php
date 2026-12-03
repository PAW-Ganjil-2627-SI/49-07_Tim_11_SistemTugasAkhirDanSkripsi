@if($status === 'Aktif TA')
    <span class="badge b-ok">Aktif TA</span>
@else
    <span class="badge b-bad">{{ $status ?: 'Cuti' }}</span>
@endif
