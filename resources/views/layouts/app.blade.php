<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Bean & Bloom Coffee - specialty coffee, pastries, and pickup in Surry Hills.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Bean & Bloom Coffee')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-cream text-ink antialiased">
    <div class="min-h-screen flex flex-col">
        <x-navbar />
        <main class="flex-1">
            @yield('content')
        </main>
        <x-footer />
    </div>

    <x-toast />
    @stack('scripts')
</body>
</html>
