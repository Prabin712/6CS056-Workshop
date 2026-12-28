
@if (session('success'))
    <div class="mb-4 p-4 rounded-md border border-green-200 bg-green-50 text-green-800">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="mb-4 p-4 rounded-md border border-red-200 bg-red-50 text-red-800">
        <strong>Please fix the following errors:</strong>

        <ul class="list-disc list-inside mt-2 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
