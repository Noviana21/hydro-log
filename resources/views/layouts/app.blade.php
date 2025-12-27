<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Hydro-Log')</title>

    {{-- Flaticon UIcons CDN --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@flaticon/flaticon-uicons@3.3.1/css/all/all.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head') {{-- buat page yang butuh chart.js --}}
</head>

<body class="min-h-screen bg-hijau-900 text-slate-100">
<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 shrink-0 border-r border-white/10 px-4 py-6">
        <div class="mb-8">
            <div class="text-lg font-semibold tracking-wide">Hydro-Log</div>
            <div class="text-xs text-slate-400">Monitoring pH & PPM</div>
        </div>

        <nav class="space-y-2">
            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm hover:bg-white/5
                {{ request()->is('/') ? 'bg-hijau-700 ring-1 ring-hijau-500/30' : '' }}">

                <i class="fi fi-rr-dashboard-panel
                    {{ request()->is('/') ? 'text-slate-200' : 'text-slate-300' }}"></i>

                <span class="{{ request()->is('/') ? 'text-slate-100' : 'text-slate-300' }}">
                    Dashboard
                </span>
            </a>

            <a href="{{ route('catatan') }}"
                class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm hover:bg-white/5
                {{ request()->is('catatan') ? 'bg-hijau-700 ring-1 ring-hijau-500/30' : '' }}">

                <i class="fi fi-rr-memo-pad text-base
                    {{ request()->is('catatan') ? 'text-slate-200' : 'text-slate-300' }}"></i>

                <span class="{{ request()->is('catatan') ? 'text-slate-100' : 'text-slate-300' }}">
                    Catatan Harian
                </span>
            </a>

            <a href="{{ route('instalasi') }}"
                class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm hover:bg-white/5
                {{ request()->is('instalasi') ? 'bg-hijau-700 ring-1 ring-hijau-500/30' : '' }}">

                <i class="fi fi-rr-customize text-base
                    {{ request()->is('instalasi') ? 'text-slate-200' : 'text-slate-300' }}">
                </i>

                <span class="{{ request()->is('instalasi') ? 'text-slate-100' : 'text-slate-300' }}">
                    Instalasi
                </span>
            </a>
        </nav>
    </aside>

    <!-- Main -->
    <main class="flex-1 px-6 py-6 lg:px-10 bg-hijau-950">
        @yield('content')
    </main>

</div>

@stack('scripts') {{-- script per halaman --}}
</body>
</html>
