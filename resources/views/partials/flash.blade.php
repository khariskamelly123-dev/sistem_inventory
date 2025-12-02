@if(session('success'))
    <div style="background:#d4edda;color:#155724;padding:8px;border-radius:4px;margin-bottom:8px">{{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="background:#f8d7da;color:#721c24;padding:8px;border-radius:4px;margin-bottom:8px">{{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div style="background:#fff3cd;color:#856404;padding:8px;border-radius:4px;margin-bottom:8px">
        <ul style="margin:0;padding-left:18px">
            @foreach($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif