@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Read by JavaScript to add the CSRF token to forms it builds --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | Training Institute</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/helpers.js') }}"></script>
</head>
<body>
    <x-navbar />

    <main class="container">
        <x-alert />
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
