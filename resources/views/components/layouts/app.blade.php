@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Read by JavaScript to add the CSRF token to forms it builds --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} | Training Institute</title>

    {{-- Tailwind CSS and the JS entry point, compiled by Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="{{ asset('js/helpers.js') }}"></script>
</head>
{{-- Full-height vertical flex layout: the main area grows so the footer stays at the bottom --}}
<body class="flex min-h-screen flex-col bg-gray-50 font-sans text-gray-900 antialiased">
    <x-navbar />

    {{-- Mobile: full width with small side padding. Larger screens: more padding, max width, centred --}}
    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-6 sm:px-6 md:py-8 lg:px-8">
        <x-alert />
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
