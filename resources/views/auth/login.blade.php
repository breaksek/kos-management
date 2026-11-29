<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login - Kos Management</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-950 p-4 text-slate-100 antialiased">

    <div class="w-full max-w-md rounded-2xl border border-slate-800 bg-slate-900 p-8 shadow-2xl shadow-black/40">

        {{-- LOGO & HEADER --}}
        <div class="mb-6 flex flex-col items-center text-center">
            <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-blue-600 text-2xl font-bold text-white shadow-lg shadow-blue-600/20">
                K
            </div>

            <h1 class="text-2xl font-bold tracking-wide text-white">
                Kos Management
            </h1>

            <p class="mt-1 text-sm text-slate-400">
                Silakan masuk ke akun Anda
            </p>
        </div>

        {{-- PESAN ERROR --}}
        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-5 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-300">
                {{ session('error') }}
            </div>
        @endif

        {{-- FORM LOGIN --}}
        <form action="{{ route('login.process') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="mb-2 block text-sm font-medium text-slate-300">
                    Email
                </label>
                <input type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-3 text-sm text-white placeholder-slate-500 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                    placeholder="nama@email.com">
            </div>

            <div>
                <label for="password" class="mb-2 block text-sm font-medium text-slate-300">
                    Password
                </label>
                <input type="password"
                    id="password"
                    name="password"
                    required
                    class="w-full rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-3 text-sm text-white placeholder-slate-500 transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20"
                    placeholder="Masukkan password">
            </div>

            <button type="submit"
                class="w-full rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-900/30 transition hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/40">
                Login
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-slate-500">
            © {{ date('Y') }} Kos Management. All rights reserved.
        </p>

    </div>

</body>
</html>