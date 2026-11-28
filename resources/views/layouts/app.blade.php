<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Manajemen Kos') - Kos Management</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800 antialiased">

    @php
        $user = auth()->user();
        $isOwner = $user && $user->role === 'owner';

        $menus = $isOwner
            ? [
                ['label' => 'Dashboard', 'route' => 'dashboard', 'icon' => '▦'],
                ['label' => 'Tipe Kamar', 'route' => 'owner.room-types.index', 'icon' => '▤'],
                ['label' => 'Data Kamar', 'route' => 'owner.rooms.index', 'icon' => '⌂'],
                ['label' => 'Data Penyewa', 'route' => 'owner.tenants.index', 'icon' => '♙'],
                ['label' => 'Pembayaran', 'route' => 'owner.payments.index', 'icon' => '▣'],
            ]
            : [
                ['label' => 'Dashboard', 'route' => 'tenant.dashboard', 'icon' => '▦'],
                ['label' => 'Pembayaran', 'route' => 'tenant.payments.index', 'icon' => '▣'],
            ];
    @endphp

    <input type="checkbox" id="sidebar-toggle" class="peer hidden">

    {{-- SIDEBAR --}}
    <aside class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-slate-900 text-white transition-transform duration-300 peer-checked:translate-x-0 lg:translate-x-0">

        {{-- LOGO --}}
        <div class="flex h-20 items-center justify-between border-b border-slate-700 px-6">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-xl font-bold">
                    K
                </div>

                <div>
                    <h1 class="text-lg font-bold tracking-wide">Kos Management</h1>
                    <p class="text-xs text-slate-400">Sistem Manajemen Kos</p>
                </div>
            </div>

            <label for="sidebar-toggle" class="cursor-pointer text-2xl text-slate-400 lg:hidden">
                &times;
            </label>
        </div>

        {{-- MENU --}}
        <div class="flex-1 overflow-y-auto px-4 py-6">

            <p class="mb-4 px-3 text-xs font-semibold uppercase tracking-widest text-slate-500">
                Menu Utama
            </p>

            <nav class="space-y-2">
                @foreach ($menus as $menu)
                    <a href="{{ route($menu['route']) }}"
                       class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
                       {{ request()->routeIs($menu['route']) || ($menu['route'] === 'dashboard' && request()->routeIs('dashboard')) || ($menu['route'] === 'tenant.dashboard' && request()->routeIs('tenant.dashboard'))
                            ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">

                        <span class="w-6 text-center text-lg">{{ $menu['icon'] }}</span>
                        <span>{{ $menu['label'] }}</span>
                    </a>
                @endforeach
            </nav>

        </div>

        {{-- USER INFO --}}
        <div class="border-t border-slate-700 p-4">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-600 font-bold">
                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                </div>

                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold">
                        {{ $user->name ?? 'Pengguna' }}
                    </p>
                    <p class="text-xs capitalize text-slate-400">
                        {{ $user->role ?? 'User' }}
                    </p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="mt-4">
                @csrf
                <button type="submit"
                    class="w-full rounded-xl border border-slate-700 px-4 py-2.5 text-sm font-medium text-slate-300 transition hover:border-red-500 hover:bg-red-500/10 hover:text-red-400">
                    Keluar dari Aplikasi
                </button>
            </form>
        </div>

    </aside>

    {{-- OVERLAY MOBILE --}}
    <label for="sidebar-toggle"
        class="fixed inset-0 z-40 hidden bg-slate-950/50 peer-checked:block lg:!hidden">
    </label>

    {{-- MAIN CONTENT --}}
    <div class="min-h-screen lg:pl-72">

        {{-- TOPBAR --}}
        <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-slate-200 bg-white px-4 shadow-sm sm:px-6 lg:px-8">

            <div class="flex items-center gap-4">
                <label for="sidebar-toggle"
                    class="cursor-pointer rounded-lg p-2 text-xl text-slate-600 hover:bg-slate-100 lg:hidden">
                    ☰
                </label>

                <div>
                    <h2 class="text-lg font-bold text-slate-800 sm:text-xl">
                        @yield('header', 'Dashboard')
                    </h2>
                    <p class="hidden text-xs text-slate-500 sm:block">
                        Selamat datang di Sistem Manajemen Kos
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden text-right sm:block">
                    <p class="text-sm font-semibold text-slate-800">
                        {{ $user->name ?? 'Pengguna' }}
                    </p>
                    <p class="text-xs capitalize text-slate-500">
                        {{ $user->role ?? 'User' }}
                    </p>
                </div>

                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 font-bold text-blue-700">
                    {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                </div>
            </div>

        </header>

        {{-- PAGE CONTENT --}}
        <main class="p-4 sm:p-6 lg:p-8">

            @if (session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                    <p class="mb-2 font-semibold">Terdapat kesalahan:</p>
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
        <footer class="px-6 pb-6 text-center text-xs text-slate-400">
            &copy; {{ date('Y') }} Kos Management. All rights reserved.
        </footer>

    </div>

    @stack('scripts')

</body>
</html>