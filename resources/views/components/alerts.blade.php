@if (session('success'))
    <div style="background-color: #d4edda; padding: 10px; border: 1px solid #c3e6cb; color: #155724; margin-bottom: 15px;">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div style="background-color: #f8d7da; padding: 10px; border: 1px solid #f5c6cb; color: #721c24; margin-bottom: 15px;">
        <ul style="margin: 0; padding-left: 20px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif