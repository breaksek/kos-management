<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Manajemen Kos') - Kos Management</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-950 text-slate-100 antialiased">

    @php
        $user = auth()->user();
        $isOwner = $user && $user->role === 'owner';

        $menus = $isOwner
            ? [
                ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => '▦'],
                ['label' => 'Tipe Kamar', 'route' => 'owner.room-types.index', 'icon' => '▤'],
                ['label' => 'Manajemen Kamar', 'route' => 'owner.rooms.index', 'icon' => '⌂'],
                ['label' => 'Manajemen Penyewa', 'route' => 'owner.tenants.index', 'icon' => '♙'],
                ['label' => 'Pembayaran', 'route' => 'owner.payments.index', 'icon' => '▣'],
            ]
            : [
                ['label' => 'Dashboard', 'route' => 'tenant.dashboard', 'icon' => '▦'],
                ['label' => 'Pembayaran', 'route' => 'tenant.payments.index', 'icon' => '▣'],
            ];
    @endphp

    <input type="checkbox" id="sidebar-toggle" class="peer hidden">

    {{-- SIDEBAR --}}
    <aside class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-slate-800 bg-slate-900 text-slate-100 transition-transform duration-300 peer-checked:translate-x-0 lg:translate-x-0">

        {{-- LOGO --}}
        <div class="flex h-20 items-center justify-between border-b border-slate-800 px-6">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-xl font-bold text-white shadow-lg shadow-blue-600/20">
                    K
                </div>

                <div>
                    <h1 class="text-lg font-bold tracking-wide text-white">Kos Management</h1>
                    <p class="text-xs text-slate-400">Sistem Manajemen Kos</p>
                </div>
            </div>

            <label for="sidebar-toggle" class="cursor-pointer text-2xl text-slate-400 hover:text-white lg:hidden">
                ×
            </label>
        </div>

        {{-- MENU --}}
        <div class="flex-1 overflow-y-auto px-4 py-6">

            <p class="mb-4 px-3 text-xs font-semibold uppercase tracking-widest text-slate-500">
                Menu Utama
            </p>

            <nav class="space-y-1.5">
                @foreach ($menus as $menu)
                    @php
                        $isActive = request()->routeIs($menu['route'])
                            || ($menu['route'] === 'dashboard' && request()->routeIs('dashboard'))
                            || ($menu['route'] === 'tenant.dashboard' && request()->routeIs('tenant.dashboard'));
                    @endphp

                    <a href="{{ route($menu['route']) }}"
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
                       {{ $isActive
                            ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/40'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                        <span class="w-6 text-center text-lg {{ $isActive ? 'text-white' : 'text-slate-400' }}">
                            {{ $menu['icon'] }}
                        </span>
                        <span>{{ $menu['label'] }}</span>
                    </a>
                @endforeach
            </nav>

        </div>

        {{-- USER INFO --}}
        <div class="border-t border-slate-800 bg-slate-900/80 p-4">
            <form action="{{ route('logout') }}" method="POST" class="mt-4">
                @csrf
                <button type="submit"
                    class="w-full rounded-xl border border-slate-700 bg-slate-800/60 px-4 py-2.5 text-sm font-medium text-slate-300 transition hover:border-red-500/50 hover:bg-red-500/10 hover:text-red-400">
                    Keluar dari Aplikasi
                </button>
            </form>
        </div>

    </aside>

    {{-- OVERLAY MOBILE --}}
    <label for="sidebar-toggle"
        class="fixed inset-0 z-40 hidden bg-black/60 backdrop-blur-xs peer-checked:block lg:!hidden">
    </label>

    {{-- MAIN CONTENT --}}
    <div class="min-h-screen lg:pl-72">

        {{-- TOPBAR --}}
        <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-slate-800 bg-slate-900/90 px-4 backdrop-blur sm:px-6 lg:px-8">

            <div class="flex items-center gap-4">
                <label for="sidebar-toggle"
                    class="cursor-pointer rounded-lg p-2 text-xl text-slate-300 hover:bg-slate-800 lg:hidden">
                    ☰
                </label>

                <div>
                    <h2 class="text-lg font-bold text-white sm:text-xl">
                        @yield('header', 'Dashboard')
                    </h2>
                    <p class="hidden text-xs text-slate-400 sm:block">
                        Selamat datang di Sistem Manajemen Kos
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden text-right sm:block">
                    <p class="text-sm font-semibold text-white">
                        {{ $user->name ?? 'Pengguna' }}
                    </p>
                    <p class="text-xs capitalize text-slate-400">
                        {{ $user->role ?? 'User' }}
                    </p>
                </div>

                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-600/20 font-bold text-blue-400 ring-1 ring-inset ring-blue-500/30">
                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                </div>
            </div>

        </header>

        {{-- PAGE CONTENT --}}
        <main class="p-4 sm:p-6 lg:p-8">

            @if (session('success'))
                <div class="mb-6 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-5 py-4 text-sm text-emerald-300">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-xl border border-red-500/30 bg-red-500/10 px-5 py-4 text-sm text-red-300">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-500/30 bg-red-500/10 px-5 py-4 text-sm text-red-300">
                    <p class="mb-2 font-semibold text-red-200">Terdapat kesalahan:</p>
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')

        </main>

        {{-- FOOTER --}}
        <footer class="px-6 pb-6 text-center text-xs text-slate-500">
            © {{ date('Y') }} Kos Management. All rights reserved.
        </footer>

    </div>

    @stack('scripts')

</body>
</html>