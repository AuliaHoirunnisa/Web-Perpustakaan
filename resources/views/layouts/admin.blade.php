<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Administrasi — Perpustakaan Desa Kampung Taman Barang' }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-perpustakaan.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=IBM+Plex+Mono:wght@500;600&family=Onest:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-kertas text-tinta" x-data="{ sidebarOpen: false, sidebarCollapsed: false }">
    <div class="min-h-screen flex">
        <x-admin-sidebar />

        <div class="flex-1 min-w-0 flex flex-col">
            <x-admin-topbar :heading="$heading ?? 'Ruang Kerja Pengelola'" />

            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
                @if(session('success'))
                    <div role="status" class="rounded-md border border-status-tersedia/35 bg-status-tersediaBg px-4 py-3 text-sm font-medium text-status-tersedia">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div role="alert" class="rounded-md border border-status-terbatas/35 bg-status-terbatasBg px-4 py-3 text-sm text-status-terbatas space-y-1">
                        <p class="font-semibold">Terdapat kesalahan input:</p>
                        <ul class="list-disc list-inside text-xs space-y-0.5">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>

    <x-preview-notice />
</body>
</html>
