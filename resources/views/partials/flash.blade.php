@if (session('success'))
    <div class="wrap mt-4"><div class="alert alert-ok">{!! icon('circle-check') !!} {{ session('success') }}</div></div>
@endif
@if (session('error'))
    <div class="wrap mt-4"><div class="alert alert-bad">{!! icon('triangle-alert') !!} {{ session('error') }}</div></div>
@endif
@if ($errors->any())
    <div class="wrap mt-4"><div class="alert alert-bad">{!! icon('triangle-alert') !!}
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div></div>
@endif
