<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Manajemen Kos</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

<div class="bg-white w-full max-w-md p-8 rounded-2xl shadow-lg">

    <h1 class="text-2xl font-bold text-center mb-2">
        Manajemen Kos
    </h1>

    <p class="text-gray-500 text-center mb-6">
        Silakan masuk ke akun Anda
    </p>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block mb-2 font-medium">Email</label>
            <input type="email"
                name="email"
                value="{{ old('email') }}"
                required
                class="w-full border rounded-lg p-3"
                placeholder="nama@email.com">
        </div>

        <div class="mb-6">
            <label class="block mb-2 font-medium">Password</label>
            <input type="password"
                name="password"
                required
                class="w-full border rounded-lg p-3"
                placeholder="Masukkan password">
        </div>

        <button type="submit"
            class="w-full bg-blue-600 hover:bg-blue-700 text-white p-3 rounded-lg font-semibold">
            Login
        </button>
    </form>

</div>

</body>
</html>