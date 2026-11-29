@if(session('success'))<div class="alert ok">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert bad">{{ session('error') }}</div>@endif
@if($errors->any())
    <div class="alert bad"><b>Periksa kembali isian Anda:</b>
        <ul style="margin:6px 0 0;padding-left:20px">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif
