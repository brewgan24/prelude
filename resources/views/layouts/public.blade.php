<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="meshopt-decoder" content="{{ asset('vendor/meshopt/meshopt_decoder.js') }}">

    <title>{{ $title ?? __('menu.page_title') }}</title>

    @vite(['resources/css/public.css', 'resources/js/public.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="preload" as="image" href="{{ asset('images/backgrounds/background1.webp') }}">
    <link rel="preload" as="image" href="{{ asset('images/branding/bwork-white.png') }}">

    @livewireStyles
</head>
<body>
    <div class="mobile-container text-[var(--ink)]">
        {{ $slot }}
    </div>

    <x-public.locale-switcher />

    @livewireScriptConfig
</body>
</html>
