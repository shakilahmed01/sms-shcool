@if (session('success'))
    <div class="mb-4 rounded-md bg-green-50 border border-green-200 p-4 text-sm font-medium text-green-700">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="mb-4 rounded-md bg-red-50 border border-red-200 p-4 text-sm font-medium text-red-700">
        {{ session('error') }}
    </div>
@endif
