<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Perpustakaan Desa Kampung Taman Barang' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-perpustakaan.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=IBM+Plex+Mono:wght@500;600&family=Onest:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-kertas text-tinta">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:absolute focus:top-3 focus:left-3 focus:z-50 focus:rounded-xl focus:bg-pinus focus:px-4 focus:py-2 focus:text-sm focus:font-bold focus:text-kertas-putih">
        Langsung ke isi halaman
    </a>

    <x-navbar />

    <main id="konten-utama" class="flex-1">
        {{ $slot }}
    </main>

    <x-footer />
    <x-assistant-floating-widget />
    <x-preview-notice />
</body>
</html>
