@if (session('status'))
    <div class="mb-4 p-3 rounded bg-green-100 text-green-900 border border-green-300">
        {{ session('status') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 p-3 rounded bg-red-100 text-red-900 border border-red-300">
        <ul class="list-disc ms-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif