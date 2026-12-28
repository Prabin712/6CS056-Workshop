
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Training Institute Management' }}</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    {{-- Shared Navbar --}}
    <x-navbar />

    <main class="container">

        {{-- Shared Alert Messages --}}
        <x-alert />

        {{-- Page Content --}}
        {{ $slot }}

    </main>

    {{-- Shared Footer --}}
    <x-footer />

</body>
</html>
